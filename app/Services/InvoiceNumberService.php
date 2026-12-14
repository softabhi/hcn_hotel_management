<?php

namespace App\Services;

use App\Models\InvoiceSeries;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class InvoiceNumberService
{
    public function currentFinancialYear(?\DateTimeInterface $date = null): string
    {
        $d = $date ? Carbon::instance($date) : now();
        $year = $d->month >= 4 ? $d->year : $d->year - 1;
        $nextShort = substr((string) ($year + 1), -2);

        return "{$year}-{$nextShort}";
    }

    public function nextNumber(int $organizationId, int $propertyId, string $documentType = 'tax_invoice', ?string $propertyCode = null): array
    {
        return DB::transaction(function () use ($organizationId, $propertyId, $documentType, $propertyCode): array {
            $fy = $this->currentFinancialYear();

            $series = InvoiceSeries::query()
                ->where('organization_id', $organizationId)
                ->where('property_id', $propertyId)
                ->where('document_type', $documentType)
                ->where('financial_year', $fy)
                ->lockForUpdate()
                ->first();

            if (! $series) {
                $prefixCode = match ($documentType) {
                    'estimate' => 'EST',
                    'proforma' => 'PI',
                    'credit_note' => 'CN',
                    'receipt' => 'RCPT',
                    default => 'INV',
                };
                $shortProp = $propertyCode ? strtoupper(preg_replace('/[^A-Z0-9]/i', '', $propertyCode)) : 'P'.$propertyId;

                $series = InvoiceSeries::query()->create([
                    'organization_id' => $organizationId,
                    'property_id' => $propertyId,
                    'document_type' => $documentType,
                    'financial_year' => $fy,
                    'prefix' => "{$prefixCode}-{$shortProp}-{$fy}-",
                    'next_number' => 1,
                    'padding' => 4,
                    'is_active' => true,
                ]);
                // Lock newly created row
                $series = InvoiceSeries::query()->whereKey($series->id)->lockForUpdate()->firstOrFail();
            }

            $seq = $series->next_number;
            $series->increment('next_number');

            $formatted = $series->prefix.str_pad((string) $seq, $series->padding, '0', STR_PAD_LEFT);

            return [
                'number' => $formatted,
                'financial_year' => $fy,
            ];
        });
    }
}
