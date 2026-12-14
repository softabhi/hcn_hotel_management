<?php

namespace App\Livewire\PublicSite;

use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Models\Property;
use App\Models\Review;
use App\Services\BookingService;
use App\Services\CustomerAuthService;
use App\Services\GuestCrmService;
use App\Services\ModuleManagerService;
use App\Services\PaymentGatewayService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;
use Modules\DiningAndActivities\Models\ActivityBooking;
use Modules\DiningAndActivities\Models\RestaurantOrder;
use Modules\DiningAndActivities\Models\RestaurantTableBooking;
use Throwable;

#[Layout('layouts.public')]
#[Title('My Stays, Bills & GST Invoices | HCN Hospitality')]
class GuestPortalPage extends Component
{
    use WithFileUploads;

    public string $activeTab = 'stays';

    public ?int $selectedBookingId = null;

    public string $paymentScope = 'full_balance';

    public string $customAmount = '';

    public string $paymentMethod = 'upi';

    public ?string $flashMessage = null;

    public ?string $errorMessage = null;

    // Review form
    public ?int $reviewBookingId = null;

    public int $reviewRating = 5;

    public string $reviewTitle = '';

    public string $reviewComment = '';

    // Profile form
    public string $profileName = '';

    public string $profilePhone = '';

    public string $profileState = 'West Bengal';

    public string $profileCity = '';

    public string $profileAddress = '';

    public string $companyName = '';

    public string $companyGstin = '';

    public string $profilePhotoUrl = '';

    public $profilePhotoUpload = null;

    // Password change
    public string $newPassword = '';

    public string $newPassword_confirmation = '';

    // Modular Dining, Poolside Delivery, Table Booking & Swimming Pool Activities
    public ?int $portalStayBookingId = null;

    public string $portalDeliveryZone = 'room';

    public string $portalLocationLabel = '';

    public ?int $portalMenuItemId = null;

    public int $portalQty = 1;

    public string $portalPaymentMode = 'post_to_folio';

    public string $portalOrderNotes = '';

    public ?int $portalActivityId = null;

    public string $portalActivityDate = '';

    public string $portalActivitySlot = '09:00 AM';

    public int $portalActivityParticipants = 1;

    public string $portalActivityPaymentMode = 'post_to_folio';

    public ?int $portalTablePropertyId = null;

    public string $portalTableDate = '';

    public string $portalTableSlot = '20:00';

    public int $portalTablePartySize = 2;

    public string $portalTableZone = 'indoor_dining';

    public string $portalFeedbackMessage = '';

    public function mount(CustomerAuthService $auth): void
    {
        $user = Auth::user();
        if (! $user) {
            $this->redirectRoute('guest.login', navigate: true);

            return;
        }

        if ($user->isGuestAccount() && ! $user->hasVerifiedEmailAccount()) {
            session(['pending_verification_email' => $user->email]);
            $this->redirectRoute('verification.notice', navigate: true);

            return;
        }

        if ($user->isGuestAccount()) {
            $guest = $auth->ensureGuestProfileForUser($user);
            $this->profileName = $user->name;
            $this->profilePhone = $user->phone ?: $guest->phone;
            $this->profileState = $guest->state ?: 'West Bengal';
            $this->profileCity = (string) ($guest->city ?? '');
            $this->profileAddress = (string) ($guest->address_line ?? '');
            $this->companyName = (string) ($guest->company_name ?? '');
            $this->companyGstin = (string) ($guest->company_gstin ?? '');
            $this->profilePhotoUrl = (string) ($user->avatar_url ?: ($guest->profile_photo_path ?? ''));
        } else {
            $this->profileName = $user->name;
            $this->profilePhone = (string) ($user->phone ?? '');
            $this->profilePhotoUrl = (string) ($user->avatar_url ?? '');
        }

        if (session('status')) {
            $this->flashMessage = (string) session('status');
        }
    }

    public function selectForPayment(int $bookingId): void
    {
        $this->selectedBookingId = $bookingId;
        $this->paymentScope = 'full_balance';
        $this->activeTab = 'bills';
        $this->errorMessage = null;
    }

