<?php

namespace App\Livewire\Admin;

use App\Enums\BookingStatus;
use App\Models\Guest;
use App\Models\GuestIncident;
use App\Models\Property;
use App\Models\User;
use App\Services\AuditService;
use App\Services\GuestCrmService;
use App\Services\PropertyContext;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts.admin')]
#[Title('Guest CRM & Duplicate Merge | HCN Control Centre')]
class GuestCrmManager extends Component
{
    use WithFileUploads;

    public string $search = '';

    public string $vipFilter = 'all';

    // Create / Edit / View Guest Modal
    public bool $showGuestModal = false;

    public string $guestModalMode = 'create';

    public ?int $editingGuestId = null;

    public string $guestFullName = '';

    public string $guestCountryCode = '+91';

    public string $guestPhone = '';

    public string $guestEmail = '';

    public ?int $guestPrimaryPropertyId = null;

    public string $guestGender = '';

    public string $guestDob = '';

    public string $guestNationality = 'Indian';

    public string $guestCity = 'Kolkata';

    public string $guestState = 'West Bengal';

    public string $guestCountry = 'India';

    public string $guestAddress = '';

    public string $guestCompanyName = '';

    public string $guestCompanyGstin = '';

    public string $guestVipStatus = 'standard';

    public string $guestNotes = '';

    public string $guestPhotoUrl = '';

    public $guestPhotoUpload = null;

    // Merge action
    public ?int $primaryGuestId = null;

    public ?int $duplicateGuestId = null;

    // Incident note
    public ?int $incidentGuestId = null;

    public string $incidentType = 'note';

    public string $incidentSummary = '';

    public ?string $flashMessage = null;

    public ?string $errorMessage = null;

    public function mount(PropertyContext $context): void
    {
        $user = auth()->user();
        abort_unless($user->hasPermission('crm.view', $user->current_property_id), 403);
        $this->search = request()->query('search', '');
        $this->guestPrimaryPropertyId = $context->activePropertyId($user)
            ?? ($user->accessiblePropertyIds()[0] ?? Property::query()->where('organization_id', $user->organization_id)->value('id'));
    }

    public function openCreateGuestModal(PropertyContext $context): void
    {
        $user = auth()->user();
        abort_unless($user->hasPermission('crm.manage', $user->current_property_id), 403);

        $this->resetGuestForm();
        $this->guestPrimaryPropertyId = $context->activePropertyId($user)
            ?? ($user->accessiblePropertyIds()[0] ?? Property::query()->where('organization_id', $user->organization_id)->value('id'));
        $this->guestModalMode = 'create';
        $this->showGuestModal = true;
    }

    public function viewGuest(int $guestId): void
    {
        $user = auth()->user();
        abort_unless($user->hasPermission('crm.view', $user->current_property_id), 403);

        $guest = Guest::query()
            ->with('userAccount')
            ->where('organization_id', $user->organization_id)
            ->findOrFail($guestId);

        $this->populateGuestForm($guest);
        $this->guestModalMode = 'view';
        $this->showGuestModal = true;
    }

    public function editGuest(int $guestId): void
    {
        $user = auth()->user();
        abort_unless($user->hasPermission('crm.manage', $user->current_property_id), 403);

        $guest = Guest::query()
            ->with('userAccount')
            ->where('organization_id', $user->organization_id)
            ->findOrFail($guestId);

        $this->populateGuestForm($guest);
        $this->guestModalMode = 'edit';
        $this->showGuestModal = true;
    }

    public function closeGuestModal(): void
    {
        $this->showGuestModal = false;
        $this->guestPhotoUpload = null;
        $this->resetValidation();
    }

    public function removeGuestPhoto(AuditService $audit): void
    {
        $user = auth()->user();
        abort_unless($user->hasPermission('crm.manage', $user->current_property_id), 403);

        $this->guestPhotoUpload = null;
        $this->guestPhotoUrl = '';

        if ($this->editingGuestId) {
            $guest = Guest::query()
                ->where('organization_id', $user->organization_id)
                ->find($this->editingGuestId);

            if ($guest) {
                $guest->update(['profile_photo_path' => null]);
                User::query()->where('guest_id', $guest->id)->update(['avatar_url' => null]);
                $audit->record('guest.photo_removed', $user, $user->organization_id, $guest->primary_property_id, $guest);
                $this->flashMessage = "Removed profile photo for {$guest->full_name}.";
            }
        }
    }

