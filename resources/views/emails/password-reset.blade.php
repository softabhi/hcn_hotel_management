@extends('emails.layouts.luxury')

@section('content')
    <p style="margin:0 0 14px 0;">Hello <strong>{{ $user->name }}</strong>,</p>
    <p style="margin:0 0 18px 0;color:#334155;">
        We received a request to reset the password on your HCN Hospitality account (<strong>{{ $user->email }}</strong>). Enter the 6-digit security code below to choose a new password.
    </p>

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin:20px 0;border-radius:18px;background-color:#0B101E;border:1px solid rgba(232,202,130,0.45);">
        <tr>
            <td align="center" style="padding:24px 20px;">
                <div style="font-size:10px;text-transform:uppercase;letter-spacing:2.6px;color:#E8CA82;font-weight:700;">
                    Password Reset Security Code
                </div>
                <div class="mono" style="margin-top:10px;font-size:34px;font-weight:700;letter-spacing:10px;color:#FFFFFF;">
                    {{ $otpCode }}
                </div>
                <div style="margin-top:10px;font-size:12px;color:#94A3B8;">
                    Expires in 30 minutes &middot; If you did not request this, you can safely ignore this message
                </div>
            </td>
        </tr>
    </table>
@endsection
