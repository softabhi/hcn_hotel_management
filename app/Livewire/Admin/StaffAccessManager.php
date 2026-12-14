<?php

namespace App\Livewire\Admin;

use App\Enums\RoleSlug;
use App\Models\Role;
use App\Models\User;
use App\Models\UserPropertyAssignment;
use App\Services\AuditService;
use App\Services\PropertyContext;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts.admin')]
#[Title('Staff, Roles & Access | HCN Control Centre')]
class StaffAccessManager extends Component
{
    use WithFileUploads;

    public string $name = '';

    public string $email = '';

    public string $phone = '';

    public string $password = 'Password@123!';

    public ?int $roleId = null;

    public ?int $propertyId = null;

    public string $effectiveFrom = '';

    public string $avatarUrl = '';

    public $avatarUpload = null;

    // Edit Staff Modal
    public bool $showEditStaffModal = false;

    public ?int $editingAssignmentId = null;

    public ?int $editingUserId = null;

    public string $editStaffName = '';

    public string $editStaffEmail = '';

    public string $editStaffPhone = '';

    public ?int $editStaffRoleId = null;

    public ?int $editStaffPropertyId = null;

    public string $editStaffPassword = '';

    public string $editStaffAvatarUrl = '';

    public $editStaffAvatarUpload = null;

    public ?string $flashMessage = null;

    public function mount(): void
    {
        $user = auth()->user();
        abort_unless($user->hasPermission('staff.view', $user->current_property_id), 403);
        $this->effectiveFrom = now()->toDateString();
        $this->roleId = Role::query()->where('slug', RoleSlug::FrontDesk->value)->value('id');
        if (! $user->hasGlobalPropertyScope()) {
            $ids = $user->accessiblePropertyIds();
            $this->propertyId = $ids[0] ?? null;
        }
    }

