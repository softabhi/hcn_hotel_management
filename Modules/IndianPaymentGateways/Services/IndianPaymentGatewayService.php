<?php

namespace Modules\IndianPaymentGateways\Services;

use App\Enums\PaymentMethod;
use App\Models\Booking;
use App\Models\Organization;
use App\Models\User;
use App\Services\AuditService;
use App\Services\FolioAndBillingService;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use InvalidArgumentException;
use Modules\IndianPaymentGateways\Models\PaymentGatewayConfig;
use Modules\IndianPaymentGateways\Models\PaymentGatewayTransaction;

class IndianPaymentGatewayService
{
    public function __construct(
        private readonly FolioAndBillingService $billing,
        private readonly AuditService $audit
    ) {}

    /**
     * @return array<string, array<string, mixed>>
     */
    public function catalog(): array
    {
        return [
            'razorpay' => [
                'display_name' => 'Razorpay India PG',
                'badge_label' => 'UPI · RuPay · Cards · NetBanking · EMI',
                'sort_order' => 1,
                'is_enabled' => true,
                'is_default' => true,
                'supported_methods' => ['upi_intent', 'upi_qr', 'rupay_cards', 'cards', 'netbanking', 'wallets', 'emi_paylater'],
                'credential_fields' => [
                    'key_id' => 'Key ID (rzp_live_... / rzp_test_...)',
                    'key_secret' => 'Key Secret',
                ],
            ],
            'phonepe_pg' => [
                'display_name' => 'PhonePe Payment Gateway',
                'badge_label' => 'UPI Intent · GPay/PhonePe/Paytm QR · Cards',
                'sort_order' => 2,
                'is_enabled' => true,
                'is_default' => false,
                'supported_methods' => ['upi_intent', 'upi_qr', 'rupay_cards', 'cards', 'netbanking'],
                'credential_fields' => [
                    'merchant_id' => 'Merchant ID (PGTESTPAYUAT / MID)',
                    'salt_key' => 'Salt Key',
                    'salt_index' => 'Salt Index (e.g. 1)',
                ],
            ],
            'paytm_pg' => [
                'display_name' => 'Paytm All-In-One PG',
                'badge_label' => 'Paytm UPI · Wallet · RuPay Credit on UPI',
                'sort_order' => 3,
                'is_enabled' => true,
                'is_default' => false,
                'supported_methods' => ['upi_intent', 'upi_qr', 'wallets', 'rupay_cards', 'cards', 'netbanking'],
                'credential_fields' => [
                    'mid' => 'Paytm Merchant ID (MID)',
                    'merchant_key' => 'Merchant Key (16/32 char)',
                    'website' => 'Website Code (DEFAULT / WEBSTAGING)',
                ],
            ],
            'cashfree' => [
                'display_name' => 'Cashfree Payments India',
                'badge_label' => 'Instant UPI · AutoPay · 65+ Indian Banks',
                'sort_order' => 4,
                'is_enabled' => false,
                'is_default' => false,
                'supported_methods' => ['upi_intent', 'upi_qr', 'rupay_cards', 'cards', 'netbanking', 'wallets', 'emi_paylater'],
                'credential_fields' => [
                    'app_id' => 'Client / App ID',
                    'secret_key' => 'Client Secret Key',
                ],
            ],
            'payu_india' => [
                'display_name' => 'PayU Biz / PayU Money India',
                'badge_label' => 'UPI · LazyPay · BharatQR · Cards',
                'sort_order' => 5,
                'is_enabled' => false,
                'is_default' => false,
                'supported_methods' => ['upi_intent', 'upi_qr', 'cards', 'netbanking', 'wallets', 'emi_paylater'],
                'credential_fields' => [
                    'merchant_key' => 'Merchant Key',
                    'merchant_salt' => 'Merchant Salt (v1/v2)',
                ],
            ],
            'ccavenue' => [
                'display_name' => 'CCAvenue Hospitality India',
                'badge_label' => '200+ NetBanking · Multi-Currency · Cards · UPI',
                'sort_order' => 6,
                'is_enabled' => false,
                'is_default' => false,
                'supported_methods' => ['cards', 'rupay_cards', 'netbanking', 'upi_intent', 'upi_qr', 'emi_paylater'],
                'credential_fields' => [
                    'merchant_id' => 'CCAvenue Merchant ID',
                    'access_code' => 'Access Code',
                    'working_key' => '32-Bit Working Key',
                ],
            ],
            'easebuzz' => [
                'display_name' => 'Easebuzz Smart Collect & PG',
                'badge_label' => 'Property Split-Settlement · UPI · Cards',
                'sort_order' => 7,
                'is_enabled' => false,
                'is_default' => false,
                'supported_methods' => ['upi_intent', 'upi_qr', 'rupay_cards', 'cards', 'netbanking'],
                'credential_fields' => [
                    'merchant_key' => 'Easebuzz Key',
                    'salt' => 'Easebuzz Salt',
                ],
            ],
            'upi_qr_direct' => [
                'display_name' => 'Direct Dynamic UPI QR & Intent (0% MDR)',
                'badge_label' => 'GPay · PhonePe · Paytm · BHIM · CRED Direct VPA',
                'sort_order' => 8,
                'is_enabled' => true,
                'is_default' => false,
                'supported_methods' => ['upi_intent', 'upi_qr'],
                'credential_fields' => [
                    'merchant_vpa' => 'Merchant UPI ID / VPA (e.g. hcnhospitality@icici)',
                    'payee_name' => 'Merchant Display Name',
                ],
            ],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function paymentRails(): array
    {
        return [
            'upi_intent' => 'UPI App Intent (GPay / PhonePe / Paytm / BHIM)',
            'upi_qr' => 'Dynamic BharatQR / Scan & Pay',
            'rupay_cards' => 'RuPay Debit & RuPay Credit on UPI',
            'cards' => 'Visa / Mastercard / Amex Cards',
            'netbanking' => 'Indian NetBanking (SBI, HDFC, ICICI, Axis + 60)',
            'wallets' => 'Mobile Wallets (Paytm, Amazon Pay, Mobikwik)',
            'emi_paylater' => 'No-Cost Card EMI & PayLater',
        ];
    }

    public function ensureCatalogSeeded(?int $organizationId = null): Collection
    {
        $orgId = $organizationId ?: Organization::query()->value('id');
        if (! $orgId) {
            return collect();
        }

        foreach ($this->catalog() as $code => $meta) {
            PaymentGatewayConfig::query()->firstOrCreate(
                [
                    'organization_id' => $orgId,
                    'gateway_code' => $code,
                ],
                [
                    'display_name' => $meta['display_name'],
                    'badge_label' => $meta['badge_label'],
                    'mode' => 'sandbox',
                    'is_enabled' => (bool) $meta['is_enabled'],
                    'is_default' => (bool) $meta['is_default'],
                    'sort_order' => (int) $meta['sort_order'],
                    'supported_methods_json' => $meta['supported_methods'],
                    'credential_fields_json' => $meta['credential_fields'],
                    'credentials_json' => $code === 'upi_qr_direct'
                        ? ['merchant_vpa' => 'hcnhospitality@icici', 'payee_name' => 'HCN Guest House Pvt Ltd']
                        : [],
                    'webhook_secret' => 'whsec_'.Str::random(24),
                ]
            );
        }

        return PaymentGatewayConfig::query()
            ->where('organization_id', $orgId)
            ->orderBy('sort_order')
            ->get();
    }

    /**
     * @return array<string, mixed>
     */
    public function publicMethodsPayload(?int $organizationId = null): array
    {
        $configs = $this->ensureCatalogSeeded($organizationId)->where('is_enabled', true)->values();
        $rails = $this->paymentRails();

        return [
            'available_rails' => $rails,
            'gateways' => $configs->map(fn (PaymentGatewayConfig $c): array => [
                'gateway_code' => $c->gateway_code,
                'display_name' => $c->display_name,
                'badge_label' => $c->badge_label,
                'mode' => $c->mode,
                'is_default' => $c->is_default,
                'live_ready' => $c->hasLiveCredentials(),
                'convenience_fee_percent' => (float) $c->convenience_fee_percent,
                'supported_methods' => $c->supported_methods_json ?? [],
            ])->all(),
        ];
    }

    /**
     * Initiate a payment order across any enabled Indian gateway (Live API when configured + Sandbox/UPI QR model).
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    public function initiatePayment(array $data, ?User $actor = null): array
    {
        $booking = ! empty($data['booking_id'])
            ? Booking::query()->with(['property', 'guest'])->find((int) $data['booking_id'])
            : (! empty($data['booking_number'])
                ? Booking::query()->with(['property', 'guest'])->where('booking_number', (string) $data['booking_number'])->first()
                : null);

        $orgId = (int) ($booking?->organization_id ?? $data['organization_id'] ?? Organization::query()->value('id'));
        $this->ensureCatalogSeeded($orgId);

        $gatewayCode = (string) ($data['gateway_code'] ?? '');
        $config = $gatewayCode !== ''
            ? PaymentGatewayConfig::query()->where('organization_id', $orgId)->where('gateway_code', $gatewayCode)->first()
            : PaymentGatewayConfig::query()->where('organization_id', $orgId)->where('is_enabled', true)->orderByDesc('is_default')->orderBy('sort_order')->first();

        if (! $config || ! $config->is_enabled) {
            throw new InvalidArgumentException('Selected payment gateway is not enabled. Please choose an active payment method.');
        }

        $amount = round(max(1.0, (float) ($data['amount'] ?? $booking?->balance_due ?? 0)), 2);
        $rail = (string) ($data['payment_rail'] ?? 'upi_intent');
        $txRef = 'PG-'.now()->format('Ymd').'-'.strtoupper(Str::random(6));

        $creds = is_array($config->credentials_json) ? $config->credentials_json : [];
        if ($config->gateway_code === 'razorpay') {
            $creds['key_id'] = trim((string) ($creds['key_id'] ?? config('hospitality.payment.razorpay_key_id') ?? ''));
            $creds['key_secret'] = trim((string) ($creds['key_secret'] ?? config('hospitality.payment.razorpay_key_secret') ?? ''));
        }

        $vpa = trim((string) ($creds['merchant_vpa'] ?? 'hcnhospitality@icici')) ?: 'hcnhospitality@icici';
        $payee = trim((string) ($creds['payee_name'] ?? 'HCN Hospitality Kolkata')) ?: 'HCN Hospitality Kolkata';
        $upiUri = 'upi://pay?pa='.rawurlencode($vpa)
            .'&pn='.rawurlencode($payee)
            .'&tr='.rawurlencode($txRef)
            .'&tn='.rawurlencode('Stay '.($booking?->booking_number ?? $txRef))
            .'&am='.number_format($amount, 2, '.', '')
            .'&cu=INR';

        $gatewayOrderId = 'ord_'.strtolower($config->gateway_code).'_'.Str::random(12);
        $providerMeta = ['driver' => $config->mode];

        $hasRazorpayKeys = $config->gateway_code === 'razorpay'
            && ($creds['key_id'] ?? '') !== ''
            && ($creds['key_secret'] ?? '') !== '';

        if ($hasRazorpayKeys || ($config->mode === 'live' && $config->hasLiveCredentials())) {
            $liveOrder = $this->attemptLiveOrderCreation($config, $creds, $txRef, $amount, $booking);
            $gatewayOrderId = $liveOrder['gateway_order_id'] ?? $gatewayOrderId;
            $providerMeta = array_merge($providerMeta, $liveOrder);
        }

        $secret = (string) ($config->webhook_secret ?: config('app.key'));
        $signatureHash = hash_hmac('sha256', $txRef.'|'.$gatewayOrderId.'|'.number_format($amount, 2, '.', ''), $secret);

        $tx = PaymentGatewayTransaction::query()->create([
            'organization_id' => $orgId,
            'property_id' => $booking?->property_id,
            'booking_id' => $booking?->id,
            'transaction_ref' => $txRef,
            'gateway_code' => $config->gateway_code,
            'payment_rail' => $rail,
            'mode' => $config->mode,
            'amount' => $amount,
            'currency' => 'INR',
            'gateway_order_id' => $gatewayOrderId,
            'signature_hash' => $signatureHash,
            'upi_intent_uri' => $upiUri,
            'payer_name' => (string) ($data['payer_name'] ?? $booking?->guest?->full_name ?? $actor?->name ?? 'Guest'),
            'payer_phone' => (string) ($data['payer_phone'] ?? $booking?->guest?->phone ?? $actor?->phone ?? ''),
            'payer_email' => (string) ($data['payer_email'] ?? $booking?->guest?->email ?? $actor?->email ?? ''),
            'status' => 'initiated',
            'gateway_response_json' => $providerMeta,
        ]);

        $sdkOptions = array_merge($providerMeta, [
            'key_id' => $providerMeta['key_id'] ?? ($config->gateway_code === 'razorpay' ? ($creds['key_id'] ?? '') : null),
            'order_id' => str_starts_with($gatewayOrderId, 'order_') ? $gatewayOrderId : null,
            'amount_paise' => (int) round($amount * 100),
            'name' => $booking?->property?->name ?? 'BookingHai Hospitality',
            'description' => 'Reservation '.($booking?->booking_number ?? $txRef),
            'prefill' => [
                'name' => (string) $tx->payer_name,
                'email' => (string) $tx->payer_email,
                'contact' => (string) $tx->payer_phone,
            ],
        ]);

        return [
            'transaction_ref' => $tx->transaction_ref,
            'gateway_code' => $tx->gateway_code,
            'gateway_name' => $config->display_name,
            'payment_rail' => $tx->payment_rail,
            'mode' => $tx->mode,
            'amount' => (float) $tx->amount,
            'currency' => $tx->currency,
            'gateway_order_id' => $tx->gateway_order_id,
            'upi_intent_uri' => $tx->upi_intent_uri,
            'verification_signature' => $signatureHash,
            'checkout_sdk_options' => $sdkOptions,
        ];
    }

    /**
     * Verify signature / UTR and capture payment into Booking Folio & Receipt ledger.
     *
     * @param  array<string, mixed>  $data
     */
    public function verifyAndCapturePayment(array $data, ?User $actor = null): PaymentGatewayTransaction
    {
        return DB::transaction(function () use ($data, $actor): PaymentGatewayTransaction {
            $tx = PaymentGatewayTransaction::query()
                ->where('transaction_ref', (string) ($data['transaction_ref'] ?? ''))
                ->lockForUpdate()
                ->firstOrFail();

            if ($tx->status === 'captured') {
                return $tx->fresh(['booking', 'payment']);
            }

            $config = PaymentGatewayConfig::query()
                ->where('organization_id', $tx->organization_id)
                ->where('gateway_code', $tx->gateway_code)
                ->first();

            $providedSig = (string) ($data['verification_signature'] ?? '');
            $razorpaySig = (string) ($data['razorpay_signature'] ?? '');
            $gatewayPaymentId = trim((string) ($data['gateway_payment_id'] ?? '')) ?: ('pay_'.strtolower($tx->gateway_code).'_'.Str::random(10));
            $utr = trim((string) ($data['utr_or_bank_ref'] ?? '')) ?: ('UTR'.now()->format('ymdHis').random_int(10, 99));

            $verified = false;
            if ($razorpaySig !== '') {
                $keySecret = trim((string) (($config?->credentials_json ?? [])['key_secret'] ?? config('hospitality.payment.razorpay_key_secret') ?? ''));
                if ($keySecret !== '') {
                    $expectedRzp = hash_hmac('sha256', $tx->gateway_order_id.'|'.$gatewayPaymentId, $keySecret);
                    $verified = hash_equals($expectedRzp, $razorpaySig);
                }
            } else {
                if ($providedSig !== '' && $tx->signature_hash) {
                    $verified = hash_equals($tx->signature_hash, $providedSig);
                }

                if (! $verified && $tx->gateway_code === 'upi_qr_direct' && strlen($utr) >= 8) {
                    $verified = true;
                }
            }

            if (! $verified) {
                $tx->update(['status' => 'failed']);
                throw new InvalidArgumentException('Payment cryptographic signature verification failed.');
            }

            $paymentId = $tx->payment_id;
            if (! $paymentId && $tx->booking_id) {
                $booking = Booking::query()->find($tx->booking_id);
                if ($booking) {
                    $methodEnum = in_array($tx->payment_rail, ['upi_intent', 'upi_qr'], true)
                        ? PaymentMethod::Upi
                        : PaymentMethod::PaymentGateway;

                    $payment = $this->billing->recordPayment(
                        $booking,
                        (float) $tx->amount,
                        $methodEnum,
                        $actor,
                        $booking->paid_amount <= 0.01,
                        $utr,
                        "Captured via {$tx->gateway_code} ({$tx->payment_rail})",
                        $tx->gateway_code,
                        $tx->gateway_order_id,
                        $gatewayPaymentId
                    );
                    $paymentId = $payment->id;
                }
            }

            $tx->update([
                'payment_id' => $paymentId,
                'gateway_payment_id' => $gatewayPaymentId,
                'utr_or_bank_ref' => $utr,
                'status' => 'captured',
                'verified_at' => now(),
            ]);

            $this->audit->record('payment_gateway.captured', $actor, $tx->organization_id, $tx->property_id, $tx);

            return $tx->fresh(['booking', 'payment']);
        });
    }

    /**
     * @param  array<string, mixed>  $creds
     * @return array<string, mixed>
     */
    private function attemptLiveOrderCreation(
        PaymentGatewayConfig $config,
        array $creds,
        string $txRef,
        float $amount,
        ?Booking $booking
    ): array {
        try {
            if ($config->gateway_code === 'razorpay') {
                $res = Http::withBasicAuth((string) $creds['key_id'], (string) $creds['key_secret'])
                    ->timeout(8)
                    ->post('https://api.razorpay.com/v1/orders', [
                        'amount' => (int) round($amount * 100),
                        'currency' => 'INR',
                        'receipt' => $txRef,
                        'notes' => ['booking' => $booking?->booking_number ?? $txRef],
                    ]);
                if ($res->successful() && $res->json('id')) {
                    return [
                        'gateway_order_id' => (string) $res->json('id'),
                        'key_id' => (string) $creds['key_id'],
                        'live_api_called' => true,
                    ];
                }

                return [
                    'key_id' => (string) $creds['key_id'],
                    'live_api_warning' => (string) ($res->json('error.description') ?? ('Razorpay order creation failed (HTTP '.$res->status().')')),
                ];
            } elseif ($config->gateway_code === 'cashfree') {
                $res = Http::withHeaders([
                    'x-client-id' => (string) $creds['app_id'],
                    'x-client-secret' => (string) $creds['secret_key'],
                    'x-api-version' => '2023-08-01',
                ])->timeout(8)->post('https://api.cashfree.com/pg/orders', [
                    'order_id' => $txRef,
                    'order_amount' => $amount,
                    'order_currency' => 'INR',
                    'customer_details' => [
                        'customer_id' => 'cust_'.($booking?->guest_id ?? 'walkin'),
                        'customer_phone' => preg_replace('/\D+/', '', (string) ($booking?->guest?->phone ?? '9830040018')) ?: '9830040018',
                    ],
                ]);
                if ($res->successful() && $res->json('payment_session_id')) {
                    return [
                        'gateway_order_id' => (string) ($res->json('cf_order_id') ?? $txRef),
                        'payment_session_id' => (string) $res->json('payment_session_id'),
                        'live_api_called' => true,
                    ];
                }
            } elseif ($config->gateway_code === 'phonepe_pg') {
                $payload = base64_encode((string) json_encode([
                    'merchantId' => (string) $creds['merchant_id'],
                    'merchantTransactionId' => $txRef,
                    'amount' => (int) round($amount * 100),
                    'paymentInstrument' => ['type' => 'PAY_PAGE'],
                ]));
                $saltIdx = trim((string) ($creds['salt_index'] ?? '1')) ?: '1';
                $xVerify = hash('sha256', $payload.'/pg/v1/pay'.(string) $creds['salt_key']).'###'.$saltIdx;

                return [
                    'gateway_order_id' => $txRef,
                    'x_verify_checksum' => $xVerify,
                    'payload_base64' => $payload,
                ];
            } elseif (in_array($config->gateway_code, ['payu_india', 'easebuzz'], true)) {
                $key = (string) ($creds['merchant_key'] ?? '');
                $salt = (string) ($creds['merchant_salt'] ?? $creds['salt'] ?? '');
                $amtStr = number_format($amount, 2, '.', '');
                $prod = 'HCN_STAY_'.($booking?->booking_number ?? $txRef);
                $fname = (string) ($booking?->guest?->full_name ?? 'Guest');
                $email = (string) ($booking?->guest?->email ?? 'guest@hcnguesthouse.com');
                $hash = hash('sha512', "{$key}|{$txRef}|{$amtStr}|{$prod}|{$fname}|{$email}|||||||||||{$salt}");

                return [
                    'gateway_order_id' => $txRef,
                    'merchant_key' => $key,
                    'sha512_hash' => $hash,
                ];
            }
        } catch (\Throwable $e) {
            return ['live_api_warning' => $e->getMessage()];
        }

        return [];
    }
}