    public function payBookingBill(int $bookingId, CustomerAuthService $auth, PaymentGatewayService $gateway): void
    {
        $this->flashMessage = null;
        $this->errorMessage = null;

        $booking = $auth->bookingsForUserQuery(Auth::user())
            ->with(['property', 'guest'])
            ->where('id', $bookingId)
            ->firstOrFail();

        if ($booking->status === BookingStatus::Enquiry) {
            $this->errorMessage = 'WhatsApp enquiries must first be converted to an inventory hold or confirmed stay before bill payment.';

            return;
        }

        if ($booking->status === BookingStatus::Cancelled) {
            $this->errorMessage = 'Cancelled bookings cannot accept online payments.';

            return;
        }

        $balanceDue = round((float) $booking->balance_due, 2);
        if ($balanceDue <= 0.01) {
            $this->flashMessage = 'Booking '.$booking->booking_number.' is already settled in full.';

            return;
        }

        $amountToPay = match ($this->paymentScope) {
            'deposit' => min($balanceDue, max((float) $booking->deposit_required_amount, min($balanceDue, 1000.0))),
            'custom' => min($balanceDue, max(0.0, (float) $this->customAmount)),
            default => $balanceDue,
        };

        if ($amountToPay < 1.0) {
            $this->errorMessage = 'Enter a payment amount of at least ₹1.00.';

            return;
        }

        $session = $gateway->createCheckoutSession($booking, $amountToPay);

        $payload = json_encode([
            'event_id' => 'evt_portal_'.Str::random(12),
            'event_type' => 'payment.captured',
            'booking_number' => $booking->booking_number,
            'gateway_order_id' => $session['order_id'],
            'gateway_payment_id' => 'pay_portal_'.Str::random(10),
            'amount' => round($amountToPay, 2),
            'currency' => $booking->currency,
            'method' => $this->paymentMethod,
        ], JSON_THROW_ON_ERROR);

        $signature = $gateway->computeWebhookSignature($payload);
        $result = $gateway->handleVerifiedWebhook($session['provider'], $payload, $signature);

        $invNumber = $result['invoice']?->invoice_number ?? 'Tax Invoice';
        $this->flashMessage = 'Payment of ₹'.number_format($amountToPay, 2)." captured! GST Invoice {$invNumber} & Receipt emailed to ".Auth::user()->email.'.';
        $this->selectedBookingId = null;
        $this->customAmount = '';
    }

