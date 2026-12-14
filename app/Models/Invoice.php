<?php

namespace App\Models;

use App\Models\Concerns\BelongsToOrganization;
use App\Models\Concerns\BelongsToProperty;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Invoice extends Model
{
    use BelongsToOrganization, BelongsToProperty;

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'issue_date' => 'date',
            'due_date' => 'date',
            'taxable_amount' => 'float',
            'cgst_amount' => 'float',
            'sgst_amount' => 'float',
            'igst_amount' => 'float',
            'discount_amount' => 'float',
            'discount_value' => 'float',
            'total_amount' => 'float',
            'paid_amount' => 'float',
            'due_amount' => 'float',
            'snapshot_legal_json' => 'array',
        ];
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    public function folio(): BelongsTo
    {
        return $this->belongsTo(Folio::class);
    }

    public function guest(): BelongsTo
    {
        return $this->belongsTo(Guest::class);
    }

    public function lines(): HasMany
    {
        return $this->hasMany(InvoiceLine::class);
    }

    public function creditNotes(): HasMany
    {
        return $this->hasMany(CreditNote::class);
    }

    public function getTaxTotalAttribute(): float
    {
        return round((float) $this->cgst_amount + (float) $this->sgst_amount + (float) $this->igst_amount, 2);
    }

    public function discountSummaryLabel(): ?string
    {
        if ((float) $this->discount_amount <= 0) {
            return null;
        }

        $prefix = match ($this->discount_type ?? 'none') {
            'percentage' => number_format((float) $this->discount_value, 1).'% Discount',
            'fixed' => '₹'.number_format((float) $this->discount_value, 2).' Flat Discount',
            default => 'Discount',
        };

        return ! empty($this->discount_comment)
            ? "{$prefix} — {$this->discount_comment}"
            : $prefix;
    }
}
