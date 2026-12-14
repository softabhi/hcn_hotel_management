<?php

namespace App\Services;

use App\Enums\BookingStatus;
use App\Enums\PaymentStatus;
use App\Enums\UnitStatus;
use App\Models\Bed;
use App\Models\Booking;
use App\Models\BookingAllocation;
use App\Models\BookingItem;
use App\Models\Expense;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Property;
use App\Models\Refund;
use App\Models\Room;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ReportingService
{
    public function kpiSummary(array $propertyIds, Carbon $from, Carbon $to): array
    {
        if (empty($propertyIds)) {
            return $this->emptySummary();
        }

        $days = max(1, $from->copy()->startOfDay()->diffInDays($to->copy()->startOfDay()) + 1);

        // Total sellable physical units (rooms for room-properties + beds for bed-properties)
        $properties = Property::query()->whereIn('id', $propertyIds)->get();
        $totalUnits = 0;
        foreach ($properties as $prop) {
            $roomUnits = Room::query()
                ->where('property_id', $prop->id)
                ->whereHas('roomType', fn ($q) => $q->where('inventory_unit', 'room'))
                ->whereNotIn('operational_status', [UnitStatus::Maintenance->value, UnitStatus::OutOfOrder->value, UnitStatus::Blocked->value])
                ->count();
            $bedUnits = Bed::query()
                ->where('property_id', $prop->id)
                ->whereNotIn('operational_status', [UnitStatus::Maintenance->value, UnitStatus::OutOfOrder->value, UnitStatus::Blocked->value])
                ->count();
            $totalUnits += ($roomUnits + $bedUnits);
        }

        $sellableUnitNights = max(1, $totalUnits * $days);

        $occupiedNights = BookingAllocation::query()
            ->whereIn('property_id', $propertyIds)
            ->whereDate('stay_date', '>=', $from->toDateString())
            ->whereDate('stay_date', '<=', $to->toDateString())
            ->whereHas('booking', fn ($q) => $q->whereIn('status', [
                BookingStatus::Confirmed->value,
                BookingStatus::CheckedIn->value,
                BookingStatus::CheckedOut->value,
            ]))
            ->count();

        $bookings = Booking::query()
            ->whereIn('property_id', $propertyIds)
            ->whereDate('check_in_date', '<=', $to->toDateString())
            ->whereDate('check_out_date', '>=', $from->toDateString())
            ->get();

        $activeBookings = $bookings->filter(fn (Booking $b) => $b->status->countsAsActiveRevenue());
        $bookedRevenue = round($activeBookings->sum('total_amount'), 2);
        $grossSubtotal = round($activeBookings->sum('subtotal_amount'), 2);
        $discounts = round($activeBookings->sum('discount_amount'), 2);
        $taxes = round($activeBookings->sum('tax_amount'), 2);
        $outstanding = round($activeBookings->sum('balance_due'), 2);

        $collectedCash = round((float) Payment::query()
            ->whereIn('property_id', $propertyIds)
            ->whereBetween('paid_at', [$from->copy()->startOfDay(), $to->copy()->endOfDay()])
            ->whereIn('status', [PaymentStatus::Captured->value, PaymentStatus::PartiallyRefunded->value, PaymentStatus::Refunded->value])
            ->sum('amount'), 2);

        $refunds = round((float) Refund::query()
            ->whereIn('property_id', $propertyIds)
            ->whereBetween('processed_at', [$from->copy()->startOfDay(), $to->copy()->endOfDay()])
            ->where('status', 'processed')
            ->sum('amount'), 2);

        $expenses = round((float) Expense::query()
            ->whereIn('property_id', $propertyIds)
            ->whereBetween('expense_date', [$from->toDateString(), $to->toDateString()])
            ->where('approval_status', 'approved')
            ->sum('amount'), 2);

        $occupancyRate = round(($occupiedNights / $sellableUnitNights) * 100, 1);
        $adr = $occupiedNights > 0 ? round($grossSubtotal / $occupiedNights, 2) : 0.0;
        $revpar = round($grossSubtotal / $sellableUnitNights, 2);
        $alos = $activeBookings->count() > 0 ? round($activeBookings->avg('nights'), 1) : 0.0;

        $totalCount = max(1, $bookings->count());
        $cancellationRate = round(($bookings->where('status', BookingStatus::Cancelled)->count() / $totalCount) * 100, 1);
        $noShowRate = round(($bookings->where('status', BookingStatus::NoShow)->count() / $totalCount) * 100, 1);

        $channelMix = $bookings->groupBy(fn (Booking $b) => $b->channel->label())
            ->map(fn ($group) => [
                'count' => $group->count(),
                'revenue' => round($group->sum('total_amount'), 2),
            ])->all();

        return [
            'total_units' => $totalUnits,
            'sellable_unit_nights' => $sellableUnitNights,
            'occupied_nights' => $occupiedNights,
            'occupancy_percent' => min(100.0, $occupancyRate),
            'adr' => $adr,
            'revpar' => $revpar,
            'alos' => $alos,
            'booked_revenue' => $bookedRevenue,
            'gross_room_revenue' => $grossSubtotal,
            'discounts' => $discounts,
            'taxes' => $taxes,
            'collected_cash' => $collectedCash,
            'refunds' => $refunds,
            'net_collected' => round($collectedCash - $refunds, 2),
            'outstanding_balances' => $outstanding,
            'approved_expenses' => $expenses,
            'cancellation_rate' => $cancellationRate,
            'no_show_rate' => $noShowRate,
            'channel_mix' => $channelMix,
        ];
    }

    public function propertyComparison(array $propertyIds, Carbon $from, Carbon $to): array
    {
        return Property::query()
            ->whereIn('id', $propertyIds)
            ->orderBy('name')
            ->get()
            ->map(function (Property $property) use ($from, $to): array {
                $kpis = $this->kpiSummary([$property->id], $from, $to);

                return array_merge(['property' => $property], $kpis);
            })
            ->all();
    }

    public function unitUtilizationReport(array $propertyIds, Carbon $from, Carbon $to): array
    {
        if (empty($propertyIds)) {
            return [];
        }

        $days = max(1, $from->copy()->startOfDay()->diffInDays($to->copy()->startOfDay()) + 1);

        $allocations = BookingAllocation::query()
            ->with(['booking:id,status', 'bookingItem:id,nightly_rate_avg'])
            ->whereIn('property_id', $propertyIds)
            ->whereDate('stay_date', '>=', $from->toDateString())
            ->whereDate('stay_date', '<=', $to->toDateString())
            ->whereHas('booking', fn ($q) => $q->whereIn('status', [
                BookingStatus::Confirmed->value,
                BookingStatus::CheckedIn->value,
                BookingStatus::CheckedOut->value,
            ]))
            ->get()
            ->groupBy('unit_key');

        $rows = [];
        $rooms = Room::query()
            ->with(['property:id,code,name', 'roomType:id,name,inventory_unit,base_rate', 'beds'])
            ->whereIn('property_id', $propertyIds)
            ->orderBy('property_id')
            ->orderBy('room_number')
            ->get();

        foreach ($rooms as $room) {
            if ($room->roomType?->isBedInventory() && $room->beds->isNotEmpty()) {
                foreach ($room->beds as $bed) {
                    $key = "bed:{$bed->id}";
                    $unitAllocs = $allocations->get($key, collect());
                    $nightsSold = $unitAllocs->count();
                    $revenue = round((float) $unitAllocs->sum(fn ($a) => (float) ($a->bookingItem?->nightly_rate_avg ?? $room->roomType?->base_rate ?? 0)), 2);
                    $rows[] = [
                        'unit_id' => $bed->id,
                        'unit_model' => 'bed',
                        'property_id' => $room->property_id,
                        'property_code' => $room->property?->code ?? '',
                        'property_name' => $room->property?->name ?? '',
                        'unit_label' => "Pod {$bed->bed_code} (Rm {$room->room_number})",
                        'raw_code' => $bed->bed_code,
                        'unit_type' => 'Dorm Bed',
                        'room_type' => $room->roomType?->name ?? 'Dormitory',
                        'hk_status' => strtoupper($bed->housekeeping_status->value),
                        'hk_value' => $bed->housekeeping_status->value,
                        'op_status' => strtoupper($bed->operational_status->value),
                        'op_value' => $bed->operational_status->value,
                        'notes' => $bed->notes ?? '',
                        'available_nights' => $days,
                        'nights_sold' => $nightsSold,
                        'occupancy_percent' => min(100.0, round(($nightsSold / $days) * 100, 1)),
                        'revenue' => $revenue,
                    ];
                }
            } else {
                $key = "room:{$room->id}";
                $unitAllocs = $allocations->get($key, collect());
                $nightsSold = $unitAllocs->count();
                $revenue = round((float) $unitAllocs->sum(fn ($a) => (float) ($a->bookingItem?->nightly_rate_avg ?? $room->roomType?->base_rate ?? 0)), 2);
                $rows[] = [
                    'unit_id' => $room->id,
                    'unit_model' => 'room',
                    'property_id' => $room->property_id,
                    'property_code' => $room->property?->code ?? '',
                    'property_name' => $room->property?->name ?? '',
                    'unit_label' => "Room {$room->room_number}",
                    'raw_code' => $room->room_number,
                    'unit_type' => 'Suite / Room',
                    'room_type' => $room->roomType?->name ?? 'Room',
                    'hk_status' => strtoupper($room->housekeeping_status->value),
                    'hk_value' => $room->housekeeping_status->value,
                    'op_status' => strtoupper($room->operational_status->value),
                    'op_value' => $room->operational_status->value,
                    'notes' => $room->notes ?? '',
                    'available_nights' => $days,
                    'nights_sold' => $nightsSold,
                    'occupancy_percent' => min(100.0, round(($nightsSold / $days) * 100, 1)),
                    'revenue' => $revenue,
                ];
            }
        }

        usort($rows, fn (array $a, array $b) => [$b['nights_sold'], $b['revenue']] <=> [$a['nights_sold'], $a['revenue']]);

        return $rows;
    }

    public function detailedBookingsRegister(
        array $propertyIds,
        Carbon $from,
        Carbon $to,
        string $status = '',
        string $channel = '',
        string $search = ''
    ): array {
        if (empty($propertyIds)) {
            return [];
        }

        $term = trim($search);

        return Booking::query()
            ->with(['property:id,code,name', 'guest:id,full_name,phone,email,state', 'items.roomType:id,name', 'items.room:id,room_number', 'items.bed:id,bed_code'])
            ->whereIn('property_id', $propertyIds)
            ->whereDate('check_in_date', '<=', $to->toDateString())
            ->whereDate('check_out_date', '>=', $from->toDateString())
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->when($channel !== '', fn ($q) => $q->where('channel', $channel))
            ->when($term !== '', function ($q) use ($term): void {
                $q->where(function ($sub) use ($term): void {
                    $sub->where('booking_number', 'like', "%{$term}%")
                        ->orWhereHas('guest', fn ($gq) => $gq->where('full_name', 'like', "%{$term}%")->orWhere('phone', 'like', "%{$term}%"));
                });
            })
            ->orderByDesc('check_in_date')
            ->orderByDesc('id')
            ->limit(350)
            ->get()
            ->map(function (Booking $b): array {
                $units = $b->items->map(fn (BookingItem $item) => $item->assignedLabel())->implode(', ');

                return [
                    'id' => $b->id,
                    'property_id' => $b->property_id,
                    'booking_number' => $b->booking_number,
                    'property_code' => $b->property?->code ?? '',
                    'property_name' => $b->property?->name ?? '',
                    'guest_name' => $b->guest?->full_name ?? 'Guest',
                    'guest_phone' => $b->guest?->phone ?? '',
                    'guest_state' => $b->guest?->state ?? 'West Bengal',
                    'units' => $units ?: 'Unassigned',
                    'check_in' => $b->check_in_date?->toDateString() ?? '',
                    'check_out' => $b->check_out_date?->toDateString() ?? '',
                    'nights' => (int) $b->nights,
                    'channel' => $b->channel->label(),
                    'status' => $b->status->label(),
                    'status_value' => $b->status->value,
                    'pricing_mode' => $b->pricingModeLabel(),
                    'special_requests' => $b->special_requests ?? '',
                    'internal_notes' => $b->internal_notes ?? '',
                    'subtotal' => (float) $b->subtotal_amount,
                    'extra_charges' => (float) $b->extra_charges_amount,
                    'discount' => (float) $b->discount_amount,
                    'discount_summary' => $b->discountSummaryLabel() ?? '',
                    'advance_paid' => (float) $b->advance_paid_amount,
                    'tax_amount' => (float) $b->tax_amount,
                    'total_amount' => (float) $b->total_amount,
                    'paid_amount' => (float) $b->paid_amount,
                    'balance_due' => (float) $b->balance_due,
                ];
            })
            ->all();
    }

    public function gstAndFinanceRegister(array $propertyIds, Carbon $from, Carbon $to, string $search = ''): array
    {
        if (empty($propertyIds)) {
            return ['summary' => ['invoices_count' => 0, 'b2b_count' => 0, 'b2c_count' => 0, 'taxable' => 0.0, 'cgst' => 0.0, 'sgst' => 0.0, 'igst' => 0.0, 'total_tax' => 0.0, 'grand_total' => 0.0, 'collected' => 0.0], 'rows' => []];
        }

        $term = trim($search);

        $invoices = Invoice::query()
            ->with(['property:id,code,name,gstin', 'booking:id,booking_number', 'guest:id,full_name,company_name,company_gstin,state'])
            ->whereIn('property_id', $propertyIds)
            ->whereDate('issue_date', '>=', $from->toDateString())
            ->whereDate('issue_date', '<=', $to->toDateString())
            ->when($term !== '', function ($q) use ($term): void {
                $q->where(function ($sub) use ($term): void {
                    $sub->where('invoice_number', 'like', "%{$term}%")
                        ->orWhereHas('booking', fn ($bq) => $bq->where('booking_number', 'like', "%{$term}%"))
                        ->orWhereHas('guest', fn ($gq) => $gq->where('full_name', 'like', "%{$term}%")->orWhere('company_name', 'like', "%{$term}%")->orWhere('company_gstin', 'like', "%{$term}%"));
                });
            })
            ->orderByDesc('issue_date')
            ->orderByDesc('id')
            ->get();

        $rows = $invoices->map(fn (Invoice $inv): array => [
            'id' => $inv->id,
            'booking_id' => $inv->booking_id,
            'invoice_number' => $inv->invoice_number,
            'invoice_type' => strtoupper(str_replace('_', ' ', (string) $inv->invoice_type)),
            'issue_date' => $inv->issue_date?->toDateString() ?? '',
            'property_code' => $inv->property?->code ?? '',
            'booking_number' => $inv->booking?->booking_number ?? '',
            'guest_name' => $inv->guest?->company_name ?: ($inv->guest?->full_name ?? 'Guest'),
            'gstin' => $inv->guest?->company_gstin ?: 'B2C Unregistered',
            'is_b2b' => ! empty($inv->guest?->company_gstin),
            'place_of_supply' => $inv->place_of_supply_state ?? ($inv->guest?->state ?? 'West Bengal'),
            'taxable_amount' => (float) $inv->taxable_amount,
            'cgst_amount' => (float) $inv->cgst_amount,
            'sgst_amount' => (float) $inv->sgst_amount,
            'igst_amount' => (float) $inv->igst_amount,
            'total_tax' => round((float) $inv->cgst_amount + (float) $inv->sgst_amount + (float) $inv->igst_amount, 2),
            'discount_amount' => (float) $inv->discount_amount,
            'discount_summary' => $inv->discountSummaryLabel() ?? '',
            'total_amount' => (float) $inv->total_amount,
            'paid_amount' => (float) $inv->paid_amount,
            'due_amount' => (float) $inv->due_amount,
            'status' => strtoupper((string) $inv->status),
            'status_value' => (string) $inv->status,
            'notes' => (string) ($inv->notes ?? ''),
        ])->all();

        $b2bCount = collect($rows)->where('is_b2b', true)->count();

        $summary = [
            'invoices_count' => count($rows),
            'b2b_count' => $b2bCount,
            'b2c_count' => count($rows) - $b2bCount,
            'taxable' => round((float) $invoices->sum('taxable_amount'), 2),
            'cgst' => round((float) $invoices->sum('cgst_amount'), 2),
            'sgst' => round((float) $invoices->sum('sgst_amount'), 2),
            'igst' => round((float) $invoices->sum('igst_amount'), 2),
            'total_tax' => round((float) $invoices->sum(fn (Invoice $i) => (float) $i->cgst_amount + (float) $i->sgst_amount + (float) $i->igst_amount), 2),
            'grand_total' => round((float) $invoices->sum('total_amount'), 2),
            'collected' => round((float) $invoices->sum('paid_amount'), 2),
        ];

        return ['summary' => $summary, 'rows' => $rows];
    }

    /**
     * Period Trend Breakdown:
     * - When window <= 45 days: returns daily rows.
     * - When window > 45 days (e.g. Quarterly / Yearly / Custom multi-month): returns monthly buckets.
     *
     * @return array{granularity: string, rows: array<int, array<string, mixed>>}
     */
    public function periodTrendBreakdown(array $propertyIds, Carbon $from, Carbon $to): array
    {
        if (empty($propertyIds)) {
            return ['granularity' => 'daily', 'rows' => []];
        }

        $totalDays = max(1, $from->copy()->startOfDay()->diffInDays($to->copy()->startOfDay()) + 1);
        $granularity = $totalDays <= 45 ? 'daily' : 'monthly';

        $allocations = BookingAllocation::query()
            ->whereIn('property_id', $propertyIds)
            ->whereDate('stay_date', '>=', $from->toDateString())
            ->whereDate('stay_date', '<=', $to->toDateString())
            ->whereHas('booking', fn ($q) => $q->whereIn('status', [
                BookingStatus::Confirmed->value,
                BookingStatus::CheckedIn->value,
                BookingStatus::CheckedOut->value,
            ]))
            ->get(['stay_date']);

        $bookings = Booking::query()
            ->whereIn('property_id', $propertyIds)
            ->whereDate('check_in_date', '>=', $from->toDateString())
            ->whereDate('check_in_date', '<=', $to->toDateString())
            ->get(['check_in_date', 'status', 'total_amount', 'tax_amount', 'discount_amount']);

        $payments = Payment::query()
            ->whereIn('property_id', $propertyIds)
            ->whereBetween('paid_at', [$from->copy()->startOfDay(), $to->copy()->endOfDay()])
            ->whereIn('status', [PaymentStatus::Captured->value, PaymentStatus::PartiallyRefunded->value, PaymentStatus::Refunded->value])
            ->get(['paid_at', 'amount']);

        $expenses = Expense::query()
            ->whereIn('property_id', $propertyIds)
            ->whereBetween('expense_date', [$from->toDateString(), $to->toDateString()])
            ->where('approval_status', 'approved')
            ->get(['expense_date', 'amount']);

        $fnbOrders = Schema::hasTable('restaurant_orders')
            ? DB::table('restaurant_orders')
                ->whereIn('property_id', $propertyIds)
                ->whereBetween('created_at', [$from->copy()->startOfDay(), $to->copy()->endOfDay()])
                ->where('status', '!=', 'cancelled')
                ->get(['created_at', 'total_amount'])
            : collect();

        $buckets = [];
        if ($granularity === 'daily') {
            $cursor = $from->copy()->startOfDay();
            $end = $to->copy()->startOfDay();
            while ($cursor->lte($end)) {
                $k = $cursor->format('Y-m-d');
                $buckets[$k] = [
                    'period_key' => $k,
                    'period_label' => $cursor->format('d M Y (D)'),
                    'occupied_nights' => 0,
                    'checkins_count' => 0,
                    'booked_revenue' => 0.0,
                    'fnb_revenue' => 0.0,
                    'tax_amount' => 0.0,
                    'collected_cash' => 0.0,
                    'expenses' => 0.0,
                ];
                $cursor->addDay();
            }
        } else {
            $cursor = $from->copy()->startOfMonth();
            $end = $to->copy()->startOfMonth();
            while ($cursor->lte($end)) {
                $k = $cursor->format('Y-m');
                $buckets[$k] = [
                    'period_key' => $k,
                    'period_label' => $cursor->format('F Y'),
                    'occupied_nights' => 0,
                    'checkins_count' => 0,
                    'booked_revenue' => 0.0,
                    'fnb_revenue' => 0.0,
                    'tax_amount' => 0.0,
                    'collected_cash' => 0.0,
                    'expenses' => 0.0,
                ];
                $cursor->addMonth();
            }
        }

        $keyFmt = $granularity === 'daily' ? 'Y-m-d' : 'Y-m';

        foreach ($allocations as $al) {
            $k = Carbon::parse($al->stay_date)->format($keyFmt);
            if (isset($buckets[$k])) {
                $buckets[$k]['occupied_nights']++;
            }
        }

        foreach ($bookings as $bk) {
            if (! $bk->status->countsAsActiveRevenue()) {
                continue;
            }
            $k = $bk->check_in_date ? $bk->check_in_date->format($keyFmt) : '';
            if (isset($buckets[$k])) {
                $buckets[$k]['checkins_count']++;
                $buckets[$k]['booked_revenue'] = round($buckets[$k]['booked_revenue'] + (float) $bk->total_amount, 2);
                $buckets[$k]['tax_amount'] = round($buckets[$k]['tax_amount'] + (float) $bk->tax_amount, 2);
            }
        }

        foreach ($fnbOrders as $fo) {
            $k = Carbon::parse($fo->created_at)->format($keyFmt);
            if (isset($buckets[$k])) {
                $buckets[$k]['fnb_revenue'] = round($buckets[$k]['fnb_revenue'] + (float) $fo->total_amount, 2);
            }
        }

        foreach ($payments as $pm) {
            $k = $pm->paid_at ? $pm->paid_at->format($keyFmt) : '';
            if (isset($buckets[$k])) {
                $buckets[$k]['collected_cash'] = round($buckets[$k]['collected_cash'] + (float) $pm->amount, 2);
            }
        }

        foreach ($expenses as $ex) {
            $k = $ex->expense_date ? $ex->expense_date->format($keyFmt) : '';
            if (isset($buckets[$k])) {
                $buckets[$k]['expenses'] = round($buckets[$k]['expenses'] + (float) $ex->amount, 2);
            }
        }

        $rows = array_values(array_map(function (array $row): array {
            $row['net_surplus'] = round($row['collected_cash'] - $row['expenses'], 2);

            return $row;
        }, $buckets));

        return [
            'granularity' => $granularity,
            'rows' => $rows,
        ];
    }

    public function paymentsCashbookRegister(
        array $propertyIds,
        Carbon $from,
        Carbon $to,
        string $paymentMethod = '',
        string $search = ''
    ): array {
        if (empty($propertyIds)) {
            return ['summary' => ['total_captured' => 0.0, 'advance_captured' => 0.0, 'refunds' => 0.0, 'net_cash' => 0.0, 'by_method' => []], 'rows' => []];
        }

        $term = trim($search);

        $payments = Payment::query()
            ->with(['property:id,code,name', 'booking.guest:id,full_name,phone', 'receipt:id,payment_id,receipt_number'])
            ->whereIn('property_id', $propertyIds)
            ->whereBetween('paid_at', [$from->copy()->startOfDay(), $to->copy()->endOfDay()])
            ->when($paymentMethod !== '', fn ($q) => $q->where('method', $paymentMethod))
            ->when($term !== '', function ($q) use ($term): void {
                $q->where(function ($sub) use ($term): void {
                    $sub->where('payment_reference', 'like', "%{$term}%")
                        ->orWhere('external_reference', 'like', "%{$term}%")
                        ->orWhereHas('receipt', fn ($rq) => $rq->where('receipt_number', 'like', "%{$term}%"))
                        ->orWhereHas('booking', fn ($bq) => $bq->where('booking_number', 'like', "%{$term}%"));
                });
            })
            ->orderByDesc('paid_at')
            ->orderByDesc('id')
            ->limit(350)
            ->get();

        $refunds = round((float) Refund::query()
            ->whereIn('property_id', $propertyIds)
            ->whereBetween('processed_at', [$from->copy()->startOfDay(), $to->copy()->endOfDay()])
            ->where('status', 'processed')
            ->sum('amount'), 2);

        $captured = $payments->filter(fn (Payment $p) => in_array($p->status, [
            PaymentStatus::Captured,
            PaymentStatus::PartiallyRefunded,
            PaymentStatus::Refunded,
        ], true));

        $byMethod = $captured->groupBy(fn (Payment $p) => $p->method->label())
            ->map(fn ($grp) => [
                'count' => $grp->count(),
                'amount' => round((float) $grp->sum('amount'), 2),
            ])->all();

        $totalCaptured = round((float) $captured->sum('amount'), 2);
        $advanceCaptured = round((float) $captured->where('is_advance', true)->sum('amount'), 2);

        $rows = $payments->map(fn (Payment $p): array => [
            'id' => $p->id,
            'receipt_number' => $p->receipt?->receipt_number ?: $p->payment_reference,
            'payment_reference' => $p->payment_reference,
            'paid_at' => $p->paid_at?->format('Y-m-d H:i') ?? '',
            'property_code' => $p->property?->code ?? '',
            'booking_number' => $p->booking?->booking_number ?? '—',
            'guest_name' => $p->booking?->guest?->full_name ?? 'Guest',
            'guest_phone' => $p->booking?->guest?->phone ?? '',
            'method_label' => $p->method->label(),
            'method_value' => $p->method->value,
            'is_advance' => (bool) $p->is_advance,
            'external_reference' => $p->external_reference ?: ($p->gateway_payment_id ?: '—'),
            'gateway_provider' => $p->gateway_provider ?: '',
            'amount' => (float) $p->amount,
            'status' => strtoupper($p->status->value),
            'notes' => (string) ($p->notes ?? ''),
        ])->all();

        return [
            'summary' => [
                'count' => count($rows),
                'total_captured' => $totalCaptured,
                'advance_captured' => $advanceCaptured,
                'settlement_captured' => round(max(0, $totalCaptured - $advanceCaptured), 2),
                'refunds' => $refunds,
                'net_cash' => round($totalCaptured - $refunds, 2),
                'by_method' => $byMethod,
            ],
            'rows' => $rows,
        ];
    }

    public function diningAndActivitiesRegister(array $propertyIds, Carbon $from, Carbon $to, string $search = ''): array
    {
        $empty = [
            'available' => false,
            'summary' => [
                'orders_count' => 0,
                'fnb_subtotal' => 0.0,
                'fnb_discount' => 0.0,
                'fnb_tax' => 0.0,
                'fnb_total' => 0.0,
                'folio_posted' => 0.0,
                'table_reservations' => 0,
                'activity_passes' => 0,
                'activity_revenue' => 0.0,
            ],
            'orders' => [],
            'activities' => [],
        ];

        if (empty($propertyIds) || ! Schema::hasTable('restaurant_orders')) {
            return $empty;
        }

        $term = trim($search);
        $propsById = Property::query()->whereIn('id', $propertyIds)->get(['id', 'code', 'name'])->keyBy('id');

        $ordersQuery = DB::table('restaurant_orders')
            ->whereIn('property_id', $propertyIds)
            ->whereBetween('created_at', [$from->copy()->startOfDay(), $to->copy()->endOfDay()])
            ->when($term !== '', function ($q) use ($term): void {
                $q->where(function ($sub) use ($term): void {
                    $sub->where('order_number', 'like', "%{$term}%")
                        ->orWhere('guest_name', 'like', "%{$term}%")
                        ->orWhere('delivery_location_label', 'like', "%{$term}%");
                });
            })
            ->orderByDesc('created_at')
            ->limit(250)
            ->get();

        $activeOrders = $ordersQuery->where('status', '!=', 'cancelled');

        $activityRows = [];
        $activityRev = 0.0;
        if (Schema::hasTable('activity_bookings') && Schema::hasTable('property_activities')) {
            $actRecords = DB::table('activity_bookings')
                ->leftJoin('property_activities', 'property_activities.id', '=', 'activity_bookings.property_activity_id')
                ->whereIn('activity_bookings.property_id', $propertyIds)
                ->whereDate('activity_bookings.activity_date', '>=', $from->toDateString())
                ->whereDate('activity_bookings.activity_date', '<=', $to->toDateString())
                ->select([
                    'activity_bookings.*',
                    'property_activities.name as activity_name',
                    'property_activities.activity_type as activity_type',
                ])
                ->orderByDesc('activity_bookings.activity_date')
                ->limit(150)
                ->get();

            $activityRev = round((float) $actRecords->where('status', '!=', 'cancelled')->sum('total_amount'), 2);
            $activityRows = $actRecords->map(fn ($a) => [
                'pass_number' => $a->pass_number,
                'property_code' => $propsById->get($a->property_id)?->code ?? '',
                'activity_name' => $a->activity_name ?? 'Activity',
                'activity_type' => $a->activity_type ?? '',
                'guest_name' => $a->guest_name,
                'activity_date' => $a->activity_date,
                'time_slot' => $a->time_slot,
                'participants' => (int) $a->participants,
                'payment_mode' => strtoupper((string) $a->payment_mode),
                'total_amount' => (float) $a->total_amount,
                'status' => strtoupper((string) $a->status),
            ])->all();
        }

        $tableReservationsCount = Schema::hasTable('restaurant_table_bookings')
            ? (int) DB::table('restaurant_table_bookings')
                ->whereIn('property_id', $propertyIds)
                ->whereDate('reservation_date', '>=', $from->toDateString())
                ->whereDate('reservation_date', '<=', $to->toDateString())
                ->where('status', '!=', 'cancelled')
                ->count()
            : 0;

        $orders = $ordersQuery->map(fn ($o) => [
            'order_number' => $o->order_number,
            'bill_number' => $o->bill_number ?? '',
            'created_at' => Carbon::parse($o->created_at)->format('Y-m-d H:i'),
            'property_code' => $propsById->get($o->property_id)?->code ?? '',
            'guest_name' => $o->guest_name,
            'zone' => strtoupper(str_replace('_', ' ', (string) $o->delivery_zone_code)),
            'location' => $o->delivery_location_label,
            'payment_mode' => strtoupper(str_replace('_', ' ', (string) $o->payment_mode)),
            'subtotal' => (float) $o->subtotal_amount,
            'discount' => (float) ($o->discount_amount ?? 0),
            'discount_comment' => (string) ($o->discount_comment ?? ''),
            'tax' => (float) $o->tax_amount,
            'total' => (float) $o->total_amount,
            'status' => strtoupper((string) $o->status),
        ])->all();

        return [
            'available' => true,
            'summary' => [
                'orders_count' => $activeOrders->count(),
                'fnb_subtotal' => round((float) $activeOrders->sum('subtotal_amount'), 2),
                'fnb_discount' => round((float) $activeOrders->sum('discount_amount'), 2),
                'fnb_tax' => round((float) $activeOrders->sum('tax_amount'), 2),
                'fnb_total' => round((float) $activeOrders->sum('total_amount'), 2),
                'folio_posted' => round((float) $activeOrders->where('payment_mode', 'post_to_folio')->sum('total_amount'), 2),
                'table_reservations' => $tableReservationsCount,
                'activity_passes' => count($activityRows),
                'activity_revenue' => $activityRev,
            ],
            'orders' => $orders,
            'activities' => $activityRows,
        ];
    }

    public function expensesAndOperationsRegister(array $propertyIds, Carbon $from, Carbon $to): array
    {
        if (empty($propertyIds)) {
            return [
                'summary' => ['approved_expenses' => 0.0, 'pending_expenses' => 0.0, 'parking_revenue' => 0.0, 'parking_vehicles' => 0, 'by_category' => []],
                'expenses' => [],
            ];
        }

        $expenses = Expense::query()
            ->with(['property:id,code,name', 'vendor:id,name', 'recordedBy:id,name'])
            ->whereIn('property_id', $propertyIds)
            ->whereBetween('expense_date', [$from->toDateString(), $to->toDateString()])
            ->orderByDesc('expense_date')
            ->orderByDesc('id')
            ->limit(250)
            ->get();

        $approved = $expenses->where('approval_status', 'approved');
        $pending = $expenses->where('approval_status', '!=', 'approved');

        $byCategory = $approved->groupBy(fn (Expense $e) => strtoupper((string) ($e->category ?: 'GENERAL')))
            ->map(fn ($grp) => [
                'count' => $grp->count(),
                'amount' => round((float) $grp->sum('amount'), 2),
            ])->all();

        $parkingVehicles = 0;
        $parkingRevenue = 0.0;
        if (Schema::hasTable('parking_entries')) {
            $pQuery = DB::table('parking_entries')
                ->whereIn('property_id', $propertyIds)
                ->whereBetween('checked_in_at', [$from->copy()->startOfDay(), $to->copy()->endOfDay()]);
            $parkingVehicles = (int) (clone $pQuery)->count();
            $parkingRevenue = round((float) (clone $pQuery)->sum('fee_amount'), 2);
        }

        $rows = $expenses->map(fn (Expense $e): array => [
            'id' => $e->id,
            'expense_date' => $e->expense_date?->toDateString() ?? '',
            'property_code' => $e->property?->code ?? '',
            'category' => strtoupper(str_replace('_', ' ', (string) ($e->category ?? 'General'))),
            'title' => (string) ($e->title ?? $e->description ?? 'Operational Expense'),
            'vendor_name' => $e->vendor?->name ?: 'Direct Purchase',
            'payment_method' => strtoupper((string) ($e->payment_method ?? 'cash')),
            'amount' => (float) $e->amount,
            'tax_amount' => (float) ($e->tax_amount ?? 0),
            'approval_status' => strtoupper((string) ($e->approval_status ?? 'approved')),
            'recorded_by' => $e->recordedBy?->name ?? 'Staff',
        ])->all();

        return [
            'summary' => [
                'approved_expenses' => round((float) $approved->sum('amount'), 2),
                'pending_expenses' => round((float) $pending->sum('amount'), 2),
                'parking_revenue' => $parkingRevenue,
                'parking_vehicles' => $parkingVehicles,
                'by_category' => $byCategory,
            ],
            'expenses' => $rows,
        ];
    }

    private function emptySummary(): array
    {
        return [
            'total_units' => 0,
            'sellable_unit_nights' => 0,
            'occupied_nights' => 0,
            'occupancy_percent' => 0.0,
            'adr' => 0.0,
            'revpar' => 0.0,
            'alos' => 0.0,
            'booked_revenue' => 0.0,
            'gross_room_revenue' => 0.0,
            'discounts' => 0.0,
            'taxes' => 0.0,
            'collected_cash' => 0.0,
            'refunds' => 0.0,
            'net_collected' => 0.0,
            'outstanding_balances' => 0.0,
            'approved_expenses' => 0.0,
            'cancellation_rate' => 0.0,
            'no_show_rate' => 0.0,
            'channel_mix' => [],
        ];
    }
}
