<?php

namespace App\Livewire\Admin;

use App\Enums\BookingChannel;
use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Models\RatePlan;
use App\Models\RoomType;
use App\Services\AuditService;
use App\Services\AvailabilityService;
use App\Services\BookingService;
use App\Services\PricingService;
use App\Services\PropertyContext;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.admin')]
#[Title('Booking & Front Desk | HCN Control Centre')]
class BookingDesk extends Component
{
    public string $search = '';

    public string $statusFilter = '';

    public bool $showCreateForm = false;

    // Staff New Booking / Walk-In Form
    public int $newPropertyId = 0;

    public ?int $newRoomTypeId = null;

    public ?int $newRatePlanId = null;

    public string $newCheckIn = '';

    public string $newCheckOut = '';

    public int $newQuantity = 1;

    public int $newAdults = 1;

    public string $newChannel = 'walk_in';

    public string $newStatus = 'confirmed';

    public string $guestName = '';

    public string $guestPhone = '';

    public string $guestEmail = '';

    public string $guestState = 'West Bengal';

    public string $guestGender = '';

    public string $guestCompany = '';

    public string $guestGstin = '';

    public string $newMealPlan = 'room_only';

    public int $newExtraBeds = 0;

    public bool $newEarlyCheckin = false;

    public bool $newLateCheckout = false;

    public string $newPickupDetails = '';

    public string $newPurposeOfStay = 'leisure';

    public string $newIdProofType = '';

    public string $newIdProofNumber = '';

    public string $specialRequests = '';

    // Optional Advance Payment During Booking Creation
    public string $advanceAmount = '';

    public string $advancePaymentMethod = 'cash';

    public string $advanceReference = '';

    // Custom Tariff / Full Amount GST Extraction / Without GST (Create Form)
    public string $pricingMode = 'standard'; // standard | custom_tariff | inclusive_gst | without_gst

    public string $customPriceAmount = '';

    public string $customAmountBasis = 'full_stay'; // full_stay | per_night

    public string $customGstRate = 'auto'; // auto | 5 | 12 | 18 | 28

    public ?int $selectedUnitId = null;

    public string $selectedUnitType = '';

    public string $selectedUnitLabel = '';

    // Quick Change Price / GST Modal for Any Existing Booking in All Bookings Table
    public bool $showEditPriceModal = false;

    public ?int $editPriceBookingId = null;

    public string $editPriceMode = 'inclusive_gst'; // custom_tariff | inclusive_gst | without_gst | standard

    public string $editPriceAmount = '';

    public string $editPriceBasis = 'full_stay'; // full_stay | per_night

    public string $editPriceGstRate = 'auto';

    public string $editPriceReason = 'Staff tariff / GST adjustment';

    public ?string $flashMessage = null;

    public ?string $errorMessage = null;

    public function mount(PropertyContext $context): void
    {
        $user = auth()->user();
        abort_unless($user->hasPermission('bookings.view', $user->current_property_id), 403);
        $props = $context->accessibleProperties($user);
        $this->newPropertyId = $context->activePropertyId($user) ?? ($props->first()?->id ?? 0);
        $this->newCheckIn = now()->toDateString();
        $this->newCheckOut = now()->addDay()->toDateString();

        $req = request();
        if ($req->boolean('create')) {
            $this->showCreateForm = true;
            $qPropId = (int) $req->query('property_id', 0);
            if ($qPropId > 0 && $props->contains('id', $qPropId)) {
                $this->newPropertyId = $qPropId;
            }
            $qRoomTypeId = (int) $req->query('room_type_id', 0);
            if ($qRoomTypeId > 0) {
                $this->newRoomTypeId = $qRoomTypeId;
            }
            $qCheckIn = trim((string) $req->query('check_in', ''));
            if ($qCheckIn !== '') {
                $ci = Carbon::parse($qCheckIn);
                $this->newCheckIn = $ci->toDateString();
                $this->newCheckOut = $ci->copy()->addDay()->toDateString();
            }
            $qUnitId = (int) $req->query('unit_id', 0);
            if ($qUnitId > 0) {
                $this->selectedUnitId = $qUnitId;
                $this->selectedUnitType = trim((string) $req->query('unit_type', 'room'));
                $this->selectedUnitLabel = trim((string) $req->query('unit_label', 'Selected Unit'));
                $this->newQuantity = 1;
            }
        }
    }

