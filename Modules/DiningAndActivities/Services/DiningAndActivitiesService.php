<?php

namespace Modules\DiningAndActivities\Services;

use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Models\Organization;
use App\Models\Property;
use App\Models\User;
use App\Services\AuditService;
use App\Services\FolioAndBillingService;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use InvalidArgumentException;
use Modules\DiningAndActivities\Models\ActivityBooking;
use Modules\DiningAndActivities\Models\PropertyActivity;
use Modules\DiningAndActivities\Models\RestaurantKot;
use Modules\DiningAndActivities\Models\RestaurantMenuCategory;
use Modules\DiningAndActivities\Models\RestaurantMenuItem;
use Modules\DiningAndActivities\Models\RestaurantOrder;
use Modules\DiningAndActivities\Models\RestaurantOrderItem;
use Modules\DiningAndActivities\Models\RestaurantTable;
use Modules\DiningAndActivities\Models\RestaurantTableBooking;

class DiningAndActivitiesService
{
    public function __construct(
        private readonly FolioAndBillingService $billing,
        private readonly AuditService $audit,
    ) {}

    public function seatingZones(): array
    {
        return [
            'indoor_dining' => 'Indoor Heritage Dining Hall',
            'courtyard_veranda' => 'Courtyard Teak Veranda',
            'rooftop_terrace' => 'Skyline Rooftop Terrace',
            'poolside_cabana' => 'Swimming Poolside Cabana',
            'hostel_commons' => 'Hostel Café & Lounge Commons',
        ];
    }

    public function deliveryZones(): array
    {
        return [
            'room' => 'Room / Suite Doorstep',
            'hostel_pod' => 'Hostel Dorm Pod / Locker Lounge',
            'swimming_pool' => 'Swimming Pool Deck & Loungers',
            'activity_zone' => 'Spa / Heritage / Activity Zone',
            'hostel_cafe' => 'Hostel Mess / Café Pickup',
            'restaurant_table' => 'Restaurant Dine-In Table',
        ];
    }

    public function seatingZonesForProperty(?Property $property = null): array
    {
        $zones = $this->seatingZones();
        if ($property && ! $property->hasSwimmingPool()) {
            unset($zones['poolside_cabana']);
        }

        return $zones;
    }

    public function deliveryZonesForProperty(?Property $property = null): array
    {
        $zones = $this->deliveryZones();
        if ($property && ! $property->hasSwimmingPool()) {
            unset($zones['swimming_pool']);
        }

        return $zones;
    }

    public function eligibleStaysForOrdering(
        ?User $user = null,
        ?string $bookingNumber = null,
        ?string $phone = null
    ): Collection {
        $query = Booking::query()
            ->with([
                'property:id,code,name,inventory_mode',
                'guest:id,full_name,phone,email,normalized_phone',
                'items.room:id,room_number',
                'items.bed:id,bed_code',
                'items.roomType:id,name',
            ])
            ->whereIn('status', [BookingStatus::CheckedIn->value, BookingStatus::Confirmed->value])
            ->orderByRaw("CASE WHEN status = 'checked_in' THEN 0 ELSE 1 END")
            ->orderBy('check_in_date');

        if ($bookingNumber !== null && trim($bookingNumber) !== '') {
            $query->where('booking_number', trim($bookingNumber));
            if ($phone !== null && trim($phone) !== '') {
                $digits = preg_replace('/\D+/', '', $phone);
                $last10 = strlen($digits) >= 10 ? substr($digits, -10) : $digits;
                $query->whereHas('guest', fn ($q) => $q->where('normalized_phone', 'like', "%{$last10}%")->orWhere('phone', 'like', "%{$last10}%"));
            }
        } elseif ($user && $user->guest_id) {
            $query->where('guest_id', $user->guest_id);
        } else {
            return collect();
        }

        return $query->limit(15)->get()->map(function (Booking $b): array {
            $unitLabels = $b->items->map(function ($item) {
                if ($item->bed) {
                    return "Pod {$item->bed->bed_code}";
                }
                if ($item->room) {
                    return "Room {$item->room->room_number}";
                }

                return $item->roomType?->name ?? 'Suite';
            })->filter()->values()->implode(', ');

            return [
                'id' => $b->id,
                'booking_number' => $b->booking_number,
                'property_id' => $b->property_id,
                'property_name' => $b->property?->name ?? '',
                'property_code' => $b->property?->code ?? '',
                'status' => $b->status->value,
                'status_label' => $b->status->label(),
                'is_checked_in' => $b->status === BookingStatus::CheckedIn,
                'unit_label' => $unitLabels ?: 'Assigned Sanctuary Unit',
                'guest_name' => $b->guest?->full_name ?? '',
                'guest_phone' => $b->guest?->phone ?? '',
                'guest_email' => $b->guest?->email ?? '',
                'check_in_date' => $b->check_in_date?->toDateString(),
                'check_out_date' => $b->check_out_date?->toDateString(),
                'balance_due' => (float) $b->balance_due,
            ];
        });
    }

