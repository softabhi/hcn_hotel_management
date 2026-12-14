<?php

namespace Modules\DiningAndActivities\Database\Seeders;

use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Models\Organization;
use App\Models\Property;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Modules\DiningAndActivities\Models\PropertyActivity;
use Modules\DiningAndActivities\Models\RestaurantMenuCategory;
use Modules\DiningAndActivities\Models\RestaurantMenuItem;
use Modules\DiningAndActivities\Models\RestaurantOrder;
use Modules\DiningAndActivities\Models\RestaurantTable;
use Modules\DiningAndActivities\Services\DiningAndActivitiesService;

class DiningAndActivitiesSeeder extends Seeder
{
    public function run(?int $organizationId = null, bool $seedSampleTransactions = false): void
    {
        $org = $organizationId ? Organization::query()->find($organizationId) : Organization::query()->first();
        if (! $org) {
            return;
        }

        if (RestaurantMenuCategory::query()->where('organization_id', $org->id)->exists()) {
            $this->ensureEnhancedCatalogItems($org->id);

            return;
        }

        $props = Property::query()->where('organization_id', $org->id)->get()->keyBy('code');
        $mukundapur = $props->get('HCN-MUK') ?? $props->first();
        $saltLake = $props->get('HCN-SLK') ?? $mukundapur;
        $ballygunge = $props->get('HCN-BLY') ?? $mukundapur;

        $catHeritage = RestaurantMenuCategory::query()->create([
            'organization_id' => $org->id,
            'name' => 'Calcutta Heritage Kitchen',
            'slug' => 'calcutta-heritage-kitchen',
            'meal_period' => 'lunch_dinner',
            'sort_order' => 1,
            'is_active' => true,
        ]);
        $catPoolside = RestaurantMenuCategory::query()->create([
            'organization_id' => $org->id,
            'name' => 'Poolside Deck & Artisanal Coolers',
            'slug' => 'poolside-deck-coolers',
            'meal_period' => 'poolside_bar',
            'sort_order' => 2,
            'is_active' => true,
        ]);
        $catHostel = RestaurantMenuCategory::query()->create([
            'organization_id' => $org->id,
            'name' => 'Salt Lake Pod & Hostel Café',
            'slug' => 'hostel-pod-cafe',
            'meal_period' => 'hostel_cafe',
            'sort_order' => 3,
            'is_active' => true,
        ]);
        $catWellness = RestaurantMenuCategory::query()->create([
            'organization_id' => $org->id,
            'name' => '24×7 In-Room & Recovery Dining',
            'slug' => 'in-room-wellness',
            'meal_period' => 'all_day',
            'timing_label' => '24×7 Service',
            'sort_order' => 4,
            'is_active' => true,
        ]);
        $catBreads = RestaurantMenuCategory::query()->create([
            'organization_id' => $org->id,
            'name' => 'Indian Breads, Roti & Stuffed Tandoor',
            'slug' => 'indian-breads-roti-tandoor',
            'meal_period' => 'lunch_dinner',
            'timing_label' => '08:00 AM – 11:00 PM',
            'description' => 'Freshly hand-rolled Phulka, Tawa Roti, Desi Ghee Roti & stuffed parathas.',
            'sort_order' => 5,
            'is_active' => true,
        ]);

        $menuSeed = [
            [$catHeritage, null, 'HCN-FNB-01', 'Daab Chingri Tender Coconut Prawns', 'Slow-simmered jumbo prawns in green coconut shell with mustard kasundi', 'non_veg', 680, 25, false, true, true, true, 'Chef Signature'],
            [$catHeritage, null, 'HCN-FNB-02', 'Ballygunge Club Crumb-Fried Bhetki', 'Fresh Calcutta Beckti fillet with Bengali herb tartar & hand-cut fries', 'non_veg', 540, 20, false, true, true, true, 'Heritage Classic'],
            [$catHeritage, null, 'HCN-FNB-03', 'Basanti Pulao & Aloo Dum Platter', 'Saffron Gobindobhog pulao paired with smoky Kashmiri-spiced baby potatoes', 'veg', 420, 20, false, true, true, true, 'Pure Veg'],
            [$catHeritage, null, 'HCN-FNB-04', 'Kosha Mangsho & Luchi Basket', 'Six-hour caramelized Bengal mutton served with 4 puffy heritage luchis', 'non_veg', 640, 25, false, true, true, false, 'Must Try'],
            [$catPoolside, null, 'HCN-POL-01', 'Gondhoraj Lime & Mint Fizz Pitcher', 'Hand-pressed aromatic Bengal lime cooler with crushed ice — ideal poolside', 'vegan', 290, 10, false, true, true, true, 'Poolside Favorite'],
            [$catPoolside, null, 'HCN-POL-02', 'Mediterranean Mezze & Wood-Fired Flatbread', 'Smoked paprika hummus, falafel, olives & crisp zaatar lavash', 'veg', 410, 15, false, true, true, true, 'Light Bites'],
            [$catPoolside, null, 'HCN-POL-03', 'Chargrilled Lemongrass Chicken Skewers', 'High-protein herb skewers served with peanut-sesame glaze poolside', 'non_veg', 460, 18, false, true, true, false, 'Poolside Grill'],
            [$catHostel, $saltLake?->id, 'HCN-HST-01', 'Pod Power Millet & Paneer Tikka Bowl', 'Steamed quinoa-millet bowl, charred malai paneer & house tahini dressing', 'veg', 240, 12, true, true, true, true, 'Hostel Best Value'],
            [$catHostel, $saltLake?->id, 'HCN-HST-02', 'Sector V Artisanal Egg-Bhurji Brioche', 'Two-egg pepper bhurji melt with hashbrowns & cold-brew tumbler', 'egg', 210, 10, true, true, true, false, 'Breakfast Sprint'],
            [$catHostel, null, 'HCN-HST-03', 'Backpacker Bengali Homestyle Thali', 'Steamed rice, mushoor dal, aloo posto, veg curry & mishti doi cup', 'veg', 220, 15, true, true, true, true, 'Hostel Mess Meal'],
            [$catWellness, $mukundapur?->id, 'HCN-WEL-01', 'Light Healing Gobindobhog Khichuri Set', 'Digestible low-spice ghee khichuri with vegetable stew & roasted papad', 'veg', 260, 15, false, true, false, true, 'Hospital Recovery'],
            [$catWellness, null, 'HCN-WEL-02', 'First-Flush Darjeeling Tea & Sandesh Tray', 'Brewed Makaibari Silver Tips teapot with two fresh Nolen Gur sandesh', 'veg', 280, 10, false, true, true, true, 'All Day'],
        ];

        $createdMenuItems = [];
        foreach ($menuSeed as [$cat, $propId, $code, $name, $desc, $diet, $price, $prep, $hostelSp, $roomOk, $poolOk, $featured, $badge]) {
            $createdMenuItems[$code] = RestaurantMenuItem::query()->create([
                'organization_id' => $org->id,
                'property_id' => $propId,
                'category_id' => $cat->id,
                'code' => $code,
                'name' => $name,
                'slug' => Str::slug($name).'-'.strtolower($code),
                'description' => $desc,
                'image_url' => $hostelSp ? '/images/hospitality/saltlake-pods.svg' : '/images/hospitality/mukundapur-suite.svg',
                'dietary_type' => $diet,
                'price' => $price,
                'addons_json' => in_array($code, ['HCN-POL-02', 'HCN-HST-01', 'HCN-HST-02'], true)
                    ? [['name' => 'Extra Cheese', 'price' => 20], ['name' => 'Paneer Stuffing', 'price' => 35]]
                    : null,
                'tax_rate' => 5.00,
                'prep_minutes' => $prep,
                'is_hostel_special' => $hostelSp,
                'is_room_delivery_available' => $roomOk,
                'is_poolside_available' => $poolOk,
                'is_featured' => $featured,
                'is_available' => true,
                'badge_text' => $badge,
            ]);
        }

        $createdMenuItems['HCN-ROT-01'] = RestaurantMenuItem::query()->create([
            'organization_id' => $org->id,
            'category_id' => $catBreads->id,
            'code' => 'HCN-ROT-01',
            'name' => 'Artisanal Whole-Wheat Roti',
            'slug' => 'artisanal-whole-wheat-roti',
            'description' => 'Choose Tawa Roti, Butter Roti, or Desi Ghee Phulka — stone-ground sharbati wheat.',
            'image_url' => '/images/hospitality/ballygunge-heritage.svg',
            'dietary_type' => 'veg',
            'price' => 30,
            'variants_json' => [
                ['name' => 'Tawa Roti', 'price' => 30],
                ['name' => 'Butter Roti', 'price' => 40],
                ['name' => 'Desi Ghee Roti', 'price' => 50],
            ],
            'addons_json' => [
                ['name' => 'Extra Desi Ghee', 'price' => 15],
                ['name' => 'Roasted Papad', 'price' => 20],
            ],
            'tax_rate' => 5.00,
            'prep_minutes' => 8,
            'is_room_delivery_available' => true,
            'is_poolside_available' => false,
            'is_featured' => true,
            'is_available' => true,
            'badge_text' => 'Custom Variants',
        ]);

        $createdMenuItems['HCN-ROT-02'] = RestaurantMenuItem::query()->create([
            'organization_id' => $org->id,
            'category_id' => $catBreads->id,
            'code' => 'HCN-ROT-02',
            'name' => 'Stuffed Tandoori Paratha',
            'slug' => 'stuffed-tandoori-paratha',
            'description' => 'Clay-oven crisp paratha with your choice of stuffing, curd & house mango pickle.',
            'image_url' => '/images/hospitality/ballygunge-heritage.svg',
            'dietary_type' => 'veg',
            'price' => 110,
            'variants_json' => [
                ['name' => 'Aloo Pyaz Paratha', 'price' => 110],
                ['name' => 'Gobi Masala Paratha', 'price' => 125],
                ['name' => 'Malai Paneer Paratha', 'price' => 145],
            ],
            'addons_json' => [
                ['name' => 'Extra Cheese', 'price' => 20],
                ['name' => 'Extra Paneer Stuffing', 'price' => 35],
                ['name' => 'White Makkhan Dollop', 'price' => 25],
            ],
            'tax_rate' => 5.00,
            'prep_minutes' => 12,
            'is_hostel_special' => true,
            'is_room_delivery_available' => true,
            'is_poolside_available' => true,
            'is_featured' => true,
            'is_available' => true,
            'badge_text' => 'Stuffing + Cheese',
        ]);

        if (! $mukundapur) {
            return;
        }

        $tableSeed = [
            [$mukundapur, 'MUK-T01', 'Courtyard 2-Seater', 'courtyard_veranda', 2, 0],
            [$mukundapur, 'MUK-T02', 'Atrium Family Table', 'indoor_dining', 6, 0],
            [$mukundapur, 'MUK-POL-1', 'Poolside Cabana A', 'poolside_cabana', 4, 800],
            [$saltLake, 'SLK-CF-01', 'Sector V Co-Work Booth', 'hostel_commons', 4, 0],
            [$saltLake, 'SLK-RT-01', 'Rooftop Plunge Table 1', 'rooftop_terrace', 4, 500],
            [$ballygunge, 'BLY-VR-01', 'Teak Veranda Salon', 'courtyard_veranda', 4, 1000],
            [$ballygunge, 'BLY-IN-01', 'Marble Chandelier Six', 'indoor_dining', 6, 1500],
            [$ballygunge, 'BLY-PC-01', 'Azure Pool Cabana Lounge', 'poolside_cabana', 4, 1200],
        ];

        foreach ($tableSeed as [$prop, $code, $name, $zone, $cap, $minSpend]) {
            if (! $prop) {
                continue;
            }
            RestaurantTable::query()->create([
                'organization_id' => $org->id,
                'property_id' => $prop->id,
                'table_code' => $code,
                'name' => $name,
                'seating_zone' => $zone,
                'capacity' => $cap,
                'min_spend' => $minSpend,
                'is_active' => true,
            ]);
        }

        $activitiesSeed = [
            [
                'prop' => $ballygunge,
                'code' => 'ACT-BLY-POOL',
                'name' => 'Azure Courtyard Swimming Pool & Cabana Pass',
                'type' => 'swimming_pool',
                'zone' => 'Azure Courtyard Poolside Deck',
                'desc' => 'Temperature-balanced saltwater courtyard pool with Turkish towels, sun loungers & direct poolside restaurant ordering.',
                'hours' => '06:30 AM – 09:30 PM',
                'duration' => 90,
                'slots' => ['07:00 AM', '10:00 AM', '04:00 PM', '06:30 PM'],
                'capacity' => 14,
                'public_price' => 650,
                'guest_price' => 0,
            ],
            [
                'prop' => $mukundapur,
                'code' => 'ACT-MUK-POOL',
                'name' => 'Hydro-Wellness Swimming Pool & Lounger Slot',
                'type' => 'swimming_pool',
                'zone' => 'Mukundapur Poolside Loungers',
                'desc' => 'Calm heated lap pool & wellness deck curated for recovering families and resident guests, with herbal refreshments delivered poolside.',
                'hours' => '07:00 AM – 08:30 PM',
                'duration' => 90,
                'slots' => ['07:30 AM', '11:00 AM', '04:30 PM', '06:30 PM'],
                'capacity' => 12,
                'public_price' => 550,
                'guest_price' => 150,
            ],
            [
                'prop' => $saltLake,
                'code' => 'ACT-SLK-POOL',
                'name' => 'Sector V Rooftop Plunge Pool & Sunset Deck',
                'type' => 'swimming_pool',
                'zone' => 'Salt Lake Rooftop Poolside',
                'desc' => 'Panoramic rooftop plunge pool above Salt Lake Sector V with acoustic chill-out cabanas and barista bar service.',
                'hours' => '08:00 AM – 10:00 PM',
                'duration' => 90,
                'slots' => ['08:00 AM', '05:00 PM', '07:00 PM', '08:30 PM'],
                'capacity' => 16,
                'public_price' => 500,
                'guest_price' => 100,
            ],
            [
                'prop' => $ballygunge,
                'code' => 'ACT-BLY-SPA',
                'name' => 'Prana Ayurvedic Recovery Therapy (60 Min)',
                'type' => 'wellness_spa',
                'zone' => 'Prana Spa Relaxation Lounge',
                'desc' => 'Warm herbal Abhyanga massage & eucalyptus steam ritual inside our serene heritage wellness wing.',
                'hours' => '10:00 AM – 08:00 PM',
                'duration' => 60,
                'slots' => ['10:30 AM', '01:00 PM', '04:00 PM', '06:30 PM'],
                'capacity' => 4,
                'public_price' => 1800,
                'guest_price' => 1350,
            ],
            [
                'prop' => $saltLake,
                'code' => 'ACT-SLK-COWORK',
                'name' => 'Acoustic Co-Work Pod & Unlimited Espresso Pass',
                'type' => 'coworking_pass',
                'zone' => 'Sector V Co-Working Commons',
                'desc' => 'Full-day 1 Gbps fiber desk, soundproof call booth & bottomless pour-over coffee.',
                'hours' => '08:00 AM – 11:00 PM',
                'duration' => 480,
                'slots' => ['09:00 AM', '02:00 PM'],
                'capacity' => 20,
                'public_price' => 450,
                'guest_price' => 0,
            ],
        ];

        $createdActivities = [];
        foreach ($activitiesSeed as $act) {
            if (! $act['prop']) {
                continue;
            }
            $createdActivities[$act['code']] = PropertyActivity::query()->create([
                'organization_id' => $org->id,
                'property_id' => $act['prop']->id,
                'code' => $act['code'],
                'name' => $act['name'],
                'slug' => Str::slug($act['name']),
                'activity_type' => $act['type'],
                'zone_label' => $act['zone'],
                'description' => $act['desc'],
                'operating_hours' => $act['hours'],
                'duration_minutes' => $act['duration'],
                'slot_times_json' => $act['slots'],
                'capacity_per_slot' => $act['capacity'],
                'price_per_person' => $act['public_price'],
                'checked_in_guest_price' => $act['guest_price'],
                'tax_rate' => 18.00,
                'allows_food_delivery' => true,
                'is_featured' => true,
                'is_active' => true,
            ]);
        }

        if ($seedSampleTransactions && ! RestaurantOrder::query()->exists()) {
            /** @var DiningAndActivitiesService $diningService */
            $diningService = app(DiningAndActivitiesService::class);
            $checkedInMuk = Booking::query()
                ->where('property_id', $mukundapur->id)
                ->where('status', BookingStatus::CheckedIn->value)
                ->first();
            $staffMuk = User::query()->where('email', 'frontdesk.muk@hcnguesthouse.com')->first();

            if ($checkedInMuk) {
                $diningService->placeFoodOrder([
                    'property_id' => $mukundapur->id,
                    'stay_booking_id' => $checkedInMuk->id,
                    'order_type' => 'poolside_delivery',
                    'delivery_zone_code' => 'swimming_pool',
                    'delivery_location_label' => 'Mukundapur Poolside Loungers · #2',
                    'payment_mode' => 'post_to_folio',
                    'special_instructions' => 'Chilled extra lime slices on the side',
                    'items' => [
                        ['menu_item_id' => $createdMenuItems['HCN-POL-01']->id, 'quantity' => 2],
                        ['menu_item_id' => $createdMenuItems['HCN-WEL-02']->id, 'quantity' => 1],
                    ],
                ], $staffMuk);

                if (isset($createdActivities['ACT-MUK-POOL'])) {
                    $diningService->bookActivityPass([
                        'property_activity_id' => $createdActivities['ACT-MUK-POOL']->id,
                        'stay_booking_id' => $checkedInMuk->id,
                        'activity_date' => now()->toDateString(),
                        'time_slot' => '04:30 PM',
                        'participants' => 2,
                        'zone_spot_label' => 'Mukundapur Poolside Loungers · Cabana 2',
                        'payment_mode' => 'post_to_folio',
                    ], $staffMuk);
                }
            }

            if ($saltLake) {
                $slkStay = Booking::query()
                    ->where('property_id', $saltLake->id)
                    ->whereIn('status', [BookingStatus::CheckedIn->value, BookingStatus::Confirmed->value])
                    ->first();
                $kabirUser = User::query()->where('email', 'kabir.mehta@example.com')->first();

                if ($slkStay) {
                    $diningService->placeFoodOrder([
                        'property_id' => $saltLake->id,
                        'stay_booking_id' => $slkStay->id,
                        'order_type' => 'hostel_meal_prebook',
                        'delivery_zone_code' => 'hostel_pod',
                        'delivery_location_label' => 'Salt Lake Pod · Hostel Mess Dinner',
                        'payment_mode' => 'upi',
                        'items' => [
                            ['menu_item_id' => $createdMenuItems['HCN-HST-01']->id, 'quantity' => 1],
                            ['menu_item_id' => $createdMenuItems['HCN-HST-03']->id, 'quantity' => 1],
                        ],
                    ], $kabirUser);
                }
            }

            if ($ballygunge) {
                $diningService->createTableBooking([
                    'property_id' => $ballygunge->id,
                    'guest_name' => 'Arundhati Sen',
                    'guest_phone' => '+919830088112',
                    'guest_email' => 'arundhati.sen@example.com',
                    'reservation_date' => now()->addDay()->toDateString(),
                    'time_slot' => '20:00',
                    'party_size' => 4,
                    'seating_zone' => 'courtyard_veranda',
                    'occasion' => 'Family Anniversary Dinner',
                ]);
            }
        }
    }

