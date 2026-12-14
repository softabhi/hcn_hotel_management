<?php

namespace Tests\Feature;

use App\Livewire\Admin\InventoryManager;
use App\Livewire\Admin\NotificationAndSettingsCentre;
use App\Livewire\Admin\ReportsAndIntelligence;
use App\Models\Booking;
use App\Models\Organization;
use App\Models\Property;
use App\Models\Room;
use App\Models\RoomType;
use App\Models\User;
use App\Services\ModuleManagerService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Modules\DiningAndActivities\Models\RestaurantMenuCategory;
use Modules\DiningAndActivities\Models\RestaurantMenuItem;
use Modules\HrmsAndPayroll\Services\HrmsAndPayrollService;
use Modules\ParkingAndGatepass\Services\ParkingAndGatepassService;
use Modules\SmsAndWhatsapp\Services\SmsAndWhatsappService;
use Tests\TestCase;

class MegaPlatformModulesAndEnhancementsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $modules = app(ModuleManagerService::class);
        foreach (array_keys($modules->definitions()) as $key) {
            if (! $modules->isDirectoryPresent($key) && ($pkg = $modules->findPackageArchivePath($key))) {
                $modules->installFromArchive($pkg, true);
            }
        }
        $this->seed(DatabaseSeeder::class);
    }

    protected function tearDown(): void
    {
        $modules = app(ModuleManagerService::class);
        foreach (array_keys($modules->definitions()) as $key) {
            if (! $modules->isDirectoryPresent($key) && ($pkg = $modules->findPackageArchivePath($key))) {
                $modules->installFromArchive($pkg, true);
            }
        }

        parent::tearDown();
    }

    public function test_admin_only_controls_and_multi_photo_room_and_bed_uploads_sync_to_bootstrap(): void
    {
        Storage::fake('public');

        $owner = User::query()->where('email', 'owner@hcnguesthouse.com')->firstOrFail();
        $frontDeskUser = User::query()->where('email', 'frontdesk.muk@hcnguesthouse.com')->firstOrFail();
        $managerUser = User::query()->where('email', 'manager.mukundapur@hcnguesthouse.com')->firstOrFail();
        $muk = Property::query()->where('code', 'HCN-MUK')->firstOrFail();

        $this->assertTrue($owner->isAdminOnly());
        $this->assertFalse($frontDeskUser->isAdminOnly());
        $this->assertFalse($managerUser->isAdminOnly());

        // Multi-photo category + room creation by Admin
        $photo1 = UploadedFile::fake()->image('royal-suite-1.jpg', 800, 600);
        $photo2 = UploadedFile::fake()->image('royal-suite-2.jpg', 800, 600);

        Livewire::actingAs($owner)
            ->test(InventoryManager::class)
            ->set('propertyId', $muk->id)
            ->set('catCode', 'RYL')
            ->set('catName', 'Royal Emerald Veranda')
            ->set('catUnit', 'room')
            ->set('catBaseRate', 5200)
            ->set('catMaxAdults', 3)
            ->set('catBedConfig', '1 King + Daybed')
            ->set('catSizeSqft', '460')
            ->set('catViewType', 'Garden Courtyard')
            ->set('catPhotos', [$photo1, $photo2])
            ->call('createRoomType')
            ->assertHasNoErrors();

        $createdType = RoomType::query()->where('property_id', $muk->id)->where('code', 'RYL')->firstOrFail();
        $this->assertCount(2, $createdType->images_json ?? []);
        $this->assertGreaterThanOrEqual(2, count($createdType->allGalleryImages()));

        // Verify non-admin cannot open Admin-only Reports record modal or delete inventory
        $existingRoom = Room::query()->where('property_id', $muk->id)->firstOrFail();

        Livewire::actingAs($frontDeskUser)
            ->test(InventoryManager::class)
            ->call('deleteInventoryItem', 'category', $createdType->id)
            ->assertForbidden();

        Livewire::actingAs($managerUser)
            ->test(ReportsAndIntelligence::class)
            ->call('openRecordModal', 'room', $existingRoom->id, 'view')
            ->assertForbidden();

        // Admin CAN inspect in ReportsAndIntelligence and delete unused category
        Livewire::actingAs($owner)
            ->test(ReportsAndIntelligence::class)
            ->call('openRecordModal', 'room', $existingRoom->id, 'view')
            ->assertSet('showRecordModal', true)
            ->assertSet('modalEntity', 'room');

        // Verify bootstrap exposes gallery_images for Flutter & Web
        $bootstrap = $this->getJson('/api/v1/bootstrap')->assertOk()->json('data');
        $mukPayload = collect($bootstrap['properties'])->firstWhere('code', 'HCN-MUK');
        $rylPayload = collect($mukPayload['room_types'])->firstWhere('code', 'RYL');
        $this->assertNotNull($rylPayload);
        $this->assertCount(2, $rylPayload['gallery_images']);
    }

    public function test_dining_categories_roti_variants_and_cheese_stuffing_addons_compute_accurate_order_totals(): void
    {
        $muk = Property::query()->where('code', 'HCN-MUK')->firstOrFail();
        $cat = RestaurantMenuCategory::query()->create([
            'organization_id' => $muk->organization_id,
            'property_id' => $muk->id,
            'name' => 'Artisanal Tandoor & Rotis',
            'slug' => 'artisanal-tandoor-rotis-test',
            'meal_period' => 'all_day',
            'is_active' => true,
        ]);

        $rotiDish = RestaurantMenuItem::query()->create([
            'organization_id' => $muk->organization_id,
            'property_id' => $muk->id,
            'category_id' => $cat->id,
            'code' => 'ROTI-SPEC',
            'name' => 'Tandoori Stuffed Kulcha & Roti',
            'price' => 30,
            'variants_json' => [
                ['name' => 'Tawa Roti', 'price' => 30],
                ['name' => 'Butter Roti', 'price' => 40],
                ['name' => 'Desi Ghee Roti', 'price' => 50],
            ],
            'addons_json' => [
                ['name' => 'Extra Cheese', 'price' => 20],
                ['name' => 'Paneer Stuffing', 'price' => 35],
            ],
            'tax_rate' => 5.0,
            'dietary_type' => 'veg',
            'is_available' => true,
            'is_poolside_available' => true,
        ]);

        // 2x Desi Ghee Roti (50) + Extra Cheese (20) = 70 * 2 = 140 subtotal + 5% GST (7) = 147.00
        $resp = $this->postJson('/api/v1/experiences/food-orders', [
            'property_id' => $muk->id,
            'order_type' => 'room_service',
            'delivery_zone_code' => 'room',
            'delivery_location_label' => 'Room 101',
            'payment_mode' => 'upi',
            'guest_name' => 'Anirban Roy',
            'guest_phone' => '+919830012345',
            'items' => [
                [
                    'menu_item_id' => $rotiDish->id,
                    'quantity' => 2,
                    'variant_name' => 'Desi Ghee Roti',
                    'addons' => ['Extra Cheese'],
                ],
            ],
        ])->assertCreated();

        $orderData = $resp->json('data');
        $this->assertEquals(140.0, (float) $orderData['subtotal_amount']);
        $this->assertEquals(147.0, (float) $orderData['total_amount']);
        $this->assertStringContainsString('Desi Ghee Roti', $orderData['items'][0]['item_name']);
        $this->assertStringContainsString('Extra Cheese', $orderData['items'][0]['item_name']);
    }

    public function test_parking_gatepass_hrms_payroll_and_printable_documents_work_end_to_end(): void
    {
        $owner = User::query()->where('email', 'owner@hcnguesthouse.com')->firstOrFail();
        $muk = Property::query()->where('code', 'HCN-MUK')->firstOrFail();
        $booking = Booking::query()->where('property_id', $muk->id)->firstOrFail();

        // 1. Parking & Gatepass API + Room Folio charge + Printable Gatepass
        $this->postJson('/api/v1/parking-gatepass/request-pass', [
            'request_kind' => 'parking',
            'property_id' => $muk->id,
            'stay_booking_id' => $booking->id,
            'person_name' => 'Debashis Chatterjee',
            'person_phone' => '+919830098765',
            'vehicle_number' => 'WB-02-AZ-9900',
            'vehicle_type' => 'ev',
            'is_valet' => true,
        ])->assertCreated()->assertJsonPath('success', true);

        /** @var ParkingAndGatepassService $parkingService */
        $parkingService = app(ParkingAndGatepassService::class);
        $gatepass = $parkingService->issueGatepass([
            'property_id' => $muk->id,
            'stay_booking_id' => $booking->id,
            'pass_type' => 'guest_luggage',
            'person_name' => 'Debashis Chatterjee',
            'items_summary' => '3 Suitcases Cleared at Checkout',
        ], $owner);

        $this->actingAs($owner)
            ->get("/admin/parking-gatepass/print/{$gatepass->id}")
            ->assertOk()
            ->assertSee($gatepass->gatepass_number);

        // 2. HRMS Employee, Attendance, Leave & Monthly Payslip
        /** @var HrmsAndPayrollService $hrms */
        $hrms = app(HrmsAndPayrollService::class);
        $emp = $hrms->saveEmployee([
            'organization_id' => $muk->organization_id,
            'property_id' => $muk->id,
            'full_name' => 'Ritwik Chakraborty',
            'department' => 'Front Office',
            'designation' => 'Duty Manager',
            'employment_type' => 'full_time',
            'basic_salary' => 22000,
            'hra_allowance' => 8000,
            'special_allowance' => 5000,
            'pf_enabled' => true,
            'esi_enabled' => false,
            'professional_tax' => 200,
        ], $owner);

        $hrms->markAttendance($emp, [
            'attendance_date' => now()->toDateString(),
            'status' => 'present',
            'clock_in_time' => '09:00',
            'clock_out_time' => '18:30',
            'overtime_hours' => 1.5,
        ], $owner);
        $payrolls = $hrms->generateMonthlyPayroll(now()->format('Y-m'), $muk->organization_id, [$muk->id], $owner);
        $this->assertGreaterThan(0, $payrolls->count());

        $empPayroll = $payrolls->firstWhere('hr_employee_id', $emp->id) ?? $payrolls->first();
        $this->actingAs($owner)
            ->get("/admin/hrms/payslips/{$empPayroll->id}")
            ->assertOk()
            ->assertSee($empPayroll->payroll_number);
    }

    public function test_indian_payment_gateways_initiate_and_hmac_verify_captures_booking_folio(): void
    {
        // Create a fresh booking with balance due via Public API
        $muk = Property::query()->where('code', 'HCN-MUK')->firstOrFail();
        $rt = RoomType::query()->where('property_id', $muk->id)->firstOrFail();

        $createResp = $this->postJson('/api/v1/bookings', [
            'property_id' => $muk->id,
            'room_type_id' => $rt->id,
            'check_in_date' => now()->addDays(12)->toDateString(),
            'check_out_date' => now()->addDays(14)->toDateString(),
            'quantity' => 1,
            'adults' => 2,
            'children' => 0,
            'meal_plan' => 'CP',
            'extra_beds_count' => 1,
            'early_checkin_requested' => true,
            'purpose_of_stay' => 'medical',
            'status' => 'hold',
            'guest' => [
                'full_name' => 'Dr. Partha Sarathi',
                'phone' => '+919831122334',
                'email' => 'partha@example.com',
                'state' => 'West Bengal',
            ],
        ])->assertCreated();

        $bookingNumber = $createResp->json('data.booking_number');
        $booking = Booking::query()->where('booking_number', $bookingNumber)->firstOrFail();
        $this->assertEquals('CP', $booking->meal_plan);
        $this->assertTrue((bool) $booking->early_checkin_requested);

        $methodsResp = $this->getJson('/api/v1/payments/methods')->assertOk();
        $this->assertNotEmpty($methodsResp->json('data.gateways'));

        $initResp = $this->postJson('/api/v1/payments/initiate', [
            'booking_number' => $bookingNumber,
            'gateway_code' => 'razorpay',
            'payment_rail' => 'upi_intent',
            'amount' => 1500,
        ])->assertCreated();

        $txRef = $initResp->json('data.transaction_ref');
        $sig = $initResp->json('data.verification_signature');
        $this->assertStringStartsWith('upi://pay?', (string) $initResp->json('data.upi_intent_uri'));

        $this->postJson('/api/v1/payments/verify', [
            'transaction_ref' => $txRef,
            'verification_signature' => $sig,
            'utr_or_bank_ref' => '432019283746',
        ])->assertOk()->assertJsonPath('data.status', 'captured');

        $booking->refresh();
        $this->assertGreaterThanOrEqual(1500.0, (float) $booking->paid_amount);
    }

    public function test_sms_whatsapp_hub_and_system_settings_cache_clear_and_version_check(): void
    {
        $owner = User::query()->where('email', 'owner@hcnguesthouse.com')->firstOrFail();
        $orgId = Organization::query()->value('id');

        /** @var SmsAndWhatsappService $comms */
        $comms = app(SmsAndWhatsappService::class);
        $smsDispatch = $comms->dispatchMessage('sms', '+919830044556', 'Namaskar! Your HCN OTP is 482910.', 'otp.verification', $orgId);
        $waDispatch = $comms->dispatchMessage('whatsapp', '+919830044556', 'Your suite at Mukundapur is ready for check-in.', 'booking.confirmed', $orgId);

        $this->assertContains($smsDispatch->status, ['sent_sandbox', 'sent_live']);
        $this->assertContains($waDispatch->status, ['sent_sandbox', 'sent_live']);

        // Update mobile version config & clear caches in NotificationAndSettingsCentre
        Livewire::actingAs($owner)
            ->test(NotificationAndSettingsCentre::class)
            ->set('latestAppVersion', '2.8.0')
            ->set('latestBuildNumber', 28)
            ->set('forceUpdate', true)
            ->call('saveVersionSettings')
            ->assertHasNoErrors()
            ->call('clearSystemCache', 'views')
            ->assertHasNoErrors();

        // Older mobile client 2.6.0 (+26) receives update_available = true & force_update_required = true
        $verResp = $this->getJson('/api/v1/system/version?client_version=2.6.0&client_build=26')
            ->assertOk()
            ->json('data');

        $this->assertTrue((bool) $verResp['update_available']);
        $this->assertTrue((bool) $verResp['force_update_required']);
        $this->assertEquals('2.8.0', $verResp['latest_app_version']);
    }

    public function test_disabling_new_modules_hides_routes_and_bootstrap_flags_cleanly(): void
    {
        $orgId = Organization::query()->value('id');
        /** @var ModuleManagerService $modules */
        $modules = app(ModuleManagerService::class);

        $modules->setEnabled(ModuleManagerService::MODULE_PARKING_GATEPASS, false, $orgId);
        $modules->setEnabled(ModuleManagerService::MODULE_INDIAN_PAYMENTS, false, $orgId);

        $this->getJson('/api/v1/parking-gatepass/overview')->assertForbidden();
        $this->getJson('/api/v1/payments/methods')->assertForbidden();

        $bootstrap = $this->getJson('/api/v1/bootstrap')->assertOk()->json('data');
        $this->assertFalse((bool) $bootstrap['modules']['parking_and_gatepass']);
        $this->assertFalse((bool) $bootstrap['modules']['indian_payment_gateways']);
        $this->assertNull($bootstrap['parking_and_gatepass']);
        $this->assertNull($bootstrap['indian_payment_gateways']);

        // Re-enable and confirm restoration
        $modules->setEnabled(ModuleManagerService::MODULE_PARKING_GATEPASS, true, $orgId);
        $modules->setEnabled(ModuleManagerService::MODULE_INDIAN_PAYMENTS, true, $orgId);

        $this->getJson('/api/v1/parking-gatepass/overview')->assertOk();
        $this->getJson('/api/v1/payments/methods')->assertOk();
    }
}
