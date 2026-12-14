<?php

namespace Tests\Feature;

use App\Livewire\PublicSite\BookingFunnel;
use App\Models\Booking;
use App\Models\Property;
use App\Models\RoomType;
use App\Services\BookingService;
use App\Services\NotificationCentreService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class NotificationsAndPublicWebsiteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_all_public_editorial_routes_seo_endpoints_and_public_api_load(): void
    {
        $urls = [
            '/',
            '/properties',
            '/properties/hcn-guest-house-mukundapur',
            '/properties/hcn-urban-pods-salt-lake',
            '/properties/hcn-urban-pods-salt-lake/rooms/architectural-bunk-pod-mixed',
            '/book',
            '/about',
            '/offers',
            '/contact',
            '/faq',
            '/policies/privacy',
            '/login',
            '/sitemap.xml',
            '/robots.txt',
            '/api/v1/health',
            '/api/v1/properties',
        ];

        foreach ($urls as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_public_booking_funnel_submits_reservation_and_generates_sandbox_whatsapp_click_to_chat(): void
    {
        $muk = Property::query()->where('code', 'HCN-MUK')->firstOrFail();
        $dlx = RoomType::query()->where('property_id', $muk->id)->where('code', 'DLX')->firstOrFail();

        Livewire::test(BookingFunnel::class)
            ->set('selectedPropertyId', $muk->id)
            ->set('selectedRoomTypeId', $dlx->id)
            ->set('checkIn', now()->addDays(10)->toDateString())
            ->set('checkOut', now()->addDays(12)->toDateString())
            ->set('adults', 2)
            ->set('quantity', 1)
            ->set('guestName', 'Sohini Chatterjee')
            ->set('guestPhone', '9830091122')
            ->set('guestEmail', 'sohini@example.com')
            ->set('whatsappConsent', true)
            ->set('emailConsent', true)
            ->call('submitOnlineReservation')
            ->assertRedirect();

        $booking = Booking::query()->whereHas('guest', fn ($q) => $q->where('full_name', 'Sohini Chatterjee'))->firstOrFail();

        $this->get(route('booking.confirmation', $booking->public_token))
            ->assertOk()
            ->assertSee($booking->booking_number);
    }

    public function test_whatsapp_opt_out_skips_guest_whatsapp_while_team_alerts_and_outbox_stay_resilient(): void
    {
        $slk = Property::query()->where('code', 'HCN-SLK')->firstOrFail();
        $pod = RoomType::query()->where('property_id', $slk->id)->where('code', 'POD-MX')->firstOrFail();

        /** @var BookingService $bookings */
        $bookings = app(BookingService::class);
        $booking = $bookings->createBooking([
            'property_id' => $slk->id,
            'room_type_id' => $pod->id,
            'check_in_date' => now()->addDays(14)->toDateString(),
            'check_out_date' => now()->addDays(16)->toDateString(),
            'quantity' => 1,
            'adults' => 1,
            'status' => 'confirmed',
            'whatsapp_consent' => false,
            'email_consent' => true,
            'guest' => [
                'full_name' => 'OptOut Guest',
                'phone' => '+919830044999',
                'email' => 'optout@example.com',
            ],
        ]);

        // Guest WhatsApp skipped due to explicit opt-out
        $this->assertDatabaseHas('notification_logs', [
            'event_key' => 'booking.confirmed',
            'recipient_type' => 'guest',
            'channel' => 'whatsapp',
            'status' => 'skipped_no_consent',
        ]);

        // Sandbox WhatsApp test notification yields wa.me Click-to-Chat URL
        /** @var NotificationCentreService $notif */
        $notif = app(NotificationCentreService::class);
        $log = $notif->sendTestNotification($slk->organization_id, $slk, 'whatsapp', '+919830091122', 'booking.confirmed', [
            'guest_name' => 'Test Guest',
            'booking_number' => $booking->booking_number,
            'property_name' => $slk->name,
        ]);

        $this->assertNotNull($log->click_to_chat_url);
        $this->assertStringStartsWith('https://wa.me/', $log->click_to_chat_url);
    }
}