    public function publicCatalogPayload(?int $organizationId = null, ?int $propertyId = null): array
    {
        $orgId = $organizationId ?: Organization::query()->value('id');

        $categories = RestaurantMenuCategory::query()
            ->when($orgId, fn ($q) => $q->where('organization_id', $orgId))
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $menuItems = RestaurantMenuItem::query()
            ->with('category:id,name,meal_period')
            ->when($orgId, fn ($q) => $q->where('organization_id', $orgId))
            ->when($propertyId, fn ($q) => $q->where(fn ($sub) => $sub->whereNull('property_id')->orWhere('property_id', $propertyId)))
            ->where('is_available', true)
            ->orderByDesc('is_featured')
            ->orderBy('category_id')
            ->orderBy('name')
            ->get()
            ->map(fn (RestaurantMenuItem $item): array => array_merge($item->toArray(), [
                'category_name' => $item->category?->name ?? 'Signatures',
                'meal_period' => $item->category?->meal_period ?? 'all_day',
                'display_image_url' => $item->displayImageUrl(),
            ]));

        $activeProps = Property::query()
            ->when($orgId, fn ($q) => $q->where('organization_id', $orgId))
            ->active()
            ->get(['id', 'code', 'name', 'has_swimming_pool']);
        $targetProp = $propertyId ? $activeProps->firstWhere('id', $propertyId) ?? Property::query()->find($propertyId) : null;
        $anyPropertyHasPool = $activeProps->isEmpty()
            ? true
            : $activeProps->contains(fn (Property $p): bool => $p->hasSwimmingPool());

        $seatingZones = $targetProp
            ? $this->seatingZonesForProperty($targetProp)
            : ($anyPropertyHasPool ? $this->seatingZones() : collect($this->seatingZones())->except('poolside_cabana')->all());

        $deliveryZones = $targetProp
            ? $this->deliveryZonesForProperty($targetProp)
            : ($anyPropertyHasPool ? $this->deliveryZones() : collect($this->deliveryZones())->except('swimming_pool')->all());

        $activities = PropertyActivity::query()
            ->with('property:id,code,name,area,has_swimming_pool')
            ->when($orgId, fn ($q) => $q->where('organization_id', $orgId))
            ->when($propertyId, fn ($q) => $q->where('property_id', $propertyId))
            ->where('is_active', true)
            ->orderByDesc('is_featured')
            ->orderBy('id')
            ->get()
            ->filter(fn (PropertyActivity $act): bool => ! ($act->activity_type === 'swimming_pool' && $act->property && ! $act->property->hasSwimmingPool()))
            ->values()
            ->map(fn (PropertyActivity $act): array => array_merge($act->toArray(), [
                'property_name' => $act->property?->name ?? '',
                'property_code' => $act->property?->code ?? '',
                'property_area' => $act->property?->area ?? '',
                'property_has_pool' => $act->property ? $act->property->hasSwimmingPool() : true,
            ]));

        return [
            'categories' => $categories,
            'menu_items' => $menuItems,
            'activities' => $activities,
            'seating_zones' => $seatingZones,
            'delivery_zones' => $deliveryZones,
            'property_pool_map' => $activeProps->mapWithKeys(fn (Property $p) => [$p->id => $p->hasSwimmingPool()])->all(),
            'any_property_has_pool' => $anyPropertyHasPool,
        ];
    }

