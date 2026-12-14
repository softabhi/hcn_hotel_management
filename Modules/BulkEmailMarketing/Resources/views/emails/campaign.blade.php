@extends('emails.layouts.luxury')

@section('content')
    <div style="font-size:15px;line-height:1.72;color:#1F2937;">
        {!! $renderedBodyHtml !!}
    </div>

    @if(!empty($couponCode))
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin-top:22px;background-color:#FAF7F2;border:1px dashed #B89146;border-radius:16px;">
            <tr>
                <td align="center" style="padding:18px 20px;">
                    <div style="font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:2px;color:#8D6E33;">Exclusive Direct Privilege Code</div>
                    <div class="mono" style="margin-top:6px;font-size:22px;font-weight:700;letter-spacing:3px;color:#0F5E4E;">{{ $couponCode }}</div>
                    <div style="margin-top:4px;font-size:11px;color:#6B7280;">Apply directly on our official website or mobile app during reservation.</div>
                </td>
            </tr>
        </table>
    @endif
@endsection
