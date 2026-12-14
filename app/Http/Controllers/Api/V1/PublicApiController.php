<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Mail\ConciergeEnquiryAckMail;
use App\Models\ContactEnquiry;
use App\Models\Coupon;
use App\Models\Organization;
use App\Models\Property;
use App\Models\RatePlan;
use App\Models\Review;
use App\Models\RoomType;
use App\Services\AvailabilityService;
use App\Services\BookingService;
use App\Services\CmsContentService;
use App\Services\GoogleOAuthConfigService;
use App\Services\ModuleManagerService;
use App\Services\PricingService;
use App\Services\SystemSettingsAndUpdateService;
use App\Services\ThemeManagerService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Throwable;

class PublicApiController extends Controller
{
    public function health(): JsonResponse
    {
        $dbOk = true;
        try {
            DB::select('SELECT 1');
        } catch (Throwable) {
            $dbOk = false;
        }

        return response()->json([
            'success' => $dbOk,
            'message' => $dbOk ? 'HCN Hospitality API v1 healthy' : 'Database connection degraded',
            'data' => [
                'status' => $dbOk ? 'ok' : 'degraded',
                'timestamp' => now()->toIso8601String(),
                'version' => 'v1',
            ],
        ], $dbOk ? 200 : 503);
    }

    public function systemVersion(Request $request, SystemSettingsAndUpdateService $systemSettings): JsonResponse
    {
        $org = Organization::query()->first();
        $clientVersion = $request->filled('client_version') ? (string) $request->string('client_version') : null;
        $clientBuild = $request->filled('client_build') ? (int) $request->integer('client_build') : null;

        return response()->json([
            'success' => true,
            'message' => 'Platform & mobile app version status retrieved.',
            'data' => $systemSettings->checkForUpdates($org?->id, $clientVersion, $clientBuild, false),
        ]);
    }

    public function theme(ThemeManagerService $themes): JsonResponse
    {
        $org = Organization::query()->first();

        return response()->json([
            'success' => true,
            'message' => 'Active platform theme tokens retrieved.',
            'data' => $themes->publicThemePayload($org?->id),
        ]);
    }

