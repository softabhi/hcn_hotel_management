<?php

namespace Modules\DiningAndActivities\Livewire\Admin;

use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Models\Property;
use App\Models\Room;
use App\Services\ModuleManagerService;
use App\Services\PropertyContext;
use Illuminate\Contracts\View\View;
use InvalidArgumentException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Modules\DiningAndActivities\Models\RestaurantMenuCategory;
use Modules\DiningAndActivities\Models\RestaurantMenuItem;
use Modules\DiningAndActivities\Models\RestaurantOrder;
use Modules\DiningAndActivities\Models\RestaurantTable;
use Modules\DiningAndActivities\Services\DiningAndActivitiesService;

#[Layout('layouts.admin')]
#[Title('Table & Room Running Order POS | HCN Control Centre')]
class StewardOrderPos extends Component
{
    public int $propertyId = 0;

    public string $orderSource = 'table'; // table | room | poolside

    public string $selectedTableId = '';

    public string $selectedStayBookingId = '';

    public string $selectedRoomId = '';

    public string $locationLabel = '';

    public string $guestName = '';

    public string $guestPhone = '';

    public string $orderInstructions = '';

    // Append mode: when > 0, cart items append to an existing open running order!
    public ?int $appendToOrderId = null;

    // Dish Picker & Cart State
    public string $categoryFilter = '';

    public string $dishSearch = '';

    public int $configuringDishId = 0;

    public string $configVariant = '';

    /** @var array<int, string> */
    public array $configAddons = [];

    public int $configQty = 1;

    public string $configNotes = '';

    /**
     * @var array<int, array{
     *   key: string,
     *   menu_item_id: int,
     *   name: string,
     *   unit_price: float,
     *   quantity: int,
     *   variant_name: string,
     *   selected_addons: array<int, string>,
     *   addons_price: float,
     *   notes: string
     * }>
     */
    public array $cart = [];

    // Final Bill Settlement Drawer State
    public ?int $billingOrderId = null;

    public string $billPaymentMode = 'cash';

    public string $billDiscountType = 'none'; // none | percentage | fixed

    public string $billDiscountValue = '0';

    public string $billDiscountComment = '';

    public ?string $flashMessage = null;

    public ?string $errorMessage = null;

    public ?int $lastKotPrintId = null;

    public ?int $lastBillOrderId = null;

    public function mount(PropertyContext $context, ModuleManagerService $modules): void
    {
        $user = auth()->user();
        abort_unless(
            $user && (
                $user->isAdminOnly()
                || $user->hasRoleSlug(['service_steward', 'front_desk', 'property_manager'])
                || $user->hasPermission('dining.pos', $user->current_property_id)
            ),
            403
        );
        abort_unless($modules->isActive(ModuleManagerService::MODULE_DINING_ACTIVITIES, $user->organization_id), 403);

        $props = $context->accessibleProperties($user);
        $this->propertyId = $context->activePropertyId($user) ?? ($props->first()?->id ?? 0);
    }

    public function updatedPropertyId(): void
    {
        $this->selectedTableId = '';
        $this->selectedStayBookingId = '';
        $this->selectedRoomId = '';
        $this->locationLabel = '';
        $this->appendToOrderId = null;
        $this->billingOrderId = null;

        $prop = Property::query()->find($this->propertyId);
        if ($prop && ! $prop->hasSwimmingPool() && $this->orderSource === 'poolside') {
            $this->orderSource = 'table';
        }
    }

    public function setOrderSource(string $source): void
    {
        if (in_array($source, ['table', 'room', 'poolside'], true)) {
            if ($source === 'poolside') {
                $prop = Property::query()->find($this->propertyId);
                if ($prop && ! $prop->hasSwimmingPool()) {
                    $this->errorMessage = "Swimming Pool ordering is disabled for {$prop->name}.";

                    return;
                }
            }
            $this->orderSource = $source;
            $this->appendToOrderId = null;
            $this->locationLabel = '';
            $this->selectedTableId = '';
            $this->selectedStayBookingId = '';
            $this->selectedRoomId = '';
        }
    }

    public function updatedSelectedTableId(): void
    {
        if ($this->selectedTableId === '') {
            return;
        }
        $table = RestaurantTable::query()
            ->where('property_id', $this->propertyId)
            ->find((int) $this->selectedTableId);

        if ($table) {
            $this->locationLabel = "Table {$table->table_code} — {$table->name}";
        }
    }

