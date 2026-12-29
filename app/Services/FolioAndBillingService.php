<?php

namespace App\Services;

use App\Enums\BookingStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Mail\PaymentReceiptAndInvoiceMail;
use App\Models\Booking;
use App\Models\CashShift;
use App\Models\CreditNote;
use App\Models\Folio;
use App\Models\FolioItem;
use App\Models\Invoice;
use App\Models\InvoiceLine;
use App\Models\Payment;
use App\Models\Receipt;
use App\Models\Refund;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use InvalidArgumentException;

class FolioAndBillingService
{
    public function __construct(
        private readonly InvoiceNumberService $invoiceNumbers,
        private readonly AuditService $audit,
        private readonly NotificationCentreService $notifications
    ) {}

    public function ensureFolioForBooking(Booking $booking): Folio
    {
        return DB::transaction(function () use ($booking): Folio {
            $folio = Folio::query()->where('booking_id', $booking->id)->first();
            if ($folio) {
                return $folio;
            }

            $folio = Folio::query()->create([
                'organization_id' => $booking->organization_id,
                'property_id' => $booking->property_id,
                'booking_id' => $booking->id,
                'folio_number' => 'FOL-'.$booking->booking_number,
                'status' => 'open',
            ]);

            $booking->loadMissing('items.roomType', 'property.taxProfile');
            $sac = $booking->property?->taxProfile?->sac_hsn_code ?? '996311';

            foreach ($booking->items as $item) {
                $taxRate = $item->tax_amount > 0
                    ? ($booking->applied_gst_rate !== null
                        ? round((float) $booking->applied_gst_rate, 2)
                        : ($item->subtotal_amount > 0 ? round(($item->tax_amount / $item->subtotal_amount) * 100, 2) : 0.0))
                    : 0.0;

                FolioItem::query()->create([
                    'organization_id' => $booking->organization_id,
                    'property_id' => $booking->property_id,
                    'folio_id' => $folio->id,
                    'category' => 'accommodation',
                    'description' => ($item->roomType?->name ?? 'Stay')." ({$booking->nights} nights)",
                    'sac_hsn_code' => $sac,
                    'quantity' => 1,
                    'unit_price' => $item->subtotal_amount,
                    'tax_rate' => $taxRate,
                    'tax_amount' => $item->tax_amount,
                    'total_amount' => $item->total_amount,
                    'posted_date' => now()->toDateString(),
                ]);
            }

            if ($booking->discount_amount > 0) {
                FolioItem::query()->create([
                    'organization_id' => $booking->organization_id,
                    'property_id' => $booking->property_id,
                    'folio_id' => $folio->id,
                    'category' => 'discount',
                    'description' => 'Coupon / Promotional Discount',
                    'sac_hsn_code' => $sac,
                    'quantity' => 1,
                    'unit_price' => -$booking->discount_amount,
                    'tax_rate' => 0,
                    'tax_amount' => 0,
                    'total_amount' => -$booking->discount_amount,
                    'posted_date' => now()->toDateString(),
                ]);
            }

            return $this->recalculateFolio($folio);
        });
    }