    public function bootstrap(
        Request $request,
        CmsContentService $cms,
        GoogleOAuthConfigService $googleConfig,
        ModuleManagerService $modules,
        ThemeManagerService $themes,
        SystemSettingsAndUpdateService $systemSettings
    ): JsonResponse {
        $org = Organization::query()->first();

        $properties = Property::query()
            ->active()
            ->with([
                'amenities',
                'roomTypes' => fn ($q) => $q->where('is_active', true)->with(['rooms.beds', 'cancellationPolicy', 'ratePlans' => fn ($rp) => $rp->where('is_active', true)]),
            ])
            ->withCount(['reviews as published_reviews_count' => fn ($q) => $q->where('is_published', true)])
            ->orderByDesc('is_featured')
            ->get()
            ->map(function (Property $p) {
                $minRate = $p->roomTypes->min('base_rate') ?? 0;
                $mappedTypes = $p->roomTypes->map(fn (RoomType $rt) => array_merge($rt->toArray(), [
                    'gallery_images' => $rt->allGalleryImages(),
                ]))->all();
                $arr = $p->toArray();
                $arr['room_types'] = $mappedTypes;
                $rawLogo = trim((string) ($p->logo_path ?? ''));

                return array_merge($arr, [
                    'logo_url' => $rawLogo !== '' ? (str_starts_with($rawLogo, 'http') ? $rawLogo : url($rawLogo)) : null,
                    'gallery_images' => collect($p->allGalleryImages())->map(fn ($img) => str_starts_with((string) $img, 'http') ? $img : url((string) $img))->values()->all(),
                    'type_label' => $p->type?->label(),
                    'inventory_mode_label' => $p->inventory_mode?->label(),
                    'has_swimming_pool' => $p->hasSwimmingPool(),
                    'starting_rate' => (float) $minRate,
                    'whatsapp_url' => $p->whatsappClickToChatUrl("Namaskar {$p->name}, I would like assistance planning my stay."),
                ]);
            });

        $coupons = Coupon::query()
            ->where('is_active', true)
            ->where('is_public', true)
            ->orderBy('id')
            ->get();

        $reviews = Review::query()
            ->where('is_published', true)
            ->with('property:id,name,slug,area')
            ->latest('id')
            ->limit(15)
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'HCN Hospitality platform bootstrap loaded.',
            'data' => [
                'organization' => $org,
                'theme' => $themes->publicThemePayload($org?->id),
                'cms' => [
                    'global_bar' => $cms->getSection('global_bar'),
                    'home_hero' => $cms->getSection('home_hero'),
                    'home_marquee' => $cms->getSection('home_marquee'),
                    'home_stats' => $cms->getSection('home_stats'),
                    'home_pillars' => $cms->getSection('home_pillars'),
                    'home_experiences' => $cms->getSection('home_experiences'),
                    'home_craft' => $cms->getSection('home_craft'),
                    'home_comparison' => $cms->getSection('home_comparison'),
                    'about_story' => $cms->getSection('about_story'),
                    'faqs' => $cms->getSection('faqs'),
                    'policies' => $cms->getSection('policies'),
                ],
                'properties' => $properties,
                'coupons' => $coupons,
                'reviews' => $reviews,
                'auth_config' => [
                    'google_enabled' => $googleConfig->isLiveConfigured() || $googleConfig->isSandboxAvailable(),
                    'google_live_configured' => $googleConfig->isLiveConfigured(),
                    'google_client_id' => $googleConfig->clientId(),
                    'google_android_client_id' => $googleConfig->androidClientId(),
                    'google_ios_client_id' => $googleConfig->iosClientId(),
                    'google_sandbox_available' => $googleConfig->isSandboxAvailable(),
                    'requires_email_verification' => true,
                ],
                'modules' => $modules->publicBootstrapFlags($org?->id),
                'modules_meta' => $modules->publicModulesMetadata($org?->id),
                'system_version' => $systemSettings->checkForUpdates(
                    $org?->id,
                    $request->filled('client_version') ? (string) $request->string('client_version') : null,
                    $request->filled('client_build') ? (int) $request->integer('client_build') : null,
                    false
                ),
                'dining_and_activities' => $modules->isActive(ModuleManagerService::MODULE_DINING_ACTIVITIES, $org?->id)
                    ? $modules->diningService()?->publicCatalogPayload($org?->id)
                    : null,
                'google_business_reviews' => $modules->isActive(ModuleManagerService::MODULE_GOOGLE_REVIEWS, $org?->id)
                    ? $modules->googleReviewsService()?->publicShowcaseData($org?->id)
                    : null,
                'parking_and_gatepass' => $modules->isActive(ModuleManagerService::MODULE_PARKING_GATEPASS, $org?->id)
                    ? $modules->parkingGatepassService()?->publicBootstrapPayload($org?->id)
                    : null,
                'indian_payment_gateways' => $modules->isActive(ModuleManagerService::MODULE_INDIAN_PAYMENTS, $org?->id)
                    ? $modules->indianPaymentsService()?->publicMethodsPayload($org?->id)
                    : null,
                'seo_and_blog' => $modules->isActive(ModuleManagerService::MODULE_SEO_BLOG, $org?->id)
                    ? [
                        'enabled' => true,
                        'featured_posts' => $modules->seoBlogService()?->publicPostsPayload(null, null, 6) ?? [],
                    ]
                    : null,
                'developer_credit' => [
                    'label' => 'Developed and designed by ATA ANALYTIQ PVT LTD',
                    'url' => 'https://ataanalytiqpvt.com/',
                ],
            ],
        ]);
    }

    public function properties(Request $request): JsonResponse
    {
        $search = trim((string) $request->string('search'));
        $mode = trim((string) $request->string('mode'));

        $properties = Property::query()
            ->active()
            ->with(['amenities', 'roomTypes' => fn ($q) => $q->where('is_active', true)->with('cancellationPolicy')])
            ->when($request->filled('area'), fn ($q) => $q->where('area', 'like', '%'.$request->string('area').'%'))
            ->when($request->filled('type'), fn ($q) => $q->where('type', $request->string('type')))
            ->when(in_array($mode, ['room', 'bed'], true), fn ($q) => $q->where('inventory_mode', $mode))
            ->when($search !== '', function ($q) use ($search): void {
                $q->where(function ($inner) use ($search): void {
                    $inner->where('name', 'like', "%{$search}%")
                        ->orWhere('area', 'like', "%{$search}%")
                        ->orWhere('short_summary', 'like', "%{$search}%");
                });
            })
            ->orderByDesc('is_featured')
            ->get()
            ->map(function (Property $p) {
                $rawLogo = trim((string) ($p->logo_path ?? ''));

                return array_merge($p->toArray(), [
                    'logo_url' => $rawLogo !== '' ? (str_starts_with($rawLogo, 'http') ? $rawLogo : url($rawLogo)) : null,
                    'gallery_images' => collect($p->allGalleryImages())->map(fn ($img) => str_starts_with((string) $img, 'http') ? $img : url((string) $img))->values()->all(),
                    'type_label' => $p->type?->label(),
                    'inventory_mode_label' => $p->inventory_mode?->label(),
                    'has_swimming_pool' => $p->hasSwimmingPool(),
                    'starting_rate' => (float) ($p->roomTypes->min('base_rate') ?? 0),
                    'whatsapp_url' => $p->whatsappClickToChatUrl("Namaskar {$p->name}, please assist with availability."),
                ]);
            });

        return response()->json([
            'success' => true,
            'message' => 'Active properties retrieved.',
            'data' => $properties,
        ]);
    }

    public function showProperty(string $slug, AvailabilityService $availability): JsonResponse
    {
        $property = Property::query()
            ->active()
            ->with([
                'taxProfile',
                'amenities',
                'roomTypes' => fn ($q) => $q->where('is_active', true)->with([
                    'rooms.beds',
                    'cancellationPolicy',
                    'ratePlans' => fn ($rp) => $rp->where('is_active', true),
                ]),
            ])
            ->where('slug', $slug)
            ->firstOrFail();

        $startDate = now()->startOfDay();
        $roomTypes = $property->roomTypes->map(function (RoomType $rt) use ($availability, $startDate) {
            $strip = $availability->sevenDayAvailabilityStrip($rt, $startDate);

            return array_merge($rt->toArray(), [
                'is_bed_inventory' => $rt->isBedInventory(),
                'gallery_images' => $rt->allGalleryImages(),
                'seven_day_strip' => $strip,
            ]);
        });

        $reviews = Review::query()
            ->where('property_id', $property->id)
            ->where('is_published', true)
            ->latest('id')
            ->get();

        $rawPropLogo = trim((string) ($property->logo_path ?? ''));

        return response()->json([
            'success' => true,
            'message' => 'Property microsite loaded.',
            'data' => array_merge($property->toArray(), [
                'logo_url' => $rawPropLogo !== '' ? (str_starts_with($rawPropLogo, 'http') ? $rawPropLogo : url($rawPropLogo)) : null,
                'gallery_images' => collect($property->allGalleryImages())->map(fn ($img) => str_starts_with((string) $img, 'http') ? $img : url((string) $img))->values()->all(),
                'type_label' => $property->type?->label(),
                'inventory_mode_label' => $property->inventory_mode?->label(),
                'room_types' => $roomTypes,
                'reviews' => $reviews,
                'whatsapp_url' => $property->whatsappClickToChatUrl("Namaskar {$property->name}, I would like to enquire about a stay."),
            ]),
        ]);
    }

    public function showRoomType(string $propertySlug, string $roomSlug, AvailabilityService $availability): JsonResponse
    {
        $property = Property::query()->active()->with(['amenities', 'taxProfile'])->where('slug', $propertySlug)->firstOrFail();
        $roomType = RoomType::query()
            ->where('property_id', $property->id)
            ->where('slug', $roomSlug)
            ->where('is_active', true)
            ->with(['rooms.beds', 'cancellationPolicy', 'ratePlans' => fn ($rp) => $rp->where('is_active', true)])
            ->firstOrFail();

        $strip = $availability->sevenDayAvailabilityStrip($roomType, now()->startOfDay());

        return response()->json([
            'success' => true,
            'message' => 'Room / pod category details retrieved.',
            'data' => [
                'property' => $property,
                'room_type' => array_merge($roomType->toArray(), [
                    'is_bed_inventory' => $roomType->isBedInventory(),
                    'gallery_images' => $roomType->allGalleryImages(),
                    'seven_day_strip' => $strip,
                ]),
            ],
        ]);
    }

    public function availability(Request $request, string $slug, AvailabilityService $availability, PricingService $pricing): JsonResponse
    {
        $validated = $request->validate([
            'check_in' => ['required', 'date', 'after_or_equal:today'],
            'check_out' => ['required', 'date', 'after:check_in'],
            'adults' => ['nullable', 'integer', 'min:1', 'max:20'],
            'children' => ['nullable', 'integer', 'min:0', 'max:10'],
            'inventory_unit' => ['nullable', 'in:room,bed'],
            'guest_state' => ['nullable', 'string', 'max:80'],
        ]);

        $property = Property::query()->active()->with('taxProfile')->where('slug', $slug)->firstOrFail();
        $checkIn = Carbon::parse($validated['check_in']);
        $checkOut = Carbon::parse($validated['check_out']);

        $results = $availability->searchPropertyAvailability(
            $property,
            $checkIn,
            $checkOut,
            (int) ($validated['adults'] ?? 1),
            (int) ($validated['children'] ?? 0),
            $validated['inventory_unit'] ?? null
        )->map(function (array $entry) use ($property, $checkIn, $checkOut, $validated, $pricing) {
            $quote = $pricing->calculateQuote(
                $property,
                $entry['room_type'],
                $checkIn,
                $checkOut,
                1,
                (int) ($validated['adults'] ?? 1),
                (int) ($validated['children'] ?? 0),
                0,
                null,
                null,
                $validated['guest_state'] ?? null
            );

            return [
                'room_type' => $entry['room_type'],
                'available_count' => $entry['available_count'],
                'quote' => $quote,
            ];
        });

        return response()->json([
            'success' => true,
            'message' => 'Availability computed.',
            'data' => [
                'property' => $property->only(['id', 'code', 'slug', 'name', 'area', 'city', 'currency']),
                'results' => $results,
            ],
        ]);
    }

    public function quote(Request $request, PricingService $pricing): JsonResponse
    {
        $validated = $request->validate([
            'property_id' => ['required', 'exists:properties,id'],
            'room_type_id' => ['required', 'exists:room_types,id'],
            'check_in' => ['required', 'date'],
            'check_out' => ['required', 'date', 'after:check_in'],
            'quantity' => ['nullable', 'integer', 'min:1', 'max:20'],
            'adults' => ['nullable', 'integer', 'min:1', 'max:40'],
            'children' => ['nullable', 'integer', 'min:0', 'max:20'],
            'rate_plan_id' => ['nullable', 'exists:rate_plans,id'],
            'coupon_code' => ['nullable', 'string', 'max:40'],
            'guest_state' => ['nullable', 'string', 'max:80'],
        ]);

        $property = Property::query()->active()->with('taxProfile')->findOrFail($validated['property_id']);
        $roomType = RoomType::query()->where('property_id', $property->id)->findOrFail($validated['room_type_id']);
        $ratePlan = ! empty($validated['rate_plan_id']) ? RatePlan::query()->find($validated['rate_plan_id']) : null;

        $quote = $pricing->calculateQuote(
            $property,
            $roomType,
            Carbon::parse($validated['check_in']),
            Carbon::parse($validated['check_out']),
            (int) ($validated['quantity'] ?? 1),
            (int) ($validated['adults'] ?? 1),
            (int) ($validated['children'] ?? 0),
            0,
            $ratePlan,
            $validated['coupon_code'] ?? null,
            $validated['guest_state'] ?? null
        );

        return response()->json(['success' => true, 'message' => 'Quote generated.', 'data' => $quote]);
    }

    public function createBooking(Request $request, BookingService $bookings): JsonResponse
    {
        $validated = $request->validate([
            'property_id' => ['required', 'exists:properties,id'],
            'room_type_id' => ['required', 'exists:room_types,id'],
            'rate_plan_id' => ['nullable', 'exists:rate_plans,id'],
            'check_in_date' => ['required', 'date'],
            'check_out_date' => ['required', 'date', 'after:check_in_date'],
            'quantity' => ['nullable', 'integer', 'min:1', 'max:20'],
            'adults' => ['required', 'integer', 'min:1', 'max:40'],
            'children' => ['nullable', 'integer', 'min:0', 'max:20'],
            'meal_plan' => ['nullable', 'string', 'max:32'],
            'extra_beds_count' => ['nullable', 'integer', 'min:0', 'max:10'],
            'early_checkin_requested' => ['nullable', 'boolean'],
            'late_checkout_requested' => ['nullable', 'boolean'],
            'pickup_drop_details' => ['nullable', 'string', 'max:190'],
            'purpose_of_stay' => ['nullable', 'string', 'max:64'],
            'id_proof_type' => ['nullable', 'string', 'max:40'],
            'id_proof_number' => ['nullable', 'string', 'max:64'],
            'channel' => ['nullable', 'string'],
            'status' => ['nullable', 'in:enquiry,hold,pending_confirmation'],
            'coupon_code' => ['nullable', 'string', 'max:40'],
            'special_requests' => ['nullable', 'string', 'max:500'],
            'idempotency_key' => ['nullable', 'string', 'max:100'],
            'guest.full_name' => ['required', 'string', 'max:150'],
            'guest.phone' => ['required', 'string', 'max:32'],
            'guest.email' => ['nullable', 'email', 'max:150'],
            'guest.state' => ['nullable', 'string', 'max:80'],
            'guest.company_name' => ['nullable', 'string', 'max:150'],
            'guest.company_gstin' => ['nullable', 'string', 'max:25'],
            'whatsapp_consent' => ['nullable', 'boolean'],
            'email_consent' => ['nullable', 'boolean'],
        ]);

        try {
            $booking = $bookings->createBooking($validated);

            return response()->json([
                'success' => true,
                'message' => 'Reservation request recorded.',
                'data' => $booking,
            ], 201);
        } catch (Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 409);
        }
    }

    public function offers(): JsonResponse
    {
        $coupons = Coupon::query()
            ->where('is_active', true)
            ->where('is_public', true)
            ->orderBy('id')
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Active offers retrieved.',
            'data' => $coupons,
        ]);
    }

    public function submitContact(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'property_id' => ['nullable', 'exists:properties,id'],
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'email' => ['nullable', 'email', 'max:150'],
            'phone' => ['required', 'string', 'min:7', 'max:32'],
            'subject' => ['required', 'string', 'max:150'],
            'message' => ['required', 'string', 'min:5', 'max:2000'],
        ]);

        $org = Organization::query()->first();
        $enquiry = ContactEnquiry::query()->create([
            'organization_id' => $org?->id,
            'property_id' => $validated['property_id'] ?? null,
            'name' => $validated['name'],
            'email' => $validated['email'] ?? null,
            'phone' => $validated['phone'],
            'subject' => $validated['subject'],
            'message' => $validated['message'],
            'status' => 'new',
        ]);

        try {
            if ($enquiry->email) {
                Mail::to($enquiry->email)->send(new ConciergeEnquiryAckMail($enquiry));
            }
        } catch (Throwable) {
        }

        $property = $enquiry->property_id ? Property::query()->find($enquiry->property_id) : Property::query()->active()->first();

        return response()->json([
            'success' => true,
            'message' => 'Concierge enquiry recorded. Our Kolkata reservations desk will connect shortly.',
            'data' => [
                'enquiry' => $enquiry,
                'whatsapp_url' => $property?->whatsappClickToChatUrl("Namaskar HCN Concierge, my enquiry regarding '{$enquiry->subject}' was logged by {$enquiry->name}."),
            ],
        ], 201);
    }
}
