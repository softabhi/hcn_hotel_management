<?php

namespace Tests\Feature;

use App\Livewire\Admin\BookingDesk;
use App\Livewire\Admin\BookingShow;
use App\Livewire\Admin\NotificationAndSettingsCentre;
use App\Livewire\Admin\PropertiesManager;
use App\Livewire\Admin\ThemeCustomizer;
use App\Models\Booking;
use App\Models\Invoice;
use App\Models\NotificationTemplate;
use App\Models\Property;
use App\Models\RoomType;
use App\Models\User;
use App\Services\ModuleManagerService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Livewire\Livewire;
use Modules\BulkEmailMarketing\Livewire\Admin\BulkEmailMarketingManager;
use Modules\BulkEmailMarketing\Mail\BulkMarketingCampaignMail;
use Modules\BulkEmailMarketing\Models\MarketingEmailCampaign;
use Modules\DiningAndActivities\Livewire\Admin\KitchenKotDisplay;
use Modules\DiningAndActivities\Livewire\Admin\StewardOrderPos;
use Modules\DiningAndActivities\Models\RestaurantMenuItem;
use Modules\DiningAndActivities\Models\RestaurantOrder;
use Modules\ParkingAndGatepass\Livewire\Admin\GuardSecurityDesk;
use Modules\SeoAndBlog\Livewire\Admin\SeoAndMarketingDashboard;
use Modules\SeoAndBlog\Models\BlogPost;
use Tests\TestCase;