    public function clearSelectedUnit(): void
    {
        $this->selectedUnitId = null;
        $this->selectedUnitType = '';
        $this->selectedUnitLabel = '';
    }

    public function updatedNewPropertyId(): void
    {
        $this->newRoomTypeId = null;
        $this->newRatePlanId = null;
        $this->clearSelectedUnit();
    }

    public function updatedPricingMode(string $mode): void
    {
        if ($mode === 'custom_tariff') {
            $this->customAmountBasis = 'per_night';
        } elseif (in_array($mode, ['inclusive_gst', 'without_gst'], true)) {
            $this->customAmountBasis = 'full_stay';
        } else {
            $this->customPriceAmount = '';
            $this->customGstRate = 'auto';
        }
    }

    public function createReservation(PropertyContext $context, BookingService $bookingService): void
    {
        $user = auth()->user();
        $prop = $context->assertCanAccessProperty($user, $this->newPropertyId, 'bookings.create', 'create_staff_booking');

        $rules = [
            'newRoomTypeId' => ['required', 'exists:room_types,id'],
            'newCheckIn' => ['required', 'date'],
            'newCheckOut' => ['required', 'date', 'after:newCheckIn'],
            'newQuantity' => ['required', 'integer', 'min:1', 'max:10'],
            'newAdults' => ['required', 'integer', 'min:1', 'max:20'],
            'guestName' => ['required', 'string', 'max:120'],
            'guestPhone' => ['required', 'string', 'max:24'],
            'guestEmail' => ['nullable', 'email'],
            'pricingMode' => ['required', 'in:standard,custom_tariff,inclusive_gst,without_gst'],
            'advanceAmount' => ['nullable', 'numeric', 'min:0'],
            'advancePaymentMethod' => ['required', 'in:cash,upi,card,bank_transfer,cheque'],
            'advanceReference' => ['nullable', 'string', 'max:100'],
        ];

        if (in_array($this->pricingMode, ['custom_tariff', 'inclusive_gst'], true)) {
            $rules['customPriceAmount'] = ['required', 'numeric', 'min:0'];
        } elseif ($this->pricingMode === 'without_gst') {
            $rules['customPriceAmount'] = ['nullable', 'numeric', 'min:0'];
        }

        $this->validate($rules);

        $pricingOverride = $this->buildPricingOverride(
            $this->pricingMode,
            $this->customPriceAmount,
            $this->customAmountBasis,
            $this->customGstRate
        );

        try {
            $booking = $bookingService->createBooking([
                'property_id' => $prop->id,
                'room_type_id' => $this->newRoomTypeId,
                'rate_plan_id' => $this->newRatePlanId,
                'check_in_date' => $this->newCheckIn,
                'check_out_date' => $this->newCheckOut,
                'quantity' => $this->newQuantity,
                'adults' => $this->newAdults,
                'extra_beds' => $this->newExtraBeds,
                'meal_plan' => $this->newMealPlan,
                'early_checkin_requested' => $this->newEarlyCheckin,
                'late_checkout_requested' => $this->newLateCheckout,
                'pickup_drop_details' => trim($this->newPickupDetails) ?: null,
                'purpose_of_stay' => $this->newPurposeOfStay ?: null,
                'id_proof_type' => $this->newIdProofType ?: null,
                'id_proof_number' => trim($this->newIdProofNumber) ?: null,
                'unit_ids' => ($this->selectedUnitId && $this->newQuantity === 1) ? [$this->selectedUnitId] : null,
                'channel' => $this->newChannel,
                'status' => $this->newStatus,
                'special_requests' => $this->specialRequests ?: null,
                'pricing_override' => $pricingOverride,
                'advance_amount' => trim($this->advanceAmount) !== '' ? (float) $this->advanceAmount : 0.0,
                'advance_payment_method' => $this->advancePaymentMethod ?: 'cash',
                'advance_reference' => trim($this->advanceReference) ?: null,
                'guest' => [
                    'full_name' => $this->guestName,
                    'phone' => $this->guestPhone,
                    'email' => $this->guestEmail ?: null,
                    'state' => $this->guestState,
                    'gender' => $this->guestGender ?: null,
                    'company_name' => trim($this->guestCompany) ?: null,
                    'company_gstin' => strtoupper(trim($this->guestGstin)) ?: null,
                ],
            ], $user);

            $this->errorMessage = null;
            $advNote = $booking->advance_paid_amount > 0
                ? ' · Advance ₹'.number_format($booking->advance_paid_amount, 2).' · Balance ₹'.number_format($booking->balance_due, 2)
                : '';
            $this->flashMessage = "Booking {$booking->booking_number} created ({$booking->status->label()} · Total ₹".number_format($booking->total_amount, 2)."{$advNote}).";
            $this->showCreateForm = false;
            $this->clearSelectedUnit();
            $this->pricingMode = 'standard';
            $this->customPriceAmount = '';
            $this->customGstRate = 'auto';
            $this->reset(['guestName', 'guestPhone', 'guestEmail', 'guestCompany', 'guestGstin', 'newPickupDetails', 'newIdProofNumber', 'specialRequests', 'advanceAmount', 'advanceReference']);
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function openEditPriceModal(int $bookingId, PropertyContext $context): void
    {
        $user = auth()->user();
        $booking = Booking::query()->with(['items.roomType', 'property', 'guest'])->findOrFail($bookingId);

        abort_unless(
            $user->hasPermission('bookings.modify', $booking->property_id)
            || $user->hasPermission('finance.collect', $booking->property_id),
            403
        );
        $context->assertCanAccessProperty($user, $booking->property_id, 'bookings.view', 'open_booking_price_modal');

        $this->editPriceBookingId = $booking->id;
        $currentMode = (string) ($booking->pricing_mode ?: 'standard');

        if (in_array($currentMode, ['custom_tariff', 'inclusive_gst', 'without_gst'], true)) {
            $this->editPriceMode = $currentMode;
            $this->editPriceBasis = $booking->custom_amount_basis ?: ($currentMode === 'custom_tariff' ? 'per_night' : 'full_stay');
            $fallbackAmount = $currentMode === 'without_gst'
                ? (float) $booking->subtotal_amount
                : max(0.0, (float) $booking->total_amount - (float) $booking->extra_charges_amount);
            $this->editPriceAmount = number_format((float) ($booking->custom_entered_amount ?? $fallbackAmount), 2, '.', '');
            $this->editPriceGstRate = $booking->gst_mode === 'custom_rate' && $booking->applied_gst_rate !== null
                ? (string) (float) $booking->applied_gst_rate
                : 'auto';
        } else {
            $this->editPriceMode = 'inclusive_gst';
            $this->editPriceBasis = 'full_stay';
            $stayGross = max(0.0, (float) $booking->total_amount - (float) $booking->extra_charges_amount);
            $this->editPriceAmount = number_format($stayGross, 2, '.', '');
            $this->editPriceGstRate = 'auto';
        }

        $this->editPriceReason = 'Staff tariff / GST adjustment';
        $this->errorMessage = null;
        $this->showEditPriceModal = true;
    }

    public function setEditPriceMode(string $mode): void
    {
        if (! in_array($mode, ['custom_tariff', 'inclusive_gst', 'without_gst', 'standard'], true)) {
            return;
        }

        $this->editPriceMode = $mode;
        if ($mode === 'custom_tariff') {
            $this->editPriceBasis = 'per_night';
            if ($this->editPriceBookingId) {
                $b = Booking::query()->with('items')->find($this->editPriceBookingId);
                if ($b) {
                    $unitNights = max(1, (int) $b->nights * max(1, $b->items->count()));
                    $this->editPriceAmount = number_format(round((float) $b->subtotal_amount / $unitNights, 2), 2, '.', '');
                }
            }
        } elseif ($mode === 'inclusive_gst') {
            $this->editPriceBasis = 'full_stay';
            if ($this->editPriceBookingId) {
                $b = Booking::query()->find($this->editPriceBookingId);
                if ($b) {
                    $stayGross = max(0.0, (float) $b->total_amount - (float) $b->extra_charges_amount);
                    $this->editPriceAmount = number_format($stayGross, 2, '.', '');
                }
            }
        } elseif ($mode === 'without_gst') {
            $this->editPriceBasis = 'full_stay';
            if ($this->editPriceBookingId) {
                $b = Booking::query()->find($this->editPriceBookingId);
                if ($b) {
                    $this->editPriceAmount = number_format((float) $b->subtotal_amount, 2, '.', '');
                }
            }
        }
    }

    public function closeEditPriceModal(): void
    {
        $this->showEditPriceModal = false;
        $this->editPriceBookingId = null;
        $this->errorMessage = null;
    }

    public function deleteBooking(int $bookingId, AuditService $audit): void
    {
        $user = auth()->user();
        abort_unless($user && $user->isAdminOnly(), 403, 'Only Admin users may delete booking records.');

        $booking = Booking::query()->findOrFail($bookingId);
        $num = $booking->booking_number;
        $orgId = $booking->organization_id;
        $propId = $booking->property_id;
        DB::transaction(function () use ($booking): void {
            $booking->allocations()->delete();
            $booking->items()->delete();
            $booking->delete();
        });
        $audit->record('booking.admin_deleted', $user, $orgId, $propId, null, ['id' => $bookingId, 'booking_number' => $num], null);
        $this->flashMessage = "Booking {$num} deleted by Admin.";
    }

    public function saveBookingPrice(BookingService $bookingService, PropertyContext $context): void
    {
        if (! $this->editPriceBookingId) {
            return;
        }

        $user = auth()->user();
        $booking = Booking::query()->findOrFail($this->editPriceBookingId);

        abort_unless(
            $user->hasPermission('bookings.modify', $booking->property_id)
            || $user->hasPermission('finance.collect', $booking->property_id),
            403
        );
        $context->assertCanAccessProperty($user, $booking->property_id, 'bookings.view', 'save_booking_price_override');

        $rules = [
            'editPriceMode' => ['required', 'in:standard,custom_tariff,inclusive_gst,without_gst'],
            'editPriceBasis' => ['required', 'in:full_stay,per_night'],
            'editPriceReason' => ['nullable', 'string', 'max:180'],
        ];

        if (in_array($this->editPriceMode, ['custom_tariff', 'inclusive_gst'], true)) {
            $rules['editPriceAmount'] = ['required', 'numeric', 'min:0'];
        } elseif ($this->editPriceMode === 'without_gst') {
            $rules['editPriceAmount'] = ['nullable', 'numeric', 'min:0'];
        }

        $this->validate($rules);

        $override = $this->editPriceMode === 'standard'
            ? ['mode' => 'standard']
            : ($this->buildPricingOverride(
                $this->editPriceMode,
                $this->editPriceAmount,
                $this->editPriceBasis,
                $this->editPriceGstRate
            ) ?? ['mode' => 'standard']);

        try {
            $updated = $bookingService->updateBookingPricing(
                $booking,
                $override,
                $user,
                $this->editPriceReason ?: 'Staff tariff / GST adjustment'
            );

            $this->showEditPriceModal = false;
            $this->editPriceBookingId = null;
            $this->errorMessage = null;
            $this->flashMessage = "Updated {$updated->booking_number} pricing ({$updated->pricingModeLabel()}) — Subtotal ₹".number_format($updated->subtotal_amount, 2).', GST ₹'.number_format($updated->tax_amount, 2).', Total ₹'.number_format($updated->total_amount, 2).'.';
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function render(PropertyContext $context, AvailabilityService $availability, PricingService $pricing)
    {
        $user = auth()->user();
        $scopeIds = $context->scopedPropertyIds($user);
        $accessibleProps = $context->accessibleProperties($user);

        if (! $accessibleProps->contains('id', $this->newPropertyId)) {
            $this->newPropertyId = $accessibleProps->first()?->id ?? 0;
        }

        $bookings = Booking::query()
            ->with(['property:id,code,name', 'guest:id,full_name,phone,email', 'items.roomType:id,name,code', 'items.room:id,room_number', 'items.bed:id,bed_code'])
            ->whereIn('property_id', $scopeIds ?: [0])
            ->when($this->statusFilter !== '', fn ($q) => $q->where('status', $this->statusFilter))
            ->when(trim($this->search) !== '', function ($q): void {
                $term = trim($this->search);
                $q->where(fn ($sub) => $sub->where('booking_number', 'like', "%{$term}%")
                    ->orWhereHas('guest', fn ($gq) => $gq->where('full_name', 'like', "%{$term}%")->orWhere('phone', 'like', "%{$term}%")));
            })
            ->latest()
            ->limit(200)
            ->get();

        $selectedProp = $accessibleProps->firstWhere('id', $this->newPropertyId);
        if ($selectedProp) {
            $selectedProp->loadMissing('taxProfile');
        }
        $roomTypes = $selectedProp ? RoomType::query()->where('property_id', $selectedProp->id)->where('is_active', true)->get() : collect();
        if (! $this->newRoomTypeId && $roomTypes->isNotEmpty()) {
            $this->newRoomTypeId = $roomTypes->first()->id;
        }

        $ratePlans = $selectedProp ? RatePlan::query()->where('property_id', $selectedProp->id)->where('is_active', true)->get() : collect();

        $liveQuote = null;
        $availableUnitsCount = 0;
        $chosenRt = $roomTypes->firstWhere('id', $this->newRoomTypeId);
        if ($selectedProp && $chosenRt && $this->newCheckIn && $this->newCheckOut && Carbon::parse($this->newCheckOut)->gt(Carbon::parse($this->newCheckIn))) {
            $ci = Carbon::parse($this->newCheckIn);
            $co = Carbon::parse($this->newCheckOut);
            $availableUnitsCount = $availability->getAvailableUnitsForRoomType($chosenRt, $ci, $co, null, false, $this->guestGender ?: null)->count();
            $rp = $ratePlans->firstWhere('id', $this->newRatePlanId);
            $liveOverride = $this->buildPricingOverride(
                $this->pricingMode,
                $this->customPriceAmount,
                $this->customAmountBasis,
                $this->customGstRate
            );
            $liveQuote = $pricing->calculateQuote(
                $selectedProp,
                $chosenRt,
                $ci,
                $co,
                $this->newQuantity,
                $this->newAdults,
                0,
                0,
                $rp,
                null,
                $this->guestState,
                $liveOverride
            );
        }

        $editingBooking = null;
        $editPricePreview = null;
        if ($this->showEditPriceModal && $this->editPriceBookingId) {
            $editingBooking = Booking::query()
                ->with(['property.taxProfile', 'items.roomType', 'guest', 'ratePlan'])
                ->find($this->editPriceBookingId);

            if ($editingBooking && $editingBooking->items->first()?->roomType) {
                $previewOverride = $this->editPriceMode === 'standard'
                    ? null
                    : $this->buildPricingOverride(
                        $this->editPriceMode,
                        $this->editPriceAmount,
                        $this->editPriceBasis,
                        $this->editPriceGstRate
                    );

                if ($this->editPriceMode === 'without_gst' && trim($this->editPriceAmount) === '') {
                    $previewOverride = [
                        'mode' => 'without_gst',
                        'amount' => round(max(0.0, (float) $editingBooking->subtotal_amount - (float) $editingBooking->discount_amount), 2),
                        'amount_basis' => 'full_stay',
                    ];
                }

                $editPricePreview = $pricing->calculateQuote(
                    $editingBooking->property,
                    $editingBooking->items->first()->roomType,
                    $editingBooking->check_in_date->copy()->startOfDay(),
                    $editingBooking->check_out_date->copy()->startOfDay(),
                    max(1, $editingBooking->items->count()),
                    max(1, (int) $editingBooking->adults),
                    max(0, (int) $editingBooking->children),
                    (int) $editingBooking->items->sum('extra_beds'),
                    $editingBooking->ratePlan,
                    $this->editPriceMode === 'standard' ? $editingBooking->coupon?->code : null,
                    $editingBooking->guest?->state,
                    $previewOverride
                );
            }
        }

        return view('livewire.admin.booking-desk', [
            'bookings' => $bookings,
            'accessibleProps' => $accessibleProps,
            'roomTypes' => $roomTypes,
            'ratePlans' => $ratePlans,
            'liveQuote' => $liveQuote,
            'availableUnitsCount' => $availableUnitsCount,
            'canCreate' => $user->hasPermission('bookings.create', $selectedProp?->id),
            'canModifyPricing' => $user->hasGlobalPropertyScope()
                || $user->hasPermission('bookings.modify', $selectedProp?->id)
                || $user->hasPermission('finance.collect', $selectedProp?->id),
            'channels' => BookingChannel::cases(),
            'statuses' => BookingStatus::cases(),
            'editingBooking' => $editingBooking,
            'editPricePreview' => $editPricePreview,
        ]);
    }

    /**
     * @return array<string, mixed>|null
     */
    private function buildPricingOverride(string $mode, string $amount, string $basis, string $gstRate): ?array
    {
        if ($mode === 'standard') {
            return null;
        }

        return [
            'mode' => $mode,
            'amount' => trim($amount) !== '' ? (float) $amount : null,
            'amount_basis' => $basis,
            'gst_rate' => $gstRate ?: 'auto',
        ];
    }
}
