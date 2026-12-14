<?php

namespace App\Services;

use App\Enums\PaymentMethod;
use App\Mail\PaymentReceiptAndInvoiceMail;
use App\Models\Booking;
use App\Models\PaymentWebhookEvent;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use InvalidArgumentException;

class PaymentGatewayService
{
    public function __construct(
        private readonly FolioAndBillingService $billing,
        private readonly AuditService $audit
    ) {}

    public function createCheckoutSession(Booking $booking, float $amount, ?string $provider = null): array
    {
        $driver = $provider ?: config('hospitality.payment.driver', 'sandbox_hosted');
        $orderId = 'ord_'.$driver.'_'.Str::random(10);

        return [
            'provider' => $driver,
            'order_id' => $orderId,
            'amount' => round($amount, 2),
            'currency' => $booking->currency,
            'is_sandbox' => $driver === 'sandbox_hosted',
        ];
    }

    public function computeWebhookSignature(string $rawPayload): string
    {
        $secret = (string) config('hospitality.payment.webhook_secret');

        return hash_hmac('sha256', $rawPayload, $secret);
    }

    public function handleVerifiedWebhook(string $provider, string $rawPayload, string $signatureHeader): array
    {
        $expected = $this->computeWebhookSignature($rawPayload);
        $signatureValid = $signatureHeader !== '' && hash_equals($expected, $signatureHeader);

        $data = json_decode($rawPayload, true);
        if (! is_array($data)) {
            throw new InvalidArgumentException('Malformed webhook JSON payload.');
        }

        $eventId = (string) ($data['event_id'] ?? '');
        $eventType = (string) ($data['event_type'] ?? 'payment.captured');

        if (! $signatureValid) {
            PaymentWebhookEvent::query()->create([
                'provider' => $provider,
                'event_id' => $eventId !== '' ? $eventId.'_invalid_'.Str::random(4) : 'invalid_'.Str::random(8),
                'event_type' => $eventType,
                'signature_valid' => false,
                'payload_json' => $data,
                'processing_status' => 'failed',
            ]);

            throw new InvalidArgumentException('Invalid webhook HMAC signature.');
        }

        if ($eventId === '') {
            throw new InvalidArgumentException('Webhook event_id is required.');
        }

        // Idempotency check
        $existing = PaymentWebhookEvent::query()
            ->where('provider', $provider)
            ->where('event_id', $eventId)
            ->first();

        if ($existing) {
            return ['status' => 'duplicate_ignored', 'event' => $existing];
        }

        return DB::transaction(function () use ($provider, $eventId, $eventType, $data): array {
            $event = PaymentWebhookEvent::query()->create([
                'provider' => $provider,
                'event_id' => $eventId,
                'event_type' => $eventType,
                'signature_valid' => true,
                'payload_json' => $data,
                'processing_status' => 'processed',
                'processed_at' => now(),
            ]);

            if ($eventType === 'payment.captured') {
                $booking = Booking::query()
                    ->where('booking_number', (string) ($data['booking_number'] ?? ''))
                    ->firstOrFail();

                $paymentMethod = match ($data['method'] ?? null) {
                    'upi' => PaymentMethod::Upi,
                    'bank_transfer', 'netbanking' => PaymentMethod::BankTransfer,
                    'card', 'card_terminal' => PaymentMethod::CardTerminal,
                    default => PaymentMethod::PaymentGateway,
                };

                $payment = $this->billing->recordPayment(
                    booking: $booking,
                    amount: (float) ($data['amount'] ?? 0),
                    method: $paymentMethod,
                    actor: null,
                    isAdvance: $booking->paid_amount <= 0.01,
                    externalReference: (string) ($data['gateway_payment_id'] ?? $eventId),
                    notes: "Captured via verified {$provider} checkout ({$eventId})",
                    gatewayProvider: $provider,
                    gatewayOrderId: $data['gateway_order_id'] ?? null,
                    gatewayPaymentId: $data['gateway_payment_id'] ?? null,
                );

                $freshBooking = $booking->fresh(['property', 'guest']);
                $invoice = $this->billing->syncOrIssueTaxInvoice($freshBooking);

                try {
                    if ($freshBooking->guest?->email) {
                        Mail::to($freshBooking->guest->email)->send(
                            new PaymentReceiptAndInvoiceMail($freshBooking, $invoice, $payment->fresh('receipt'))
                        );
                    }
                } catch (\Throwable) {
                    // Fault-isolated email delivery
                }

                return ['status' => 'processed', 'event' => $event, 'payment' => $payment->fresh('receipt'), 'invoice' => $invoice];
            }

            return ['status' => 'processed', 'event' => $event];
        });
    }
}
