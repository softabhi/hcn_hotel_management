<?php

namespace Modules\ParkingAndGatepass\Livewire\Admin;

use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Models\Property;
use App\Services\AuditService;
use App\Services\ModuleManagerService;
use App\Services\PropertyContext;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Modules\ParkingAndGatepass\Models\Gatepass;
use Modules\ParkingAndGatepass\Models\ParkingEntry;
use Modules\ParkingAndGatepass\Models\ParkingSlot;
use Modules\ParkingAndGatepass\Services\ParkingAndGatepassService;

#[Layout('layouts.admin')]
#[Title('Smart Parking, Valet & Security Gatepass | HCN Control Centre')]
class ParkingAndGatepassConsole extends Component
{
    public string $activeTab = 'parking';

    public int $propertyId = 0;

    // Vehicle Check-In Form
    public string $parkingSlotId = '';

    public string $stayBookingId = '';

    public string $vehicleNumber = '';

    public string $vehicleType = 'four_wheeler';

    public string $vehicleMakeModel = '';

    public string $driverName = '';

    public string $driverPhone = '';

    public string $entryPurpose = 'resident_guest';

    public bool $isValet = false;

    public string $keyTagCode = '';

    public string $feeAmount = '0';

    public string $paymentMode = 'complimentary_guest';

    public string $parkingRemarks = '';

    // Gatepass Form
    public string $gpStayBookingId = '';

    public string $passType = 'guest_luggage';

    public string $personName = '';

    public string $personPhone = '';

    public string $companyOrVendor = '';

    public string $gpVehicleNumber = '';

    public string $itemsSummary = '';

    public int $quantityCount = 1;

    public string $gpPurpose = '';

    public bool $isReturnable = false;

    public string $expectedReturnAt = '';

    public string $authorizedByName = '';

    public string $securityGuardName = '';

    // Slot Creation Form
    public string $slotCode = '';

    public string $zoneName = 'Covered Porch Bay';

    public string $slotVehicleType = 'four_wheeler';

    public string $hourlyRate = '50';

    public string $dailyRate = '250';

    public bool $isEvCharger = false;

    public bool $isCovered = true;

    // Admin View / Edit Modal State
    public ?string $modalEntity = null;

    public ?string $modalMode = null;

    public ?int $modalId = null;

    /** @var array<string, mixed> */
    public array $editForm = [];

    public ?string $flashMessage = null;

    public ?string $errorMessage = null;

    public function mount(PropertyContext $context, ModuleManagerService $modules): void
    {
        $user = auth()->user();
        abort_unless(
            $user !== null && (
                $user->isAdminOnly()
                || $user->hasRoleSlug(['property_manager', 'front_desk'])
                || $user->hasPermission('properties.manage', $user->current_property_id)
            ),
            403
        );
        abort_unless($modules->isActive(ModuleManagerService::MODULE_PARKING_GATEPASS, $user->organization_id), 403);

        $active = $context->activeProperty($user);
        $first = $active ?? Property::query()->whereIn('id', $context->scopedPropertyIds($user) ?: [0])->first();
        $this->propertyId = $first?->id ?? 0;
        $this->authorizedByName = $user->name;
    }

