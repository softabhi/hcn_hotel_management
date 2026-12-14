<?php

namespace Modules\DiningAndActivities\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\UserAuthToken;
use App\Services\CustomerAuthService;
use App\Services\ModuleManagerService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use InvalidArgumentException;
use Modules\DiningAndActivities\Models\ActivityBooking;
use Modules\DiningAndActivities\Models\RestaurantOrder;
use Modules\DiningAndActivities\Models\RestaurantTableBooking;
use Modules\DiningAndActivities\Services\DiningAndActivitiesService;

class DiningAndActivitiesApiController extends Controller
{
    public function __construct(
        private readonly ModuleManagerService $modules,
        private readonly DiningAndActivitiesService $dining,
    ) {}

    public function catalog(Request $request): JsonResponse
    {
        if (! $this->modules->isActive(ModuleManagerService::MODULE_DINING_ACTIVITIES)) {
            return $this->moduleDisabledResponse('Dining & Activities module is not installed or currently disabled.');
        }

        $customer = $this->resolveOptionalCustomer($request);
        $propertyId = $request->integer('property_id') ?: null;
        $payload = $this->dining->publicCatalogPayload(null, $propertyId);

        $stays = $this->dining->eligibleStaysForOrdering(
            $customer,
            $request->string('stay_booking_number')->toString() ?: null,
            $request->string('guest_phone')->toString() ?: null,
        );

        return response()->json([
            'success' => true,
            'message' => 'Dining, tables & activity catalog loaded.',
            'data' => array_merge($payload, [
                'eligible_stays' => $stays->values(),
            ]),
        ]);
    }