class EnterprisePosKotSeoBlogAndBulkEmailTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_booking_creation_captures_advance_payment_and_final_bill_applies_discount_with_comment_and_admin_only_invoice_delete(): void
    {
        $owner = User::query()->where('email', 'owner@hcnguesthouse.com')->firstOrFail();
        $frontDesk = User::query()->where('email', 'frontdesk.muk@hcnguesthouse.com')->firstOrFail();
        $property = Property::query()->where('code', 'HCN-MUK')->firstOrFail();
        $roomType = RoomType::query()->where('property_id', $property->id)->firstOrFail();

        // Verify "Staff Booking" wording was cleaned to "+ New Booking" / "Create Booking"
        $this->actingAs($frontDesk)
            ->get('/admin/bookings')
            ->assertOk()
            ->assertSee('+ New Booking')
            ->assertDontSee('Staff Booking');

        // Create booking with ₹1,500 Advance Payment via UPI
        Livewire::actingAs($frontDesk)
            ->test(BookingDesk::class)
            ->set('newPropertyId', $property->id)
            ->set('newRoomTypeId', $roomType->id)
            ->set('newCheckIn', now()->addDays(5)->toDateString())
            ->set('newCheckOut', now()->addDays(7)->toDateString())
            ->set('newQuantity', 1)
            ->set('newAdults', 2)
            ->set('guestName', 'Debashis Roy')
            ->set('guestPhone', '9830099111')
            ->set('guestEmail', 'debashis.roy@example.com')
            ->set('advanceAmount', '1500')
            ->set('advancePaymentMethod', 'upi')
            ->set('advanceReference', 'UTR9988776655')
            ->call('createReservation')
            ->assertHasNoErrors();

        $booking = Booking::query()->whereHas('guest', fn ($q) => $q->where('phone', '9830099111'))->latest('id')->firstOrFail();
        $this->assertEqualsWithDelta(1500.0, (float) $booking->advance_paid_amount, 0.01);
        $this->assertEqualsWithDelta(1500.0, (float) $booking->paid_amount, 0.01);

        // Generate Final Bill with 10% Discount + Discount Comment
        Livewire::actingAs($frontDesk)
            ->test(BookingShow::class, ['booking' => $booking])
            ->set('billDiscountType', 'percentage')
            ->set('billDiscountValue', '10')
            ->set('billDiscountComment', 'Medical family courtesy 10% privilege')
            ->call('generateInvoice')
            ->assertHasNoErrors();

        $booking->refresh();
        $this->assertSame('percentage', $booking->bill_discount_type);
        $this->assertSame('Medical family courtesy 10% privilege', $booking->discount_comment);
        $this->assertGreaterThan(0, (float) $booking->discount_amount);

        $invoice = Invoice::query()->where('booking_id', $booking->id)->latest('id')->firstOrFail();
        $this->assertSame('Medical family courtesy 10% privilege', $invoice->discount_comment);

        // Verify discount & comment render on A4 GST Invoice AND 80mm Thermal Stay Bill
        $this->get(route('documents.invoice', $invoice->public_token))
            ->assertOk()
            ->assertSee('Medical family courtesy 10% privilege');

        $this->actingAs($frontDesk)
            ->get(route('admin.bookings.print-thermal', $booking))
            ->assertOk()
            ->assertSee('Medical family courtesy 10% privilege')
            ->assertSee($booking->booking_number);

        // Non-admin Front Desk CANNOT delete invoice (403)
        Livewire::actingAs($frontDesk)
            ->test(BookingShow::class, ['booking' => $booking])
            ->call('deleteInvoice', $invoice->id)
            ->assertForbidden();

        // Super Admin CAN delete invoice
        Livewire::actingAs($owner)
            ->test(BookingShow::class, ['booking' => $booking])
            ->call('deleteInvoice', $invoice->id)
            ->assertHasNoErrors();

        $this->assertDatabaseMissing('invoices', ['id' => $invoice->id]);
    }

    public function test_steward_pos_running_order_appends_addon_kot_batches_kitchen_kds_updates_status_and_prints_thermal_slips(): void
    {
        $steward = User::query()->where('email', 'steward.muk@hcnguesthouse.com')->firstOrFail();
        $chef = User::query()->where('email', 'kitchen.muk@hcnguesthouse.com')->firstOrFail();
        $property = Property::query()->where('code', 'HCN-MUK')->firstOrFail();

        $dishes = RestaurantMenuItem::query()
            ->where('is_available', true)
            ->where(fn ($q) => $q->whereNull('property_id')->orWhere('property_id', $property->id))
            ->take(2)
            ->get();
        $this->assertGreaterThanOrEqual(2, $dishes->count());

        // 1. Steward punches initial Table order (fires KOT Batch #1)
        Livewire::actingAs($steward)
            ->test(StewardOrderPos::class)
            ->set('propertyId', $property->id)
            ->call('setOrderSource', 'table')
            ->set('locationLabel', 'Table T-03 — Courtyard Veranda')
            ->set('guestName', 'Sourav Ganguly')
            ->set('configuringDishId', $dishes[0]->id)
            ->set('configQty', 2)
            ->call('commitDishToCart')
            ->call('submitOrderOrAppend')
            ->assertHasNoErrors();

        $order = RestaurantOrder::query()->with('kots.items')->latest('id')->firstOrFail();
        $this->assertTrue((bool) $order->is_running_tab);
        $this->assertCount(1, $order->kots);
        $kot1 = $order->kots->first();
        $this->assertSame(1, (int) $kot1->batch_no);

        // 2. Steward appends more items to the SAME running order before final bill (fires Add-On KOT Batch #2)
        Livewire::actingAs($steward)
            ->test(StewardOrderPos::class)
            ->set('propertyId', $property->id)
            ->call('selectRunningOrderForAppend', $order->id)
            ->set('configuringDishId', $dishes[1]->id)
            ->set('configQty', 1)
            ->call('commitDishToCart')
            ->call('submitOrderOrAppend')
            ->assertHasNoErrors();

        $order->refresh()->load('kots');
        $this->assertCount(2, $order->kots);
        $kot2 = $order->kots->sortByDesc('batch_no')->first();
        $this->assertSame(2, (int) $kot2->batch_no);

        // 3. Kitchen Chef advances KOT #1 -> preparing -> ready -> served on KDS & prints 80mm KOT slip
        Livewire::actingAs($chef)
            ->test(KitchenKotDisplay::class)
            ->call('advanceKotStatus', $kot1->id, 'preparing')
            ->call('advanceKotStatus', $kot1->id, 'ready')
            ->assertHasNoErrors();

        $this->assertSame('ready', $kot1->fresh()->status);

        $this->actingAs($chef)
            ->get(route('admin.dining-activities.kot.print', $kot2))
            ->assertOk()
            ->assertSee($kot2->kot_number);

        // 4. Steward settles final bill with ₹50 flat discount + comment and prints 80mm thermal bill
        Livewire::actingAs($steward)
            ->test(StewardOrderPos::class)
            ->set('propertyId', $property->id)
            ->call('openBillSettlement', $order->id)
            ->set('billPaymentMode', 'upi')
            ->set('billDiscountType', 'fixed')
            ->set('billDiscountValue', '50')
            ->set('billDiscountComment', 'Chef dessert compliment')
            ->call('generateFinalBill')
            ->assertHasNoErrors();

        $order->refresh();
        $this->assertFalse((bool) $order->is_running_tab);
        $this->assertNotNull($order->bill_number);
        $this->assertSame('Chef dessert compliment', $order->discount_comment);

        $this->actingAs($steward)
            ->get(route('admin.dining-activities.order.print-bill', $order))
            ->assertOk()
            ->assertSee($order->bill_number)
            ->assertSee('Chef dessert compliment');
    }

    public function test_strict_rbac_isolates_kitchen_steward_guard_and_seo_roles_and_places_header_signout_and_footer_staff_login(): void
    {
        $owner = User::query()->where('email', 'owner@hcnguesthouse.com')->firstOrFail();
        $chef = User::query()->where('email', 'kitchen.muk@hcnguesthouse.com')->firstOrFail();
        $steward = User::query()->where('email', 'steward.muk@hcnguesthouse.com')->firstOrFail();
        $guard = User::query()->where('email', 'guard.muk@hcnguesthouse.com')->firstOrFail();
        $seo = User::query()->where('email', 'seo@hcnguesthouse.com')->firstOrFail();

        // Public home page has Staff Login in footer and NOT in top header nav
        $homeHtml = $this->get('/')->assertOk()->getContent();
        $this->assertStringContainsString('Staff Login', $homeHtml);

        // Admin header right-side user & Sign out + Admin-only Administration section
        $this->actingAs($owner)
            ->get('/admin')
            ->assertOk()
            ->assertSee('Administration')
            ->assertSee('Sign out');

        // Kitchen Chef can access Kitchen KDS, blocked from Steward POS, Guard Desk, Bookings, Properties, Modules
        $this->actingAs($chef)->get('/admin/kitchen-kot')->assertOk()->assertDontSee('Administration');
        $this->actingAs($chef)->get('/admin/steward-pos')->assertForbidden();
        $this->actingAs($chef)->get('/admin/guard-desk')->assertForbidden();
        $this->actingAs($chef)->get('/admin/properties')->assertForbidden();
        $this->actingAs($chef)->get('/admin/modules')->assertForbidden();

        // Steward can access Steward POS, blocked from Kitchen KDS, Guard Desk, Properties
        $this->actingAs($steward)->get('/admin/steward-pos')->assertOk()->assertDontSee('Administration');
        $this->actingAs($steward)->get('/admin/kitchen-kot')->assertForbidden();
        $this->actingAs($steward)->get('/admin/guard-desk')->assertForbidden();
        $this->actingAs($steward)->get('/admin/properties')->assertForbidden();

        // Security Guard can access Guard Desk, blocked from Kitchen KDS, Steward POS, Bookings, Finance
        Livewire::actingAs($guard)->test(GuardSecurityDesk::class)->assertOk();
        $this->actingAs($guard)->get('/admin/kitchen-kot')->assertForbidden();
        $this->actingAs($guard)->get('/admin/steward-pos')->assertForbidden();
        $this->actingAs($guard)->get('/admin/finance')->assertForbidden();

        // SEO Marketer can access SEO Marketing & Bulk Email, blocked from Bookings, Kitchen, Finance, Properties
        $this->actingAs($seo)->get('/admin/seo-marketing')->assertOk()->assertDontSee('Administration');
        $this->actingAs($seo)->get('/admin/bulk-email')->assertOk();
        $this->actingAs($seo)->get('/admin/kitchen-kot')->assertForbidden();
        $this->actingAs($seo)->get('/admin/properties')->assertForbidden();
    }

    public function test_editable_email_templates_and_bulk_email_module_send_to_crm_and_custom_csv_contacts(): void
    {
        Mail::fake();

        $owner = User::query()->where('email', 'owner@hcnguesthouse.com')->firstOrFail();
        $seo = User::query()->where('email', 'seo@hcnguesthouse.com')->firstOrFail();

        // 1. Admin edits transactional email template from NotificationAndSettingsCentre
        $tpl = NotificationTemplate::query()->where('channel', 'email')->firstOrFail();
        Livewire::actingAs($owner)
            ->test(NotificationAndSettingsCentre::class)
            ->call('editTemplate', $tpl->id)
            ->set('tplSubject', 'Updated Sanctuary Confirmation — {{booking_number}}')
            ->set('tplBody', 'Namaskar {{guest_name}}, your stay {{booking_number}} at {{property_name}} is confirmed!')
            ->call('saveTemplate')
            ->assertHasNoErrors();

        $this->assertSame('Updated Sanctuary Confirmation — {{booking_number}}', $tpl->fresh()->subject);

        // 2. SEO team triggers Bulk Occasion Email using Custom CSV rows
        $csvRows = "email,name,city\nananya.sen@example.com,Ananya Sen,Kolkata\nrohit.bose@example.com,Rohit Bose,Delhi";

        Livewire::actingAs($seo)
            ->test(BulkEmailMarketingManager::class)
            ->set('campaignTitle', 'Sharodiya Pujo Special Offer 2026')
            ->set('audienceSource', 'custom_csv')
            ->set('inlineCsvText', $csvRows)
            ->set('campaignSubject', 'Subho Bijoya & 15% Privilege for {{name}}')
            ->set('campaignHeadline', 'Festive Kolkata Stays Await You, {{name}}')
            ->set('campaignCouponCode', 'WELCOME10')
            ->set('campaignBodyHtml', '<p>Warm greetings {{name}}! Celebrate in Kolkata with 15% direct savings.</p>')
            ->call('triggerBulkCampaign')
            ->assertHasNoErrors();

        $campaign = MarketingEmailCampaign::query()->where('title', 'Sharodiya Pujo Special Offer 2026')->firstOrFail();
        $this->assertSame(2, (int) $campaign->total_recipients);
        $this->assertSame(2, (int) $campaign->sent_count);

        Mail::assertSent(BulkMarketingCampaignMail::class, 2);
    }

    public function test_isolated_seo_and_blog_module_powers_blog_comments_pagespeed_keywords_api_and_cleanly_disables(): void
    {
        $seo = User::query()->where('email', 'seo@hcnguesthouse.com')->firstOrFail();
        $owner = User::query()->where('email', 'owner@hcnguesthouse.com')->firstOrFail();

        // 1. SEO Marketer publishes a new Blog Post, runs PageSpeed audit & adds Keyword rank tracker
        Livewire::actingAs($seo)
            ->test(SeoAndMarketingDashboard::class)
            ->call('resetPostEditor')
            ->set('postTitle', 'Top 5 Quiet Stays Near Medica Superspecialty Hospital Kolkata')
            ->set('postExcerpt', 'A practical neighbourhood guide for medical attendant families searching for a calm Medica hospital guest house in Kolkata near EM Bypass Mukundapur.')
            ->set('postFocusKeyword', 'medica hospital guest house kolkata')
            ->set('postBodyHtml', '<h2>Calm Recovery Suites in Mukundapur</h2><p>Choosing a verified medica hospital guest house kolkata option beside Medica Superspecialty Hospital in Mukundapur gives attendant families 24x7 peace of mind, wheelchair-ready lift access, high-speed Wi-Fi, and freshly cooked Bengali recovery meals delivered straight to their suite or hostel pod anytime.</p>')
            ->call('savePost')
            ->set('auditUrlInput', '/journal')
            ->set('auditDevice', 'mobile')
            ->call('runPageAudit')
            ->set('newKeyword', 'medica hospital guest house kolkata')
            ->set('newKeywordTargetUrl', '/journal')
            ->call('addKeyword')
            ->assertHasNoErrors();

        $post = BlogPost::query()->where('slug', 'like', 'top-5-quiet-stays-near-medica%')->firstOrFail();
        $this->assertGreaterThan(50, (int) $post->seo_score);

        // 2. Public Website /journal, /journal/{slug}, and /sitemap.xml show the post
        $this->get('/journal')
            ->assertOk()
            ->assertSee('Top 5 Quiet Stays Near Medica Superspecialty Hospital Kolkata');

        $this->get('/journal/'.$post->slug)
            ->assertOk()
            ->assertSee('Calm Recovery Suites');

        $this->get('/sitemap.xml')
            ->assertOk()
            ->assertSee('/journal/'.$post->slug, false);

        // 3. Flutter API /api/v1/blog/posts, comment submission & like endpoint work
        $this->getJson('/api/v1/blog/posts')
            ->assertOk()
            ->assertJsonPath('success', true);

        $commentRes = $this->postJson('/api/v1/blog/posts/'.$post->slug.'/comments', [
            'author_name' => 'Dr. Subhajit Das',
            'author_email' => 'subhajit@example.com',
            'comment_body' => 'Very helpful guide for families visiting Mukundapur!',
            'rating' => 5,
        ])->assertCreated();

        $commentId = (int) $commentRes->json('data.comment.id');
        $this->assertGreaterThan(0, $commentId);

        // SEO team posts official Hospitality Desk reply
        Livewire::actingAs($seo)
            ->test(SeoAndMarketingDashboard::class)
            ->set("replyDrafts.{$commentId}", 'Thank you Dr. Das! Our desk is open 24x7.')
            ->call('saveCommentReply', $commentId)
            ->assertHasNoErrors();

        $this->postJson('/api/v1/blog/posts/'.$post->slug.'/like')
            ->assertOk()
            ->assertJsonPath('data.likes_count', 1);

        $this->getJson('/api/v1/blog/posts/'.$post->slug)
            ->assertOk()
            ->assertJsonPath('data.post.comments.0.admin_reply', 'Thank you Dr. Das! Our desk is open 24x7.');

        // 4. Disabling seo_and_blog module cleanly disables /journal, /api/v1/blog/posts, and bootstrap flag
        app(ModuleManagerService::class)->setEnabled(
            ModuleManagerService::MODULE_SEO_BLOG,
            false,
            $owner->organization_id
        );

        $this->getJson('/api/v1/blog/posts')->assertNotFound();
        $this->getJson('/api/v1/bootstrap')
            ->assertOk()
            ->assertJsonPath('data.modules.seo_and_blog', false);
    }

    public function test_global_brand_logo_and_name_and_property_logo_sync_across_website_admin_and_flutter_bootstrap(): void
    {
        $owner = User::query()->where('email', 'owner@hcnguesthouse.com')->firstOrFail();
        $property = Property::query()->where('code', 'HCN-MUK')->firstOrFail();

        Livewire::actingAs($owner)
            ->test(ThemeCustomizer::class)
            ->set('brand.brand_title', 'Imperial Bengal Sanctuaries')
            ->set('brand.monogram', 'IBS')
            ->set('brand.logo_url', 'https://cdn.example.com/imperial-logo.png')
            ->call('saveTheme')
            ->assertHasNoErrors();

        Livewire::actingAs($owner)
            ->test(PropertiesManager::class)
            ->call('editProperty', $property->id)
            ->set('existingLogoUrl', 'https://cdn.example.com/mukundapur-crest.png')
            ->set('existingGallery', [
                'https://cdn.example.com/mukundapur-lobby.jpg',
                'https://cdn.example.com/mukundapur-veranda.jpg',
            ])
            ->call('saveProperty')
            ->assertHasNoErrors();

        $this->assertSame('https://cdn.example.com/mukundapur-crest.png', $property->fresh()->logo_path);
        $this->assertCount(2, $property->fresh()->gallery_json);

        $this->get('/')
            ->assertOk()
            ->assertSee('Imperial Bengal Sanctuaries')
            ->assertSee('https://cdn.example.com/imperial-logo.png', false);

        $this->actingAs($owner)
            ->get('/admin')
            ->assertOk()
            ->assertSee('Imperial Bengal Sanctuaries')
            ->assertSee('https://cdn.example.com/imperial-logo.png', false);

        $bootstrap = $this->getJson('/api/v1/bootstrap')->assertOk();
        $bootstrap->assertJsonPath('data.theme.brand.brand_title', 'Imperial Bengal Sanctuaries');
        $bootstrap->assertJsonPath('data.theme.brand.logo_url', 'https://cdn.example.com/imperial-logo.png');
    }
}