    private function ensureEnhancedCatalogItems(int $organizationId): void
    {
        RestaurantMenuItem::query()
            ->where('organization_id', $organizationId)
            ->whereNull('image_url')
            ->get()
            ->each(function (RestaurantMenuItem $item): void {
                $item->update([
                    'image_url' => $item->is_hostel_special
                        ? '/images/hospitality/saltlake-pods.svg'
                        : '/images/hospitality/mukundapur-suite.svg',
                ]);
            });

        $catBreads = RestaurantMenuCategory::query()->firstOrCreate(
            [
                'organization_id' => $organizationId,
                'slug' => 'indian-breads-roti-tandoor',
            ],
            [
                'name' => 'Indian Breads, Roti & Stuffed Tandoor',
                'meal_period' => 'lunch_dinner',
                'timing_label' => '08:00 AM – 11:00 PM',
                'description' => 'Freshly hand-rolled Phulka, Tawa Roti, Desi Ghee Roti & stuffed parathas.',
                'sort_order' => 5,
                'is_active' => true,
            ]
        );

        RestaurantMenuItem::query()->firstOrCreate(
            ['organization_id' => $organizationId, 'code' => 'HCN-ROT-01'],
            [
                'category_id' => $catBreads->id,
                'name' => 'Artisanal Whole-Wheat Roti',
                'slug' => 'artisanal-whole-wheat-roti',
                'description' => 'Choose Tawa Roti, Butter Roti, or Desi Ghee Phulka — stone-ground sharbati wheat.',
                'image_url' => '/images/hospitality/ballygunge-heritage.svg',
                'dietary_type' => 'veg',
                'price' => 30,
                'variants_json' => [
                    ['name' => 'Tawa Roti', 'price' => 30],
                    ['name' => 'Butter Roti', 'price' => 40],
                    ['name' => 'Desi Ghee Roti', 'price' => 50],
                ],
                'addons_json' => [
                    ['name' => 'Extra Desi Ghee', 'price' => 15],
                    ['name' => 'Roasted Papad', 'price' => 20],
                ],
                'tax_rate' => 5.00,
                'prep_minutes' => 8,
                'is_room_delivery_available' => true,
                'is_poolside_available' => false,
                'is_featured' => true,
                'is_available' => true,
                'badge_text' => 'Custom Variants',
            ]
        );

        RestaurantMenuItem::query()->firstOrCreate(
            ['organization_id' => $organizationId, 'code' => 'HCN-ROT-02'],
            [
                'category_id' => $catBreads->id,
                'name' => 'Stuffed Tandoori Paratha',
                'slug' => 'stuffed-tandoori-paratha',
                'description' => 'Clay-oven crisp paratha with your choice of stuffing, curd & house mango pickle.',
                'image_url' => '/images/hospitality/ballygunge-heritage.svg',
                'dietary_type' => 'veg',
                'price' => 110,
                'variants_json' => [
                    ['name' => 'Aloo Pyaz Paratha', 'price' => 110],
                    ['name' => 'Gobi Masala Paratha', 'price' => 125],
                    ['name' => 'Malai Paneer Paratha', 'price' => 145],
                ],
                'addons_json' => [
                    ['name' => 'Extra Cheese', 'price' => 20],
                    ['name' => 'Extra Paneer Stuffing', 'price' => 35],
                    ['name' => 'White Makkhan Dollop', 'price' => 25],
                ],
                'tax_rate' => 5.00,
                'prep_minutes' => 12,
                'is_hostel_special' => true,
                'is_room_delivery_available' => true,
                'is_poolside_available' => true,
                'is_featured' => true,
                'is_available' => true,
                'badge_text' => 'Stuffing + Cheese',
            ]
        );
    }
}
