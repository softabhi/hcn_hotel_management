<?php

namespace Tests\Feature;

use App\Enums\BookingStatus;
use App\Mail\ConciergeEnquiryAckMail;
use App\Mail\HospitalityNotificationMail;
use App\Mail\PasswordResetOtpMail;
use App\Mail\PaymentReceiptAndInvoiceMail;
use App\Mail\VerifyGuestAccountMail;
use App\Mail\WelcomeConfirmedAccountMail;
use App\Models\Booking;
use App\Models\IntegrationConfig;
use App\Models\Organization;
use App\Models\Property;
use App\Models\RoomType;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class CustomerAuthFlutterApiAndPremiumEmailsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_manual_registration_requires_email_verification_before_email_or_phone_login(): void
    {
        Mail::fake();

        $registerResp = $this->postJson('/api/v1/auth/register', [
            'name' => 'Anirban Roy',
            'email' => 'anirban.roy@example.com',
            'phone' => '+91 98300 77889',
            'state' => 'West Bengal',
            'password' => 'SecretPass123!',
            'password_confirmation' => 'SecretPass123!',
        ]);

        $registerResp->assertStatus(201)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.requires_email_verification', true)
            ->assertJsonMissingPath('data.token');

        $capturedOtp = null;
        Mail::assertSent(VerifyGuestAccountMail::class, function (VerifyGuestAccountMail $mail) use (&$capturedOtp) {
            $capturedOtp = $mail->otpCode;
            $html = $mail->render();

            $this->assertStringContainsString($mail->otpCode, $html);
            $this->assertStringContainsString('ATA ANALYTIQ PVT LTD', $html);
            $this->assertStringContainsString('https://ataanalytiqpvt.com/', $html);

            return $mail->hasTo('anirban.roy@example.com');
        });

        $this->assertNotNull($capturedOtp);

        // Login with email BEFORE verifying email must be blocked with 403
        $blockedLogin = $this->postJson('/api/v1/auth/login', [
            'identifier' => 'anirban.roy@example.com',
            'password' => 'SecretPass123!',
        ]);
        $blockedLogin->assertStatus(403)
            ->assertJsonPath('requires_email_verification', true);

        // Login with phone BEFORE verifying email must also be blocked
        $blockedPhoneLogin = $this->postJson('/api/v1/auth/login', [
            'identifier' => '9830077889',
            'password' => 'SecretPass123!',
        ]);
        $blockedPhoneLogin->assertStatus(403)
            ->assertJsonPath('requires_email_verification', true);

        // Verify email using 6-digit OTP
        $verifyResp = $this->postJson('/api/v1/auth/verify-email', [
            'email' => 'anirban.roy@example.com',
            'otp' => $capturedOtp,
            'device_name' => 'Pixel 9 Emulator',
        ]);
        $verifyResp->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonStructure(['data' => ['token', 'user', 'guest']]);

        Mail::assertSent(WelcomeConfirmedAccountMail::class, function (WelcomeConfirmedAccountMail $mail) {
            $html = $mail->render();
            $this->assertStringContainsString('WELCOME10', $html);
            $this->assertStringContainsString('https://ataanalytiqpvt.com/', $html);

            return $mail->hasTo('anirban.roy@example.com');
        });

        // Now login succeeds via EMAIL + password
        $this->postJson('/api/v1/auth/login', [
            'identifier' => 'anirban.roy@example.com',
            'password' => 'SecretPass123!',
        ])->assertOk()->assertJsonPath('data.user.email', 'anirban.roy@example.com');

        // And login succeeds via PHONE + password
        $phoneLogin = $this->postJson('/api/v1/auth/login', [
            'identifier' => '9830077889',
            'password' => 'SecretPass123!',
        ]);
        $phoneLogin->assertOk()->assertJsonPath('data.user.email', 'anirban.roy@example.com');

        // Guest accounts are strictly blocked from admin staff panel
        $guestUser = User::query()->where('email', 'anirban.roy@example.com')->firstOrFail();
        $this->actingAs($guestUser)->get(route('admin.dashboard'))->assertRedirect(route('guest.portal'));
    }

    public function test_signed_email_verification_link_and_password_reset_otp_work_on_web(): void
    {
        Mail::fake();

        $this->postJson('/api/v1/auth/register', [
            'name' => 'Meenakshi Sen',
            'email' => 'meenakshi@example.com',
            'phone' => '+919830066554',
            'password' => 'PassWord@2026',
            'password_confirmation' => 'PassWord@2026',
        ])->assertStatus(201);

        $user = User::query()->where('email', 'meenakshi@example.com')->firstOrFail();
        $signedUrl = URL::temporarySignedRoute('verification.verify.link', now()->addMinutes(30), [
            'id' => $user->id,
            'hash' => sha1($user->email),
        ]);

        $this->get($signedUrl)->assertRedirect(route('guest.portal'));
        $this->assertNotNull($user->fresh()->email_verified_at);

        // Password Reset OTP flow
        $this->postJson('/api/v1/auth/forgot-password', ['identifier' => '+919830066554'])->assertOk();
        $resetOtp = null;
        Mail::assertSent(PasswordResetOtpMail::class, function (PasswordResetOtpMail $mail) use (&$resetOtp) {
            $resetOtp = $mail->otpCode;

            return $mail->hasTo('meenakshi@example.com');
        });

        $this->postJson('/api/v1/auth/reset-password', [
            'email' => 'meenakshi@example.com',
            'otp' => $resetOtp,
            'password' => 'NewSecret@999',
            'password_confirmation' => 'NewSecret@999',
        ])->assertOk();

        $this->postJson('/api/v1/auth/login', [
            'identifier' => 'meenakshi@example.com',
            'password' => 'NewSecret@999',
        ])->assertOk();
    }

    public function test_google_sign_in_and_full_flutter_api_booking_and_bill_payment_flow(): void
    {
        Mail::fake();

        // Google Sign-In via mobile sandbox / verified profile
        $googleResp = $this->postJson('/api/v1/auth/google', [
            'device_name' => 'HCN Flutter App Android',
            'sandbox_profile' => [
                'sub' => 'google-sub-9991',
                'name' => 'Devika Google Guest',
                'email' => 'devika.google@example.com',
            ],
        ]);

        $googleResp->assertOk()
            ->assertJsonPath('data.user.email', 'devika.google@example.com')
            ->assertJsonPath('data.is_new', true);

        $token = $googleResp->json('data.token');

        // Bootstrap & property microsite API
        $this->getJson('/api/v1/bootstrap')
            ->assertOk()
            ->assertJsonPath('data.developer_credit.url', 'https://ataanalytiqpvt.com/')
            ->assertJsonCount(3, 'data.properties');

        // Guest creates an Online Hold booking via Flutter Guest API
        $muk = Property::query()->where('code', 'HCN-MUK')->firstOrFail();
        $dlx = RoomType::query()->where('property_id', $muk->id)->where('code', 'DLX')->firstOrFail();

        $bookResp = $this->withToken($token)->postJson('/api/v1/guest/bookings', [
            'property_id' => $muk->id,
            'room_type_id' => $dlx->id,
            'check_in_date' => now()->addDays(20)->toDateString(),
            'check_out_date' => now()->addDays(22)->toDateString(),
            'quantity' => 1,
            'adults' => 2,
            'status' => 'hold',
            'coupon_code' => 'WELCOME10',
            'guest' => ['state' => 'West Bengal'],
        ]);

        $bookResp->assertStatus(201);
        $bookingNumber = $bookResp->json('data.booking_number');

        Mail::assertSent(HospitalityNotificationMail::class, function (HospitalityNotificationMail $mail) {
            $html = $mail->render();
            $this->assertStringContainsString('ATA ANALYTIQ PVT LTD', $html);

            return $mail->hasTo('devika.google@example.com');
        });

        // Pay Full Bill via Flutter Guest Bill Payment API
        $payResp = $this->withToken($token)->postJson("/api/v1/guest/bookings/{$bookingNumber}/pay", [
            'payment_scope' => 'full_balance',
            'method' => 'upi',
        ]);

        $payResp->assertOk()
            ->assertJsonPath('data.booking.status', BookingStatus::Confirmed->value)
            ->assertJsonPath('data.booking.balance_due', 0);

        $booking = Booking::query()->where('booking_number', $bookingNumber)->firstOrFail();
        $this->assertEquals(BookingStatus::Confirmed, $booking->status);
        $this->assertEquals(0.0, (float) $booking->balance_due);
        $this->assertDatabaseHas('invoices', ['booking_id' => $booking->id, 'status' => 'paid']);

        Mail::assertSent(PaymentReceiptAndInvoiceMail::class, function (PaymentReceiptAndInvoiceMail $mail) use ($booking) {
            $html = $mail->render();
            $this->assertStringContainsString($booking->booking_number, $html);
            $this->assertStringContainsString('996311', $html);
            $this->assertStringContainsString('https://ataanalytiqpvt.com/', $html);

            return $mail->hasTo('devika.google@example.com');
        });

        // Concierge contact enquiry sends luxury HTML ack email
        $this->postJson('/api/v1/contact', [
            'property_id' => $muk->id,
            'name' => 'Devika Google Guest',
            'email' => 'devika.google@example.com',
            'phone' => '+919830040018',
            'subject' => 'Airport Pickup Request',
            'message' => 'Requesting midnight sedan transfer from Kolkata Airport.',
        ])->assertStatus(201);

        Mail::assertSent(ConciergeEnquiryAckMail::class);
    }

    public function test_web_guest_routes_load_cleanly(): void
    {
        $this->get(route('guest.login'))->assertOk()->assertSee('Sign In to Your Stays');
        $this->get(route('register'))->assertOk()->assertSee('Create Guest Account')->assertSee('Continue with Google');
        $this->get(route('verification.notice'))->assertOk()->assertSee('Verify Your Email');
        $this->get(route('auth.google.redirect'))
            ->assertOk()
            ->assertSee('Continue with Google')
            ->assertSee('nav-dropdown-panel')
            ->assertSee('x-cloak')
            ->assertSee('display: none;');

        $this->post(route('auth.google.sandbox'), [
            'name' => 'Rohan Chatterjee',
            'email' => 'rohan.web@example.com',
            'sub' => 'google-web-1001',
        ])->assertRedirect(route('guest.portal'));

        $this->assertAuthenticated();
        $this->get(route('guest.portal'))->assertOk()->assertSee('Rohan Chatterjee');
    }

    public function test_flutter_quote_api_returns_nonzero_room_subtotal_and_grand_total(): void
    {
        $muk = Property::query()->where('code', 'HCN-MUK')->firstOrFail();
        $room = RoomType::query()->where('property_id', $muk->id)->firstOrFail();

        $resp = $this->postJson('/api/v1/quotes', [
            'property_id' => $muk->id,
            'room_type_id' => $room->id,
            'check_in' => now()->addDays(4)->toDateString(),
            'check_out' => now()->addDays(6)->toDateString(),
            'quantity' => 1,
            'adults' => 2,
            'children' => 0,
            'coupon_code' => 'WELCOME10',
            'guest_state' => 'West Bengal',
        ]);

        $resp->assertOk()->assertJsonPath('success', true);
        $data = $resp->json('data');

        $this->assertGreaterThan(0, (float) ($data['base_subtotal'] ?? 0));
        $this->assertGreaterThan(0, (float) ($data['subtotal'] ?? 0));
        $this->assertGreaterThan(0, (float) ($data['grand_total'] ?? 0));
        $this->assertGreaterThan(0, (float) ($data['total'] ?? 0));
        $this->assertEquals((float) $data['grand_total'], (float) $data['total']);
        $this->assertSame('WELCOME10', $data['coupon_applied'] ?? null);
    }

    public function test_live_google_oauth_config_web_callback_and_flutter_mobile_bridge(): void
    {
        $org = Organization::query()->firstOrFail();

        IntegrationConfig::query()->updateOrCreate(
            [
                'organization_id' => $org->id,
                'property_id' => null,
                'provider_key' => 'google_oauth',
            ],
            [
                'mode' => 'live',
                'is_enabled' => true,
                'encrypted_credentials_json' => [
                    'client_id' => 'live-web-client-123.apps.googleusercontent.com',
                    'client_secret' => 'live-secret-xyz',
                    'android_client_id' => 'live-android-123.apps.googleusercontent.com',
                    'ios_client_id' => '',
                ],
                'settings_json' => [
                    'sandbox_enabled' => true,
                    'status' => 'Live',
                ],
            ]
        );

        $this->getJson('/api/v1/bootstrap')
            ->assertOk()
            ->assertJsonPath('data.auth_config.google_live_configured', true)
            ->assertJsonPath('data.auth_config.google_client_id', 'live-web-client-123.apps.googleusercontent.com')
            ->assertJsonPath('data.auth_config.google_android_client_id', 'live-android-123.apps.googleusercontent.com');

        Http::fake([
            'https://oauth2.googleapis.com/token' => Http::response([
                'access_token' => 'ya29.fake-live-access-token',
                'token_type' => 'Bearer',
            ], 200),
            'https://www.googleapis.com/oauth2/v3/userinfo' => Http::response([
                'sub' => 'google-live-sub-777',
                'email' => 'aarav.live@example.com',
                'name' => 'Aarav Sen',
                'email_verified' => true,
            ], 200),
        ]);

        $startResp = $this->postJson('/api/v1/auth/google/mobile-start', [
            'device_name' => 'HCN Flutter Windows Bridge',
        ]);
        $startResp->assertOk();
        $ticket = $startResp->json('data.ticket');
        $this->assertNotEmpty($ticket);
        $this->assertStringContainsString($ticket, $startResp->json('data.auth_url'));

        $redirectResp = $this->get(route('auth.google.redirect', ['mobile_ticket' => $ticket]));
        $redirectResp->assertRedirect();
        $targetLocation = $redirectResp->headers->get('Location', '');
        $this->assertStringContainsString('accounts.google.com/o/oauth2/v2/auth', $targetLocation);

        parse_str((string) parse_url($targetLocation, PHP_URL_QUERY), $queryParams);
        $this->assertNotEmpty($queryParams['state'] ?? '');
        $this->assertSame('live-web-client-123.apps.googleusercontent.com', $queryParams['client_id'] ?? '');

        $callbackResp = $this->get(route('auth.google.callback', [
            'state' => $queryParams['state'],
            'code' => 'auth-code-from-google-999',
        ]));
        $callbackResp->assertOk()->assertSee('aarav.live@example.com');

        $pollResp = $this->getJson("/api/v1/auth/google/mobile-poll/{$ticket}");
        $pollResp->assertOk()
            ->assertJsonPath('data.status', 'completed')
            ->assertJsonPath('data.user.email', 'aarav.live@example.com');
        $this->assertNotEmpty($pollResp->json('data.token'));
    }
}
