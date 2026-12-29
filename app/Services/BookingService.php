<?php

namespace App\Services;

use App\Enums\BookingChannel;
use App\Enums\BookingStatus;
use App\Enums\PaymentMethod;
use App\Enums\UnitStatus;
use App\Models\Bed;
use App\Models\Booking;
use App\Models\BookingAllocation;
use App\Models\BookingGuest;
use App\Models\BookingItem;
use App\Models\InventoryLedger;
use App\Models\Property;
use App\Models\RatePlan;
use App\Models\Room;
use App\Models\RoomType;
use App\Models\User;
use App\Models\WaitlistEntry;
use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

class BookingService
{
    public function __construct(
        private readonly AvailabilityService $availability,
        private readonly PricingService $pricing,
        private readonly GuestCrmService $guestCrm,
        private readonly FolioAndBillingService $billing,
        private readonly NotificationCentreService $notifications,
        private readonly AuditService $audit
    ) {}

    public function createBooking(array $data, ?User $actor = null): Booking
    {
        $property = Property::query()->with('taxProfile')->findOrFail($data['property_id']);
        $roomType = RoomType::query()->where('property_id', $property->id)->findOrFail($data['room_type_id']);
        $checkIn = Carbon::parse($data['check_in_date'])->startOfDay();
        $checkOut = Carbon::parse($data['check_out_date'])->startOfDay();
        $dates = $this->availability->stayDates($checkIn, $checkOut);
        $nights = count($dates);

        if ($nights <= 0) {
            throw new RuntimeException('Check-out date must be after check-in date.');
        }

        $quantity = max(1, (int) ($data['quantity'] ?? 1));
        $adults = max(1, (int) ($data['adults'] ?? 1));
        $children = max(0, (int) ($data['children'] ?? 0));
        $extraBeds = max(0, (int) ($data['extra_beds'] ?? 0));
        $ratePlan = ! empty($data['rate_plan_id']) ? RatePlan::query()->find($data['rate_plan_id']) : null;
        $channel = BookingChannel::tryFrom((string) ($data['channel'] ?? 'public_website')) ?? BookingChannel::PublicWebsite;
        $requestedStatus = BookingStatus::tryFrom((string) ($data['status'] ?? 'pending_confirmation')) ?? BookingStatus::PendingConfirmation;
        $idempotencyKey = $data['idempotency_key'] ?? null;

        if ($idempotencyKey) {
            $existing = Booking::query()
                ->where('property_id', $property->id)
                ->where('idempotency_key', $idempotencyKey)
                ->first();
            if ($existing) {
                return $existing->load(['items', 'guest', 'property']);
            }
        }

        $pricingOverride = isset($data['pricing_override']) && is_array($data['pricing_override'])
            ? $data['pricing_override']
            : null;

        $quote = $this->pricing->calculateQuote(
            property: $property,
            roomType: $roomType,
            checkIn: $checkIn,
            checkOut: $checkOut,
            quantity: $quantity,
            adults: $adults,
            children: $children,
            extraBeds: $extraBeds,
            ratePlan: $ratePlan,
            couponCode: $data['coupon_code'] ?? null,
            guestState: $data['guest']['state'] ?? null,
            pricingOverride: $pricingOverride
        );

        $guest = $this->guestCrm->upsertGuest($property->organization_id, $property->id, array_merge($data['guest'], [
            'whatsapp_consent' => $data['whatsapp_consent'] ?? true,
            'email_consent' => $data['email_consent'] ?? true,
            'consent_source' => $channel->value,
        ]));

        // Enforce Rule: WhatsApp requests remain enquiries unless staff explicitly creates confirmed desk booking
        if ($channel === BookingChannel::WhatsAppEnquiry && ! in_array($requestedStatus, [BookingStatus::Confirmed, BookingStatus::CheckedIn], true)) {
            $requestedStatus = BookingStatus::Enquiry;
        }

        $booking = DB::transaction(function () use (
            $property,
            $roomType,
            $guest,
            $ratePlan,
            $quote,
            $data,
            $checkIn,
            $checkOut,
            $dates,
            $nights,
            $quantity,
            $adults,
            $children,
            $extraBeds,
            $channel,
            $requestedStatus,
            $idempotencyKey,
            $actor
        ): Booking {
            $selectedUnits = collect();

            if ($requestedStatus->locksInventory()) {
                // Lock candidate rows at DB level before allocating
                if (! empty($data['unit_ids']) && is_array($data['unit_ids'])) {
                    $available = $this->availability->getAvailableUnitsForRoomType(
                        $roomType,
                        $checkIn,
                        $checkOut,
                        null,
                        false,
                        $data['guest']['gender'] ?? null
                    )->whereIn('id', array_map('intval', $data['unit_ids']))->values();
                } else {
                    $available = $this->availability->getAvailableUnitsForRoomType(
                        $roomType,
                        $checkIn,
                        $checkOut,
                        null,
                        false,
                        $data['guest']['gender'] ?? null
                    );
                }

                if ($available->count() < $quantity) {
                    throw new RuntimeException("Insufficient sellable inventory for {$roomType->name}. Requested {$quantity}, available {$available->count()}.");
                }

                $selectedUnits = $available->take($quantity);

                // Acquire row locks on chosen rooms or beds
                if ($roomType->isBedInventory()) {
                    Bed::query()->whereIn('id', $selectedUnits->pluck('id'))->lockForUpdate()->get();
                } else {
                    Room::query()->whereIn('id', $selectedUnits->pluck('id'))->lockForUpdate()->get();
                }
            }

            $holdMinutes = (int) ($property->hold_expiry_minutes ?: config('hospitality.default_hold_minutes', 30));
            $bookingNumber = 'HCN-'.strtoupper(Str::limit(preg_replace('/[^A-Z0-9]/', '', strtoupper($property->code)), 6, '')).'-'.now()->format('ymd').'-'.strtoupper(Str::random(4));

            $booking = Booking::query()->create([
                'organization_id' => $property->organization_id,
                'property_id' => $property->id,
                'guest_id' => $guest->id,
                'rate_plan_id' => $ratePlan?->id,
                'coupon_id' => $quote['coupon']?->id,
                'booking_number' => $bookingNumber,
                'group_booking_code' => $data['group_booking_code'] ?? null,
                'transferred_from_booking_id' => $data['transferred_from_booking_id'] ?? null,
                'channel' => $channel->value,
                'status' => $requestedStatus->value,
                'check_in_date' => $checkIn->toDateString(),
                'check_out_date' => $checkOut->toDateString(),
                'nights' => $nights,
                'adults' => $adults,
                'children' => $children,
                'meal_plan' => $data['meal_plan'] ?? ($roomType->meal_plan_default ?? 'room_only'),
                'extra_beds_count' => $extraBeds,
                'children_ages_json' => $data['children_ages'] ?? null,
                'expected_arrival_time' => $data['expected_arrival_time'] ?? null,
                'early_checkin_requested' => (bool) ($data['early_checkin_requested'] ?? false),
                'late_checkout_requested' => (bool) ($data['late_checkout_requested'] ?? false),
                'pickup_drop_details' => $data['pickup_drop_details'] ?? null,
                'purpose_of_stay' => $data['purpose_of_stay'] ?? null,
                'id_proof_type' => $data['id_proof_type'] ?? null,
                'id_proof_number' => $data['id_proof_number'] ?? null,
                'currency' => $property->currency,
                'pricing_mode' => $quote['pricing_mode'] ?? 'standard',
                'gst_mode' => $quote['gst_mode'] ?? 'auto',
                'applied_gst_rate' => $quote['applied_gst_rate'] ?? $quote['tax_rate_percent'] ?? 0.0,
                'custom_entered_amount' => $quote['custom_entered_amount'] ?? null,
                'custom_amount_basis' => $quote['custom_amount_basis'] ?? null,
                'subtotal_amount' => $quote['subtotal'],
                'discount_amount' => $quote['discount'],
                'tax_amount' => $quote['tax_amount'],
                'total_amount' => $quote['total'],
                'deposit_required_amount' => $quote['deposit_required'],
                'paid_amount' => 0,
                'balance_due' => $quote['total'],
                'special_requests' => $data['special_requests'] ?? null,
                'internal_notes' => $data['internal_notes'] ?? null,
                'utm_source' => $data['utm_source'] ?? null,
                'utm_medium' => $data['utm_medium'] ?? null,
                'utm_campaign' => $data['utm_campaign'] ?? null,
                'referral_code' => $data['referral_code'] ?? null,
                'created_by_user_id' => $actor?->id,
                'hold_expires_at' => $requestedStatus === BookingStatus::Hold ? now()->addMinutes($holdMinutes) : null,
                'confirmed_at' => $requestedStatus === BookingStatus::Confirmed ? now() : null,
                'idempotency_key' => $idempotencyKey,
                'public_token' => Str::random(40),
            ]);

            if ($quote['coupon']) {
                $quote['coupon']->increment('used_count');
            }

            $itemSubSlices = $this->splitAmountAcrossItems((float) $quote['subtotal'], $quantity);
            $itemTaxSlices = $this->splitAmountAcrossItems((float) $quote['tax_amount'], $quantity);
            $occupants = $data['occupants'] ?? [];

            for ($i = 0; $i < $quantity; $i++) {
                $unit = $selectedUnits->get($i);
                $isBed = $roomType->isBedInventory();
                $perItemSub = $itemSubSlices[$i];
                $perItemTax = $itemTaxSlices[$i];
                $perItemTotal = round($perItemSub + $perItemTax, 2);

                $item = BookingItem::query()->create([
                    'organization_id' => $property->organization_id,
                    'property_id' => $property->id,
                    'booking_id' => $booking->id,
                    'room_type_id' => $roomType->id,
                    'room_id' => $isBed ? ($unit?->room_id) : ($unit?->id),
                    'bed_id' => $isBed ? ($unit?->id) : null,
                    'unit_type' => $roomType->inventory_unit,
                    'occupant_name' => $occupants[$i] ?? $guest->full_name,
                    'adults' => $i === 0 ? $adults : 1,
                    'children' => $i === 0 ? $children : 0,
                    'extra_beds' => $i === 0 ? $extraBeds : 0,
                    'nightly_rate_avg' => round($perItemSub / $nights, 2),
                    'subtotal_amount' => $perItemSub,
                    'tax_amount' => $perItemTax,
                    'total_amount' => $perItemTotal,
                    'rate_breakdown_json' => $quote['nights_breakdown'],
                ]);

                if ($requestedStatus->locksInventory() && $unit) {
                    $unitKey = ($isBed ? 'bed:' : 'room:').$unit->id;

                    try {
                        foreach ($dates as $dateStr) {
                            BookingAllocation::query()->create([
                                'organization_id' => $property->organization_id,
                                'property_id' => $property->id,
                                'booking_id' => $booking->id,
                                'booking_item_id' => $item->id,
                                'unit_type' => $roomType->inventory_unit,
                                'unit_key' => $unitKey,
                                'stay_date' => $dateStr,
                            ]);

                            InventoryLedger::query()->create([
                                'organization_id' => $property->organization_id,
                                'property_id' => $property->id,
                                'room_type_id' => $roomType->id,
                                'room_id' => $item->room_id,
                                'bed_id' => $item->bed_id,
                                'booking_id' => $booking->id,
                                'event_type' => $requestedStatus === BookingStatus::Hold ? 'held' : 'allocated',
                                'stay_date' => $dateStr,
                                'notes' => $booking->booking_number,
                                'actor_user_id' => $actor?->id,
                                'created_at' => now(),
                            ]);
                        }
                    } catch (QueryException $e) {
                        throw new RuntimeException('Selected room/bed was concurrently booked for those dates. Please refresh availability.', 409, $e);
                    }
                }
            }

            BookingGuest::query()->create([
                'booking_id' => $booking->id,
                'guest_id' => $guest->id,
                'full_name' => $guest->full_name,
                'phone' => $guest->phone,
                'is_primary' => true,
            ]);

            $booking->statusHistories()->create([
                'organization_id' => $property->organization_id,
                'property_id' => $property->id,
                'from_status' => null,
                'to_status' => $requestedStatus->value,
                'reason' => 'Created via '.$channel->label(),
                'changed_by_user_id' => $actor?->id,
                'created_at' => now(),
            ]);

            $this->billing->ensureFolioForBooking($booking);

            $advanceAmount = round(max(0.0, (float) ($data['advance_amount'] ?? 0)), 2);
            if ($advanceAmount > 0) {
                $advMethod = PaymentMethod::tryFrom((string) ($data['advance_payment_method'] ?? 'cash')) ?? PaymentMethod::Cash;
                $advRef = ! empty($data['advance_reference']) ? trim((string) $data['advance_reference']) : null;
                $this->billing->recordPayment(
                    $booking,
                    $advanceAmount,
                    $advMethod,
                    $actor,
                    true,
                    $advRef,
                    'Advance payment received during booking creation'
                );
                $booking->refresh();
            }

            $this->audit->record('booking.created', $actor, $property->organization_id, $property->id, $booking, null, [
                'booking_number' => $booking->booking_number,
                'status' => $booking->status->value,
                'channel' => $channel->value,
                'total' => $booking->total_amount,
                'advance_paid' => $booking->advance_paid_amount,
            ]);

            return $booking;
        });

        // Fault-isolated outbox notification:
        // Only send immediately for Enquiry or Confirmed bookings.
        // Hold / PendingConfirmation bookings wait until payment is captured to send confirmation.
        if (in_array($requestedStatus, [BookingStatus::Enquiry, BookingStatus::Confirmed], true)) {
            try {
                $eventKey = $requestedStatus === BookingStatus::Enquiry
                    ? 'booking.enquiry_created'
                    : 'booking.confirmed';

                $this->notifications->dispatchEvent($eventKey, $property, [
                    'organization_id' => $property->organization_id,
                    'booking_number' => $booking->booking_number,
                    'guest_id' => $guest->id,
                    'guest_name' => $guest->full_name,
                    'guest_email' => $guest->email,
                    'guest_phone' => $guest->phone,
                    'property_name' => $property->name,
                    'room_type' => $roomType->name,
                    'check_in' => $booking->check_in_date->toDateString(),
                    'check_out' => $booking->check_out_date->toDateString(),
                    'total_amount' => number_format($booking->total_amount, 2),
                    'amount' => '₹'.number_format($booking->total_amount, 2),
                    'status_label' => $booking->status->label(),
                ], Booking::class, $booking->id);
            } catch (\Throwable) {
            }
        }

        return $booking->fresh(['items.room', 'items.bed', 'items.roomType', 'guest', 'property', 'folio']);
    }

