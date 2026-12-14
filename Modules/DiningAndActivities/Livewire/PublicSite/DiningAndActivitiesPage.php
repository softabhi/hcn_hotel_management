<?php

namespace Modules\DiningAndActivities\Livewire\PublicSite;

use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Models\Organization;
use App\Models\Property;
use App\Services\ModuleManagerService;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Modules\DiningAndActivities\Models\PropertyActivity;
use Modules\DiningAndActivities\Models\RestaurantMenuCategory;
use Modules\DiningAndActivities\Models\RestaurantMenuItem;
use Modules\DiningAndActivities\Services\DiningAndActivitiesService;

#[Layout('layouts.public')]
#[Title('Sanctuary Dining, Table Booking & Swimming Pool | HCN Hospitality')]
class DiningAndActivitiesPage extends Component
{
    public string $activeTab = 'food';

    public int $propertyId = 0;

    public string $dietFilter = 'all';

    public string $categorySlug = '';

    /**
     * @var array<string|int, array{menu_item_id: int, quantity: int, variant_name: ?string, selected_addons: array<int, string>}|int>
     */
    public array $cart = [];

    /** @var array<int, string> */
    public array $selectedVariants = [];

    /** @var array<int, array<int, string>> */
    public array $selectedAddons = [];

    public string $orderMode = 'dine_in';

    public string $deliveryZoneCode = 'room';

    public string $deliveryLocationLabel = '';

    public string $stayBookingId = '';

    public string $lookupBookingNumber = '';

    public string $lookupPhone = '';

    public string $foodPaymentMode = 'upi';

    public string $foodGuestName = '';

    public string $foodGuestPhone = '';

    public string $foodGuestEmail = '';

    public string $foodNotes = '';

    public int $tablePropertyId = 0;

    public string $tableDate = '';

    public string $tableSlot = '19:30';

    public int $tablePartySize = 2;

    public string $tableSeatingZone = 'courtyard_veranda';

    public string $tableOccasion = '';

    public string $tableGuestName = '';

    public string $tableGuestPhone = '';

    public string $tableGuestEmail = '';

    public string $tableRequests = '';

    public ?int $selectedActivityId = null;

    public string $activityDate = '';

    public string $activitySlot = '04:30 PM';

    public int $activityParticipants = 1;

    public string $activityStayBookingId = '';

    public string $activityPaymentMode = 'upi';

    public string $activityGuestName = '';

    public string $activityGuestPhone = '';

    public string $activityGuestEmail = '';

    public string $activityNotes = '';

    public ?string $flashMessage = null;

    public ?string $errorMessage = null;

    public function mount(ModuleManagerService $modules): void
    {
        $orgId = Organization::query()->value('id');
        if (! $modules->isActive(ModuleManagerService::MODULE_DINING_ACTIVITIES, $orgId)) {
            $this->redirectRoute('home', navigate: true);

            return;
        }

        $firstProp = Property::query()->active()->orderByDesc('is_featured')->first();
        $this->propertyId = $firstProp?->id ?? 0;
        $this->tablePropertyId = $this->propertyId;
        $this->tableDate = now()->addDay()->toDateString();
        $this->activityDate = now()->toDateString();

        $req = request();
        if (in_array($req->query('tab'), ['food', 'tables', 'activities'], true)) {
            $this->activeTab = (string) $req->query('tab');
        }
        if ($req->filled('zone')) {
            $this->deliveryZoneCode = (string) $req->query('zone');
            $this->orderMode = 'checked_in_delivery';
        }

        $user = Auth::user();
        if ($user) {
            $this->foodGuestName = $user->name;
            $this->foodGuestPhone = (string) ($user->phone ?? '');
            $this->foodGuestEmail = $user->email;
            $this->tableGuestName = $user->name;
            $this->tableGuestPhone = (string) ($user->phone ?? '');
            $this->tableGuestEmail = $user->email;
            $this->activityGuestName = $user->name;
            $this->activityGuestPhone = (string) ($user->phone ?? '');
            $this->activityGuestEmail = $user->email;

            if ($user->guest_id) {
                $firstStay = Booking::query()
                    ->where('guest_id', $user->guest_id)
                    ->whereIn('status', [BookingStatus::CheckedIn->value, BookingStatus::Confirmed->value])
                    ->orderByRaw("CASE WHEN status = 'checked_in' THEN 0 ELSE 1 END")
                    ->first();
                if ($firstStay) {
                    $this->stayBookingId = (string) $firstStay->id;
                    $this->activityStayBookingId = (string) $firstStay->id;
                    $this->propertyId = $firstStay->property_id;
                    $this->orderMode = 'checked_in_delivery';
                    $this->foodPaymentMode = 'post_to_folio';
                    $this->activityPaymentMode = 'post_to_folio';
                }
            }
        }
    }

