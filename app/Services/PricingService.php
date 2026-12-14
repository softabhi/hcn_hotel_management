<?php

namespace App\Services;

use App\Models\Coupon;
use App\Models\Property;
use App\Models\RatePlan;
use App\Models\RoomType;
use App\Models\SeasonalRate;
use App\Models\TaxProfile;
use Carbon\Carbon;

class PricingService
{
    public function __construct(private readonly AvailabilityService $availability) {}

    public function calculateQuote(
        Property $property,
        RoomType $roomType,
        Carbon $checkIn,
        Carbon $checkOut,
        int $quantity = 1,
        int $adults = 1,
        int $children = 0,
        int $extraBeds = 0,
        ?RatePlan $ratePlan = null,
        ?string $couponCode = null,
        ?string $guestState = null,
        ?array $pricingOverride = null
    ): array {
        $dates = $this->availability->stayDates($checkIn, $checkOut);
        $nights = count($dates);
        $quantity = max(1, $quantity);

        if ($nights <= 0) {
            return [
                'nights' => 0,
                'nights_breakdown' => [],
                'base_subtotal' => 0.0,
                'extra_person_subtotal' => 0.0,
                'subtotal' => 0.0,
                'discount' => 0.0,
                'taxable_amount' => 0.0,
                'cgst' => 0.0,
                'sgst' => 0.0,
                'igst' => 0.0,
                'tax_amount' => 0.0,
                'total' => 0.0,
                'grand_total' => 0.0,
                'deposit_required' => 0.0,
                'coupon' => null,
                'coupon_applied' => null,
                'coupon_error' => null,
                'rate_plan' => $ratePlan,
                'tax_rate_percent' => 0.0,
                'sac_hsn_code' => $property->taxProfile?->sac_hsn_code ?? '996311',
                'pricing_mode' => 'standard',
                'gst_mode' => 'auto',
                'applied_gst_rate' => 0.0,
                'custom_entered_amount' => null,
                'custom_amount_basis' => null,
            ];
        }

        $seasonalRates = SeasonalRate::query()
            ->where('property_id', $property->id)
            ->where('is_active', true)
            ->where('is_closed', false)
            ->where(fn ($q) => $q->whereNull('room_type_id')->orWhere('room_type_id', $roomType->id))
            ->whereDate('start_date', '<=', end($dates))
            ->whereDate('end_date', '>=', $dates[0])
            ->get();

        // Extra guest & extra bed calculations per night across booking
        $includedAdults = $roomType->base_occupancy * $quantity;
        $extraAdultsCount = max(0, $adults - $includedAdults);
        $extraChildrenCount = max(0, $children);
        $extraNightlyPerBooking = ($extraAdultsCount * (float) $roomType->extra_adult_charge)
            + ($extraChildrenCount * (float) $roomType->extra_child_charge)
            + (max(0, $extraBeds) * (float) $roomType->extra_bed_charge);

        $nightsBreakdown = [];
        $baseRoomSubtotal = 0.0;
        $extraPersonSubtotal = 0.0;
        $subtotal = 0.0;

        foreach ($dates as $dateStr) {
            $carbonDate = Carbon::parse($dateStr);
            $isWeekend = in_array($carbonDate->dayOfWeek, [Carbon::FRIDAY, Carbon::SATURDAY], true);
            $unitNightRate = ($isWeekend && $roomType->weekend_rate !== null)
                ? (float) $roomType->weekend_rate
                : (float) $roomType->base_rate;

            // Apply matching seasonal override
            foreach ($seasonalRates as $seasonal) {
                if ($dateStr >= $seasonal->start_date->toDateString() && $dateStr <= $seasonal->end_date->toDateString()) {
                    $days = $seasonal->days_of_week_json;
                    if (empty($days) || in_array($carbonDate->dayOfWeek, $days, true)) {
                        $unitNightRate = match ($seasonal->override_type) {
                            'fixed_rate' => (float) $seasonal->override_value,
                            'fixed_delta' => $unitNightRate + (float) $seasonal->override_value,
                            default => $unitNightRate * (1 + ((float) $seasonal->override_value / 100)),
                        };
                    }
                }
            }

            // Apply rate plan adjustment
            if ($ratePlan) {
                if ($ratePlan->adjustment_type === 'fixed') {
                    $unitNightRate += (float) $ratePlan->adjustment_value;
                } else {
                    $unitNightRate *= (1 + ((float) $ratePlan->adjustment_value / 100));
                }
            }

            $unitNightRate = max(0, round($unitNightRate, 2));
            $nightRoomBase = round($unitNightRate * $quantity, 2);
            $nightExtra = round($extraNightlyPerBooking, 2);
            $nightRoomTotal = round($nightRoomBase + $nightExtra, 2);
            $baseRoomSubtotal += $nightRoomBase;
            $extraPersonSubtotal += $nightExtra;
            $subtotal += $nightRoomTotal;

            $nightsBreakdown[] = [
                'date' => $dateStr,
                'is_weekend' => $isWeekend,
                'unit_rate' => $unitNightRate,
                'quantity' => $quantity,
                'extra_charges' => $nightExtra,
                'line_subtotal' => $nightRoomTotal,
            ];
        }

        $baseRoomSubtotal = round($baseRoomSubtotal, 2);
        $extraPersonSubtotal = round($extraPersonSubtotal, 2);
        $subtotal = round($baseRoomSubtotal + $extraPersonSubtotal, 2);

        // Evaluate coupon
        $discount = 0.0;
        $coupon = null;
        $couponError = null;
        if ($couponCode !== null && trim($couponCode) !== '') {
            $cleanCode = strtoupper(trim($couponCode));
            $candidate = Coupon::query()
                ->where('organization_id', $property->organization_id)
                ->where('code', $cleanCode)
                ->where('is_active', true)
                ->where(fn ($q) => $q->whereNull('property_id')->orWhere('property_id', $property->id))
                ->first();

            $today = now()->toDateString();
            if (! $candidate) {
                $couponError = 'Coupon code not recognized for this property.';
            } elseif ($candidate->valid_from && $today < $candidate->valid_from->toDateString()) {
                $couponError = 'Coupon is not active yet.';
            } elseif ($candidate->valid_to && $today > $candidate->valid_to->toDateString()) {
                $couponError = 'Coupon has expired.';
            } elseif ($candidate->usage_limit !== null && $candidate->used_count >= $candidate->usage_limit) {
                $couponError = 'Coupon usage limit has been reached.';
            } elseif ($subtotal < (float) $candidate->min_booking_amount) {
                $couponError = 'Minimum booking subtotal of '.number_format($candidate->min_booking_amount, 2).' required.';
            } else {
                $coupon = $candidate;
                $discount = $candidate->discount_type === 'fixed'
                    ? (float) $candidate->discount_value
                    : round($subtotal * ((float) $candidate->discount_value / 100), 2);
                if ($candidate->max_discount_amount !== null) {
                    $discount = min($discount, (float) $candidate->max_discount_amount);
                }
                $discount = min($discount, $subtotal);
            }
        }

        $netAfterDiscount = max(0, round($subtotal - $discount, 2));
        $effectivePerUnitNight = $nights > 0 ? ($netAfterDiscount / ($nights * $quantity)) : 0.0;

        $taxBreakdown = $this->computeTax($property->taxProfile, $netAfterDiscount, $effectivePerUnitNight, $property, $guestState);

        $total = $taxBreakdown['is_inclusive']
            ? $netAfterDiscount
            : round($netAfterDiscount + $taxBreakdown['tax_amount'], 2);

        $depositPct = $ratePlan ? (float) $ratePlan->deposit_percentage : 25.0;
        $depositRequired = round($total * ($depositPct / 100), 2);

        $baseQuote = [
            'nights' => $nights,
            'nights_breakdown' => $nightsBreakdown,
            'base_subtotal' => $baseRoomSubtotal,
            'extra_person_subtotal' => $extraPersonSubtotal,
            'subtotal' => $subtotal,
            'discount' => round($discount, 2),
            'taxable_amount' => $taxBreakdown['taxable_amount'],
            'cgst' => $taxBreakdown['cgst'],
            'sgst' => $taxBreakdown['sgst'],
            'igst' => $taxBreakdown['igst'],
            'tax_amount' => $taxBreakdown['tax_amount'],
            'total' => $total,
            'grand_total' => $total,
            'deposit_required' => $depositRequired,
            'coupon' => $coupon,
            'coupon_applied' => $coupon?->code,
            'coupon_error' => $couponError,
            'rate_plan' => $ratePlan,
            'tax_rate_percent' => $taxBreakdown['tax_rate_percent'],
            'sac_hsn_code' => $property->taxProfile?->sac_hsn_code ?? '996311',
            'pricing_mode' => 'standard',
            'gst_mode' => 'auto',
            'applied_gst_rate' => $taxBreakdown['tax_rate_percent'],
            'custom_entered_amount' => null,
            'custom_amount_basis' => null,
        ];

        if ($pricingOverride !== null && ($pricingOverride['mode'] ?? 'standard') !== 'standard') {
            return $this->applyStaffPricingOverride(
                property: $property,
                stayDates: $dates,
                quantity: $quantity,
                baseQuote: $baseQuote,
                pricingOverride: $pricingOverride,
                guestState: $guestState,
                ratePlan: $ratePlan
            );
        }

        return $baseQuote;
    }