    public function runningOrders(Request $request): JsonResponse
    {
        if (! $this->modules->isActive(ModuleManagerService::MODULE_DINING_ACTIVITIES)) {
            return $this->moduleDisabledResponse('Dining & Activities module is not installed or currently disabled.');
        }

        $customer = $this->resolveOptionalCustomer($request);
        $propertyId = $request->integer('property_id') ?: null;
        $guestPhone = trim($request->string('guest_phone')->toString());
        $stayBookingNumber = trim($request->string('stay_booking_number')->toString());

        $query = RestaurantOrder::query()
            ->with(['items', 'kots', 'property:id,code,name'])
            ->whereNull('completed_at')
            ->whereNotIn('status', ['cancelled', 'completed']);

        if ($propertyId) {
            $query->where('property_id', $propertyId);
        }

        if ($customer) {
            $query->where(function ($q) use ($customer, $guestPhone): void {
                $q->where('user_id', $customer->id);
                if ($customer->guest_id) {
                    $q->orWhere('guest_id', $customer->guest_id);
                }
                if ($guestPhone !== '') {
                    $q->orWhere('guest_phone', $guestPhone);
                }
            });
        } elseif ($stayBookingNumber !== '') {
            $query->whereHas('stayBooking', fn ($q) => $q->where('booking_number', $stayBookingNumber));
        } elseif ($guestPhone !== '') {
            $query->where('guest_phone', $guestPhone);
        } else {
            return response()->json([
                'success' => true,
                'message' => 'Sign in or provide phone/booking number to view active running orders.',
                'data' => [],
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Active running food orders loaded.',
            'data' => $query->latest()->limit(20)->get(),
        ]);
    }

    public function placeFoodOrder(Request $request): JsonResponse
    {
        if (! $this->modules->isActive(ModuleManagerService::MODULE_DINING_ACTIVITIES)) {
            return $this->moduleDisabledResponse('Dining & Activities module is not installed or currently disabled.');
        }

        $validated = $request->validate([
            'property_id' => ['required', 'integer', 'exists:properties,id'],
            'stay_booking_id' => ['nullable', 'integer', 'exists:bookings,id'],
            'stay_booking_number' => ['nullable', 'string', 'max:40'],
            'activity_booking_id' => ['nullable', 'integer', 'exists:activity_bookings,id'],
            'order_type' => ['required', 'string', 'max:40'],
            'delivery_zone_code' => ['required', 'string', 'max:40'],
            'delivery_location_label' => ['required', 'string', 'max:160'],
            'payment_mode' => ['required', 'in:running_tab,post_to_folio,upi,card,cash,pay_at_venue'],
            'guest_name' => ['nullable', 'string', 'max:120'],
            'guest_phone' => ['nullable', 'string', 'max:40'],
            'guest_email' => ['nullable', 'email', 'max:160'],
            'special_instructions' => ['nullable', 'string', 'max:500'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.menu_item_id' => ['required', 'integer', 'exists:restaurant_menu_items,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:30'],
            'items.*.variant_name' => ['nullable', 'string', 'max:80'],
            'items.*.addons' => ['nullable', 'array'],
            'items.*.selected_addons' => ['nullable', 'array'],
            'items.*.notes' => ['nullable', 'string', 'max:180'],
        ]);

        $customer = $this->resolveOptionalCustomer($request);

        try {
            $order = $this->dining->placeFoodOrder($validated, $customer);

            return response()->json([
                'success' => true,
                'message' => "Order {$order->order_number} placed for {$order->delivery_location_label}.",
                'data' => $order->load(['items', 'kots']),
            ], 201);
        } catch (InvalidArgumentException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    public function appendFoodOrderItems(Request $request, string $orderNumber): JsonResponse
    {
        if (! $this->modules->isActive(ModuleManagerService::MODULE_DINING_ACTIVITIES)) {
            return $this->moduleDisabledResponse('Dining & Activities module is not installed or currently disabled.');
        }

        $validated = $request->validate([
            'kitchen_notes' => ['nullable', 'string', 'max:400'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.menu_item_id' => ['required', 'integer', 'exists:restaurant_menu_items,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:30'],
            'items.*.variant_name' => ['nullable', 'string', 'max:80'],
            'items.*.addons' => ['nullable', 'array'],
            'items.*.selected_addons' => ['nullable', 'array'],
            'items.*.notes' => ['nullable', 'string', 'max:180'],
        ]);

        $order = RestaurantOrder::query()
            ->where('order_number', $orderNumber)
            ->firstOrFail();

        $customer = $this->resolveOptionalCustomer($request);

        try {
            $kot = $this->dining->appendItemsToOrder(
                $order,
                $validated['items'],
                $validated['kitchen_notes'] ?? null,
                $customer
            );

            return response()->json([
                'success' => true,
                'message' => "Added items via KOT {$kot->kot_number} (Batch #{$kot->batch_no}) to Order {$order->order_number}.",
                'data' => [
                    'kot' => $kot,
                    'order' => $order->fresh(['items', 'kots']),
                ],
            ]);
        } catch (InvalidArgumentException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    public function createTableBooking(Request $request): JsonResponse
    {
        if (! $this->modules->isActive(ModuleManagerService::MODULE_DINING_ACTIVITIES)) {
            return $this->moduleDisabledResponse('Dining & Activities module is not installed or currently disabled.');
        }

        $validated = $request->validate([
            'property_id' => ['required', 'integer', 'exists:properties,id'],
            'stay_booking_id' => ['nullable', 'integer', 'exists:bookings,id'],
            'reservation_date' => ['required', 'date'],
            'time_slot' => ['required', 'string', 'max:20'],
            'party_size' => ['required', 'integer', 'min:1', 'max:24'],
            'seating_zone' => ['required', 'string', 'max:40'],
            'occasion' => ['nullable', 'string', 'max:120'],
            'special_requests' => ['nullable', 'string', 'max:500'],
            'guest_name' => ['nullable', 'string', 'max:120'],
            'guest_phone' => ['nullable', 'string', 'max:40'],
            'guest_email' => ['nullable', 'email', 'max:160'],
        ]);

        $customer = $this->resolveOptionalCustomer($request);

        try {
            $booking = $this->dining->createTableBooking($validated, $customer);

            return response()->json([
                'success' => true,
                'message' => "Table reservation {$booking->booking_code} confirmed.",
                'data' => $booking,
            ], 201);
        } catch (InvalidArgumentException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    public function bookActivityPass(Request $request): JsonResponse
    {
        if (! $this->modules->isActive(ModuleManagerService::MODULE_DINING_ACTIVITIES)) {
            return $this->moduleDisabledResponse('Dining & Activities module is not installed or currently disabled.');
        }

        $validated = $request->validate([
            'property_activity_id' => ['required', 'integer', 'exists:property_activities,id'],
            'stay_booking_id' => ['nullable', 'integer', 'exists:bookings,id'],
            'activity_date' => ['required', 'date'],
            'time_slot' => ['required', 'string', 'max:30'],
            'participants' => ['required', 'integer', 'min:1', 'max:20'],
            'payment_mode' => ['required', 'in:post_to_folio,upi,card,cash,pay_at_venue'],
            'guest_name' => ['nullable', 'string', 'max:120'],
            'guest_phone' => ['nullable', 'string', 'max:40'],
            'guest_email' => ['nullable', 'email', 'max:160'],
            'special_notes' => ['nullable', 'string', 'max:400'],
        ]);

        $customer = $this->resolveOptionalCustomer($request);

        try {
            $pass = $this->dining->bookActivityPass($validated, $customer);

            return response()->json([
                'success' => true,
                'message' => "Activity pass {$pass->pass_number} confirmed.",
                'data' => $pass,
            ], 201);
        } catch (InvalidArgumentException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    public function guestExperiences(Request $request, CustomerAuthService $auth): JsonResponse
    {
        if (! $this->modules->isActive(ModuleManagerService::MODULE_DINING_ACTIVITIES)) {
            return $this->moduleDisabledResponse('Dining & Activities module is not installed or currently disabled.');
        }

        $user = $request->user();
        $bookingIds = $auth->bookingsForUserQuery($user)->pluck('id')->all();

        $orders = RestaurantOrder::query()
            ->with(['items', 'property:id,code,name'])
            ->where(function ($q) use ($user, $bookingIds): void {
                $q->where('user_id', $user->id);
                if ($user->guest_id) {
                    $q->orWhere('guest_id', $user->guest_id);
                }
                if (! empty($bookingIds)) {
                    $q->orWhereIn('stay_booking_id', $bookingIds);
                }
            })
            ->orderByDesc('id')
            ->limit(30)
            ->get();

        $tableBookings = RestaurantTableBooking::query()
            ->with(['table:id,table_code,name', 'property:id,code,name'])
            ->where(function ($q) use ($user, $bookingIds): void {
                $q->where('user_id', $user->id);
                if ($user->guest_id) {
                    $q->orWhere('guest_id', $user->guest_id);
                }
                if (! empty($bookingIds)) {
                    $q->orWhereIn('stay_booking_id', $bookingIds);
                }
            })
            ->orderByDesc('id')
            ->limit(30)
            ->get();

        $activityBookings = ActivityBooking::query()
            ->with(['activity:id,name,activity_type,zone_label', 'property:id,code,name'])
            ->where(function ($q) use ($user, $bookingIds): void {
                $q->where('user_id', $user->id);
                if ($user->guest_id) {
                    $q->orWhere('guest_id', $user->guest_id);
                }
                if (! empty($bookingIds)) {
                    $q->orWhereIn('stay_booking_id', $bookingIds);
                }
            })
            ->orderByDesc('id')
            ->limit(30)
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Guest dining orders, table reservations & activity passes loaded.',
            'data' => [
                'eligible_stays' => $this->dining->eligibleStaysForOrdering($user)->values(),
                'orders' => $orders,
                'table_bookings' => $tableBookings,
                'activity_bookings' => $activityBookings,
            ],
        ]);
    }

    private function resolveOptionalCustomer(Request $request): ?User
    {
        $bearer = $request->bearerToken();
        if (! $bearer) {
            return $request->user();
        }

        $hash = hash('sha256', $bearer);
        $tokenRow = UserAuthToken::query()
            ->with('user')
            ->where('token_hash', $hash)
            ->where(fn ($q) => $q->whereNull('expires_at')->orWhere('expires_at', '>', now()))
            ->first();

        if ($tokenRow?->user) {
            return $tokenRow->user;
        }

        return User::query()->where('api_token_hash', $hash)->first();
    }

    private function moduleDisabledResponse(string $message): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => $message,
        ], 403);
    }
}
