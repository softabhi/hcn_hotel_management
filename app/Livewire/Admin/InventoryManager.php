<?php

namespace App\Livewire\Admin;

use App\Enums\HousekeepingStatus;
use App\Enums\UnitStatus;
use App\Models\AvailabilityBlock;
use App\Models\Bed;
use App\Models\Room;
use App\Models\RoomType;
use App\Services\AuditService;
use App\Services\InventoryImportExportService;
use App\Services\PropertyContext;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts.admin')]
#[Title('Rooms, Hostel Beds & Blocks | HCN Control Centre')]
class InventoryManager extends Component
{
    use WithFileUploads;

    public int $propertyId = 0;

    // Create Room / Dorm Category (Rich Fields + Optional Multi-Photos)
    public string $catCode = '';

    public string $catName = '';

    public string $catUnit = 'room';

    public float $catBaseRate = 2500;

    public string $catWeekendRate = '';

    public float $catExtraAdultCharge = 600;

    public float $catExtraChildCharge = 350;

    public float $catExtraBedCharge = 750;

    public int $catMaxAdults = 2;

    public int $catMaxChildren = 1;

    public string $catBedConfig = '1 King Bed';

    public string $catSizeSqft = '320';

    public string $catViewType = 'Courtyard View';

    public string $catMealPlan = 'room_only';

    public string $catDormGender = 'any';

    public string $catSmokingPolicy = 'non_smoking';

    public bool $catIsAccessible = false;

    public bool $catIsFeatured = false;

    public string $catAmenitiesCsv = 'High-Speed WiFi, Smart TV, Rain Shower, Tea Kettle';

    public string $catShortDesc = '';

    public string $catDescription = '';

    /** @var array<int, mixed> */
    public array $catPhotos = [];

    // Create Physical Room + Dorm Beds (Rich Fields + Optional Multi-Photos)
    public ?int $roomTypeId = null;

    public string $roomNumber = '';

    public string $roomFloorLabel = '1st Floor · Main Wing';

    public string $roomBedConfig = '';

    public string $roomSizeSqft = '';

    public string $roomViewType = '';

    public bool $roomIsAccessible = false;

    public bool $roomIsSmoking = false;

    public string $roomAmenitiesCsv = '';

    public string $roomNotes = '';

    public string $bedCodesCsv = '';

    /** @var array<int, mixed> */
    public array $roomPhotos = [];

    // Create Individual Dorm Bed / Pod (with Optional Multi-Photos)
    public ?int $singleBedRoomId = null;

    public string $singleBedCode = '';

    public string $singleBedType = 'bunk_lower';

    public string $singleBedGender = 'any';

    public float $singleBedRateModifier = 0;

    public bool $singleBedCurtain = true;

    public bool $singleBedLocker = true;

    public bool $singleBedLight = true;

    public string $singleBedNotes = '';

    /** @var array<int, mixed> */
    public array $bedPhotos = [];

    // Availability Block
    public ?int $blockRoomId = null;

    public ?int $blockBedId = null;

    public string $blockStart = '';

    public string $blockEnd = '';

    public string $blockReason = 'Scheduled Maintenance';

    public $csvUpload = null;

    // View / Edit Modal for Category, Room, or Bed
    public bool $showModal = false;

    public string $modalMode = 'view'; // view | edit

    public string $modalType = 'category'; // category | room | bed

    public int $editingId = 0;

    // Modal shared edit fields
    public string $editCode = '';

    public string $editName = '';

    public string $editUnit = 'room';

    public float $editBaseRate = 0;

    public string $editWeekendRate = '';

    public float $editExtraAdult = 0;

    public float $editExtraBed = 0;

    public int $editMaxAdults = 2;

    public int $editMaxChildren = 0;

    public string $editBedConfig = '';

    public string $editSizeSqft = '';

    public string $editViewType = '';

    public string $editFloorLabel = '';

    public string $editMealPlan = 'room_only';

    public string $editGenderPolicy = 'any';

    public string $editOpStatus = 'available';

    public string $editHkStatus = 'inspected';

    public float $editRateModifier = 0;

    public bool $editIsActive = true;

    public bool $editIsAccessible = false;

    public bool $editFlagOne = true;

    public bool $editFlagTwo = true;