    public function saveGuest(GuestCrmService $crm, PropertyContext $context, AuditService $audit): void
    {
        $user = auth()->user();
        abort_unless($user->hasPermission('crm.manage', $user->current_property_id), 403);

        $this->validate([
            'guestFullName' => ['required', 'string', 'min:2', 'max:140'],
            'guestCountryCode' => ['nullable', 'string', 'max:10'],
            'guestPhone' => ['required', 'string', 'min:7', 'max:32'],
            'guestEmail' => ['nullable', 'email', 'max:160'],
            'guestPrimaryPropertyId' => ['nullable', 'exists:properties,id'],
            'guestGender' => ['nullable', 'string', 'max:24'],
            'guestDob' => ['nullable', 'date'],
            'guestNationality' => ['nullable', 'string', 'max:80'],
            'guestCity' => ['nullable', 'string', 'max:80'],
            'guestState' => ['nullable', 'string', 'max:80'],
            'guestCountry' => ['nullable', 'string', 'max:80'],
            'guestAddress' => ['nullable', 'string', 'max:250'],
            'guestCompanyName' => ['nullable', 'string', 'max:150'],
            'guestCompanyGstin' => ['nullable', 'string', 'max:32'],
            'guestVipStatus' => ['required', 'in:standard,vip,blacklisted'],
            'guestNotes' => ['nullable', 'string', 'max:1000'],
            'guestPhotoUrl' => ['nullable', 'string', 'max:500'],
            'guestPhotoUpload' => ['nullable', 'image', 'max:4096'],
        ]);

        if ($this->guestPrimaryPropertyId) {
            $context->assertCanAccessProperty($user, (int) $this->guestPrimaryPropertyId, 'crm.manage', 'save_guest');
        }

        $photoPath = trim($this->guestPhotoUrl) !== '' ? trim($this->guestPhotoUrl) : null;
        if ($this->guestPhotoUpload) {
            $stored = $this->guestPhotoUpload->store('avatars/guests', 'public');
            $photoPath = '/storage/'.ltrim($stored, '/');
        }

        $countryCode = trim($this->guestCountryCode) !== '' ? trim($this->guestCountryCode) : '+91';
        $normalizedPhone = $crm->normalizePhone($this->guestPhone, $countryCode);
        $normalizedEmail = $this->guestEmail !== '' ? $crm->normalizeEmail($this->guestEmail) : null;

        $payload = [
            'primary_property_id' => $this->guestPrimaryPropertyId ?: null,
            'full_name' => trim($this->guestFullName),
            'profile_photo_path' => $photoPath,
            'email' => $normalizedEmail,
            'normalized_email' => $normalizedEmail,
            'country_code' => $countryCode,
            'phone' => trim($this->guestPhone),
            'normalized_phone' => $normalizedPhone,
            'gender' => trim($this->guestGender) !== '' ? trim($this->guestGender) : null,
            'date_of_birth' => trim($this->guestDob) !== '' ? trim($this->guestDob) : null,
            'nationality' => trim($this->guestNationality) !== '' ? trim($this->guestNationality) : 'Indian',
            'city' => trim($this->guestCity) !== '' ? trim($this->guestCity) : null,
            'state' => trim($this->guestState) !== '' ? trim($this->guestState) : 'West Bengal',
            'country' => trim($this->guestCountry) !== '' ? trim($this->guestCountry) : 'India',
            'address_line' => trim($this->guestAddress) !== '' ? trim($this->guestAddress) : null,
            'company_name' => trim($this->guestCompanyName) !== '' ? trim($this->guestCompanyName) : null,
            'company_gstin' => trim($this->guestCompanyGstin) !== '' ? strtoupper(trim($this->guestCompanyGstin)) : null,
            'vip_status' => $this->guestVipStatus,
            'notes' => trim($this->guestNotes) !== '' ? trim($this->guestNotes) : null,
        ];

        if ($this->editingGuestId) {
            $guest = Guest::query()
                ->where('organization_id', $user->organization_id)
                ->findOrFail($this->editingGuestId);

            $before = $guest->only(['full_name', 'phone', 'email', 'vip_status', 'profile_photo_path']);
            $guest->update($payload);

            User::query()
                ->where('guest_id', $guest->id)
                ->update([
                    'name' => $guest->full_name,
                    'phone' => $guest->phone,
                    'normalized_phone' => $guest->normalized_phone,
                    'avatar_url' => $photoPath,
                ]);

            $audit->record('guest.updated', $user, $user->organization_id, $guest->primary_property_id, $guest, $before, $guest->only(array_keys($before)));
            $this->flashMessage = "Updated guest profile for {$guest->full_name}.";
        } else {
            $guest = Guest::query()->create(array_merge($payload, [
                'organization_id' => $user->organization_id,
            ]));

            $audit->record('guest.created', $user, $user->organization_id, $guest->primary_property_id, $guest, null, [
                'full_name' => $guest->full_name,
                'phone' => $guest->phone,
            ]);
            $this->flashMessage = "Created guest profile for {$guest->full_name}.";
        }

        $this->errorMessage = null;
        $this->showGuestModal = false;
        $this->resetGuestForm();
    }