    public function placeFoodOrder(array $payload, ?User $actor = null): RestaurantOrder
    {
        $property = Property::query()->findOrFail((int) ($payload['property_id'] ?? 0));
        $itemsPayload = $payload['items'] ?? [];
        if (empty($itemsPayload)) {
            throw new InvalidArgumentException('Select at least one dish or beverage to place an order.');
        }

        $paymentMode = (string) ($payload['payment_mode'] ?? 'upi');
        $orderType = (string) ($payload['order_type'] ?? 'dine_in');
        $deliveryZone = (string) ($payload['delivery_zone_code'] ?? 'restaurant_table');
        $deliveryLocationLabel = trim((string) ($payload['delivery_location_label'] ?? 'Restaurant Table'));

        $stayBooking = null;
        if (! empty($payload['stay_booking_id'])) {
            $stayBooking = Booking::query()->findOrFail((int) $payload['stay_booking_id']);
        } elseif (! empty($payload['stay_booking_number'])) {
            $stayBooking = Booking::query()->where('booking_number', trim((string) $payload['stay_booking_number']))->first();
            if (! $stayBooking) {
                throw new InvalidArgumentException('No matching active stay reservation was found for that booking reference.');
            }
        }

        if ($stayBooking) {
            if (! in_array($stayBooking->status, [BookingStatus::CheckedIn, BookingStatus::Confirmed], true)) {
                throw new InvalidArgumentException('Only active Checked-In or Confirmed stays can receive room/poolside billing.');
            }
            if ((int) $stayBooking->property_id !== (int) $property->id) {
                $property = Property::query()->findOrFail((int) $stayBooking->property_id);
            }
        } elseif ($paymentMode === 'post_to_folio') {
            throw new InvalidArgumentException('Posting to Room Folio requires a linked Checked-In or Confirmed stay reservation.');
        }

        if (($deliveryZone === 'swimming_pool' || $orderType === 'poolside_delivery') && ! $property->hasSwimmingPool()) {
            throw new InvalidArgumentException("Swimming pool delivery is disabled for {$property->name} because this property does not have a swimming pool.");
        }

        return DB::transaction(function () use ($payload, $property, $itemsPayload, $stayBooking, $paymentMode, $orderType, $deliveryZone, $deliveryLocationLabel, $actor): RestaurantOrder {
            [$preparedLines, $subtotal, $taxTotal] = $this->prepareOrderLinesFromPayload($itemsPayload);

            $discountType = in_array(($payload['discount_type'] ?? 'none'), ['percentage', 'fixed'], true)
                ? (string) $payload['discount_type']
                : 'none';
            $discountVal = max(0.0, round((float) ($payload['discount_value'] ?? 0), 2));
            $discount = max(0.0, round((float) ($payload['discount_amount'] ?? 0), 2));
            if ($discountType === 'percentage' && $discountVal > 0) {
                $discount = round($subtotal * (min(100.0, $discountVal) / 100.0), 2);
            } elseif ($discountType === 'fixed' && $discountVal > 0) {
                $discount = min($subtotal, $discountVal);
            } elseif ($discount > 0 && $discountType === 'none') {
                $discountType = 'fixed';
                $discountVal = $discount;
            }

            $netSubtotal = max(0.0, round($subtotal - $discount, 2));
            if ($discount > 0 && $subtotal > 0) {
                $ratio = $netSubtotal / $subtotal;
                $taxTotal = round($taxTotal * $ratio, 2);
            }
            $grandTotal = round($netSubtotal + $taxTotal, 2);
            $orderNumber = 'FNB-'.now()->format('Ymd').'-'.strtoupper(Str::random(5));

            $guestName = trim((string) ($payload['guest_name'] ?? $stayBooking?->guest?->full_name ?? $actor?->name ?? 'Guest'));
            $guestPhone = trim((string) ($payload['guest_phone'] ?? $stayBooking?->guest?->phone ?? $actor?->phone ?? ''));
            $guestEmail = trim((string) ($payload['guest_email'] ?? $stayBooking?->guest?->email ?? $actor?->email ?? '')) ?: null;

            $paymentStatus = match ($paymentMode) {
                'post_to_folio' => 'posted_to_folio',
                'upi', 'card' => 'paid',
                default => 'pending',
            };

            $stewardName = ! empty($payload['steward_name']) ? trim((string) $payload['steward_name']) : ($actor && ! $actor->isGuestAccount() ? $actor->name : null);
            $specialInstructions = ! empty($payload['special_instructions']) ? trim((string) $payload['special_instructions']) : null;

            $order = RestaurantOrder::query()->create([
                'order_number' => $orderNumber,
                'organization_id' => $property->organization_id,
                'property_id' => $property->id,
                'user_id' => $actor?->id,
                'guest_id' => $stayBooking?->guest_id ?? $actor?->guest_id,
                'stay_booking_id' => $stayBooking?->id,
                'activity_booking_id' => ! empty($payload['activity_booking_id']) ? (int) $payload['activity_booking_id'] : null,
                'order_type' => $orderType,
                'delivery_zone_code' => $deliveryZone,
                'delivery_location_label' => $deliveryLocationLabel ?: 'Restaurant Table',
                'steward_name' => $stewardName,
                'table_number' => ! empty($payload['table_number']) ? trim((string) $payload['table_number']) : null,
                'guest_name' => $guestName,
                'guest_phone' => $guestPhone ?: '+91 00000 00000',
                'guest_email' => $guestEmail,
                'payment_mode' => $paymentMode,
                'payment_status' => $paymentStatus,
                'subtotal_amount' => round($subtotal, 2),
                'discount_type' => $discountType,
                'discount_value' => $discountVal,
                'discount_amount' => $discount,
                'discount_comment' => ! empty($payload['discount_comment']) ? trim((string) $payload['discount_comment']) : null,
                'tax_amount' => round($taxTotal, 2),
                'total_amount' => $grandTotal,
                'status' => 'placed',
                'special_instructions' => $specialInstructions,
            ]);

            $kot = RestaurantKot::query()->create([
                'kot_number' => 'KOT-'.now()->format('ymd').'-'.strtoupper(Str::random(4)),
                'organization_id' => $property->organization_id,
                'property_id' => $property->id,
                'restaurant_order_id' => $order->id,
                'batch_no' => 1,
                'kot_type' => 'initial',
                'station' => 'main_kitchen',
                'location_label' => $order->delivery_location_label,
                'steward_name' => $stewardName,
                'status' => 'queued',
                'kitchen_notes' => $specialInstructions,
            ]);

            foreach ($preparedLines as $line) {
                RestaurantOrderItem::query()->create(array_merge([
                    'restaurant_order_id' => $order->id,
                    'kot_id' => $kot->id,
                    'batch_no' => 1,
                    'item_status' => 'queued',
                ], $line));
            }

            if ($stayBooking && $paymentMode === 'post_to_folio' && $netSubtotal > 0) {
                $effectiveTaxPct = $netSubtotal > 0 ? round(($taxTotal / $netSubtotal) * 100, 2) : 0.0;
                $folioItem = $this->billing->addFolioCharge(
                    $stayBooking,
                    'fnb_dining',
                    "Dining Order {$orderNumber} · {$order->delivery_location_label}",
                    1,
                    round($netSubtotal, 2),
                    $effectiveTaxPct,
                    $actor
                );
                $order->update(['folio_item_id' => $folioItem->id]);
            }

            $this->audit->record(
                'dining.order_placed',
                $actor,
                $property->organization_id,
                $property->id,
                $order,
                null,
                $order->toArray()
            );

            return $order->load(['items', 'kots.items', 'property:id,code,name', 'stayBooking:id,booking_number']);
        });
    }

