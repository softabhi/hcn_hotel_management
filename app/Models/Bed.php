<?php

namespace App\Models;

use App\Enums\HousekeepingStatus;
use App\Enums\UnitStatus;
use App\Models\Concerns\BelongsToOrganization;
use App\Models\Concerns\BelongsToProperty;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Bed extends Model
{
    use BelongsToOrganization, BelongsToProperty;

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'operational_status' => UnitStatus::class,
            'housekeeping_status' => HousekeepingStatus::class,
            'rate_modifier' => 'float',
            'has_privacy_curtain' => 'boolean',
            'has_locker' => 'boolean',
            'has_reading_light' => 'boolean',
            'images_json' => 'array',
            'features_json' => 'array',
        ];
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }
}
