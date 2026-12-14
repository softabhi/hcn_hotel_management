<?php

namespace Modules\DiningAndActivities\Models;

use App\Models\Booking;
use App\Models\Concerns\BelongsToOrganization;
use App\Models\Concerns\BelongsToProperty;
use App\Models\FolioItem;
use App\Models\Guest;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ActivityBooking extends Model
{
    use BelongsToOrganization, BelongsToProperty;

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'activity_date' => 'date',
            'participants' => 'integer',
            'subtotal_amount' => 'float',
            'tax_amount' => 'float',
            'total_amount' => 'float',
        ];
    }

    public function activity(): BelongsTo
    {
        return $this->belongsTo(PropertyActivity::class, 'property_activity_id');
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

    public function folioItem(): BelongsTo
    {
        return $this->belongsTo(FolioItem::class, 'folio_item_id');
    }
}