    /**
     * Apply staff custom tariff, GST-inclusive full amount extraction, or without-GST (0%) pricing.
     *
     * @param  array<int, string>  $stayDates
     * @param  array<string, mixed>  $baseQuote
     * @param  array<string, mixed>  $pricingOverride
     * @return array<string, mixed>
     */
    public function applyStaffPricingOverride(
        Property $property,
        array $stayDates,
        int $quantity,
        array $baseQuote,
        array $pricingOverride,
        ?string $guestState = null,
        ?RatePlan $ratePlan = null
    ): array {
        $mode = (string) ($pricingOverride['mode'] ?? 'standard');
        if (! in_array($mode, ['custom_tariff', 'inclusive_gst', 'without_gst'], true)) {
            return $baseQuote;
        }

        $nights = max(1, count($stayDates));
        $quantity = max(1, $quantity);
        $unitNights = $nights * $quantity;

        $rawAmount = $pricingOverride['amount'] ?? null;
        $hasCustomAmount = $rawAmount !== null && trim((string) $rawAmount) !== '' && is_numeric($rawAmount);
        $enteredAmount = $hasCustomAmount ? max(0.0, round((float) $rawAmount, 2)) : null;

        $defaultBasis = $mode === 'custom_tariff' ? 'per_night' : 'full_stay';
        $rawBasis = (string) ($pricingOverride['amount_basis'] ?? $defaultBasis);
        $amountBasis = in_array($rawBasis, ['per_night', 'full_stay'], true) ? $rawBasis : $defaultBasis;

        $rawGstRate = $pricingOverride['gst_rate'] ?? 'auto';
        $hasExplicitGstRate = $rawGstRate !== null
            && trim((string) $rawGstRate) !== ''
            && strtolower(trim((string) $rawGstRate)) !== 'auto'
            && is_numeric($rawGstRate);
        $explicitGstRate = $hasExplicitGstRate ? max(0.0, min(50.0, round((float) $rawGstRate, 2))) : null;

        $depositPct = $ratePlan ? (float) $ratePlan->deposit_percentage : 25.0;

        // Mode 1: Without GST (0% GST — either custom amount or existing/standard base tariff without GST)
        if ($mode === 'without_gst') {
            if ($hasCustomAmount) {
                $subtotal = $amountBasis === 'per_night'
                    ? round($enteredAmount * $unitNights, 2)
                    : round($enteredAmount, 2);
                $discount = 0.0;
                $taxable = $subtotal;
                $breakdown = $this->buildUniformNightsBreakdown($stayDates, $quantity, $taxable, 'without_gst');
            } else {
                $subtotal = round((float) ($baseQuote['subtotal'] ?? 0.0), 2);
                $discount = round((float) ($baseQuote['discount'] ?? 0.0), 2);
                $taxable = max(0.0, round($subtotal - $discount, 2));
                $breakdown = $baseQuote['nights_breakdown'] ?? $this->buildUniformNightsBreakdown($stayDates, $quantity, $taxable, 'without_gst');
            }

            $total = $taxable;

            return array_merge($baseQuote, [
                'nights' => $nights,
                'nights_breakdown' => $breakdown,
                'base_subtotal' => $subtotal,
                'extra_person_subtotal' => 0.0,
                'subtotal' => $subtotal,
                'discount' => $discount,
                'coupon' => $hasCustomAmount ? null : ($baseQuote['coupon'] ?? null),
                'coupon_applied' => $hasCustomAmount ? null : ($baseQuote['coupon_applied'] ?? null),
                'taxable_amount' => $taxable,
                'cgst' => 0.0,
                'sgst' => 0.0,
                'igst' => 0.0,
                'tax_amount' => 0.0,
                'tax_rate_percent' => 0.0,
                'total' => $total,
                'grand_total' => $total,
                'deposit_required' => round($total * ($depositPct / 100), 2),
                'pricing_mode' => 'without_gst',
                'gst_mode' => 'exempt',
                'applied_gst_rate' => 0.0,
                'custom_entered_amount' => $enteredAmount,
                'custom_amount_basis' => $hasCustomAmount ? $amountBasis : null,
            ]);
        }

        // Modes 2 & 3 require a numeric amount; if staff hasn't typed one yet, return standard quote
        if (! $hasCustomAmount || $enteredAmount === null) {
            return $baseQuote;
        }

        // Mode 2: Custom Tariff Price + GST added on top
        if ($mode === 'custom_tariff') {
            $subtotal = $amountBasis === 'per_night'
                ? round($enteredAmount * $unitNights, 2)
                : round($enteredAmount, 2);

            $taxable = $subtotal;
            $effectivePerUnitNight = $unitNights > 0 ? ($taxable / $unitNights) : 0.0;

            if ($explicitGstRate !== null) {
                $ratePercent = $explicitGstRate;
                $gstMode = $ratePercent <= 0.0 ? 'exempt' : 'custom_rate';
            } else {
                $ratePercent = $this->resolveSlabRatePercent($property->taxProfile, $effectivePerUnitNight);
                $gstMode = 'auto';
            }

            $taxAmount = $ratePercent > 0 ? round($taxable * ($ratePercent / 100), 2) : 0.0;
            $splits = $this->splitGstComponents($taxAmount, $property, $guestState);
            $total = round($taxable + $taxAmount, 2);

            return array_merge($baseQuote, [
                'nights' => $nights,
                'nights_breakdown' => $this->buildUniformNightsBreakdown($stayDates, $quantity, $taxable, 'custom_tariff'),
                'base_subtotal' => $subtotal,
                'extra_person_subtotal' => 0.0,
                'subtotal' => $subtotal,
                'discount' => 0.0,
                'coupon' => null,
                'coupon_applied' => null,
                'taxable_amount' => $taxable,
                'cgst' => $splits['cgst'],
                'sgst' => $splits['sgst'],
                'igst' => $splits['igst'],
                'tax_amount' => $taxAmount,
                'tax_rate_percent' => $ratePercent,
                'total' => $total,
                'grand_total' => $total,
                'deposit_required' => round($total * ($depositPct / 100), 2),
                'pricing_mode' => $ratePercent <= 0.0 && $explicitGstRate === 0.0 ? 'without_gst' : 'custom_tariff',
                'gst_mode' => $gstMode,
                'applied_gst_rate' => $ratePercent,
                'custom_entered_amount' => $enteredAmount,
                'custom_amount_basis' => $amountBasis,
            ]);
        }

        // Mode 3: Full Amount WITH GST -> Reverse-extract GST from full amount so Base + GST === Exact Full Amount
        $grossTotal = $amountBasis === 'per_night'
            ? round($enteredAmount * $unitNights, 2)
            : round($enteredAmount, 2);

        $grossPerUnitNight = $unitNights > 0 ? ($grossTotal / $unitNights) : 0.0;

        if ($explicitGstRate !== null) {
            $ratePercent = $explicitGstRate;
            $gstMode = $ratePercent <= 0.0 ? 'exempt' : 'custom_rate';
        } else {
            $ratePercent = $this->resolveInclusiveGstExtractionRate($property->taxProfile, $grossPerUnitNight);
            $gstMode = 'auto';
        }

        $taxable = ($ratePercent > 0 && $grossTotal > 0)
            ? round($grossTotal / (1 + ($ratePercent / 100)), 2)
            : round($grossTotal, 2);
        $taxAmount = round(max(0.0, $grossTotal - $taxable), 2);
        $splits = $this->splitGstComponents($taxAmount, $property, $guestState);

        return array_merge($baseQuote, [
            'nights' => $nights,
            'nights_breakdown' => $this->buildUniformNightsBreakdown($stayDates, $quantity, $taxable, 'inclusive_gst'),
            'base_subtotal' => $taxable,
            'extra_person_subtotal' => 0.0,
            'subtotal' => $taxable,
            'discount' => 0.0,
            'coupon' => null,
            'coupon_applied' => null,
            'taxable_amount' => $taxable,
            'cgst' => $splits['cgst'],
            'sgst' => $splits['sgst'],
            'igst' => $splits['igst'],
            'tax_amount' => $taxAmount,
            'tax_rate_percent' => $ratePercent,
            'total' => $grossTotal,
            'grand_total' => $grossTotal,
            'deposit_required' => round($grossTotal * ($depositPct / 100), 2),
            'pricing_mode' => 'inclusive_gst',
            'gst_mode' => $gstMode,
            'applied_gst_rate' => $ratePercent,
            'custom_entered_amount' => $enteredAmount,
            'custom_amount_basis' => $amountBasis,
        ]);
    }

