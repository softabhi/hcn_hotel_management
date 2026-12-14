<?php

namespace Modules\DiningAndActivities\Livewire\Admin;

use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Models\Property;
use App\Services\AuditService;
use App\Services\ModuleManagerService;
use App\Services\PropertyContext;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;
use Modules\DiningAndActivities\Models\ActivityBooking;
use Modules\DiningAndActivities\Models\PropertyActivity;
use Modules\DiningAndActivities\Models\RestaurantMenuCategory;
use Modules\DiningAndActivities\Models\RestaurantMenuItem;
use Modules\DiningAndActivities\Models\RestaurantOrder;
use Modules\DiningAndActivities\Models\RestaurantTable;
use Modules\DiningAndActivities\Models\RestaurantTableBooking;
use Modules\DiningAndActivities\Services\DiningAndActivitiesService;
use Symfony\Component\HttpFoundation\StreamedResponse;

#[Layout('layouts.admin')]
#[Title('Restaurant, Poolside & Activities Module | HCN Control Centre')]
class DiningAndActivitiesConsole extends Component
{
    use WithFileUploads;

    public string $activeTab = 'orders';

    public string $fromDate = '';

    public string $toDate = '';

    public string $filterPropertyId = '';

    public string $filterZone = '';

    public string $filterCategoryId = '';

    // Staff Quick POS Order (with Variant, Add-Ons/Stuffings, Steward & Discount)
    public int $posPropertyId = 0;

    public string $posStayBookingId = '';

    public string $posOrderType = 'room_delivery';

    public string $posZoneCode = 'room';

    public string $posLocationLabel = '';

    public string $posStewardName = '';

    public string $posPaymentMode = 'post_to_folio';

    public int $posMenuItemId = 0;

    public string $posVariantName = '';

    /** @var array<int, string> */
    public array $posSelectedAddons = [];

    public int $posQuantity = 1;

    public string $posDiscount = '0';

    public string $posSpecialNotes = '';

    public string $posGuestName = '';

    public string $posGuestPhone = '';

    // Create Food Category
    public string $newCatName = '';

    public string $newCatMealPeriod = 'all_day';

    public string $newCatTiming = '07:00 AM – 11:00 PM';

    public int $newCatSortOrder = 10;

    public string $newCatDescription = '';

    public $newCatPhoto = null;

    // Create Menu Dish (with Optional Photo, Variants & Stuffings/Add-Ons)
    public string $newItemName = '';

    public int $newItemCategoryId = 0;

    public string $newItemDietary = 'veg';

    public string $newItemSpice = 'medium';

    public string $newItemPrice = '320';

    public string $newItemTaxRate = '5';

    public int $newItemPrepMinutes = 18;

    public string $newItemDescription = '';

    public string $newItemBadge = '';

    public string $newItemVariantsSpec = ''; // e.g. Tawa Roti:30, Butter Roti:40, Ghee Roti:50

    public string $newItemAddonsSpec = ''; // e.g. Extra Cheese:20, Paneer Stuffing:35

    public bool $newItemHostelSpecial = false;

    public bool $newItemRoomOk = true;

    public bool $newItemPoolsideOk = true;

    public $newItemPhoto = null;

    // Issue Pool / Activity Pass
    public int $actPropertyId = 0;

    public int $actId = 0;

    public string $actStayBookingId = '';

    public string $actDate = '';

    public string $actSlot = '04:30 PM';

    public int $actParticipants = 1;

    public string $actPaymentMode = 'post_to_folio';

    public string $actGuestName = '';

    public string $actGuestPhone = '';

    // Restaurant Physical Tables Master (Create / Edit / Delete)
    public ?int $editingRestaurantTableId = null;

    public int $masterTablePropertyId = 0;

    public string $masterTableCode = '';

    public string $masterTableName = '';

    public string $masterTableZone = 'indoor_dining';

    public int $masterTableCapacity = 4;

    public string $masterTableMinSpend = '0';

    public bool $masterTableActive = true;

    // Property Activities Master (Create / Edit / Delete)
    public ?int $editingActivityMasterId = null;

    public int $masterActPropertyId = 0;

    public string $masterActCode = '';

    public string $masterActName = '';

    public string $masterActType = 'wellness_spa';

    public string $masterActZone = '';

    public string $masterActHours = '08:00 AM – 09:00 PM';

    public int $masterActDuration = 60;

    public string $masterActSlotsCsv = '08:00 AM, 11:00 AM, 04:30 PM, 06:30 PM';

    public int $masterActCapacity = 12;

    public string $masterActVisitorPrice = '499';

    public string $masterActResidentPrice = '0';

    public string $masterActTaxRate = '18';

    public string $masterActDescription = '';

    public bool $masterActAllowsFood = true;

    public bool $masterActFeatured = true;

    public bool $masterActActive = true;

    // Admin View / Edit Modal for Orders, Table Bookings, Activity Passes, Menu Dishes & Categories
    public bool $showAdminModal = false;

    public string $modalMode = 'view'; // view | edit

    public string $modalEntity = ''; // order | table | activity_pass | dish | category

    public int $modalId = 0;

    public array $modalSnapshot = [];

    public string $editFieldOne = '';

    public string $editFieldTwo = '';

    public string $editFieldThree = '';

    public string $editPriceField = '0';

    public string $editTaxField = '5';

    public int $editCategoryField = 0;

    public string $editStatusField = '';

    public string $editVariantsSpec = '';

    public string $editAddonsSpec = '';

    public string $editNotesField = '';

    public bool $editActiveFlag = true;

    public $editPhotoUpload = null;

    public ?string $flashMessage = null;

    public ?string $errorMessage = null;

    public function mount(PropertyContext $context): void
    {
        $user = auth()->user();
        abort_unless(
            $user && (
                $user->isAdminOnly()
                || $user->hasRoleSlug(['property_manager'])
                || $user->hasPermission('dining.manage', $user->current_property_id)
            ),
            403
        );

        $props = $context->accessibleProperties($user);
        $this->posPropertyId = $context->activePropertyId($user) ?? ($props->first()?->id ?? 0);
        $this->actPropertyId = $this->posPropertyId;
        $this->masterTablePropertyId = $this->posPropertyId;
        $this->masterActPropertyId = $this->posPropertyId;
        $this->fromDate = now()->startOfMonth()->toDateString();
        $this->toDate = now()->endOfMonth()->toDateString();
        $this->actDate = now()->toDateString();
    }