    public string $editAmenitiesCsv = '';

    public string $editShortDesc = '';

    public string $editNotes = '';

    /** @var array<int, string> */
    public array $existingPhotos = [];

    /** @var array<int, mixed> */
    public array $editNewPhotos = [];

    public ?string $flashMessage = null;

    public ?string $errorMessage = null;

    public array $importErrors = [];

    public function mount(PropertyContext $context): void
    {
        $user = auth()->user();
        abort_unless($user->hasPermission('inventory.view', $user->current_property_id), 403);
        $props = $context->accessibleProperties($user);
        $this->propertyId = $context->activePropertyId($user) ?? ($props->first()?->id ?? 0);
        $this->blockStart = now()->toDateString();
        $this->blockEnd = now()->addDays(1)->toDateString();
    }

    /**
     * Store optional uploaded photos into public disk and return web URLs.
     *
     * @param  array<int, mixed>  $uploads
     * @return array<int, string>
     */
    private function storeUploadedPhotos(array $uploads, string $subfolder): array
    {
        $urls = [];
        foreach ($uploads as $file) {
            if ($file && method_exists($file, 'store')) {
                $stored = $file->store("inventory/{$subfolder}", 'public');
                if ($stored) {
                    $urls[] = '/storage/'.ltrim($stored, '/');
                }
            }
        }

        return $urls;
    }

    /**
     * @return array<int, string>
     */
    private function parseCsvList(string $csv): array
    {
        return array_values(array_filter(array_map('trim', explode(',', $csv)), fn ($v) => $v !== ''));
    }

    public function createRoomType(PropertyContext $context, AuditService $audit): void
    {
        $user = auth()->user();
        $prop = $context->assertCanAccessProperty($user, $this->propertyId, 'inventory.manage', 'create_room_type');

        $this->validate([
            'catCode' => ['required', 'string', 'max:24'],
            'catName' => ['required', 'string', 'max:120'],
            'catUnit' => ['required', 'in:room,bed'],
            'catBaseRate' => ['required', 'numeric', 'min:100'],
            'catMaxAdults' => ['required', 'integer', 'min:1', 'max:20'],
            'catMaxChildren' => ['nullable', 'integer', 'min:0', 'max:10'],
            'catPhotos.*' => ['nullable', 'image', 'max:5120'],
        ]);

        $uploadedUrls = $this->storeUploadedPhotos($this->catPhotos, 'categories');

        $rt = RoomType::query()->create([
            'organization_id' => $prop->organization_id,
            'property_id' => $prop->id,
            'code' => strtoupper(trim($this->catCode)),
            'slug' => Str::slug($this->catName.'-'.$this->catCode.'-'.Str::random(3)),
            'name' => trim($this->catName),
            'inventory_unit' => $this->catUnit,
            'dorm_gender_policy' => $this->catUnit === 'bed' ? $this->catDormGender : 'any',
            'base_occupancy' => $this->catUnit === 'bed' ? 1 : min(2, $this->catMaxAdults),
            'max_adults' => $this->catMaxAdults,
            'max_children' => $this->catUnit === 'bed' ? 0 : $this->catMaxChildren,
            'max_occupancy' => $this->catMaxAdults + ($this->catUnit === 'bed' ? 0 : max(1, $this->catMaxChildren)),
            'bed_configuration' => trim($this->catBedConfig) ?: ($this->catUnit === 'bed' ? 'Privacy Capsule Bunk' : '1 King Bed'),
            'room_size_sqft' => $this->catSizeSqft !== '' ? (int) $this->catSizeSqft : null,
            'view_type' => trim($this->catViewType) ?: null,
            'meal_plan_default' => $this->catMealPlan,
            'smoking_policy' => $this->catSmokingPolicy,
            'base_rate' => $this->catBaseRate,
            'weekend_rate' => $this->catWeekendRate !== '' ? (float) $this->catWeekendRate : null,
            'extra_adult_charge' => $this->catExtraAdultCharge,
            'extra_child_charge' => $this->catExtraChildCharge,
            'extra_bed_charge' => $this->catExtraBedCharge,
            'short_description' => trim($this->catShortDesc) ?: "Curated {$this->catName} sanctuary with modern comforts.",
            'description' => trim($this->catDescription) ?: null,
            'images_json' => ! empty($uploadedUrls) ? $uploadedUrls : null,
            'amenities_list_json' => $this->parseCsvList($this->catAmenitiesCsv),
            'is_accessible' => $this->catIsAccessible,
            'is_featured' => $this->catIsFeatured,
            'is_active' => true,
        ]);

        $audit->record('inventory.room_type_created', $user, $prop->organization_id, $prop->id, $rt);
        $this->reset(['catCode', 'catName', 'catShortDesc', 'catDescription', 'catPhotos', 'catWeekendRate']);
        $this->flashMessage = "Category '{$rt->name}' created".(! empty($uploadedUrls) ? ' with '.count($uploadedUrls).' photo(s).' : '.');
    }