    public function computeTax(
        ?TaxProfile $taxProfile,
        float $amount,
        float $unitTariffPerNight,
        Property $property,
        ?string $guestState = null
    ): array {
        if (! $taxProfile || ! $taxProfile->is_active || $amount <= 0) {
            return [
                'is_inclusive' => false,
                'tax_rate_percent' => 0.0,
                'taxable_amount' => round($amount, 2),
                'cgst' => 0.0,
                'sgst' => 0.0,
                'igst' => 0.0,
                'tax_amount' => 0.0,
            ];
        }

        $ratePercent = $this->resolveSlabRatePercent($taxProfile, $unitTariffPerNight);

        if ($ratePercent <= 0) {
            return [
                'is_inclusive' => (bool) $taxProfile->is_inclusive,
                'tax_rate_percent' => 0.0,
                'taxable_amount' => round($amount, 2),
                'cgst' => 0.0,
                'sgst' => 0.0,
                'igst' => 0.0,
                'tax_amount' => 0.0,
            ];
        }

        if ($taxProfile->is_inclusive) {
            $taxable = round($amount / (1 + ($ratePercent / 100)), 2);
            $taxAmount = round($amount - $taxable, 2);
        } else {
            $taxable = round($amount, 2);
            $taxAmount = round($taxable * ($ratePercent / 100), 2);
        }

        $splits = $this->splitGstComponents($taxAmount, $property, $guestState);

        return [
            'is_inclusive' => (bool) $taxProfile->is_inclusive,
            'tax_rate_percent' => $ratePercent,
            'taxable_amount' => $taxable,
            'cgst' => $splits['cgst'],
            'sgst' => $splits['sgst'],
            'igst' => $splits['igst'],
            'tax_amount' => $taxAmount,
        ];
    }

