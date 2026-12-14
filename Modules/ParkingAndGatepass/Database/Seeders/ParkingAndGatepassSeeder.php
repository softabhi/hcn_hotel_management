<?php

namespace Modules\ParkingAndGatepass\Database\Seeders;

use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Models\Organization;
use App\Models\Property;
use App\Models\User;
use Illuminate\Database\Seeder;
use Modules\ParkingAndGatepass\Models\Gatepass;
use Modules\ParkingAndGatepass\Models\ParkingSlot;
use Modules\ParkingAndGatepass\Services\ParkingAndGatepassService;

class ParkingAndGatepassSeeder extends Seeder
{
    public function run(?int $organizationId = null): void
    {
        $org = $organizationId ? Organization::query()->find($organizationId) : Organization::query()->first();
        if (! $org || ParkingSlot::query()->where('organization_id', $org->id)->exists()) {
            return;
        }

        $props = Property::query()->where('organization_id', $org->id)->get()->keyBy('code');
        $muk = $props->get('HCN-MUK') ?? $props->first();
        $slk = $props->get('HCN-SLK') ?? $muk;
        $bly = $props->get('HCN-BALLY') ?? $muk;

        if (! $muk) {
            return;
        }

        $slotBlueprints = [
            [$muk, 'MUK-P01', 'Covered Ambulance & Family Bay', 'suv_luxury', 0, 0, false, true],
            [$muk, 'MUK-P02', 'Covered Guest Car Bay', 'four_wheeler', 50, 250, false, true],
            [$muk, 'MUK-EV1', '7.4kW Type-2 EV Charging Bay', 'ev', 120, 450, true, true],
            [$muk, 'MUK-2W1', 'Two-Wheeler Courtyards', 'two_wheeler', 20, 80, false, true],
            [$slk, 'SLK-P01', 'Sector V Basement Car Bay 1', 'four_wheeler', 60, 300, false, true],
            [$slk, 'SLK-EV1', 'Salt Lake Fast EV Pod Charger', 'ev', 150, 500, true, true],
            [$slk, 'SLK-2W1', 'Founder Bike & Scooter Bay', 'two_wheeler', 20, 80, false, true],
            [$bly, 'BLY-VAL1', 'Ballygunge Heritage Valet Porch 1', 'suv_luxury', 100, 400, false, true],
            [$bly, 'BLY-VAL2', 'Ballygunge Heritage Valet Porch 2', 'four_wheeler', 100, 400, false, true],
            [$bly, 'BLY-EV1', 'Courtyard EV Destination Charger', 'ev', 150, 550, true, true],
        ];

        $createdSlots = [];
        foreach ($slotBlueprints as [$prop, $code, $zone, $vType, $hr, $day, $ev, $cov]) {
            if (! $prop) {
                continue;
            }
            $createdSlots[$code] = ParkingSlot::query()->create([
                'organization_id' => $org->id,
                'property_id' => $prop->id,
                'slot_code' => $code,
                'zone_name' => $zone,
                'vehicle_type' => $vType,
                'hourly_rate' => $hr,
                'daily_rate' => $day,
                'is_ev_charger' => $ev,
                'is_covered' => $cov,
                'status' => 'available',
            ]);
        }

        /** @var ParkingAndGatepassService $service */
        $service = app(ParkingAndGatepassService::class);
        $owner = User::query()->where('organization_id', $org->id)->where('is_super_admin', true)->first();
        $stay = Booking::query()->where('property_id', $muk->id)->where('status', BookingStatus::CheckedIn->value)->first();

        if (isset($createdSlots['MUK-P01'])) {
            $service->checkInVehicle([
                'property_id' => $muk->id,
                'parking_slot_id' => $createdSlots['MUK-P01']->id,
                'stay_booking_id' => $stay?->id,
                'vehicle_number' => 'WB-02-AQ-7741',
                'vehicle_type' => 'suv_luxury',
                'vehicle_make_model' => 'Toyota Innova Hycross ZX',
                'owner_or_driver_name' => $stay?->guest?->full_name ?? 'Dr. Indranil Mukherjee',
                'driver_phone' => $stay?->guest?->phone ?? '+919830199001',
                'entry_purpose' => 'resident_guest',
                'is_valet' => true,
                'key_tag_code' => 'VAL-MUK-01',
                'fee_amount' => 0,
                'payment_mode' => 'complimentary_guest',
                'remarks' => 'In-house medical suite guest — complimentary covered bay',
            ], $owner);
        }

        if (! Gatepass::query()->where('organization_id', $org->id)->exists()) {
            $service->issueGatepass([
                'property_id' => $muk->id,
                'stay_booking_id' => $stay?->id,
                'pass_type' => 'guest_luggage',
                'person_name' => $stay?->guest?->full_name ?? 'Dr. Indranil Mukherjee',
                'person_phone' => $stay?->guest?->phone ?? '+919830199001',
                'vehicle_number' => 'WB-02-AQ-7741',
                'items_summary' => '2 Hard-shell cabin trolleys + 1 portable diagnostic kit',
                'quantity_count' => 3,
                'purpose' => 'Verified Bell-Desk Luggage Tagging',
                'authorized_by_name' => 'Ananya Roy (Property Manager)',
                'security_guard_name' => 'Bikram Thapa (Shift A)',
            ], $owner);

            $service->issueGatepass([
                'property_id' => $muk->id,
                'pass_type' => 'returnable_material',
                'person_name' => 'Raju Mondal',
                'person_phone' => '+919831122334',
                'company_or_vendor' => 'Bengal Pure Linen & Laundry Co.',
                'vehicle_number' => 'WB-01-C-9082',
                'items_summary' => '24 Sets Cotton Duvet Covers & Pillow Slips for Hydro-Steam Press',
                'quantity_count' => 24,
                'purpose' => 'Scheduled Laundry Cycle — Return Expected Tomorrow 10:00 AM',
                'is_returnable' => true,
                'expected_return_at' => now()->addDay()->setTime(10, 0),
                'authorized_by_name' => 'Mousumi Halder (Housekeeping)',
                'security_guard_name' => 'Bikram Thapa (Shift A)',
            ], $owner);
        }
    }
}