    public function createRoomAndBeds(PropertyContext $context, AuditService $audit): void
    {
        $user = auth()->user();
        $prop = $context->assertCanAccessProperty($user, $this->propertyId, 'inventory.manage', 'create_room');

        $this->validate([
            'roomTypeId' => ['required', 'exists:room_types,id'],
            'roomNumber' => ['required', 'string', 'max:24'],
            'roomPhotos.*' => ['nullable', 'image', 'max:5120'],
            'bedPhotos.*' => ['nullable', 'image', 'max:5120'],
        ]);

        $rt = RoomType::query()->where('property_id', $prop->id)->findOrFail($this->roomTypeId);
        $roomPhotoUrls = $this->storeUploadedPhotos($this->roomPhotos, 'rooms');
        $bedPhotoUrls = $this->storeUploadedPhotos($this->bedPhotos, 'beds');

        $room = Room::query()->create([
            'organization_id' => $prop->organization_id,
            'property_id' => $prop->id,
            'room_type_id' => $rt->id,
            'room_number' => trim($this->roomNumber),
            'floor_label' => trim($this->roomFloorLabel) ?: null,
            'bed_configuration' => trim($this->roomBedConfig) ?: $rt->bed_configuration,
            'room_size_sqft' => $this->roomSizeSqft !== '' ? (int) $this->roomSizeSqft : $rt->room_size_sqft,
            'view_type' => trim($this->roomViewType) ?: $rt->view_type,
            'operational_status' => UnitStatus::Available->value,
            'housekeeping_status' => HousekeepingStatus::Inspected->value,
            'is_accessible' => $this->roomIsAccessible,
            'is_smoking_allowed' => $this->roomIsSmoking,
            'notes' => trim($this->roomNotes) ?: null,
            'images_json' => ! empty($roomPhotoUrls) ? $roomPhotoUrls : null,
            'amenities_json' => $this->roomAmenitiesCsv !== '' ? $this->parseCsvList($this->roomAmenitiesCsv) : null,
        ]);

        $createdBeds = 0;
        if ($rt->isBedInventory() && trim($this->bedCodesCsv) !== '') {
            foreach (array_filter(array_map('trim', explode(',', $this->bedCodesCsv))) as $idx => $code) {
                Bed::query()->create([
                    'organization_id' => $prop->organization_id,
                    'property_id' => $prop->id,
                    'room_id' => $room->id,
                    'bed_code' => strtoupper($code),
                    'bed_type' => $idx % 2 === 0 ? 'bunk_lower' : 'bunk_upper',
                    'gender_policy' => $rt->dorm_gender_policy ?: 'any',
                    'operational_status' => UnitStatus::Available->value,
                    'housekeeping_status' => HousekeepingStatus::Inspected->value,
                    'has_privacy_curtain' => true,
                    'has_locker' => true,
                    'has_reading_light' => true,
                    'images_json' => ! empty($bedPhotoUrls) ? $bedPhotoUrls : null,
                ]);
                $createdBeds++;
            }
        }

        $audit->record('inventory.room_created', $user, $prop->organization_id, $prop->id, $room);
        $this->reset(['roomNumber', 'bedCodesCsv', 'roomNotes', 'roomPhotos', 'bedPhotos', 'roomBedConfig', 'roomSizeSqft', 'roomViewType', 'roomAmenitiesCsv']);
        $this->flashMessage = "Added Room {$room->room_number}".($createdBeds > 0 ? " with {$createdBeds} dorm bed(s)" : '').'.';
    }