    public function chooseVariant(int $menuItemId, string $variantName): void
    {
        $this->selectedVariants[$menuItemId] = $variantName;
    }

    public function toggleAddon(int $menuItemId, string $addonName): void
    {
        $current = $this->selectedAddons[$menuItemId] ?? [];
        if (in_array($addonName, $current, true)) {
            $this->selectedAddons[$menuItemId] = array_values(array_filter($current, fn (string $a): bool => $a !== $addonName));
        } else {
            $current[] = $addonName;
            $this->selectedAddons[$menuItemId] = array_values(array_unique($current));
        }
    }

    public function addToCart(int $menuItemId): void
    {
        $dish = RestaurantMenuItem::query()->find($menuItemId);
        if (! $dish) {
            return;
        }

        $variants = is_array($dish->variants_json) ? $dish->variants_json : [];
        $variantName = $this->selectedVariants[$menuItemId] ?? null;
        if (($variantName === null || $variantName === '') && ! empty($variants)) {
            $variantName = (string) ($variants[0]['name'] ?? '');
            $this->selectedVariants[$menuItemId] = $variantName;
        }

        $addons = array_values(array_filter(array_map('strval', $this->selectedAddons[$menuItemId] ?? [])));
        sort($addons);

        $lineKey = $this->buildCartLineKey($menuItemId, $variantName, $addons);

        if (isset($this->cart[$lineKey]) && is_array($this->cart[$lineKey])) {
            $this->cart[$lineKey]['quantity'] = ((int) $this->cart[$lineKey]['quantity']) + 1;
        } else {
            $this->cart[$lineKey] = [
                'menu_item_id' => $menuItemId,
                'quantity' => 1,
                'variant_name' => $variantName ?: null,
                'selected_addons' => $addons,
            ];
        }

        $this->errorMessage = null;
    }

    public function incrementCartLine(string $lineKey): void
    {
        if (isset($this->cart[$lineKey])) {
            if (is_array($this->cart[$lineKey])) {
                $this->cart[$lineKey]['quantity'] = ((int) $this->cart[$lineKey]['quantity']) + 1;
            } else {
                $this->cart[$lineKey] = ((int) $this->cart[$lineKey]) + 1;
            }
        }
    }

    public function decrementCartLine(string $lineKey): void
    {
        if (! isset($this->cart[$lineKey])) {
            return;
        }

        if (is_array($this->cart[$lineKey])) {
            $qty = ((int) $this->cart[$lineKey]['quantity']) - 1;
            if ($qty <= 0) {
                unset($this->cart[$lineKey]);
            } else {
                $this->cart[$lineKey]['quantity'] = $qty;
            }

            return;
        }

        $qty = ((int) $this->cart[$lineKey]) - 1;
        if ($qty <= 0) {
            unset($this->cart[$lineKey]);
        } else {
            $this->cart[$lineKey] = $qty;
        }
    }

    public function decrementCart(int $menuItemId): void
    {
        foreach (array_reverse(array_keys($this->cart)) as $key) {
            $entry = $this->cart[$key];
            $entryItemId = is_array($entry) ? (int) ($entry['menu_item_id'] ?? 0) : (int) $key;
            if ($entryItemId === $menuItemId) {
                $this->decrementCartLine((string) $key);

                return;
            }
        }
    }

