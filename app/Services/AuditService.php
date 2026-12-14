<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class AuditService
{
    public function record(
        string $action,
        ?User $actor = null,
        ?int $organizationId = null,
        ?int $propertyId = null,
        ?Model $auditable = null,
        ?array $before = null,
        ?array $after = null,
        bool $isSuperAdminOverride = false
    ): AuditLog {
        $orgId = $organizationId ?? $actor?->organization_id;

        return AuditLog::query()->create([
            'organization_id' => $orgId,
            'property_id' => $propertyId,
            'actor_user_id' => $actor?->id,
            'actor_role' => $actor?->primaryRoleSlug($propertyId) ?? ($actor ? 'staff' : 'system'),
            'is_super_admin_override' => $isSuperAdminOverride,
            'action' => $action,
            'auditable_type' => $auditable ? $auditable::class : null,
            'auditable_id' => $auditable?->getKey(),
            'before_json' => $before,
            'after_json' => $after,
            'ip_address' => request()?->ip(),
            'user_agent' => request()?->userAgent(),
            'created_at' => now(),
        ]);
    }

    public function recordBlockedAccess(User $actor, ?int $targetPropertyId, string $context): AuditLog
    {
        return $this->record(
            action: 'security.cross_property_access_denied',
            actor: $actor,
            organizationId: $actor->organization_id,
            propertyId: $targetPropertyId,
            after: ['context' => $context, 'target_property_id' => $targetPropertyId]
        );
    }
}
