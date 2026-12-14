<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Invoice;
use App\Models\Property;
use App\Models\Room;
use App\Services\BookingService;
use App\Services\GuestCrmService;
use App\Services\PropertyContext;
use App\Services\ReportingService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AdminApiController extends Controller
{
    public function properties(Request $request, PropertyContext $context): JsonResponse
    {
        $properties = $context->accessibleProperties($request->user());

        return response()->json(['success' => true, 'data' => $properties]);
    }

    public function inventory(Request $request, Property $property, PropertyContext $context): JsonResponse
    {
        $context->assertCanAccessProperty($request->user(), $property->id, 'inventory.view', 'api.inventory');

        $rooms = Room::query()
            ->with(['roomType', 'beds'])
            ->where('property_id', $property->id)
            ->orderBy('room_number')
            ->get();

        return response()->json(['success' => true, 'data' => $rooms]);
    }

    public function bookings(Request $request, PropertyContext $context): JsonResponse
    {
        $user = $request->user();
        $scopeIds = $user->accessiblePropertyIds();

        if ($request->filled('property_id')) {
            $requestedId = (int) $request->input('property_id');
            $context->assertCanAccessProperty($user, $requestedId, 'bookings.view', 'api.bookings.list');
            $scopeIds = [$requestedId];
        }

        $bookings = Booking::query()
            ->with(['guest', 'property:id,code,name', 'items.roomType:id,name'])
            ->whereIn('property_id', $scopeIds)
            ->latest()
            ->paginate(25);

        return response()->json(['success' => true, 'data' => $bookings]);
    }

    public function showBooking(Request $request, Booking $booking, PropertyContext $context): JsonResponse
    {
        $context->assertCanAccessProperty($request->user(), $booking->property_id, 'bookings.view', 'api.bookings.show');

        return response()->json([
            'success' => true,
            'data' => $booking->load(['guest', 'items.room', 'items.bed', 'items.roomType', 'folio.items', 'payments', 'invoices']),
        ]);
    }

    public function createBooking(Request $request, PropertyContext $context, BookingService $bookingService): JsonResponse
    {
        $validated = $request->validate([
            'property_id' => ['required', 'exists:properties,id'],
            'room_type_id' => ['required', 'exists:room_types,id'],
            'check_in_date' => ['required', 'date'],
            'check_out_date' => ['required', 'date', 'after:check_in_date'],
            'quantity' => ['nullable', 'integer', 'min:1'],
            'adults' => ['required', 'integer', 'min:1'],
            'status' => ['nullable', 'string'],
            'channel' => ['nullable', 'string'],
            'guest.full_name' => ['required', 'string'],
            'guest.phone' => ['required', 'string'],
            'guest.email' => ['nullable', 'email'],
            'guest.state' => ['nullable', 'string'],
            'pricing_override' => ['nullable', 'array'],
            'pricing_override.mode' => ['nullable', 'in:standard,custom_tariff,inclusive_gst,without_gst'],
            'pricing_override.amount' => ['nullable', 'numeric', 'min:0'],
            'pricing_override.amount_basis' => ['nullable', 'in:full_stay,per_night'],
            'pricing_override.gst_rate' => ['nullable'],
        ]);

        $context->assertCanAccessProperty($request->user(), (int) $validated['property_id'], 'bookings.create', 'api.bookings.create');
        $booking = $bookingService->createBooking($validated, $request->user());

        return response()->json(['success' => true, 'data' => $booking], 201);
    }

    public function updateBookingPricing(
        Request $request,
        Booking $booking,
        PropertyContext $context,
        BookingService $bookingService
    ): JsonResponse {
        $user = $request->user();
        abort_unless(
            $user && ($user->hasPermission('bookings.modify', $booking->property_id) || $user->hasPermission('finance.collect', $booking->property_id)),
            403
        );
        $context->assertCanAccessProperty($user, $booking->property_id, 'bookings.view', 'api.bookings.pricing');

        $validated = $request->validate([
            'mode' => ['required', 'in:standard,custom_tariff,inclusive_gst,without_gst'],
            'amount' => ['nullable', 'numeric', 'min:0'],
            'amount_basis' => ['nullable', 'in:full_stay,per_night'],
            'gst_rate' => ['nullable'],
            'reason' => ['nullable', 'string', 'max:180'],
        ]);

        $updated = $bookingService->updateBookingPricing(
            $booking,
            [
                'mode' => $validated['mode'],
                'amount' => $validated['amount'] ?? null,
                'amount_basis' => $validated['amount_basis'] ?? ($validated['mode'] === 'custom_tariff' ? 'per_night' : 'full_stay'),
                'gst_rate' => $validated['gst_rate'] ?? 'auto',
            ],
            $user,
            (string) ($validated['reason'] ?? 'Staff API tariff / GST adjustment')
        );

        return response()->json(['success' => true, 'data' => $updated]);
    }

    public function checkIn(Request $request, Booking $booking, PropertyContext $context, GuestCrmService $crm): JsonResponse
    {
        $context->assertCanAccessProperty($request->user(), $booking->property_id, 'frontdesk.checkin', 'api.bookings.checkin');
        $updated = $crm->checkIn($booking, $request->user(), (bool) $request->boolean('override_dirty'));

        return response()->json(['success' => true, 'data' => $updated]);
    }

    public function checkOut(Request $request, Booking $booking, PropertyContext $context, GuestCrmService $crm): JsonResponse
    {
        $context->assertCanAccessProperty($request->user(), $booking->property_id, 'frontdesk.checkout', 'api.bookings.checkout');
        $updated = $crm->checkOut($booking, $request->user(), (bool) $request->boolean('allow_unsettled'));

        return response()->json(['success' => true, 'data' => $updated]);
    }

    public function invoices(Request $request, PropertyContext $context): JsonResponse
    {
        $user = $request->user();
        $scopeIds = $user->accessiblePropertyIds();
        $checkId = $request->filled('property_id') ? (int) $request->input('property_id') : ($scopeIds[0] ?? null);

        if ($checkId && ! $user->hasPermission('finance.view', $checkId)) {
            return response()->json(['success' => false, 'message' => 'Forbidden: finance access denied.'], 403);
        }

        if ($request->filled('property_id')) {
            $context->assertCanAccessProperty($user, (int) $request->input('property_id'), 'finance.view', 'api.invoices');
            $scopeIds = [(int) $request->input('property_id')];
        }

        $invoices = Invoice::query()
            ->with(['property:id,code,name', 'guest:id,full_name'])
            ->whereIn('property_id', $scopeIds)
            ->latest()
            ->paginate(25);

        return response()->json(['success' => true, 'data' => $invoices]);
    }

    public function kpis(Request $request, PropertyContext $context, ReportingService $reports): JsonResponse
    {
        $user = $request->user();
        $scopeIds = $user->accessiblePropertyIds();
        if ($request->filled('property_id')) {
            $propId = (int) $request->input('property_id');
            $context->assertCanAccessProperty($user, $propId, 'reports.view', 'api.reports.kpis');
            $scopeIds = [$propId];
        } elseif (! $user->hasPermission('reports.view', $scopeIds[0] ?? null)) {
            return response()->json(['success' => false, 'message' => 'Forbidden: reporting permission required.'], 403);
        }

        $from = $request->filled('from') ? Carbon::parse($request->string('from')) : now()->startOfMonth();
        $to = $request->filled('to') ? Carbon::parse($request->string('to')) : now()->endOfMonth();

        return response()->json([
            'success' => true,
            'data' => $reports->kpiSummary($scopeIds, $from, $to),
        ]);
    }
}
