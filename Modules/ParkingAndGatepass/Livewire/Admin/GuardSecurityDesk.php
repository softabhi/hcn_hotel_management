<?php

namespace Modules\ParkingAndGatepass\Livewire\Admin;

use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Models\Property;
use App\Services\ModuleManagerService;
use App\Services\PropertyContext;
use Illuminate\Contracts\View\View;
use InvalidArgumentException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Modules\ParkingAndGatepass\Models\Gatepass;
use Modules\ParkingAndGatepass\Models\ParkingEntry;
use Modules\ParkingAndGatepass\Models\ParkingSlot;
use Modules\ParkingAndGatepass\Services\ParkingAndGatepassService;

#[Layout('layouts.admin')]
#[Title('Guard Security & Gatepass Desk | HCN Control Centre')]
class GuardSecurityDesk extends Component
{
    public int $propertyId = 0;

    // Quick Vehicle Entry Form
    public string $parkingSlotId = '';

    public string $stayBookingId = '';

    public string $vehicleNumber = '';

    public string $vehicleType = 'four_wheeler';

    public string $driverName = '';

    public string $driverPhone = '';

    public string $entryPurpose = 'resident_guest';

    public bool $isValet = false;

    public string $keyTagCode = '';

    // Quick Gatepass Form
    public string $passType = 'visitor_entry';

    public string $personName = '';

    public string $personPhone = '';

    public string $companyOrVendor = '';

    public string $gpVehicleNumber = '';

    public string $itemsSummary = '';

    public int $quantityCount = 1;

    public bool $isReturnable = false;

    public ?string $flashMessage = null;

    public ?string $errorMessage = null;

    public ?int $lastPrintedGatepassId = null;

    public function mount(PropertyContext $context, ModuleManagerService $modules): void
    {
        $user = auth()->user();
        abort_unless(
            $user && (
                $user->isAdminOnly()
                || $user->hasRoleSlug(['security_guard', 'front_desk', 'property_manager'])
                || $user->hasPermission('security.gatepass', $user->current_property_id)
            ),
            403
        );
        abort_unless($modules->isActive(ModuleManagerService::MODULE_PARKING_GATEPASS, $user->organization_id), 403);

        $active = $context->activeProperty($user);
        $first = $active ?? Property::query()->whereIn('id', $context->scopedPropertyIds($user) ?: [0])->first();
        $this->propertyId = $first?->id ?? 0;
    }