    public function syncAccommodationFolioItems(Booking $booking, ?float $explicitTaxRate = null, ?User $actor = null): Folio
    {
        $folio = $this->ensureFolioForBooking($booking);

        return DB::transaction(function () use ($folio, $booking, $explicitTaxRate, $actor): Folio {
            $booking->load(['items.roomType', 'property.taxProfile']);
            $sac = $booking->property?->taxProfile?->sac_hsn_code ?? '996311';

            $folio->items()
                ->where('is_voided', false)
                ->where(function ($query): void {
                    $query->where('category', 'accommodation')
                        ->orWhere(function ($sub): void {
                            $sub->where('category', 'discount')
                                ->where('description', 'Coupon / Promotional Discount');
                        });
                })
                ->delete();

            foreach ($booking->items as $item) {
                $taxRate = $item->tax_amount > 0
                    ? ($explicitTaxRate !== null
                        ? round($explicitTaxRate, 2)
                        : ($booking->applied_gst_rate !== null
                            ? round((float) $booking->applied_gst_rate, 2)
                            : ($item->subtotal_amount > 0 ? round(($item->tax_amount / $item->subtotal_amount) * 100, 2) : 0.0)))
                    : 0.0;

                $modeTag = match ($booking->pricing_mode ?? 'standard') {
                    'inclusive_gst' => ' · GST Extracted',
                    'without_gst' => ' · Without GST',
                    'custom_tariff' => ' · Custom Tariff',
                    default => '',
                };

                FolioItem::query()->create([
                    'organization_id' => $booking->organization_id,
                    'property_id' => $booking->property_id,
                    'folio_id' => $folio->id,
                    'category' => 'accommodation',
                    'description' => ($item->roomType?->name ?? 'Stay')." ({$booking->nights} nights{$modeTag})",
                    'sac_hsn_code' => $sac,
                    'quantity' => 1,
                    'unit_price' => $item->subtotal_amount,
                    'tax_rate' => $taxRate,
                    'tax_amount' => $item->tax_amount,
                    'total_amount' => $item->total_amount,
                    'posted_date' => now()->toDateString(),
                    'posted_by_user_id' => $actor?->id,
                ]);
            }

            if ($booking->discount_amount > 0) {
                FolioItem::query()->create([
                    'organization_id' => $booking->organization_id,
                    'property_id' => $booking->property_id,
                    'folio_id' => $folio->id,
                    'category' => 'discount',
                    'description' => 'Coupon / Promotional Discount',
                    'sac_hsn_code' => $sac,
                    'quantity' => 1,
                    'unit_price' => -$booking->discount_amount,
                    'tax_rate' => 0,
                    'tax_amount' => 0,
                    'total_amount' => -$booking->discount_amount,
                    'posted_date' => now()->toDateString(),
                    'posted_by_user_id' => $actor?->id,
                ]);
            }

            $updatedFolio = $this->recalculateFolio($folio);

            if ($booking->invoices()->where('document_type', 'tax_invoice')->exists()) {
                $this->syncOrIssueTaxInvoice($booking->fresh(), $actor);
            }

            return $updatedFolio;
        });
    }

    public function addFolioCharge(
        Booking $booking,
        string $category,
        string $description,
        float $quantity,
        float $unitPrice,
        float $taxRatePercent = 0.0,
        ?User $actor = null
    ): FolioItem {
        $folio = $this->ensureFolioForBooking($booking);

        $item = DB::transaction(function () use ($folio, $booking, $category, $description, $quantity, $unitPrice, $taxRatePercent, $actor): FolioItem {
            $base = round($quantity * $unitPrice, 2);
            $isDiscount = $category === 'discount' || $base < 0;
            $taxAmount = $isDiscount ? 0.0 : round($base * ($taxRatePercent / 100), 2);
            $lineTotal = round($base + $taxAmount, 2);

            $folioItem = FolioItem::query()->create([
                'organization_id' => $booking->organization_id,
                'property_id' => $booking->property_id,
                'folio_id' => $folio->id,
                'category' => $category,
                'description' => $description,
                'sac_hsn_code' => $category === 'accommodation' ? '996311' : '996331',
                'quantity' => $quantity,
                'unit_price' => $unitPrice,
                'tax_rate' => $taxRatePercent,
                'tax_amount' => $taxAmount,
                'total_amount' => $lineTotal,
                'posted_date' => now()->toDateString(),
                'posted_by_user_id' => $actor?->id,
            ]);

            $this->recalculateFolio($folio);
            $this->audit->record('folio.charge_posted', $actor, $booking->organization_id, $booking->property_id, $folioItem, null, $folioItem->toArray());

            return $folioItem;
        });

        return $item;
    }

