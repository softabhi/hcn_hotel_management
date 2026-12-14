<?php

namespace App\Livewire\Admin;

use App\Enums\BookingChannel;
use App\Enums\PaymentMethod;
use App\Models\AvailabilityBlock;
use App\Models\Bed;
use App\Models\BookingAllocation;
use App\Models\Room;
use App\Models\RoomType;
use App\Services\BookingService;
use App\Services\FolioAndBillingService;
use App\Services\PricingService;
use App\Services\PropertyContext;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.admin')]
#[Title('Room & Bed Tape Chart | HCN Control Centre')]
class ReservationCalendar extends Component
{
    public int $propertyId = 0;

    public string $startDate = '';

    public int $daysWindow = 7;

    // Quick Room/Bed Locked Booking Modal State
    public bool $showQuickBookModal = false;

    public string $quickUnitType = 'room';

    public ?int $quickUnitId = null;

    public ?int $quickRoomTypeId = null;

    public string $quickUnitLabel = '';

    public string $quickUnitCategory = '';

    public string $quickCheckIn = '';

    public string $quickCheckOut = '';

    public int $quickAdults = 1;

    public string $quickGuestName = '';

    public string $quickGuestPhone = '';

    public string $quickGuestEmail = '';

    public string $quickGuestState = 'West Bengal';

    public string $quickStatus = 'confirmed';

    public string $quickAdvanceAmount = '0';

    public string $quickAdvanceMethod = 'upi';

    public string $quickNotes = '';

    // Staff Tariff / Full Amount GST Extraction / Without GST inside Tape Chart Quick Book
    public string $quickPricingMode = 'standard'; // standard | custom_tariff | inclusive_gst | without_gst

    public string $quickCustomAmount = '';

    public string $quickAmountBasis = 'full_stay'; // full_stay | per_night

    public string $quickGstRate = 'auto';

    public ?string $flashMessage = null;

    public ?string $errorMessage = null;

    public function mount(PropertyContext $context): void
    {
        $user = auth()->user();
        abort_unless($user->hasPermission('bookings.view', $user->current_property_id), 403);
        $props = $context->accessibleProperties($user);
        $this->propertyId = $context->activePropertyId($user) ?? ($props->first()?->id ?? 0);
        $this->startDate = now()->startOfDay()->toDateString();
    }

    public function updatedStartDate(): void
    {
        try {
            $this->startDate = Carbon::parse($this->startDate ?: now())->startOfDay()->toDateString();
        } catch (\Throwable) {
            $this->startDate = now()->startOfDay()->toDateString();
        }
    }

    public function setCustomStartDate(string $date): void
    {
        $this->startDate = $date;
        $this->updatedStartDate();
    }

    public function setDaysWindow(int $days): void
    {
        if (in_array($days, [7, 14], true)) {
            $this->daysWindow = $days;
        }
    }

    public function shiftWindow(int $days): void
    {
        $this->startDate = Carbon::parse($this->startDate)->addDays($days)->toDateString();
    }

    public function jumpToday(): void
    {
        $this->startDate = now()->toDateString();
    }

    public function openQuickBook(
        string $unitType,
        int $unitId,
        int $roomTypeId,
        string $dateStr,
        string $unitLabel,
        string $categoryLabel = ''
    ): void {
        $checkIn = Carbon::parse($dateStr)->toDateString();
        $this->quickUnitType = $unitType;
        $this->quickUnitId = $unitId;
        $this->quickRoomTypeId = $roomTypeId;
        $this->quickUnitLabel = $unitLabel;
        $this->quickUnitCategory = $categoryLabel;
        $this->quickCheckIn = $checkIn;
        $this->quickCheckOut = Carbon::parse($checkIn)->addDay()->toDateString();
        $this->quickAdults = $unitType === 'bed' ? 1 : 2;
        $this->quickStatus = 'confirmed';
        $this->quickAdvanceAmount = '0';
        $this->quickAdvanceMethod = 'upi';
        $this->quickNotes = '';
        $this->quickPricingMode = 'standard';
        $this->quickCustomAmount = '';
        $this->quickAmountBasis = 'full_stay';
        $this->quickGstRate = 'auto';
        $this->errorMessage = null;
        $this->showQuickBookModal = true;
    }

    public function updatedQuickPricingMode(string $mode): void
    {
        if ($mode === 'custom_tariff') {
            $this->quickAmountBasis = 'per_night';
        } elseif (in_array($mode, ['inclusive_gst', 'without_gst'], true)) {
            $this->quickAmountBasis = 'full_stay';
        } else {
            $this->quickCustomAmount = '';
            $this->quickGstRate = 'auto';
        }
    }