    public function setTab(string $tab): void
    {
        if (in_array($tab, ['orders', 'tables', 'activities', 'menu', 'categories', 'reports'], true)) {
            $this->activeTab = $tab;
        }
    }

    public function updatedPosMenuItemId(): void
    {
        $this->posVariantName = '';
        $this->posSelectedAddons = [];
        $item = RestaurantMenuItem::query()->find($this->posMenuItemId);
        if ($item && is_array($item->variants_json) && ! empty($item->variants_json[0]['name'])) {
            $this->posVariantName = (string) $item->variants_json[0]['name'];
        }
    }

    /**
     * Parse "Tawa Roti:30, Butter Roti:40, Ghee Roti:50" (comma or newline separated) into structured array.
     *
     * @return array<int, array{name: string, price: float}>
     */
    public static function parseNamePriceSpec(string $spec): array
    {
        $out = [];
        $chunks = preg_split('/[\r\n,]+/', $spec) ?: [];
        foreach ($chunks as $chunk) {
            $chunk = trim($chunk);
            if ($chunk === '') {
                continue;
            }
            if (str_contains($chunk, ':')) {
                [$name, $priceStr] = explode(':', $chunk, 2);
                $cleanName = trim($name);
                $cleanPrice = (float) preg_replace('/[^0-9.]/', '', $priceStr);
                if ($cleanName !== '') {
                    $out[] = ['name' => $cleanName, 'price' => round($cleanPrice, 2)];
                }
            } else {
                $out[] = ['name' => $chunk, 'price' => 0.0];
            }
        }

        return $out;
    }

    /**
     * @param  array<int, array{name?: string, price?: float|int}>|null  $list
     */
    public static function formatNamePriceSpec(?array $list): string
    {
        if (empty($list)) {
            return '';
        }

        return collect($list)
            ->filter(fn ($row) => is_array($row) && ! empty($row['name']))
            ->map(fn ($row) => trim((string) $row['name']).':'.(float) ($row['price'] ?? 0))
            ->implode(', ');
    }

    private function storeOptionalPhoto(mixed $upload, string $folder): ?string
    {
        if ($upload && method_exists($upload, 'store')) {
            $stored = $upload->store("dining/{$folder}", 'public');
            if ($stored) {
                return '/storage/'.ltrim($stored, '/');
            }
        }

        return null;
    }

    public function enableModuleNow(ModuleManagerService $modules): void
    {
        $user = auth()->user();
        $modules->installModule(ModuleManagerService::MODULE_DINING_ACTIVITIES, true, $user->organization_id);
        $this->flashMessage = 'Dining, Poolside & Activities Module installed and enabled everywhere.';
    }