    public function logVehicleEntry(PropertyContext $context, ParkingAndGatepassService $parking): void
    {
        $this->errorMessage = null;
        $user = auth()->user();
        $context->assertCanAccessProperty($user, $this->propertyId, 'properties.view', 'guard_vehicle_entry');

        $this->validate([
            'vehicleNumber' => ['required', 'string', 'max:28'],
            'driverName' => ['nullable', 'string', 'max:120'],
        ]);

        try {
            $entry = $parking->checkInVehicle([
                'property_id' => $this->propertyId,
                'parking_slot_id' => $this->parkingSlotId !== '' ? (int) $this->parkingSlotId : null,
                'stay_booking_id' => $this->stayBookingId !== '' ? (int) $this->stayBookingId : null,
                'vehicle_number' => $this->vehicleNumber,
                'vehicle_type' => $this->vehicleType,
                'owner_or_driver_name' => $this->driverName ?: 'Guest / Driver',
                'driver_phone' => $this->driverPhone,
                'entry_purpose' => $this->entryPurpose,
                'is_valet' => $this->isValet,
                'key_tag_code' => $this->keyTagCode,
            ], $user);

            $this->vehicleNumber = '';
            $this->driverName = '';
            $this->driverPhone = '';
            $this->parkingSlotId = '';
            $this->keyTagCode = '';
            $this->flashMessage = "Vehicle {$entry->vehicle_number} checked in at Main Gate (Token {$entry->token_number}).";
        } catch (InvalidArgumentException $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function checkoutVehicle(int $entryId, PropertyContext $context, ParkingAndGatepassService $parking): void
    {
        $user = auth()->user();
        $entry = ParkingEntry::query()->where('property_id', $this->propertyId)->findOrFail($entryId);
        $context->assertCanAccessProperty($user, $this->propertyId, 'properties.view', 'guard_vehicle_exit');

        $parking->checkOutVehicle($entry, null, $user);
        $this->flashMessage = "Vehicle {$entry->vehicle_number} cleared for exit.";
    }

    public function issueQuickGatepass(PropertyContext $context, ParkingAndGatepassService $parking): void
    {
        $this->errorMessage = null;
        $user = auth()->user();
        $context->assertCanAccessProperty($user, $this->propertyId, 'properties.view', 'guard_issue_gatepass');

        $this->validate([
            'personName' => ['required', 'string', 'max:120'],
            'itemsSummary' => ['required', 'string', 'max:240'],
        ]);

        $gp = $parking->issueGatepass([
            'property_id' => $this->propertyId,
            'pass_type' => $this->passType,
            'person_name' => $this->personName,
            'person_phone' => $this->personPhone,
            'company_or_vendor' => $this->companyOrVendor,
            'vehicle_number' => $this->gpVehicleNumber,
            'items_summary' => $this->itemsSummary,
            'quantity_count' => max(1, $this->quantityCount),
            'is_returnable' => $this->isReturnable,
            'security_guard_name' => $user->name,
            'authorized_by_name' => $user->name,
        ], $user);

        $this->personName = '';
        $this->personPhone = '';
        $this->companyOrVendor = '';
        $this->gpVehicleNumber = '';
        $this->itemsSummary = '';
        $this->quantityCount = 1;
        $this->isReturnable = false;
        $this->lastPrintedGatepassId = $gp->id;
        $this->flashMessage = "Gatepass {$gp->gatepass_number} issued and logged.";
    }

    public function updateGatepassStatus(int $gpId, string $status, PropertyContext $context, ParkingAndGatepassService $parking): void
    {
        $user = auth()->user();
        $gp = Gatepass::query()->where('property_id', $this->propertyId)->findOrFail($gpId);
        $context->assertCanAccessProperty($user, $this->propertyId, 'properties.view', 'guard_gatepass_status');

        $parking->markGatepassStatus($gp, $status, $user);
        $this->flashMessage = "Gatepass {$gp->gatepass_number} updated to ".strtoupper(str_replace('_', ' ', $status)).'.';
    }

    public function render(PropertyContext $context, ParkingAndGatepassService $parking): View
    {
        $user = auth()->user();
        $properties = $context->accessibleProperties($user);
        if (! $properties->contains('id', $this->propertyId)) {
            $this->propertyId = $properties->first()?->id ?? 0;
        }

        $availableSlots = ParkingSlot::query()
            ->where('property_id', $this->propertyId)
            ->where('status', 'available')
            ->orderBy('slot_code')
            ->get();

        $parkedVehicles = ParkingEntry::query()
            ->with(['slot', 'stayBooking:id,booking_number'])
            ->where('property_id', $this->propertyId)
            ->where('status', 'parked')
            ->latest('checked_in_at')
            ->limit(40)
            ->get();

        $activeGatepasses = Gatepass::query()
            ->where('property_id', $this->propertyId)
            ->whereIn('status', ['active', 'cleared_exit'])
            ->latest('issued_at')
            ->limit(40)
            ->get();

        $expectedArrivals = Booking::query()
            ->with(['guest:id,full_name,phone', 'items.room:id,room_number', 'items.bed:id,bed_code'])
            ->where('property_id', $this->propertyId)
            ->whereDate('check_in_date', now()->toDateString())
            ->whereIn('status', [BookingStatus::Confirmed->value, BookingStatus::CheckedIn->value])
            ->get();

        return view('parking-gatepass::admin.guard-security-desk', [
            'properties' => $properties,
            'availableSlots' => $availableSlots,
            'parkedVehicles' => $parkedVehicles,
            'activeGatepasses' => $activeGatepasses,
            'expectedArrivals' => $expectedArrivals,
            'vehicleTypes' => $parking->vehicleTypes(),
            'gatepassTypes' => $parking->gatepassTypes(),
        ]);
    }
}