    public function confirmBooking(Booking $booking, ?User $actor = null): Booking
    {
        if ($booking->status === BookingStatus::Confirmed) {
            return $booking;
        }

        $booking->loadMissing('items.roomType', 'property', 'guest');

        return DB::transaction(function () use ($booking, $actor): Booking {
            $dates = $this->availability->stayDates($booking->check_in_date, $booking->check_out_date);

            // If previously an enquiry without locked allocations, allocate concrete units now
            if ($booking->allocations()->count() === 0) {
                foreach ($booking->items as $item) {
                    $units = $this->availability->getAvailableUnitsForRoomType($item->roomType, $booking->check_in_date, $booking->check_out_date);
                    $unit = $units->first();
                    if (! $unit) {
                        throw new RuntimeException("No units currently available to confirm {$item->roomType->name}.");
                    }

                    $isBed = $item->unit_type === 'bed';
                    $item->update([
                        'room_id' => $isBed ? $unit->room_id : $unit->id,
                        'bed_id' => $isBed ? $unit->id : null,
                    ]);

                    $unitKey = ($isBed ? 'bed:' : 'room:').$unit->id;
                    foreach ($dates as $dateStr) {
                        BookingAllocation::query()->create([
                            'organization_id' => $booking->organization_id,
                            'property_id' => $booking->property_id,
                            'booking_id' => $booking->id,
                            'booking_item_id' => $item->id,
                            'unit_type' => $item->unit_type,
                            'unit_key' => $unitKey,
                            'stay_date' => $dateStr,
                        ]);
                    }
                }
            }

            $old = $booking->status->value;
            $booking->update([
                'status' => BookingStatus::Confirmed->value,
                'confirmed_at' => now(),
                'hold_expires_at' => null,
            ]);

            $booking->statusHistories()->create([
                'organization_id' => $booking->organization_id,
                'property_id' => $booking->property_id,
                'from_status' => $old,
                'to_status' => BookingStatus::Confirmed->value,
                'reason' => 'Confirmed reservation',
                'changed_by_user_id' => $actor?->id,
                'created_at' => now(),
            ]);

            $this->audit->record('booking.confirmed', $actor, $booking->organization_id, $booking->property_id, $booking);

            try {
                $this->notifications->dispatchEvent('booking.confirmed', $booking->property, [
                    'organization_id' => $booking->organization_id,
                    'booking_number' => $booking->booking_number,
                    'guest_id' => $booking->guest_id,
                    'guest_name' => $booking->guest?->full_name,
                    'guest_email' => $booking->guest?->email,
                    'guest_phone' => $booking->guest?->phone,
                    'property_name' => $booking->property?->name,
                    'check_in' => $booking->check_in_date->toDateString(),
                    'check_out' => $booking->check_out_date->toDateString(),
                    'total_amount' => number_format($booking->total_amount, 2),
                    'amount' => '₹'.number_format($booking->total_amount, 2),
                    'status_label' => 'Confirmed',
                ], Booking::class, $booking->id);
            } catch (\Throwable) {
            }

            return $booking->fresh(['items.room', 'items.bed', 'guest']);
        });
    }

