<?php

namespace Modules\ParkingAndGatepass\Services;

use App\Models\Booking;
use App\Models\Organization;
use App\Models\Property;
use App\Models\User;
use App\Services\AuditService;
use App\Services\FolioAndBillingService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use InvalidArgumentException;
use Modules\ParkingAndGatepass\Models\Gatepass;
use Modules\ParkingAndGatepass\Models\ParkingEntry;
use Modules\ParkingAndGatepass\Models\ParkingSlot;

class ParkingAndGatepassService
{
    public function __construct(
        private readonly FolioAndBillingService $billing,
        private readonly AuditService $audit
    ) {}

    /**
     * @return array<string, string>
     */
    public function vehicleTypes(): array
    {
        return [
            'four_wheeler' => 'Car / Sedan / Hatchback',
            'suv_luxury' => 'SUV / Luxury MPV',
            'ev' => 'Electric Vehicle (EV Bay)',
            'two_wheeler' => 'Two-Wheeler / Bike',
            'tempo_bus' => 'Traveller / Coach / Tempo',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function gatepassTypes(): array
    {
        return [
            'guest_luggage' => 'Guest Luggage & Bell-Desk Clearance',
            'visitor_entry' => 'Sanctuary Visitor / Medical Attendant Entry',
            'returnable_material' => 'Returnable Material / Equipment Outward',
            'non_returnable_material' => 'Non-Returnable Material / Scrap Outward',
            'vip_vehicle' => 'VIP / Protocol Vehicle Pass',
            'staff_movement' => 'Staff Official Duty Movement',
        ];
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function createSlot(array $data, ?User $actor = null): ParkingSlot
    {
        $property = Property::query()->findOrFail((int) $data['property_id']);

        $slot = ParkingSlot::query()->updateOrCreate(
            [
                'property_id' => $property->id,
                'slot_code' => strtoupper(trim((string) $data['slot_code'])),
            ],
            [
                'organization_id' => $property->organization_id,
                'zone_name' => trim((string) ($data['zone_name'] ?? 'Main Porch Bay')),
                'vehicle_type' => (string) ($data['vehicle_type'] ?? 'four_wheeler'),
                'hourly_rate' => max(0, (float) ($data['hourly_rate'] ?? 0)),
                'daily_rate' => max(0, (float) ($data['daily_rate'] ?? 0)),
                'is_ev_charger' => (bool) ($data['is_ev_charger'] ?? false),
                'is_covered' => (bool) ($data['is_covered'] ?? true),
                'status' => (string) ($data['status'] ?? 'available'),
                'notes' => ! empty($data['notes']) ? trim((string) $data['notes']) : null,
            ]
        );

        $this->audit->record('parking.slot_saved', $actor, $property->organization_id, $property->id, $slot);

        return $slot;
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function checkInVehicle(array $data, ?User $actor = null): ParkingEntry
    {
        return DB::transaction(function () use ($data, $actor): ParkingEntry {
            $property = Property::query()->findOrFail((int) $data['property_id']);
            $slot = ! empty($data['parking_slot_id'])
                ? ParkingSlot::query()->where('property_id', $property->id)->find((int) $data['parking_slot_id'])
                : null;

            if ($slot && $slot->status === 'occupied') {
                throw new InvalidArgumentException("Parking slot {$slot->slot_code} is currently occupied.");
            }

            $stay = ! empty($data['stay_booking_id'])
                ? Booking::query()->with('guest')->find((int) $data['stay_booking_id'])
                : null;

            $fee = max(0, (float) ($data['fee_amount'] ?? 0));
            $paymentMode = (string) ($data['payment_mode'] ?? ($stay ? 'complimentary_guest' : 'cash'));
            $folioItemId = null;

            if ($paymentMode === 'post_to_folio' && $stay && $fee > 0) {
                $folioItem = $this->billing->addFolioCharge(
                    $stay,
                    'parking',
                    'Parking & Valet Charge — '.strtoupper(trim((string) $data['vehicle_number'])),
                    1,
                    $fee,
                    18.0,
                    $actor
                );
                $folioItemId = $folioItem->id;
            }

            $entry = ParkingEntry::query()->create([
                'organization_id' => $property->organization_id,
                'property_id' => $property->id,
                'parking_slot_id' => $slot?->id,
                'stay_booking_id' => $stay?->id,
                'token_number' => 'PK-'.now()->format('Ymd').'-'.strtoupper(Str::random(4)),
                'vehicle_number' => strtoupper(trim((string) $data['vehicle_number'])),
                'vehicle_type' => (string) ($data['vehicle_type'] ?? ($slot?->vehicle_type ?? 'four_wheeler')),
                'vehicle_make_model' => ! empty($data['vehicle_make_model']) ? trim((string) $data['vehicle_make_model']) : null,
                'owner_or_driver_name' => trim((string) ($data['owner_or_driver_name'] ?? $stay?->guest?->full_name ?? 'Guest Driver')),
                'driver_phone' => ! empty($data['driver_phone']) ? trim((string) $data['driver_phone']) : $stay?->guest?->phone,
                'entry_purpose' => (string) ($data['entry_purpose'] ?? ($stay ? 'resident_guest' : 'dining_visitor')),
                'is_valet' => (bool) ($data['is_valet'] ?? false),
                'key_tag_code' => ! empty($data['key_tag_code']) ? strtoupper(trim((string) $data['key_tag_code'])) : null,
                'checked_in_at' => now(),
                'fee_amount' => $fee,
                'payment_mode' => $paymentMode,
                'folio_item_id' => $folioItemId,
                'status' => 'parked',
                'remarks' => ! empty($data['remarks']) ? trim((string) $data['remarks']) : null,
                'created_by_user_id' => $actor?->id,
            ]);

            if ($slot) {
                $slot->update(['status' => 'occupied']);
            }

            $this->audit->record('parking.vehicle_checked_in', $actor, $property->organization_id, $property->id, $entry);

            return $entry->fresh(['slot', 'stayBooking', 'property']);
        });
    }

    public function checkOutVehicle(ParkingEntry $entry, ?float $additionalFee = null, ?User $actor = null): ParkingEntry
    {
        return DB::transaction(function () use ($entry, $additionalFee, $actor): ParkingEntry {
            $newFee = $additionalFee !== null ? max(0, $additionalFee) : (float) $entry->fee_amount;

            if ($entry->payment_mode === 'post_to_folio' && ! $entry->folio_item_id && $entry->stay_booking_id && $newFee > 0) {
                $stay = Booking::query()->find($entry->stay_booking_id);
                if ($stay) {
                    $fi = $this->billing->addFolioCharge(
                        $stay,
                        'parking',
                        "Parking Checkout ({$entry->token_number}) — {$entry->vehicle_number}",
                        1,
                        $newFee,
                        18.0,
                        $actor
                    );
                    $entry->folio_item_id = $fi->id;
                }
            }

            $entry->update([
                'checked_out_at' => now(),
                'fee_amount' => $newFee,
                'status' => 'checked_out',
                'folio_item_id' => $entry->folio_item_id,
            ]);

            if ($entry->parking_slot_id) {
                ParkingSlot::query()->whereKey($entry->parking_slot_id)->update(['status' => 'available']);
            }

            $this->audit->record('parking.vehicle_checked_out', $actor, $entry->organization_id, $entry->property_id, $entry);

            return $entry->fresh(['slot', 'stayBooking']);
        });
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function issueGatepass(array $data, ?User $actor = null): Gatepass
    {
        $property = Property::query()->findOrFail((int) $data['property_id']);
        $stay = ! empty($data['stay_booking_id'])
            ? Booking::query()->with('guest')->find((int) $data['stay_booking_id'])
            : null;

        $passType = (string) ($data['pass_type'] ?? 'guest_luggage');
        $isReturnable = array_key_exists('is_returnable', $data)
            ? (bool) $data['is_returnable']
            : ($passType === 'returnable_material');

        $gatepass = Gatepass::query()->create([
            'organization_id' => $property->organization_id,
            'property_id' => $property->id,
            'stay_booking_id' => $stay?->id,
            'gatepass_number' => 'GP-'.now()->format('Ymd').'-'.strtoupper(Str::random(4)),
            'pass_type' => $passType,
            'person_name' => trim((string) ($data['person_name'] ?? $stay?->guest?->full_name ?? 'Visitor')),
            'person_phone' => ! empty($data['person_phone']) ? trim((string) $data['person_phone']) : $stay?->guest?->phone,
            'company_or_vendor' => ! empty($data['company_or_vendor']) ? trim((string) $data['company_or_vendor']) : null,
            'vehicle_number' => ! empty($data['vehicle_number']) ? strtoupper(trim((string) $data['vehicle_number'])) : null,
            'items_summary' => trim((string) ($data['items_summary'] ?? 'Luggage / Authorized Movement')),
            'quantity_count' => max(1, (int) ($data['quantity_count'] ?? 1)),
            'purpose' => ! empty($data['purpose']) ? trim((string) $data['purpose']) : null,
            'is_returnable' => $isReturnable,
            'expected_return_at' => ! empty($data['expected_return_at']) ? $data['expected_return_at'] : null,
            'issued_at' => now(),
            'authorized_by_name' => trim((string) ($data['authorized_by_name'] ?? $actor?->name ?? 'Front Desk Duty Manager')),
            'security_guard_name' => ! empty($data['security_guard_name']) ? trim((string) $data['security_guard_name']) : 'Main Gate Security',
            'status' => 'active',
            'notes' => ! empty($data['notes']) ? trim((string) $data['notes']) : null,
            'issued_by_user_id' => $actor?->id,
        ]);

        $this->audit->record('gatepass.issued', $actor, $property->organization_id, $property->id, $gatepass);

        return $gatepass->fresh(['property', 'stayBooking']);
    }

    public function markGatepassStatus(Gatepass $gatepass, string $status, ?User $actor = null): Gatepass
    {
        $patch = ['status' => $status];
        if ($status === 'cleared_exit' && ! $gatepass->security_checked_out_at) {
            $patch['security_checked_out_at'] = now();
        }
        if ($status === 'returned') {
            $patch['returned_at'] = now();
        }
        $gatepass->update($patch);
        $this->audit->record('gatepass.status_updated', $actor, $gatepass->organization_id, $gatepass->property_id, $gatepass);

        return $gatepass->fresh();
    }

    /**
     * @return array<string, mixed>
     */
    public function publicBootstrapPayload(?int $organizationId = null): array
    {
        $orgId = $organizationId ?: Organization::query()->value('id');
        $slots = ParkingSlot::query()
            ->with('property:id,code,name,area')
            ->where('organization_id', $orgId)
            ->orderBy('property_id')
            ->orderBy('slot_code')
            ->get();

        return [
            'available_slots_count' => $slots->where('status', 'available')->count(),
            'ev_slots_count' => $slots->where('is_ev_charger', true)->count(),
            'total_slots_count' => $slots->count(),
            'vehicle_types' => $this->vehicleTypes(),
            'gatepass_types' => $this->gatepassTypes(),
            'slots_by_property' => $slots->groupBy('property_id')->map(fn ($group) => [
                'available' => $group->where('status', 'available')->count(),
                'occupied' => $group->where('status', 'occupied')->count(),
                'ev_bays' => $group->where('is_ev_charger', true)->count(),
            ])->all(),
        ];
    }
}