    /**
     * Append more dishes to a running Table or Room order anytime before completion / final bill generation,
     * issuing a supplementary Add-On KOT ticket for the Kitchen Display System.
     *
     * @param  array<int, array<string, mixed>>  $itemsPayload
     */
    public function appendItemsToOrder(
        RestaurantOrder $order,
        array $itemsPayload,
        ?string $kitchenNotes = null,
        ?User $actor = null
    ): RestaurantKot {
        if (! $order->isRunningOpen()) {
            throw new InvalidArgumentException("Order {$order->order_number} is already billed or closed and cannot accept new items.");
        }
        if (empty($itemsPayload)) {
            throw new InvalidArgumentException('Select at least one dish or beverage to add to this running order.');
        }

        return DB::transaction(function () use ($order, $itemsPayload, $kitchenNotes, $actor): RestaurantKot {
            [$preparedLines] = $this->prepareOrderLinesFromPayload($itemsPayload);
            $nextBatch = ((int) $order->kots()->max('batch_no')) + 1;
            $cleanNotes = trim((string) $kitchenNotes) ?: null;

            $kot = RestaurantKot::query()->create([
                'kot_number' => 'KOT-'.now()->format('ymd').'-'.strtoupper(Str::random(4)),
                'organization_id' => $order->organization_id,
                'property_id' => $order->property_id,
                'restaurant_order_id' => $order->id,
                'batch_no' => $nextBatch,
                'kot_type' => 'addon',
                'station' => 'main_kitchen',
                'location_label' => $order->delivery_location_label,
                'steward_name' => $actor && ! $actor->isGuestAccount() ? $actor->name : $order->steward_name,
                'status' => 'queued',
                'kitchen_notes' => $cleanNotes,
            ]);

            foreach ($preparedLines as $line) {
                RestaurantOrderItem::query()->create(array_merge([
                    'restaurant_order_id' => $order->id,
                    'kot_id' => $kot->id,
                    'batch_no' => $nextBatch,
                    'item_status' => 'queued',
                ], $line));
            }

            $this->recalculateOrderTotalsAndSyncFolio($order->fresh(), $actor, reopenIfServed: true);

            $this->audit->record(
                'dining.order_items_appended',
                $actor,
                $order->organization_id,
                $order->property_id,
                $kot,
                null,
                ['order_number' => $order->order_number, 'kot_number' => $kot->kot_number, 'batch_no' => $nextBatch]
            );

            return $kot->load(['items', 'order.items', 'order.kots']);
        });
    }

    /**
     * Generate Final Restaurant / Room Order Bill with optional % or ₹ Discount + Discount Comment.
     *
     * @param  array<string, mixed>  $billData
     */
    public function generateOrderFinalBill(RestaurantOrder $order, array $billData = [], ?User $actor = null): RestaurantOrder
    {
        if ($order->status === 'cancelled') {
            throw new InvalidArgumentException('Cannot generate a bill for a cancelled order.');
        }

        return DB::transaction(function () use ($order, $billData, $actor): RestaurantOrder {
            $discountType = match (strtolower(trim((string) ($billData['discount_type'] ?? $order->discount_type ?? 'none')))) {
                'percentage', 'percent' => 'percentage',
                'fixed', 'amount' => 'fixed',
                default => 'none',
            };
            $discountVal = max(0.0, round((float) ($billData['discount_value'] ?? $order->discount_value ?? 0), 2));
            $discountComment = array_key_exists('discount_comment', $billData)
                ? (trim((string) $billData['discount_comment']) ?: null)
                : $order->discount_comment;
            $paymentMode = ! empty($billData['payment_mode'])
                ? (string) $billData['payment_mode']
                : $order->payment_mode;

            if ($paymentMode === 'post_to_folio' && ! $order->stay_booking_id) {
                throw new InvalidArgumentException('Posting bill to Room Folio requires a linked Checked-In/Confirmed stay.');
            }

            $order->update([
                'discount_type' => $discountType,
                'discount_value' => $discountType === 'none' ? 0 : $discountVal,
                'discount_comment' => $discountType === 'none' ? null : $discountComment,
                'payment_mode' => $paymentMode,
                'payment_status' => $paymentMode === 'post_to_folio' ? 'posted_to_folio' : 'paid',
                'bill_number' => $order->bill_number ?: ('BILL-'.now()->format('ymd').'-'.strtoupper(Str::random(4))),
                'billed_at' => now(),
                'completed_at' => now(),
                'delivered_at' => $order->delivered_at ?: now(),
                'status' => 'completed',
            ]);

            $order->kots()->whereIn('status', ['queued', 'preparing', 'ready'])->update([
                'status' => 'served',
                'served_at' => now(),
            ]);
            $order->items()->whereIn('item_status', ['queued', 'preparing', 'ready'])->update([
                'item_status' => 'served',
            ]);

            $fresh = $this->recalculateOrderTotalsAndSyncFolio($order->fresh(), $actor, reopenIfServed: false);

            $this->audit->record(
                'dining.order_final_bill_generated',
                $actor,
                $fresh->organization_id,
                $fresh->property_id,
                $fresh,
                null,
                [
                    'bill_number' => $fresh->bill_number,
                    'discount_type' => $fresh->discount_type,
                    'discount_amount' => $fresh->discount_amount,
                    'discount_comment' => $fresh->discount_comment,
                    'total_amount' => $fresh->total_amount,
                ]
            );

            return $fresh->load(['items', 'kots.items', 'property.organization', 'stayBooking']);
        });
    }