    public function resolveSlabRatePercent(?TaxProfile $taxProfile, float $unitTariffPerNight): float
    {
        if (! $taxProfile || ! $taxProfile->is_active) {
            return 0.0;
        }

        $rules = $taxProfile->rules_json ?? [];
        $slabs = $rules['slabs'] ?? [];
        $ratePercent = (float) ($rules['default_rate_percent'] ?? 0.0);

        foreach ($slabs as $slab) {
            $min = (float) ($slab['min_tariff'] ?? 0);
            $max = isset($slab['max_tariff']) && $slab['max_tariff'] !== null ? (float) $slab['max_tariff'] : null;
            if ($unitTariffPerNight >= $min && ($max === null || $unitTariffPerNight <= $max)) {
                $ratePercent = (float) ($slab['rate_percent'] ?? $ratePercent);
                break;
            }
        }

        return max(0.0, $ratePercent);
    }

    public function resolveInclusiveGstExtractionRate(?TaxProfile $taxProfile, float $grossPerUnitNight): float
    {
        if (! $taxProfile || ! $taxProfile->is_active) {
            return 12.0;
        }

        $rules = $taxProfile->rules_json ?? [];
        $defaultRate = max(0.0, (float) ($rules['default_rate_percent'] ?? 12.0));
        $slabs = $rules['slabs'] ?? [];

        if (empty($slabs)) {
            return $defaultRate > 0 ? $defaultRate : 12.0;
        }

        usort($slabs, fn (array $a, array $b): int => ((float) ($a['min_tariff'] ?? 0)) <=> ((float) ($b['min_tariff'] ?? 0)));

        $matchedRate = null;
        foreach ($slabs as $slab) {
            $rate = max(0.0, (float) ($slab['rate_percent'] ?? $defaultRate));
            $maxTariff = isset($slab['max_tariff']) && $slab['max_tariff'] !== null ? (float) $slab['max_tariff'] : null;
            $maxGross = $maxTariff !== null ? round($maxTariff * (1 + ($rate / 100)), 2) : null;

            if ($maxGross === null || $grossPerUnitNight <= $maxGross) {
                $matchedRate = $rate;
                break;
            }
        }

        if ($matchedRate !== null && $matchedRate > 0.0) {
            return $matchedRate;
        }

        // When staff explicitly chooses "Full Amount WITH GST (Extract GST)", ensure GST is extracted
        // using the property's default GST rate (e.g. 12%) if the lowest slab is 0%.
        return $defaultRate > 0.0 ? $defaultRate : 12.0;
    }

