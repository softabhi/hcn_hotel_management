<?php

namespace Modules\ParkingAndGatepass\Models;

use App\Models\Booking;
use App\Models\Property;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Gatepass extends Model
{
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'quantity_count' => 'integer',
            'is_returnable' => 'boolean',
            'expected_return_at' => 'datetime',
            'returned_at' => 'datetime',
            'issued_at' => 'datetime',
            'security_checked_out_at' => 'datetime',
        ];
    }

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }

    public function stayBooking(): BelongsTo
    {
        return $this->belongsTo(Booking::class, 'stay_booking_id');
    }

    public function issuer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'issued_by_user_id');
    }
}