    public function closeQuickBook(): void
    {
        $this->showQuickBookModal = false;
        $this->errorMessage = null;
        $this->reset([
            'quickUnitId',
            'quickRoomTypeId',
            'quickUnitLabel',
            'quickUnitCategory',
            'quickGuestName',
            'quickGuestPhone',
            'quickGuestEmail',
            'quickNotes',
            'quickCustomAmount',
        ]);
        $this->quickPricingMode = 'standard';
        $this->quickAmountBasis = 'full_stay';
        $this->quickGstRate = 'auto';
        $this->quickAdvanceAmount = '0';
    }

    public function submitQuickBook(BookingService $bookingService, FolioAndBillingService $billingService): void
    {
        $user = auth()->user();
        abort_unless($user->hasPermission('bookings.create', $this->propertyId ?: $user->current_property_id), 403);

        $rules = [
            'propertyId' => ['required', 'integer', 'exists:properties,id'],
            'quickRoomTypeId' => ['required', 'integer', 'exists:room_types,id'],
            'quickUnitId' => ['required', 'integer'],
            'quickCheckIn' => ['required', 'date'],
            'quickCheckOut' => ['required', 'date', 'after:quickCheckIn'],
            'quickAdults' => ['required', 'integer', 'min:1', 'max:12'],
            'quickGuestName' => ['required', 'string', 'max:120'],
            'quickGuestPhone' => ['required', 'string', 'max:24'],
            'quickGuestEmail' => ['nullable', 'email'],
            'quickStatus' => ['required', 'in:confirmed,hold,enquiry'],
            'quickPricingMode' => ['required', 'in:standard,custom_tariff,inclusive_gst,without_gst'],
        ];

        if (in_array($this->quickPricingMode, ['custom_tariff', 'inclusive_gst'], true)) {
            $rules['quickCustomAmount'] = ['required', 'numeric', 'min:0'];
        } elseif ($this->quickPricingMode === 'without_gst') {
            $rules['quickCustomAmount'] = ['nullable', 'numeric', 'min:0'];
        }

        $this->validate($rules);

        $pricingOverride = $this->quickPricingMode === 'standard'
            ? null
            : [
                'mode' => $this->quickPricingMode,
                'amount' => trim($this->quickCustomAmount) !== '' ? (float) $this->quickCustomAmount : null,
                'amount_basis' => $this->quickAmountBasis,
                'gst_rate' => $this->quickGstRate ?: 'auto',
            ];

        try {
            $booking = $bookingService->createBooking([
                'property_id' => (int) $this->propertyId,
                'room_type_id' => (int) $this->quickRoomTypeId,
                'check_in_date' => $this->quickCheckIn,
                'check_out_date' => $this->quickCheckOut,
                'quantity' => 1,
                'adults' => $this->quickAdults,
                'unit_ids' => [(int) $this->quickUnitId],
                'channel' => BookingChannel::StaffDesk->value,
                'status' => $this->quickStatus,
                'special_requests' => trim($this->quickNotes) ?: null,
                'pricing_override' => $pricingOverride,
                'guest' => [
                    'full_name' => trim($this->quickGuestName),
                    'phone' => trim($this->quickGuestPhone),
                    'email' => trim($this->quickGuestEmail) ?: null,
                    'state' => trim($this->quickGuestState) ?: 'West Bengal',
                ],
            ], $user);

            $advance = round((float) $this->quickAdvanceAmount, 2);
            if ($advance > 0) {
                $method = PaymentMethod::tryFrom($this->quickAdvanceMethod) ?? PaymentMethod::Upi;
                $billingService->recordPayment(
                    $booking,
                    $advance,
                    $method,
                    $user,
                    true,
                    'CAL-ADV-'.$booking->booking_number,
                    "Advance recorded while booking {$this->quickUnitLabel} from tape chart"
                );
            }

            $lockedLabel = $this->quickUnitLabel;
            $this->flashMessage = "Booking {$booking->booking_number} created and locked to {$lockedLabel} ({$booking->status->label()}).";
            $this->closeQuickBook();
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function render(PropertyContext $context, PricingService $pricing)
    {
        $user = auth()->user();
        $properties = $context->accessibleProperties($user);
        if (! $properties->contains('id', $this->propertyId)) {
            $this->propertyId = $properties->first()?->id ?? 0;
        }

        $property = $properties->firstWhere('id', $this->propertyId);
        $start = Carbon::parse($this->startDate ?: now()->toDateString())->startOfDay();
        $end = $start->copy()->addDays($this->daysWindow - 1);

        $dates = [];
        foreach (CarbonPeriod::create($start, $end) as $day) {
            $dates[] = $day->copy();
        }

        $units = collect();
        $allocationMap = [];
        $blockMap = [];

        if ($property) {
            $rooms = Room::query()
                ->with(['roomType', 'beds'])
                ->where('property_id', $property->id)
                ->orderBy('room_number')
                ->get();

            foreach ($rooms as $room) {
                if ($room->roomType?->isBedInventory() && $room->beds->isNotEmpty()) {
                    foreach ($room->beds as $bed) {
                        $units->push([
                            'key' => "bed:{$bed->id}",
                            'type' => 'bed',
                            'id' => $bed->id,
                            'room_type_id' => $room->room_type_id,
                            'label' => "{$bed->bed_code} (Rm {$room->room_number})",
                            'category' => $room->roomType->name,
                            'hk' => $bed->housekeeping_status->value,
                            'op' => $bed->operational_status->value,
                        ]);
                    }
                } else {
                    $units->push([
                        'key' => "room:{$room->id}",
                        'type' => 'room',
                        'id' => $room->id,
                        'room_type_id' => $room->room_type_id,
                        'label' => "Room {$room->room_number}",
                        'category' => $room->roomType?->name ?? 'Room',
                        'hk' => $room->housekeeping_status->value,
                        'op' => $room->operational_status->value,
                    ]);
                }
            }

            $allocations = BookingAllocation::query()
                ->with(['booking.guest:id,full_name'])
                ->where('property_id', $property->id)
                ->whereDate('stay_date', '>=', $start->toDateString())
                ->whereDate('stay_date', '<=', $end->toDateString())
                ->get();

            foreach ($allocations as $alloc) {
                $allocationMap[$alloc->unit_key][$alloc->stay_date->toDateString()] = $alloc;
            }

            $blocks = AvailabilityBlock::query()
                ->where('property_id', $property->id)
                ->whereNull('released_at')
                ->whereDate('start_date', '<=', $end->toDateString())
                ->whereDate('end_date', '>=', $start->toDateString())
                ->get();

            foreach ($blocks as $block) {
                $bStart = $block->start_date->max($start);
                $bEnd = $block->end_date->min($end);
                foreach (CarbonPeriod::create($bStart, $bEnd) as $d) {
                    $dStr = $d->toDateString();
                    if ($block->bed_id) {
                        $blockMap["bed:{$block->bed_id}"][$dStr] = $block->reason;
                    } elseif ($block->room_id) {
                        $blockMap["room:{$block->room_id}"][$dStr] = $block->reason;
                    } else {
                        $blockMap['__ALL__'][$dStr] = $block->reason;
                    }
                }
            }
        }

        $quickQuote = null;
        if ($this->showQuickBookModal && $property && $this->quickRoomTypeId && $this->quickCheckIn && $this->quickCheckOut) {
            $property->loadMissing('taxProfile');
            $ci = Carbon::parse($this->quickCheckIn);
            $co = Carbon::parse($this->quickCheckOut);
            $rt = RoomType::query()->find($this->quickRoomTypeId);
            if ($rt && $co->gt($ci)) {
                $quickOverride = $this->quickPricingMode === 'standard'
                    ? null
                    : [
                        'mode' => $this->quickPricingMode,
                        'amount' => trim($this->quickCustomAmount) !== '' ? (float) $this->quickCustomAmount : null,
                        'amount_basis' => $this->quickAmountBasis,
                        'gst_rate' => $this->quickGstRate ?: 'auto',
                    ];

                $quickQuote = $pricing->calculateQuote(
                    $property,
                    $rt,
                    $ci,
                    $co,
                    1,
                    $this->quickAdults,
                    0,
                    0,
                    null,
                    null,
                    $this->quickGuestState ?: 'West Bengal',
                    $quickOverride
                );
            }
        }

        return view('livewire.admin.reservation-calendar', [
            'properties' => $properties,
            'property' => $property,
            'dates' => $dates,
            'units' => $units,
            'allocationMap' => $allocationMap,
            'blockMap' => $blockMap,
            'quickQuote' => $quickQuote,
            'canCreate' => $user->hasPermission('bookings.create', $property?->id),
        ]);
    }
}