    /**
     * @return array{cgst: float, sgst: float, igst: float}
     */
    public function splitGstComponents(float $taxAmount, Property $property, ?string $guestState = null): array
    {
        $taxAmount = max(0.0, round($taxAmount, 2));
        if ($taxAmount <= 0.0) {
            return ['cgst' => 0.0, 'sgst' => 0.0, 'igst' => 0.0];
        }

        $isInterState = $guestState !== null
            && trim($guestState) !== ''
            && strcasecmp(trim($guestState), trim((string) $property->state)) !== 0;

        if ($isInterState) {
            return [
                'cgst' => 0.0,
                'sgst' => 0.0,
                'igst' => $taxAmount,
            ];
        }

        $cgst = round($taxAmount / 2, 2);
        $sgst = round($taxAmount - $cgst, 2);

        return [
            'cgst' => $cgst,
            'sgst' => $sgst,
            'igst' => 0.0,
        ];
    }

    /**
     * @param  array<int, string>  $stayDates
     * @return array<int, array<string, mixed>>
     */
    private function buildUniformNightsBreakdown(array $stayDates, int $quantity, float $totalTaxable, string $mode): array
    {
        $nights = max(1, count($stayDates));
        $quantity = max(1, $quantity);
        $perNightSubtotal = round($totalTaxable / $nights, 2);
        $accumulated = 0.0;
        $breakdown = [];

        foreach (array_values($stayDates) as $idx => $dateStr) {
            $isLast = $idx === ($nights - 1);
            $lineSubtotal = $isLast
                ? round(max(0.0, $totalTaxable - $accumulated), 2)
                : $perNightSubtotal;
            $accumulated = round($accumulated + $lineSubtotal, 2);
            $carbonDate = Carbon::parse($dateStr);

            $breakdown[] = [
                'date' => $dateStr,
                'is_weekend' => in_array($carbonDate->dayOfWeek, [Carbon::FRIDAY, Carbon::SATURDAY], true),
                'unit_rate' => round($lineSubtotal / $quantity, 2),
                'quantity' => $quantity,
                'extra_charges' => 0.0,
                'line_subtotal' => $lineSubtotal,
                'pricing_mode' => $mode,
            ];
        }

        return $breakdown;
    }
}
