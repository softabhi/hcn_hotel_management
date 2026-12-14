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
use Illuminate\Database\Eloquent\Relations\HasMany;

class RestaurantOrder extends Model
{
    use BelongsToOrganization, BelongsToProperty;

    protected $guarded = ['id'];

    protected $appends = [
        'is_running_tab',
    ];

    protected function casts(): array
    {
        return [
            'subtotal_amount' => 'float',
            'discount_value' => 'float',
            'discount_amount' => 'float',
            'tax_amount' => 'float',
            'total_amount' => 'float',
            'scheduled_for' => 'datetime',
            'delivered_at' => 'datetime',
            'billed_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    public function getIsRunningTabAttribute(): bool
    {
        return $this->isRunningOpen();
    }

    public function isRunningOpen(): bool
    {
        return ! in_array($this->status, ['completed', 'cancelled'], true)
            && $this->billed_at === null;
    }

    public function discountSummaryLabel(): ?string
    {
        if ((float) ($this->discount_amount ?? 0) <= 0) {
            return null;
        }

        $type = (string) ($this->discount_type ?? 'none');
        $val = (float) ($this->discount_value ?? 0);
        $label = match ($type) {
            'percentage' => 'Discount ('.rtrim(rtrim(number_format($val, 2, '.', ''), '0'), '.').'%)',
            default => 'Discount (₹'.number_format((float) $this->discount_amount, 2).')',
        };

        $comment = trim((string) ($this->discount_comment ?? ''));

        return $comment !== '' ? "{$label} — {$comment}" : $label;
    }

    public function items(): HasMany
    {
        return $this->hasMany(RestaurantOrderItem::class, 'restaurant_order_id');
    }

    public function kots(): HasMany
    {
        return $this->hasMany(RestaurantKot::class, 'restaurant_order_id')->orderBy('batch_no');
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
