<?php

namespace App\Livewire\Admin;

use App\Enums\PaymentMethod;
use App\Models\Bed;
use App\Models\Booking;
use App\Models\BookingItem;
use App\Models\GuestDocument;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Property;
use App\Models\Room;
use App\Models\RoomType;
use App\Services\BookingService;
use App\Services\FolioAndBillingService;
use App\Services\GuestCrmService;
use App\Services\PricingService;
use App\Services\PropertyContext;
use Carbon\Carbon;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts.admin')]
#[Title('Reservation Workspace | HCN Control Centre')]
class BookingShow extends Component
{
    use WithFileUploads;

    public Booking $booking;

    public bool $overrideDirtyCheck = false;

    // Modify dates
    public string $newCheckIn = '';

    public string $newCheckOut = '';

    public string $modifyReason = 'Guest itinerary update';

    // Staff Price & GST Arrangement
    public string $priceOverrideMode = 'inclusive_gst'; // inclusive_gst | custom_tariff | without_gst | standard

    public string $priceOverrideAmount = '';

    public string $priceOverrideBasis = 'full_stay'; // full_stay | per_night

    public string $priceOverrideGstRate = 'auto';

    public string $priceOverrideReason = 'Staff tariff / GST adjustment';

    // Unit move
    public ?int $moveItemId = null;

    public string $moveTarget = ''; // room:12 or bed:45

    public string $moveReason = 'Guest room preference';

    // Cross-property transfer
    public ?int $transferPropertyId = null;

    public ?int $transferRoomTypeId = null;

    public string $transferReason = 'Portfolio inventory rebalance';

    // Folio Charge
    public string $chargeCategory = 'food_beverage';

    public string $chargeDescription = '';

    public float $chargeQty = 1;

    public float $chargeUnitPrice = 250;

    public float $chargeTaxRate = 5;

    // Payment Capture
    public float $paymentAmount = 0;

    public string $paymentMethod = 'upi';

    public string $paymentReference = '';

    public bool $isAdvancePayment = false;

    // Final Bill Discount (% or ₹ Amount + Comment)
    public string $billDiscountType = 'none'; // none | percentage | fixed

    public string $billDiscountValue = '';

    public string $billDiscountComment = '';

    // Refund
    public ?int $refundPaymentId = null;

    public float $refundAmount = 0;

    public string $refundReason = 'Security / itinerary adjustment';

    // Cancellation
    public string $cancelReason = 'Guest requested cancellation';

    public bool $waiveCancelFee = false;

    // Encrypted Document Upload
    public string $docType = 'aadhaar';

    public string $docNumber = '';

    public $docFile = null;

    public ?string $flashMessage = null;

    public ?string $errorMessage = null;

    public function mount(Booking $booking, PropertyContext $context): void
    {
        $context->assertCanAccessProperty(auth()->user(), $booking->property_id, 'bookings.view', 'view_booking');
        $this->booking = $booking;
        $this->newCheckIn = $booking->check_in_date->toDateString();
        $this->newCheckOut = $booking->check_out_date->toDateString();
        $this->paymentAmount = max(0, (float) $booking->balance_due);
        $this->moveItemId = $booking->items()->first()?->id;
        $this->billDiscountType = $booking->bill_discount_type ?: 'none';
        $this->billDiscountValue = (float) ($booking->bill_discount_value ?? 0) > 0
            ? (string) (float) $booking->bill_discount_value
            : '';
        $this->billDiscountComment = (string) ($booking->discount_comment ?? '');
        $this->hydratePricingFormFromBooking($booking);
    }

    public function updatedPriceOverrideMode(string $mode): void
    {
        if ($mode === 'custom_tariff') {
            $this->priceOverrideBasis = 'per_night';
            $unitNights = max(1, (int) $this->booking->nights * max(1, $this->booking->items()->count()));
            $this->priceOverrideAmount = number_format(round((float) $this->booking->subtotal_amount / $unitNights, 2), 2, '.', '');
        } elseif ($mode === 'inclusive_gst') {
            $this->priceOverrideBasis = 'full_stay';
            $stayGross = max(0.0, (float) $this->booking->total_amount - (float) $this->booking->extra_charges_amount);
            $this->priceOverrideAmount = number_format($stayGross, 2, '.', '');
        } elseif ($mode === 'without_gst') {
            $this->priceOverrideBasis = 'full_stay';
            $this->priceOverrideAmount = number_format((float) $this->booking->subtotal_amount, 2, '.', '');
        }
    }

