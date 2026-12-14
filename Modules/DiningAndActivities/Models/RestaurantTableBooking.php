<?php

namespace Modules\DiningAndActivities\Models;

use App\Models\Booking;
use App\Models\Concerns\BelongsToOrganization;
use App\Models\Concerns\BelongsToProperty;
use App\Models\Guest;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RestaurantTableBooking extends Model
{
    use BelongsToOrganization, BelongsToProperty;

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'reservation_date' => 'date',
            'party_size' => 'integer',
            'preorder_json' => 'array',
        ];
    }

    public function table(): BelongsTo
    {
        return $this->belongsTo(RestaurantTable::class, 'restaurant_table_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function guest(): BelongsTo
    {
        return $this->belongsTo(Guest::class);
    }

    public function stayBooking(): BelongsTo
    {
        return $this->belongsTo(Booking::class, 'stay_booking_id');
    }
}