    public function modifyBookingDates(Booking $booking, Carbon $newCheckIn, Carbon $newCheckOut, ?User $actor = null, string $reason = 'Dates updated'): Booking
    {
        $newDates = $this->availability->stayDates($newCheckIn, $newCheckOut);
        if (empty($newDates)) {
            throw new RuntimeException('Check-out date must be after check-in date.');
        }

        $booking->loadMissing('items.roomType', 'property.taxProfile');

        return DB::transaction(function () use ($booking, $newCheckIn, $newCheckOut, $newDates, $actor, $reason): Booking {
            $before = ['check_in' => $booking->check_in_date->toDateString(), 'check_out' => $booking->check_out_date->toDateString(), 'total' => $booking->total_amount];

            // Clear old allocations temporarily inside transaction and re-check availability excluding self
            $booking->allocations()->delete();

            foreach ($booking->items as $item) {
                $available = $this->availability->getAvailableUnitsForRoomType($item->roomType, $newCheckIn, $newCheckOut, $booking->id);
                $currentUnitId = $item->unit_type === 'bed' ? $item->bed_id : $item->room_id;
                $unit = $available->firstWhere('id', $currentUnitId) ?? $available->first();

                if (! $unit) {
                    throw new RuntimeException("No units available for {$item->roomType->name} on the modified dates.");
                }

                $isBed = $item->unit_type === 'bed';
                $item->update([
                    'room_id' => $isBed ? $unit->room_id : $unit->id,
                    'bed_id' => $isBed ? $unit->id : null,
                ]);

                $unitKey = ($isBed ? 'bed:' : 'room:').$unit->id;
                foreach ($newDates as $dateStr) {
                    BookingAllocation::query()->create([
                        'organization_id' => $booking->organization_id,
                        'property_id' => $booking->property_id,
                        'booking_id' => $booking->id,
                        'booking_item_id' => $item->id,
                        'unit_type' => $item->unit_type,
                        'unit_key' => $unitKey,
                        'stay_date' => $dateStr,
                    ]);
                }
            }

            $firstItem = $booking->items->first();
            $dateOverride = null;
            if ($booking->pricing_mode === 'without_gst') {
                $dateOverride = [
                    'mode' => 'without_gst',
                    'amount' => $booking->custom_amount_basis === 'per_night' ? $booking->custom_entered_amount : null,
                    'amount_basis' => $booking->custom_amount_basis ?? 'per_night',
                ];
            } elseif (in_array($booking->pricing_mode, ['custom_tariff', 'inclusive_gst'], true) && $booking->custom_amount_basis === 'per_night' && $booking->custom_entered_amount !== null) {
                $dateOverride = [
                    'mode' => $booking->pricing_mode,
                    'amount' => $booking->custom_entered_amount,
                    'amount_basis' => 'per_night',
                    'gst_rate' => $booking->gst_mode === 'custom_rate' && $booking->applied_gst_rate !== null
                        ? (string) $booking->applied_gst_rate
                        : 'auto',
                ];
            }

            $qty = max(1, $booking->items->count());
            $quote = $this->pricing->calculateQuote(
                property: $booking->property,
                roomType: $firstItem->roomType,
                checkIn: $newCheckIn,
                checkOut: $newCheckOut,
                quantity: $qty,
                adults: $booking->adults,
                children: $booking->children,
                extraBeds: $booking->items->sum('extra_beds'),
                ratePlan: $booking->ratePlan,
                guestState: $booking->guest?->state,
                pricingOverride: $dateOverride
            );

            $booking->update([
                'check_in_date' => $newCheckIn->toDateString(),
                'check_out_date' => $newCheckOut->toDateString(),
                'nights' => $quote['nights'],
                'pricing_mode' => $quote['pricing_mode'] ?? 'standard',
                'gst_mode' => $quote['gst_mode'] ?? 'auto',
                'applied_gst_rate' => $quote['applied_gst_rate'] ?? $quote['tax_rate_percent'] ?? 0.0,
                'subtotal_amount' => $quote['subtotal'],
                'tax_amount' => $quote['tax_amount'],
                'total_amount' => $quote['total'],
                'balance_due' => max(0, round($quote['total'] - $booking->paid_amount, 2)),
            ]);

            $subSlices = $this->splitAmountAcrossItems((float) $quote['subtotal'], $qty);
            $taxSlices = $this->splitAmountAcrossItems((float) $quote['tax_amount'], $qty);
            foreach ($booking->items->values() as $idx => $bItem) {
                $iSub = $subSlices[$idx] ?? 0.0;
                $iTax = $taxSlices[$idx] ?? 0.0;
                $bItem->update([
                    'nightly_rate_avg' => round($iSub / max(1, $quote['nights']), 2),
                    'subtotal_amount' => $iSub,
                    'tax_amount' => $iTax,
                    'total_amount' => round($iSub + $iTax, 2),
                    'rate_breakdown_json' => $quote['nights_breakdown'],
                ]);
            }

            $this->billing->syncAccommodationFolioItems($booking->fresh(), (float) ($quote['tax_rate_percent'] ?? 0.0), $actor);

            $booking->statusHistories()->create([
                'organization_id' => $booking->organization_id,
                'property_id' => $booking->property_id,
                'from_status' => $booking->status->value,
                'to_status' => $booking->status->value,
                'reason' => $reason,
                'metadata_json' => ['before' => $before, 'after' => ['check_in' => $newCheckIn->toDateString(), 'check_out' => $newCheckOut->toDateString()]],
                'changed_by_user_id' => $actor?->id,
                'created_at' => now(),
            ]);

            $this->audit->record('booking.modified', $actor, $booking->organization_id, $booking->property_id, $booking, $before, [
                'check_in' => $newCheckIn->toDateString(),
                'check_out' => $newCheckOut->toDateString(),
                'total' => $quote['total'],
            ]);

            return $booking->fresh(['items.room', 'items.bed', 'folio']);
        });
    }

