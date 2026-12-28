<?php

namespace App\Livewire\PublicSite;

use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Services\ModuleManagerService;
use App\Services\PaymentGatewayService;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Layout('layouts.public')]
#[Title('Reservation Summary & Checkout | HCN Hospitality')]
class BookingConfirmation extends Component
{
    public Booking $booking;

    #[Url(as: 'pay')]
    public string $paymentOption = 'advance';

    public string $selectedGatewayCode = 'razorpay';

    public string $selectedPaymentRail = 'upi_intent';

    /** @var array<string, mixed>|null */
    public ?array $activePaymentSession = null;

    public string $utrInput = '';

    public ?string $flashMessage = null;

    public function mount(string $publicToken): void
    {
        $this->booking = Booking::query()
            ->with(['property', 'guest', 'items.roomType', 'items.room', 'items.bed', 'payments.receipt', 'invoices'])
            ->where('public_token', $publicToken)
            ->firstOrFail();

        if (! in_array($this->paymentOption, ['advance', 'full'], true)) {
            $this->paymentOption = 'advance';
        }
    }

    private function advancePayableAmount(): float
    {
        return $this->booking->paid_amount > 0
            ? (float) $this->booking->balance_due
            : (float) max($this->booking->deposit_required_amount, min($this->booking->total_amount, 1000));
    }

    private function resolvePayableAmount(): float
    {
        $balanceDue = (float) $this->booking->balance_due;
        if ($this->booking->paid_amount > 0.01 || $this->paymentOption === 'full') {
            return $balanceDue;
        }

        return min($balanceDue, $this->advancePayableAmount());
    }

    public function initiateIndianGatewayPayment(ModuleManagerService $modules): void
    {
        $this->flashMessage = null;

        if ($this->booking->status === BookingStatus::Enquiry) {
            $this->flashMessage = 'WhatsApp enquiries cannot collect automated gateway payment until property staff converts the enquiry to a confirmed inventory hold.';

            return;
        }

        $pgService = $modules->indianPaymentsService();
        if (! $pgService || ! $modules->isActive(ModuleManagerService::MODULE_INDIAN_PAYMENTS, $this->booking->organization_id)) {
            $this->flashMessage = 'Indian Payment Gateways module is currently inactive.';

            return;
        }

        $amountToPay = $this->resolvePayableAmount();

        if ($amountToPay <= 0.01) {
            $this->flashMessage = 'No remaining balance is due on this booking.';

            return;
        }

        try {
            $session = $pgService->initiatePayment([
                'booking_id' => $this->booking->id,
                'gateway_code' => $this->selectedGatewayCode,
                'payment_rail' => $this->selectedPaymentRail,
                'amount' => $amountToPay,
            ], auth()->user());

            $this->activePaymentSession = $session;

            $sdk = $session['checkout_sdk_options'] ?? [];
            if (($session['gateway_code'] ?? '') === 'razorpay' && ! empty($sdk['key_id']) && ! empty($sdk['order_id'])) {
                $this->dispatch('bh-open-razorpay', session: $session);
            }
        } catch (\Throwable $e) {
            $this->flashMessage = $e->getMessage();
        }
    }

    public function verifyRazorpayPayment(
        ModuleManagerService $modules,
        string $razorpayPaymentId,
        string $razorpayOrderId = '',
        string $razorpaySignature = ''
    ): void {
        $pgService = $modules->indianPaymentsService();
        if (! $pgService || ! $this->activePaymentSession) {
            return;
        }

        try {
            $tx = $pgService->verifyAndCapturePayment([
                'transaction_ref' => $this->activePaymentSession['transaction_ref'],
                'gateway_payment_id' => $razorpayPaymentId,
                'razorpay_signature' => $razorpaySignature,
                'utr_or_bank_ref' => $razorpayPaymentId,
            ], auth()->user());

            $this->activePaymentSession = null;
            $this->utrInput = '';
            $this->booking = $this->booking->fresh(['property', 'guest', 'items.roomType', 'items.room', 'items.bed', 'payments.receipt', 'invoices']);
            $this->flashMessage = "Razorpay payment {$razorpayPaymentId} verified & captured ({$tx->transaction_ref})! Official GST receipt issued.";
        } catch (\Throwable $e) {
            $this->flashMessage = 'Razorpay verification failed: '.$e->getMessage();
        }
    }

