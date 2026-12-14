<?php

namespace App\Models\Concerns;

use App\Models\Property;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

trait BelongsToProperty
{
    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }

    public function scopeForProperty(Builder $query, int $propertyId): Builder
    {
        return $query->where($this->getTable().'.property_id', $propertyId);
    }

    public function scopeForAccessibleProperties(Builder $query, User $user, ?int $activePropertyId = null): Builder
    {
        if ($activePropertyId !== null) {
            if (! $user->canAccessProperty($activePropertyId)) {
                return $query->whereRaw('1 = 0');
            }

            return $query->where($this->getTable().'.property_id', $activePropertyId);
        }

        if ($user->hasGlobalPropertyScope()) {
            if ($user->organization_id) {
                return $query->where($this->getTable().'.organization_id', $user->organization_id);
            }

            return $query;
        }

        $ids = $user->accessiblePropertyIds();
        if (empty($ids)) {
            return $query->whereRaw('1 = 0');
        }

        return $query->whereIn($this->getTable().'.property_id', $ids);
    }
}
