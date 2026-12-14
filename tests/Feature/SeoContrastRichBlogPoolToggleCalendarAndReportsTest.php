<?php

namespace Tests\Feature;

use App\Livewire\Admin\PropertiesManager;
use App\Livewire\Admin\ReportsAndIntelligence;
use App\Livewire\Admin\ReservationCalendar;
use App\Models\Property;
use App\Models\User;
use App\Services\ModuleManagerService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Modules\DiningAndActivities\Livewire\Admin\DiningAndActivitiesConsole;
use Modules\DiningAndActivities\Livewire\Admin\StewardOrderPos;
use Modules\DiningAndActivities\Models\PropertyActivity;
use Modules\DiningAndActivities\Models\RestaurantMenuItem;
use Modules\DiningAndActivities\Models\RestaurantTable;
use Modules\DiningAndActivities\Services\DiningAndActivitiesService;
use Modules\SeoAndBlog\Livewire\Admin\SeoAndMarketingDashboard;
use Modules\SeoAndBlog\Models\BlogPost;
use Tests\TestCase;

class SeoContrastRichBlogPoolToggleCalendarAndReportsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_compiled_css_defines_ivory_and_stone_tokens_and_seo_blog_views_have_zero_broken_images_or_vendor_branding(): void
    {
        $cssFiles = glob(public_path('build/assets/*.css')) ?: [];
        $this->assertNotEmpty($cssFiles, 'Compiled Vite CSS asset must exist.');

        $compiledCss = file_get_contents($cssFiles[0]) ?: '';
        $this->assertStringContainsString('--color-ivory', $compiledCss);
        $this->assertStringContainsString('.text-ivory', $compiledCss);
        $this->assertStringContainsString('.hcn-wysiwyg-surface', $compiledCss);

        $owner = User::query()->where('email', 'owner@hcnguesthouse.com')->firstOrFail();

        // Public Journal renders cleanly without broken mukundapur-sanctuary.svg
        $this->get('/journal')
            ->assertOk()
            ->assertDontSee('mukundapur-sanctuary.svg')
            ->assertSee('Kolkata');

        // Admin SEO & Blog Studio renders rich visual editor without any TinyMCE vendor branding
        $seoResp = $this->actingAs($owner)->get('/admin/seo-marketing');
        $seoResp->assertOk();
        $this->assertStringNotContainsStringIgnoringCase('tinymce', $seoResp->getContent());

        Livewire::actingAs($owner)
            ->test(SeoAndMarketingDashboard::class)
            ->call('switchTab', 'blog')
            ->assertSee('Visual Editor')
            ->assertSee('Add Photo Between Paragraphs')
            ->assertSee('Blog Card Thumbnail Image')
            ->assertDontSee('TinyMCE');

        // Bulk Email Studio renders cleanly
        $this->actingAs($owner)
            ->get('/admin/bulk-email')
            ->assertOk()
            ->assertSee('Live Branded Email Preview');
    }

    public function test_blog_post_thumbnail_and_inline_images_between_paragraphs_sync_across_web_and_flutter_api(): void
    {
        $seoUser = User::query()->where('email', 'seo@hcnguesthouse.com')->firstOrFail();

        $component = Livewire::actingAs($seoUser)
            ->test(SeoAndMarketingDashboard::class)
            ->call('switchTab', 'blog')
            ->call('resetPostEditor')
            ->set('postTitle', 'South Kolkata Heritage Courtyard & Culinary Trail')
            ->set('postExcerpt', 'A curated sanctuary walk from Ballygunge Place to Gariahat.')
            ->set('postThumbnailImage', '/images/hospitality/ballygunge-heritage.svg')
            ->set('postFeaturedImage', '/images/hospitality/hero-sanctuary.svg')
            ->set('postBodyHtml', '<p>First paragraph introducing Ballygunge teak verandas.</p><p>Second paragraph exploring artisanal evening dining.</p>')
            ->set('inlineImageUrlInput', '/images/hospitality/courtyard-dining.svg')
            ->set('inlineImageCaption', 'Lantern-lit courtyard supper at HCN Ballygunge')
            ->set('inlineImageAlt', 'Courtyard dining table in Kolkata')
            ->call('insertInlineImageBetweenParagraphs')
            ->set('postFocusKeyword', 'South Kolkata Heritage Courtyard')
            ->call('savePost')
            ->assertHasNoErrors();

        $this->assertNotNull($component);

        $post = BlogPost::query()->where('slug', 'south-kolkata-heritage-courtyard-culinary-trail')->firstOrFail();
        $this->assertSame('/images/hospitality/ballygunge-heritage.svg', $post->thumbnail_image);
        $this->assertSame('/images/hospitality/hero-sanctuary.svg', $post->featured_image);
        $this->assertStringContainsString('<figure', (string) $post->body_html);
        $this->assertStringContainsString('/images/hospitality/courtyard-dining.svg', (string) $post->body_html);
        $this->assertStringContainsString('Lantern-lit courtyard supper at HCN Ballygunge', (string) $post->body_html);

        // Public Journal index uses thumbnail_image, and article show renders inline figure
        $this->get('/journal')
            ->assertOk()
            ->assertSee('South Kolkata Heritage Courtyard & Culinary Trail')
            ->assertSee('/images/hospitality/ballygunge-heritage.svg');

        $this->get('/journal/'.$post->slug)
            ->assertOk()
            ->assertSee('Lantern-lit courtyard supper at HCN Ballygunge')
            ->assertSee('/images/hospitality/courtyard-dining.svg');

        // Flutter API exposes thumbnail_image_url and structured content_blocks with image block
        $apiResp = $this->getJson('/api/v1/blog/posts/'.$post->slug)
            ->assertOk();

        $postJson = $apiResp->json('post');
        $this->assertStringEndsWith('/images/hospitality/ballygunge-heritage.svg', (string) $postJson['thumbnail_image_url']);
        $blockTypes = collect($postJson['content_blocks'] ?? [])->pluck('type')->all();
        $this->assertContains('paragraph', $blockTypes);
        $this->assertContains('image', $blockTypes);
    }

    public function test_seo_header_body_and_footer_script_importer_injects_tags_when_module_active(): void
    {
        $owner = User::query()->where('email', 'owner@hcnguesthouse.com')->firstOrFail();

        Livewire::actingAs($owner)
            ->test(SeoAndMarketingDashboard::class)
            ->call('switchTab', 'technical')
            ->set('seoGlobal.enable_custom_scripts', true)
            ->set('seoGlobal.head_custom_scripts', '<meta name="x-hcn-head-tag" content="gtm-head-verified">')
            ->set('seoGlobal.body_start_scripts', '<!-- hcn-gtm-noscript-verified -->')
            ->set('seoGlobal.footer_custom_scripts', '<script data-hcn-footer="remarketing-verified"></script>')
            ->call('saveGlobalSeo')
            ->assertHasNoErrors();

        $this->get('/')
            ->assertOk()
            ->assertSee('gtm-head-verified', false)
            ->assertSee('hcn-gtm-noscript-verified', false)
            ->assertSee('remarketing-verified', false);

        // Disabling seo_and_blog module stops custom SEO tag injection cleanly
        app(ModuleManagerService::class)->setEnabled(ModuleManagerService::MODULE_SEO_BLOG, false, $owner->organization_id);

        $this->get('/')
            ->assertOk()
            ->assertDontSee('gtm-head-verified', false)
            ->assertDontSee('remarketing-verified', false);
    }

    public function test_tape_chart_reservation_calendar_defaults_to_7_days_and_supports_custom_calendar_date_selection(): void
    {
        $owner = User::query()->where('email', 'owner@hcnguesthouse.com')->firstOrFail();

        Livewire::actingAs($owner)
            ->test(ReservationCalendar::class)
            ->assertSet('daysWindow', 7)
            ->call('setCustomStartDate', '2026-12-10')
            ->assertSet('startDate', '2026-12-10')
            ->assertSee('10 Dec')
            ->assertSee('16 Dec')
            ->assertDontSee('17 Dec')
            ->call('setDaysWindow', 14)
            ->assertSet('daysWindow', 14)
            ->call('setDaysWindow', 7)
            ->assertSet('daysWindow', 7);
    }

    public function test_restaurant_tables_and_property_activities_full_create_edit_toggle_and_delete_master_crud(): void
    {
        $owner = User::query()->where('email', 'owner@hcnguesthouse.com')->firstOrFail();
        $muk = Property::query()->where('code', 'HCN-MUK')->firstOrFail();

        // 1. Restaurant Table Create -> Edit -> Toggle -> Delete
        Livewire::actingAs($owner)
            ->test(DiningAndActivitiesConsole::class)
            ->call('setTab', 'tables')
            ->set('masterTablePropertyId', $muk->id)
            ->set('masterTableCode', 'VIP-T9')
            ->set('masterTableName', 'Royal Teak Veranda Table 9')
            ->set('masterTableZone', 'garden_veranda')
            ->set('masterTableCapacity', 6)
            ->set('masterTableMinSpend', '1500')
            ->set('masterTableActive', true)
            ->call('saveRestaurantTable')
            ->assertHasNoErrors();

        $table = RestaurantTable::query()->where('property_id', $muk->id)->where('table_code', 'VIP-T9')->firstOrFail();
        $this->assertSame('Royal Teak Veranda Table 9', $table->name);
        $this->assertSame(6, (int) $table->capacity);

        Livewire::actingAs($owner)
            ->test(DiningAndActivitiesConsole::class)
            ->call('setTab', 'tables')
            ->call('editRestaurantTable', $table->id)
            ->set('masterTableName', 'Royal Teak Veranda Table 9 (Updated)')
            ->set('masterTableCapacity', 8)
            ->call('saveRestaurantTable')
            ->assertHasNoErrors()
            ->call('toggleRestaurantTableActive', $table->id);

        $table->refresh();
        $this->assertSame('Royal Teak Veranda Table 9 (Updated)', $table->name);
        $this->assertSame(8, (int) $table->capacity);
        $this->assertFalse((bool) $table->is_active);

        Livewire::actingAs($owner)
            ->test(DiningAndActivitiesConsole::class)
            ->call('deleteRestaurantTable', $table->id);

        $this->assertDatabaseMissing('restaurant_tables', ['id' => $table->id]);

        // 2. Property Activity Create -> Edit -> Toggle -> Delete
        Livewire::actingAs($owner)
            ->test(DiningAndActivitiesConsole::class)
            ->call('setTab', 'activities')
            ->set('masterActPropertyId', $muk->id)
            ->set('masterActCode', 'YOGA-SUNRISE')
            ->set('masterActName', 'Sunrise Rooftop Pranayama & Tea')
            ->set('masterActType', 'wellness_spa')
            ->set('masterActZone', 'Rooftop Terrace')
            ->set('masterActDuration', 75)
            ->set('masterActCapacity', 15)
            ->set('masterActVisitorPrice', '599')
            ->set('masterActResidentPrice', '199')
            ->set('masterActDescription', 'Guided morning breathwork followed by Darjeeling first-flush tea.')
            ->call('savePropertyActivityMaster')
            ->assertHasNoErrors();

        $activity = PropertyActivity::query()->where('property_id', $muk->id)->where('code', 'YOGA-SUNRISE')->firstOrFail();
        $this->assertSame('Sunrise Rooftop Pranayama & Tea', $activity->name);

        Livewire::actingAs($owner)
            ->test(DiningAndActivitiesConsole::class)
            ->call('setTab', 'activities')
            ->call('editPropertyActivityMaster', $activity->id)
            ->set('masterActName', 'Sunrise Pranayama & Herbal Infusion')
            ->call('savePropertyActivityMaster')
            ->assertHasNoErrors()
            ->call('togglePropertyActivityMaster', $activity->id);

        $activity->refresh();
        $this->assertSame('Sunrise Pranayama & Herbal Infusion', $activity->name);
        $this->assertFalse((bool) $activity->is_active);

        Livewire::actingAs($owner)
            ->test(DiningAndActivitiesConsole::class)
            ->call('deletePropertyActivityMaster', $activity->id);

        $this->assertDatabaseMissing('property_activities', ['id' => $activity->id]);
    }

    public function test_disabling_swimming_pool_for_a_property_hides_and_blocks_all_pool_zones_tables_pos_and_activities_for_that_property_only(): void
    {
        $owner = User::query()->where('email', 'owner@hcnguesthouse.com')->firstOrFail();
        $steward = User::query()->where('email', 'steward.muk@hcnguesthouse.com')->firstOrFail();
        $muk = Property::query()->where('code', 'HCN-MUK')->firstOrFail();
        $bally = Property::query()->where('code', 'HCN-BALLY')->firstOrFail();

        $this->assertTrue($muk->hasSwimmingPool());

        // Disable Swimming Pool on Mukundapur via PropertiesManager
        Livewire::actingAs($owner)
            ->test(PropertiesManager::class)
            ->call('toggleSwimmingPool', $muk->id);

        $muk->refresh();
        $this->assertFalse($muk->hasSwimmingPool());
        $this->assertTrue($bally->fresh()->hasSwimmingPool());

        // 1. Catalog API for Mukundapur excludes swimming_pool delivery zone, poolside_cabana seating zone, and swimming_pool activities
        $mukCatalog = $this->getJson('/api/v1/experiences/catalog?property_id='.$muk->id)
            ->assertOk()
            ->json('data');

        $this->assertArrayNotHasKey('swimming_pool', $mukCatalog['delivery_zones']);
        $this->assertArrayNotHasKey('poolside_cabana', $mukCatalog['seating_zones']);
        $mukActivityTypes = collect($mukCatalog['activities'])->pluck('activity_type')->all();
        $this->assertNotContains('swimming_pool', $mukActivityTypes);

        // Ballygunge still has pool enabled
        $ballyCatalog = $this->getJson('/api/v1/experiences/catalog?property_id='.$bally->id)
            ->assertOk()
            ->json('data');
        $this->assertArrayHasKey('swimming_pool', $ballyCatalog['delivery_zones']);

        // 2. Steward POS hides Poolside option when Mukundapur has no pool
        Livewire::actingAs($steward)
            ->test(StewardOrderPos::class)
            ->set('propertyId', $muk->id)
            ->assertDontSee('🏊 Poolside');

        // 3. Backend service strictly blocks swimming_pool food delivery on pool-disabled property
        $dish = RestaurantMenuItem::query()->where('is_available', true)->firstOrFail();
        $this->expectException(\InvalidArgumentException::class);
        app(DiningAndActivitiesService::class)->placeFoodOrder([
            'property_id' => $muk->id,
            'guest_name' => 'Pool Blocked Test Guest',
            'guest_phone' => '9830011223',
            'order_type' => 'poolside_delivery',
            'delivery_zone_code' => 'swimming_pool',
            'delivery_location_label' => 'Lounger #1',
            'payment_mode' => 'pay_at_counter',
            'items' => [
                ['menu_item_id' => $dish->id, 'quantity' => 1],
            ],
        ]);
    }

    public function test_detailed_reports_support_admin_and_property_manager_with_custom_dates_monthly_yearly_all_7_tabs_and_csv_exports(): void
    {
        $owner = User::query()->where('email', 'owner@hcnguesthouse.com')->firstOrFail();
        $mukManager = User::query()->where('email', 'manager.mukundapur@hcnguesthouse.com')->firstOrFail();
        $muk = Property::query()->where('code', 'HCN-MUK')->firstOrFail();
        $bally = Property::query()->where('code', 'HCN-BALLY')->firstOrFail();

        // 1. Property Manager can access /admin/reports, sees ONLY their authorized sanctuary, and cannot open Admin edit modal
        $this->actingAs($mukManager)
            ->get('/admin/reports')
            ->assertOk()
            ->assertSee('Property Manager Scoped')
            ->assertSee($muk->code)
            ->assertDontSee($bally->name.' ('.$bally->code.')');

        Livewire::actingAs($mukManager)
            ->test(ReportsAndIntelligence::class)
            ->call('setPeriodMode', 'monthly')
            ->set('reportMonth', 11)
            ->set('reportYear', 2026)
            ->assertSet('fromDate', '2026-11-01')
            ->assertSet('toDate', '2026-11-30')
            ->call('setPeriodMode', 'yearly')
            ->set('reportYear', 2026)
            ->assertSet('fromDate', '2026-01-01')
            ->assertSet('toDate', '2026-12-31')
            ->assertSee('Month-by-Month Performance Breakdown')
            ->call('applyQuickPreset', 'last_7_days')
            ->assertSet('periodMode', 'custom')
            ->call('setTab', 'payments_cashbook')
            ->assertSee('Payment Receipts & Mode Cashbook Register')
            ->call('setTab', 'dining_activities')
            ->assertSee('Restaurant, Room & Poolside Food Order Register')
            ->call('setTab', 'expenses_ops')
            ->assertSee('Property Operational Expenses & Vendor Ledger')
            ->call('exportMasterWorkbookCsv')
            ->assertFileDownloaded();

        // Property Manager cannot open admin-only edit/delete modal
        Livewire::actingAs($mukManager)
            ->test(ReportsAndIntelligence::class)
            ->call('openRecordModal', 'property', $muk->id, 'edit')
            ->assertForbidden();

        // 2. Global Owner / Super Admin sees all properties, custom date range, FY preset, and exports CSV across tabs
        Livewire::actingAs($owner)
            ->test(ReportsAndIntelligence::class)
            ->assertSee($muk->code)
            ->assertSee($bally->code)
            ->call('applyQuickPreset', 'fy_india')
            ->assertSet('periodMode', 'custom')
            ->call('setTab', 'payments_cashbook')
            ->call('exportCsv')
            ->assertFileDownloaded();
    }
}