    public function createSingleBed(PropertyContext $context, AuditService $audit): void
    {
        $user = auth()->user();
        $prop = $context->assertCanAccessProperty($user, $this->propertyId, 'inventory.manage', 'create_bed');

        $this->validate([
            'singleBedRoomId' => ['required', 'exists:rooms,id'],
            'singleBedCode' => ['required', 'string', 'max:24'],
            'bedPhotos.*' => ['nullable', 'image', 'max:5120'],
        ]);

        $room = Room::query()->where('property_id', $prop->id)->findOrFail($this->singleBedRoomId);
        $bedUrls = $this->storeUploadedPhotos($this->bedPhotos, 'beds');

        $bed = Bed::query()->create([
            'organization_id' => $prop->organization_id,
            'property_id' => $prop->id,
            'room_id' => $room->id,
            'bed_code' => strtoupper(trim($this->singleBedCode)),
            'bed_type' => $this->singleBedType,
            'gender_policy' => $this->singleBedGender,
            'operational_status' => UnitStatus::Available->value,
            'housekeeping_status' => HousekeepingStatus::Inspected->value,
            'rate_modifier' => $this->singleBedRateModifier,
            'has_privacy_curtain' => $this->singleBedCurtain,
            'has_locker' => $this->singleBedLocker,
            'has_reading_light' => $this->singleBedLight,
            'notes' => trim($this->singleBedNotes) ?: null,
            'images_json' => ! empty($bedUrls) ? $bedUrls : null,
        ]);

        $audit->record('inventory.bed_created', $user, $prop->organization_id, $prop->id, $bed);
        $this->reset(['singleBedCode', 'singleBedNotes', 'bedPhotos', 'singleBedRateModifier']);
        $this->flashMessage = "Dorm Bed / Pod {$bed->bed_code} added to Room {$room->room_number}.";
    }

    public function openItemModal(string $type, int $id, string $mode = 'view'): void
    {
        $user = auth()->user();
        if ($mode === 'edit') {
            abort_unless($user && ($user->isAdminOnly() || $user->hasPermission('inventory.manage', $this->propertyId)), 403);
        }

        $this->modalType = $type;
        $this->modalMode = in_array($mode, ['view', 'edit'], true) ? $mode : 'view';
        $this->editingId = $id;
        $this->editNewPhotos = [];
        $this->errorMessage = null;

        if ($type === 'category') {
            $rt = RoomType::query()->findOrFail($id);
            $this->editCode = $rt->code;
            $this->editName = $rt->name;
            $this->editUnit = $rt->inventory_unit;
            $this->editBaseRate = (float) $rt->base_rate;
            $this->editWeekendRate = $rt->weekend_rate !== null ? (string) $rt->weekend_rate : '';
            $this->editExtraAdult = (float) $rt->extra_adult_charge;
            $this->editExtraBed = (float) $rt->extra_bed_charge;
            $this->editMaxAdults = (int) $rt->max_adults;
            $this->editMaxChildren = (int) $rt->max_children;
            $this->editBedConfig = (string) ($rt->bed_configuration ?? '');
            $this->editSizeSqft = $rt->room_size_sqft ? (string) $rt->room_size_sqft : '';
            $this->editViewType = (string) ($rt->view_type ?? '');
            $this->editMealPlan = (string) ($rt->meal_plan_default ?: 'room_only');
            $this->editGenderPolicy = (string) ($rt->dorm_gender_policy ?: 'any');
            $this->editIsActive = (bool) $rt->is_active;
            $this->editIsAccessible = (bool) $rt->is_accessible;
            $this->editAmenitiesCsv = implode(', ', $rt->amenities_list_json ?? []);
            $this->editShortDesc = (string) ($rt->short_description ?? '');
            $this->editNotes = (string) ($rt->description ?? '');
            $this->existingPhotos = is_array($rt->images_json) ? array_values($rt->images_json) : [];
        } elseif ($type === 'room') {
            $room = Room::query()->with('roomType')->findOrFail($id);
            $this->editCode = $room->room_number;
            $this->editName = $room->roomType?->name ?? 'Room';
            $this->editFloorLabel = (string) ($room->floor_label ?? '');
            $this->editBedConfig = (string) ($room->bed_configuration ?? '');
            $this->editSizeSqft = $room->room_size_sqft ? (string) $room->room_size_sqft : '';
            $this->editViewType = (string) ($room->view_type ?? '');
            $this->editOpStatus = $room->operational_status->value;
            $this->editHkStatus = $room->housekeeping_status->value;
            $this->editIsAccessible = (bool) $room->is_accessible;
            $this->editFlagOne = (bool) $room->is_smoking_allowed;
            $this->editAmenitiesCsv = implode(', ', $room->amenities_json ?? []);
            $this->editNotes = (string) ($room->notes ?? '');
            $this->existingPhotos = is_array($room->images_json) ? array_values($room->images_json) : [];
        } elseif ($type === 'bed') {
            $bed = Bed::query()->with('room.roomType')->findOrFail($id);
            $this->editCode = $bed->bed_code;
            $this->editName = "Room {$bed->room?->room_number} · ".($bed->room?->roomType?->name ?? 'Dorm');
            $this->editUnit = (string) ($bed->bed_type ?: 'bunk_lower');
            $this->editGenderPolicy = (string) ($bed->gender_policy ?: 'any');
            $this->editOpStatus = $bed->operational_status->value;
            $this->editHkStatus = $bed->housekeeping_status->value;
            $this->editRateModifier = (float) $bed->rate_modifier;
            $this->editFlagOne = (bool) $bed->has_privacy_curtain;
            $this->editFlagTwo = (bool) $bed->has_locker;
            $this->editNotes = (string) ($bed->notes ?? '');
            $this->existingPhotos = is_array($bed->images_json) ? array_values($bed->images_json) : [];
        }

        $this->showModal = true;
    }

