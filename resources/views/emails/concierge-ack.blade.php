@extends('emails.layouts.luxury')

@section('content')
    <p style="margin:0 0 14px 0;">Namaskar <strong>{{ $enquiry->name }}</strong>,</p>
    <p style="margin:0 0 18px 0;color:#334155;">
        We have received your concierge enquiry regarding <strong>{{ $enquiry->subject }}</strong>. Our Kolkata reservations team will reach out to you shortly on <strong>{{ $enquiry->phone }}</strong>.
    </p>

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin:18px 0;border-radius:16px;background-color:#FAF7F2;border:1px solid #E2D7C3;">
        <tr>
            <td style="padding:18px 20px;font-size:13px;color:#334155;">
                <div style="font-size:10px;text-transform:uppercase;letter-spacing:2px;color:#6366F1;font-weight:700;margin-bottom:8px;">
                    Enquiry Reference
                </div>
                <p style="margin:0 0 6px 0;"><strong>Subject:</strong> {{ $enquiry->subject }}</p>
                @if($enquiry->property)
                    <p style="margin:0 0 6px 0;"><strong>Property:</strong> {{ $enquiry->property->name }}</p>
                @endif
                <p style="margin:0;"><strong>Message:</strong> {{ $enquiry->message }}</p>
            </td>
        </tr>
    </table>
@endsection
