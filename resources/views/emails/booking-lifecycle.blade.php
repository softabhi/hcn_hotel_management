@extends('emails.layouts.luxury')

@section('content')
    <p style="margin:0 0 14px 0;">{{ $greeting ?? 'Namaskar,' }}</p>

    <div style="margin:0 0 18px 0;padding:16px 20px;border-radius:16px;background-color:#FAF7F2;border:1px solid #E2D7C3;color:#1E293B;font-size:14px;line-height:1.65;">
        {!! nl2br(e($messageBody)) !!}
    </div>

    @if($booking)
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin:18px 0;border-radius:16px;background-color:#FFFFFF;border:1px solid #E2D7C3;">
            <tr>
                <td style="padding:18px 20px;">
                    <div style="font-size:10px;text-transform:uppercase;letter-spacing:2.2px;color:#6366F1;font-weight:700;margin-bottom:10px;">
                        Reservation Itinerary &amp; Folio Snapshot
                    </div>
                    <table role="presentation" width="100%" cellpadding="5" cellspacing="0" border="0" style="font-size:13px;">
                        <tr>
                            <td style="color:#64748B;">Booking Number</td>
                            <td align="right" class="mono" style="font-weight:700;color:#11161C;">{{ $booking->booking_number }}</td>
                        </tr>
                        <tr>
                            <td style="color:#64748B;">Status</td>
                            <td align="right" style="font-weight:700;color:#0F5E4E;">{{ $booking->status?->label() ?? ucfirst((string) $booking->status) }}</td>
                        </tr>
                        <tr>
                            <td style="color:#64748B;">Sanctuary Property</td>
                            <td align="right" style="font-weight:600;color:#11161C;">{{ $booking->property?->name }}</td>
                        </tr>
                        <tr>
                            <td style="color:#64748B;">Accommodation</td>
                            <td align="right" style="font-weight:600;color:#11161C;">
                                {{ $booking->items->map(fn ($item) => ($item->roomType?->name ?? 'Stay').($item->room ? ' · Room '.$item->room->room_number : '').($item->bed ? ' · Pod '.$item->bed->bed_code : ''))->implode(', ') }}
                            </td>
                        </tr>
                        <tr>
                            <td style="color:#64748B;">Check-In &rarr; Check-Out</td>
                            <td align="right" style="font-weight:600;color:#11161C;">
                                {{ $booking->check_in_date->format('d M Y') }} &rarr; {{ $booking->check_out_date->format('d M Y') }} ({{ $booking->nights }} Nights)
                            </td>
                        </tr>
                        <tr style="border-top:1px solid #E2D7C3;">
                            <td style="padding-top:8px;color:#64748B;">Total Tariff (incl. GST)</td>
                            <td align="right" class="mono" style="padding-top:8px;font-weight:700;color:#11161C;">₹{{ number_format((float) $booking->total_amount, 2) }}</td>
                        </tr>
                        <tr>
                            <td style="color:#0F5E4E;">Paid</td>
                            <td align="right" class="mono" style="font-weight:700;color:#0F5E4E;">₹{{ number_format((float) $booking->paid_amount, 2) }}</td>
                        </tr>
                        <tr>
                            <td style="color:#B89146;font-weight:700;">Balance Due</td>
                            <td align="right" class="mono" style="font-weight:700;color:#B89146;">₹{{ number_format((float) $booking->balance_due, 2) }}</td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>
    @endif
@endsection