    public function updateKotStatus(RestaurantKot $kot, string $newStatus, ?User $actor = null): RestaurantKot
    {
        $validStatuses = ['queued', 'preparing', 'ready', 'served', 'cancelled'];
        if (! in_array($newStatus, $validStatuses, true)) {
            throw new InvalidArgumentException("Invalid KOT status: {$newStatus}");
        }

        return DB::transaction(function () use ($kot, $newStatus, $actor): RestaurantKot {
            $old = $kot->status;
            $patch = ['status' => $newStatus];
            if ($newStatus === 'preparing' && ! $kot->started_at) {
                $patch['started_at'] = now();
                $patch['prepared_by_user_id'] = $actor?->id;
            } elseif ($newStatus === 'ready' && ! $kot->ready_at) {
                $patch['ready_at'] = now();
                $patch['prepared_by_user_id'] = $kot->prepared_by_user_id ?: $actor?->id;
            } elseif ($newStatus === 'served' && ! $kot->served_at) {
                $patch['served_at'] = now();
            }

            $kot->update($patch);
            $kot->items()->update(['item_status' => $newStatus]);

            $order = RestaurantOrder::query()->with('kots')->find($kot->restaurant_order_id);
            if ($order && ! in_array($order->status, ['completed', 'cancelled'], true)) {
                $activeKots = $order->kots->where('status', '!=', 'cancelled');
                if ($activeKots->isNotEmpty()) {
                    if ($activeKots->every(fn (RestaurantKot $k) => $k->status === 'served')) {
                        $order->update(['status' => 'served', 'delivered_at' => $order->delivered_at ?: now()]);
                    } elseif ($activeKots->every(fn (RestaurantKot $k) => in_array($k->status, ['ready', 'served'], true))) {
                        $order->update(['status' => 'ready']);
                    } elseif ($activeKots->contains(fn (RestaurantKot $k) => in_array($k->status, ['preparing', 'ready'], true))) {
                        $order->update(['status' => 'preparing']);
                    }
                }
            }

            $this->audit->record(
                'dining.kot_status_updated',
                $actor,
                $kot->organization_id,
                $kot->property_id,
                $kot,
                ['status' => $old],
                ['status' => $newStatus]
            );

            return $kot->fresh(['items', 'order']);
        });
    }

    /**
     * @param  array<int, array<string, mixed>>  $itemsPayload
     * @return array{0: array<int, array<string, mixed>>, 1: float, 2: float}
     */
    private function prepareOrderLinesFromPayload(array $itemsPayload): array
    {
        $menuIds = collect($itemsPayload)->pluck('menu_item_id')->filter()->unique()->all();
        $menuItems = RestaurantMenuItem::query()->whereIn('id', $menuIds)->get()->keyBy('id');

        $subtotal = 0.0;
        $taxTotal = 0.0;
        $preparedLines = [];

        foreach ($itemsPayload as $row) {
            $qty = max(1, (int) ($row['quantity'] ?? 1));
            $menu = $menuItems->get((int) ($row['menu_item_id'] ?? 0));
            if (! $menu || ! $menu->is_available) {
                throw new InvalidArgumentException('One or more selected menu items are currently unavailable.');
            }

            $unitPrice = (float) $menu->price;
            $chosenVariant = isset($row['variant_name']) ? trim((string) $row['variant_name']) : '';
            $menuVariants = is_array($menu->variants_json) ? $menu->variants_json : [];
            if ($chosenVariant !== '' && ! empty($menuVariants)) {
                foreach ($menuVariants as $v) {
                    if (isset($v['name']) && strcasecmp(trim((string) $v['name']), $chosenVariant) === 0) {
                        $unitPrice = (float) ($v['price'] ?? $unitPrice);
                        $chosenVariant = (string) $v['name'];
                        break;
                    }
                }
            }

            $requestedAddons = $row['selected_addons'] ?? $row['addons'] ?? [];
            $appliedAddons = [];
            $menuAddons = is_array($menu->addons_json) ? $menu->addons_json : [];
            if (is_array($requestedAddons) && ! empty($requestedAddons) && ! empty($menuAddons)) {
                foreach ($requestedAddons as $reqAddon) {
                    $reqName = is_array($reqAddon) ? trim((string) ($reqAddon['name'] ?? '')) : trim((string) $reqAddon);
                    if ($reqName === '') {
                        continue;
                    }
                    foreach ($menuAddons as $ma) {
                        if (isset($ma['name']) && strcasecmp(trim((string) $ma['name']), $reqName) === 0) {
                            $addonPrice = round((float) ($ma['price'] ?? 0), 2);
                            $unitPrice += $addonPrice;
                            $appliedAddons[] = ['name' => (string) $ma['name'], 'price' => $addonPrice];
                            break;
                        }
                    }
                }
            }

            $displayItemName = $menu->name;
            if ($chosenVariant !== '') {
                $displayItemName .= " ({$chosenVariant})";
            }
            if (! empty($appliedAddons)) {
                $addonLabels = collect($appliedAddons)->pluck('name')->implode(', ');
                $displayItemName .= " + {$addonLabels}";
            }

            $lineSub = round($unitPrice * $qty, 2);
            $lineTax = round($lineSub * ((float) $menu->tax_rate / 100), 2);
            $lineTotal = round($lineSub + $lineTax, 2);

            $subtotal += $lineSub;
            $taxTotal += $lineTax;
            $preparedLines[] = [
                'menu_item_id' => $menu->id,
                'item_name' => Str::limit($displayItemName, 148, ''),
                'variant_name' => $chosenVariant ?: null,
                'addons_json' => ! empty($appliedAddons) ? $appliedAddons : null,
                'dietary_type' => $menu->dietary_type,
                'quantity' => $qty,
                'unit_price' => round($unitPrice, 2),
                'tax_rate' => (float) $menu->tax_rate,
                'tax_amount' => $lineTax,
                'line_total' => $lineTotal,
                'notes' => isset($row['notes']) ? Str::limit(trim((string) $row['notes']), 180) : null,
            ];
        }

        return [$preparedLines, round($subtotal, 2), round($taxTotal, 2)];
    }

