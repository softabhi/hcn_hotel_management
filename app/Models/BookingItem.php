<?php

namespace App\Models;

use App\Models\Concerns\BelongsToOrganization;
use App\Models\Concerns\BelongsToProperty;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BookingItem extends Model
{
    use BelongsToOrganization, BelongsToProperty;

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'is_complimentary' => 'boolean',
            'nightly_rate_avg' => 'float',
            'subtotal_amount' => 'float',
            'tax_amount' => 'float',
            'total_amount' => 'float',
            'rate_breakdown_json' => 'array',
        ];
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    public function roomType(): BelongsTo
    {
        return $this->belongsTo(RoomType::class);
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    public function bed(): BelongsTo
    {
        return $this->belongsTo(Bed::class);
    }

    public function allocations(): HasMany
    {
        return $this->hasMany(BookingAllocation::class);
    }

    public function assignedLabel(): string
    {
        if ($this->unit_type === 'bed' && $this->bed) {
            return 'Room '.($this->bed->room?->room_number ?? '').' · Bed '.$this->bed->bed_code;
        }

        if ($this->room) {
            return 'Room '.$this->room->room_number;
        }

        return 'Unassigned';
    }
}
