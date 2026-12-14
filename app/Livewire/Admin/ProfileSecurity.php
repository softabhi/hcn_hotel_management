<?php

namespace App\Livewire\Admin;

use App\Models\Guest;
use App\Services\AuditService;
use App\Services\GuestCrmService;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts.admin')]
#[Title('My Profile & Security | HCN Control Centre')]
class ProfileSecurity extends Component
{
    use WithFileUploads;

    public string $profileName = '';

    public string $profilePhone = '';

    public string $avatarUrlInput = '';

    public $avatarUpload = null;

    public string $currentPassword = '';

    public string $newPassword = '';

    public string $newPasswordConfirmation = '';

    public ?string $flashMessage = null;

    public ?string $errorMessage = null;

    public function mount(): void
    {
        $user = auth()->user();
        $this->profileName = (string) $user->name;
        $this->profilePhone = (string) ($user->phone ?? '');
        $this->avatarUrlInput = (string) ($user->avatar_url ?? '');
    }

    public function updateProfileDetails(GuestCrmService $crm, AuditService $audit): void
    {
        $user = auth()->user();

        $this->validate([
            'profileName' => ['required', 'string', 'min:2', 'max:120'],
            'profilePhone' => ['nullable', 'string', 'max:32'],
            'avatarUrlInput' => ['nullable', 'string', 'max:500'],
            'avatarUpload' => ['nullable', 'image', 'max:4096'],
        ]);

        $avatarPath = trim($this->avatarUrlInput) !== '' ? trim($this->avatarUrlInput) : null;
        if ($this->avatarUpload) {
            $stored = $this->avatarUpload->store('avatars/users', 'public');
            $avatarPath = '/storage/'.ltrim($stored, '/');
            $this->avatarUrlInput = $avatarPath;
        }

        $normalizedPhone = trim($this->profilePhone) !== '' ? $crm->normalizePhone($this->profilePhone) : null;

        $user->update([
            'name' => trim($this->profileName),
            'phone' => trim($this->profilePhone) !== '' ? trim($this->profilePhone) : null,
            'normalized_phone' => $normalizedPhone,
            'avatar_url' => $avatarPath,
        ]);

        if ($user->guest_id) {
            Guest::query()->whereKey($user->guest_id)->update([
                'full_name' => $user->name,
                'profile_photo_path' => $avatarPath,
            ]);
        }

        $this->avatarUpload = null;
        $audit->record('auth.profile_updated', $user, $user->organization_id, $user->current_property_id, $user);
        $this->errorMessage = null;
        $this->flashMessage = 'Profile details and avatar photo updated successfully.';
    }

    public function removeAvatar(AuditService $audit): void
    {
        $user = auth()->user();
        $this->avatarUpload = null;
        $this->avatarUrlInput = '';
        $user->update(['avatar_url' => null]);

        if ($user->guest_id) {
            Guest::query()->whereKey($user->guest_id)->update(['profile_photo_path' => null]);
        }

        $audit->record('auth.avatar_removed', $user, $user->organization_id, $user->current_property_id, $user);
        $this->errorMessage = null;
        $this->flashMessage = 'Profile photo removed.';
    }

    public function updatePassword(AuditService $audit): void
    {
        $user = auth()->user();

        $this->validate([
            'currentPassword' => ['required', 'string'],
            'newPassword' => ['required', 'string', 'min:8', 'same:newPasswordConfirmation'],
        ]);

        if (! Hash::check($this->currentPassword, $user->password)) {
            $this->errorMessage = 'Current password is incorrect.';

            return;
        }

        $user->update(['password' => Hash::make($this->newPassword)]);
        $audit->record('auth.password_changed', $user, $user->organization_id, $user->current_property_id, $user);
        $this->reset(['currentPassword', 'newPassword', 'newPasswordConfirmation']);
        $this->errorMessage = null;
        $this->flashMessage = 'Password updated successfully.';
    }

    public function toggleMfa(AuditService $audit): void
    {
        $user = auth()->user();
        $next = ! $user->mfa_enabled;
        $user->update(['mfa_enabled' => $next]);
        $audit->record('auth.mfa_toggled', $user, $user->organization_id, $user->current_property_id, $user, null, ['mfa_enabled' => $next]);
        $this->flashMessage = $next ? 'Two-Factor / MFA enforcement enabled on account.' : 'Two-Factor / MFA disabled.';
    }

    public function render()
    {
        return view('livewire.admin.profile-security', [
            'user' => auth()->user()->fresh()->load('propertyAssignments.property', 'propertyAssignments.role'),
        ]);
    }
}