    public function updatedSelectedStayBookingId(): void
    {
        if ($this->selectedStayBookingId === '') {
            return;
        }
        $stay = Booking::query()
            ->with(['guest', 'items.room', 'items.bed'])
            ->where('property_id', $this->propertyId)
            ->find((int) $this->selectedStayBookingId);

        if ($stay) {
            $alloc = $stay->items->first();
            $unitText = $alloc?->bed
                ? "Pod {$alloc->bed->bed_code}"
                : ($alloc?->room ? "Room {$alloc->room->room_number}" : "Stay #{$stay->booking_number}");
            $this->locationLabel = $unitText;
            $this->guestName = (string) ($stay->guest?->full_name ?? '');
            $this->guestPhone = (string) ($stay->guest?->phone ?? '');
        }
    }

    public function updatedSelectedRoomId(): void
    {
        if ($this->selectedRoomId === '') {
            return;
        }
        $room = Room::query()
            ->where('property_id', $this->propertyId)
            ->find((int) $this->selectedRoomId);
        if ($room) {
            $this->locationLabel = "Room {$room->room_number}";
        }
    }

    public function selectRunningOrderForAppend(int $orderId): void
    {
        $order = RestaurantOrder::query()
            ->where('property_id', $this->propertyId)
            ->findOrFail($orderId);

        if (! $order->isRunningOpen()) {
            $this->errorMessage = "Order {$order->order_number} is already final-billed and closed.";

            return;
        }

        $this->appendToOrderId = $order->id;
        $this->billingOrderId = null;
        $this->locationLabel = (string) $order->delivery_location_label;
        $this->guestName = (string) $order->guest_name;
        $this->errorMessage = null;
        $this->flashMessage = "Adding items to Running Order {$order->order_number} ({$order->delivery_location_label}). Select dishes and click 'Fire Add-On KOT'.";
    }

    public function cancelAppendMode(): void
    {
        $this->appendToOrderId = null;
        $this->flashMessage = null;
    }

    public function openDishConfigurator(int $dishId): void
    {
        $dish = RestaurantMenuItem::query()->find($dishId);
        if (! $dish || ! $dish->is_available) {
            return;
        }

        $variants = is_array($dish->variants_json) ? $dish->variants_json : [];
        $addons = is_array($dish->addons_json) ? $dish->addons_json : [];

        // If dish has no variants or addons, add straight to cart in 1 tap!
        if (empty($variants) && empty($addons)) {
            $this->configuringDishId = $dish->id;
            $this->configVariant = '';
            $this->configAddons = [];
            $this->configQty = 1;
            $this->configNotes = '';
            $this->commitDishToCart();

            return;
        }

        $this->configuringDishId = $dish->id;
        $this->configVariant = ! empty($variants[0]['name']) ? (string) $variants[0]['name'] : '';
        $this->configAddons = [];
        $this->configQty = 1;
        $this->configNotes = '';
    }

    public function commitDishToCart(): void
    {
        $dish = RestaurantMenuItem::query()->find($this->configuringDishId);
        if (! $dish || ! $dish->is_available) {
            return;
        }

        $unitPrice = (float) $dish->price;
        $variants = is_array($dish->variants_json) ? $dish->variants_json : [];
        if ($this->configVariant !== '' && ! empty($variants)) {
            foreach ($variants as $v) {
                if (isset($v['name']) && strcasecmp(trim((string) $v['name']), trim($this->configVariant)) === 0) {
                    $unitPrice = (float) ($v['price'] ?? $unitPrice);
                    $this->configVariant = (string) $v['name'];
                    break;
                }
            }
        }

        $addonsPrice = 0.0;
        $cleanAddons = [];
        $addonsCatalog = is_array($dish->addons_json) ? $dish->addons_json : [];
        foreach ($this->configAddons as $selectedName) {
            foreach ($addonsCatalog as $catAddon) {
                if (isset($catAddon['name']) && strcasecmp(trim((string) $catAddon['name']), trim((string) $selectedName)) === 0) {
                    $cleanAddons[] = (string) $catAddon['name'];
                    $addonsPrice += (float) ($catAddon['price'] ?? 0);
                    break;
                }
            }
        }

        sort($cleanAddons);
        $lineKey = md5($dish->id.'|'.$this->configVariant.'|'.implode(',', $cleanAddons).'|'.trim($this->configNotes));

        foreach ($this->cart as $idx => $existing) {
            if ($existing['key'] === $lineKey) {
                $this->cart[$idx]['quantity'] += max(1, $this->configQty);
                $this->configuringDishId = 0;

                return;
            }
        }

        $this->cart[] = [
            'key' => $lineKey,
            'menu_item_id' => $dish->id,
            'name' => $dish->name,
            'unit_price' => $unitPrice,
            'quantity' => max(1, $this->configQty),
            'variant_name' => $this->configVariant,
            'selected_addons' => $cleanAddons,
            'addons_price' => $addonsPrice,
            'notes' => trim($this->configNotes),
        ];

        $this->configuringDishId = 0;
        $this->configNotes = '';
    }

