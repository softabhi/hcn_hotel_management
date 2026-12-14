@extends('emails.layouts.luxury')

@section('content')
    <p style="margin:0 0 14px 0;">Namaskar <strong>{{ $user->name }}</strong>,</p>
    <p style="margin:0 0 18px 0;color:#334155;">
        Your email address is now verified and your <strong>HCN Hospitality Guest Sanctuary</strong> account is active. You can seamlessly manage upcoming reservations, download SAC <span class="mono">996311</span> tax invoices, and pay stay folios across both our web portal and Flutter mobile app.
    </p>

    {{-- Account Details Card --}}
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin:18px 0;border-radius:16px;background-color:#FAF7F2;border:1px solid #E2D7C3;">
        <tr>
            <td style="padding:18px 20px;">
                <div style="font-size:10px;text-transform:uppercase;letter-spacing:2px;color:#6366F1;font-weight:700;margin-bottom:10px;">
                    Confirmed Member Profile
                </div>
                <table role="presentation" width="100%" cellpadding="4" cellspacing="0" border="0" style="font-size:13px;">
                    <tr>
                        <td style="color:#64748B;width:40%;">Email Address</td>
                        <td style="font-weight:700;color:#11161C;">{{ $user->email }}</td>
                    </tr>
                    @if($user->phone)
                        <tr>
                            <td style="color:#64748B;">Registered Phone</td>
                            <td style="font-weight:700;color:#11161C;">{{ $user->phone }}</td>
                        </tr>
                    @endif
                    <tr>
                        <td style="color:#64748B;">Sign-In Methods</td>
                        <td style="font-weight:600;color:#0F5E4E;">Email / Phone + Password &middot; Google Sign-In</td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    {{-- Welcome Privilege Voucher --}}
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin:18px 0;border-radius:16px;background-color:#0F5E4E;background-image:linear-gradient(135deg,#0F5E4E,#1E1B4B);color:#FAF7F2;">
        <tr>
            <td style="padding:20px 22px;">
                <div style="font-size:10px;text-transform:uppercase;letter-spacing:2.4px;color:#E8CA82;font-weight:700;">
                    Direct Member Welcome Privilege
                </div>
                <div class="serif" style="margin-top:6px;font-size:22px;font-weight:700;color:#FFFFFF;">
                    Enjoy 10% Instant Direct Savings
                </div>
                <p style="margin:6px 0 0 0;font-size:13px;color:#D1FAE5;">
                    Apply promo code <strong class="mono" style="background-color:rgba(255,255,255,0.16);padding:3px 9px;border-radius:6px;color:#E8CA82;">WELCOME10</strong> at checkout across Mukundapur, Salt Lake Sector V, and Ballygunge.
                </p>
            </td>
        </tr>
    </table>
@endsection