    /**
     * Update an existing reservation's tariff price, reverse-extract GST from a full GST-inclusive amount,
     * switch to Without GST (0%), or reset to standard rack/plan pricing, syncing items, folio & tax invoice.
     *
     * @param  array<string, mixed>  $pricingOverride
     */
    public function updateBookingPricing(
        Booking $booking,
        array $pricingOverride,
        ?User $actor = null,
        string $reason = 'Staff tariff / GST adjustment'
    ): Booking {
        if (in_array($booking->status, [BookingStatus::Cancelled, BookingStatus::Expired], true)) {
            throw new RuntimeException('Cannot change pricing of a cancelled or expired reservation.');
        }

        $booking->loadMissing(['property.taxProfile', 'items.roomType', 'guest', 'ratePlan', 'folio']);
        $firstItem = $booking->items->first();
        if (! $firstItem || ! $firstItem->roomType) {
            throw new RuntimeException('Booking has no room or bed item to reprice.');
        }

        $mode = (string) ($pricingOverride['mode'] ?? 'standard');
        $rawAmount = $pricingOverride['amount'] ?? null;
        $hasAmount = $rawAmount !== null && trim((string) $rawAmount) !== '' && is_numeric($rawAmount);

        if (in_array($mode, ['custom_tariff', 'inclusive_gst'], true) && ! $hasAmount) {
            throw new RuntimeException('Please enter a valid tariff or full GST-inclusive amount.');
        }

        if ($hasAmount && (float) $rawAmount < 0) {
            throw new RuntimeException('Booking amount cannot be negative.');
        }

        // If switching an existing custom-priced booking to "without_gst" without typing a new number,
        // keep its current base subtotal and strip GST to 0.
        if ($mode === 'without_gst' && ! $hasAmount) {
            $pricingOverride['amount'] = round(max(0.0, (float) $booking->subtotal_amount - (float) $booking->discount_amount), 2);
            $pricingOverride['amount_basis'] = 'full_stay';
        }

        $qty = max(1, $booking->items->count());
        $quote = $this->pricing->calculateQuote(
            property: $booking->property,
            roomType: $firstItem->roomType,
            checkIn: $booking->check_in_date->copy()->startOfDay(),
            checkOut: $booking->check_out_date->copy()->startOfDay(),
            quantity: $qty,
            adults: max(1, (int) $booking->adults),
            children: max(0, (int) $booking->children),
            extraBeds: (int) $booking->items->sum('extra_beds'),
            ratePlan: $booking->ratePlan,
            couponCode: $mode === 'standard' ? $booking->coupon?->code : null,
            guestState: $booking->guest?->state,
            pricingOverride: $mode === 'standard' ? null : $pricingOverride
        );

        return DB::transaction(function () use ($booking, $quote, $qty, $actor, $reason): Booking {
            $before = [
                'pricing_mode' => $booking->pricing_mode ?? 'standard',
                'subtotal_amount' => (float) $booking->subtotal_amount,
                'tax_amount' => (float) $booking->tax_amount,
                'total_amount' => (float) $booking->total_amount,
                'balance_due' => (float) $booking->balance_due,
            ];

            $booking->update([
                'pricing_mode' => $quote['pricing_mode'] ?? 'standard',
                'gst_mode' => $quote['gst_mode'] ?? 'auto',
                'applied_gst_rate' => $quote['applied_gst_rate'] ?? $quote['tax_rate_percent'] ?? 0.0,
                'custom_entered_amount' => $quote['custom_entered_amount'] ?? null,
                'custom_amount_basis' => $quote['custom_amount_basis'] ?? null,
                'subtotal_amount' => $quote['subtotal'],
                'discount_amount' => $quote['discount'],
                'tax_amount' => $quote['tax_amount'],
                'deposit_required_amount' => $quote['deposit_required'],
            ]);

            $subSlices = $this->splitAmountAcrossItems((float) $quote['subtotal'], $qty);
            $taxSlices = $this->splitAmountAcrossItems((float) $quote['tax_amount'], $qty);
            $nights = max(1, (int) $booking->nights);

            foreach ($booking->items->values() as $idx => $item) {
                $iSub = $subSlices[$idx] ?? 0.0;
                $iTax = $taxSlices[$idx] ?? 0.0;
                $item->update([
                    'nightly_rate_avg' => round($iSub / $nights, 2),
                    'subtotal_amount' => $iSub,
                    'tax_amount' => $iTax,
                    'total_amount' => round($iSub + $iTax, 2),
                    'rate_breakdown_json' => $quote['nights_breakdown'],
                ]);
            }

            $this->billing->syncAccommodationFolioItems(
                $booking->fresh(),
                (float) ($quote['tax_rate_percent'] ?? 0.0),
                $actor
            );

            $fresh = $booking->fresh();
            $after = [
                'pricing_mode' => $fresh->pricing_mode,
                'subtotal_amount' => (float) $fresh->subtotal_amount,
                'tax_amount' => (float) $fresh->tax_amount,
                'total_amount' => (float) $fresh->total_amount,
                'balance_due' => (float) $fresh->balance_due,
            ];

            $booking->statusHistories()->create([
                'organization_id' => $booking->organization_id,
                'property_id' => $booking->property_id,
                'from_status' => $booking->status->value,
                'to_status' => $booking->status->value,
                'reason' => trim($reason) !== '' ? trim($reason) : 'Staff tariff / GST adjustment',
                'metadata_json' => ['before' => $before, 'after' => $after],
                'changed_by_user_id' => $actor?->id,
                'created_at' => now(),
            ]);

            $this->audit->record(
                'booking.pricing_updated',
                $actor,
                $booking->organization_id,
                $booking->property_id,
                $booking,
                $before,
                $after
            );

            return $fresh->load([
                'items.room',
                'items.bed',
                'items.roomType',
                'guest',
                'property',
                'folio.items',
                'invoices',
                'payments.receipt',
                'statusHistories.changedBy',
            ]);
        });
    }