    public function closeModal(): void
    {
        $this->showModal = false;
        $this->editNewPhotos = [];
    }

    public function removeExistingPhoto(int $index): void
    {
        if (isset($this->existingPhotos[$index])) {
            unset($this->existingPhotos[$index]);
            $this->existingPhotos = array_values($this->existingPhotos);
        }
    }

    public function saveModalChanges(PropertyContext $context, AuditService $audit): void
    {
        $user = auth()->user();
        $this->validate([
            'editNewPhotos.*' => ['nullable', 'image', 'max:5120'],
        ]);

        if ($this->modalType === 'category') {
            $rt = RoomType::query()->findOrFail($this->editingId);
            $context->assertCanAccessProperty($user, $rt->property_id, 'inventory.manage', 'edit_room_type');
            $this->validate([
                'editCode' => ['required', 'string', 'max:24'],
                'editName' => ['required', 'string', 'max:120'],
                'editBaseRate' => ['required', 'numeric', 'min:100'],
                'editMaxAdults' => ['required', 'integer', 'min:1', 'max:20'],
            ]);

            $newUrls = $this->storeUploadedPhotos($this->editNewPhotos, 'categories');
            $mergedPhotos = array_values(array_unique(array_filter(array_merge($this->existingPhotos, $newUrls))));

            $rt->update([
                'code' => strtoupper(trim($this->editCode)),
                'name' => trim($this->editName),
                'base_rate' => $this->editBaseRate,
                'weekend_rate' => $this->editWeekendRate !== '' ? (float) $this->editWeekendRate : null,
                'extra_adult_charge' => $this->editExtraAdult,
                'extra_bed_charge' => $this->editExtraBed,
                'max_adults' => $this->editMaxAdults,
                'max_children' => $this->editMaxChildren,
                'max_occupancy' => $this->editMaxAdults + max(1, $this->editMaxChildren),
                'bed_configuration' => trim($this->editBedConfig) ?: $rt->bed_configuration,
                'room_size_sqft' => $this->editSizeSqft !== '' ? (int) $this->editSizeSqft : null,
                'view_type' => trim($this->editViewType) ?: null,
                'meal_plan_default' => $this->editMealPlan,
                'dorm_gender_policy' => $this->editGenderPolicy,
                'is_active' => $this->editIsActive,
                'is_accessible' => $this->editIsAccessible,
                'amenities_list_json' => $this->parseCsvList($this->editAmenitiesCsv),
                'short_description' => trim($this->editShortDesc) ?: null,
                'description' => trim($this->editNotes) ?: null,
                'images_json' => ! empty($mergedPhotos) ? $mergedPhotos : null,
            ]);
            $audit->record('inventory.room_type_updated', $user, $rt->organization_id, $rt->property_id, $rt);
            $this->flashMessage = "Category '{$rt->name}' updated.";
        } elseif ($this->modalType === 'room') {
            $room = Room::query()->findOrFail($this->editingId);
            $context->assertCanAccessProperty($user, $room->property_id, 'inventory.manage', 'edit_room');
            $this->validate([
                'editCode' => ['required', 'string', 'max:24'],
            ]);

            $newUrls = $this->storeUploadedPhotos($this->editNewPhotos, 'rooms');
            $mergedPhotos = array_values(array_unique(array_filter(array_merge($this->existingPhotos, $newUrls))));

            $room->update([
                'room_number' => trim($this->editCode),
                'floor_label' => trim($this->editFloorLabel) ?: null,
                'bed_configuration' => trim($this->editBedConfig) ?: null,
                'room_size_sqft' => $this->editSizeSqft !== '' ? (int) $this->editSizeSqft : null,
                'view_type' => trim($this->editViewType) ?: null,
                'operational_status' => $this->editOpStatus,
                'housekeeping_status' => $this->editHkStatus,
                'is_accessible' => $this->editIsAccessible,
                'is_smoking_allowed' => $this->editFlagOne,
                'amenities_json' => $this->editAmenitiesCsv !== '' ? $this->parseCsvList($this->editAmenitiesCsv) : null,
                'notes' => trim($this->editNotes) ?: null,
                'images_json' => ! empty($mergedPhotos) ? $mergedPhotos : null,
            ]);
            $audit->record('inventory.room_updated', $user, $room->organization_id, $room->property_id, $room);
            $this->flashMessage = "Room {$room->room_number} updated.";
        } elseif ($this->modalType === 'bed') {
            $bed = Bed::query()->findOrFail($this->editingId);
            $context->assertCanAccessProperty($user, $bed->property_id, 'inventory.manage', 'edit_bed');
            $this->validate([
                'editCode' => ['required', 'string', 'max:24'],
            ]);

            $newUrls = $this->storeUploadedPhotos($this->editNewPhotos, 'beds');
            $mergedPhotos = array_values(array_unique(array_filter(array_merge($this->existingPhotos, $newUrls))));

            $bed->update([
                'bed_code' => strtoupper(trim($this->editCode)),
                'bed_type' => $this->editUnit,
                'gender_policy' => $this->editGenderPolicy,
                'operational_status' => $this->editOpStatus,
                'housekeeping_status' => $this->editHkStatus,
                'rate_modifier' => $this->editRateModifier,
                'has_privacy_curtain' => $this->editFlagOne,
                'has_locker' => $this->editFlagTwo,
                'notes' => trim($this->editNotes) ?: null,
                'images_json' => ! empty($mergedPhotos) ? $mergedPhotos : null,
            ]);
            $audit->record('inventory.bed_updated', $user, $bed->organization_id, $bed->property_id, $bed);
            $this->flashMessage = "Dorm Bed {$bed->bed_code} updated.";
        }

        $this->closeModal();
    }