    public function recalculateFolio(Folio $folio): Folio
    {
        $items = $folio->items()->where('is_voided', false)->get();

        $charges = 0.0;
        $discounts = 0.0;
        $taxes = 0.0;

        foreach ($items as $item) {
            if ($item->category === 'discount' || $item->total_amount < 0) {
                $discounts += abs((float) $item->total_amount);
            } else {
                $charges += round((float) $item->quantity * (float) $item->unit_price, 2);
                $taxes += (float) $item->tax_amount;
            }
        }

        $capturedPayments = (float) Payment::query()
            ->where('booking_id', $folio->booking_id)
            ->whereIn('status', [
                PaymentStatus::Captured->value,
                PaymentStatus::PartiallyRefunded->value,
                PaymentStatus::Refunded->value,
            ])
            ->sum('amount');

        $refunds = (float) Refund::query()
            ->where('booking_id', $folio->booking_id)
            ->where('status', 'processed')
            ->sum('amount');

        $netBilled = round(max(0, $charges + $taxes - $discounts), 2);
        $netPaid = round(max(0, $capturedPayments - $refunds), 2);
        $balanceDue = round(max(0, $netBilled - $netPaid), 2);

        $folio->update([
            'total_charges' => round($charges, 2),
            'total_discounts' => round($discounts, 2),
            'total_taxes' => round($taxes, 2),
            'total_payments' => round($capturedPayments, 2),
            'total_refunds' => round($refunds, 2),
            'balance_due' => $balanceDue,
            'status' => $balanceDue <= 0.01 ? 'settled' : 'open',
        ]);

        $bookingSubtotal = (float) Booking::query()->whereKey($folio->booking_id)->value('subtotal_amount');
        $advancePaid = (float) Payment::query()
            ->where('booking_id', $folio->booking_id)
            ->where('is_advance', true)
            ->whereIn('status', [
                PaymentStatus::Captured->value,
                PaymentStatus::PartiallyRefunded->value,
            ])
            ->sum('amount');

        Booking::query()->whereKey($folio->booking_id)->update([
            'extra_charges_amount' => round(max(0, $charges - $bookingSubtotal), 2),
            'discount_amount' => round($discounts, 2),
            'tax_amount' => round($taxes, 2),
            'total_amount' => $netBilled,
            'advance_paid_amount' => round($advancePaid, 2),
            'paid_amount' => $netPaid,
            'balance_due' => $balanceDue,
        ]);

        return $folio->fresh();
    }

