<?php

namespace App\Models;

use App\Enums\RoleSlug;
use App\Models\Concerns\BelongsToOrganization;
use App\Services\ModuleManagerService;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;

class User extends Authenticatable
{
    use BelongsToOrganization, HasFactory, Notifiable;

    protected $guarded = ['id'];

    protected $hidden = [
        'password',
        'remember_token',
        'mfa_secret',
        'mfa_recovery_codes',
        'api_token_hash',
        'email_verification_code_hash',
        'password_reset_code_hash',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'email_verification_sent_at' => 'datetime',
            'email_verification_expires_at' => 'datetime',
            'password_reset_expires_at' => 'datetime',
            'password' => 'hashed',
            'is_super_admin' => 'boolean',
            'mfa_enabled' => 'boolean',
            'mfa_secret' => 'encrypted',
            'mfa_recovery_codes' => 'encrypted:array',
            'is_active' => 'boolean',
            'last_login_at' => 'datetime',
        ];
    }

    public function guest(): BelongsTo
    {
        return $this->belongsTo(Guest::class);
    }

    public function authTokens(): HasMany
    {
        return $this->hasMany(UserAuthToken::class);
    }

    public function isGuestAccount(): bool
    {
        return $this->account_type === 'guest';
    }

    public function isStaffAccount(): bool
    {
        return $this->account_type !== 'guest';
    }

    public function isAdminOnly(): bool
    {
        return $this->is_super_admin || $this->hasGlobalPropertyScope();
    }

    public function hasVerifiedEmailAccount(): bool
    {
        return $this->email_verified_at !== null;
    }

    public function resolvedAvatarUrl(): ?string
    {
        $raw = trim((string) ($this->avatar_url ?? ''));
        if ($raw === '' && $this->guest_id) {
            $guestPhoto = $this->relationLoaded('guest')
                ? $this->guest?->profile_photo_path
                : Guest::query()->whereKey($this->guest_id)->value('profile_photo_path');
            $raw = trim((string) ($guestPhoto ?? ''));
        }
        if ($raw === '') {
            return null;
        }
        if (str_starts_with($raw, 'http://') || str_starts_with($raw, 'https://') || str_starts_with($raw, 'data:image/')) {
            return $raw;
        }
        if (str_starts_with($raw, '/')) {
            return url($raw);
        }

        return Storage::disk('public')->url($raw);
    }

    public function initials(): string
    {
        return collect(explode(' ', (string) preg_replace('/\([^)]*\)/', '', (string) $this->name)))
            ->map(fn ($part) => trim($part))
            ->filter()
            ->take(2)
            ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))
            ->implode('') ?: 'U';
    }

    public function currentProperty(): BelongsTo
    {
        return $this->belongsTo(Property::class, 'current_property_id');
    }

    public function propertyAssignments(): HasMany
    {
        return $this->hasMany(UserPropertyAssignment::class);
    }

    public function activeAssignments()
    {
        $today = now()->toDateString();

        return $this->propertyAssignments()
            ->with(['role.permissions', 'property'])
            ->where('is_active', true)
            ->where(fn ($q) => $q->whereNull('effective_from')->orWhereDate('effective_from', '<=', $today))
            ->where(fn ($q) => $q->whereNull('effective_to')->orWhereDate('effective_to', '>=', $today))
            ->get();
    }

    public function hasGlobalPropertyScope(): bool
    {
        if ($this->is_super_admin) {
            return true;
        }

        return $this->activeAssignments()->contains(function (UserPropertyAssignment $assignment): bool {
            return $assignment->property_id === null
                && ($assignment->role?->is_global_scope || $assignment->role?->slug === RoleSlug::OrgAdmin->value);
        });
    }

    public function accessiblePropertyIds(): array
    {
        if ($this->hasGlobalPropertyScope()) {
            return Property::query()
                ->when($this->organization_id, fn ($q) => $q->where('organization_id', $this->organization_id))
                ->pluck('id')
                ->all();
        }

        return $this->activeAssignments()
            ->pluck('property_id')
            ->filter()
            ->unique()
            ->values()
            ->all();
    }

    public function canAccessProperty(?int $propertyId): bool
    {
        if ($propertyId === null) {
            return $this->hasGlobalPropertyScope();
        }

        if ($this->hasGlobalPropertyScope()) {
            if (! $this->organization_id) {
                return true;
            }

            return Property::query()
                ->where('id', $propertyId)
                ->where('organization_id', $this->organization_id)
                ->exists();
        }

        return in_array($propertyId, $this->accessiblePropertyIds(), true);
    }

    public function primaryRoleSlug(?int $propertyId = null): ?string
    {
        if ($this->is_super_admin) {
            return RoleSlug::SuperAdmin->value;
        }

        $assignments = $this->activeAssignments();

        if ($propertyId !== null) {
            $match = $assignments->firstWhere('property_id', $propertyId)
                ?? $assignments->firstWhere('property_id', null);

            return $match?->role?->slug;
        }

        return $assignments->first()?->role?->slug;
    }

    public function hasPermission(string $permission, ?int $propertyId = null): bool
    {
        if (! $this->is_active) {
            return false;
        }

        if ($this->is_super_admin) {
            return true;
        }

        if ($propertyId !== null && ! $this->canAccessProperty($propertyId)) {
            return false;
        }

        $assignments = $this->activeAssignments();

        foreach ($assignments as $assignment) {
            if ($propertyId !== null && $assignment->property_id !== null && (int) $assignment->property_id !== $propertyId) {
                continue;
            }

            if ($propertyId === null && $assignment->property_id !== null && ! $this->hasGlobalPropertyScope()) {
                // Allow checking general capability if scoped to any assigned property
            }

            $overrides = $assignment->permissions_override_json ?? [];
            if (isset($overrides[$permission])) {
                if ($overrides[$permission] === true) {
                    return true;
                }
                if ($overrides[$permission] === false) {
                    continue;
                }
            }

            if ($assignment->role && $assignment->role->permissions->contains('slug', $permission)) {
                return true;
            }
        }

        return false;
    }

    public function hasRoleSlug(string|array $slugs, ?int $propertyId = null): bool
    {
        $targets = (array) $slugs;
        $primary = $this->primaryRoleSlug($propertyId);
        if ($primary && in_array($primary, $targets, true)) {
            return true;
        }

        return $this->activeAssignments()->contains(
            fn (UserPropertyAssignment $a): bool => $a->role !== null && in_array($a->role->slug, $targets, true)
        );
    }

    public function defaultLandingRouteName(): string
    {
        if ($this->isAdminOnly()) {
            return 'admin.dashboard';
        }

        $role = $this->primaryRoleSlug($this->current_property_id);
        $modules = app(ModuleManagerService::class);
        $orgId = $this->organization_id;

        return match ($role) {
            RoleSlug::SeoMarketer->value => $modules->isActive(ModuleManagerService::MODULE_SEO_BLOG, $orgId)
                ? 'admin.seo-marketing'
                : ($modules->isActive(ModuleManagerService::MODULE_BULK_EMAIL, $orgId) ? 'admin.bulk-email' : 'admin.profile'),
            RoleSlug::KitchenChef->value => $modules->isActive(ModuleManagerService::MODULE_DINING_ACTIVITIES, $orgId)
                ? 'admin.kitchen-kot'
                : 'admin.profile',
            RoleSlug::ServiceSteward->value => $modules->isActive(ModuleManagerService::MODULE_DINING_ACTIVITIES, $orgId)
                ? 'admin.steward-pos'
                : 'admin.profile',
            RoleSlug::SecurityGuard->value => $modules->isActive(ModuleManagerService::MODULE_PARKING_GATEPASS, $orgId)
                ? 'admin.guard-desk'
                : 'admin.profile',
            RoleSlug::FrontDesk->value, RoleSlug::ReservationsAgent->value => 'admin.bookings',
            RoleSlug::Housekeeping->value, RoleSlug::Maintenance->value => 'admin.operations',
            RoleSlug::Accountant->value => 'admin.finance',
            default => 'admin.dashboard',
        };
    }
}
