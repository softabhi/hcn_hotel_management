<?php

namespace Database\Seeders;

use App\Enums\BookingChannel;
use App\Enums\BookingStatus;
use App\Enums\HousekeepingStatus;
use App\Enums\InventoryMode;
use App\Enums\PaymentMethod;
use App\Enums\PropertyType;
use App\Enums\RoleSlug;
use App\Enums\UnitStatus;
use App\Models\Amenity;
use App\Models\Bed;
use App\Models\Building;
use App\Models\CancellationPolicy;
use App\Models\Coupon;
use App\Models\Expense;
use App\Models\Floor;
use App\Models\Guest;
use App\Models\HousekeepingSupply;
use App\Models\HousekeepingTask;
use App\Models\IntegrationConfig;
use App\Models\NotificationRule;
use App\Models\NotificationTemplate;
use App\Models\Organization;
use App\Models\Permission;
use App\Models\Property;
use App\Models\RatePlan;
use App\Models\Review;
use App\Models\Role;
use App\Models\Room;
use App\Models\RoomType;
use App\Models\SeasonalRate;
use App\Models\TaxProfile;
use App\Models\User;
use App\Models\UserPropertyAssignment;
use App\Models\Vendor;
use App\Services\BookingService;
use App\Services\CmsContentService;
use App\Services\FolioAndBillingService;
use App\Services\GuestCrmService;
use App\Services\ModuleManagerService;
use App\Services\OperationsService;
use App\Services\SeoService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Modules\BulkEmailMarketing\Database\Seeders\BulkEmailMarketingSeeder;
use Modules\DiningAndActivities\Database\Seeders\DiningAndActivitiesSeeder;
use Modules\GoogleBusinessReviews\Database\Seeders\GoogleBusinessReviewsSeeder;
use Modules\HrmsAndPayroll\Database\Seeders\HrmsAndPayrollSeeder;
use Modules\IndianPaymentGateways\Database\Seeders\IndianPaymentGatewaysSeeder;
use Modules\ParkingAndGatepass\Database\Seeders\ParkingAndGatepassSeeder;
use Modules\SeoAndBlog\Database\Seeders\SeoAndBlogSeeder;
use Modules\SmsAndWhatsapp\Database\Seeders\SmsAndWhatsappSeeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $org = Organization::query()->create([
            'name' => 'HCN Guest House Pvt. Ltd.',
            'slug' => 'hcn-guest-house-pvt-ltd',
            'legal_name' => 'HCN Guest House Private Limited',
            'gstin' => '19AABCH1234F1Z5',
            'pan' => 'AABCH1234F',
            'primary_email' => 'concierge@hcnguesthouse.com',
            'primary_phone' => '+91 33 4001 8900',
            'whatsapp_number' => '+91 98300 40018',
            'headquarters_address' => '142 Mukundapur Main Road, EM Bypass, Kolkata, West Bengal 700099',
            'default_currency' => 'INR',
            'default_timezone' => 'Asia/Kolkata',
            'branding_json' => [
                'tagline' => 'Architectural Sanctuaries & Considered Stays across Kolkata',
                'primary_color' => '#141413',
                'accent_color' => '#B8925A',
            ],
        ]);

        $taxProfile = TaxProfile::query()->create([
            'organization_id' => $org->id,
            'name' => 'India Hospitality GST Slabs (SAC 996311)',
            'country' => 'India',
            'sac_hsn_code' => '996311',
            'is_inclusive' => false,
            'rules_json' => [
                'default_rate_percent' => 12,
                'slabs' => [
                    ['min_tariff' => 0, 'max_tariff' => 1000, 'rate_percent' => 0],
                    ['min_tariff' => 1000.01, 'max_tariff' => 7500, 'rate_percent' => 12],
                    ['min_tariff' => 7500.01, 'max_tariff' => null, 'rate_percent' => 18],
                ],
            ],
            'is_active' => true,
        ]);

        // Cancellation Policies
        $flexPolicy = CancellationPolicy::query()->create([
            'organization_id' => $org->id,
            'name' => 'Flexible 24-Hour Policy',
            'free_cancellation_hours' => 24,
            'penalty_type' => 'first_night',
            'penalty_value' => 100,
            'description' => 'Complimentary cancellation up to 24 hours prior to 13:00 check-in; first night tariff charged thereafter.',
            'is_default' => true,
        ]);

        $nonRefPolicy = CancellationPolicy::query()->create([
            'organization_id' => $org->id,
            'name' => 'Saver Advance Non-Refundable',
            'free_cancellation_hours' => 0,
            'penalty_type' => 'non_refundable',
            'penalty_value' => 100,
            'description' => 'Special direct tariff with zero cancellation refund once confirmed.',
            'is_default' => false,
        ]);

        // Amenities
        $amenityCatalog = [
            ['High-Speed Fiber Wi-Fi', 'wifi', 'connectivity'],
            ['Climate-Controlled AC', 'ac', 'comfort'],
            ['Bengali & Continental Breakfast', 'breakfast', 'dining'],
            ['Ergonomic Workstation', 'workspace', 'business'],
            ['In-House Express Laundry', 'laundry', 'services'],
            ['Individual RFID Smart Locker', 'locker', 'security'],
            ['24x7 Caretaker & Kitchenette', 'kitchen', 'dining'],
            ['CCTV & Keycard Access', 'cctv', 'security'],
            ['Wheelchair & Lift Access', 'lift', 'accessibility'],
            ['Private Landscaped Veranda', 'veranda', 'comfort'],
        ];
        $amenities = collect();
        foreach ($amenityCatalog as [$name, $slug, $category]) {
            $amenities->put($slug, Amenity::query()->create([
                'organization_id' => $org->id,
                'name' => $name,
                'slug' => $slug,
                'category' => $category,
                'icon' => $slug,
            ]));
        }

        // Permissions & Roles
        $permissionMap = [
            'properties' => ['properties.view', 'properties.create', 'properties.manage'],
            'staff' => ['staff.view', 'staff.manage'],
            'inventory' => ['inventory.view', 'inventory.manage', 'inventory.override_dirty'],
            'rates' => ['rates.view', 'rates.manage'],
            'bookings' => ['bookings.view', 'bookings.create', 'bookings.modify', 'bookings.cancel', 'bookings.transfer'],
            'frontdesk' => ['frontdesk.checkin', 'frontdesk.checkout'],
            'crm' => ['crm.view', 'crm.manage', 'crm.documents'],
            'finance' => ['finance.view', 'finance.collect', 'finance.refund', 'finance.expenses', 'finance.cash_shift'],
            'ops' => ['ops.view', 'ops.housekeeping', 'ops.maintenance'],
            'dining' => ['dining.kot', 'dining.pos', 'dining.manage'],
            'security' => ['security.gatepass'],
            'notifications' => ['notifications.view', 'notifications.manage', 'marketing.bulk_email'],
            'governance' => ['reports.view', 'audit.view', 'cms.manage', 'seo.manage'],
        ];

        $permissionsBySlug = [];
        foreach ($permissionMap as $module => $slugs) {
            foreach ($slugs as $slug) {
                $permissionsBySlug[$slug] = Permission::query()->create([
                    'slug' => $slug,
                    'module' => $module,
                    'name' => ucwords(str_replace(['.', '_'], ' ', $slug)),
                ]);
            }
        }

        $rolePermissions = [
            RoleSlug::SuperAdmin->value => array_keys($permissionsBySlug),
            RoleSlug::OrgAdmin->value => array_keys($permissionsBySlug),
            RoleSlug::PropertyManager->value => [
                'properties.view', 'properties.manage', 'staff.view', 'staff.manage',
                'inventory.view', 'inventory.manage', 'inventory.override_dirty',
                'rates.view', 'rates.manage',
                'bookings.view', 'bookings.create', 'bookings.modify', 'bookings.cancel', 'bookings.transfer',
                'frontdesk.checkin', 'frontdesk.checkout',
                'crm.view', 'crm.manage', 'crm.documents',
                'finance.view', 'finance.collect', 'finance.refund', 'finance.expenses', 'finance.cash_shift',
                'ops.view', 'ops.housekeeping', 'ops.maintenance',
                'dining.kot', 'dining.pos', 'dining.manage', 'security.gatepass',
                'notifications.view', 'notifications.manage', 'reports.view', 'audit.view', 'cms.manage', 'seo.manage',
            ],
            RoleSlug::FrontDesk->value => [
                'properties.view', 'inventory.view', 'rates.view',
                'bookings.view', 'bookings.create', 'bookings.modify', 'bookings.cancel', 'bookings.transfer',
                'frontdesk.checkin', 'frontdesk.checkout',
                'crm.view', 'crm.manage', 'crm.documents',
                'finance.view', 'finance.collect', 'finance.cash_shift',
                'ops.view', 'dining.pos', 'security.gatepass',
            ],
            RoleSlug::ReservationsAgent->value => [
                'properties.view', 'inventory.view', 'rates.view',
                'bookings.view', 'bookings.create', 'bookings.modify', 'bookings.cancel', 'bookings.transfer',
                'crm.view', 'crm.manage', 'notifications.view',
            ],
            RoleSlug::Housekeeping->value => [
                'inventory.view', 'ops.view', 'ops.housekeeping',
            ],
            RoleSlug::Accountant->value => [
                'properties.view', 'bookings.view', 'rates.view',
                'finance.view', 'finance.collect', 'finance.refund', 'finance.expenses', 'finance.cash_shift',
                'reports.view', 'audit.view',
            ],
            RoleSlug::Maintenance->value => [
                'inventory.view', 'ops.view', 'ops.maintenance',
            ],
            RoleSlug::Auditor->value => [
                'properties.view', 'inventory.view', 'bookings.view', 'rates.view',
                'crm.view', 'finance.view', 'ops.view', 'reports.view', 'audit.view',
            ],
            RoleSlug::KitchenChef->value => [
                'properties.view', 'dining.kot',
            ],
            RoleSlug::ServiceSteward->value => [
                'properties.view', 'dining.pos',
            ],
            RoleSlug::SecurityGuard->value => [
                'properties.view', 'security.gatepass',
            ],
            RoleSlug::SeoMarketer->value => [
                'properties.view', 'seo.manage', 'marketing.bulk_email',
            ],
        ];

        $rolesBySlug = [];
        foreach (RoleSlug::cases() as $roleCase) {
            $role = Role::query()->create([
                'slug' => $roleCase->value,
                'name' => $roleCase->label(),
                'description' => "{$roleCase->label()} permission group",
                'is_global_scope' => $roleCase->isGlobalScope(),
            ]);
            $permIds = collect($rolePermissions[$roleCase->value] ?? [])->map(fn (string $s) => $permissionsBySlug[$s]->id);
            $role->permissions()->sync($permIds);
            $rolesBySlug[$roleCase->value] = $role;
        }

        // 3 Properties in Kolkata
        $mukundapur = Property::query()->create([
            'organization_id' => $org->id,
            'tax_profile_id' => $taxProfile->id,
            'code' => 'HCN-MUK',
            'slug' => 'hcn-guest-house-mukundapur',
            'name' => 'HCN Guest House Mukundapur',
            'legal_entity_name' => 'HCN Guest House Pvt. Ltd.',
            'type' => PropertyType::GuestHouse,
            'inventory_mode' => InventoryMode::Room,
            'status' => 'active',
            'tagline' => 'Quiet sun-washed rooms steps from Medica & Rabindranath Tagore hospitals.',
            'short_summary' => 'Designed for restorative long stays, visiting families, and medical specialists near EM Bypass with lift access and 24x7 home-style kitchen service.',
            'description' => 'Located in tranquil Mukundapur along the EM Bypass corridor, our flagship guest house blends warm teak woodwork, hospital-grade sanitization, reliable high-speed Wi-Fi, and empathetic desk hospitality.',
            'hero_image' => '/images/hospitality/mukundapur-suite.svg',
            'gallery_json' => ['/images/hospitality/mukundapur-suite.svg', '/images/hospitality/courtyard-dining.svg', '/images/hospitality/wellness-veranda.svg'],
            'address_line_1' => '142 Mukundapur Main Road, Near Medica Superspecialty',
            'area' => 'Mukundapur, EM Bypass',
            'city' => 'Kolkata',
            'state' => 'West Bengal',
            'postal_code' => '700099',
            'latitude' => 22.4958,
            'longitude' => 88.4024,
            'gstin' => '19AABCH1234F1Z5',
            'place_of_supply' => 'West Bengal (19)',
            'contact_phone' => '+91 98300 40018',
            'contact_email' => 'mukundapur@hcnguesthouse.com',
            'whatsapp_number' => '+91 98300 40018',
            'check_in_time' => '13:00',
            'check_out_time' => '11:00',
            'hold_expiry_minutes' => 30,
            'is_featured' => true,
            'landmarks_json' => [
                ['name' => 'Medica Superspecialty Hospital', 'distance' => '3 min walk (280m)'],
                ['name' => 'RN Tagore Intl Institute (NH)', 'distance' => '4 min drive (650m)'],
                ['name' => 'Kavi Subhash Metro Station', 'distance' => '12 min drive'],
            ],
            'faqs_json' => [
                ['q' => 'Do you provide elevator access for elderly or post-surgery guests?', 'a' => 'Yes, every floor at HCN Mukundapur has full lift and ramp accessibility.'],
                ['q' => 'Can home-style khichdi or low-oil meals be requested?', 'a' => 'Yes, our caretaker kitchen prepares custom hygienic meals on prior request.'],
            ],
        ]);
        $mukundapur->amenities()->sync([$amenities['wifi']->id, $amenities['ac']->id, $amenities['breakfast']->id, $amenities['lift']->id, $amenities['kitchen']->id, $amenities['cctv']->id]);

        $saltLake = Property::query()->create([
            'organization_id' => $org->id,
            'tax_profile_id' => $taxProfile->id,
            'code' => 'HCN-SLK',
            'slug' => 'hcn-urban-pods-salt-lake',
            'name' => 'HCN Urban Pods & Suites Salt Lake',
            'legal_entity_name' => 'HCN Guest House Pvt. Ltd.',
            'type' => PropertyType::Hostel,
            'inventory_mode' => InventoryMode::Hybrid,
            'status' => 'active',
            'tagline' => 'Architectural bunk pods and acoustic studios built for Sector V founders & solo travelers.',
            'short_summary' => 'Privacy-curtained bunk pods with RFID lockers alongside private studio lofts, co-working lounge, and late-night coffee bar in Salt Lake.',
            'description' => 'Purpose-built hybrid hostel and executive studio residency in Sector V / Karunamoyee. Book individual mixed or women-only dormitory pods by bed or reserve private studio rooms for multi-week IT sprints.',
            'hero_image' => '/images/hospitality/saltlake-pods.svg',
            'gallery_json' => ['/images/hospitality/saltlake-pods.svg', '/images/hospitality/courtyard-dining.svg', '/images/hospitality/hero-sanctuary.svg'],
            'address_line_1' => 'Plot EP-GP Block, Near Sector V Metro & Karunamoyee',
            'area' => 'Salt Lake Sector V',
            'city' => 'Kolkata',
            'state' => 'West Bengal',
            'postal_code' => '700091',
            'latitude' => 22.5735,
            'longitude' => 88.4331,
            'gstin' => '19AABCH1234F1Z5',
            'place_of_supply' => 'West Bengal (19)',
            'contact_phone' => '+91 98300 55110',
            'contact_email' => 'saltlake@hcnguesthouse.com',
            'whatsapp_number' => '+91 98300 55110',
            'check_in_time' => '13:00',
            'check_out_time' => '11:00',
            'hold_expiry_minutes' => 30,
            'is_featured' => true,
            'landmarks_json' => [
                ['name' => 'Sector V IT Park & Webel More', 'distance' => '5 min walk'],
                ['name' => 'Salt Lake Stadium & Metro', 'distance' => '8 min drive'],
                ['name' => 'Netaji Subhas Airport (CCU)', 'distance' => '25 min drive'],
            ],
            'faqs_json' => [
                ['q' => 'Can I book a women-only pod guaranteed?', 'a' => 'Yes. Our Women-Only Sanctuary Pods enforce gender policy validation at bed selection and check-in.'],
                ['q' => 'Are lockers included for hostel bed guests?', 'a' => 'Every bed includes an oversized under-bunk RFID-locked luggage bay and reading lamp.'],
            ],
        ]);
        $saltLake->amenities()->sync([$amenities['wifi']->id, $amenities['ac']->id, $amenities['workspace']->id, $amenities['locker']->id, $amenities['laundry']->id, $amenities['cctv']->id]);

        $ballygunge = Property::query()->create([
            'organization_id' => $org->id,
            'tax_profile_id' => $taxProfile->id,
            'code' => 'HCN-BALLY',
            'slug' => 'hcn-heritage-residency-ballygunge',
            'name' => 'HCN Heritage Residency Ballygunge',
            'legal_entity_name' => 'HCN Guest House Pvt. Ltd.',
            'type' => PropertyType::Hotel,
            'inventory_mode' => InventoryMode::Room,
            'status' => 'active',
            'tagline' => 'Restored South Kolkata teak verandas, quiet botanical courtyards, and boutique suites.',
            'short_summary' => 'Boutique heritage rooms in leafy Ballygunge Place with private louver verandas, artisanal breakfast, and bespoke corporate concierge.',
            'description' => 'An intimate boutique hotel inside a thoughtfully restored South Kolkata townhouse. Ideal for executives, consular visitors, and discerning weekend travelers.',
            'hero_image' => '/images/hospitality/ballygunge-heritage.svg',
            'gallery_json' => ['/images/hospitality/ballygunge-heritage.svg', '/images/hospitality/wellness-veranda.svg', '/images/hospitality/courtyard-dining.svg'],
            'address_line_1' => '28B Ballygunge Place, Near Gariahat Crossing',
            'area' => 'Ballygunge Place',
            'city' => 'Kolkata',
            'state' => 'West Bengal',
            'postal_code' => '700019',
            'latitude' => 22.5237,
            'longitude' => 88.3652,
            'gstin' => '19AABCH1234F1Z5',
            'place_of_supply' => 'West Bengal (19)',
            'contact_phone' => '+91 98300 77220',
            'contact_email' => 'ballygunge@hcnguesthouse.com',
            'whatsapp_number' => '+91 98300 77220',
            'check_in_time' => '14:00',
            'check_out_time' => '11:30',
            'hold_expiry_minutes' => 45,
            'is_featured' => true,
            'landmarks_json' => [
                ['name' => 'Gariahat Market & Ballygunge Phari', 'distance' => '4 min walk'],
                ['name' => 'Park Street Cultural District', 'distance' => '14 min drive'],
                ['name' => 'Victoria Memorial & Maidan', 'distance' => '18 min drive'],
            ],
        ]);
        $ballygunge->amenities()->sync([$amenities['wifi']->id, $amenities['ac']->id, $amenities['breakfast']->id, $amenities['veranda']->id, $amenities['laundry']->id, $amenities['cctv']->id]);

        // Buildings & Floors + Physical Inventory (Rooms & Hostel Beds)
        $bMuk = Building::query()->create(['organization_id' => $org->id, 'property_id' => $mukundapur->id, 'name' => 'Main Residency Wing', 'code' => 'MUK-MAIN']);
        $fMuk1 = Floor::query()->create(['organization_id' => $org->id, 'property_id' => $mukundapur->id, 'building_id' => $bMuk->id, 'name' => 'First Floor', 'floor_number' => 1]);
        $fMuk2 = Floor::query()->create(['organization_id' => $org->id, 'property_id' => $mukundapur->id, 'building_id' => $bMuk->id, 'name' => 'Second Floor', 'floor_number' => 2]);

        $mukDeluxe = RoomType::query()->create([
            'organization_id' => $org->id,
            'property_id' => $mukundapur->id,
            'cancellation_policy_id' => $flexPolicy->id,
            'code' => 'DLX',
            'slug' => 'deluxe-courtyard-king',
            'name' => 'Deluxe Courtyard King',
            'inventory_unit' => 'room',
            'base_occupancy' => 2,
            'max_adults' => 2,
            'max_children' => 1,
            'max_occupancy' => 3,
            'bed_configuration' => '1 King Ortho Bed',
            'room_size_sqft' => '260 sq.ft',
            'view_type' => 'Sunlit Courtyard',
            'base_rate' => 3200,
            'weekend_rate' => 3600,
            'extra_adult_charge' => 650,
            'extra_bed_charge' => 750,
            'short_description' => 'Calm pastel walls, blackout curtains, orthopedic king bed, work desk, and step-free walk-in rain shower.',
            'images_json' => ['/images/hospitality/mukundapur-suite.svg', '/images/hospitality/courtyard-dining.svg'],
            'is_accessible' => true,
            'is_featured' => true,
        ]);
        $mukDeluxe->amenities()->sync([$amenities['wifi']->id, $amenities['ac']->id, $amenities['lift']->id, $amenities['workspace']->id]);

        $mukFamily = RoomType::query()->create([
            'organization_id' => $org->id,
            'property_id' => $mukundapur->id,
            'cancellation_policy_id' => $flexPolicy->id,
            'code' => 'FAM',
            'slug' => 'family-medical-comfort-suite',
            'name' => 'Family Medical Comfort Suite',
            'inventory_unit' => 'room',
            'base_occupancy' => 2,
            'max_adults' => 4,
            'max_children' => 2,
            'max_occupancy' => 5,
            'bed_configuration' => '1 Queen + 1 Medical Daybed',
            'room_size_sqft' => '380 sq.ft',
            'view_type' => 'Private Balcony',
            'base_rate' => 4400,
            'weekend_rate' => 4800,
            'extra_adult_charge' => 650,
            'extra_bed_charge' => 700,
            'short_description' => 'Extra-wide doorways, companion sleeper sofa, kitchenette counter, and kettle designed for extended family stays.',
            'images_json' => ['/images/hospitality/wellness-veranda.svg', '/images/hospitality/mukundapur-suite.svg'],
            'is_accessible' => true,
            'is_featured' => true,
        ]);

        foreach (['101', '102', '103', '104'] as $num) {
            Room::query()->create([
                'organization_id' => $org->id,
                'property_id' => $mukundapur->id,
                'building_id' => $bMuk->id,
                'floor_id' => $fMuk1->id,
                'room_type_id' => $mukDeluxe->id,
                'room_number' => $num,
                'operational_status' => UnitStatus::Available,
                'housekeeping_status' => HousekeepingStatus::Inspected,
                'is_accessible' => true,
            ]);
        }
        foreach (['201', '202', '203'] as $num) {
            Room::query()->create([
                'organization_id' => $org->id,
                'property_id' => $mukundapur->id,
                'building_id' => $bMuk->id,
                'floor_id' => $fMuk2->id,
                'room_type_id' => $mukFamily->id,
                'room_number' => $num,
                'operational_status' => UnitStatus::Available,
                'housekeeping_status' => HousekeepingStatus::Inspected,
                'is_accessible' => true,
            ]);
        }

        // Salt Lake Hostel Dorms + Studio Lofts
        $slMixedPod = RoomType::query()->create([
            'organization_id' => $org->id,
            'property_id' => $saltLake->id,
            'cancellation_policy_id' => $flexPolicy->id,
            'code' => 'POD-MX',
            'slug' => 'architectural-bunk-pod-mixed',
            'name' => 'Architectural Bunk Pod (Mixed Co-Living)',
            'inventory_unit' => 'bed',
            'dorm_gender_policy' => 'mixed',
            'base_occupancy' => 1,
            'max_adults' => 1,
            'max_children' => 0,
            'max_occupancy' => 1,
            'bed_configuration' => '1 Acoustic Capsule Bunk + RFID Locker',
            'room_size_sqft' => 'Pod 35 sq.ft + Lounge',
            'base_rate' => 850,
            'weekend_rate' => 950,
            'short_description' => 'Sound-baffled birchwood capsule pod with universal power, dimmable reading light, blackout blind, and smart locker.',
            'images_json' => ['/images/hospitality/saltlake-pods.svg', '/images/hospitality/courtyard-dining.svg'],
            'is_featured' => true,
        ]);

        $slFemalePod = RoomType::query()->create([
            'organization_id' => $org->id,
            'property_id' => $saltLake->id,
            'cancellation_policy_id' => $flexPolicy->id,
            'code' => 'POD-FM',
            'slug' => 'women-only-sanctuary-pod',
            'name' => 'Women-Only Sanctuary Pod',
            'inventory_unit' => 'bed',
            'dorm_gender_policy' => 'female_only',
            'base_occupancy' => 1,
            'max_adults' => 1,
            'max_children' => 0,
            'max_occupancy' => 1,
            'bed_configuration' => '1 Privacy Pod + En-Suite Vanity',
            'room_size_sqft' => 'Pod 38 sq.ft',
            'base_rate' => 900,
            'weekend_rate' => 990,
            'short_description' => 'Dedicated keycard-restricted female wing with vanity mirrors, hair dryers, and full locker bay.',
            'images_json' => ['/images/hospitality/saltlake-pods.svg'],
            'is_featured' => true,
        ]);

        $slStudio = RoomType::query()->create([
            'organization_id' => $org->id,
            'property_id' => $saltLake->id,
            'cancellation_policy_id' => $flexPolicy->id,
            'code' => 'STU',
            'slug' => 'executive-studio-loft',
            'name' => 'Executive Studio Loft',
            'inventory_unit' => 'room',
            'base_occupancy' => 2,
            'max_adults' => 2,
            'max_children' => 1,
            'max_occupancy' => 3,
            'bed_configuration' => '1 Queen + Dedicated Ergonomic Desk',
            'room_size_sqft' => '290 sq.ft',
            'base_rate' => 2900,
            'weekend_rate' => 3300,
            'short_description' => 'Private acoustic room ideal for Sector V consulting teams with dual-screen ready worktable.',
            'images_json' => ['/images/hospitality/mukundapur-suite.svg'],
            'is_featured' => true,
        ]);

        $dormMixedRoom = Room::query()->create([
            'organization_id' => $org->id,
            'property_id' => $saltLake->id,
            'room_type_id' => $slMixedPod->id,
            'room_number' => 'DORM-M1',
            'operational_status' => UnitStatus::Available,
            'housekeeping_status' => HousekeepingStatus::Inspected,
        ]);
        foreach (['M1-B1', 'M1-B2', 'M1-B3', 'M1-B4', 'M1-B5', 'M1-B6'] as $idx => $code) {
            Bed::query()->create([
                'organization_id' => $org->id,
                'property_id' => $saltLake->id,
                'room_id' => $dormMixedRoom->id,
                'bed_code' => $code,
                'bed_type' => $idx % 2 === 0 ? 'bunk_lower' : 'bunk_upper',
                'gender_restriction' => 'any',
                'operational_status' => UnitStatus::Available,
                'housekeeping_status' => HousekeepingStatus::Inspected,
            ]);
        }

        $dormFemaleRoom = Room::query()->create([
            'organization_id' => $org->id,
            'property_id' => $saltLake->id,
            'room_type_id' => $slFemalePod->id,
            'room_number' => 'DORM-F1',
            'operational_status' => UnitStatus::Available,
            'housekeeping_status' => HousekeepingStatus::Inspected,
        ]);
        foreach (['F1-B1', 'F1-B2', 'F1-B3', 'F1-B4'] as $idx => $code) {
            Bed::query()->create([
                'organization_id' => $org->id,
                'property_id' => $saltLake->id,
                'room_id' => $dormFemaleRoom->id,
                'bed_code' => $code,
                'bed_type' => $idx % 2 === 0 ? 'bunk_lower' : 'bunk_upper',
                'gender_restriction' => 'female',
                'operational_status' => UnitStatus::Available,
                'housekeeping_status' => HousekeepingStatus::Inspected,
            ]);
        }
        foreach (['S301', 'S302'] as $num) {
            Room::query()->create([
                'organization_id' => $org->id,
                'property_id' => $saltLake->id,
                'room_type_id' => $slStudio->id,
                'room_number' => $num,
                'operational_status' => UnitStatus::Available,
                'housekeeping_status' => HousekeepingStatus::Inspected,
            ]);
        }

        // Ballygunge Heritage Inventory
        $ballyKing = RoomType::query()->create([
            'organization_id' => $org->id,
            'property_id' => $ballygunge->id,
            'cancellation_policy_id' => $flexPolicy->id,
            'code' => 'HER-K',
            'slug' => 'heritage-teak-veranda-king',
            'name' => 'Heritage Teak Veranda King',
            'inventory_unit' => 'room',
            'base_occupancy' => 2,
            'max_adults' => 2,
            'max_children' => 1,
            'max_occupancy' => 3,
            'bed_configuration' => '1 Four-Poster Burma Teak King',
            'room_size_sqft' => '340 sq.ft',
            'view_type' => 'Tree-Lined Avenue & Veranda',
            'base_rate' => 5200,
            'weekend_rate' => 5800,
            'short_description' => 'High-ceiling heritage chamber with louvered French doors opening onto a shaded veranda.',
            'images_json' => ['/images/hospitality/ballygunge-heritage.svg', '/images/hospitality/wellness-veranda.svg'],
            'is_featured' => true,
        ]);

        $ballyPresidential = RoomType::query()->create([
            'organization_id' => $org->id,
            'property_id' => $ballygunge->id,
            'cancellation_policy_id' => $flexPolicy->id,
            'code' => 'PRES',
            'slug' => 'ballygunge-presidential-courtyard-suite',
            'name' => 'Ballygunge Presidential Courtyard Suite',
            'inventory_unit' => 'room',
            'base_occupancy' => 2,
            'max_adults' => 3,
            'max_children' => 2,
            'max_occupancy' => 4,
            'bed_configuration' => '1 King + Separate Parlor Lounge',
            'room_size_sqft' => '540 sq.ft',
            'view_type' => 'Private Jasmine Garden',
            'base_rate' => 8400,
            'weekend_rate' => 9200,
            'short_description' => 'Signature South Kolkata residence with parlor dining table, soaking tub, and private garden terrace.',
            'images_json' => ['/images/hospitality/hero-sanctuary.svg', '/images/hospitality/ballygunge-heritage.svg'],
            'is_featured' => true,
        ]);

        foreach (['B101', 'B102'] as $num) {
            Room::query()->create([
                'organization_id' => $org->id,
                'property_id' => $ballygunge->id,
                'room_type_id' => $ballyKing->id,
                'room_number' => $num,
                'operational_status' => UnitStatus::Available,
                'housekeeping_status' => HousekeepingStatus::Inspected,
            ]);
        }
        Room::query()->create([
            'organization_id' => $org->id,
            'property_id' => $ballygunge->id,
            'room_type_id' => $ballyPresidential->id,
            'room_number' => 'B201',
            'operational_status' => UnitStatus::Available,
            'housekeeping_status' => HousekeepingStatus::Inspected,
        ]);

        // Rate Plans & Seasonal Rates & Coupons
        $rpEp = RatePlan::query()->create([
            'organization_id' => $org->id,
            'property_id' => $mukundapur->id,
            'cancellation_policy_id' => $flexPolicy->id,
            'code' => 'EP',
            'name' => 'Room Only (Flexible)',
            'meal_plan' => 'room_only',
            'adjustment_type' => 'percentage',
            'adjustment_value' => 0,
            'deposit_percentage' => 25,
        ]);
        RatePlan::query()->create([
            'organization_id' => $org->id,
            'property_id' => $mukundapur->id,
            'cancellation_policy_id' => $flexPolicy->id,
            'code' => 'CP',
            'name' => 'Bed & Bengali Breakfast',
            'meal_plan' => 'cp',
            'adjustment_type' => 'fixed',
            'adjustment_value' => 450,
            'deposit_percentage' => 25,
        ]);
        RatePlan::query()->create([
            'organization_id' => $org->id,
            'property_id' => $saltLake->id,
            'cancellation_policy_id' => $flexPolicy->id,
            'code' => 'EP',
            'name' => 'Standard Bed / Studio Rate',
            'meal_plan' => 'room_only',
            'adjustment_type' => 'percentage',
            'adjustment_value' => 0,
            'deposit_percentage' => 25,
        ]);
        RatePlan::query()->create([
            'organization_id' => $org->id,
            'property_id' => $ballygunge->id,
            'cancellation_policy_id' => $flexPolicy->id,
            'code' => 'CP',
            'name' => 'Heritage Stay & Artisanal Breakfast',
            'meal_plan' => 'cp',
            'adjustment_type' => 'percentage',
            'adjustment_value' => 8,
            'deposit_percentage' => 30,
        ]);

        SeasonalRate::query()->create([
            'organization_id' => $org->id,
            'property_id' => $ballygunge->id,
            'name' => 'Winter Soiree Season',
            'start_date' => now()->addMonths(1)->startOfMonth()->toDateString(),
            'end_date' => now()->addMonths(1)->endOfMonth()->toDateString(),
            'override_type' => 'percentage',
            'override_value' => 12,
        ]);

        Coupon::query()->create([
            'organization_id' => $org->id,
            'code' => 'WELCOME10',
            'title' => 'Direct Website Welcome 10% Privilege',
            'discount_type' => 'percentage',
            'discount_value' => 10,
            'min_booking_amount' => 1500,
            'max_discount_amount' => 2000,
            'is_public' => true,
            'is_active' => true,
        ]);

        Coupon::query()->create([
            'organization_id' => $org->id,
            'property_id' => $mukundapur->id,
            'code' => 'KOLKATA500',
            'title' => 'Mukundapur Extended Stay ₹500 Off',
            'discount_type' => 'fixed',
            'discount_value' => 500,
            'min_booking_amount' => 3000,
            'is_public' => true,
            'is_active' => true,
        ]);

        // Users & Property Assignments
        $password = Hash::make('Password@123!');

        $owner = User::query()->create([
            'organization_id' => $org->id,
            'name' => 'Vikramaditya Sen (Owner)',
            'email' => 'owner@hcnguesthouse.com',
            'phone' => '+91 98300 10001',
            'normalized_phone' => '+919830010001',
            'email_verified_at' => now(),
            'password' => $password,
            'is_super_admin' => true,
            'is_active' => true,
            'api_token_hash' => hash('sha256', 'hcn-owner-dev-token'),
        ]);
        UserPropertyAssignment::query()->create([
            'organization_id' => $org->id,
            'user_id' => $owner->id,
            'property_id' => null,
            'role_id' => $rolesBySlug[RoleSlug::SuperAdmin->value]->id,
            'effective_from' => now()->toDateString(),
            'is_active' => true,
        ]);

        $staffBlueprints = [
            ['Ananya Roy', 'manager.mukundapur@hcnguesthouse.com', RoleSlug::PropertyManager, $mukundapur->id, 'hcn-muk-manager-token'],
            ['Rohan Dasgupta', 'manager.saltlake@hcnguesthouse.com', RoleSlug::PropertyManager, $saltLake->id, null],
            ['Devika Chatterjee', 'manager.ballygunge@hcnguesthouse.com', RoleSlug::PropertyManager, $ballygunge->id, null],
            ['Sayan Dutta', 'frontdesk.muk@hcnguesthouse.com', RoleSlug::FrontDesk, $mukundapur->id, null],
            ['Mousumi Halder', 'housekeeping.muk@hcnguesthouse.com', RoleSlug::Housekeeping, $mukundapur->id, null],
            ['Subhashis Banerjee', 'maintenance.slk@hcnguesthouse.com', RoleSlug::Maintenance, $saltLake->id, null],
            ['Chef Debashis Roy', 'kitchen.muk@hcnguesthouse.com', RoleSlug::KitchenChef, $mukundapur->id, null],
            ['Pritam Mondal (Steward)', 'steward.muk@hcnguesthouse.com', RoleSlug::ServiceSteward, $mukundapur->id, null],
            ['Bikash Sarkar (Gate Security)', 'guard.muk@hcnguesthouse.com', RoleSlug::SecurityGuard, $mukundapur->id, null],
            ['Rituparna Sen (SEO & Digital)', 'seo@hcnguesthouse.com', RoleSlug::SeoMarketer, null, null],
        ];

        $staffUsers = ['owner' => $owner];
        foreach ($staffBlueprints as [$name, $email, $roleSlug, $propId, $rawToken]) {
            $u = User::query()->create([
                'organization_id' => $org->id,
                'name' => $name,
                'email' => $email,
                'password' => $password,
                'is_active' => true,
                'current_property_id' => $propId,
                'api_token_hash' => $rawToken ? hash('sha256', $rawToken) : null,
            ]);
            UserPropertyAssignment::query()->create([
                'organization_id' => $org->id,
                'user_id' => $u->id,
                'property_id' => $propId,
                'role_id' => $rolesBySlug[$roleSlug->value]->id,
                'effective_from' => now()->toDateString(),
                'is_active' => true,
                'assigned_by' => $owner->id,
            ]);
            $staffUsers[$email] = $u;
        }

        // Accountant scoped to Mukundapur & Ballygunge (specifically excluded from Salt Lake)
        $financeUser = User::query()->create([
            'organization_id' => $org->id,
            'name' => 'Kaustav Ghosh (Finance)',
            'email' => 'finance@hcnguesthouse.com',
            'password' => $password,
            'is_active' => true,
            'current_property_id' => $mukundapur->id,
        ]);
        foreach ([$mukundapur->id, $ballygunge->id] as $pid) {
            UserPropertyAssignment::query()->create([
                'organization_id' => $org->id,
                'user_id' => $financeUser->id,
                'property_id' => $pid,
                'role_id' => $rolesBySlug[RoleSlug::Accountant->value]->id,
                'effective_from' => now()->toDateString(),
                'is_active' => true,
                'assigned_by' => $owner->id,
            ]);
        }

        // Auditor read-only across all 3 properties
        $auditorUser = User::query()->create([
            'organization_id' => $org->id,
            'name' => 'Meera Sen (Compliance Auditor)',
            'email' => 'auditor@hcnguesthouse.com',
            'password' => $password,
            'is_active' => true,
            'current_property_id' => $mukundapur->id,
        ]);
        foreach ([$mukundapur->id, $saltLake->id, $ballygunge->id] as $pid) {
            UserPropertyAssignment::query()->create([
                'organization_id' => $org->id,
                'user_id' => $auditorUser->id,
                'property_id' => $pid,
                'role_id' => $rolesBySlug[RoleSlug::Auditor->value]->id,
                'effective_from' => now()->toDateString(),
                'is_active' => true,
                'assigned_by' => $owner->id,
            ]);
        }

        // Notification Templates, Rules & Integrations
        $templates = [
            ['booking.enquiry_created', 'email', 'Enquiry Received Email', 'We received your stay enquiry #{{booking_number}} at {{property_name}}', 'Hello {{guest_name}}, thank you for enquiring at {{property_name}} for {{check_in}} to {{check_out}}.'],
            ['booking.enquiry_created', 'whatsapp', 'Enquiry WhatsApp Alert', null, 'HCN Hospitality: Enquiry {{booking_number}} received for {{guest_name}} at {{property_name}} ({{check_in}} -> {{check_out}}).'],
            ['booking.confirmed', 'email', 'Confirmed Booking Voucher', 'Confirmed Reservation {{booking_number}} — {{property_name}}', 'Namaskar {{guest_name}}, your reservation {{booking_number}} at {{property_name}} from {{check_in}} to {{check_out}} ({{amount}}) is CONFIRMED.'],
            ['booking.confirmed', 'whatsapp', 'Confirmed Booking WhatsApp', null, 'Namaskar {{guest_name}}! Your HCN stay {{booking_number}} at {{property_name}} ({{check_in}} to {{check_out}}) is CONFIRMED. Total: {{amount}}.'],
            ['payment.received', 'email', 'Payment Receipt Email', 'Payment Receipt for Booking {{booking_number}} — {{amount}}', 'Dear {{guest_name}}, we have received {{amount}} towards your reservation {{booking_number}} at {{property_name}}. Thank you!'],
            ['payment.received', 'whatsapp', 'Payment Receipt WhatsApp', null, 'Payment confirmed for {{booking_number}}: Received {{amount}}. Thank you for staying with HCN Hospitality!'],
            ['invoice.issued', 'email', 'Final GST Tax Invoice Email', 'GST Tax Invoice Ready for Booking {{booking_number}} — {{property_name}}', 'Dear {{guest_name}}, your official GST tax invoice for reservation {{booking_number}} ({{amount}}) at {{property_name}} has been issued.'],
            ['guest.checked_in', 'email', 'Check-In Welcome Email', 'Welcome to {{property_name}}, {{guest_name}}!', 'Warmest welcome to {{property_name}}! Your stay ({{booking_number}}) from {{check_in}} to {{check_out}} is now checked in. Reach our 24x7 desk anytime.'],
            ['guest.checked_in', 'whatsapp', 'Check-In Welcome WhatsApp', null, 'Welcome to {{property_name}}, {{guest_name}}! Enjoy your stay (Booking {{booking_number}}). Reply here anytime for desk assistance.'],
            ['guest.checked_out', 'email', 'Check-Out Thank You & Review Email', 'Thank You for Staying at {{property_name}}, {{guest_name}}', 'Dear {{guest_name}}, thank you for choosing {{property_name}} ({{booking_number}}). Safe travels and we hope to welcome you back soon!'],
            ['booking.cancelled', 'email', 'Reservation Cancellation Email', 'Cancellation Confirmation — {{booking_number}} at {{property_name}}', 'Dear {{guest_name}}, your reservation {{booking_number}} at {{property_name}} ({{check_in}} to {{check_out}}) has been cancelled as requested.'],
        ];
        foreach ($templates as [$eventKey, $channel, $name, $subject, $body]) {
            NotificationTemplate::query()->create([
                'organization_id' => $org->id,
                'event_key' => $eventKey,
                'channel' => $channel,
                'name' => $name,
                'subject' => $subject,
                'body' => $body,
                'is_active' => true,
            ]);
        }

        foreach (['booking.enquiry_created', 'booking.confirmed', 'payment.received', 'guest.checked_in'] as $ek) {
            NotificationRule::query()->create([
                'organization_id' => $org->id,
                'event_key' => $ek,
                'notify_guest_email' => true,
                'notify_guest_whatsapp' => true,
                'notify_property_team_email' => true,
                'notify_property_team_whatsapp' => true,
                'notify_owner_email' => false,
                'notify_owner_whatsapp' => $ek === 'booking.confirmed',
                'property_email_recipients' => 'concierge@hcnguesthouse.com',
                'property_whatsapp_recipients' => '+919830040018',
                'owner_whatsapp_recipients' => '+919830010001',
                'is_active' => true,
            ]);
        }

        foreach (['whatsapp_cloud', 'smtp', 'razorpay', 'stripe', 'google_maps'] as $provider) {
            IntegrationConfig::query()->create([
                'organization_id' => $org->id,
                'provider_key' => $provider,
                'mode' => 'sandbox',
                'is_enabled' => false,
                'settings_json' => ['status' => 'Sandbox test driver active'],
            ]);
        }

        // Vendors, Expenses, Supplies & Real Bookings + Invoices + Payments + Ops
        $vendor = Vendor::query()->create([
            'organization_id' => $org->id,
            'property_id' => $mukundapur->id,
            'name' => 'Bengal Pure Linen & Laundry Co.',
            'category' => 'laundry',
            'phone' => '+91 98311 22334',
        ]);
        Expense::query()->create([
            'organization_id' => $org->id,
            'property_id' => $mukundapur->id,
            'vendor_id' => $vendor->id,
            'category' => 'laundry',
            'title' => 'Monthly Steam Press & Hospital Linen Cycle',
            'amount' => 14500,
            'expense_date' => now()->subDays(2)->toDateString(),
            'payment_method' => 'bank_transfer',
            'approval_status' => 'approved',
            'recorded_by_user_id' => $financeUser->id,
            'approved_by_user_id' => $owner->id,
        ]);

        HousekeepingSupply::query()->create([
            'organization_id' => $org->id,
            'property_id' => $mukundapur->id,
            'item_name' => '250TC Egyptian Cotton Sheets',
            'unit' => 'sets',
            'quantity_on_hand' => 42,
            'reorder_level' => 15,
        ]);
        HousekeepingSupply::query()->create([
            'organization_id' => $org->id,
            'property_id' => $saltLake->id,
            'item_name' => 'RFID Smart Locker Keyfobs',
            'unit' => 'pcs',
            'quantity_on_hand' => 18,
            'reorder_level' => 10,
        ]);

        /** @var BookingService $bookingService */
        $bookingService = app(BookingService::class);
        /** @var FolioAndBillingService $billingService */
        $billingService = app(FolioAndBillingService::class);
        /** @var GuestCrmService $crmService */
        $crmService = app(GuestCrmService::class);
        /** @var OperationsService $opsService */
        $opsService = app(OperationsService::class);

        // Live Booking 1: Checked-in today at Mukundapur with advance payment & GST Invoice
        $b1 = $bookingService->createBooking([
            'property_id' => $mukundapur->id,
            'room_type_id' => $mukDeluxe->id,
            'rate_plan_id' => $rpEp->id,
            'check_in_date' => now()->toDateString(),
            'check_out_date' => now()->addDays(3)->toDateString(),
            'quantity' => 1,
            'adults' => 2,
            'channel' => BookingChannel::PublicWebsite->value,
            'status' => BookingStatus::Confirmed->value,
            'guest' => [
                'full_name' => 'Dr. Indranil Mukherjee',
                'phone' => '+919830199001',
                'email' => 'indranil.m@example.com',
                'state' => 'West Bengal',
                'city' => 'Kolkata',
            ],
        ], $staffUsers['manager.mukundapur@hcnguesthouse.com']);
        $billingService->recordPayment($b1, 5000, PaymentMethod::Upi, $staffUsers['frontdesk.muk@hcnguesthouse.com'], true, 'UPI-99881122');
        $crmService->checkIn($b1, $staffUsers['frontdesk.muk@hcnguesthouse.com']);
        $billingService->issueInvoice($b1, 'tax_invoice', $financeUser);

        // Live Booking 2: Hostel Bed booking at Salt Lake Pods
        $b2 = $bookingService->createBooking([
            'property_id' => $saltLake->id,
            'room_type_id' => $slMixedPod->id,
            'check_in_date' => now()->toDateString(),
            'check_out_date' => now()->addDays(4)->toDateString(),
            'quantity' => 1,
            'adults' => 1,
            'channel' => BookingChannel::PublicWebsite->value,
            'status' => BookingStatus::Confirmed->value,
            'guest' => [
                'full_name' => 'Kabir Sengupta',
                'phone' => '+919903155443',
                'email' => 'kabir.dev@example.com',
                'state' => 'Maharashtra',
                'city' => 'Pune',
            ],
        ], $staffUsers['manager.saltlake@hcnguesthouse.com']);
        $billingService->recordPayment($b2, 1000, PaymentMethod::PaymentGateway, null, true, 'SBX-PAY-1002');

        // Booking 3: Ballygunge Heritage Presidential arrival tomorrow + Open HK task & Duplicate Guest demo
        $bookingService->createBooking([
            'property_id' => $ballygunge->id,
            'room_type_id' => $ballyPresidential->id,
            'check_in_date' => now()->addDay()->toDateString(),
            'check_out_date' => now()->addDays(3)->toDateString(),
            'quantity' => 1,
            'adults' => 2,
            'channel' => BookingChannel::StaffDesk->value,
            'status' => BookingStatus::Confirmed->value,
            'guest' => [
                'full_name' => 'Arpita Basu',
                'phone' => '+919830511229',
                'email' => 'arpita.basu@example.com',
                'state' => 'West Bengal',
            ],
        ], $staffUsers['manager.ballygunge@hcnguesthouse.com']);

        // Create deliberate duplicate guest record to demonstrate one-click Guest CRM duplicate merge
        Guest::query()->create([
            'organization_id' => $org->id,
            'primary_property_id' => $ballygunge->id,
            'full_name' => 'Dr Indranil Mukherjee (Alternate)',
            'phone' => '09830199001',
            'normalized_phone' => '+919830199001',
            'email' => 'indranil.alt@example.com',
            'normalized_email' => 'indranil.alt@example.com',
            'city' => 'Kolkata',
            'state' => 'West Bengal',
        ]);

        // Sample Housekeeping task & Maintenance ticket
        $mukRoom104 = Room::query()->where('property_id', $mukundapur->id)->where('room_number', '104')->first();
        if ($mukRoom104) {
            $mukRoom104->update(['housekeeping_status' => HousekeepingStatus::Dirty]);
            HousekeepingTask::query()->create([
                'organization_id' => $org->id,
                'property_id' => $mukundapur->id,
                'room_id' => $mukRoom104->id,
                'task_type' => 'deep_clean',
                'priority' => 'high',
                'status' => 'pending',
                'assigned_to_user_id' => $staffUsers['housekeeping.muk@hcnguesthouse.com']->id,
                'notes' => 'Scheduled linen refresh and HEPA sanitization',
            ]);
        }

        $opsService->createMaintenanceTicket($saltLake, [
            'room_id' => $dormMixedRoom->id,
            'category' => 'wifi',
            'severity' => 'medium',
            'title' => 'Secondary Mesh AP Firmware Inspection',
            'description' => 'Routine Wi-Fi 6 band steering tune-up in Sector V co-working wing.',
            'blocks_inventory' => false,
        ], $staffUsers['maintenance.slk@hcnguesthouse.com']);

        // Verified Guest Reviews
        Review::query()->create([
            'organization_id' => $org->id,
            'property_id' => $mukundapur->id,
            'reviewer_name' => 'Sourav Bhattacharyya',
            'reviewer_origin' => 'Siliguri',
            'rating' => 5,
            'title' => 'Invaluable warmth during our hospital visit',
            'comment' => 'The lift access, quiet corridors, and home-cooked dinners at midnight made all the difference for our family.',
            'stay_category' => 'Family Medical Stay',
            'is_verified' => true,
            'is_published' => true,
        ]);
        Review::query()->create([
            'organization_id' => $org->id,
            'property_id' => $saltLake->id,
            'reviewer_name' => 'Riya Verma',
            'reviewer_origin' => 'Bengaluru',
            'rating' => 5,
            'title' => 'Safest & sleekest pods in Salt Lake Sector V',
            'comment' => 'Women-only pod wing feels like a boutique capsule hotel. Gigabit Wi-Fi held flawless video calls all week.',
            'stay_category' => 'Solo Tech Traveler',
            'is_verified' => true,
            'is_published' => true,
        ]);
        Review::query()->create([
            'organization_id' => $org->id,
            'property_id' => $ballygunge->id,
            'reviewer_name' => 'Jonathan Mehta',
            'reviewer_origin' => 'Mumbai',
            'rating' => 5,
            'title' => 'True South Kolkata grace',
            'comment' => 'Waking up on the teak veranda with freshly brewed Darjeeling first flush felt restorative and timeless.',
            'stay_category' => 'Executive Residency',
            'is_verified' => true,
            'is_published' => true,
        ]);

        // Populate property-level SEO metadata blocks & seed Website CMS + Technical SEO engine
        $mukundapur->update([
            'seo_metadata_json' => [
                'meta_title' => 'HCN Guest House Mukundapur | Suites Near Medica & RN Tagore Kolkata',
                'meta_description' => 'Quiet elevator-equipped family & medical suites 280m from Medica Superspecialty Hospital in Mukundapur EM Bypass Kolkata. Instant booking & GST invoices.',
                'meta_keywords' => 'HCN Guest House Mukundapur, hotel near Medica hospital Kolkata, RN Tagore patient guest house',
                'focus_keyword' => 'Guest House Mukundapur',
                'og_image' => '/images/hospitality/mukundapur-suite.svg',
                'robots' => 'index, follow',
                'include_in_sitemap' => true,
            ],
        ]);
        $saltLake->update([
            'seo_metadata_json' => [
                'meta_title' => 'HCN Urban Pods Salt Lake Sector V | Capsule Hostel & Studios Kolkata',
                'meta_description' => 'Book acoustic hostel bunk pods, Women-Only Sanctuary dorms, and private IT studio lofts in Salt Lake Sector V Kolkata with 300 Mbps fiber & RFID lockers.',
                'meta_keywords' => 'Salt Lake Sector V hostel, capsule pods Kolkata, women only hostel Salt Lake',
                'focus_keyword' => 'Salt Lake hostel pods',
                'og_image' => '/images/hospitality/saltlake-pods.svg',
                'robots' => 'index, follow',
                'include_in_sitemap' => true,
            ],
        ]);
        $ballygunge->update([
            'seo_metadata_json' => [
                'meta_title' => 'HCN Heritage Residency Ballygunge | Boutique South Kolkata Hotel',
                'meta_description' => 'Restored teak veranda suites & courtyard heritage stays in Ballygunge Place South Kolkata near Gariahat and Park Street.',
                'meta_keywords' => 'Ballygunge boutique hotel, heritage residency Kolkata, South Kolkata executive stay',
                'focus_keyword' => 'Ballygunge boutique hotel',
                'og_image' => '/images/hospitality/ballygunge-heritage.svg',
                'robots' => 'index, follow',
                'include_in_sitemap' => true,
            ],
        ]);

        app(CmsContentService::class)->seedDefaultsForOrganization($org->id);
        app(SeoService::class)->seedDefaultSeoPages($org->id);

        // Seed Verified Guest Customer Accounts (for Web Guest Portal & Flutter App)
        $indranilGuest = Guest::query()->where('normalized_email', 'indranil.m@example.com')->first();
        if ($indranilGuest) {
            User::query()->create([
                'organization_id' => $org->id,
                'account_type' => 'guest',
                'guest_id' => $indranilGuest->id,
                'name' => $indranilGuest->full_name,
                'email' => 'indranil.m@example.com',
                'phone' => '+91 98301 99001',
                'normalized_phone' => '+919830199001',
                'email_verified_at' => now(),
                'password' => $password,
                'is_super_admin' => false,
                'is_active' => true,
            ]);
        }

        $kabirGuest = Guest::query()->where('normalized_email', 'kabir.dev@example.com')->first();
        $kabirUser = null;
        if ($kabirGuest) {
            $kabirUser = User::query()->create([
                'organization_id' => $org->id,
                'account_type' => 'guest',
                'guest_id' => $kabirGuest->id,
                'name' => $kabirGuest->full_name,
                'email' => 'kabir.dev@example.com',
                'phone' => '+91 99031 55443',
                'normalized_phone' => '+919903155443',
                'email_verified_at' => now(),
                'password' => $password,
                'is_super_admin' => false,
                'is_active' => true,
            ]);
        }

        // ---------------------------------------------------------------------
        // Modular Platform Add-Ons (All 6 Isolated Modules in Modules/*)
        // ---------------------------------------------------------------------
        /** @var ModuleManagerService $moduleManager */
        $moduleManager = app(ModuleManagerService::class);
        $moduleManager->installModule(ModuleManagerService::MODULE_DINING_ACTIVITIES, true, $org->id);
        $moduleManager->installModule(ModuleManagerService::MODULE_GOOGLE_REVIEWS, true, $org->id);
        $moduleManager->installModule(ModuleManagerService::MODULE_PARKING_GATEPASS, true, $org->id);
        $moduleManager->installModule(ModuleManagerService::MODULE_HRMS_PAYROLL, true, $org->id);
        $moduleManager->installModule(ModuleManagerService::MODULE_INDIAN_PAYMENTS, true, $org->id);
        $moduleManager->installModule(ModuleManagerService::MODULE_SMS_WHATSAPP, true, $org->id);
        $moduleManager->installModule(ModuleManagerService::MODULE_SEO_BLOG, true, $org->id);
        $moduleManager->installModule(ModuleManagerService::MODULE_BULK_EMAIL, true, $org->id);

        if (class_exists(DiningAndActivitiesSeeder::class)) {
            app(DiningAndActivitiesSeeder::class)->run($org->id, true);
        }

        if (class_exists(GoogleBusinessReviewsSeeder::class)) {
            app(GoogleBusinessReviewsSeeder::class)->run($org->id);
        }

        if (class_exists(ParkingAndGatepassSeeder::class)) {
            app(ParkingAndGatepassSeeder::class)->run($org->id);
        }

        if (class_exists(HrmsAndPayrollSeeder::class)) {
            app(HrmsAndPayrollSeeder::class)->run($org->id);
        }

        if (class_exists(IndianPaymentGatewaysSeeder::class)) {
            app(IndianPaymentGatewaysSeeder::class)->run($org->id);
        }

        if (class_exists(SmsAndWhatsappSeeder::class)) {
            app(SmsAndWhatsappSeeder::class)->run($org->id);
        }

        if (class_exists(SeoAndBlogSeeder::class)) {
            app(SeoAndBlogSeeder::class)->run();
        }

        if (class_exists(BulkEmailMarketingSeeder::class)) {
            app(BulkEmailMarketingSeeder::class)->run();
        }
    }
}