    public function recordPayment(
        Booking $booking,
        float $amount,
        PaymentMethod $method,
        ?User $actor = null,
        bool $isAdvance = false,
        ?string $externalReference = null,
        ?string $notes = null,
        ?string $gatewayProvider = null,
        ?string $gatewayOrderId = null,
        ?string $gatewayPaymentId = null,
        ?Invoice $invoice = null
    ): Payment {
        if ($amount <= 0) {
            throw new InvalidArgumentException('Payment amount must be greater than zero.');
        }

        $folio = $this->ensureFolioForBooking($booking);

        $wasAutoConfirmed = false;

        $payment = DB::transaction(function () use (
            $booking,
            $folio,
            $amount,
            $method,
            $actor,
            $isAdvance,
            $externalReference,
            $notes,
            $gatewayProvider,
            $gatewayOrderId,
            $gatewayPaymentId,
            $invoice,
            &$wasAutoConfirmed
        ): Payment {
            $openShiftId = $actor ? CashShift::query()
                ->where('property_id', $booking->property_id)
                ->where('user_id', $actor->id)
                ->where('status', 'open')
                ->value('id') : null;

            $payment = Payment::query()->create([
                'organization_id' => $booking->organization_id,
                'property_id' => $booking->property_id,
                'booking_id' => $booking->id,
                'folio_id' => $folio->id,
                'invoice_id' => $invoice?->id,
                'cash_shift_id' => $openShiftId,
                'payment_reference' => 'PAY-'.strtoupper(Str::random(8)),
                'method' => $method->value,
                'status' => PaymentStatus::Captured->value,
                'is_advance' => $isAdvance,
                'amount' => round($amount, 2),
                'currency' => $booking->currency,
                'gateway_provider' => $gatewayProvider,
                'gateway_order_id' => $gatewayOrderId,
                'gateway_payment_id' => $gatewayPaymentId,
                'external_reference' => $externalReference,
                'notes' => $notes,
                'paid_at' => now(),
                'received_by_user_id' => $actor?->id,
            ]);

            $receiptNum = $this->invoiceNumbers->nextNumber(
                $booking->organization_id,
                $booking->property_id,
                'receipt',
                $booking->property?->code
            );

            Receipt::query()->create([
                'organization_id' => $booking->organization_id,
                'property_id' => $booking->property_id,
                'payment_id' => $payment->id,
                'booking_id' => $booking->id,
                'receipt_number' => $receiptNum['number'],
                'amount' => $payment->amount,
                'issued_at' => now(),
            ]);

            $updatedFolio = $this->recalculateFolio($folio);

            // Auto-confirm pending/hold bookings once payment meets deposit threshold
            $freshBooking = $booking->fresh();
            if (in_array($freshBooking->status, [BookingStatus::Hold, BookingStatus::PendingConfirmation], true)
                && $freshBooking->paid_amount >= max(1, (float) $freshBooking->deposit_required_amount)) {
                $freshBooking->update([
                    'status' => BookingStatus::Confirmed->value,
                    'confirmed_at' => now(),
                    'hold_expires_at' => null,
                ]);
                $wasAutoConfirmed = true;
            }

            if ($invoice) {
                $paidInv = round((float) $invoice->paid_amount + $payment->amount, 2);
                $dueInv = round(max(0, (float) $invoice->total_amount - $paidInv), 2);
                $invoice->update([
                    'paid_amount' => $paidInv,
                    'due_amount' => $dueInv,
                    'status' => $dueInv <= 0.01 ? 'paid' : 'partially_paid',
                ]);
            }

            $this->audit->record(
                'payment.captured',
                $actor,
                $booking->organization_id,
                $booking->property_id,
                $payment,
                null,
                ['amount' => $payment->amount, 'method' => $method->value, 'balance_due' => $updatedFolio->balance_due]
            );

            return $payment->load('receipt');
        });

        try {
            $booking->loadMissing('guest', 'property');
            $eventKey = $wasAutoConfirmed ? 'booking.confirmed' : 'payment.received';
            $this->notifications->dispatchEvent(
                $eventKey,
                $booking->property,
                [
                    'organization_id' => $booking->organization_id,
                    'booking_number' => $booking->booking_number,
                    'guest_id' => $booking->guest_id,
                    'guest_name' => $booking->guest?->full_name,
                    'guest_email' => $booking->guest?->email,
                    'guest_phone' => $booking->guest?->phone,
                    'property_name' => $booking->property?->name,
                    'amount_paid' => number_format($payment->amount, 2),
                    'total_amount' => number_format((float) $booking->total_amount, 2),
                    'amount' => '₹'.number_format($wasAutoConfirmed ? (float) $booking->total_amount : (float) $payment->amount, 2),
                    'receipt_number' => $payment->receipt?->receipt_number,
                    'status_label' => $wasAutoConfirmed ? 'Confirmed' : 'Payment Captured',
                    'check_in' => $booking->check_in_date->toDateString(),
                    'check_out' => $booking->check_out_date->toDateString(),
                ],
                $wasAutoConfirmed ? Booking::class : Payment::class,
                $wasAutoConfirmed ? $booking->id : $payment->id
            );
        } catch (\Throwable) {
            // Fault-isolated outbox
        }

        return $payment;
    }