    public function createStaffMember(PropertyContext $context, AuditService $audit): void
    {
        $actor = auth()->user();
        abort_unless($actor->hasPermission('staff.manage', $this->propertyId), 403);

        $role = Role::query()->findOrFail($this->roleId);
        if (! $actor->is_super_admin && in_array($role->slug, [RoleSlug::SuperAdmin->value, RoleSlug::OrgAdmin->value], true)) {
            abort(403, 'Only Super Admin / Owner may assign organization-wide owner/admin roles.');
        }

        if ($this->propertyId) {
            $context->assertCanAccessProperty($actor, $this->propertyId, 'staff.manage', 'assign_staff');
        } else {
            abort_unless($actor->hasGlobalPropertyScope(), 403);
        }

        $this->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'roleId' => ['required', 'exists:roles,id'],
            'avatarUrl' => ['nullable', 'string', 'max:500'],
            'avatarUpload' => ['nullable', 'image', 'max:4096'],
        ]);

        $resolvedAvatar = trim($this->avatarUrl) !== '' ? trim($this->avatarUrl) : null;
        if ($this->avatarUpload) {
            $stored = $this->avatarUpload->store('avatars/staff', 'public');
            $resolvedAvatar = '/storage/'.ltrim($stored, '/');
        }

        $staff = User::query()->create([
            'organization_id' => $actor->organization_id,
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'avatar_url' => $resolvedAvatar,
            'password' => Hash::make($this->password),
            'is_active' => true,
            'current_property_id' => $this->propertyId,
        ]);

        UserPropertyAssignment::query()->create([
            'organization_id' => $actor->organization_id,
            'user_id' => $staff->id,
            'property_id' => $role->is_global_scope ? null : $this->propertyId,
            'role_id' => $role->id,
            'effective_from' => $this->effectiveFrom ?: now()->toDateString(),
            'is_active' => true,
            'assigned_by' => $actor->id,
        ]);

        $audit->record('staff.created', $actor, $actor->organization_id, $this->propertyId, $staff, null, [
            'role' => $role->slug,
            'property_id' => $this->propertyId,
        ]);

        $this->reset(['name', 'email', 'phone', 'avatarUrl', 'avatarUpload']);
        $this->flashMessage = "Staff account {$staff->email} created and scoped to role {$role->name}.";
    }

    public function openEditStaffModal(int $assignmentId): void
    {
        $actor = auth()->user();
        $assignment = UserPropertyAssignment::query()->with(['user', 'role'])->findOrFail($assignmentId);
        abort_unless($actor->hasPermission('staff.manage', $assignment->property_id), 403);

        if ($assignment->user->is_super_admin && ! $actor->is_super_admin) {
            abort(403, 'Cannot modify owner account.');
        }

        $this->editingAssignmentId = $assignment->id;
        $this->editingUserId = $assignment->user_id;
        $this->editStaffName = (string) ($assignment->user?->name ?? '');
        $this->editStaffEmail = (string) ($assignment->user?->email ?? '');
        $this->editStaffPhone = (string) ($assignment->user?->phone ?? '');
        $this->editStaffRoleId = $assignment->role_id;
        $this->editStaffPropertyId = $assignment->property_id;
        $this->editStaffPassword = '';
        $this->editStaffAvatarUrl = (string) ($assignment->user?->avatar_url ?? '');
        $this->editStaffAvatarUpload = null;
        $this->showEditStaffModal = true;
    }

    public function closeEditStaffModal(): void
    {
        $this->showEditStaffModal = false;
        $this->editStaffAvatarUpload = null;
        $this->resetValidation();
    }

    public function removeEditedStaffAvatar(): void
    {
        $this->editStaffAvatarUpload = null;
        $this->editStaffAvatarUrl = '';
    }

    public function saveEditedStaffMember(PropertyContext $context, AuditService $audit): void
    {
        $actor = auth()->user();
        $assignment = UserPropertyAssignment::query()->with(['user', 'role'])->findOrFail($this->editingAssignmentId);
        abort_unless($actor->hasPermission('staff.manage', $assignment->property_id), 403);

        $staffUser = $assignment->user;
        if ($staffUser->is_super_admin && ! $actor->is_super_admin) {
            abort(403, 'Cannot modify owner account.');
        }

        $role = Role::query()->findOrFail($this->editStaffRoleId);
        if (! $actor->is_super_admin && in_array($role->slug, [RoleSlug::SuperAdmin->value, RoleSlug::OrgAdmin->value], true)) {
            abort(403, 'Only Super Admin / Owner may assign owner/admin roles.');
        }

        if ($this->editStaffPropertyId) {
            $context->assertCanAccessProperty($actor, (int) $this->editStaffPropertyId, 'staff.manage', 'edit_staff');
        } elseif (! $role->is_global_scope) {
            abort_unless($actor->hasGlobalPropertyScope(), 403);
        }

        $this->validate([
            'editStaffName' => ['required', 'string', 'max:120'],
            'editStaffEmail' => ['required', 'email', 'unique:users,email,'.$staffUser->id],
            'editStaffPhone' => ['nullable', 'string', 'max:32'],
            'editStaffRoleId' => ['required', 'exists:roles,id'],
            'editStaffPassword' => ['nullable', 'string', 'min:8'],
            'editStaffAvatarUrl' => ['nullable', 'string', 'max:500'],
            'editStaffAvatarUpload' => ['nullable', 'image', 'max:4096'],
        ]);

        $avatarPath = trim($this->editStaffAvatarUrl) !== '' ? trim($this->editStaffAvatarUrl) : null;
        if ($this->editStaffAvatarUpload) {
            $stored = $this->editStaffAvatarUpload->store('avatars/staff', 'public');
            $avatarPath = '/storage/'.ltrim($stored, '/');
        }

        $userUpdates = [
            'name' => trim($this->editStaffName),
            'email' => trim($this->editStaffEmail),
            'phone' => trim($this->editStaffPhone) !== '' ? trim($this->editStaffPhone) : null,
            'avatar_url' => $avatarPath,
            'current_property_id' => $role->is_global_scope ? null : $this->editStaffPropertyId,
        ];

        if (trim($this->editStaffPassword) !== '') {
            $userUpdates['password'] = Hash::make($this->editStaffPassword);
        }

        $staffUser->update($userUpdates);

        $assignment->update([
            'role_id' => $role->id,
            'property_id' => $role->is_global_scope ? null : $this->editStaffPropertyId,
        ]);

        $audit->record('staff.updated', $actor, $actor->organization_id, $assignment->property_id, $staffUser, null, [
            'role' => $role->slug,
            'avatar_updated' => $avatarPath !== null,
        ]);

        $this->closeEditStaffModal();
        $this->flashMessage = "Updated staff profile & role assignment for {$staffUser->name}.";
    }

    public function toggleAssignment(int $assignmentId, AuditService $audit): void
    {
        $actor = auth()->user();
        $assignment = UserPropertyAssignment::query()->with(['user', 'role'])->findOrFail($assignmentId);

        if ($assignment->user->is_super_admin && ! $actor->is_super_admin) {
            abort(403, 'Cannot modify owner assignment.');
        }

        abort_unless($actor->hasPermission('staff.manage', $assignment->property_id), 403);
        $assignment->update(['is_active' => ! $assignment->is_active]);
        $audit->record('staff.assignment_toggled', $actor, $actor->organization_id, $assignment->property_id, $assignment);
        $this->flashMessage = 'Staff access updated.';
    }

    public function render(PropertyContext $context)
    {
        $actor = auth()->user();
        $scopeIds = $context->scopedPropertyIds($actor);

        $assignments = UserPropertyAssignment::query()
            ->with(['user', 'role', 'property'])
            ->where('organization_id', $actor->organization_id)
            ->when(! $actor->hasGlobalPropertyScope(), fn ($q) => $q->whereIn('property_id', $scopeIds))
            ->latest()
            ->get();

        $roles = Role::query()
            ->when(! $actor->is_super_admin, fn ($q) => $q->whereNotIn('slug', [RoleSlug::SuperAdmin->value, RoleSlug::OrgAdmin->value]))
            ->orderBy('id')
            ->get();

        return view('livewire.admin.staff-access-manager', [
            'assignments' => $assignments,
            'roles' => $roles,
            'properties' => $context->accessibleProperties($actor),
        ]);
    }
}