    public function deleteInventoryItem(string $type, int $id, AuditService $audit): void
    {
        $user = auth()->user();
        abort_unless($user && $user->isAdminOnly(), 403, 'Only Admin users can permanently delete inventory units or categories.');

        try {
            if ($type === 'category') {
                $rt = RoomType::query()->findOrFail($id);
                $name = $rt->name;
                $orgId = $rt->organization_id;
                $propId = $rt->property_id;
                $rt->delete();
                $audit->record('inventory.room_type_deleted', $user, $orgId, $propId, null, ['id' => $id, 'name' => $name], null);
                $this->flashMessage = "Room Category '{$name}' deleted.";
            } elseif ($type === 'room') {
                $room = Room::query()->findOrFail($id);
                $num = $room->room_number;
                $orgId = $room->organization_id;
                $propId = $room->property_id;
                $room->beds()->delete();
                $room->delete();
                $audit->record('inventory.room_deleted', $user, $orgId, $propId, null, ['id' => $id, 'room_number' => $num], null);
                $this->flashMessage = "Room {$num} deleted.";
            } elseif ($type === 'bed') {
                $bed = Bed::query()->findOrFail($id);
                $code = $bed->bed_code;
                $orgId = $bed->organization_id;
                $propId = $bed->property_id;
                $bed->delete();
                $audit->record('inventory.bed_deleted', $user, $orgId, $propId, null, ['id' => $id, 'bed_code' => $code], null);
                $this->flashMessage = "Dorm Bed {$code} deleted.";
            }
            $this->closeModal();
        } catch (\Throwable $e) {
            $this->errorMessage = 'Cannot delete unit while linked to historical folios/bookings: '.$e->getMessage();
        }
    }