    public function cancelPaymentSession(): void
    {
        $this->activePaymentSession = null;
        $this->utrInput = '';
    }

    public function completeIndianGatewayPayment(ModuleManagerService $modules): void
    {
        $pgService = $modules->indianPaymentsService();
        if (! $pgService || ! $this->activePaymentSession) {
            return;
        }

        try {
            $tx = $pgService->verifyAndCapturePayment([
                'transaction_ref' => $this->activePaymentSession['transaction_ref'],
                'verification_signature' => $this->activePaymentSession['verification_signature'],
                'utr_or_bank_ref' => $this->utrInput ?: null,
            ], auth()->user());

            $this->activePaymentSession = null;
            $this->utrInput = '';
            $this->booking = $this->booking->fresh(['property', 'guest', 'items.roomType', 'items.room', 'items.bed', 'payments.receipt', 'invoices']);
            $this->flashMessage = "Payment {$tx->transaction_ref} via ".strtoupper($tx->gateway_code).' verified & captured! Official receipt issued.';
        } catch (\Throwable $e) {
            $this->flashMessage = $e->getMessage();
        }
    }

    public function simulateVerifiedDepositPayment(PaymentGatewayService $gateway): void
    {
        if ($this->booking->status === BookingStatus::Enquiry) {
            $this->flashMessage = 'WhatsApp enquiries cannot collect automated gateway payment until property staff converts the enquiry to a confirmed inventory hold.';

            return;
        }

        $amountToPay = $this->resolvePayableAmount();

        if ($amountToPay <= 0.01) {
            $this->flashMessage = 'No remaining balance is due on this booking.';

            return;
        }

        $session = $gateway->createCheckoutSession($this->booking, $amountToPay);

        $payload = (string) json_encode([
            'event_id' => 'evt_sandbox_'.Str::random(10),
            'event_type' => 'payment.captured',
            'booking_number' => $this->booking->booking_number,
            'gateway_order_id' => $session['order_id'],
            'gateway_payment_id' => 'pay_sandbox_'.Str::random(10),
            'amount' => $amountToPay,
            'currency' => $this->booking->currency,
        ]);

        $signature = $gateway->computeWebhookSignature($payload);
        $gateway->handleVerifiedWebhook($session['provider'], $payload, $signature);

        $this->booking = $this->booking->fresh(['property', 'guest', 'items.roomType', 'items.room', 'items.bed', 'payments.receipt', 'invoices']);
        $this->flashMessage = 'Sandbox Hosted Checkout webhook verified via HMAC-SHA256! Payment captured and booking status updated.';
    }

    public function render(ModuleManagerService $modules): View
    {
        $whatsAppMsg = "Hello {$this->booking->property->name}, referencing my ".($this->booking->status === BookingStatus::Enquiry ? 'ENQUIRY' : 'BOOKING')." {$this->booking->booking_number} ({$this->booking->check_in_date->format('d M Y')} to {$this->booking->check_out_date->format('d M Y')}) for {$this->booking->guest->full_name}.";

        $indianPaymentsActive = $modules->isActive(ModuleManagerService::MODULE_INDIAN_PAYMENTS, $this->booking->organization_id);
        $indianMethods = $indianPaymentsActive ? $modules->indianPaymentsService()?->publicMethodsPayload($this->booking->organization_id) : null;

        if ($indianMethods && ! empty($indianMethods['gateways'])) {
            $codes = array_column($indianMethods['gateways'], 'gateway_code');
            if (! in_array($this->selectedGatewayCode, $codes, true)) {
                $this->selectedGatewayCode = (string) $codes[0];
            }
        }

        $advanceAmount = min((float) $this->booking->balance_due, $this->advancePayableAmount());
        $fullAmount = (float) $this->booking->balance_due;

        return view('livewire.public-site.booking-confirmation', [
            'whatsappUrl' => $this->booking->property->whatsappClickToChatUrl($whatsAppMsg),
            'indianPaymentsActive' => $indianPaymentsActive,
            'indianMethods' => $indianMethods,
            'advanceAmount' => $advanceAmount,
            'fullAmount' => $fullAmount,
            'selectedPayAmount' => $this->resolvePayableAmount(),
        ]);
    }
}
