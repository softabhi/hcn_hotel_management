<?php

namespace Modules\ParkingAndGatepass\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Organization;
use App\Models\User;
use App\Services\ModuleManagerService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Modules\ParkingAndGatepass\Models\Gatepass;
use Modules\ParkingAndGatepass\Models\ParkingEntry;
use Modules\ParkingAndGatepass\Services\ParkingAndGatepassService;

class ParkingAndGatepassApiController extends Controller
{
    public function overview(Request $request, ModuleManagerService $modules, ParkingAndGatepassService $service): JsonResponse
    {
        $orgId = Organization::query()->value('id');
        if (! $modules->isActive(ModuleManagerService::MODULE_PARKING_GATEPASS, $orgId)) {
            return response()->json([
                'success' => false,
                'message' => 'Parking & Gatepass module is not active.',
            ], 403);
        }

        $user = $this->resolveBearerUser($request);
        $guestEntries = [];
        $guestGatepasses = [];

        if ($user && $user->guest_id) {
            $bookingIds = Booking::query()->where('guest_id', $user->guest_id)->pluck('id');
            $guestEntries = ParkingEntry::query()
                ->with(['property:id,code,name', 'slot:id,slot_code,zone_name'])
                ->whereIn('stay_booking_id', $bookingIds)
                ->latest('id')
                ->limit(15)
                ->get();
            $guestGatepasses = Gatepass::query()
                ->with('property:id,code,name')
                ->whereIn('stay_booking_id', $bookingIds)
                ->latest('id')
                ->limit(15)
                ->get();
        }

        return response()->json([
            'success' => true,
            'message' => 'Parking & Gatepass overview loaded.',
            'data' => array_merge($service->publicBootstrapPayload($orgId), [
                'guest_parking_entries' => $guestEntries,
                'guest_gatepasses' => $guestGatepasses,
            ]),
        ]);
    }

    public function requestPass(Request $request, ModuleManagerService $modules, ParkingAndGatepassService $service): JsonResponse
    {
        $orgId = Organization::query()->value('id');
        if (! $modules->isActive(ModuleManagerService::MODULE_PARKING_GATEPASS, $orgId)) {
            return response()->json([
                'success' => false,
                'message' => 'Parking & Gatepass module is not active.',
            ], 403);
        }

        $validated = $request->validate([
            'request_kind' => ['required', 'in:parking,gatepass'],
            'property_id' => ['required', 'integer', 'exists:properties,id'],
            'stay_booking_id' => ['nullable', 'integer', 'exists:bookings,id'],
            'vehicle_number' => ['nullable', 'string', 'max:32'],
            'vehicle_type' => ['nullable', 'string', 'max:40'],
            'vehicle_make_model' => ['nullable', 'string', 'max:120'],
            'person_name' => ['required', 'string', 'max:120'],
            'person_phone' => ['nullable', 'string', 'max:32'],
            'pass_type' => ['nullable', 'string', 'max:50'],
            'items_summary' => ['nullable', 'string', 'max:500'],
            'is_valet' => ['nullable', 'boolean'],
        ]);

        $user = $this->resolveBearerUser($request);

        if ($validated['request_kind'] === 'parking') {
            if (empty($validated['vehicle_number'])) {
                return response()->json(['success' => false, 'message' => 'Vehicle number is required for parking token registration.'], 422);
            }

            $entry = $service->checkInVehicle([
                'property_id' => $validated['property_id'],
                'stay_booking_id' => $validated['stay_booking_id'] ?? null,
                'vehicle_number' => $validated['vehicle_number'],
                'vehicle_type' => $validated['vehicle_type'] ?? 'four_wheeler',
                'vehicle_make_model' => $validated['vehicle_make_model'] ?? null,
                'owner_or_driver_name' => $validated['person_name'],
                'driver_phone' => $validated['person_phone'] ?? null,
                'is_valet' => (bool) ($validated['is_valet'] ?? false),
                'payment_mode' => ! empty($validated['stay_booking_id']) ? 'complimentary_guest' : 'upi',
            ], $user);

            return response()->json([
                'success' => true,
                'message' => "Parking token {$entry->token_number} issued.",
                'data' => $entry,
            ], 201);
        }

        $gp = $service->issueGatepass([
            'property_id' => $validated['property_id'],
            'stay_booking_id' => $validated['stay_booking_id'] ?? null,
            'pass_type' => $validated['pass_type'] ?? 'guest_luggage',
            'person_name' => $validated['person_name'],
            'person_phone' => $validated['person_phone'] ?? null,
            'vehicle_number' => $validated['vehicle_number'] ?? null,
            'items_summary' => $validated['items_summary'] ?? 'Guest App Gatepass Request',
            'purpose' => 'Requested via HCN Mobile App',
        ], $user);

        return response()->json([
            'success' => true,
            'message' => "Gatepass {$gp->gatepass_number} generated.",
            'data' => $gp,
        ], 201);
    }

    public function printGatepass(Gatepass $gatepass): View
    {
        $user = auth()->user();
        abort_unless($user !== null, 403);
        $gatepass->load(['property.organization', 'stayBooking.guest']);

        return view('parking-gatepass::admin.gatepass-print', [
            'gatepass' => $gatepass,
        ]);
    }

    private function resolveBearerUser(Request $request): ?User
    {
        $token = $request->bearerToken();
        if (! $token) {
            return null;
        }

        return User::query()->where('api_token_hash', hash('sha256', $token))->where('is_active', true)->first();
    }
}