    public function createBlock(PropertyContext $context, AuditService $audit): void
    {
        $user = auth()->user();
        $prop = $context->assertCanAccessProperty($user, $this->propertyId, 'inventory.manage', 'create_block');

        $this->validate([
            'blockStart' => ['required', 'date'],
            'blockEnd' => ['required', 'date', 'after_or_equal:blockStart'],
            'blockReason' => ['required', 'string', 'max:150'],
        ]);

        $block = AvailabilityBlock::query()->create([
            'organization_id' => $prop->organization_id,
            'property_id' => $prop->id,
            'room_id' => $this->blockRoomId ?: null,
            'bed_id' => $this->blockBedId ?: null,
            'block_type' => 'owner_block',
            'start_date' => $this->blockStart,
            'end_date' => $this->blockEnd,
            'reason' => $this->blockReason,
            'created_by' => $user->id,
        ]);

        $audit->record('inventory.block_created', $user, $prop->organization_id, $prop->id, $block);
        $this->flashMessage = 'Availability block applied.';
    }

    public function releaseBlock(int $blockId, PropertyContext $context): void
    {
        $block = AvailabilityBlock::query()->findOrFail($blockId);
        $context->assertCanAccessProperty(auth()->user(), $block->property_id, 'inventory.manage', 'release_block');
        $block->update(['released_at' => now()]);
        $this->flashMessage = 'Block released back to sellable inventory.';
    }

    public function importCsv(PropertyContext $context, InventoryImportExportService $csvService): void
    {
        $user = auth()->user();
        $prop = $context->assertCanAccessProperty($user, $this->propertyId, 'inventory.manage', 'import_inventory_csv');

        $this->validate(['csvUpload' => ['required', 'file', 'mimes:csv,txt', 'max:2048']]);
        $result = $csvService->importPropertyRoomsCsv($prop, $this->csvUpload->get(), $user);

        $this->importErrors = $result['errors'];
        $this->flashMessage = "CSV Import completed: {$result['imported']} unit(s) upserted.";
        $this->csvUpload = null;
    }

    public function render(PropertyContext $context): View
    {
        $user = auth()->user();
        $properties = $context->accessibleProperties($user);
        if (! $properties->contains('id', $this->propertyId)) {
            $this->propertyId = $properties->first()?->id ?? 0;
        }

        $property = $properties->firstWhere('id', $this->propertyId);
        $roomTypes = $property ? RoomType::query()->where('property_id', $property->id)->get() : collect();
        $rooms = $property ? Room::query()->with(['roomType', 'beds'])->where('property_id', $property->id)->orderBy('room_number')->get() : collect();
        $beds = $property ? Bed::query()->with('room')->where('property_id', $property->id)->orderBy('bed_code')->get() : collect();
        $blocks = $property ? AvailabilityBlock::query()->with(['room', 'bed'])->where('property_id', $property->id)->whereNull('released_at')->latest()->get() : collect();

        return view('livewire.admin.inventory-manager', [
            'isAdminOnly' => (bool) $user?->isAdminOnly(),
            'canManage' => (bool) ($user?->isAdminOnly() || $user?->hasPermission('inventory.manage', $this->propertyId)),
            'properties' => $properties,
            'property' => $property,
            'roomTypes' => $roomTypes,
            'rooms' => $rooms,
            'beds' => $beds,
            'blocks' => $blocks,
            'unitStatuses' => UnitStatus::cases(),
            'hkStatuses' => HousekeepingStatus::cases(),
        ]);
    }
}