    public function applyFinalBillDiscount(
        Booking $booking,
        string $discountType,
        float $discountValue = 0.0,
        ?string $discountComment = null,
        ?User $actor = null
    ): Booking {
        $normalizedType = match (strtolower(trim($discountType))) {
            'percentage', 'percent' => 'percentage',
            'fixed', 'amount' => 'fixed',
            default => 'none',
        };

        $cleanComment = trim((string) $discountComment);
        $folio = $this->ensureFolioForBooking($booking);

        return DB::transaction(function () use ($booking, $folio, $normalizedType, $discountValue, $cleanComment, $actor): Booking {
            $booking->loadMissing('property.taxProfile');
            $sac = $booking->property?->taxProfile?->sac_hsn_code ?? '996311';

            // Remove any previous Final Bill Discount folio row before recalculating
            $folio->items()
                ->where('category', 'discount')
                ->where('description', 'like', 'Final Bill Discount%')
                ->delete();

            $remainingItems = $folio->items()->where('is_voided', false)->get();
            $grossCharges = 0.0;
            $grossTax = 0.0;
            $otherDiscounts = 0.0;

            foreach ($remainingItems as $item) {
                if ($item->category === 'discount' || $item->total_amount < 0) {
                    $otherDiscounts += abs((float) $item->total_amount);
                } else {
                    $grossCharges += round((float) $item->quantity * (float) $item->unit_price, 2);
                    $grossTax += (float) $item->tax_amount;
                }
            }

            $preBillDiscountTotal = round(max(0.0, $grossCharges + $grossTax - $otherDiscounts), 2);
            $computedDiscount = 0.0;
            $storedValue = 0.0;

            if ($normalizedType === 'percentage' && $discountValue > 0 && $preBillDiscountTotal > 0) {
                $storedValue = min(100.0, round(max(0.0, $discountValue), 2));
                $computedDiscount = round($preBillDiscountTotal * ($storedValue / 100.0), 2);
            } elseif ($normalizedType === 'fixed' && $discountValue > 0 && $preBillDiscountTotal > 0) {
                $storedValue = round(max(0.0, $discountValue), 2);
                $computedDiscount = round(min($preBillDiscountTotal, $storedValue), 2);
            } else {
                $normalizedType = 'none';
            }

            if ($computedDiscount > 0) {
                $desc = 'Final Bill Discount';
                if ($normalizedType === 'percentage') {
                    $pctFormatted = rtrim(rtrim(number_format($storedValue, 2, '.', ''), '0'), '.');
                    $desc .= " ({$pctFormatted}%)";
                }
                if ($cleanComment !== '') {
                    $desc .= " — {$cleanComment}";
                }

                FolioItem::query()->create([
                    'organization_id' => $booking->organization_id,
                    'property_id' => $booking->property_id,
                    'folio_id' => $folio->id,
                    'category' => 'discount',
                    'description' => $desc,
                    'sac_hsn_code' => $sac,
                    'quantity' => 1,
                    'unit_price' => -$computedDiscount,
                    'tax_rate' => 0,
                    'tax_amount' => 0,
                    'total_amount' => -$computedDiscount,
                    'posted_date' => now()->toDateString(),
                    'posted_by_user_id' => $actor?->id,
                ]);
            }

            $booking->update([
                'bill_discount_type' => $normalizedType,
                'bill_discount_value' => $storedValue,
                'discount_comment' => $normalizedType !== 'none' && $cleanComment !== '' ? $cleanComment : null,
            ]);

            $this->recalculateFolio($folio);

            if ($booking->invoices()->where('document_type', 'tax_invoice')->exists()) {
                $this->syncOrIssueTaxInvoice($booking->fresh(), $actor);
            }

            $this->audit->record(
                'booking.final_bill_discount_applied',
                $actor,
                $booking->organization_id,
                $booking->property_id,
                $booking,
                null,
                [
                    'discount_type' => $normalizedType,
                    'discount_value' => $storedValue,
                    'computed_discount' => $computedDiscount,
                    'discount_comment' => $cleanComment,
                ]
            );

            return $booking->fresh(['folio.items', 'invoices', 'payments.receipt']);
        });
    }

    public function deleteInvoice(Invoice $invoice, User $actor): void
    {
        abort_unless($actor->isAdminOnly(), 403, 'Only Admin users may delete tax invoices.');

        $invNumber = $invoice->invoice_number;
        $orgId = $invoice->organization_id;
        $propId = $invoice->property_id;

        DB::transaction(function () use ($invoice): void {
            Payment::query()->where('invoice_id', $invoice->id)->update(['invoice_id' => null]);
            $invoice->creditNotes()->delete();
            $invoice->lines()->delete();
            $invoice->delete();
        });

        $this->audit->record('invoice.admin_deleted', $actor, $orgId, $propId, null, [
            'invoice_id' => $invoice->id,
            'invoice_number' => $invNumber,
        ], null);
    }