    private function recalculateOrderTotalsAndSyncFolio(
        RestaurantOrder $order,
        ?User $actor = null,
        bool $reopenIfServed = false
    ): RestaurantOrder {
        $items = $order->items()->where('item_status', '!=', 'cancelled')->get();
        $subtotal = 0.0;
        $rawTax = 0.0;

        foreach ($items as $item) {
            $lineSub = round((float) $item->unit_price * (int) $item->quantity, 2);
            $subtotal += $lineSub;
            $rawTax += (float) $item->tax_amount;
        }

        $discount = 0.0;
        if ($order->discount_type === 'percentage' && (float) $order->discount_value > 0) {
            $discount = round($subtotal * (min(100.0, (float) $order->discount_value) / 100.0), 2);
        } elseif ($order->discount_type === 'fixed' && (float) $order->discount_value > 0) {
            $discount = round(min($subtotal, (float) $order->discount_value), 2);
        } elseif ((float) $order->discount_amount > 0) {
            $discount = round(min($subtotal, (float) $order->discount_amount), 2);
        }

        $netSubtotal = round(max(0.0, $subtotal - $discount), 2);
        $taxTotal = ($discount > 0 && $subtotal > 0)
            ? round($rawTax * ($netSubtotal / $subtotal), 2)
            : round($rawTax, 2);
        $grandTotal = round($netSubtotal + $taxTotal, 2);

        $newStatus = $order->status;
        if ($reopenIfServed && in_array($order->status, ['ready', 'served'], true)) {
            $newStatus = 'preparing';
        }

        $order->update([
            'subtotal_amount' => round($subtotal, 2),
            'discount_amount' => $discount,
            'tax_amount' => $taxTotal,
            'total_amount' => $grandTotal,
            'status' => $newStatus,
        ]);

        if ($order->payment_mode === 'post_to_folio' && $order->stay_booking_id) {
            $stayBooking = Booking::query()->with('folio')->find($order->stay_booking_id);
            if ($stayBooking) {
                $desc = "Dining Order {$order->order_number} · {$order->delivery_location_label}";
                if ($order->discountSummaryLabel()) {
                    $desc .= ' ('.$order->discountSummaryLabel().')';
                }
                $effectiveTaxPct = $netSubtotal > 0 ? round(($taxTotal / $netSubtotal) * 100, 2) : 0.0;

                if ($order->folio_item_id && $order->folioItem) {
                    $order->folioItem->update([
                        'description' => Str::limit($desc, 190, ''),
                        'unit_price' => $netSubtotal,
                        'tax_rate' => $effectiveTaxPct,
                        'tax_amount' => $taxTotal,
                        'total_amount' => $grandTotal,
                    ]);
                    if ($stayBooking->folio) {
                        $this->billing->recalculateFolio($stayBooking->folio);
                    }
                } elseif ($netSubtotal > 0) {
                    $folioItem = $this->billing->addFolioCharge(
                        $stayBooking,
                        'fnb_dining',
                        Str::limit($desc, 190, ''),
                        1,
                        $netSubtotal,
                        $effectiveTaxPct,
                        $actor
                    );
                    $order->update(['folio_item_id' => $folioItem->id]);
                }
            }
        }

        return $order->fresh();
    }

    public function createTableBooking(array $payload, ?User $actor = null): RestaurantTableBooking
    {
        $property = Property::query()->findOrFail((int) ($payload['property_id'] ?? 0));
        $date = Carbon::parse((string) $payload['reservation_date'])->toDateString();
        $timeSlot = trim((string) ($payload['time_slot'] ?? '19:30'));
        $partySize = max(1, (int) ($payload['party_size'] ?? 2));
        $seatingZone = trim((string) ($payload['seating_zone'] ?? 'indoor_dining'));

        if ($seatingZone === 'poolside_cabana' && ! $property->hasSwimmingPool()) {
            throw new InvalidArgumentException("Poolside cabana seating is unavailable at {$property->name} because swimming pool facilities are disabled for this property.");
        }

        $stayBooking = ! empty($payload['stay_booking_id'])
            ? Booking::query()->find((int) $payload['stay_booking_id'])
            : null;

        return DB::transaction(function () use ($payload, $property, $date, $timeSlot, $partySize, $seatingZone, $stayBooking, $actor): RestaurantTableBooking {
            $reservedTableIds = RestaurantTableBooking::query()
                ->where('property_id', $property->id)
                ->whereDate('reservation_date', $date)
                ->where('time_slot', $timeSlot)
                ->whereIn('status', ['confirmed', 'seated'])
                ->pluck('restaurant_table_id')
                ->filter()
                ->all();

            $candidateTable = RestaurantTable::query()
                ->where('property_id', $property->id)
                ->where('is_active', true)
                ->when(! $property->hasSwimmingPool(), fn ($q) => $q->where('seating_zone', '!=', 'poolside_cabana'))
                ->where('capacity', '>=', $partySize)
                ->when(! empty($reservedTableIds), fn ($q) => $q->whereNotIn('id', $reservedTableIds))
                ->orderByRaw('CASE WHEN seating_zone = ? THEN 0 ELSE 1 END', [$seatingZone])
                ->orderBy('capacity')
                ->first();

            $code = 'TBL-'.now()->format('Ymd').'-'.strtoupper(Str::random(5));

            $booking = RestaurantTableBooking::query()->create([
                'booking_code' => $code,
                'organization_id' => $property->organization_id,
                'property_id' => $property->id,
                'restaurant_table_id' => $candidateTable?->id,
                'user_id' => $actor?->id,
                'guest_id' => $stayBooking?->guest_id ?? $actor?->guest_id,
                'stay_booking_id' => $stayBooking?->id,
                'guest_name' => trim((string) ($payload['guest_name'] ?? $actor?->name ?? 'Dining Guest')),
                'guest_phone' => trim((string) ($payload['guest_phone'] ?? $actor?->phone ?? '+91 00000 00000')),
                'guest_email' => trim((string) ($payload['guest_email'] ?? $actor?->email ?? '')) ?: null,
                'reservation_date' => $date,
                'time_slot' => $timeSlot,
                'party_size' => $partySize,
                'seating_zone' => $candidateTable?->seating_zone ?? $seatingZone,
                'occasion' => ! empty($payload['occasion']) ? trim((string) $payload['occasion']) : null,
                'preorder_json' => $payload['preorder_json'] ?? null,
                'special_requests' => ! empty($payload['special_requests']) ? trim((string) $payload['special_requests']) : null,
                'status' => 'confirmed',
            ]);

            $this->audit->record('dining.table_booked', $actor, $property->organization_id, $property->id, $booking, null, $booking->toArray());

            return $booking->load(['table:id,table_code,name,seating_zone,capacity', 'property:id,code,name']);
        });
    }