    public function placeStaffOrder(DiningAndActivitiesService $service): void
    {
        $this->validate([
            'posPropertyId' => ['required', 'integer', 'exists:properties,id'],
            'posMenuItemId' => ['required', 'integer', 'exists:restaurant_menu_items,id'],
            'posQuantity' => ['required', 'integer', 'min:1', 'max:30'],
        ]);

        try {
            $order = $service->placeFoodOrder([
                'property_id' => $this->posPropertyId,
                'stay_booking_id' => $this->posStayBookingId !== '' ? (int) $this->posStayBookingId : null,
                'order_type' => $this->posOrderType,
                'delivery_zone_code' => $this->posZoneCode,
                'delivery_location_label' => trim($this->posLocationLabel) ?: 'Front Desk Dining',
                'steward_name' => trim($this->posStewardName) ?: null,
                'payment_mode' => $this->posPaymentMode,
                'discount_amount' => max(0.0, (float) $this->posDiscount),
                'special_instructions' => trim($this->posSpecialNotes) ?: null,
                'guest_name' => trim($this->posGuestName) ?: null,
                'guest_phone' => trim($this->posGuestPhone) ?: null,
                'items' => [
                    [
                        'menu_item_id' => $this->posMenuItemId,
                        'quantity' => $this->posQuantity,
                        'variant_name' => $this->posVariantName ?: null,
                        'selected_addons' => $this->posSelectedAddons,
                        'notes' => trim($this->posSpecialNotes) ?: null,
                    ],
                ],
            ], auth()->user());

            $this->errorMessage = null;
            $this->flashMessage = "Order {$order->order_number} created ({$order->delivery_location_label}) · ₹".number_format($order->total_amount, 2).'.';
            $this->reset(['posLocationLabel', 'posGuestName', 'posGuestPhone', 'posSpecialNotes', 'posSelectedAddons']);
            $this->posDiscount = '0';
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function createFoodCategory(): void
    {
        $this->validate([
            'newCatName' => ['required', 'string', 'max:120'],
            'newCatMealPeriod' => ['required', 'string', 'max:40'],
            'newCatPhoto' => ['nullable', 'image', 'max:4096'],
        ]);

        $user = auth()->user();
        $photoUrl = $this->storeOptionalPhoto($this->newCatPhoto, 'categories');

        $cat = RestaurantMenuCategory::query()->create([
            'organization_id' => $user->organization_id,
            'name' => trim($this->newCatName),
            'slug' => Str::slug($this->newCatName).'-'.strtolower(Str::random(3)),
            'meal_period' => $this->newCatMealPeriod,
            'timing_label' => trim($this->newCatTiming) ?: 'All Day',
            'description' => trim($this->newCatDescription) ?: null,
            'image_url' => $photoUrl,
            'sort_order' => max(0, $this->newCatSortOrder),
            'is_active' => true,
        ]);

        $this->newItemCategoryId = $cat->id;
        $this->reset(['newCatName', 'newCatDescription', 'newCatPhoto']);
        $this->flashMessage = "Food Category '{$cat->name}' created.";
    }

    public function createMenuItem(): void
    {
        $this->validate([
            'newItemName' => ['required', 'string', 'max:140'],
            'newItemCategoryId' => ['required', 'integer', 'exists:restaurant_menu_categories,id'],
            'newItemPrice' => ['required', 'numeric', 'min:10'],
            'newItemPhoto' => ['nullable', 'image', 'max:5120'],
        ]);

        $user = auth()->user();
        $code = 'HCN-MNU-'.strtoupper(Str::random(4));
        $photoUrl = $this->storeOptionalPhoto($this->newItemPhoto, 'dishes');
        $variants = self::parseNamePriceSpec($this->newItemVariantsSpec);
        $addons = self::parseNamePriceSpec($this->newItemAddonsSpec);

        $item = RestaurantMenuItem::query()->create([
            'organization_id' => $user->organization_id,
            'category_id' => $this->newItemCategoryId,
            'code' => $code,
            'name' => trim($this->newItemName),
            'slug' => Str::slug($this->newItemName).'-'.strtolower(Str::random(3)),
            'description' => trim($this->newItemDescription) ?: null,
            'image_url' => $photoUrl,
            'gallery_json' => $photoUrl ? [$photoUrl] : null,
            'dietary_type' => $this->newItemDietary,
            'spice_level' => $this->newItemSpice,
            'price' => round((float) $this->newItemPrice, 2),
            'variants_json' => ! empty($variants) ? $variants : null,
            'addons_json' => ! empty($addons) ? $addons : null,
            'tax_rate' => max(0.0, (float) $this->newItemTaxRate),
            'prep_minutes' => max(3, $this->newItemPrepMinutes),
            'is_hostel_special' => $this->newItemHostelSpecial,
            'is_room_delivery_available' => $this->newItemRoomOk,
            'is_poolside_available' => $this->newItemPoolsideOk,
            'is_available' => true,
            'badge_text' => trim($this->newItemBadge) ?: null,
        ]);

        $this->flashMessage = "Dish '{$item->name}' added with ".count($variants).' variant(s) & '.count($addons).' extra add-on(s).';
        $this->reset(['newItemName', 'newItemDescription', 'newItemBadge', 'newItemVariantsSpec', 'newItemAddonsSpec', 'newItemPhoto']);
    }

    public function advanceOrderStatus(int $orderId, string $status, DiningAndActivitiesService $service): void
    {
        $order = RestaurantOrder::query()->find($orderId);
        if (! $order) {
            return;
        }
        $service->updateOrderStatus($order, $status, auth()->user());
        $this->flashMessage = "Order {$order->order_number} marked as ".strtoupper(str_replace('_', ' ', $status)).'.';
    }

    public function updateTableStatus(int $tableBookingId, string $status): void
    {
        $tb = RestaurantTableBooking::query()->find($tableBookingId);
        if ($tb) {
            $tb->update(['status' => $status]);
            $this->flashMessage = "Table Reservation {$tb->booking_code} marked as ".strtoupper($status).'.';
        }
    }

    public function bookStaffActivityPass(DiningAndActivitiesService $service): void
    {
        $this->validate([
            'actId' => ['required', 'integer', 'exists:property_activities,id'],
            'actDate' => ['required', 'date'],
            'actSlot' => ['required', 'string', 'max:24'],
            'actParticipants' => ['required', 'integer', 'min:1', 'max:20'],
        ]);

        try {
            $pass = $service->bookActivityPass([
                'property_activity_id' => $this->actId,
                'stay_booking_id' => $this->actStayBookingId !== '' ? (int) $this->actStayBookingId : null,
                'activity_date' => $this->actDate,
                'time_slot' => $this->actSlot,
                'participants' => $this->actParticipants,
                'payment_mode' => $this->actPaymentMode,
                'guest_name' => trim($this->actGuestName) ?: null,
                'guest_phone' => trim($this->actGuestPhone) ?: null,
            ], auth()->user());

            $this->errorMessage = null;
            $this->flashMessage = "Activity Pass {$pass->pass_number} issued for {$pass->activity?->name}.";
            $this->reset(['actGuestName', 'actGuestPhone']);
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function updateActivityPassStatus(int $passId, string $status): void
    {
        $ab = ActivityBooking::query()->find($passId);
        if ($ab) {
            $ab->update(['status' => $status]);
            $this->flashMessage = "Activity Pass {$ab->pass_number} marked ".strtoupper($status).'.';
        }
    }

    public function toggleMenuAvailability(int $itemId): void
    {
        $item = RestaurantMenuItem::query()->find($itemId);
        if ($item) {
            $item->update(['is_available' => ! $item->is_available]);
            $this->flashMessage = "{$item->name} marked ".($item->is_available ? 'Available' : 'Sold Out').'.';
        }
    }

    public function togglePropertySwimmingPool(int $propertyId, PropertyContext $context, AuditService $audit): void
    {
        $user = auth()->user();
        $prop = $context->assertCanAccessProperty($user, $propertyId, 'properties.view', 'dining_toggle_pool');
        abort_unless($user->isAdminOnly() || $user->hasRoleSlug(['property_manager']) || $user->hasPermission('dining.manage', $prop->id), 403);

        $next = ! $prop->hasSwimmingPool();
        $prop->update(['has_swimming_pool' => $next]);
        $audit->record('property.swimming_pool_toggled', $user, $prop->organization_id, $prop->id, $prop, null, ['has_swimming_pool' => $next]);

        if (! $next) {
            if ((int) $this->posPropertyId === (int) $prop->id && $this->posZoneCode === 'swimming_pool') {
                $this->posZoneCode = 'room';
            }
            if ((int) $this->masterTablePropertyId === (int) $prop->id && $this->masterTableZone === 'poolside_cabana') {
                $this->masterTableZone = 'indoor_dining';
            }
        }

        $this->errorMessage = null;
        $this->flashMessage = $next
            ? "Swimming Pool section ENABLED for {$prop->code} ({$prop->name})."
            : "Swimming Pool section DISABLED for {$prop->code} ({$prop->name}) — hidden on Website, POS & App.";
    }

    public function resetRestaurantTableForm(): void
    {
        $this->editingRestaurantTableId = null;
        $this->masterTableCode = '';
        $this->masterTableName = '';
        $this->masterTableZone = 'indoor_dining';
        $this->masterTableCapacity = 4;
        $this->masterTableMinSpend = '0';
        $this->masterTableActive = true;
    }

    public function editRestaurantTable(int $id, PropertyContext $context): void
    {
        $user = auth()->user();
        $table = RestaurantTable::query()->findOrFail($id);
        $context->assertCanAccessProperty($user, (int) $table->property_id, 'properties.view', 'edit_restaurant_table');

        $this->editingRestaurantTableId = $table->id;
        $this->masterTablePropertyId = (int) $table->property_id;
        $this->masterTableCode = (string) $table->table_code;
        $this->masterTableName = (string) $table->name;
        $this->masterTableZone = (string) $table->seating_zone;
        $this->masterTableCapacity = (int) $table->capacity;
        $this->masterTableMinSpend = (string) ((float) ($table->min_spend ?? 0));
        $this->masterTableActive = (bool) $table->is_active;
        $this->activeTab = 'tables';
    }

    public function saveRestaurantTable(PropertyContext $context, AuditService $audit): void
    {
        $user = auth()->user();
        $this->validate([
            'masterTablePropertyId' => ['required', 'integer', 'exists:properties,id'],
            'masterTableCode' => ['required', 'string', 'max:32'],
            'masterTableName' => ['required', 'string', 'max:120'],
            'masterTableZone' => ['required', 'string', 'max:48'],
            'masterTableCapacity' => ['required', 'integer', 'min:1', 'max:40'],
        ]);

        $prop = $context->assertCanAccessProperty($user, $this->masterTablePropertyId, 'properties.view', 'save_restaurant_table');
        if ($this->masterTableZone === 'poolside_cabana' && ! $prop->hasSwimmingPool()) {
            $this->errorMessage = "Poolside Cabana seating cannot be assigned to {$prop->name} while Swimming Pool is disabled for that property.";

            return;
        }

        $cleanCode = strtoupper(trim($this->masterTableCode));
        $duplicate = RestaurantTable::query()
            ->where('property_id', $prop->id)
            ->where('table_code', $cleanCode)
            ->when($this->editingRestaurantTableId, fn ($q) => $q->where('id', '!=', $this->editingRestaurantTableId))
            ->exists();

        if ($duplicate) {
            $this->errorMessage = "Table code '{$cleanCode}' already exists at {$prop->code}.";

            return;
        }

        $payload = [
            'organization_id' => $prop->organization_id,
            'property_id' => $prop->id,
            'table_code' => $cleanCode,
            'name' => trim($this->masterTableName),
            'seating_zone' => $this->masterTableZone,
            'capacity' => max(1, $this->masterTableCapacity),
            'min_spend' => max(0.0, round((float) $this->masterTableMinSpend, 2)),
            'is_active' => $this->masterTableActive,
        ];

        if ($this->editingRestaurantTableId) {
            $table = RestaurantTable::query()->findOrFail($this->editingRestaurantTableId);
            $context->assertCanAccessProperty($user, (int) $table->property_id, 'properties.view', 'update_restaurant_table');
            $table->update($payload);
            $audit->record('dining.restaurant_table_updated', $user, $prop->organization_id, $prop->id, $table);
            $this->flashMessage = "Restaurant Table '{$table->table_code} — {$table->name}' updated.";
        } else {
            $table = RestaurantTable::query()->create($payload);
            $audit->record('dining.restaurant_table_created', $user, $prop->organization_id, $prop->id, $table);
            $this->flashMessage = "Restaurant Table '{$table->table_code} — {$table->name}' created for {$prop->code}.";
        }

        $this->errorMessage = null;
        $this->resetRestaurantTableForm();
    }

    public function toggleRestaurantTableActive(int $id, PropertyContext $context): void
    {
        $user = auth()->user();
        $table = RestaurantTable::query()->findOrFail($id);
        $context->assertCanAccessProperty($user, (int) $table->property_id, 'properties.view', 'toggle_restaurant_table');
        $table->update(['is_active' => ! $table->is_active]);
        $this->flashMessage = "Table {$table->table_code} marked ".($table->is_active ? 'Active' : 'Inactive').'.';
    }

    public function deleteRestaurantTable(int $id, PropertyContext $context, AuditService $audit): void
    {
        $user = auth()->user();
        $table = RestaurantTable::query()->findOrFail($id);
        $context->assertCanAccessProperty($user, (int) $table->property_id, 'properties.view', 'delete_restaurant_table');

        $label = "{$table->table_code} ({$table->name})";
        $orgId = $table->organization_id;
        $propId = $table->property_id;

        RestaurantTableBooking::query()->where('restaurant_table_id', $table->id)->update(['restaurant_table_id' => null]);
        $table->delete();

        if ($this->editingRestaurantTableId === $id) {
            $this->resetRestaurantTableForm();
        }

        $audit->record('dining.restaurant_table_deleted', $user, $orgId, $propId, null, ['table' => $label], null);
        $this->flashMessage = "Restaurant Table {$label} deleted.";
    }

    public function resetActivityMasterForm(): void
    {
        $this->editingActivityMasterId = null;
        $this->masterActCode = '';
        $this->masterActName = '';
        $this->masterActType = 'wellness_spa';
        $this->masterActZone = '';
        $this->masterActHours = '08:00 AM – 09:00 PM';
        $this->masterActDuration = 60;
        $this->masterActSlotsCsv = '08:00 AM, 11:00 AM, 04:30 PM, 06:30 PM';
        $this->masterActCapacity = 12;
        $this->masterActVisitorPrice = '499';
        $this->masterActResidentPrice = '0';
        $this->masterActTaxRate = '18';
        $this->masterActDescription = '';
        $this->masterActAllowsFood = true;
        $this->masterActFeatured = true;
        $this->masterActActive = true;
    }

    public function editPropertyActivityMaster(int $id, PropertyContext $context): void
    {
        $user = auth()->user();
        $act = PropertyActivity::query()->findOrFail($id);
        $context->assertCanAccessProperty($user, (int) $act->property_id, 'properties.view', 'edit_property_activity');

        $this->editingActivityMasterId = $act->id;
        $this->masterActPropertyId = (int) $act->property_id;
        $this->masterActCode = (string) $act->code;
        $this->masterActName = (string) $act->name;
        $this->masterActType = (string) $act->activity_type;
        $this->masterActZone = (string) ($act->zone_label ?? '');
        $this->masterActHours = (string) ($act->operating_hours ?? '08:00 AM – 09:00 PM');
        $this->masterActDuration = (int) $act->duration_minutes;
        $this->masterActSlotsCsv = is_array($act->slot_times_json) ? implode(', ', $act->slot_times_json) : '09:00 AM, 04:30 PM';
        $this->masterActCapacity = (int) $act->capacity_per_slot;
        $this->masterActVisitorPrice = (string) ((float) $act->price_per_person);
        $this->masterActResidentPrice = (string) ((float) $act->checked_in_guest_price);
        $this->masterActTaxRate = (string) ((float) $act->tax_rate);
        $this->masterActDescription = (string) ($act->description ?? '');
        $this->masterActAllowsFood = (bool) $act->allows_food_delivery;
        $this->masterActFeatured = (bool) $act->is_featured;
        $this->masterActActive = (bool) $act->is_active;
        $this->activeTab = 'activities';
    }

    public function savePropertyActivityMaster(PropertyContext $context, AuditService $audit): void
    {
        $user = auth()->user();
        $this->validate([
            'masterActPropertyId' => ['required', 'integer', 'exists:properties,id'],
            'masterActName' => ['required', 'string', 'max:150'],
            'masterActType' => ['required', 'string', 'max:48'],
            'masterActDuration' => ['required', 'integer', 'min:10', 'max:720'],
            'masterActCapacity' => ['required', 'integer', 'min:1', 'max:200'],
            'masterActVisitorPrice' => ['required', 'numeric', 'min:0'],
            'masterActResidentPrice' => ['required', 'numeric', 'min:0'],
        ]);

        $prop = $context->assertCanAccessProperty($user, $this->masterActPropertyId, 'properties.view', 'save_property_activity');
        if ($this->masterActType === 'swimming_pool' && ! $prop->hasSwimmingPool()) {
            $this->errorMessage = "Cannot create/activate a Swimming Pool activity on {$prop->name} while Swimming Pool is disabled for that property. Enable the property pool first or choose another activity type.";

            return;
        }

        $slots = collect(preg_split('/[\r\n,]+/', $this->masterActSlotsCsv) ?: [])
            ->map(fn ($s) => trim((string) $s))
            ->filter()
            ->values()
            ->all();
        if (empty($slots)) {
            $slots = ['09:00 AM', '04:30 PM'];
        }

        $code = strtoupper(trim($this->masterActCode));
        if ($code === '') {
            $code = 'ACT-'.strtoupper(preg_replace('/[^A-Z0-9]/', '', $prop->code)).'-'.strtoupper(Str::random(4));
        }

        $payload = [
            'organization_id' => $prop->organization_id,
            'property_id' => $prop->id,
            'code' => $code,
            'name' => trim($this->masterActName),
            'slug' => Str::slug($this->masterActName).'-'.strtolower(Str::random(3)),
            'activity_type' => $this->masterActType,
            'zone_label' => trim($this->masterActZone) ?: trim($this->masterActName).' Zone',
            'description' => trim($this->masterActDescription) ?: null,
            'operating_hours' => trim($this->masterActHours) ?: '08:00 AM – 09:00 PM',
            'duration_minutes' => max(10, $this->masterActDuration),
            'slot_times_json' => $slots,
            'capacity_per_slot' => max(1, $this->masterActCapacity),
            'price_per_person' => max(0.0, round((float) $this->masterActVisitorPrice, 2)),
            'checked_in_guest_price' => max(0.0, round((float) $this->masterActResidentPrice, 2)),
            'tax_rate' => max(0.0, round((float) $this->masterActTaxRate, 2)),
            'allows_food_delivery' => $this->masterActAllowsFood,
            'is_featured' => $this->masterActFeatured,
            'is_active' => $this->masterActActive,
        ];

        if ($this->editingActivityMasterId) {
            $act = PropertyActivity::query()->findOrFail($this->editingActivityMasterId);
            $context->assertCanAccessProperty($user, (int) $act->property_id, 'properties.view', 'update_property_activity');
            unset($payload['slug']);
            $act->update($payload);
            $audit->record('activities.master_updated', $user, $prop->organization_id, $prop->id, $act);
            $this->flashMessage = "Activity '{$act->name}' updated.";
        } else {
            $act = PropertyActivity::query()->create($payload);
            $audit->record('activities.master_created', $user, $prop->organization_id, $prop->id, $act);
            $this->flashMessage = "Activity '{$act->name}' created for {$prop->code}.";
        }

        $this->errorMessage = null;
        $this->resetActivityMasterForm();
    }

    public function togglePropertyActivityMaster(int $id, PropertyContext $context): void
    {
        $user = auth()->user();
        $act = PropertyActivity::query()->findOrFail($id);
        $context->assertCanAccessProperty($user, (int) $act->property_id, 'properties.view', 'toggle_property_activity');
        $act->update(['is_active' => ! $act->is_active]);
        $this->flashMessage = "Activity '{$act->name}' marked ".($act->is_active ? 'Active' : 'Paused').'.';
    }

    public function deletePropertyActivityMaster(int $id, PropertyContext $context, AuditService $audit): void
    {
        $user = auth()->user();
        $act = PropertyActivity::query()->findOrFail($id);
        $context->assertCanAccessProperty($user, (int) $act->property_id, 'properties.view', 'delete_property_activity');

        $name = $act->name;
        $orgId = $act->organization_id;
        $propId = $act->property_id;

        RestaurantOrder::query()->whereIn(
            'activity_booking_id',
            ActivityBooking::query()->where('property_activity_id', $act->id)->pluck('id')
        )->update(['activity_booking_id' => null]);

        ActivityBooking::query()->where('property_activity_id', $act->id)->delete();
        $act->delete();

        if ($this->editingActivityMasterId === $id) {
            $this->resetActivityMasterForm();
        }
        if ($this->actId === $id) {
            $this->actId = 0;
        }

        $audit->record('activities.master_deleted', $user, $orgId, $propId, null, ['activity' => $name], null);
        $this->flashMessage = "Activity '{$name}' deleted.";
    }

    private function assertAdminOnly(): void
    {
        $user = auth()->user();
        abort_unless($user && $user->isAdminOnly(), 403, 'Only Admin users can inspect, edit, or delete dining & activity records.');
    }

    public function openAdminModal(string $entity, int $id, string $mode = 'view'): void
    {
        $this->assertAdminOnly();
        $this->modalEntity = $entity;
        $this->modalId = $id;
        $this->modalMode = in_array($mode, ['view', 'edit'], true) ? $mode : 'view';
        $this->modalSnapshot = [];
        $this->editPhotoUpload = null;

        if ($entity === 'order') {
            $o = RestaurantOrder::query()->with(['items', 'property:id,code,name', 'stayBooking:id,booking_number'])->findOrFail($id);
            $this->editFieldOne = $o->guest_name;
            $this->editFieldTwo = $o->delivery_location_label;
            $this->editFieldThree = (string) ($o->steward_name ?? '');
            $this->editStatusField = $o->status;
            $this->editNotesField = (string) ($o->special_instructions ?? '');
            $this->modalSnapshot = [
                'Order #' => $o->order_number,
                'Property' => $o->property?->code ?? '—',
                'Guest' => "{$o->guest_name} ({$o->guest_phone})",
                'Delivery Spot' => $o->delivery_location_label,
                'Linked Stay' => $o->stayBooking?->booking_number ?: 'Walk-In / Direct',
                'Dishes Ordered' => $o->items->map(fn ($i) => "{$i->quantity}× {$i->item_name} (₹".number_format($i->line_total, 0).')')->implode(' | '),
                'Subtotal / GST / Total' => '₹'.number_format($o->subtotal_amount, 2).' / ₹'.number_format($o->tax_amount, 2).' / ₹'.number_format($o->total_amount, 2),
                'Payment' => strtoupper($o->payment_mode).' · '.strtoupper($o->payment_status),
                'Status' => strtoupper($o->status),
            ];
        } elseif ($entity === 'table') {
            $tb = RestaurantTableBooking::query()->with(['property:id,code,name', 'table:id,name'])->findOrFail($id);
            $this->editFieldOne = $tb->guest_name;
            $this->editFieldTwo = $tb->time_slot;
            $this->editFieldThree = (string) $tb->party_size;
            $this->editStatusField = $tb->status;
            $this->editNotesField = (string) ($tb->special_requests ?? '');
            $this->modalSnapshot = [
                'Reservation #' => $tb->booking_code,
                'Guest' => "{$tb->guest_name} ({$tb->guest_phone})",
                'Date & Slot' => ($tb->reservation_date?->toDateString() ?? '')." · {$tb->time_slot}",
                'Party Size' => "{$tb->party_size} Covers",
                'Seating Zone' => $tb->table?->name ?? $tb->seating_zone,
                'Status' => strtoupper($tb->status),
            ];
        } elseif ($entity === 'activity_pass') {
            $ab = ActivityBooking::query()->with(['activity:id,name', 'property:id,code,name'])->findOrFail($id);
            $this->editFieldOne = $ab->guest_name;
            $this->editFieldTwo = $ab->time_slot;
            $this->editFieldThree = (string) $ab->participants;
            $this->editStatusField = $ab->status;
            $this->editNotesField = (string) ($ab->notes ?? '');
            $this->modalSnapshot = [
                'Pass #' => $ab->pass_number,
                'Activity' => $ab->activity?->name ?? 'Activity',
                'Guest' => "{$ab->guest_name} ({$ab->participants} Guest(s))",
                'Date & Slot' => ($ab->activity_date?->toDateString() ?? '')." · {$ab->time_slot}",
                'Total' => '₹'.number_format($ab->total_amount, 2),
                'Status' => strtoupper($ab->status),
            ];
        } elseif ($entity === 'dish') {
            $mi = RestaurantMenuItem::query()->with('category:id,name')->findOrFail($id);
            $this->editFieldOne = $mi->name;
            $this->editFieldTwo = $mi->dietary_type;
            $this->editFieldThree = (string) ($mi->badge_text ?? '');
            $this->editPriceField = (string) $mi->price;
            $this->editTaxField = (string) $mi->tax_rate;
            $this->editCategoryField = (int) $mi->category_id;
            $this->editVariantsSpec = self::formatNamePriceSpec($mi->variants_json);
            $this->editAddonsSpec = self::formatNamePriceSpec($mi->addons_json);
            $this->editNotesField = (string) ($mi->description ?? '');
            $this->editActiveFlag = (bool) $mi->is_available;
            $this->modalSnapshot = [
                'Dish Code' => $mi->code,
                'Dish Name' => $mi->name,
                'Category' => $mi->category?->name ?? '—',
                'Dietary' => strtoupper($mi->dietary_type),
                'Base Price' => '₹'.number_format($mi->price, 2)." (+ {$mi->tax_rate}% GST)",
                'Variants' => $this->editVariantsSpec ?: 'Standard Portion',
                'Stuffings / Add-Ons' => $this->editAddonsSpec ?: 'None',
                'Image' => $mi->displayImageUrl(),
            ];
        } elseif ($entity === 'category') {
            $cat = RestaurantMenuCategory::query()->withCount('items')->findOrFail($id);
            $this->editFieldOne = $cat->name;
            $this->editFieldTwo = $cat->meal_period;
            $this->editFieldThree = (string) ($cat->timing_label ?? 'All Day');
            $this->editPriceField = (string) $cat->sort_order;
            $this->editNotesField = (string) ($cat->description ?? '');
            $this->editActiveFlag = (bool) $cat->is_active;
            $this->modalSnapshot = [
                'Category Name' => $cat->name,
                'Meal Period' => $cat->meal_period,
                'Timings' => $cat->timing_label ?: 'All Day',
                'Dishes Count' => (string) $cat->items_count,
                'Sort Order' => (string) $cat->sort_order,
                'Status' => $cat->is_active ? 'Active' : 'Hidden',
            ];
        }

        $this->showAdminModal = true;
    }

    public function closeAdminModal(): void
    {
        $this->showAdminModal = false;
        $this->editPhotoUpload = null;
    }

    public function saveAdminModal(AuditService $audit): void
    {
        $this->assertAdminOnly();
        $user = auth()->user();

        if ($this->modalEntity === 'order') {
            $o = RestaurantOrder::query()->findOrFail($this->modalId);
            $o->update([
                'guest_name' => trim($this->editFieldOne) ?: $o->guest_name,
                'delivery_location_label' => trim($this->editFieldTwo) ?: $o->delivery_location_label,
                'steward_name' => trim($this->editFieldThree) ?: null,
                'status' => $this->editStatusField ?: $o->status,
                'special_instructions' => trim($this->editNotesField) ?: null,
            ]);
            $audit->record('dining.order_admin_edited', $user, $o->organization_id, $o->property_id, $o);
            $this->flashMessage = "Order {$o->order_number} updated.";
        } elseif ($this->modalEntity === 'table') {
            $tb = RestaurantTableBooking::query()->findOrFail($this->modalId);
            $tb->update([
                'guest_name' => trim($this->editFieldOne) ?: $tb->guest_name,
                'time_slot' => trim($this->editFieldTwo) ?: $tb->time_slot,
                'party_size' => max(1, (int) $this->editFieldThree),
                'status' => $this->editStatusField ?: $tb->status,
                'special_requests' => trim($this->editNotesField) ?: null,
            ]);
            $this->flashMessage = "Table Reservation {$tb->booking_code} updated.";
        } elseif ($this->modalEntity === 'activity_pass') {
            $ab = ActivityBooking::query()->findOrFail($this->modalId);
            $ab->update([
                'guest_name' => trim($this->editFieldOne) ?: $ab->guest_name,
                'time_slot' => trim($this->editFieldTwo) ?: $ab->time_slot,
                'participants' => max(1, (int) $this->editFieldThree),
                'status' => $this->editStatusField ?: $ab->status,
                'notes' => trim($this->editNotesField) ?: null,
            ]);
            $this->flashMessage = "Activity Pass {$ab->pass_number} updated.";
        } elseif ($this->modalEntity === 'dish') {
            $mi = RestaurantMenuItem::query()->findOrFail($this->modalId);
            $newPhoto = $this->storeOptionalPhoto($this->editPhotoUpload, 'dishes');
            $variants = self::parseNamePriceSpec($this->editVariantsSpec);
            $addons = self::parseNamePriceSpec($this->editAddonsSpec);
            $updates = [
                'name' => trim($this->editFieldOne) ?: $mi->name,
                'category_id' => $this->editCategoryField ?: $mi->category_id,
                'dietary_type' => $this->editFieldTwo ?: $mi->dietary_type,
                'badge_text' => trim($this->editFieldThree) ?: null,
                'price' => max(1.0, (float) $this->editPriceField),
                'tax_rate' => max(0.0, (float) $this->editTaxField),
                'variants_json' => ! empty($variants) ? $variants : null,
                'addons_json' => ! empty($addons) ? $addons : null,
                'description' => trim($this->editNotesField) ?: null,
                'is_available' => $this->editActiveFlag,
            ];
            if ($newPhoto) {
                $updates['image_url'] = $newPhoto;
                $updates['gallery_json'] = array_values(array_unique(array_merge([$newPhoto], $mi->gallery_json ?? [])));
            }
            $mi->update($updates);
            $this->flashMessage = "Dish '{$mi->name}' updated.";
        } elseif ($this->modalEntity === 'category') {
            $cat = RestaurantMenuCategory::query()->findOrFail($this->modalId);
            $newPhoto = $this->storeOptionalPhoto($this->editPhotoUpload, 'categories');
            $updates = [
                'name' => trim($this->editFieldOne) ?: $cat->name,
                'meal_period' => $this->editFieldTwo ?: $cat->meal_period,
                'timing_label' => trim($this->editFieldThree) ?: 'All Day',
                'sort_order' => max(0, (int) $this->editPriceField),
                'description' => trim($this->editNotesField) ?: null,
                'is_active' => $this->editActiveFlag,
            ];
            if ($newPhoto) {
                $updates['image_url'] = $newPhoto;
            }
            $cat->update($updates);
            $this->flashMessage = "Food Category '{$cat->name}' updated.";
        }

        $this->closeAdminModal();
    }

    public function deleteAdminEntity(string $entity, int $id, AuditService $audit): void
    {
        $this->assertAdminOnly();
        $user = auth()->user();

        if ($entity === 'order') {
            $o = RestaurantOrder::query()->findOrFail($id);
            $num = $o->order_number;
            $o->items()->delete();
            $o->kots()->delete();
            $o->delete();
            $audit->record('dining.order_deleted', $user, $user->organization_id, null, null, ['order_number' => $num], null);
            $this->flashMessage = "Dining Order {$num} deleted.";
        } elseif ($entity === 'table') {
            $tb = RestaurantTableBooking::query()->findOrFail($id);
            $code = $tb->booking_code;
            $tb->delete();
            $this->flashMessage = "Table Reservation {$code} deleted.";
        } elseif ($entity === 'activity_pass') {
            $ab = ActivityBooking::query()->findOrFail($id);
            $num = $ab->pass_number;
            $ab->delete();
            $this->flashMessage = "Activity Pass {$num} deleted.";
        } elseif ($entity === 'dish') {
            $mi = RestaurantMenuItem::query()->findOrFail($id);
            $name = $mi->name;
            $mi->delete();
            $this->flashMessage = "Menu Dish '{$name}' deleted.";
        } elseif ($entity === 'category') {
            $cat = RestaurantMenuCategory::query()->withCount('items')->findOrFail($id);
            if ($cat->items_count > 0) {
                $this->errorMessage = "Move or delete {$cat->items_count} dish(es) inside '{$cat->name}' before deleting the category.";

                return;
            }
            $name = $cat->name;
            $cat->delete();
            $this->flashMessage = "Food Category '{$name}' deleted.";
        }

        $this->closeAdminModal();
    }

    public function exportModuleReportCsv(PropertyContext $context, DiningAndActivitiesService $dining): StreamedResponse
    {
        $user = auth()->user();
        $scopeIds = $context->scopedPropertyIds($user);
        if ($this->filterPropertyId !== '' && in_array((int) $this->filterPropertyId, $scopeIds, true)) {
            $scopeIds = [(int) $this->filterPropertyId];
        }

        $report = $dining->detailedModuleReport(
            $scopeIds,
            Carbon::parse($this->fromDate ?: now()->startOfMonth()->toDateString()),
            Carbon::parse($this->toDate ?: now()->endOfMonth()->toDateString())
        );

        return response()->streamDownload(function () use ($report): void {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['--- DINING ORDERS REGISTER ---']);
            fputcsv($out, ['S.No.', 'Order #', 'Date', 'Property', 'Guest', 'Delivery Zone', 'Location Label', 'Linked Stay', 'Payment Mode', 'Subtotal', 'GST', 'Total', 'Status']);
            foreach ($report['orders'] as $idx => $o) {
                fputcsv($out, [
                    $idx + 1,
                    $o->order_number,
                    $o->created_at?->format('Y-m-d H:i'),
                    $o->property?->code,
                    $o->guest_name,
                    $o->delivery_zone_code,
                    $o->delivery_location_label,
                    $o->stayBooking?->booking_number ?? 'Walk-In / Direct',
                    $o->payment_mode,
                    $o->subtotal_amount,
                    $o->tax_amount,
                    $o->total_amount,
                    $o->status,
                ]);
            }

            fputcsv($out, []);
            fputcsv($out, ['--- SWIMMING POOL & ACTIVITIES REGISTER ---']);
            fputcsv($out, ['S.No.', 'Pass #', 'Activity', 'Property', 'Guest', 'Date', 'Slot', 'Participants', 'Payment Mode', 'Total', 'Status']);
            foreach ($report['activity_bookings'] as $idx => $ab) {
                fputcsv($out, [
                    $idx + 1,
                    $ab->pass_number,
                    $ab->activity?->name,
                    $ab->property?->code,
                    $ab->guest_name,
                    $ab->activity_date?->toDateString(),
                    $ab->time_slot,
                    $ab->participants,
                    $ab->payment_mode,
                    $ab->total_amount,
                    $ab->status,
                ]);
            }
            fclose($out);
        }, 'hcn-dining-activities-detailed-report-'.now()->format('Ymd-His').'.csv', ['Content-Type' => 'text/csv']);
    }

    public function render(
        PropertyContext $context,
        ModuleManagerService $modules,
        DiningAndActivitiesService $dining
    ): View {
        $user = auth()->user();
        $isActive = $modules->isActive(ModuleManagerService::MODULE_DINING_ACTIVITIES, $user->organization_id);
        $properties = $context->accessibleProperties($user);
        $scopeIds = $context->scopedPropertyIds($user);
        if ($this->filterPropertyId !== '' && in_array((int) $this->filterPropertyId, $scopeIds, true)) {
            $scopeIds = [(int) $this->filterPropertyId];
        }

        $categories = RestaurantMenuCategory::query()
            ->withCount('items')
            ->where('organization_id', $user->organization_id)
            ->orderBy('sort_order')
            ->get();

        if (! $this->newItemCategoryId && $categories->isNotEmpty()) {
            $this->newItemCategoryId = $categories->first()->id;
        }

        $menuItems = RestaurantMenuItem::query()
            ->with('category:id,name')
            ->where('organization_id', $user->organization_id)
            ->when($this->filterCategoryId !== '', fn ($q) => $q->where('category_id', (int) $this->filterCategoryId))
            ->orderBy('category_id')
            ->orderBy('name')
            ->get();

        if (! $this->posMenuItemId && $menuItems->isNotEmpty()) {
            $this->posMenuItemId = $menuItems->first()->id;
            $firstDish = $menuItems->first();
            if (is_array($firstDish->variants_json) && ! empty($firstDish->variants_json[0]['name'])) {
                $this->posVariantName = (string) $firstDish->variants_json[0]['name'];
            }
        }

        $selectedPosDish = RestaurantMenuItem::query()->find($this->posMenuItemId);
        $selectedPosProperty = $properties->firstWhere('id', $this->posPropertyId) ?? $properties->first();
        $selectedMasterTableProperty = $properties->firstWhere('id', $this->masterTablePropertyId ?: $this->posPropertyId) ?? $selectedPosProperty;

        $restaurantTables = RestaurantTable::query()
            ->with('property:id,code,name,has_swimming_pool')
            ->withCount('bookings')
            ->whereIn('property_id', $scopeIds ?: [0])
            ->orderBy('property_id')
            ->orderBy('table_code')
            ->get();

        $allPropertyActivities = PropertyActivity::query()
            ->with('property:id,code,name,has_swimming_pool')
            ->withCount('bookings')
            ->whereIn('property_id', $scopeIds ?: [0])
            ->orderBy('property_id')
            ->orderBy('id')
            ->get();

        $activities = $allPropertyActivities
            ->filter(fn (PropertyActivity $act): bool => $act->is_active && ! ($act->activity_type === 'swimming_pool' && $act->property && ! $act->property->hasSwimmingPool()))
            ->values();

        if ((! $this->actId || ! $activities->contains('id', $this->actId)) && $activities->isNotEmpty()) {
            $this->actId = $activities->first()->id;
        }

        $activeStays = Booking::query()
            ->with(['property:id,code,name', 'guest:id,full_name,phone', 'items.room:id,room_number', 'items.bed:id,bed_code'])
            ->whereIn('property_id', $scopeIds ?: [0])
            ->whereIn('status', [BookingStatus::CheckedIn->value, BookingStatus::Confirmed->value])
            ->latest()
            ->limit(30)
            ->get();

        $orders = RestaurantOrder::query()
            ->with(['property:id,code,name', 'items', 'kots', 'stayBooking:id,booking_number'])
            ->whereIn('property_id', $scopeIds ?: [0])
            ->when($this->filterZone !== '', fn ($q) => $q->where('delivery_zone_code', $this->filterZone))
            ->latest()
            ->limit(100)
            ->get();

        $tableBookings = RestaurantTableBooking::query()
            ->with(['property:id,code,name', 'table:id,table_code,name'])
            ->whereIn('property_id', $scopeIds ?: [0])
            ->orderByDesc('reservation_date')
            ->limit(80)
            ->get();

        $activityBookings = ActivityBooking::query()
            ->with(['property:id,code,name', 'activity:id,name,activity_type,zone_label', 'stayBooking:id,booking_number'])
            ->whereIn('property_id', $scopeIds ?: [0])
            ->orderByDesc('activity_date')
            ->limit(80)
            ->get();

        $report = $this->activeTab === 'reports'
            ? $dining->detailedModuleReport(
                $scopeIds,
                Carbon::parse($this->fromDate ?: now()->startOfMonth()->toDateString()),
                Carbon::parse($this->toDate ?: now()->endOfMonth()->toDateString())
            )
            : null;

        return view('dining-activities::admin.dining-and-activities-console', [
            'isAdminOnly' => (bool) $user?->isAdminOnly(),
            'moduleActive' => $isActive,
            'properties' => $properties,
            'categories' => $categories,
            'menuItems' => $menuItems,
            'selectedPosDish' => $selectedPosDish,
            'restaurantTables' => $restaurantTables,
            'allPropertyActivities' => $allPropertyActivities,
            'activities' => $activities,
            'activeStays' => $activeStays,
            'orders' => $orders,
            'tableBookings' => $tableBookings,
            'activityBookings' => $activityBookings,
            'report' => $report,
            'deliveryZones' => $dining->deliveryZonesForProperty($selectedPosProperty),
            'seatingZones' => $dining->seatingZonesForProperty($selectedMasterTableProperty),
        ]);
    }
}