    public function issueInvoice(Booking $booking, string $documentType = 'tax_invoice', ?User $actor = null): Invoice
    {
        $folio = $this->ensureFolioForBooking($booking);
        $booking->loadMissing('property.organization', 'guest');

        $invoice = DB::transaction(function () use ($booking, $folio, $documentType, $actor): Invoice {
            $numData = $this->invoiceNumbers->nextNumber(
                $booking->organization_id,
                $booking->property_id,
                $documentType,
                $booking->property?->code
            );

            $property = $booking->property;
            $guest = $booking->guest;
            $items = $folio->items()->where('is_voided', false)->get();

            $taxable = 0.0;
            $discount = 0.0;
            $totalTax = 0.0;

            foreach ($items as $item) {
                if ($item->category === 'discount' || $item->total_amount < 0) {
                    $discount += abs((float) $item->total_amount);
                } else {
                    $taxable += round((float) $item->quantity * (float) $item->unit_price, 2);
                    $totalTax += (float) $item->tax_amount;
                }
            }

            $isInterState = $guest?->state && strcasecmp(trim($guest->state), trim((string) $property->state)) !== 0;
            $cgst = $isInterState ? 0.0 : round($totalTax / 2, 2);
            $sgst = $isInterState ? 0.0 : round($totalTax - $cgst, 2);
            $igst = $isInterState ? round($totalTax, 2) : 0.0;
            $totalAmount = round(max(0, $taxable + $totalTax - $discount), 2);
            $paidAmount = min($totalAmount, max(0, (float) $folio->total_payments - (float) $folio->total_refunds));
            $dueAmount = round(max(0, $totalAmount - $paidAmount), 2);

            $invoice = Invoice::query()->create([
                'organization_id' => $booking->organization_id,
                'property_id' => $booking->property_id,
                'booking_id' => $booking->id,
                'folio_id' => $folio->id,
                'guest_id' => $booking->guest_id,
                'document_type' => $documentType,
                'invoice_number' => $numData['number'],
                'financial_year' => $numData['financial_year'],
                'status' => $dueAmount <= 0.01 ? 'paid' : ($paidAmount > 0 ? 'partially_paid' : 'issued'),
                'issue_date' => now()->toDateString(),
                'due_date' => $booking->check_out_date->toDateString(),
                'billing_name' => $guest?->company_name ?: ($guest?->full_name ?? 'Guest'),
                'billing_gstin' => $guest?->company_gstin,
                'place_of_supply' => $guest?->state ?: $property?->place_of_supply,
                'billing_address' => trim(implode(', ', array_filter([$guest?->address_line, $guest?->city, $guest?->state]))),
                'taxable_amount' => round(max(0, $taxable - $discount), 2),
                'cgst_amount' => $cgst,
                'sgst_amount' => $sgst,
                'igst_amount' => $igst,
                'discount_amount' => round($discount, 2),
                'discount_type' => $booking->bill_discount_type ?? 'none',
                'discount_value' => round((float) ($booking->bill_discount_value ?? 0), 2),
                'discount_comment' => $booking->discount_comment,
                'total_amount' => $totalAmount,
                'paid_amount' => round($paidAmount, 2),
                'due_amount' => $dueAmount,
                'terms_text' => 'Thank you for staying with '.($property?->name ?? 'HCN Hospitality').'. Subject to Kolkata jurisdiction. Operational hospitality tax summary.',
                'snapshot_legal_json' => [
                    'legal_entity' => $property?->legal_entity_name ?: $property?->organization?->legal_name,
                    'gstin' => $property?->gstin ?: $property?->organization?->gstin,
                    'address' => $property?->address_line_1.', '.$property?->city.', '.$property?->state,
                    'sac_code' => $property?->taxProfile?->sac_hsn_code ?? '996311',
                ],
                'public_token' => Str::random(40),
                'issued_by_user_id' => $actor?->id,
            ]);

            foreach ($items as $item) {
                InvoiceLine::query()->create([
                    'invoice_id' => $invoice->id,
                    'description' => $item->description,
                    'sac_hsn_code' => $item->sac_hsn_code,
                    'quantity' => $item->quantity,
                    'unit_price' => $item->unit_price,
                    'taxable_value' => round((float) $item->quantity * (float) $item->unit_price, 2),
                    'tax_rate' => $item->tax_rate,
                    'tax_amount' => $item->tax_amount,
                    'line_total' => $item->total_amount,
                ]);
            }

            $this->audit->record('invoice.issued', $actor, $booking->organization_id, $booking->property_id, $invoice, null, [
                'invoice_number' => $invoice->invoice_number,
                'document_type' => $documentType,
                'total' => $invoice->total_amount,
            ]);

            return $invoice->load('lines');
        });

        try {
            if ($booking->guest?->email) {
                Mail::to($booking->guest->email)->send(new PaymentReceiptAndInvoiceMail($booking->fresh(), $invoice->fresh('lines')));
            }
        } catch (\Throwable) {
            // Fault-isolated email delivery
        }

        return $invoice;
    }