    public function deleteGuest(int $guestId, AuditService $audit): void
    {
        $user = auth()->user();
        abort_unless($user && $user->isAdminOnly(), 403);

        $guest = Guest::query()
            ->where('organization_id', $user->organization_id)
            ->findOrFail($guestId);

        if ($guest->bookings()->where('status', BookingStatus::CheckedIn->value)->exists()) {
            $this->errorMessage = "Cannot delete {$guest->full_name} while an active reservation is Checked-In. Complete checkout first.";

            return;
        }

        $deletedName = $guest->full_name;
        $propId = $guest->primary_property_id;

        DB::transaction(function () use ($guest, $user, $audit, $deletedName, $propId): void {
            User::query()->where('guest_id', $guest->id)->update(['guest_id' => null]);
            Guest::query()->where('merged_into_guest_id', $guest->id)->update(['merged_into_guest_id' => null]);

            $audit->record('guest.deleted', $user, $user->organization_id, $propId, null, [
                'id' => $guest->id,
                'full_name' => $deletedName,
                'phone' => $guest->phone,
            ]);

            $guest->delete();
        });

        if ($this->editingGuestId === $guestId) {
            $this->closeGuestModal();
        }

        $this->errorMessage = null;
        $this->flashMessage = "Deleted guest profile {$deletedName}.";
    }

    public function toggleVip(int $guestId, AuditService $audit): void
    {
        $user = auth()->user();
        abort_unless($user->hasPermission('crm.manage', $user->current_property_id), 403);
        $guest = Guest::query()->where('organization_id', $user->organization_id)->findOrFail($guestId);
        $next = $guest->vip_status === 'vip' ? 'standard' : 'vip';
        $guest->update(['vip_status' => $next]);
        $audit->record('guest.vip_toggled', $user, $user->organization_id, $guest->primary_property_id, $guest);
        $this->flashMessage = "Updated VIP status for {$guest->full_name} ({$next}).";
    }

    public function toggleBlacklist(int $guestId, AuditService $audit): void
    {
        $user = auth()->user();
        abort_unless($user->hasPermission('crm.manage', $user->current_property_id), 403);
        $guest = Guest::query()->where('organization_id', $user->organization_id)->findOrFail($guestId);
        $next = $guest->vip_status === 'blacklisted' ? 'standard' : 'blacklisted';
        $guest->update([
            'vip_status' => $next,
            'notes' => $next === 'blacklisted' ? trim(($guest->notes ? $guest->notes."\n" : '').'Flagged by desk supervision') : $guest->notes,
        ]);
        $audit->record('guest.blacklist_toggled', $user, $user->organization_id, $guest->primary_property_id, $guest);
        $this->flashMessage = "Updated status flag for {$guest->full_name} ({$next}).";
    }

