<?php

namespace App\Livewire\PublicSite;

use App\Enums\BookingChannel;
use App\Enums\BookingStatus;
use App\Models\Property;
use App\Models\RatePlan;
use App\Models\RoomType;
use App\Services\AvailabilityService;
use App\Services\BookingService;
use App\Services\PricingService;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Throwable;

#[Layout('layouts.public')]
#[Title('Reserve Your Stay | HCN Hospitality')]
class BookingFunnel extends Component
{
    public int $step = 1;

    #[Url(as: 'property')]
    public string $propertySlug = '';

    #[Url(as: 'room_type')]
    public string $roomTypeSlug = '';

    #[Url(as: 'check_in')]
    public string $checkIn = '';

    #[Url(as: 'check_out')]
    public string $checkOut = '';

    #[Url(as: 'adults')]
    public int $adults = 2;

    #[Url(as: 'children')]
    public int $children = 0;

    #[Url(as: 'mode')]
    public string $inventoryMode = '';

    public ?int $selectedPropertyId = null;

    public ?int $selectedRoomTypeId = null;

    public ?int $selectedRatePlanId = null;

    public int $quantity = 1;

    // Guest fields
    public string $guestName = '';

    public string $countryCode = '+91';

    public string $guestPhone = '';

    public string $guestEmail = '';

    public string $guestState = 'West Bengal';

    public string $guestGender = 'any';

    public string $childrenAges = '';

    public string $expectedArrivalTime = '13:00';

    public string $specialRequests = '';

    public bool $whatsappConsent = true;

    public bool $emailConsent = true;

    public string $couponCode = '';

    public string $paymentOption = 'advance';

    public string $idempotencyKey = '';

    public ?string $errorMessage = null;

    public function mount(): void
    {
        $this->idempotencyKey = Str::uuid()->toString();
        if ($this->checkIn === '') {
            $this->checkIn = now()->addDays(0)->toDateString();
        }
        if ($this->checkOut === '') {
            $this->checkOut = now()->addDays(1)->toDateString();
        }

        $prop = $this->propertySlug !== ''
            ? Property::query()->active()->where('slug', $this->propertySlug)->first()
            : Property::query()->active()->orderByDesc('is_featured')->first();

        if ($prop) {
            $this->selectedPropertyId = $prop->id;
            if ($this->roomTypeSlug !== '') {
                $rt = RoomType::query()->where('property_id', $prop->id)->where('slug', $this->roomTypeSlug)->first();
                if ($rt) {
                    $this->selectedRoomTypeId = $rt->id;
                    $this->selectedRatePlanId = $rt->ratePlans()->where('is_active', true)->value('id');
                    $this->step = 2;
                }
            }
        }

        if ($user = auth()->user()) {
            $guest = $user->guest;
            $this->guestName = $guest?->full_name ?: $user->name;
            $this->guestEmail = $guest?->email ?: $user->email;
            if ($guest?->phone || $user->phone) {
                $this->guestPhone = $guest?->phone ?: (string) $user->phone;
            }
            if ($guest?->state) {
                $this->guestState = $guest->state;
            }
        }
    }

    public function updatedSelectedPropertyId(): void
    {
        $this->selectedRoomTypeId = null;
        $this->selectedRatePlanId = null;
    }

    public function selectCategory(int $roomTypeId): void
    {
        $rt = RoomType::query()->where('property_id', $this->selectedPropertyId)->findOrFail($roomTypeId);
        $this->selectedRoomTypeId = $rt->id;
        $this->selectedRatePlanId = $rt->ratePlans()->where('is_active', true)->value('id');
        $this->errorMessage = null;
    }

    public function goToStep(int $target): void
    {
        $this->errorMessage = null;

        if ($target >= 2 && ! $this->selectedPropertyId) {
            $this->errorMessage = 'Please select a property first.';

            return;
        }

        if ($target >= 3 && ! $this->selectedRoomTypeId) {
            $this->errorMessage = 'Please select an available room or hostel bed category.';

            return;
        }

        if ($target >= 4) {
            $this->validate([
                'guestName' => ['required', 'string', 'min:2', 'max:140'],
                'guestPhone' => ['required', 'string', 'min:7', 'max:20'],
                'guestEmail' => ['nullable', 'email', 'max:150'],
            ]);
        }

        $this->step = max(1, min(4, $target));
    }