    public function bookActivityPass(array $payload, ?User $actor = null): ActivityBooking
    {
        $activity = PropertyActivity::query()->with('property')->findOrFail((int) ($payload['property_activity_id'] ?? 0));
        if (! $activity->is_active) {
            throw new InvalidArgumentException('Selected activity is currently paused.');
        }

        $property = $activity->property;
        if ($activity->activity_type === 'swimming_pool' && $property && ! $property->hasSwimmingPool()) {
            throw new InvalidArgumentException("Swimming pool passes are disabled for {$property->name} because this property does not have a swimming pool.");
        }
        $date = Carbon::parse((string) $payload['activity_date'])->toDateString();
        $timeSlot = trim((string) ($payload['time_slot'] ?? ($activity->slot_times_json[0] ?? '09:00 AM')));
        $participants = max(1, (int) ($payload['participants'] ?? 1));
        $paymentMode = (string) ($payload['payment_mode'] ?? 'upi');

        $stayBooking = null;
        if (! empty($payload['stay_booking_id'])) {
            $stayBooking = Booking::query()->findOrFail((int) $payload['stay_booking_id']);
            if (! in_array($stayBooking->status, [BookingStatus::CheckedIn, BookingStatus::Confirmed], true)) {
                throw new InvalidArgumentException('Linked stay must be Checked-In or Confirmed.');
            }
        } elseif ($paymentMode === 'post_to_folio') {
            throw new InvalidArgumentException('Posting activity fees to Room Folio requires a linked stay reservation.');
        }

        return DB::transaction(function () use ($payload, $activity, $property, $date, $timeSlot, $participants, $paymentMode, $stayBooking, $actor): ActivityBooking {
            $alreadyBooked = (int) ActivityBooking::query()
                ->where('property_activity_id', $activity->id)
                ->whereDate('activity_date', $date)
                ->where('time_slot', $timeSlot)
                ->whereIn('status', ['confirmed', 'checked_in'])
                ->sum('participants');

            if (($alreadyBooked + $participants) > $activity->capacity_per_slot) {
                $remaining = max(0, $activity->capacity_per_slot - $alreadyBooked);
                throw new InvalidArgumentException("Only {$remaining} spot(s) left in {$activity->name} for {$timeSlot} on {$date}.");
            }

            $unitRate = $stayBooking ? (float) $activity->checked_in_guest_price : (float) $activity->price_per_person;
            $subtotal = round($unitRate * $participants, 2);
            $taxAmount = round($subtotal * ((float) $activity->tax_rate / 100), 2);
            $totalAmount = round($subtotal + $taxAmount, 2);

            $paymentStatus = match (true) {
                $totalAmount <= 0 => 'complimentary',
                $paymentMode === 'post_to_folio' => 'posted_to_folio',
                in_array($paymentMode, ['upi', 'card'], true) => 'paid',
                default => 'pending',
            };

            $passNumber = 'ACT-'.now()->format('Ymd').'-'.strtoupper(Str::random(5));

            $booking = ActivityBooking::query()->create([
                'pass_number' => $passNumber,
                'organization_id' => $property->organization_id,
                'property_id' => $property->id,
                'property_activity_id' => $activity->id,
                'user_id' => $actor?->id,
                'guest_id' => $stayBooking?->guest_id ?? $actor?->guest_id,
                'stay_booking_id' => $stayBooking?->id,
                'guest_name' => trim((string) ($payload['guest_name'] ?? $stayBooking?->guest?->full_name ?? $actor?->name ?? 'Activity Guest')),
                'guest_phone' => trim((string) ($payload['guest_phone'] ?? $stayBooking?->guest?->phone ?? $actor?->phone ?? '+91 00000 00000')),
                'guest_email' => trim((string) ($payload['guest_email'] ?? $stayBooking?->guest?->email ?? $actor?->email ?? '')) ?: null,
                'activity_date' => $date,
                'time_slot' => $timeSlot,
                'participants' => $participants,
                'zone_spot_label' => trim((string) ($payload['zone_spot_label'] ?? $activity->zone_label)),
                'payment_mode' => $totalAmount <= 0 ? 'complimentary' : $paymentMode,
                'payment_status' => $paymentStatus,
                'subtotal_amount' => $subtotal,
                'tax_amount' => $taxAmount,
                'total_amount' => $totalAmount,
                'status' => 'confirmed',
                'notes' => ! empty($payload['notes']) ? trim((string) $payload['notes']) : (! empty($payload['special_notes']) ? trim((string) $payload['special_notes']) : null),
            ]);

            if ($stayBooking && $paymentMode === 'post_to_folio' && $subtotal > 0) {
                $folioItem = $this->billing->addFolioCharge(
                    $stayBooking,
                    'activity_experience',
                    "Activity Pass {$passNumber} · {$activity->name} ({$participants} guest)",
                    1,
                    $subtotal,
                    (float) $activity->tax_rate,
                    $actor
                );
                $booking->update(['folio_item_id' => $folioItem->id]);
            }

            $this->audit->record('activities.pass_booked', $actor, $property->organization_id, $property->id, $booking, null, $booking->toArray());

            return $booking->load(['activity', 'property:id,code,name', 'stayBooking:id,booking_number']);
        });
    }

