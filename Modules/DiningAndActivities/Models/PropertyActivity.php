<?php

namespace Modules\DiningAndActivities\Models;

use App\Models\Concerns\BelongsToOrganization;
use App\Models\Concerns\BelongsToProperty;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PropertyActivity extends Model
{
    use BelongsToOrganization, BelongsToProperty;

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'slot_times_json' => 'array',
            'duration_minutes' => 'integer',
            'capacity_per_slot' => 'integer',
            'price_per_person' => 'float',
            'checked_in_guest_price' => 'float',
            'tax_rate' => 'float',
            'allows_food_delivery' => 'boolean',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(ActivityBooking::class, 'property_activity_id');
    }
}