    /**
     * @return array<int, float>
     */
    private function splitAmountAcrossItems(float $totalAmount, int $quantity): array
    {
        $quantity = max(1, $quantity);
        $totalAmount = round($totalAmount, 2);
        $perItem = round($totalAmount / $quantity, 2);
        $slices = [];
        $accumulated = 0.0;

        for ($i = 0; $i < $quantity; $i++) {
            if ($i === ($quantity - 1)) {
                $slice = round(max(0.0, $totalAmount - $accumulated), 2);
            } else {
                $slice = $perItem;
            }
            $slices[] = $slice;
            $accumulated = round($accumulated + $slice, 2);
        }

        return $slices;
    }

    public function moveUnit(BookingItem $item, ?Room $newRoom, ?Bed $newBed, User $actor, string $reason = 'Room move'): BookingItem
    {
        $booking = $item->booking;
        $dates = $this->availability->stayDates($booking->check_in_date, $booking->check_out_date);

        return DB::transaction(function () use ($item, $booking, $newRoom, $newBed, $dates, $actor, $reason): BookingItem {
            $oldUnit = $item->unit_type === 'bed' ? $item->bed : $item->room;
            $target = $item->unit_type === 'bed' ? $newBed : $newRoom;

            if (! $target) {
                throw new RuntimeException('Target unit is required for move.');
            }

            $newUnitKey = ($item->unit_type === 'bed' ? 'bed:' : 'room:').$target->id;

            // Check no conflicting allocations exist for target
            $conflict = BookingAllocation::query()
                ->where('unit_key', $newUnitKey)
                ->whereDate('stay_date', '>=', $dates[0])
                ->whereDate('stay_date', '<=', end($dates))
                ->where('booking_id', '!=', $booking->id)
                ->exists();

            if ($conflict) {
                throw new RuntimeException('Target unit already has reservations during this stay.');
            }

            // Release old unit operational state if currently occupied
            if ($oldUnit && $booking->status === BookingStatus::CheckedIn) {
                $oldUnit->update(['operational_status' => UnitStatus::Available->value, 'housekeeping_status' => 'dirty']);
                $target->update(['operational_status' => UnitStatus::Occupied->value]);
            }

            $item->allocations()->delete();
            foreach ($dates as $dateStr) {
                BookingAllocation::query()->create([
                    'organization_id' => $booking->organization_id,
                    'property_id' => $booking->property_id,
                    'booking_id' => $booking->id,
                    'booking_item_id' => $item->id,
                    'unit_type' => $item->unit_type,
                    'unit_key' => $newUnitKey,
                    'stay_date' => $dateStr,
                ]);
            }

            $item->update([
                'room_id' => $item->unit_type === 'bed' ? $newBed->room_id : $newRoom->id,
                'bed_id' => $item->unit_type === 'bed' ? $newBed->id : null,
                'room_type_id' => $item->unit_type === 'bed' ? $newBed->room->room_type_id : $newRoom->room_type_id,
            ]);

            $this->audit->record('booking.unit_moved', $actor, $booking->organization_id, $booking->property_id, $booking, null, [
                'from' => $oldUnit?->getKey(),
                'to' => $target->getKey(),
                'reason' => $reason,
            ]);

            return $item->fresh(['room', 'bed', 'roomType']);
        });
    }