    public function updateOrderStatus(RestaurantOrder $order, string $newStatus, ?User $actor = null): RestaurantOrder
    {
        $old = $order->status;
        $updates = ['status' => $newStatus];
        if ($newStatus === 'served' && ! $order->delivered_at) {
            $updates['delivered_at'] = now();
        }
        $order->update($updates);
        $this->audit->record('dining.order_status_updated', $actor, $order->organization_id, $order->property_id, $order, ['status' => $old], ['status' => $newStatus]);

        return $order->fresh(['items', 'property']);
    }

    public function detailedModuleReport(array $propertyIds, Carbon $from, Carbon $to): array
    {
        if (empty($propertyIds)) {
            $propertyIds = [0];
        }

        $orders = RestaurantOrder::query()
            ->with(['property:id,code,name', 'items', 'stayBooking:id,booking_number'])
            ->whereIn('property_id', $propertyIds)
            ->whereBetween('created_at', [$from->copy()->startOfDay(), $to->copy()->endOfDay()])
            ->where('status', '!=', 'cancelled')
            ->latest()
            ->get();

        $tables = RestaurantTableBooking::query()
            ->with(['property:id,code,name', 'table:id,table_code,name'])
            ->whereIn('property_id', $propertyIds)
            ->whereDate('reservation_date', '>=', $from->toDateString())
            ->whereDate('reservation_date', '<=', $to->toDateString())
            ->latest()
            ->get();

        $activities = ActivityBooking::query()
            ->with(['property:id,code,name', 'activity:id,name,activity_type,zone_label', 'stayBooking:id,booking_number'])
            ->whereIn('property_id', $propertyIds)
            ->whereDate('activity_date', '>=', $from->toDateString())
            ->whereDate('activity_date', '<=', $to->toDateString())
            ->where('status', '!=', 'cancelled')
            ->latest()
            ->get();

        $fnbRevenue = round((float) $orders->sum('total_amount'), 2);
        $fnbTax = round((float) $orders->sum('tax_amount'), 2);
        $roomDeliveryRev = round((float) $orders->whereIn('delivery_zone_code', ['room', 'hostel_pod'])->sum('total_amount'), 2);
        $poolActivityDeliveryRev = round((float) $orders->whereIn('delivery_zone_code', ['swimming_pool', 'activity_zone'])->sum('total_amount'), 2);
        $folioPostedFnb = round((float) $orders->where('payment_mode', 'post_to_folio')->sum('total_amount'), 2);
        $activityRev = round((float) $activities->sum('total_amount'), 2);
        $activityTax = round((float) $activities->sum('tax_amount'), 2);

        $zoneBreakdown = $orders->groupBy('delivery_zone_code')->map(function ($group, $zone) {
            return [
                'zone' => $zone,
                'label' => $this->deliveryZones()[$zone] ?? ucfirst(str_replace('_', ' ', (string) $zone)),
                'orders_count' => $group->count(),
                'revenue' => round((float) $group->sum('total_amount'), 2),
                'folio_count' => $group->where('payment_mode', 'post_to_folio')->count(),
            ];
        })->values()->all();

        $topDishes = $orders->flatMap(fn (RestaurantOrder $o) => $o->items)
            ->groupBy('item_name')
            ->map(fn ($group, $name) => [
                'item_name' => $name,
                'qty' => (int) $group->sum('quantity'),
                'revenue' => round((float) $group->sum('line_total'), 2),
            ])
            ->sortByDesc('qty')
            ->take(10)
            ->values()
            ->all();

        $activityUtilization = $activities->groupBy('property_activity_id')->map(function ($group) {
            $first = $group->first();

            return [
                'activity_name' => $first->activity?->name ?? 'Activity',
                'activity_type' => $first->activity?->activity_type ?? 'experience',
                'property_code' => $first->property?->code ?? '',
                'bookings_count' => $group->count(),
                'participants' => (int) $group->sum('participants'),
                'revenue' => round((float) $group->sum('total_amount'), 2),
            ];
        })->values()->all();

        return [
            'kpis' => [
                'orders_count' => $orders->count(),
                'fnb_revenue' => $fnbRevenue,
                'fnb_tax' => $fnbTax,
                'room_pod_delivery_revenue' => $roomDeliveryRev,
                'pool_activity_delivery_revenue' => $poolActivityDeliveryRev,
                'folio_posted_fnb' => $folioPostedFnb,
                'table_bookings_count' => $tables->where('status', '!=', 'cancelled')->count(),
                'table_covers' => (int) $tables->where('status', '!=', 'cancelled')->sum('party_size'),
                'activity_passes_count' => $activities->count(),
                'activity_participants' => (int) $activities->sum('participants'),
                'activity_revenue' => $activityRev,
                'combined_module_revenue' => round($fnbRevenue + $activityRev, 2),
                'combined_module_tax' => round($fnbTax + $activityTax, 2),
            ],
            'zone_breakdown' => $zoneBreakdown,
            'top_dishes' => $topDishes,
            'activity_utilization' => $activityUtilization,
            'orders' => $orders,
            'table_bookings' => $tables,
            'activity_bookings' => $activities,
        ];
    }
}
