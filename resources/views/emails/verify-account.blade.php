@extends('emails.layouts.luxury')

@section('content')
    <p style="margin:0 0 14px 0;">Namaskar <strong>{{ $user->name }}</strong>,</p>
    <p style="margin:0 0 18px 0;color:#334155;">
        Thank you for creating your personal guest account with <strong>HCN Hospitality</strong>. To safeguard your reservations, GST invoices, and digital key handovers, please confirm your email address using the 6-digit verification code below.
    </p>

    {{-- Dark Vault OTP Box --}}
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin:20px 0;border-radius:18px;background-color:#0B101E;background-image:linear-gradient(135deg,#0B101E,#1E1B4B);border:1px solid rgba(232,202,130,0.45);">
        <tr>
            <td align="center" style="padding:24px 20px;">
                <div style="font-size:10px;text-transform:uppercase;letter-spacing:2.6px;color:#E8CA82;font-weight:700;">
                    One-Time Email Verification Code
                </div>
                <div class="mono" style="margin-top:10px;font-size:34px;font-weight:700;letter-spacing:10px;color:#FFFFFF;">
                    {{ $otpCode }}
                </div>
                <div style="margin-top:10px;font-size:12px;color:#94A3B8;">
                    Valid for <strong style="color:#6EE7B7;">30 minutes</strong> &middot; Enter this code in the HCN App or Web portal
                </div>
            </td>
        </tr>
    </table>

    <p style="margin:0;color:#475569;font-size:13px;">
        Alternatively, tap the button below to confirm your account in one click. Once verified, you can sign in anytime using either your <strong>Email</strong> or <strong>Phone Number</strong>, reserve suites or capsule pods, and settle bills online.
    </p>
@endsection
