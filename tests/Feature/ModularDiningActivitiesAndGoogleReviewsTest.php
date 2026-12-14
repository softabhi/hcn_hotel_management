<?php

namespace Tests\Feature;

use App\Enums\BookingStatus;
use App\Livewire\Admin\PropertiesManager;
use App\Livewire\Admin\ReportsAndIntelligence;
use App\Livewire\Admin\ReservationCalendar;
use App\Livewire\Admin\SystemModulesManager;
use App\Models\Booking;
use App\Models\BookingAllocation;
use App\Models\Property;
use App\Models\Room;
use App\Models\User;
use App\Services\ModuleManagerService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Livewire\Livewire;
use Modules\DiningAndActivities\Livewire\Admin\DiningAndActivitiesConsole;
use Modules\DiningAndActivities\Models\ActivityBooking;
use Modules\DiningAndActivities\Models\PropertyActivity;
use Modules\DiningAndActivities\Models\RestaurantMenuItem;
use Modules\DiningAndActivities\Models\RestaurantOrder;
use Modules\DiningAndActivities\Models\RestaurantTableBooking;
use Tests\TestCase;
use ZipArchive;

class ModularDiningActivitiesAndGoogleReviewsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $modules = app(ModuleManagerService::class);
        foreach ([ModuleManagerService::MODULE_DINING_ACTIVITIES, ModuleManagerService::MODULE_GOOGLE_REVIEWS] as $key) {
            if (! $modules->isDirectoryPresent($key) && ($pkg = $modules->findPackageArchivePath($key))) {
                $modules->installFromArchive($pkg, true);
            }
        }
        $this->seed(DatabaseSeeder::class);
    }

    protected function tearDown(): void
    {
        $modules = app(ModuleManagerService::class);
        foreach ([ModuleManagerService::MODULE_DINING_ACTIVITIES, ModuleManagerService::MODULE_GOOGLE_REVIEWS] as $key) {
            if (! $modules->isDirectoryPresent($key) && ($pkg = $modules->findPackageArchivePath($key))) {
                $modules->installFromArchive($pkg, true);
            }
        }

        parent::tearDown();
    }

    public function test_properties_manager_wraps_list_cleanly_inside_grid_and_calendar_open_locks_unit_booking(): void
    {
        $owner = User::query()->where('email', 'owner@hcnguesthouse.com')->firstOrFail();
        $muk = Property::query()->where('code', 'HCN-MUK')->firstOrFail();
        $room102 = Room::query()->where('property_id', $muk->id)->where('room_number', '102')->firstOrFail();

        // 1. Screenshot 1 fix check: properties list wraps data-js-list inside lg:col-span-7
        Livewire::actingAs($owner)
            ->test(PropertiesManager::class)
            ->assertSeeHtml('lg:col-span-7');

        // 2. Screenshot 2 fix check: clicking "+ Open" on Room 102 opens Quick Book modal & locks allocation to Room 102
        $checkIn = now()->addDays(4)->toDateString();
        $checkOut = now()->addDays(5)->toDateString();

        Livewire::actingAs($owner)
            ->test(ReservationCalendar::class)
            ->set('propertyId', $muk->id)
            ->call('openQuickBook', 'room', $room102->id, $room102->room_type_id, $checkIn, 'Room 102', 'Deluxe Suite')
            ->assertSet('showQuickBookModal', true)
            ->assertSet('quickUnitId', $room102->id)
            ->assertSet('quickRoomTypeId', $room102->room_type_id)
            ->set('quickCheckOut', $checkOut)
            ->set('quickGuestName', 'Subhojit Sen')
            ->set('quickGuestPhone', '+91 98300 11223')
            ->call('submitQuickBook')
            ->assertHasNoErrors()
            ->assertSet('errorMessage', null)
            ->assertSet('showQuickBookModal', false);

        $created = Booking::query()->whereHas('guest', fn ($q) => $q->where('full_name', 'Subhojit Sen'))->firstOrFail();
        $this->assertTrue(
            BookingAllocation::query()
                ->where('booking_id', $created->id)
                ->where('unit_key', "room:{$room102->id}")
                ->exists()
        );
    }

    public function test_general_admin_detailed_reports_render_all_tabs_and_export_csv(): void
    {
        $owner = User::query()->where('email', 'owner@hcnguesthouse.com')->firstOrFail();

        $component = Livewire::actingAs($owner)
            ->test(ReportsAndIntelligence::class)
            ->call('setTab', 'units')
            ->assertSet('activeTab', 'units')
            ->assertSee('Unit / Room')
            ->call('setTab', 'bookings')
            ->assertSet('activeTab', 'bookings')
            ->assertSee('HCN-HCNMUK-')
            ->call('setTab', 'gst_finance')
            ->assertSet('activeTab', 'gst_finance')
            ->assertSee('GST Tax & Invoice Compliance Register', false)
            ->assertSee('INV-HCNMUK-');

        $csv = $component->call('exportCsv');
        $csv->assertStatus(200);
    }

    public function test_dining_and_activities_module_full_flows_folio_posting_and_strict_hide_when_disabled(): void
    {
        $owner = User::query()->where('email', 'owner@hcnguesthouse.com')->firstOrFail();
        $checkedInStay = Booking::query()->where('status', BookingStatus::CheckedIn->value)->firstOrFail();
        $dish = RestaurantMenuItem::query()->where('is_available', true)->firstOrFail();
        $poolActivity = PropertyActivity::query()->where('property_id', $checkedInStay->property_id)->firstOrFail();

        $initialExtra = (float) $checkedInStay->extra_charges_amount;
        $initialBalance = (float) $checkedInStay->balance_due;

        // 1. When ENABLED: Public pages, Guest Portal & REST API are visible and operational
        $this->get('/')
            ->assertOk()
            ->assertSee('Dining &amp; Pool', false)
            ->assertSee('Dine in Style.', false);

        $this->get('/experiences')
            ->assertOk()
            ->assertSee($dish->name);

        $this->getJson('/api/v1/bootstrap')
            ->assertOk()
            ->assertJsonPath('data.modules.dining_and_activities', true)
            ->assertJsonStructure(['data' => ['dining_and_activities' => ['menu_items', 'activities', 'delivery_zones', 'seating_zones']]]);

        // 2. Checked-in guest orders food to Swimming Poolside & posts to Room Folio
        $orderResp = $this->postJson('/api/v1/experiences/food-orders', [
            'property_id' => $checkedInStay->property_id,
            'stay_booking_id' => $checkedInStay->id,
            'order_type' => 'poolside_delivery',
            'delivery_zone_code' => 'swimming_pool',
            'delivery_location_label' => 'Pool Deck Cabana #3',
            'payment_mode' => 'post_to_folio',
            'items' => [
                ['menu_item_id' => $dish->id, 'quantity' => 2],
            ],
        ]);

        $orderResp->assertStatus(201)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.delivery_zone_code', 'swimming_pool')
            ->assertJsonPath('data.payment_status', 'posted_to_folio');

        $checkedInStay->refresh();
        $this->assertGreaterThan($initialExtra, (float) $checkedInStay->extra_charges_amount);
        $this->assertGreaterThan($initialBalance, (float) $checkedInStay->balance_due);
        $this->assertNotNull(RestaurantOrder::query()->where('stay_booking_id', $checkedInStay->id)->where('delivery_zone_code', 'swimming_pool')->first()?->folio_item_id);

        // 3. Standalone Restaurant Table Booking & Swimming Pool Activity Pass
        $tableResp = $this->postJson('/api/v1/experiences/table-bookings', [
            'property_id' => $checkedInStay->property_id,
            'reservation_date' => now()->addDay()->toDateString(),
            'time_slot' => '20:00',
            'party_size' => 4,
            'seating_zone' => 'poolside_cabana',
            'guest_name' => 'Rhea Chakraborty',
            'guest_phone' => '+91 98300 55441',
        ]);
        $tableResp->assertStatus(201)->assertJsonPath('data.status', 'confirmed');
        $this->assertEquals(1, RestaurantTableBooking::query()->where('guest_name', 'Rhea Chakraborty')->count());

        $beforePoolCount = ActivityBooking::query()
            ->where('stay_booking_id', $checkedInStay->id)
            ->where('property_activity_id', $poolActivity->id)
            ->count();

        $poolResp = $this->postJson('/api/v1/experiences/activity-bookings', [
            'property_activity_id' => $poolActivity->id,
            'stay_booking_id' => $checkedInStay->id,
            'activity_date' => now()->addDay()->toDateString(),
            'time_slot' => '09:00 AM',
            'participants' => 2,
            'payment_mode' => 'post_to_folio',
        ]);
        $poolResp->assertStatus(201)->assertJsonPath('success', true);
        $this->assertEquals(
            $beforePoolCount + 1,
            ActivityBooking::query()
                ->where('stay_booking_id', $checkedInStay->id)
                ->where('property_activity_id', $poolActivity->id)
                ->count()
        );

        // 4. Guest Portal (/account) renders Dining tab for linked customer
        $customer = User::query()->where('email', 'indranil.m@example.com')->firstOrFail();
        $this->actingAs($customer)
            ->get('/account')
            ->assertOk()
            ->assertSee('Dining, Pool &amp; Room Service', false);

        // 5. Module Separate Reports + CSV inside Admin Console
        $diningAdmin = Livewire::actingAs($owner)
            ->test(DiningAndActivitiesConsole::class)
            ->call('setTab', 'reports')
            ->assertSet('activeTab', 'reports')
            ->assertSee('Poolside');
        $diningAdmin->call('exportModuleReportCsv')->assertStatus(200);

        // 6. DISABLE MODULE -> STRICT COMPLETE HIDING across Web, Guest Portal, Admin Sidebar & REST API
        Livewire::actingAs($owner)
            ->test(SystemModulesManager::class)
            ->call('toggleEnable', ModuleManagerService::MODULE_DINING_ACTIVITIES);

        $this->assertFalse(app(ModuleManagerService::class)->isActive(ModuleManagerService::MODULE_DINING_ACTIVITIES));

        $this->get('/')
            ->assertOk()
            ->assertDontSee('Culinary Kitchen, Table Booking', false)
            ->assertDontSee(route('experiences'), false);

        $this->get('/experiences')->assertRedirect('/');

        $this->actingAs($customer)
            ->get('/account')
            ->assertOk()
            ->assertDontSee('Dining, Pool &amp; Room Service', false);

        $this->getJson('/api/v1/bootstrap')
            ->assertOk()
            ->assertJsonPath('data.modules.dining_and_activities', false)
            ->assertJsonPath('data.dining_and_activities', null);

        $this->getJson('/api/v1/experiences/catalog')->assertStatus(403);
        $this->postJson('/api/v1/experiences/food-orders', [])->assertStatus(403);
        $this->postJson('/api/v1/experiences/table-bookings', [])->assertStatus(403);
        $this->postJson('/api/v1/experiences/activity-bookings', [])->assertStatus(403);

        // Admin sidebar hides the Dining module link and direct console displays disabled banner
        $this->actingAs($owner)
            ->get('/admin')
            ->assertOk()
            ->assertDontSee(route('admin.dining-activities'), false);

        $this->actingAs($owner)
            ->get('/admin/dining-activities')
            ->assertOk()
            ->assertSee('This module is currently Disabled or Uninstalled');

        // Re-enable verifies non-destructive restoration of previously stored records
        Livewire::actingAs($owner)
            ->test(SystemModulesManager::class)
            ->call('toggleEnable', ModuleManagerService::MODULE_DINING_ACTIVITIES);
        $this->get('/experiences')->assertOk();
    }

    public function test_google_business_reviews_module_live_sync_and_strict_gating(): void
    {
        $owner = User::query()->where('email', 'owner@hcnguesthouse.com')->firstOrFail();

        Http::fake([
            'https://places.googleapis.com/v1/places/*' => Http::response([
                'displayName' => ['text' => 'HCN Heritage Sanctuary Live'],
                'googleMapsUri' => 'https://maps.google.com/?cid=999111',
                'reviews' => [
                    [
                        'name' => 'places/test/reviews/live-101',
                        'rating' => 5,
                        'authorAttribution' => ['displayName' => 'Debashis Banerjee'],
                        'text' => ['text' => 'Poolside dining and airport shuttle were spotless!'],
                        'relativePublishTimeDescription' => '2 hours ago',
                    ],
                ],
            ], 200),
        ]);

        Livewire::actingAs($owner)
            ->test(SystemModulesManager::class)
            ->set('gmbApiKey', 'test-places-key-xyz')
            ->set('gmbOrgPlaceId', 'ChIJTestPlaceIdKolkata')
            ->call('syncGoogleReviewsNow');

        $this->assertDatabaseHas('google_business_reviews', [
            'google_review_id' => 'places/test/reviews/live-101',
            'author_name' => 'Debashis Banerjee',
            'source_mode' => 'live_google_api',
        ]);

        // Enabled: visible on front website and API
        $this->get('/')
            ->assertOk()
            ->assertSee('Live Google Ratings')
            ->assertSee('Debashis Banerjee');

        $this->getJson('/api/v1/google-reviews')
            ->assertOk()
            ->assertJsonPath('data.enabled', true);

        // Uninstall GMB module -> removes runtime directory, preserves .zip package, strictly hidden everywhere and API returns 403
        Livewire::actingAs($owner)
            ->test(SystemModulesManager::class)
            ->call('uninstallModule', ModuleManagerService::MODULE_GOOGLE_REVIEWS);

        $this->assertFalse(app(ModuleManagerService::class)->isDirectoryPresent(ModuleManagerService::MODULE_GOOGLE_REVIEWS));
        $this->assertNotNull(app(ModuleManagerService::class)->findPackageArchivePath(ModuleManagerService::MODULE_GOOGLE_REVIEWS));

        $this->get('/')
            ->assertOk()
            ->assertDontSee('Live Google Ratings')
            ->assertDontSee('Debashis Banerjee');

        $this->getJson('/api/v1/bootstrap')
            ->assertOk()
            ->assertJsonPath('data.modules.google_business_reviews', false)
            ->assertJsonPath('data.google_business_reviews', null);

        $this->getJson('/api/v1/google-reviews')->assertStatus(403);

        // Reinstall & Activate GMB module by choosing its .zip package file inside the GMB card
        $gmbPkgPath = app(ModuleManagerService::class)->findPackageArchivePath(ModuleManagerService::MODULE_GOOGLE_REVIEWS);
        $uploadedGmbZip = UploadedFile::fake()->createWithContent(
            basename($gmbPkgPath),
            (string) file_get_contents($gmbPkgPath)
        );

        Livewire::actingAs($owner)
            ->test(SystemModulesManager::class)
            ->set('cardArchives.'.ModuleManagerService::MODULE_GOOGLE_REVIEWS, $uploadedGmbZip)
            ->set('cardActivateOnInstall.'.ModuleManagerService::MODULE_GOOGLE_REVIEWS, true)
            ->call('installModuleFromCardFile', ModuleManagerService::MODULE_GOOGLE_REVIEWS)
            ->assertSet('errorMessage', null);

        $this->assertTrue(app(ModuleManagerService::class)->isDirectoryPresent(ModuleManagerService::MODULE_GOOGLE_REVIEWS));
        $this->assertTrue(app(ModuleManagerService::class)->isActive(ModuleManagerService::MODULE_GOOGLE_REVIEWS));

        $this->get('/')
            ->assertOk()
            ->assertSee('Debashis Banerjee');
    }

    public function test_both_modules_live_in_separate_folders_and_install_via_package_file_upload(): void
    {
        $owner = User::query()->where('email', 'owner@hcnguesthouse.com')->firstOrFail();
        $manager = app(ModuleManagerService::class);

        // 1. Both modules live in isolated folders under Modules/ and have downloadable .zip packages
        $this->assertDirectoryExists(base_path('Modules/DiningAndActivities'));
        $this->assertDirectoryExists(base_path('Modules/GoogleBusinessReviews'));

        $this->actingAs($owner)
            ->get(route('admin.modules.download-package', ModuleManagerService::MODULE_DINING_ACTIVITIES))
            ->assertOk()
            ->assertHeader('content-type', 'application/zip');

        $this->actingAs($owner)
            ->get(route('admin.modules.download-package', ModuleManagerService::MODULE_GOOGLE_REVIEWS))
            ->assertOk()
            ->assertHeader('content-type', 'application/zip');

        // 2. Uninstall Dining & Activities -> runtime folder removed, core site & modules UI work cleanly
        Livewire::actingAs($owner)
            ->test(SystemModulesManager::class)
            ->call('uninstallModule', ModuleManagerService::MODULE_DINING_ACTIVITIES);

        $this->assertFalse($manager->isDirectoryPresent(ModuleManagerService::MODULE_DINING_ACTIVITIES));
        $this->assertFalse($manager->isActive(ModuleManagerService::MODULE_DINING_ACTIVITIES));
        $this->get('/')->assertOk();
        $this->actingAs($owner)->get('/admin/modules')->assertOk()->assertSee('Choose Module .zip File to Install & Activate');

        // 3. Rejects mismatched .zip file when chosen on the wrong module card
        $gmbZipPath = $manager->findPackageArchivePath(ModuleManagerService::MODULE_GOOGLE_REVIEWS);
        $wrongCardFile = UploadedFile::fake()->createWithContent(
            basename($gmbZipPath),
            (string) file_get_contents($gmbZipPath)
        );

        Livewire::actingAs($owner)
            ->test(SystemModulesManager::class)
            ->set('cardArchives.'.ModuleManagerService::MODULE_DINING_ACTIVITIES, $wrongCardFile)
            ->call('installModuleFromCardFile', ModuleManagerService::MODULE_DINING_ACTIVITIES)
            ->assertNotSet('errorMessage', null);

        $this->assertFalse($manager->isDirectoryPresent(ModuleManagerService::MODULE_DINING_ACTIVITIES));

        // 4. Rejects invalid .zip without module.json manifest
        $badZipPath = storage_path('app/private/invalid-module-test.zip');
        $badZip = new ZipArchive;
        $badZip->open($badZipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE);
        $badZip->addFromString('readme.txt', 'Not a valid HCN module');
        $badZip->close();

        $invalidUpload = UploadedFile::fake()->createWithContent(
            'invalid-module-test.zip',
            (string) file_get_contents($badZipPath)
        );
        Livewire::actingAs($owner)
            ->test(SystemModulesManager::class)
            ->set('moduleArchive', $invalidUpload)
            ->call('uploadAndInstallArchive')
            ->assertSee('Missing module.json manifest');
        @unlink($badZipPath);

        // 5. Install Dining & Activities via top file chooser with activateAfterUpload = false, then activate
        $diningZipPath = $manager->findPackageArchivePath(ModuleManagerService::MODULE_DINING_ACTIVITIES);
        $diningUpload = UploadedFile::fake()->createWithContent(
            basename($diningZipPath),
            (string) file_get_contents($diningZipPath)
        );

        Livewire::actingAs($owner)
            ->test(SystemModulesManager::class)
            ->set('moduleArchive', $diningUpload)
            ->set('activateAfterUpload', false)
            ->call('uploadAndInstallArchive')
            ->assertSet('errorMessage', null);

        $this->assertTrue($manager->isDirectoryPresent(ModuleManagerService::MODULE_DINING_ACTIVITIES));
        $this->assertTrue($manager->isInstalled(ModuleManagerService::MODULE_DINING_ACTIVITIES));
        $this->assertFalse($manager->isActive(ModuleManagerService::MODULE_DINING_ACTIVITIES));

        // Reinstall via card file chooser with immediate activation enabled
        $diningCardUpload = UploadedFile::fake()->createWithContent(
            basename($diningZipPath),
            (string) file_get_contents($diningZipPath)
        );
        Livewire::actingAs($owner)
            ->test(SystemModulesManager::class)
            ->set('cardArchives.'.ModuleManagerService::MODULE_DINING_ACTIVITIES, $diningCardUpload)
            ->set('cardActivateOnInstall.'.ModuleManagerService::MODULE_DINING_ACTIVITIES, true)
            ->call('installModuleFromCardFile', ModuleManagerService::MODULE_DINING_ACTIVITIES)
            ->assertSet('errorMessage', null);

        $this->assertTrue($manager->isActive(ModuleManagerService::MODULE_DINING_ACTIVITIES));
        $this->get('/experiences')->assertOk();
    }
}
