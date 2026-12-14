<?php

namespace App\Services;

use App\Models\Property;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Collection;

class PropertyContext
{
    public function __construct(private readonly AuditService $audit) {}

    public function accessibleProperties(User $user): Collection
    {
        $ids = $user->accessiblePropertyIds();
        if (empty($ids)) {
            return collect();
        }

        return Property::query()
            ->whereIn('id', $ids)
            ->orderBy('name')
            ->get();
    }

    public function activePropertyId(User $user): ?int
    {
        if ($user->current_property_id !== null) {
            if ($user->canAccessProperty($user->current_property_id)) {
                return (int) $user->current_property_id;
            }
        }

        if ($user->hasGlobalPropertyScope()) {
            return null; // Consolidated All-Properties View
        }

        $ids = $user->accessiblePropertyIds();

        return ! empty($ids) ? (int) $ids[0] : null;
    }

    public function activeProperty(User $user): ?Property
    {
        $id = $this->activePropertyId($user);

        return $id ? Property::query()->find($id) : null;
    }

    /**
     * @throws AuthorizationException
     */
    public function switchProperty(User $user, ?int $propertyId): ?Property
    {
        if ($propertyId === null) {
            if (! $user->hasGlobalPropertyScope()) {
                $this->audit->recordBlockedAccess($user, null, 'switch_to_global_scope');
                throw new AuthorizationException('Only global organization roles may enter consolidated multi-property view.');
            }

            $user->forceFill(['current_property_id' => null])->save();
            $this->audit->record('scope.switched_global', $user, $user->organization_id, null);

            return null;
        }

        if (! $user->canAccessProperty($propertyId)) {
            $this->audit->recordBlockedAccess($user, $propertyId, 'switch_property');
            throw new AuthorizationException('You do not have permission to access this property.');
        }

        $property = Property::query()->findOrFail($propertyId);
        $user->forceFill(['current_property_id' => $property->id])->save();

        $this->audit->record(
            action: 'scope.switched_property',
            actor: $user,
            organizationId: $property->organization_id,
            propertyId: $property->id,
            isSuperAdminOverride: (bool) $user->is_super_admin
        );

        return $property;
    }

    /**
     * @throws AuthorizationException
     */
    public function assertCanAccessProperty(User $user, int $propertyId, ?string $permission = null, string $context = 'route'): Property
    {
        if (! $user->canAccessProperty($propertyId)) {
            $this->audit->recordBlockedAccess($user, $propertyId, $context);
            throw new AuthorizationException('Cross-property access is forbidden.');
        }

        if ($permission !== null && ! $user->hasPermission($permission, $propertyId)) {
            $this->audit->record(
                action: 'security.permission_denied',
                actor: $user,
                organizationId: $user->organization_id,
                propertyId: $propertyId,
                after: ['permission' => $permission, 'context' => $context]
            );
            throw new AuthorizationException("Missing required permission: {$permission}");
        }

        return Property::query()->findOrFail($propertyId);
    }

    public function scopedPropertyIds(User $user): array
    {
        $activeId = $this->activePropertyId($user);
        if ($activeId !== null) {
            return [$activeId];
        }

        return $user->accessiblePropertyIds();
    }
}