    public function submitOnlineReservation(BookingService $bookingService): void
    {
        $this->processSubmission($bookingService, isWhatsAppEnquiry: false);
    }

    public function submitWhatsAppEnquiry(BookingService $bookingService): void
    {
        $this->processSubmission($bookingService, isWhatsAppEnquiry: true);
    }

    private function processSubmission(BookingService $bookingService, bool $isWhatsAppEnquiry): void
    {
        $this->errorMessage = null;
        $this->validate([
            'selectedPropertyId' => ['required', 'exists:properties,id'],
            'selectedRoomTypeId' => ['required', 'exists:room_types,id'],
            'checkIn' => ['required', 'date', 'after_or_equal:today'],
            'checkOut' => ['required', 'date', 'after:checkIn'],
            'guestName' => ['required', 'string', 'min:2'],
            'guestPhone' => ['required', 'string', 'min:7'],
            'guestEmail' => ['nullable', 'email'],
        ]);

        try {
            $booking = $bookingService->createBooking([
                'property_id' => $this->selectedPropertyId,
                'room_type_id' => $this->selectedRoomTypeId,
                'rate_plan_id' => $this->selectedRatePlanId,
                'check_in_date' => $this->checkIn,
                'check_out_date' => $this->checkOut,
                'quantity' => $this->quantity,
                'adults' => $this->adults,
                'children' => $this->children,
                'children_ages' => $this->childrenAges !== '' ? array_map('trim', explode(',', $this->childrenAges)) : null,
                'expected_arrival_time' => $this->expectedArrivalTime,
                'special_requests' => $this->specialRequests,
                'coupon_code' => $this->couponCode,
                'channel' => $isWhatsAppEnquiry ? BookingChannel::WhatsAppEnquiry->value : BookingChannel::PublicWebsite->value,
                'status' => $isWhatsAppEnquiry ? BookingStatus::Enquiry->value : BookingStatus::Hold->value,
                'whatsapp_consent' => $this->whatsappConsent,
                'email_consent' => $this->emailConsent,
                'idempotency_key' => $this->idempotencyKey,
                'guest' => [
                    'full_name' => $this->guestName,
                    'country_code' => $this->countryCode,
                    'phone' => $this->guestPhone,
                    'email' => $this->guestEmail,
                    'state' => $this->guestState,
                    'gender' => $this->guestGender !== 'any' ? $this->guestGender : null,
                ],
            ]);

            $params = ['publicToken' => $booking->public_token];
            if (! $isWhatsAppEnquiry) {
                $params['pay'] = $this->paymentOption === 'full' ? 'full' : 'advance';
            }

            $this->redirectRoute('booking.confirmation', $params, navigate: true);
        } catch (Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function render(AvailabilityService $availability, PricingService $pricing)
    {
        $properties = Property::query()->active()->with('taxProfile')->orderBy('name')->get();
        $selectedProperty = $properties->firstWhere('id', $this->selectedPropertyId);

        $checkInCarbon = Carbon::parse($this->checkIn ?: now()->addDays(0));
        $checkOutCarbon = Carbon::parse($this->checkOut ?: now()->addDays(1));
        if ($checkOutCarbon->lte($checkInCarbon)) {
            $checkOutCarbon = $checkInCarbon->copy()->addDay();
            $this->checkOut = $checkOutCarbon->toDateString();
        }

        $categories = $selectedProperty
            ? $availability->searchPropertyAvailability($selectedProperty, $checkInCarbon, $checkOutCarbon, $this->adults, $this->children, $this->inventoryMode ?: null)
            : collect();

        $selectedRoomType = $this->selectedRoomTypeId
            ? RoomType::query()->with('ratePlans')->find($this->selectedRoomTypeId)
            : null;
        $selectedRatePlan = $this->selectedRatePlanId ? RatePlan::query()->find($this->selectedRatePlanId) : null;

        $quote = ($selectedProperty && $selectedRoomType)
            ? $pricing->calculateQuote(
                $selectedProperty,
                $selectedRoomType,
                $checkInCarbon,
                $checkOutCarbon,
                $this->quantity,
                $this->adults,
                $this->children,
                0,
                $selectedRatePlan,
                $this->couponCode,
                $this->guestState
            )
            : null;

        return view('livewire.public-site.booking-funnel', [
            'properties' => $properties,
            'selectedProperty' => $selectedProperty,
            'categories' => $categories,
            'selectedRoomType' => $selectedRoomType,
            'quote' => $quote,
        ]);
    }
}