    public function transferProperty(Booking $booking, Property $targetProperty, RoomType $targetRoomType, User $actor, string $reason = ''): Booking
    {
        return DB::transaction(function () use ($booking, $targetProperty, $targetRoomType, $actor, $reason): Booking {
            $newBooking = $this->createBooking([
                'property_id' => $targetProperty->id,
                'room_type_id' => $targetRoomType->id,
                'check_in_date' => $booking->check_in_date->toDateString(),
                'check_out_date' => $booking->check_out_date->toDateString(),
                'quantity' => max(1, $booking->items->count()),
                'adults' => $booking->adults,
                'children' => $booking->children,
                'channel' => BookingChannel::StaffDesk->value,
                'status' => BookingStatus::Confirmed->value,
                'transferred_from_booking_id' => $booking->id,
                'internal_notes' => trim("Transferred from {$booking->booking_number}. {$reason}"),
                'guest' => [
                    'full_name' => $booking->guest->full_name,
                    'phone' => $booking->guest->phone,
                    'email' => $booking->guest->email,
                ],
            ], $actor);

            $this->cancelBooking($booking, "Transferred to {$targetProperty->name} ({$newBooking->booking_number})", $actor, waiveFee: true);

            return $newBooking;
        });
    }

    public function cancelBooking(Booking $booking, string $reason, ?User $actor = null, bool $waiveFee = false): Booking
    {
        if (in_array($booking->status, [BookingStatus::Cancelled, BookingStatus::CheckedOut], true)) {
            return $booking;
        }

        $booking->loadMissing('items.roomType.cancellationPolicy', 'property', 'guest');

        return DB::transaction(function () use ($booking, $reason, $actor, $waiveFee): Booking {
            $oldStatus = $booking->status->value;
            $fee = 0.0;

            if (! $waiveFee && $booking->status->countsAsActiveRevenue()) {
                $policy = $booking->items->first()?->roomType?->cancellationPolicy
                    ?? $booking->property->cancellationPolicies()->where('is_default', true)->first();

                if ($policy) {
                    $hoursUntilCheckIn = now()->diffInHours($booking->check_in_date->copy()->setTime(13, 0), false);
                    if ($hoursUntilCheckIn < $policy->free_cancellation_hours) {
                        $fee = match ($policy->penalty_type) {
                            'first_night' => round((float) $booking->total_amount / max(1, $booking->nights), 2),
                            'percentage' => round((float) $booking->total_amount * ((float) $policy->penalty_value / 100), 2),
                            'fixed' => min((float) $booking->total_amount, (float) $policy->penalty_value),
                            'non_refundable' => (float) $booking->total_amount,
                            default => 0.0,
                        };
                    }
                }
            }

            $booking->allocations()->delete();

            InventoryLedger::query()->create([
                'organization_id' => $booking->organization_id,
                'property_id' => $booking->property_id,
                'booking_id' => $booking->id,
                'event_type' => 'released',
                'notes' => 'Cancelled: '.$reason,
                'actor_user_id' => $actor?->id,
                'created_at' => now(),
            ]);

            $booking->update([
                'status' => BookingStatus::Cancelled->value,
                'cancellation_fee_amount' => $fee,
                'cancellation_reason' => $reason,
                'cancelled_at' => now(),
                'hold_expires_at' => null,
            ]);

            $booking->statusHistories()->create([
                'organization_id' => $booking->organization_id,
                'property_id' => $booking->property_id,
                'from_status' => $oldStatus,
                'to_status' => BookingStatus::Cancelled->value,
                'reason' => $reason,
                'metadata_json' => ['cancellation_fee' => $fee],
                'changed_by_user_id' => $actor?->id,
                'created_at' => now(),
            ]);

            // Flag matching waitlist entries
            WaitlistEntry::query()
                ->where('property_id', $booking->property_id)
                ->where('status', 'waiting')
                ->whereDate('check_in_date', '>=', $booking->check_in_date)
                ->whereDate('check_out_date', '<=', $booking->check_out_date)
                ->update(['status' => 'notified', 'notified_at' => now()]);

            $this->audit->record('booking.cancelled', $actor, $booking->organization_id, $booking->property_id, $booking, ['status' => $oldStatus], [
                'status' => BookingStatus::Cancelled->value,
                'fee' => $fee,
                'reason' => $reason,
            ]);

            try {
                $this->notifications->dispatchEvent('booking.cancelled', $booking->property, [
                    'organization_id' => $booking->organization_id,
                    'booking_number' => $booking->booking_number,
                    'guest_id' => $booking->guest_id,
                    'guest_name' => $booking->guest?->full_name,
                    'guest_email' => $booking->guest?->email,
                    'guest_phone' => $booking->guest?->phone,
                    'property_name' => $booking->property?->name,
                    'status_label' => 'Cancelled',
                    'cancellation_fee' => number_format($fee, 2),
                    'check_in' => $booking->check_in_date->toDateString(),
                    'check_out' => $booking->check_out_date->toDateString(),
                ], Booking::class, $booking->id);
            } catch (\Throwable) {
            }

            return $booking->fresh();
        });
    }

    public function releaseExpiredHolds(): int
    {
        $expiredBookings = Booking::query()
            ->where('status', BookingStatus::Hold->value)
            ->whereNotNull('hold_expires_at')
            ->where('hold_expires_at', '<', now())
            ->get();

        $count = 0;
        foreach ($expiredBookings as $booking) {
            DB::transaction(function () use ($booking, &$count): void {
                $booking->allocations()->delete();
                $booking->update(['status' => BookingStatus::Expired->value]);
                $booking->statusHistories()->create([
                    'organization_id' => $booking->organization_id,
                    'property_id' => $booking->property_id,
                    'from_status' => BookingStatus::Hold->value,
                    'to_status' => BookingStatus::Expired->value,
                    'reason' => 'Hold expired automatically and inventory released',
                    'created_at' => now(),
                ]);
                InventoryLedger::query()->create([
                    'organization_id' => $booking->organization_id,
                    'property_id' => $booking->property_id,
                    'booking_id' => $booking->id,
                    'event_type' => 'expired',
                    'notes' => 'Auto-released expired hold '.$booking->booking_number,
                    'created_at' => now(),
                ]);
                $count++;
            });
        }

        return $count;
    }
}