    public function verifyStayReference(DiningAndActivitiesService $dining): void
    {
        $this->errorMessage = null;
        $matches = $dining->eligibleStaysForOrdering(Auth::user(), $this->lookupBookingNumber, $this->lookupPhone);
        if ($matches->isEmpty()) {
            $this->errorMessage = 'No active Checked-In or Confirmed reservation matched that Booking # and Phone.';

            return;
        }
        $stay = $matches->first();
        $this->stayBookingId = (string) $stay['id'];
        $this->propertyId = (int) $stay['property_id'];
        $this->orderMode = 'checked_in_delivery';
        $this->deliveryLocationLabel = $stay['unit_label'];
        $this->foodGuestName = $stay['guest_name'];
        $this->foodGuestPhone = $stay['guest_phone'];
        $this->foodGuestEmail = $stay['guest_email'];
        $this->foodPaymentMode = 'post_to_folio';
        $this->flashMessage = "Verified Stay {$stay['booking_number']} ({$stay['unit_label']}) — you can now order directly to your Room, Pod, Swimming Pool side, or Activity zone and post to Room Folio.";
    }

    public function submitFoodOrder(ModuleManagerService $modules, DiningAndActivitiesService $dining): void
    {
        abort_unless($modules->isActive(ModuleManagerService::MODULE_DINING_ACTIVITIES), 403);

        if (empty($this->cart)) {
            $this->errorMessage = 'Your tray is empty. Add at least one dish or refreshment to order.';

            return;
        }

        $this->validate([
            'propertyId' => ['required', 'integer', 'exists:properties,id'],
            'foodGuestName' => ['required_without:stayBookingId', 'nullable', 'string', 'max:120'],
            'foodGuestPhone' => ['required_without:stayBookingId', 'nullable', 'string', 'max:28'],
        ]);

        try {
            $lines = [];
            foreach ($this->cart as $key => $entry) {
                if (is_array($entry)) {
                    $lines[] = [
                        'menu_item_id' => (int) $entry['menu_item_id'],
                        'quantity' => max(1, (int) $entry['quantity']),
                        'variant_name' => $entry['variant_name'] ?? null,
                        'selected_addons' => $entry['selected_addons'] ?? [],
                    ];
                } else {
                    $lines[] = [
                        'menu_item_id' => (int) $key,
                        'quantity' => max(1, (int) $entry),
                    ];
                }
            }

            $location = trim($this->deliveryLocationLabel);
            if ($location === '') {
                $location = match ($this->deliveryZoneCode) {
                    'swimming_pool' => 'Swimming Pool Deck Lounger',
                    'activity_zone' => 'Sanctuary Activity Lounge',
                    'hostel_pod' => 'Hostel Pod Wing',
                    'hostel_cafe' => 'Hostel Café Counter',
                    default => 'Room / Front Restaurant',
                };
            }

            $order = $dining->placeFoodOrder([
                'property_id' => $this->propertyId,
                'stay_booking_id' => $this->stayBookingId !== '' ? (int) $this->stayBookingId : null,
                'order_type' => $this->orderMode === 'hostel_meal_prebook' ? 'hostel_meal_prebook' : match ($this->deliveryZoneCode) {
                    'room' => 'room_delivery',
                    'hostel_pod' => 'hostel_pod_delivery',
                    'swimming_pool' => 'poolside_delivery',
                    'activity_zone' => 'activity_zone_delivery',
                    default => 'dine_in',
                },
                'delivery_zone_code' => $this->deliveryZoneCode,
                'delivery_location_label' => $location,
                'payment_mode' => $this->stayBookingId !== '' ? $this->foodPaymentMode : ($this->foodPaymentMode === 'post_to_folio' ? 'upi' : $this->foodPaymentMode),
                'guest_name' => $this->foodGuestName,
                'guest_phone' => $this->foodGuestPhone,
                'guest_email' => $this->foodGuestEmail,
                'special_instructions' => $this->foodNotes,
                'items' => $lines,
            ], Auth::user());

            $this->cart = [];
            $this->errorMessage = null;
            $this->flashMessage = "Order {$order->order_number} confirmed for {$order->delivery_location_label} · Total ₹".number_format($order->total_amount, 2).($order->payment_mode === 'post_to_folio' ? ' (Posted to Room Folio).' : '.');
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function submitTableBooking(ModuleManagerService $modules, DiningAndActivitiesService $dining): void
    {
        abort_unless($modules->isActive(ModuleManagerService::MODULE_DINING_ACTIVITIES), 403);

        $this->validate([
            'tablePropertyId' => ['required', 'integer', 'exists:properties,id'],
            'tableDate' => ['required', 'date'],
            'tableSlot' => ['required', 'string', 'max:24'],
            'tablePartySize' => ['required', 'integer', 'min:1', 'max:20'],
            'tableGuestName' => ['required', 'string', 'min:2', 'max:120'],
            'tableGuestPhone' => ['required', 'string', 'min:8', 'max:28'],
        ]);

        try {
            $tb = $dining->createTableBooking([
                'property_id' => $this->tablePropertyId,
                'stay_booking_id' => $this->stayBookingId !== '' ? (int) $this->stayBookingId : null,
                'reservation_date' => $this->tableDate,
                'time_slot' => $this->tableSlot,
                'party_size' => $this->tablePartySize,
                'seating_zone' => $this->tableSeatingZone,
                'occasion' => $this->tableOccasion,
                'guest_name' => $this->tableGuestName,
                'guest_phone' => $this->tableGuestPhone,
                'guest_email' => $this->tableGuestEmail,
                'special_requests' => $this->tableRequests,
            ], Auth::user());

            $this->errorMessage = null;
            $this->flashMessage = "Restaurant Table Reserved ({$tb->booking_code}) at {$tb->property?->name} for {$tb->party_size} guests on {$tb->reservation_date?->format('d M Y')} at {$tb->time_slot}.";
            $this->reset(['tableOccasion', 'tableRequests']);
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function selectActivity(int $activityId): void
    {
        $act = PropertyActivity::query()->find($activityId);
        if ($act) {
            $this->selectedActivityId = $act->id;
            $slots = $act->slot_times_json ?? ['04:30 PM'];
            $this->activitySlot = (string) ($slots[0] ?? '04:30 PM');
            $this->activeTab = 'activities';
        }
    }

    public function submitActivityBooking(ModuleManagerService $modules, DiningAndActivitiesService $dining): void
    {
        abort_unless($modules->isActive(ModuleManagerService::MODULE_DINING_ACTIVITIES), 403);

        $this->validate([
            'selectedActivityId' => ['required', 'integer', 'exists:property_activities,id'],
            'activityDate' => ['required', 'date'],
            'activitySlot' => ['required', 'string', 'max:24'],
            'activityParticipants' => ['required', 'integer', 'min:1', 'max:15'],
            'activityGuestName' => ['required_without:activityStayBookingId', 'nullable', 'string', 'max:120'],
            'activityGuestPhone' => ['required_without:activityStayBookingId', 'nullable', 'string', 'max:28'],
        ]);

        try {
            $pass = $dining->bookActivityPass([
                'property_activity_id' => $this->selectedActivityId,
                'stay_booking_id' => $this->activityStayBookingId !== '' ? (int) $this->activityStayBookingId : null,
                'activity_date' => $this->activityDate,
                'time_slot' => $this->activitySlot,
                'participants' => $this->activityParticipants,
                'payment_mode' => $this->activityStayBookingId !== '' ? $this->activityPaymentMode : ($this->activityPaymentMode === 'post_to_folio' ? 'upi' : $this->activityPaymentMode),
                'guest_name' => $this->activityGuestName,
                'guest_phone' => $this->activityGuestPhone,
                'guest_email' => $this->activityGuestEmail,
                'notes' => $this->activityNotes,
            ], Auth::user());

            $this->errorMessage = null;
            $this->flashMessage = "Activity Pass {$pass->pass_number} Confirmed for {$pass->activity?->name} ({$pass->time_slot}). Feel free to order poolside dishes directly to '{$pass->zone_spot_label}'!";
            $this->reset(['activityNotes']);
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function render(ModuleManagerService $modules, DiningAndActivitiesService $dining): View
    {
        $orgId = Organization::query()->value('id');
        if (! $modules->isActive(ModuleManagerService::MODULE_DINING_ACTIVITIES, $orgId)) {
            return view('dining-activities::public-site.dining-and-activities-disabled');
        }

        $properties = Property::query()->active()->orderByDesc('is_featured')->get();
        $selectedProperty = $properties->firstWhere('id', $this->propertyId) ?? $properties->first();
        $selectedTableProperty = $properties->firstWhere('id', $this->tablePropertyId) ?? $selectedProperty;
        $selectedPropertyHasPool = $selectedProperty ? $selectedProperty->hasSwimmingPool() : true;
        $tablePropertyHasPool = $selectedTableProperty ? $selectedTableProperty->hasSwimmingPool() : true;
        $anyPropertyHasPool = $properties->isEmpty() ? true : $properties->contains(fn (Property $p): bool => $p->hasSwimmingPool());

        if (! $selectedPropertyHasPool) {
            if ($this->deliveryZoneCode === 'swimming_pool') {
                $this->deliveryZoneCode = 'room';
            }
            if ($this->dietFilter === 'poolside') {
                $this->dietFilter = 'all';
            }
        }
        if (! $tablePropertyHasPool && $this->tableSeatingZone === 'poolside_cabana') {
            $this->tableSeatingZone = 'courtyard_veranda';
        }

        $categories = RestaurantMenuCategory::query()->where('is_active', true)->orderBy('sort_order')->get();

        $menuItems = RestaurantMenuItem::query()
            ->with('category:id,name,slug')
            ->where('is_available', true)
            ->when($this->propertyId > 0, fn ($q) => $q->where(fn ($sub) => $sub->whereNull('property_id')->orWhere('property_id', $this->propertyId)))
            ->when($this->categorySlug !== '', fn ($q) => $q->whereHas('category', fn ($cq) => $cq->where('slug', $this->categorySlug)))
            ->when($this->dietFilter === 'veg', fn ($q) => $q->whereIn('dietary_type', ['veg', 'vegan']))
            ->when($this->dietFilter === 'non_veg', fn ($q) => $q->whereIn('dietary_type', ['non_veg', 'egg']))
            ->when($this->dietFilter === 'hostel', fn ($q) => $q->where('is_hostel_special', true))
            ->when($this->dietFilter === 'poolside', fn ($q) => $q->where('is_poolside_available', true))
            ->orderByDesc('is_featured')
            ->orderBy('category_id')
            ->get();

        $activities = PropertyActivity::query()
            ->with('property:id,code,name,area,has_swimming_pool')
            ->where('is_active', true)
            ->orderByDesc('is_featured')
            ->orderBy('id')
            ->get()
            ->filter(fn (PropertyActivity $act): bool => ! ($act->activity_type === 'swimming_pool' && $act->property && ! $act->property->hasSwimmingPool()))
            ->values();

        if ((! $this->selectedActivityId || ! $activities->contains('id', $this->selectedActivityId)) && $activities->isNotEmpty()) {
            $this->selectedActivityId = $activities->first()->id;
            $this->activitySlot = (string) (($activities->first()->slot_times_json ?? ['04:30 PM'])[0] ?? '04:30 PM');
        } elseif ($activities->isEmpty()) {
            $this->selectedActivityId = null;
        }

        $eligibleStays = $dining->eligibleStaysForOrdering(Auth::user(), $this->lookupBookingNumber ?: null, $this->lookupPhone ?: null);

        $cartItems = [];
        $cartSubtotal = 0.0;
        $cartTax = 0.0;
        $dishCartQuantities = [];

        if (! empty($this->cart)) {
            $itemIds = [];
            foreach ($this->cart as $key => $entry) {
                $itemIds[] = is_array($entry) ? (int) ($entry['menu_item_id'] ?? 0) : (int) $key;
            }
            $indexed = RestaurantMenuItem::query()->whereIn('id', array_unique($itemIds))->get()->keyBy('id');

            foreach ($this->cart as $key => $entry) {
                $itemId = is_array($entry) ? (int) ($entry['menu_item_id'] ?? 0) : (int) $key;
                $qty = is_array($entry) ? max(1, (int) ($entry['quantity'] ?? 1)) : max(1, (int) $entry);
                $variantName = is_array($entry) ? ($entry['variant_name'] ?? null) : null;
                $addonNames = is_array($entry) ? ($entry['selected_addons'] ?? []) : [];

                $item = $indexed->get($itemId);
                if (! $item) {
                    continue;
                }

                $unitPrice = (float) $item->price;
                if ($variantName && is_array($item->variants_json)) {
                    foreach ($item->variants_json as $v) {
                        if (strcasecmp((string) ($v['name'] ?? ''), (string) $variantName) === 0) {
                            $unitPrice = (float) ($v['price'] ?? $unitPrice);
                            break;
                        }
                    }
                }

                $addonTotal = 0.0;
                $matchedAddons = [];
                if (! empty($addonNames) && is_array($item->addons_json)) {
                    foreach ($item->addons_json as $ad) {
                        $adName = (string) ($ad['name'] ?? '');
                        if (in_array($adName, $addonNames, true)) {
                            $adPrice = (float) ($ad['price'] ?? 0);
                            $addonTotal += $adPrice;
                            $matchedAddons[] = "{$adName} (+₹".number_format($adPrice, 0).')';
                        }
                    }
                }

                $effectiveUnitPrice = round($unitPrice + $addonTotal, 2);
                $lineSub = round($effectiveUnitPrice * $qty, 2);
                $lineTax = round($lineSub * (((float) $item->tax_rate) / 100), 2);
                $cartSubtotal += $lineSub;
                $cartTax += $lineTax;
                $dishCartQuantities[$itemId] = ($dishCartQuantities[$itemId] ?? 0) + $qty;

                $cartItems[] = [
                    'key' => (string) $key,
                    'item' => $item,
                    'qty' => $qty,
                    'variant_name' => $variantName,
                    'addons_label' => implode(', ', $matchedAddons),
                    'unit_price' => $effectiveUnitPrice,
                    'line_total' => $lineSub,
                ];
            }
        }

        return view('dining-activities::public-site.dining-and-activities-page', [
            'properties' => $properties,
            'selectedPropertyHasPool' => $selectedPropertyHasPool,
            'tablePropertyHasPool' => $tablePropertyHasPool,
            'anyPropertyHasPool' => $anyPropertyHasPool,
            'categories' => $categories,
            'menuItems' => $menuItems,
            'activities' => $activities,
            'selectedActivity' => $activities->firstWhere('id', $this->selectedActivityId),
            'eligibleStays' => $eligibleStays,
            'seatingZones' => $dining->seatingZonesForProperty($selectedTableProperty),
            'deliveryZones' => $dining->deliveryZonesForProperty($selectedProperty),
            'cartItems' => $cartItems,
            'dishCartQuantities' => $dishCartQuantities,
            'cartSubtotal' => round($cartSubtotal, 2),
            'cartTax' => round($cartTax, 2),
            'cartGrandTotal' => round($cartSubtotal + $cartTax, 2),
        ]);
    }

    /**
     * @param  array<int, string>  $addons
     */
    private function buildCartLineKey(int $menuItemId, ?string $variantName, array $addons): string
    {
        return $menuItemId.'|'.($variantName ?? '').'|'.implode(',', $addons);
    }
}