    public function submitVehicleCheckIn(ParkingAndGatepassService $service): void
    {
        $this->validate([
            'propertyId' => ['required', 'integer', 'exists:properties,id'],
            'vehicleNumber' => ['required', 'string', 'min:4', 'max:32'],
            'driverName' => ['required', 'string', 'min:2', 'max:120'],
        ]);

        try {
            $entry = $service->checkInVehicle([
                'property_id' => $this->propertyId,
                'parking_slot_id' => $this->parkingSlotId !== '' ? (int) $this->parkingSlotId : null,
                'stay_booking_id' => $this->stayBookingId !== '' ? (int) $this->stayBookingId : null,
                'vehicle_number' => $this->vehicleNumber,
                'vehicle_type' => $this->vehicleType,
                'vehicle_make_model' => $this->vehicleMakeModel,
                'owner_or_driver_name' => $this->driverName,
                'driver_phone' => $this->driverPhone,
                'entry_purpose' => $this->entryPurpose,
                'is_valet' => $this->isValet,
                'key_tag_code' => $this->keyTagCode,
                'fee_amount' => (float) $this->feeAmount,
                'payment_mode' => $this->paymentMode,
                'remarks' => $this->parkingRemarks,
            ], auth()->user());

            $this->reset(['parkingSlotId', 'vehicleNumber', 'vehicleMakeModel', 'driverName', 'driverPhone', 'isValet', 'keyTagCode', 'feeAmount', 'parkingRemarks']);
            $this->feeAmount = '0';
            $this->errorMessage = null;
            $this->flashMessage = "Vehicle {$entry->vehicle_number} checked in · Token {$entry->token_number}.";
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function checkOutVehicle(int $entryId, ParkingAndGatepassService $service): void
    {
        $entry = ParkingEntry::query()->findOrFail($entryId);
        $service->checkOutVehicle($entry, null, auth()->user());
        $this->flashMessage = "Vehicle {$entry->vehicle_number} ({$entry->token_number}) checked out & bay released.";
    }

    public function submitGatepass(ParkingAndGatepassService $service): void
    {
        $this->validate([
            'propertyId' => ['required', 'integer', 'exists:properties,id'],
            'personName' => ['required', 'string', 'min:2', 'max:120'],
            'itemsSummary' => ['required', 'string', 'min:3', 'max:1000'],
        ]);

        $gp = $service->issueGatepass([
            'property_id' => $this->propertyId,
            'stay_booking_id' => $this->gpStayBookingId !== '' ? (int) $this->gpStayBookingId : null,
            'pass_type' => $this->passType,
            'person_name' => $this->personName,
            'person_phone' => $this->personPhone,
            'company_or_vendor' => $this->companyOrVendor,
            'vehicle_number' => $this->gpVehicleNumber,
            'items_summary' => $this->itemsSummary,
            'quantity_count' => max(1, $this->quantityCount),
            'purpose' => $this->gpPurpose,
            'is_returnable' => $this->isReturnable || $this->passType === 'returnable_material',
            'expected_return_at' => $this->expectedReturnAt !== '' ? $this->expectedReturnAt : null,
            'authorized_by_name' => $this->authorizedByName,
            'security_guard_name' => $this->securityGuardName,
        ], auth()->user());

        $this->reset(['personName', 'personPhone', 'companyOrVendor', 'gpVehicleNumber', 'itemsSummary', 'gpPurpose', 'isReturnable', 'expectedReturnAt']);
        $this->quantityCount = 1;
        $this->flashMessage = "Security Gatepass {$gp->gatepass_number} issued — click Print Slip to hand over.";
    }

    public function updateGatepassStatus(int $gatepassId, string $status, ParkingAndGatepassService $service): void
    {
        $gp = Gatepass::query()->findOrFail($gatepassId);
        $service->markGatepassStatus($gp, $status, auth()->user());
        $this->flashMessage = "Gatepass {$gp->gatepass_number} marked as ".strtoupper(str_replace('_', ' ', $status)).'.';
    }

    public function submitSlot(ParkingAndGatepassService $service): void
    {
        $this->validate([
            'propertyId' => ['required', 'integer', 'exists:properties,id'],
            'slotCode' => ['required', 'string', 'max:40'],
            'zoneName' => ['required', 'string', 'max:100'],
        ]);

        $slot = $service->createSlot([
            'property_id' => $this->propertyId,
            'slot_code' => $this->slotCode,
            'zone_name' => $this->zoneName,
            'vehicle_type' => $this->slotVehicleType,
            'hourly_rate' => (float) $this->hourlyRate,
            'daily_rate' => (float) $this->dailyRate,
            'is_ev_charger' => $this->isEvCharger,
            'is_covered' => $this->isCovered,
        ], auth()->user());

        $this->reset(['slotCode']);
        $this->flashMessage = "Parking slot {$slot->slot_code} saved.";
    }

    public function openRecordModal(string $entity, int $id, string $mode = 'view'): void
    {
        $user = auth()->user();
        abort_unless($user && $user->isAdminOnly(), 403);

        $this->modalEntity = $entity;
        $this->modalMode = $mode;
        $this->modalId = $id;

        if ($entity === 'parking') {
            $e = ParkingEntry::query()->with(['property', 'slot', 'stayBooking'])->findOrFail($id);
            $this->editForm = [
                'token_number' => $e->token_number,
                'vehicle_number' => $e->vehicle_number,
                'vehicle_make_model' => (string) ($e->vehicle_make_model ?? ''),
                'owner_or_driver_name' => $e->owner_or_driver_name,
                'driver_phone' => (string) ($e->driver_phone ?? ''),
                'fee_amount' => (string) $e->fee_amount,
                'status' => $e->status,
                'remarks' => (string) ($e->remarks ?? ''),
            ];
        } elseif ($entity === 'gatepass') {
            $g = Gatepass::query()->with(['property', 'stayBooking'])->findOrFail($id);
            $this->editForm = [
                'gatepass_number' => $g->gatepass_number,
                'person_name' => $g->person_name,
                'person_phone' => (string) ($g->person_phone ?? ''),
                'vehicle_number' => (string) ($g->vehicle_number ?? ''),
                'items_summary' => $g->items_summary,
                'quantity_count' => (int) $g->quantity_count,
                'status' => $g->status,
                'purpose' => (string) ($g->purpose ?? ''),
            ];
        } elseif ($entity === 'slot') {
            $s = ParkingSlot::query()->with('property')->findOrFail($id);
            $this->editForm = [
                'slot_code' => $s->slot_code,
                'zone_name' => $s->zone_name,
                'hourly_rate' => (string) $s->hourly_rate,
                'daily_rate' => (string) $s->daily_rate,
                'status' => $s->status,
                'is_ev_charger' => (bool) $s->is_ev_charger,
            ];
        }
    }

    public function closeRecordModal(): void
    {
        $this->modalEntity = null;
        $this->modalMode = null;
        $this->modalId = null;
        $this->editForm = [];
    }

    public function saveRecordModal(AuditService $audit): void
    {
        $user = auth()->user();
        abort_unless($user && $user->isAdminOnly(), 403);

        if ($this->modalEntity === 'parking' && $this->modalId) {
            $entry = ParkingEntry::query()->findOrFail($this->modalId);
            $entry->update([
                'vehicle_number' => strtoupper(trim((string) ($this->editForm['vehicle_number'] ?? $entry->vehicle_number))),
                'vehicle_make_model' => trim((string) ($this->editForm['vehicle_make_model'] ?? '')) ?: null,
                'owner_or_driver_name' => trim((string) ($this->editForm['owner_or_driver_name'] ?? $entry->owner_or_driver_name)),
                'driver_phone' => trim((string) ($this->editForm['driver_phone'] ?? '')) ?: null,
                'fee_amount' => max(0, (float) ($this->editForm['fee_amount'] ?? 0)),
                'status' => (string) ($this->editForm['status'] ?? $entry->status),
                'remarks' => trim((string) ($this->editForm['remarks'] ?? '')) ?: null,
            ]);
            $audit->record('parking.entry_updated', $user, $entry->organization_id, $entry->property_id, $entry);
            $this->flashMessage = "Updated parking record {$entry->token_number}.";
        } elseif ($this->modalEntity === 'gatepass' && $this->modalId) {
            $gp = Gatepass::query()->findOrFail($this->modalId);
            $gp->update([
                'person_name' => trim((string) ($this->editForm['person_name'] ?? $gp->person_name)),
                'person_phone' => trim((string) ($this->editForm['person_phone'] ?? '')) ?: null,
                'vehicle_number' => strtoupper(trim((string) ($this->editForm['vehicle_number'] ?? ''))) ?: null,
                'items_summary' => trim((string) ($this->editForm['items_summary'] ?? $gp->items_summary)),
                'quantity_count' => max(1, (int) ($this->editForm['quantity_count'] ?? 1)),
                'status' => (string) ($this->editForm['status'] ?? $gp->status),
                'purpose' => trim((string) ($this->editForm['purpose'] ?? '')) ?: null,
            ]);
            $audit->record('gatepass.updated', $user, $gp->organization_id, $gp->property_id, $gp);
            $this->flashMessage = "Updated gatepass {$gp->gatepass_number}.";
        } elseif ($this->modalEntity === 'slot' && $this->modalId) {
            $slot = ParkingSlot::query()->findOrFail($this->modalId);
            $slot->update([
                'slot_code' => strtoupper(trim((string) ($this->editForm['slot_code'] ?? $slot->slot_code))),
                'zone_name' => trim((string) ($this->editForm['zone_name'] ?? $slot->zone_name)),
                'hourly_rate' => max(0, (float) ($this->editForm['hourly_rate'] ?? 0)),
                'daily_rate' => max(0, (float) ($this->editForm['daily_rate'] ?? 0)),
                'status' => (string) ($this->editForm['status'] ?? $slot->status),
                'is_ev_charger' => (bool) ($this->editForm['is_ev_charger'] ?? false),
            ]);
            $audit->record('parking.slot_updated', $user, $slot->organization_id, $slot->property_id, $slot);
            $this->flashMessage = "Updated parking slot {$slot->slot_code}.";
        }

        $this->closeRecordModal();
    }

    public function deleteRecord(string $entity, int $id, AuditService $audit): void
    {
        $user = auth()->user();
        abort_unless($user && $user->isAdminOnly(), 403);

        if ($entity === 'parking') {
            $entry = ParkingEntry::query()->findOrFail($id);
            if ($entry->parking_slot_id && $entry->status === 'parked') {
                ParkingSlot::query()->whereKey($entry->parking_slot_id)->update(['status' => 'available']);
            }
            $audit->record('parking.entry_deleted', $user, $entry->organization_id, $entry->property_id, $entry);
            $entry->delete();
            $this->flashMessage = 'Parking entry deleted.';
        } elseif ($entity === 'gatepass') {
            $gp = Gatepass::query()->findOrFail($id);
            $audit->record('gatepass.deleted', $user, $gp->organization_id, $gp->property_id, $gp);
            $gp->delete();
            $this->flashMessage = 'Gatepass deleted.';
        } elseif ($entity === 'slot') {
            $slot = ParkingSlot::query()->findOrFail($id);
            $audit->record('parking.slot_deleted', $user, $slot->organization_id, $slot->property_id, $slot);
            $slot->delete();
            $this->flashMessage = 'Parking slot deleted.';
        }
    }

    public function render(PropertyContext $context, ParkingAndGatepassService $service): View
    {
        $user = auth()->user();

        $scopeIds = $context->scopedPropertyIds($user);

        $properties = Property::query()
            ->whereIn('id', $scopeIds ?: [0])
            ->orderBy('id')
            ->get();

        $filterPropIds = $this->propertyId > 0
            ? [$this->propertyId]
            : ($scopeIds ?: [0]);

        // Parking slots
        $parkingSlots = ParkingSlot::query()
            ->with('property:id,code,name')
            ->whereIn('property_id', $filterPropIds)
            ->orderBy('slot_code')
            ->get();

        $availableSlots = $parkingSlots
            ->where('status', 'available')
            ->values();

        // Parking entries
        $entries = ParkingEntry::query()
            ->with([
                'property:id,code,name',
                'slot:id,slot_code,zone_name',
                'stayBooking:id,booking_number',
            ])
            ->whereIn('property_id', $filterPropIds)
            ->latest('id')
            ->limit(150)
            ->get();

        // Gatepasses
        $gatepasses = Gatepass::query()
            ->with([
                'property:id,code,name',
                'stayBooking:id,booking_number',
            ])
            ->whereIn('property_id', $filterPropIds)
            ->latest('id')
            ->limit(150)
            ->get();

        // Active and confirmed bookings
        $activeStays = Booking::query()
            ->with('guest:id,full_name,phone')
            ->whereIn('property_id', $filterPropIds)
            ->whereIn('status', [
                BookingStatus::CheckedIn->value,
                BookingStatus::Confirmed->value,
            ])
            ->latest('id')
            ->limit(50)
            ->get();

        return view('parking-gatepass::admin.parking-and-gatepass-console', [
            'properties' => $properties,
            'parkingSlots' => $parkingSlots,
            'availableSlots' => $availableSlots,
            'entries' => $entries,
            'gatepasses' => $gatepasses,
            'activeStays' => $activeStays,
            'vehicleTypes' => $service->vehicleTypes(),
            'gatepassTypes' => $service->gatepassTypes(),
            'isAdminOnly' => $user?->isAdminOnly() ?? false,
        ]);
    }
}