    public function cancelGuestBooking(int $bookingId, CustomerAuthService $auth, BookingService $bookings): void
    {
        $booking = $auth->bookingsForUserQuery(Auth::user())->where('id', $bookingId)->firstOrFail();

        try {
            $bookings->cancelBooking($booking, 'Cancelled by guest from portal', Auth::user());
            $this->flashMessage = 'Booking '.$booking->booking_number.' has been cancelled cleanly and inventory released.';
        } catch (Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function submitReview(CustomerAuthService $auth): void
    {
        $this->validate([
            'reviewBookingId' => ['required', 'integer'],
            'reviewRating' => ['required', 'integer', 'min:1', 'max:5'],
            'reviewTitle' => ['required', 'string', 'min:3', 'max:120'],
            'reviewComment' => ['required', 'string', 'min:10', 'max:1000'],
        ]);

        $booking = $auth->bookingsForUserQuery(Auth::user())->where('id', $this->reviewBookingId)->firstOrFail();

        Review::query()->create([
            'organization_id' => $booking->organization_id,
            'property_id' => $booking->property_id,
            'guest_id' => $booking->guest_id,
            'booking_id' => $booking->id,
            'rating' => $this->reviewRating,
            'title' => $this->reviewTitle,
            'comment' => $this->reviewComment,
            'reviewer_name' => Auth::user()->name,
            'is_verified' => true,
            'is_published' => true,
        ]);

        $this->reset(['reviewBookingId', 'reviewTitle', 'reviewComment']);
        $this->reviewRating = 5;
        $this->flashMessage = 'Thank you! Your verified review has been published on our Sanctuary showcase.';
    }

    public function updateProfile(CustomerAuthService $auth): void
    {
        $this->validate([
            'profileName' => ['required', 'string', 'min:2', 'max:120'],
            'profilePhone' => ['required', 'string', 'min:10', 'max:25'],
            'profileState' => ['required', 'string', 'max:80'],
            'profileCity' => ['nullable', 'string', 'max:80'],
            'profileAddress' => ['nullable', 'string', 'max:250'],
            'companyName' => ['nullable', 'string', 'max:150'],
            'companyGstin' => ['nullable', 'string', 'max:25'],
            'profilePhotoUrl' => ['nullable', 'string', 'max:500'],
            'profilePhotoUpload' => ['nullable', 'image', 'max:4096'],
        ]);

        $user = Auth::user();
        $normalizedPhone = app(GuestCrmService::class)->normalizePhone($this->profilePhone);

        $photoPath = trim($this->profilePhotoUrl) !== '' ? trim($this->profilePhotoUrl) : null;
        if ($this->profilePhotoUpload) {
            $stored = $this->profilePhotoUpload->store('avatars/guests', 'public');
            $photoPath = '/storage/'.ltrim($stored, '/');
            $this->profilePhotoUrl = $photoPath;
        }

        $user->update([
            'name' => $this->profileName,
            'phone' => $this->profilePhone,
            'normalized_phone' => $normalizedPhone,
            'avatar_url' => $photoPath,
        ]);

        $guest = $auth->ensureGuestProfileForUser($user);
        $guest->update([
            'full_name' => $this->profileName,
            'profile_photo_path' => $photoPath,
            'phone' => $this->profilePhone,
            'normalized_phone' => $normalizedPhone,
            'state' => $this->profileState,
            'city' => $this->profileCity ?: null,
            'address_line' => $this->profileAddress ?: null,
            'company_name' => $this->companyName ?: null,
            'company_gstin' => $this->companyGstin ? strtoupper($this->companyGstin) : null,
        ]);

        $this->profilePhotoUpload = null;
        $this->flashMessage = 'Your guest profile, avatar photo & corporate GST billing preferences have been saved.';
    }

    public function removeProfilePhoto(CustomerAuthService $auth): void
    {
        $user = Auth::user();
        $this->profilePhotoUpload = null;
        $this->profilePhotoUrl = '';
        $user->update(['avatar_url' => null]);
        if ($user->isGuestAccount()) {
            $guest = $auth->ensureGuestProfileForUser($user);
            $guest->update(['profile_photo_path' => null]);
        }
        $this->flashMessage = 'Your profile photo has been removed.';
    }

    public function updatePassword(): void
    {
        $this->validate([
            'newPassword' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        Auth::user()->update(['password' => Hash::make($this->newPassword)]);
        $this->reset(['newPassword', 'newPassword_confirmation']);
        $this->flashMessage = 'Your password has been updated securely.';
    }

    public function openDiningForStay(
        int $stayId,
        string $zone = 'room',
        ?CustomerAuthService $auth = null,
        ?ModuleManagerService $modules = null
    ): void {
        $modules ??= app(ModuleManagerService::class);
        $auth ??= app(CustomerAuthService::class);
        if (! $modules->isActive(ModuleManagerService::MODULE_DINING_ACTIVITIES)) {
            $this->portalFeedbackMessage = 'Dining & Activities module is currently inactive.';

            return;
        }

        $user = Auth::user();
        $stay = $auth->bookingsForUserQuery($user)
            ->with(['property', 'items.room', 'items.bed'])
            ->find($stayId);

        if ($stay) {
            $this->portalStayBookingId = $stay->id;
            $this->portalTablePropertyId = $stay->property_id;
            $this->portalDeliveryZone = $zone;
            $unitText = $stay->items->map(function ($item) {
                if ($item->bed) {
                    return 'Pod '.$item->bed->bed_code;
                }
                if ($item->room) {
                    return 'Room '.$item->room->room_number;
                }

                return 'Suite';
            })->filter()->implode(', ');

            $this->portalLocationLabel = match ($zone) {
                'swimming_pool' => 'Swimming Poolside Lounger Deck',
                'activity_zone' => 'Spa / Wellness Activity Lounge',
                'hostel_pod' => $unitText ?: 'Hostel Dorm Pod',
                default => $unitText ?: 'Guest Room Doorstep',
            };
        }

        $this->activeTab = 'dining';
        $this->portalFeedbackMessage = '';
    }

    public function placePortalFoodOrder(
        CustomerAuthService $auth,
        ModuleManagerService $modules
    ): void {
        $dining = $modules->diningService();
        if (! $dining || ! $modules->isActive(ModuleManagerService::MODULE_DINING_ACTIVITIES)) {
            $this->addError('portalFood', 'Dining & Activities module is not enabled.');

            return;
        }

        $this->validate([
            'portalStayBookingId' => ['nullable', 'integer'],
            'portalMenuItemId' => ['required', 'integer'],
            'portalQty' => ['required', 'integer', 'min:1', 'max:20'],
            'portalDeliveryZone' => ['required', 'string'],
            'portalLocationLabel' => ['required', 'string', 'max:160'],
            'portalPaymentMode' => ['required', 'in:post_to_folio,upi,cash,pay_at_venue'],
        ]);

        $user = Auth::user();
        $stay = $this->portalStayBookingId
            ? $auth->bookingsForUserQuery($user)->find($this->portalStayBookingId)
            : null;

        $propertyId = $stay?->property_id ?: ($this->portalTablePropertyId ?: Property::query()->active()->value('id'));
        $orderType = match ($this->portalDeliveryZone) {
            'swimming_pool' => 'poolside_delivery',
            'hostel_pod', 'hostel_cafe' => 'hostel_delivery',
            'activity_zone' => 'activity_zone',
            'room' => 'room_service',
            default => 'dine_in',
        };

        try {
            $order = $dining->placeFoodOrder([
                'property_id' => $propertyId,
                'stay_booking_id' => $stay?->id,
                'order_type' => $orderType,
                'delivery_zone_code' => $this->portalDeliveryZone,
                'delivery_location_label' => $this->portalLocationLabel,
                'payment_mode' => $stay ? $this->portalPaymentMode : ($this->portalPaymentMode === 'post_to_folio' ? 'pay_at_venue' : $this->portalPaymentMode),
                'special_instructions' => $this->portalOrderNotes ?: null,
                'items' => [
                    [
                        'menu_item_id' => (int) $this->portalMenuItemId,
                        'quantity' => (int) $this->portalQty,
                    ],
                ],
            ], $user);

            $this->portalOrderNotes = '';
            $this->portalFeedbackMessage = "Order {$order->order_number} confirmed for {$order->delivery_location_label}!".($order->payment_mode === 'post_to_folio' ? ' Added directly to your Stay Folio.' : '');
        } catch (Throwable $e) {
            $this->addError('portalFood', $e->getMessage());
        }
    }

    public function bookPortalTable(
        CustomerAuthService $auth,
        ModuleManagerService $modules
    ): void {
        $dining = $modules->diningService();
        if (! $dining || ! $modules->isActive(ModuleManagerService::MODULE_DINING_ACTIVITIES)) {
            $this->addError('portalTable', 'Dining & Activities module is not enabled.');

            return;
        }

        $this->validate([
            'portalTablePropertyId' => ['required', 'integer'],
            'portalTableDate' => ['required', 'date'],
            'portalTableSlot' => ['required', 'string', 'max:20'],
            'portalTablePartySize' => ['required', 'integer', 'min:1', 'max:20'],
            'portalTableZone' => ['required', 'string'],
        ]);

        $user = Auth::user();
        $stay = $this->portalStayBookingId
            ? $auth->bookingsForUserQuery($user)->find($this->portalStayBookingId)
            : null;

        try {
            $tbl = $dining->createTableBooking([
                'property_id' => (int) $this->portalTablePropertyId,
                'stay_booking_id' => $stay?->id,
                'reservation_date' => $this->portalTableDate,
                'time_slot' => $this->portalTableSlot,
                'party_size' => (int) $this->portalTablePartySize,
                'seating_zone' => $this->portalTableZone,
            ], $user);

            $this->portalFeedbackMessage = "Table reservation {$tbl->booking_code} confirmed for {$tbl->party_size} guests on {$tbl->reservation_date->toDateString()} at {$tbl->time_slot}.";
        } catch (Throwable $e) {
            $this->addError('portalTable', $e->getMessage());
        }
    }

    public function bookPortalActivity(
        CustomerAuthService $auth,
        ModuleManagerService $modules
    ): void {
        $dining = $modules->diningService();
        if (! $dining || ! $modules->isActive(ModuleManagerService::MODULE_DINING_ACTIVITIES)) {
            $this->addError('portalActivity', 'Dining & Activities module is not enabled.');

            return;
        }

        $this->validate([
            'portalActivityId' => ['required', 'integer'],
            'portalActivityDate' => ['required', 'date'],
            'portalActivitySlot' => ['required', 'string', 'max:30'],
            'portalActivityParticipants' => ['required', 'integer', 'min:1', 'max:12'],
            'portalActivityPaymentMode' => ['required', 'in:post_to_folio,upi,cash,pay_at_venue'],
        ]);

        $user = Auth::user();
        $stay = $this->portalStayBookingId
            ? $auth->bookingsForUserQuery($user)->find($this->portalStayBookingId)
            : null;

        try {
            $actBooking = $dining->bookActivityPass([
                'property_activity_id' => (int) $this->portalActivityId,
                'stay_booking_id' => $stay?->id,
                'activity_date' => $this->portalActivityDate,
                'time_slot' => $this->portalActivitySlot,
                'participants' => (int) $this->portalActivityParticipants,
                'payment_mode' => $stay ? $this->portalActivityPaymentMode : ($this->portalActivityPaymentMode === 'post_to_folio' ? 'pay_at_venue' : $this->portalActivityPaymentMode),
            ], $user);

            $this->portalFeedbackMessage = "Activity pass {$actBooking->pass_number} confirmed for {$actBooking->activity_date->toDateString()} ({$actBooking->time_slot}).";
        } catch (Throwable $e) {
            $this->addError('portalActivity', $e->getMessage());
        }
    }

    public function render(CustomerAuthService $auth)
    {
        $user = Auth::user();
        $bookings = $auth->bookingsForUserQuery($user)
            ->with(['property', 'items.roomType', 'items.room', 'items.bed', 'folio.items', 'payments.receipt', 'invoices.lines'])
            ->orderByDesc('created_at')
            ->get();

        $invoices = $bookings->flatMap(fn (Booking $b) => $b->invoices)->sortByDesc('id')->values();
        $totalDue = round((float) $bookings->whereNotIn('status', [BookingStatus::Cancelled, BookingStatus::Enquiry])->sum('balance_due'), 2);
        $totalPaid = round((float) $bookings->sum('paid_amount'), 2);

        $modules = app(ModuleManagerService::class);
        $diningModuleActive = $modules->isActive(ModuleManagerService::MODULE_DINING_ACTIVITIES);
        if (! $diningModuleActive && $this->activeTab === 'dining') {
            $this->activeTab = 'stays';
        }

        $diningCatalog = ['menu_items' => collect(), 'activities' => collect(), 'delivery_zones' => [], 'seating_zones' => []];
        $eligibleStays = collect();
        $portalOrders = collect();
        $portalTableBookings = collect();
        $portalActivityBookings = collect();
        $allProperties = collect();

        if ($diningModuleActive && ($diningService = $modules->diningService())) {
            $diningCatalog = $diningService->publicCatalogPayload();
            $eligibleStays = $diningService->eligibleStaysForOrdering($user);
            $allProperties = Property::query()->active()->orderBy('name')->get(['id', 'code', 'name', 'inventory_mode']);

            if ($this->portalActivityDate === '') {
                $this->portalActivityDate = now()->toDateString();
            }
            if ($this->portalTableDate === '') {
                $this->portalTableDate = now()->toDateString();
            }
            if (! $this->portalStayBookingId && $eligibleStays->isNotEmpty()) {
                $firstStay = $eligibleStays->first();
                $this->portalStayBookingId = (int) $firstStay['id'];
                if ($this->portalLocationLabel === '') {
                    $this->portalLocationLabel = (string) ($firstStay['unit_label'] ?? 'Guest Room');
                }
                if (! $this->portalTablePropertyId) {
                    $this->portalTablePropertyId = (int) ($firstStay['property_id'] ?? 0);
                }
            }
            if (! $this->portalTablePropertyId && $allProperties->isNotEmpty()) {
                $this->portalTablePropertyId = (int) $allProperties->first()->id;
            }
            if (! $this->portalMenuItemId && collect($diningCatalog['menu_items'])->isNotEmpty()) {
                $this->portalMenuItemId = (int) collect($diningCatalog['menu_items'])->first()['id'];
            }
            if (! $this->portalActivityId && collect($diningCatalog['activities'])->isNotEmpty()) {
                $this->portalActivityId = (int) collect($diningCatalog['activities'])->first()['id'];
            }

            $bookingIds = $bookings->pluck('id')->all();
            $portalOrders = RestaurantOrder::query()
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
                ->limit(25)
                ->get();

            $portalTableBookings = RestaurantTableBooking::query()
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
                ->limit(25)
                ->get();

            $portalActivityBookings = ActivityBooking::query()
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
                ->limit(25)
                ->get();
        }

        return view('livewire.public-site.guest-portal-page', [
            'user' => $user,
            'bookings' => $bookings,
            'invoices' => $invoices,
            'totalDue' => $totalDue,
            'totalPaid' => $totalPaid,
            'diningModuleActive' => $diningModuleActive,
            'diningCatalog' => $diningCatalog,
            'eligibleStays' => $eligibleStays,
            'portalOrders' => $portalOrders,
            'portalTableBookings' => $portalTableBookings,
            'portalActivityBookings' => $portalActivityBookings,
            'portalProperties' => $allProperties,
        ]);
    }
}
