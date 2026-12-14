<?php

namespace App\Livewire\Admin;

use App\Enums\InventoryMode;
use App\Enums\PropertyType;
use App\Models\Property;
use App\Models\TaxProfile;
use App\Services\AuditService;
use App\Services\PropertyContext;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts.admin')]
#[Title('Properties & Branding | HCN Control Centre')]
class PropertiesManager extends Component
{
    use WithFileUploads;

    public ?int $editingId = null;

    public string $code = '';

    public string $name = '';

    public string $legal_entity_name = '';

    public string $type = 'guest_house';

    public string $inventory_mode = 'room';

    public string $area = '';

    public string $city = 'Kolkata';

    public string $state = 'West Bengal';

    public string $address_line_1 = '';

    public string $contact_phone = '';

    public string $contact_email = '';

    public string $whatsapp_number = '';

    public string $gstin = '';

    public ?int $tax_profile_id = null;

    public string $short_summary = '';

    public bool $hasSwimmingPool = true;

    public $logoUpload = null;

    public ?string $existingLogoUrl = null;

    /** @var array<int, mixed> */
    public array $galleryUploads = [];

    /** @var array<int, string> */
    public array $existingGallery = [];

    public ?string $flashMessage = null;

    public ?string $errorMessage = null;

    public function mount(): void
    {
        $user = auth()->user();
        abort_unless($user && ($user->isAdminOnly() || $user->hasPermission('properties.manage', $user->current_property_id)), 403);
        $this->tax_profile_id = TaxProfile::query()->where('organization_id', $user->organization_id)->value('id');
    }

    public function editProperty(int $id, PropertyContext $context): void
    {
        $prop = $context->assertCanAccessProperty(auth()->user(), $id, 'properties.manage', 'edit_property');
        $this->editingId = $prop->id;
        $this->code = $prop->code;
        $this->name = $prop->name;
        $this->legal_entity_name = (string) $prop->legal_entity_name;
        $this->type = $prop->type->value;
        $this->inventory_mode = $prop->inventory_mode->value;
        $this->area = (string) $prop->area;
        $this->city = $prop->city;
        $this->state = $prop->state;
        $this->address_line_1 = (string) $prop->address_line_1;
        $this->contact_phone = (string) $prop->contact_phone;
        $this->contact_email = (string) $prop->contact_email;
        $this->whatsapp_number = (string) $prop->whatsapp_number;
        $this->gstin = (string) $prop->gstin;
        $this->tax_profile_id = $prop->tax_profile_id;
        $this->short_summary = (string) $prop->short_summary;
        $this->hasSwimmingPool = $prop->hasSwimmingPool();
        $this->existingLogoUrl = $prop->displayLogoUrl();
        $this->existingGallery = $prop->allGalleryImages();
        $this->logoUpload = null;
        $this->galleryUploads = [];
    }

    public function removeExistingLogo(): void
    {
        $this->existingLogoUrl = null;
        $this->logoUpload = null;
    }

    public function removeGalleryPhoto(int $index): void
    {
        if (isset($this->existingGallery[$index])) {
            unset($this->existingGallery[$index]);
            $this->existingGallery = array_values($this->existingGallery);
        }
    }

    public function resetForm(): void
    {
        $this->reset([
            'editingId', 'code', 'name', 'legal_entity_name', 'area', 'address_line_1',
            'contact_phone', 'contact_email', 'whatsapp_number', 'gstin', 'short_summary',
            'logoUpload', 'existingLogoUrl', 'galleryUploads', 'existingGallery', 'errorMessage',
        ]);
        $this->type = 'guest_house';
        $this->inventory_mode = 'room';
        $this->city = 'Kolkata';
        $this->state = 'West Bengal';
        $this->hasSwimmingPool = true;
    }

