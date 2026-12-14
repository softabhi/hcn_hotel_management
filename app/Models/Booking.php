<?php

namespace App\Models;

use App\Enums\BookingChannel;
use App\Enums\BookingStatus;
use App\Models\Concerns\BelongsToOrganization;
use App\Models\Concerns\BelongsToProperty;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Booking extends Model
{
    use BelongsToOrganization, BelongsToProperty;

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'channel' => BookingChannel::class,
            'status' => BookingStatus::class,
            'check_in_date' => 'date',
            'check_out_date' => 'date',
            'children_ages_json' => 'array',
            'subtotal_amount' => 'float',
            'discount_amount' => 'float',
            'tax_amount' => 'float',
            'extra_charges_amount' => 'float',
            'total_amount' => 'float',
            'deposit_required_amount' => 'float',
            'advance_paid_amount' => 'float',
            'bill_discount_value' => 'float',
            'paid_amount' => 'float',
            'balance_due' => 'float',
            'cancellation_fee_amount' => 'float',
            'applied_gst_rate' => 'float',
            'custom_entered_amount' => 'float',
            'early_checkin_requested' => 'boolean',
            'late_checkout_requested' => 'boolean',
            'hold_expires_at' => 'datetime',
            'confirmed_at' => 'datetime',
            'checked_in_at' => 'datetime',
            'checked_out_at' => 'datetime',
            'cancelled_at' => 'datetime',
        ];
    }

    public function guest(): BelongsTo
    {
        return $this->belongsTo(Guest::class);
    }

    public function ratePlan(): BelongsTo
    {
        return $this->belongsTo(RatePlan::class);
    }

    public function coupon(): BelongsTo
    {
        return $this->belongsTo(Coupon::class);
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by_user_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(BookingItem::class);
    }

    public function allocations(): HasMany
    {
        return $this->hasMany(BookingAllocation::class);
    }

    public function bookingGuests(): HasMany
    {
        return $this->hasMany(BookingGuest::class);
    }

    public function statusHistories(): HasMany
    {
        return $this->hasMany(BookingStatusHistory::class)->orderByDesc('created_at');
    }

    public function folio(): HasOne
    {
        return $this->hasOne(Folio::class);
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function refunds(): HasMany
    {
        return $this->hasMany(Refund::class);
    }

    public function pricingModeLabel(): string
    {
        return match ($this->pricing_mode ?? 'standard') {
            'custom_tariff' => 'Custom Tariff + GST',
            'inclusive_gst' => 'GST Extracted (Incl.)',
            'without_gst' => 'Without GST (0%)',
            default => ((float) $this->tax_amount <= 0.0 ? '0% GST' : 'Standard Rate'),
        };
    }

    public function discountSummaryLabel(): ?string
    {
        if ((float) $this->discount_amount <= 0) {
            return null;
        }

        $prefix = match ($this->bill_discount_type ?? 'none') {
            'percentage' => number_format((float) $this->bill_discount_value, 1).'% Discount',
            'fixed' => '₹'.number_format((float) $this->bill_discount_value, 2).' Flat Discount',
            default => 'Discount',
        };

        return ! empty($this->discount_comment)
            ? "{$prefix} ({$this->discount_comment})"
            : $prefix;
    }
}