    public function syncOrIssueTaxInvoice(Booking $booking, ?User $actor = null): Invoice
    {
        $folio = $this->ensureFolioForBooking($booking);
        $booking->loadMissing('property.organization', 'guest');

        $existing = $booking->invoices()
            ->where('document_type', 'tax_invoice')
            ->latest('id')
            ->first();

        if (! $existing) {
            return $this->issueInvoice($booking, 'tax_invoice', $actor);
        }

        return DB::transaction(function () use ($existing, $booking, $folio): Invoice {
            $property = $booking->property;
            $guest = $booking->guest;
            $items = $folio->items()->where('is_voided', false)->get();

            $taxable = 0.0;
            $discount = 0.0;
            $totalTax = 0.0;

            foreach ($items as $item) {
                if ($item->category === 'discount' || $item->total_amount < 0) {
                    $discount += abs((float) $item->total_amount);
                } else {
                    $taxable += round((float) $item->quantity * (float) $item->unit_price, 2);
                    $totalTax += (float) $item->tax_amount;
                }
            }

            $isInterState = $guest?->state && strcasecmp(trim($guest->state), trim((string) $property->state)) !== 0;
            $cgst = $isInterState ? 0.0 : round($totalTax / 2, 2);
            $sgst = $isInterState ? 0.0 : round($totalTax - $cgst, 2);
            $igst = $isInterState ? round($totalTax, 2) : 0.0;
            $totalAmount = round(max(0, $taxable + $totalTax - $discount), 2);
            $paidAmount = min($totalAmount, max(0, (float) $folio->total_payments - (float) $folio->total_refunds));
            $dueAmount = round(max(0, $totalAmount - $paidAmount), 2);

            $existing->update([
                'status' => $dueAmount <= 0.01 ? 'paid' : ($paidAmount > 0 ? 'partially_paid' : 'issued'),
                'billing_name' => $guest?->company_name ?: ($guest?->full_name ?? $existing->billing_name),
                'billing_gstin' => $guest?->company_gstin,
                'place_of_supply' => $guest?->state ?: $property?->place_of_supply,
                'billing_address' => trim(implode(', ', array_filter([$guest?->address_line, $guest?->city, $guest?->state]))),
                'taxable_amount' => round(max(0, $taxable - $discount), 2),
                'cgst_amount' => $cgst,
                'sgst_amount' => $sgst,
                'igst_amount' => $igst,
                'discount_amount' => round($discount, 2),
                'discount_type' => $booking->bill_discount_type ?? 'none',
                'discount_value' => round((float) ($booking->bill_discount_value ?? 0), 2),
                'discount_comment' => $booking->discount_comment,
                'total_amount' => $totalAmount,
                'paid_amount' => round($paidAmount, 2),
                'due_amount' => $dueAmount,
            ]);

            $existing->lines()->delete();
            foreach ($items as $item) {
                InvoiceLine::query()->create([
                    'invoice_id' => $existing->id,
                    'description' => $item->description,
                    'sac_hsn_code' => $item->sac_hsn_code,
                    'quantity' => $item->quantity,
                    'unit_price' => $item->unit_price,
                    'taxable_value' => round((float) $item->quantity * (float) $item->unit_price, 2),
                    'tax_rate' => $item->tax_rate,
                    'tax_amount' => $item->tax_amount,
                    'line_total' => $item->total_amount,
                ]);
            }

            return $existing->fresh('lines');
        });
    }