    public function mergePair(int $primaryId, int $duplicateId, GuestCrmService $crm): void
    {
        $user = auth()->user();
        abort_unless($user->hasPermission('crm.manage', $user->current_property_id), 403);

        try {
            $primary = Guest::query()->where('organization_id', $user->organization_id)->findOrFail($primaryId);
            $duplicate = Guest::query()->where('organization_id', $user->organization_id)->findOrFail($duplicateId);
            $crm->mergeGuests($primary, $duplicate, $user);
            $this->errorMessage = null;
            $this->flashMessage = "Merged duplicate profile #{$duplicate->id} into primary guest {$primary->full_name}.";
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function addIncident(PropertyContext $context): void
    {
        $user = auth()->user();
        abort_unless($user->hasPermission('crm.manage', $user->current_property_id), 403);

        $this->validate([
            'incidentGuestId' => ['required', 'exists:guests,id'],
            'incidentSummary' => ['required', 'string', 'max:500'],
        ]);

        $guest = Guest::query()->where('organization_id', $user->organization_id)->findOrFail($this->incidentGuestId);
        $propId = $context->activePropertyId($user) ?? $guest->primary_property_id;

        GuestIncident::query()->create([
            'organization_id' => $user->organization_id,
            'property_id' => $propId,
            'guest_id' => $guest->id,
            'category' => $this->incidentType,
            'severity' => 'low',
            'description' => $this->incidentSummary,
            'status' => 'open',
            'reported_by_user_id' => $user->id,
        ]);

        $this->reset(['incidentSummary']);
        $this->flashMessage = "Logged CRM note for {$guest->full_name}.";
    }

    private function resetGuestForm(): void
    {
        $this->editingGuestId = null;
        $this->guestFullName = '';
        $this->guestCountryCode = '+91';
        $this->guestPhone = '';
        $this->guestEmail = '';
        $this->guestGender = '';
        $this->guestDob = '';
        $this->guestNationality = 'Indian';
        $this->guestCity = 'Kolkata';
        $this->guestState = 'West Bengal';
        $this->guestCountry = 'India';
        $this->guestAddress = '';
        $this->guestCompanyName = '';
        $this->guestCompanyGstin = '';
        $this->guestVipStatus = 'standard';
        $this->guestNotes = '';
        $this->guestPhotoUrl = '';
        $this->guestPhotoUpload = null;
        $this->resetValidation();
    }

    private function populateGuestForm(Guest $guest): void
    {
        $this->editingGuestId = $guest->id;
        $this->guestFullName = (string) $guest->full_name;
        $this->guestCountryCode = (string) ($guest->country_code ?: '+91');
        $this->guestPhone = (string) $guest->phone;
        $this->guestEmail = (string) ($guest->email ?? '');
        $this->guestPrimaryPropertyId = $guest->primary_property_id;
        $this->guestGender = (string) ($guest->gender ?? '');
        $this->guestDob = $guest->date_of_birth ? $guest->date_of_birth->format('Y-m-d') : '';
        $this->guestNationality = (string) ($guest->nationality ?: 'Indian');
        $this->guestCity = (string) ($guest->city ?? '');
        $this->guestState = (string) ($guest->state ?? 'West Bengal');
        $this->guestCountry = (string) ($guest->country ?: 'India');
        $this->guestAddress = (string) ($guest->address_line ?? '');
        $this->guestCompanyName = (string) ($guest->company_name ?? '');
        $this->guestCompanyGstin = (string) ($guest->company_gstin ?? '');
        $this->guestVipStatus = (string) ($guest->vip_status ?: 'standard');
        $this->guestNotes = (string) ($guest->notes ?? '');
        $this->guestPhotoUrl = (string) ($guest->profile_photo_path ?: ($guest->userAccount?->avatar_url ?? ''));
        $this->guestPhotoUpload = null;
        $this->resetValidation();
    }

    public function render(PropertyContext $context, GuestCrmService $crm)
    {
        $user = auth()->user();
        $scopeIds = $context->scopedPropertyIds($user);

        $guests = Guest::query()
            ->with(['primaryProperty:id,code,name', 'userAccount:id,guest_id,avatar_url,email'])
            ->withCount('bookings')
            ->where('organization_id', $user->organization_id)
            ->whereNull('merged_into_guest_id')
            ->when(! $user->hasGlobalPropertyScope(), function ($q) use ($scopeIds) {
                $q->where(fn ($sub) => $sub->whereIn('primary_property_id', $scopeIds ?: [0])
                    ->orWhereHas('bookings', fn ($bq) => $bq->whereIn('property_id', $scopeIds ?: [0])));
            })
            ->when($this->vipFilter !== 'all', fn ($q) => $q->where('vip_status', $this->vipFilter))
            ->when(trim($this->search) !== '', function ($q) {
                $term = trim($this->search);
                $q->where(fn ($sub) => $sub->where('full_name', 'like', "%{$term}%")
                    ->orWhere('phone', 'like', "%{$term}%")
                    ->orWhere('email', 'like', "%{$term}%")
                    ->orWhere('company_name', 'like', "%{$term}%")
                    ->orWhere('company_gstin', 'like', "%{$term}%"));
            })
            ->latest()
            ->limit(250)
            ->get();

        $duplicates = $user->hasPermission('crm.manage', $user->current_property_id)
            ? $crm->findPotentialDuplicates($user->organization_id)
            : collect();

        $incidents = GuestIncident::query()
            ->with(['guest:id,full_name', 'property:id,code'])
            ->where('organization_id', $user->organization_id)
            ->when(! $user->hasGlobalPropertyScope(), fn ($q) => $q->whereIn('property_id', $scopeIds ?: [0]))
            ->latest()
            ->limit(150)
            ->get();

        $viewingGuest = $this->showGuestModal && $this->editingGuestId
            ? Guest::query()
                ->with(['primaryProperty:id,code,name', 'userAccount', 'bookings' => fn ($q) => $q->with('property:id,code,name')->latest()->limit(8), 'incidents' => fn ($q) => $q->latest()->limit(6)])
                ->where('organization_id', $user->organization_id)
                ->find($this->editingGuestId)
            : null;

        return view('livewire.admin.guest-crm-manager', [
            'guests' => $guests,
            'duplicates' => $duplicates,
            'incidents' => $incidents,
            'properties' => $context->accessibleProperties($user),
            'canManageCrm' => $user->hasPermission('crm.manage', $user->current_property_id),
            'isAdminOnly' => $user->isAdminOnly(),
            'viewingGuest' => $viewingGuest,
        ]);
    }
}