    public function adjustCartQty(int $index, int $delta): void
    {
        if (! isset($this->cart[$index])) {
            return;
        }
        $next = $this->cart[$index]['quantity'] + $delta;
        if ($next <= 0) {
            unset($this->cart[$index]);
            $this->cart = array_values($this->cart);
        } else {
            $this->cart[$index]['quantity'] = $next;
        }
    }

    public function clearCart(): void
    {
        $this->cart = [];
        $this->configuringDishId = 0;
    }

    public function submitOrderOrAppend(PropertyContext $context, DiningAndActivitiesService $dining): void
    {
        $this->errorMessage = null;
        $this->flashMessage = null;

        if (empty($this->cart)) {
            $this->errorMessage = 'Add at least one dish to the cart before firing a KOT.';

            return;
        }

        $user = auth()->user();
        $context->assertCanAccessProperty($user, $this->propertyId, 'properties.view', 'steward_pos_order');

        $itemsPayload = collect($this->cart)->map(fn (array $c) => [
            'menu_item_id' => $c['menu_item_id'],
            'quantity' => $c['quantity'],
            'variant_name' => $c['variant_name'] ?: null,
            'selected_addons' => $c['selected_addons'],
            'notes' => $c['notes'] ?: null,
        ])->all();

        try {
            if ($this->appendToOrderId) {
                $runningOrder = RestaurantOrder::query()
                    ->where('property_id', $this->propertyId)
                    ->findOrFail($this->appendToOrderId);

                $addonKot = $dining->appendItemsToOrder($runningOrder, $itemsPayload, $this->orderInstructions ?: null, $user);

                $this->cart = [];
                $this->orderInstructions = '';
                $this->lastKotPrintId = $addonKot->id;
                $this->flashMessage = "Add-On KOT {$addonKot->kot_number} (Batch #{$addonKot->batch_no}) fired to Kitchen for Order {$runningOrder->order_number}!";

                return;
            }

            if (trim($this->locationLabel) === '') {
                $this->errorMessage = 'Select a Restaurant Table or Checked-In Room (or enter exact spot label) first.';

                return;
            }

            $zoneCode = match ($this->orderSource) {
                'table' => 'restaurant_table',
                'poolside' => 'swimming_pool',
                default => 'room',
            };
            $orderType = match ($this->orderSource) {
                'table' => 'dine_in',
                'poolside' => 'poolside_delivery',
                default => 'room_delivery',
            };

            $order = $dining->placeFoodOrder([
                'property_id' => $this->propertyId,
                'stay_booking_id' => $this->selectedStayBookingId !== '' ? (int) $this->selectedStayBookingId : null,
                'order_type' => $orderType,
                'delivery_zone_code' => $zoneCode,
                'delivery_location_label' => trim($this->locationLabel),
                'payment_mode' => 'running_tab',
                'guest_name' => trim($this->guestName) ?: ($this->orderSource === 'table' ? 'Dine-In Guest' : 'Resident Guest'),
                'guest_phone' => trim($this->guestPhone),
                'special_instructions' => trim($this->orderInstructions) ?: null,
                'items' => $itemsPayload,
            ], $user);

            $firstKot = $order->kots->first();
            $this->cart = [];
            $this->orderInstructions = '';
            $this->lastKotPrintId = $firstKot?->id;
            $this->flashMessage = "Running Order {$order->order_number} opened & KOT ".($firstKot?->kot_number ?? '').' sent to Kitchen! You can add more items anytime before generating the final bill.';
        } catch (InvalidArgumentException $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function openBillSettlement(int $orderId): void
    {
        $order = RestaurantOrder::query()
            ->where('property_id', $this->propertyId)
            ->findOrFail($orderId);

        $this->billingOrderId = $order->id;
        $this->appendToOrderId = null;
        $this->billPaymentMode = $order->stay_booking_id ? 'post_to_folio' : 'upi';
        $this->billDiscountType = $order->discount_type ?: 'none';
        $this->billDiscountValue = (string) ((float) ($order->discount_value ?? 0));
        $this->billDiscountComment = (string) ($order->discount_comment ?? '');
    }

    public function cancelBillSettlement(): void
    {
        $this->billingOrderId = null;
    }

    public function generateFinalBill(PropertyContext $context, DiningAndActivitiesService $dining): void
    {
        if (! $this->billingOrderId) {
            return;
        }

        $user = auth()->user();
        $order = RestaurantOrder::query()
            ->where('property_id', $this->propertyId)
            ->findOrFail($this->billingOrderId);

        $context->assertCanAccessProperty($user, (int) $order->property_id, 'properties.view', 'steward_generate_bill');

        try {
            $settled = $dining->generateOrderFinalBill($order, [
                'payment_mode' => $this->billPaymentMode,
                'discount_type' => $this->billDiscountType,
                'discount_value' => (float) $this->billDiscountValue,
                'discount_comment' => $this->billDiscountComment,
            ], $user);

            $this->billingOrderId = null;
            $this->lastBillOrderId = $settled->id;
            $this->errorMessage = null;
            $this->flashMessage = "Final Bill {$settled->bill_number} generated (₹".number_format((float) $settled->total_amount, 2).'). Ready for 80mm thermal print!';
        } catch (InvalidArgumentException $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function render(PropertyContext $context): View
    {
        $user = auth()->user();
        $properties = $context->accessibleProperties($user);
        if (! $properties->contains('id', $this->propertyId)) {
            $this->propertyId = $properties->first()?->id ?? 0;
        }

        $categories = RestaurantMenuCategory::query()
            ->where('organization_id', $user->organization_id)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $dishes = RestaurantMenuItem::query()
            ->with('category:id,name')
            ->where('organization_id', $user->organization_id)
            ->where('is_available', true)
            ->where(fn ($q) => $q->whereNull('property_id')->orWhere('property_id', $this->propertyId))
            ->when($this->categoryFilter !== '', fn ($q) => $q->where('category_id', (int) $this->categoryFilter))
            ->when($this->dishSearch !== '', fn ($q) => $q->where('name', 'like', '%'.trim($this->dishSearch).'%'))
            ->orderByDesc('is_featured')
            ->orderBy('name')
            ->get();

        $selectedProperty = $properties->firstWhere('id', $this->propertyId);
        $selectedPropertyHasPool = $selectedProperty ? $selectedProperty->hasSwimmingPool() : true;
        if (! $selectedPropertyHasPool && $this->orderSource === 'poolside') {
            $this->orderSource = 'table';
        }

        $tables = RestaurantTable::query()
            ->where('property_id', $this->propertyId)
            ->where('is_active', true)
            ->when(! $selectedPropertyHasPool, fn ($q) => $q->where('seating_zone', '!=', 'poolside_cabana'))
            ->orderBy('table_code')
            ->get();

        $activeStays = Booking::query()
            ->with(['guest:id,full_name,phone', 'items.room:id,room_number', 'items.bed:id,bed_code'])
            ->where('property_id', $this->propertyId)
            ->whereIn('status', [BookingStatus::CheckedIn->value, BookingStatus::Confirmed->value])
            ->latest()
            ->limit(60)
            ->get();

        $rooms = Room::query()
            ->where('property_id', $this->propertyId)
            ->orderBy('room_number')
            ->get();

        $runningOrders = RestaurantOrder::query()
            ->with(['items', 'kots', 'stayBooking:id,booking_number'])
            ->where('property_id', $this->propertyId)
            ->whereNull('completed_at')
            ->whereNotIn('status', ['cancelled', 'completed'])
            ->latest()
            ->limit(40)
            ->get();

        $recentBilledOrders = RestaurantOrder::query()
            ->with(['items', 'kots', 'stayBooking:id,booking_number'])
            ->where('property_id', $this->propertyId)
            ->whereNotNull('billed_at')
            ->latest('billed_at')
            ->limit(15)
            ->get();

        $configuringDish = $this->configuringDishId
            ? RestaurantMenuItem::query()->find($this->configuringDishId)
            : null;

        $billingOrder = $this->billingOrderId
            ? RestaurantOrder::query()->with(['items', 'stayBooking'])->find($this->billingOrderId)
            : null;

        $appendTargetOrder = $this->appendToOrderId
            ? RestaurantOrder::query()->find($this->appendToOrderId)
            : null;

        $cartSubtotal = collect($this->cart)->sum(fn (array $c) => ($c['unit_price'] + $c['addons_price']) * $c['quantity']);

        return view('dining-activities::admin.steward-pos', [
            'properties' => $properties,
            'selectedPropertyHasPool' => $selectedPropertyHasPool,
            'categories' => $categories,
            'dishes' => $dishes,
            'tables' => $tables,
            'activeStays' => $activeStays,
            'rooms' => $rooms,
            'runningOrders' => $runningOrders,
            'recentBilledOrders' => $recentBilledOrders,
            'configuringDish' => $configuringDish,
            'billingOrder' => $billingOrder,
            'appendTargetOrder' => $appendTargetOrder,
            'cartSubtotal' => round((float) $cartSubtotal, 2),
        ]);
    }
}