    public function processRefund(
        Payment $payment,
        float $amount,
        string $reason,
        string $method = 'bank_transfer',
        ?User $actor = null
    ): Refund {
        $alreadyRefunded = (float) $payment->refunds()->where('status', 'processed')->sum('amount');
        if ($amount <= 0 || ($alreadyRefunded + $amount) > ($payment->amount + 0.01)) {
            throw new InvalidArgumentException('Refund amount exceeds remaining captured balance on this payment.');
        }

        return DB::transaction(function () use ($payment, $amount, $reason, $method, $actor, $alreadyRefunded): Refund {
            $refund = Refund::query()->create([
                'organization_id' => $payment->organization_id,
                'property_id' => $payment->property_id,
                'booking_id' => $payment->booking_id,
                'payment_id' => $payment->id,
                'refund_number' => 'REF-'.strtoupper(Str::random(8)),
                'amount' => round($amount, 2),
                'method' => $method,
                'status' => 'processed',
                'reason' => $reason,
                'processed_at' => now(),
                'processed_by_user_id' => $actor?->id,
            ]);

            $newTotalRefunded = $alreadyRefunded + $amount;
            $payment->update([
                'status' => $newTotalRefunded >= ($payment->amount - 0.01)
                    ? PaymentStatus::Refunded->value
                    : PaymentStatus::PartiallyRefunded->value,
            ]);

            if ($payment->folio_id) {
                $this->recalculateFolio($payment->folio);
            }

            $this->audit->record('payment.refunded', $actor, $payment->organization_id, $payment->property_id, $refund, null, [
                'refund_number' => $refund->refund_number,
                'amount' => $refund->amount,
                'reason' => $reason,
            ]);

            return $refund;
        });
    }

    public function issueCreditNote(Invoice $invoice, float $amount, string $reason, ?User $actor = null): CreditNote
    {
        return DB::transaction(function () use ($invoice, $amount, $reason, $actor): CreditNote {
            $numData = $this->invoiceNumbers->nextNumber(
                $invoice->organization_id,
                $invoice->property_id,
                'credit_note',
                $invoice->property?->code
            );

            $creditNote = CreditNote::query()->create([
                'organization_id' => $invoice->organization_id,
                'property_id' => $invoice->property_id,
                'invoice_id' => $invoice->id,
                'credit_note_number' => $numData['number'],
                'issue_date' => now()->toDateString(),
                'amount' => round($amount, 2),
                'reason' => $reason,
                'issued_by_user_id' => $actor?->id,
            ]);

            $this->audit->record('invoice.credit_note_issued', $actor, $invoice->organization_id, $invoice->property_id, $creditNote, null, $creditNote->toArray());

            return $creditNote;
        });
    }

    public function openCashShift(int $organizationId, int $propertyId, User $user, float $openingCash): CashShift
    {
        $existing = CashShift::query()
            ->where('property_id', $propertyId)
            ->where('user_id', $user->id)
            ->where('status', 'open')
            ->first();

        if ($existing) {
            return $existing;
        }

        $shift = CashShift::query()->create([
            'organization_id' => $organizationId,
            'property_id' => $propertyId,
            'user_id' => $user->id,
            'opened_at' => now(),
            'opening_cash' => round($openingCash, 2),
            'expected_cash' => round($openingCash, 2),
            'status' => 'open',
        ]);

        $this->audit->record('cash_shift.opened', $user, $organizationId, $propertyId, $shift);

        return $shift;
    }

    public function closeCashShift(CashShift $shift, float $countedCash, ?string $notes = null, ?User $actor = null): CashShift
    {
        $payments = Payment::query()
            ->where('cash_shift_id', $shift->id)
            ->where('status', PaymentStatus::Captured->value)
            ->get();

        $summary = $payments->groupBy(fn (Payment $p) => $p->method->value)->map(fn ($group) => round($group->sum('amount'), 2))->all();
        $cashCollected = (float) ($summary[PaymentMethod::Cash->value] ?? 0.0);
        $expectedCash = round((float) $shift->opening_cash + $cashCollected, 2);
        $variance = round($countedCash - $expectedCash, 2);

        $shift->update([
            'closed_at' => now(),
            'expected_cash' => $expectedCash,
            'counted_cash' => round($countedCash, 2),
            'variance_amount' => $variance,
            'method_summary_json' => $summary,
            'closing_notes' => $notes,
            'status' => 'closed',
        ]);

        $this->audit->record('cash_shift.closed', $actor ?? $shift->user, $shift->organization_id, $shift->property_id, $shift, null, [
            'expected_cash' => $expectedCash,
            'counted_cash' => $countedCash,
            'variance' => $variance,
        ]);

        return $shift->fresh();
    }
}