    public function saveProperty(AuditService $audit): void
    {
        $user = auth()->user();
        abort_unless($user && $user->hasPermission('properties.manage', $this->editingId), 403);

        $this->validate([
            'code' => ['required', 'string', 'max:24', 'unique:properties,code,'.$this->editingId],
            'name' => ['required', 'string', 'max:150'],
            'type' => ['required', 'in:'.implode(',', array_column(PropertyType::cases(), 'value'))],
            'inventory_mode' => ['required', 'in:'.implode(',', array_column(InventoryMode::cases(), 'value'))],
            'city' => ['required', 'string', 'max:80'],
            'contact_phone' => ['required', 'string', 'max:32'],
            'logoUpload' => ['nullable', 'image', 'max:4096'],
            'galleryUploads.*' => ['nullable', 'image', 'max:5120'],
        ]);

        $logoUrl = $this->existingLogoUrl;
        if ($this->logoUpload) {
            $storedLogo = $this->logoUpload->store('properties/logos', 'public');
            $logoUrl = '/storage/'.ltrim($storedLogo, '/');
        }

        $gallery = array_values(array_filter($this->existingGallery));
        if (! empty($this->galleryUploads)) {
            foreach ($this->galleryUploads as $photo) {
                if ($photo) {
                    $storedPath = $photo->store('properties/gallery', 'public');
                    $gallery[] = '/storage/'.ltrim($storedPath, '/');
                }
            }
        }
        $gallery = array_values(array_unique($gallery));

        $defaultHero = $this->inventory_mode === 'bed'
            ? '/images/hospitality/saltlake-pods.svg'
            : '/images/hospitality/mukundapur-suite.svg';

        $heroImage = $gallery[0] ?? $defaultHero;
        if (empty($gallery)) {
            $gallery = [$heroImage];
        }

        $payload = [
            'organization_id' => $user->organization_id,
            'tax_profile_id' => $this->tax_profile_id,
            'code' => strtoupper(trim($this->code)),
            'slug' => $this->editingId ? Property::findOrFail($this->editingId)->slug : Str::slug($this->name.'-'.$this->code),
            'name' => $this->name,
            'logo_path' => $logoUrl,
            'legal_entity_name' => $this->legal_entity_name ?: 'HCN Guest House Pvt. Ltd.',
            'type' => $this->type,
            'inventory_mode' => $this->inventory_mode,
            'area' => $this->area,
            'city' => $this->city,
            'state' => $this->state,
            'place_of_supply' => $this->state,
            'address_line_1' => $this->address_line_1,
            'contact_phone' => $this->contact_phone,
            'contact_email' => $this->contact_email,
            'whatsapp_number' => $this->whatsapp_number ?: $this->contact_phone,
            'gstin' => $this->gstin,
            'short_summary' => $this->short_summary,
            'has_swimming_pool' => $this->hasSwimmingPool,
            'hero_image' => $heroImage,
            'gallery_json' => $gallery,
        ];

        if ($this->editingId) {
            $prop = Property::query()->findOrFail($this->editingId);
            $before = $prop->only(['name', 'status', 'inventory_mode', 'logo_path', 'has_swimming_pool']);
            $prop->update($payload);
            $audit->record('property.updated', $user, $prop->organization_id, $prop->id, $prop, $before, $prop->only(['name', 'status', 'inventory_mode', 'logo_path', 'has_swimming_pool']));
            $this->flashMessage = "Updated {$prop->name} (Logo & ".count($gallery).' property photo(s) synced to Website & App).';
        } else {
            abort_unless($user->hasPermission('properties.create'), 403);
            $prop = Property::query()->create(array_merge($payload, ['status' => 'active']));
            $audit->record('property.created', $user, $prop->organization_id, $prop->id, $prop);
            $this->flashMessage = "Created property {$prop->name} ({$prop->code}) with Logo & Gallery.";
        }

        $this->resetForm();
    }

    public function toggleSwimmingPool(int $id, AuditService $audit, PropertyContext $context): void
    {
        $user = auth()->user();
        $prop = $context->assertCanAccessProperty($user, $id, 'properties.manage', 'toggle_property_pool');
        $next = ! $prop->hasSwimmingPool();
        $prop->update(['has_swimming_pool' => $next]);
        $audit->record('property.swimming_pool_toggled', $user, $prop->organization_id, $prop->id, $prop, null, ['has_swimming_pool' => $next]);
        $this->flashMessage = $next
            ? "Swimming Pool section ENABLED for {$prop->name} across Website, POS & App."
            : "Swimming Pool section DISABLED for {$prop->name} across Website, POS & App.";
    }

    public function toggleStatus(int $id, AuditService $audit, PropertyContext $context): void
    {
        $user = auth()->user();
        $prop = $context->assertCanAccessProperty($user, $id, 'properties.manage', 'toggle_property_status');
        $next = $prop->status === 'active' ? 'inactive' : 'active';
        $prop->update(['status' => $next]);
        $audit->record('property.status_changed', $user, $prop->organization_id, $prop->id, $prop, null, ['status' => $next]);
        $this->flashMessage = "{$prop->name} is now {$next}.";
    }

    public function deleteProperty(int $id, AuditService $audit): void
    {
        $user = auth()->user();
        abort_unless($user && $user->isAdminOnly(), 403);
        $prop = Property::query()->findOrFail($id);

        if ($prop->bookings()->exists()) {
            $prop->update(['status' => 'inactive']);
            $this->flashMessage = "{$prop->name} has historical bookings and was safely archived as inactive.";

            return;
        }

        $name = $prop->name;
        $audit->record('property.deleted', $user, $prop->organization_id, $prop->id, $prop);
        $prop->delete();
        $this->flashMessage = "Deleted property {$name}.";
    }

    public function render(PropertyContext $context)
    {
        $user = auth()->user();

        return view('livewire.admin.properties-manager', [
            'properties' => $context->accessibleProperties($user),
            'taxProfiles' => TaxProfile::query()->where('organization_id', $user->organization_id)->get(),
            'canCreate' => $user->hasPermission('properties.create'),
            'isAdminOnly' => $user->isAdminOnly(),
        ]);
    }
}