    public function updateBookingPrice(BookingService $bookingService): void
    {
        $user = auth()->user();
        abort_unless(
            $user->hasPermission('bookings.modify', $this->booking->property_id)
            || $user->hasPermission('finance.collect', $this->booking->property_id),
            403
        );

        $rules = [
            'priceOverrideMode' => ['required', 'in:standard,custom_tariff,inclusive_gst,without_gst'],
            'priceOverrideBasis' => ['required', 'in:full_stay,per_night'],
            'priceOverrideReason' => ['nullable', 'string', 'max:180'],
        ];

        if (in_array($this->priceOverrideMode, ['custom_tariff', 'inclusive_gst'], true)) {
            $rules['priceOverrideAmount'] = ['required', 'numeric', 'min:0'];
        } elseif ($this->priceOverrideMode === 'without_gst') {
            $rules['priceOverrideAmount'] = ['nullable', 'numeric', 'min:0'];
        }

        $this->validate($rules);

        $override = $this->priceOverrideMode === 'standard'
            ? ['mode' => 'standard']
            : [
                'mode' => $this->priceOverrideMode,
                'amount' => trim($this->priceOverrideAmount) !== '' ? (float) $this->priceOverrideAmount : null,
                'amount_basis' => $this->priceOverrideBasis,
                'gst_rate' => $this->priceOverrideGstRate ?: 'auto',
            ];

        try {
            $this->booking = $bookingService->updateBookingPricing(
                $this->booking,
                $override,
                $user,
                $this->priceOverrideReason ?: 'Staff tariff / GST adjustment'
            );
            $this->paymentAmount = max(0, (float) $this->booking->balance_due);
            $this->hydratePricingFormFromBooking($this->booking);
            $this->errorMessage = null;
            $this->flashMessage = "Booking price updated ({$this->booking->pricingModeLabel()}) — Base ₹".number_format($this->booking->subtotal_amount, 2).', GST ₹'.number_format($this->booking->tax_amount, 2).', Total ₹'.number_format($this->booking->total_amount, 2).'.';
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function confirmReservation(BookingService $bookingService): void
    {
        $user = auth()->user();
        abort_unless($user->hasPermission('bookings.modify', $this->booking->property_id), 403);

        try {
            $this->booking = $bookingService->confirmBooking($this->booking, $user);
            $this->errorMessage = null;
            $this->flashMessage = 'Reservation confirmed and inventory locked.';
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function checkInGuest(GuestCrmService $crm): void
    {
        $user = auth()->user();
        abort_unless($user->hasPermission('frontdesk.checkin', $this->booking->property_id), 403);

        try {
            $override = $this->overrideDirtyCheck && $user->hasPermission('inventory.override_dirty', $this->booking->property_id);
            $this->booking = $crm->checkIn($this->booking, $user, $override);
            $this->errorMessage = null;
            $this->flashMessage = 'Guest checked in successfully.';
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function checkOutGuest(GuestCrmService $crm): void
    {
        $user = auth()->user();
        abort_unless($user->hasPermission('frontdesk.checkout', $this->booking->property_id), 403);

        try {
            $allowUnsettled = $user->hasPermission('finance.refund', $this->booking->property_id);
            $this->booking = $crm->checkOut($this->booking, $user, $allowUnsettled);
            $this->errorMessage = null;
            $this->flashMessage = 'Guest checked out and checkout cleaning task scheduled.';
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function modifyDates(BookingService $bookingService): void
    {
        $user = auth()->user();
        abort_unless($user->hasPermission('bookings.modify', $this->booking->property_id), 403);

        $this->validate([
            'newCheckIn' => ['required', 'date'],
            'newCheckOut' => ['required', 'date', 'after:newCheckIn'],
        ]);

        try {
            $this->booking = $bookingService->modifyBookingDates(
                $this->booking,
                Carbon::parse($this->newCheckIn),
                Carbon::parse($this->newCheckOut),
                $user,
                $this->modifyReason
            );
            $this->errorMessage = null;
            $this->flashMessage = 'Stay dates modified and folio repriced.';
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function moveUnit(BookingService $bookingService): void
    {
        $user = auth()->user();
        abort_unless($user->hasPermission('bookings.modify', $this->booking->property_id), 403);

        if (! $this->moveItemId || ! str_contains($this->moveTarget, ':')) {
            $this->errorMessage = 'Select both a booking item and a target room/bed.';

            return;
        }

        [$unitType, $unitId] = explode(':', $this->moveTarget, 2);
        $item = BookingItem::query()->where('booking_id', $this->booking->id)->findOrFail($this->moveItemId);

        try {
            $room = $unitType === 'room' ? Room::query()->where('property_id', $this->booking->property_id)->findOrFail((int) $unitId) : null;
            $bed = $unitType === 'bed' ? Bed::query()->where('property_id', $this->booking->property_id)->findOrFail((int) $unitId) : null;
            $bookingService->moveUnit($item, $room, $bed, $user, $this->moveReason);
            $this->errorMessage = null;
            $this->flashMessage = 'Guest allocation moved cleanly with zero overlap.';
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function transferAcrossProperty(BookingService $bookingService, PropertyContext $context): void
    {
        $user = auth()->user();
        abort_unless($user->hasPermission('bookings.transfer', $this->booking->property_id), 403);

        $this->validate([
            'transferPropertyId' => ['required', 'exists:properties,id'],
            'transferRoomTypeId' => ['required', 'exists:room_types,id'],
        ]);

        try {
            $targetProp = $context->assertCanAccessProperty($user, (int) $this->transferPropertyId, 'bookings.create', 'transfer_target');
            $targetRt = RoomType::query()->where('property_id', $targetProp->id)->findOrFail((int) $this->transferRoomTypeId);
            $this->booking = $bookingService->transferProperty($this->booking, $targetProp, $targetRt, $user, $this->transferReason);
            $this->errorMessage = null;
            $this->flashMessage = "Booking transferred cleanly to {$targetProp->name}.";
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function addCharge(FolioAndBillingService $billing): void
    {
        $user = auth()->user();
        abort_unless($user->hasPermission('finance.collect', $this->booking->property_id), 403);

        $this->validate([
            'chargeDescription' => ['required', 'string', 'max:180'],
            'chargeQty' => ['required', 'numeric', 'min:0.1'],
            'chargeUnitPrice' => ['required', 'numeric', 'min:0'],
            'chargeTaxRate' => ['required', 'numeric', 'min:0', 'max:40'],
        ]);

        $billing->addFolioCharge(
            $this->booking,
            $this->chargeCategory,
            $this->chargeDescription,
            $this->chargeQty,
            $this->chargeUnitPrice,
            $this->chargeTaxRate,
            $user
        );

        $this->booking->refresh();
        $this->paymentAmount = max(0, (float) $this->booking->balance_due);
        $this->reset(['chargeDescription']);
        $this->flashMessage = 'Extra charge posted to folio.';
    }

    public function capturePayment(FolioAndBillingService $billing): void
    {
        $user = auth()->user();
        abort_unless($user->hasPermission('finance.collect', $this->booking->property_id), 403);

        $this->validate([
            'paymentAmount' => ['required', 'numeric', 'min:1'],
        ]);

        try {
            $billing->recordPayment(
                $this->booking,
                $this->paymentAmount,
                PaymentMethod::from($this->paymentMethod),
                $user,
                $this->isAdvancePayment,
                $this->paymentReference ?: null
            );
            $this->booking->refresh();
            $this->paymentAmount = max(0, (float) $this->booking->balance_due);
            $this->reset(['paymentReference']);
            $this->errorMessage = null;
            $this->flashMessage = 'Payment recorded & receipt issued.';
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function applyBillDiscount(FolioAndBillingService $billing): void
    {
        $user = auth()->user();
        abort_unless($user->hasPermission('finance.collect', $this->booking->property_id), 403);

        $this->validate([
            'billDiscountType' => ['required', 'in:none,percentage,fixed'],
            'billDiscountValue' => ['nullable', 'numeric', 'min:0'],
            'billDiscountComment' => ['nullable', 'string', 'max:255'],
        ]);

        try {
            $val = $this->billDiscountType === 'none' ? 0.0 : (float) ($this->billDiscountValue ?: 0);
            $this->booking = $billing->applyFinalBillDiscount(
                $this->booking,
                $this->billDiscountType,
                $val,
                $this->billDiscountComment ?: null,
                $user
            );
            $this->paymentAmount = max(0, (float) $this->booking->balance_due);
            $this->errorMessage = null;
            $this->flashMessage = $this->booking->discount_amount > 0
                ? 'Final bill discount applied (₹'.number_format($this->booking->discount_amount, 2).') and synced across folio & bills.'
                : 'Final bill discount cleared.';
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function generateInvoice(FolioAndBillingService $billing): void
    {
        $user = auth()->user();
        abort_unless($user->hasPermission('finance.collect', $this->booking->property_id), 403);

        $this->validate([
            'billDiscountType' => ['required', 'in:none,percentage,fixed'],
            'billDiscountValue' => ['nullable', 'numeric', 'min:0'],
            'billDiscountComment' => ['nullable', 'string', 'max:255'],
        ]);

        if ($this->billDiscountType !== 'none' || ($this->booking->bill_discount_type && $this->booking->bill_discount_type !== 'none')) {
            $val = $this->billDiscountType === 'none' ? 0.0 : (float) ($this->billDiscountValue ?: 0);
            $this->booking = $billing->applyFinalBillDiscount(
                $this->booking,
                $this->billDiscountType,
                $val,
                $this->billDiscountComment ?: null,
                $user
            );
        }

        $invoice = $billing->issueInvoice($this->booking->fresh(), 'tax_invoice', $user);
        $this->booking->refresh();
        $this->paymentAmount = max(0, (float) $this->booking->balance_due);
        $this->flashMessage = "Final Bill / Tax Invoice {$invoice->invoice_number} issued.";
    }

    public function deleteInvoice(int $invoiceId, FolioAndBillingService $billing): void
    {
        $user = auth()->user();
        abort_unless($user && $user->isAdminOnly(), 403, 'Only Admin users may delete tax invoices.');

        $invoice = Invoice::query()
            ->where('booking_id', $this->booking->id)
            ->findOrFail($invoiceId);

        $invNo = $invoice->invoice_number;
        $billing->deleteInvoice($invoice, $user);
        $this->booking->refresh();
        $this->flashMessage = "Tax Invoice {$invNo} deleted by Admin.";
    }

    public function issueRefund(FolioAndBillingService $billing): void
    {
        $user = auth()->user();
        abort_unless($user->hasPermission('finance.refund', $this->booking->property_id), 403);

        $this->validate([
            'refundPaymentId' => ['required', 'exists:payments,id'],
            'refundAmount' => ['required', 'numeric', 'min:1'],
            'refundReason' => ['required', 'string', 'max:200'],
        ]);

        try {
            $payment = Payment::query()->where('booking_id', $this->booking->id)->findOrFail($this->refundPaymentId);
            $billing->processRefund($payment, $this->refundAmount, $this->refundReason, 'bank_transfer', $user);
            $this->booking->refresh();
            $this->errorMessage = null;
            $this->flashMessage = 'Refund processed and ledger updated.';
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function cancelReservation(BookingService $bookingService): void
    {
        $user = auth()->user();
        abort_unless($user->hasPermission('bookings.cancel', $this->booking->property_id), 403);

        try {
            $this->booking = $bookingService->cancelBooking(
                $this->booking,
                $this->cancelReason,
                $user,
                $this->waiveCancelFee
            );
            $this->errorMessage = null;
            $this->flashMessage = 'Reservation cancelled and inventory nights released.';
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function uploadEncryptedDocument(GuestCrmService $crm): void
    {
        $user = auth()->user();
        abort_unless($user->hasPermission('crm.documents', $this->booking->property_id), 403);

        $this->validate([
            'docNumber' => ['required', 'string', 'max:60'],
            'docFile' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:4096'],
        ]);

        $crm->storeEncryptedDocument(
            $this->booking->guest,
            $this->booking->property,
            $this->docType,
            $this->docNumber,
            $this->docFile,
            $user
        );

        $this->reset(['docNumber', 'docFile']);
        $this->flashMessage = 'Encrypted KYC ID document stored securely.';
    }

    public function render(PropertyContext $context, PricingService $pricing)
    {
        $user = auth()->user();
        $booking = $this->booking->load([
            'property.taxProfile',
            'guest',
            'ratePlan',
            'coupon',
            'items.roomType',
            'items.room',
            'items.bed',
            'folio.items',
            'payments.receipt',
            'invoices',
            'refunds',
            'statusHistories.changedBy',
        ]);

        $docs = GuestDocument::query()
            ->where('guest_id', $booking->guest_id)
            ->latest()
            ->get();

        $availableMoves = collect();
        $firstItem = $booking->items->first();
        if ($firstItem) {
            $rooms = Room::query()->where('property_id', $booking->property_id)->with('beds', 'roomType')->orderBy('room_number')->get();
            foreach ($rooms as $room) {
                if ($room->roomType?->isBedInventory() && $room->beds->isNotEmpty()) {
                    foreach ($room->beds as $bed) {
                        $availableMoves->push(['value' => "bed:{$bed->id}", 'label' => "Bed {$bed->bed_code} (Room {$room->room_number})"]);
                    }
                } else {
                    $availableMoves->push(['value' => "room:{$room->id}", 'label' => "Room {$room->room_number} ({$room->roomType?->name})"]);
                }
            }
        }

        $transferProps = $context->accessibleProperties($user)->where('id', '!=', $booking->property_id);
        $transferRoomTypes = $this->transferPropertyId
            ? RoomType::query()->where('property_id', $this->transferPropertyId)->where('is_active', true)->get()
            : collect();

        $pricePreview = null;
        if ($firstItem?->roomType) {
            $previewOverride = $this->priceOverrideMode === 'standard'
                ? null
                : [
                    'mode' => $this->priceOverrideMode,
                    'amount' => trim($this->priceOverrideAmount) !== '' ? (float) $this->priceOverrideAmount : null,
                    'amount_basis' => $this->priceOverrideBasis,
                    'gst_rate' => $this->priceOverrideGstRate ?: 'auto',
                ];

            if ($this->priceOverrideMode === 'without_gst' && trim($this->priceOverrideAmount) === '') {
                $previewOverride = [
                    'mode' => 'without_gst',
                    'amount' => round(max(0.0, (float) $booking->subtotal_amount - (float) $booking->discount_amount), 2),
                    'amount_basis' => 'full_stay',
                ];
            }

            $pricePreview = $pricing->calculateQuote(
                $booking->property,
                $firstItem->roomType,
                $booking->check_in_date->copy()->startOfDay(),
                $booking->check_out_date->copy()->startOfDay(),
                max(1, $booking->items->count()),
                max(1, (int) $booking->adults),
                max(0, (int) $booking->children),
                (int) $booking->items->sum('extra_beds'),
                $booking->ratePlan,
                $this->priceOverrideMode === 'standard' ? $booking->coupon?->code : null,
                $booking->guest?->state,
                $previewOverride
            );
        }

        return view('livewire.admin.booking-show', [
            'b' => $booking,
            'docs' => $docs,
            'availableMoves' => $availableMoves,
            'transferProps' => $transferProps,
            'transferRoomTypes' => $transferRoomTypes,
            'paymentMethods' => PaymentMethod::cases(),
            'pricePreview' => $pricePreview,
            'canModifyPrice' => ! in_array($booking->status->value, ['cancelled', 'expired'], true)
                && ($user->hasPermission('bookings.modify', $booking->property_id) || $user->hasPermission('finance.collect', $booking->property_id)),
        ]);
    }

    private function hydratePricingFormFromBooking(Booking $booking): void
    {
        $currentMode = (string) ($booking->pricing_mode ?: 'standard');
        if (in_array($currentMode, ['custom_tariff', 'inclusive_gst', 'without_gst'], true)) {
            $this->priceOverrideMode = $currentMode;
            $this->priceOverrideBasis = $booking->custom_amount_basis ?: ($currentMode === 'custom_tariff' ? 'per_night' : 'full_stay');
            $fallback = $currentMode === 'without_gst'
                ? (float) $booking->subtotal_amount
                : max(0.0, (float) $booking->total_amount - (float) $booking->extra_charges_amount);
            $this->priceOverrideAmount = number_format((float) ($booking->custom_entered_amount ?? $fallback), 2, '.', '');
            $this->priceOverrideGstRate = $booking->gst_mode === 'custom_rate' && $booking->applied_gst_rate !== null
                ? (string) (float) $booking->applied_gst_rate
                : 'auto';
        } else {
            $this->priceOverrideMode = 'inclusive_gst';
            $this->priceOverrideBasis = 'full_stay';
            $stayGross = max(0.0, (float) $booking->total_amount - (float) $booking->extra_charges_amount);
            $this->priceOverrideAmount = number_format($stayGross, 2, '.', '');
            $this->priceOverrideGstRate = 'auto';
        }
    }
}
