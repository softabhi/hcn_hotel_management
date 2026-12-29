@extends('emails.layouts.luxury')

@section('content')
    <p style="margin:0 0 14px 0;">Namaskar <strong>{{ $booking->guest?->full_name ?? 'Valued Guest' }}</strong>,</p>
    <p style="margin:0 0 18px 0;color:#334155;">
        @if($payment)
            Thank you! We have captured your payment of <strong style="color:#0F5E4E;">₹{{ number_format((float) $payment->amount, 2) }}</strong> via <strong>{{ $payment->method?->label() ?? 'Online Checkout' }}</strong> for booking <strong class="mono">{{ $booking->booking_number }}</strong> at <strong>{{ $booking->property?->name }}</strong>. Your official payment receipt and itemized GST tax invoice are summarized below.
        @else
            Your official GST tax invoice <strong class="mono">{{ $invoice->invoice_number }}</strong> for booking <strong class="mono">{{ $booking->booking_number }}</strong> at <strong>{{ $booking->property?->name }}</strong> has been generated.
        @endif
    </p>

    {{-- Summary Strip --}}
    @php
        $prop = $booking->property;
        $addrLine1 = trim((string) ($prop?->address_line_1 ?? ''));
        $addrParts = [];
        if ($addrLine1 !== '') {
            $addrParts[] = rtrim($addrLine1, ", \t");
        }
        foreach ([$prop?->area, $prop?->city, $prop?->state, $prop?->postal_code] as $part) {
            $clean = trim((string) ($part ?? ''), ", \t");
            if ($clean !== '' && ($addrLine1 === '' || stripos($addrLine1, $clean) === false)) {
                $addrParts[] = $clean;
            }
        }
        $hotelAddress = implode(', ', array_unique($addrParts));
    @endphp
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin:18px 0;border-radius:16px;background-color:#ECFDF5;border:1px solid #A7F3D0;">
        <tr>
            <td style="padding:16px 20px;">
                <table role="presentation" width="100%" cellpadding="4" cellspacing="0" border="0" style="font-size:13px;">
                    <tr>
                        <td style="color:#065F46;">Invoice Number</td>
                        <td align="right" class="mono" style="font-weight:700;color:#064E3B;">{{ $invoice->invoice_number }}</td>
                    </tr>
                    @if($payment?->receipt)
                        <tr>
                            <td style="color:#065F46;">Receipt Number</td>
                            <td align="right" class="mono" style="font-weight:700;color:#064E3B;">{{ $payment->receipt->receipt_number }}</td>
                        </tr>
                    @endif
                    @if($hotelAddress !== '')
                        <tr>
                            <td valign="top" style="color:#065F46;">Hotel Address</td>
                            <td align="right" style="font-weight:600;color:#064E3B;">{{ $hotelAddress }}</td>
                        </tr>
                    @endif
                    @if($prop?->contact_phone)
                        <tr>
                            <td style="color:#065F46;">Hotel Contact No</td>
                            <td align="right" class="mono" style="font-weight:600;color:#064E3B;">{{ $prop->contact_phone }}</td>
                        </tr>
                    @endif
                    @if($prop?->contact_email)
                        <tr>
                            <td style="color:#065F46;">Hotel Email</td>
                            <td align="right" style="font-weight:600;color:#064E3B;">
                                <a href="mailto:{{ $prop->contact_email }}" style="color:#064E3B;text-decoration:none;">{{ $prop->contact_email }}</a>
                            </td>
                        </tr>
                    @endif
                    <tr>
                        <td style="color:#065F46;">Stay Dates</td>
                        <td align="right" style="font-weight:600;color:#064E3B;">
                            {{ $booking->check_in_date->format('d M Y') }} &rarr; {{ $booking->check_out_date->format('d M Y') }} ({{ $booking->nights }}N)
                        </td>
                    </tr>
                    <tr>
                        <td style="color:#065F46;">Place of Supply / Billing State</td>
                        <td align="right" style="font-weight:600;color:#064E3B;">{{ $invoice->place_of_supply ?: 'West Bengal' }}</td>
                    </tr>
                    @if($invoice->billing_gstin)
                        <tr>
                            <td style="color:#065F46;">Buyer GSTIN</td>
                            <td align="right" class="mono" style="font-weight:700;color:#064E3B;">{{ $invoice->billing_gstin }}</td>
                        </tr>
                    @endif
                </table>
            </td>
        </tr>
    </table>

    {{-- Itemized GST Invoice Lines --}}
    <table role="presentation" width="100%" cellpadding="8" cellspacing="0" border="0" style="margin:18px 0;border-collapse:collapse;border:1px solid #E2D7C3;font-size:12px;">
        <thead>
            <tr style="background-color:#0B101E;color:#FAF7F2;text-transform:uppercase;letter-spacing:1px;font-size:10px;">
                <th align="left" style="padding:10px;">Description &amp; SAC</th>
                <th align="right" style="padding:10px;">Taxable</th>
                <th align="right" style="padding:10px;">GST</th>
                <th align="right" style="padding:10px;">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($invoice->lines as $line)
                <tr style="border-bottom:1px solid #E2D7C3;">
                    <td style="padding:10px;color:#11161C;">
                        <strong>{{ $line->description }}</strong><br>
                        <span class="mono" style="font-size:10px;color:#64748B;">SAC {{ $line->sac_hsn_code ?: '996311' }} &middot; Qty {{ number_format((float) $line->quantity, 0) }}</span>
                    </td>
                    <td align="right" class="mono" style="padding:10px;color:#334155;">₹{{ number_format((float) $line->taxable_value, 2) }}</td>
                    <td align="right" class="mono" style="padding:10px;color:#334155;">₹{{ number_format((float) $line->tax_amount, 2) }} ({{ number_format((float) $line->tax_rate, 0) }}%)</td>
                    <td align="right" class="mono" style="padding:10px;font-weight:700;color:#11161C;">₹{{ number_format((float) $line->line_total, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{-- Tax & Settlement Totals --}}
    <table role="presentation" width="100%" cellpadding="5" cellspacing="0" border="0" style="margin-top:12px;border-radius:14px;background-color:#FAF7F2;border:1px solid #E2D7C3;padding:12px;">
        <tr>
            <td style="padding:6px 14px;font-size:12px;color:#475569;">Taxable Subtotal</td>
            <td align="right" class="mono" style="padding:6px 14px;font-size:12px;font-weight:600;">₹{{ number_format((float) $invoice->taxable_amount, 2) }}</td>
        </tr>
        @if($invoice->igst_amount > 0)
            <tr>
                <td style="padding:4px 14px;font-size:12px;color:#475569;">IGST (Inter-State)</td>
                <td align="right" class="mono" style="padding:4px 14px;font-size:12px;font-weight:600;">₹{{ number_format((float) $invoice->igst_amount, 2) }}</td>
            </tr>
        @else
            <tr>
                <td style="padding:4px 14px;font-size:12px;color:#475569;">CGST + SGST (Intra-State)</td>
                <td align="right" class="mono" style="padding:4px 14px;font-size:12px;font-weight:600;">₹{{ number_format((float) $invoice->cgst_amount, 2) }} + ₹{{ number_format((float) $invoice->sgst_amount, 2) }}</td>
            </tr>
        @endif
        @if($invoice->discount_amount > 0)
            <tr>
                <td style="padding:4px 14px;font-size:12px;color:#0F5E4E;">Promo / Coupon Savings</td>
                <td align="right" class="mono" style="padding:4px 14px;font-size:12px;font-weight:600;color:#0F5E4E;">-₹{{ number_format((float) $invoice->discount_amount, 2) }}</td>
            </tr>
        @endif
        <tr style="border-top:1px solid #E2D7C3;">
            <td style="padding:8px 14px;font-size:14px;font-weight:700;color:#11161C;">Grand Invoice Total</td>
            <td align="right" class="mono" style="padding:8px 14px;font-size:15px;font-weight:700;color:#11161C;">₹{{ number_format((float) $invoice->total_amount, 2) }}</td>
        </tr>
        <tr>
            <td style="padding:4px 14px;font-size:13px;font-weight:700;color:#0F5E4E;">Total Paid to Date</td>
            <td align="right" class="mono" style="padding:4px 14px;font-size:13px;font-weight:700;color:#0F5E4E;">₹{{ number_format((float) $booking->paid_amount, 2) }}</td>
        </tr>
        <tr>
            <td style="padding:4px 14px;font-size:13px;font-weight:700;color:{{ $booking->balance_due > 0.01 ? '#B89146' : '#0F5E4E' }};">Balance Due</td>
            <td align="right" class="mono" style="padding:4px 14px;font-size:13px;font-weight:700;color:{{ $booking->balance_due > 0.01 ? '#B89146' : '#0F5E4E' }};">
                {{ $booking->balance_due > 0.01 ? '₹'.number_format((float) $booking->balance_due, 2) : 'SETTLED IN FULL' }}
            </td>
        </tr>
    </table>
@endsection
