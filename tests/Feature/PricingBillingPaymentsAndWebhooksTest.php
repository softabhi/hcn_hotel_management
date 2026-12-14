<?php

namespace Tests\Feature;

use App\Enums\BookingStatus;
use App\Enums\PaymentMethod;
use App\Models\Booking;
use App\Models\Property;
use App\Models\RoomType;
use App\Models\User;
use App\Services\BookingService;
use App\Services\FolioAndBillingService;
use App\Services\PaymentGatewayService;
use App\Services\PricingService;
use Carbon\Carbon;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PricingBillingPaymentsAndWebhooksTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_india_gst_slabs_intra_state_cgst_sgst_vs_inter_state_igst_and_coupon(): void
    {
        /** @var PricingService $pricing */
        $pricing = app(PricingService::class);

        $slk = Property::query()->where('code', 'HCN-SLK')->firstOrFail();
        $pod = RoomType::query()->where('property_id', $slk->id)->where('code', 'POD-MX')->firstOrFail();
        $monday = Carbon::parse('next monday');
        $tuesday = $monday->copy()->addDay();

        // <= ₹1000 tariff triggers 0% GST slab
        $podQuote = $pricing->calculateQuote($slk, $pod, $monday, $tuesday, 1, 1, 0, 0, null, null, 'West Bengal');
        $this->assertEquals(0.0, $podQuote['tax_amount']);

        // ₹3200 tariff triggers 12% GST -> split 6% CGST + 6% SGST in West Bengal
        $muk = Property::query()->where('code', 'HCN-MUK')->firstOrFail();
        $dlx = RoomType::query()->where('property_id', $muk->id)->where('code', 'DLX')->firstOrFail();
        $mukQuote = $pricing->calculateQuote($muk, $dlx, $monday, $tuesday, 1, 2, 0, 0, null, null, 'West Bengal');
        $this->assertEquals(12.0, $mukQuote['tax_rate_percent']);
        $this->assertEquals($mukQuote['cgst'], $mukQuote['sgst']);
        $this->assertEquals(0.0, $mukQuote['igst']);

        // ₹8400 tariff triggers 18% GST -> full IGST for inter-state Maharashtra guest + 10% WELCOME10 discount
        $bally = Property::query()->where('code', 'HCN-BALLY')->firstOrFail();
        $pres = RoomType::query()->where('property_id', $bally->id)->where('code', 'PRES')->firstOrFail();
        $ballyQuote = $pricing->calculateQuote($bally, $pres, $monday, $tuesday, 1, 2, 0, 0, null, 'WELCOME10', 'Maharashtra');
        $this->assertEquals(840.0, $ballyQuote['discount']);
        $this->assertEquals(18.0, $ballyQuote['tax_rate_percent']);
        $this->assertEquals(0.0, $ballyQuote['cgst']);
        $this->assertEquals(0.0, $ballyQuote['sgst']);
        $this->assertGreaterThan(0.0, $ballyQuote['igst']);
    }

    public function test_folio_invoice_payment_refund_credit_note_and_cash_shift_lifecycle(): void
    {
        $owner = User::query()->where('email', 'owner@hcnguesthouse.com')->firstOrFail();
        $muk = Property::query()->where('code', 'HCN-MUK')->firstOrFail();
        $dlx = RoomType::query()->where('property_id', $muk->id)->where('code', 'DLX')->firstOrFail();

        /** @var BookingService $bookings */
        $bookings = app(BookingService::class);
        /** @var FolioAndBillingService $billing */
        $billing = app(FolioAndBillingService::class);

        $shift = $billing->openCashShift($muk->organization_id, $muk->id, $owner, 5000.0);
        $this->assertEquals('open', $shift->status);

        $booking = $bookings->createBooking([
            'property_id' => $muk->id,
            'room_type_id' => $dlx->id,
            'check_in_date' => now()->addDays(18)->toDateString(),
            'check_out_date' => now()->addDays(20)->toDateString(),
            'quantity' => 1,
            'adults' => 2,
            'status' => BookingStatus::Confirmed->value,
            'guest' => ['full_name' => 'Billing Test Guest', 'phone' => '+919830044321', 'state' => 'West Bengal'],
        ], $owner);

        $billing->addFolioCharge($booking, 'food_beverage', 'Bengali Dinner Thali x2', 2, 450, 5.0, $owner);
        $payment = $billing->recordPayment($booking->fresh(), 2000.0, PaymentMethod::Cash, $owner, true, 'DESK-CASH-1');
        $this->assertNotNull($payment->receipt);

        $invoice = $billing->issueInvoice($booking->fresh(), 'tax_invoice', $owner);
        $this->assertStringStartsWith('INV-HCNMUK-', $invoice->invoice_number);

        $refund = $billing->processRefund($payment, 500.0, 'Excess cash adjustment', 'cash', $owner);
        $this->assertEquals(500.0, $refund->amount);

        $cn = $billing->issueCreditNote($invoice, 450.0, 'Complimentary dinner waiver', $owner);
        $this->assertStringStartsWith('CN-', $cn->credit_note_number);

        $closed = $billing->closeCashShift($shift->fresh(), 6500.0, 'End of evening shift', $owner);
        $this->assertEquals('closed', $closed->status);
    }

    public function test_hmac_payment_webhook_verification_and_idempotency(): void
    {
        $booking = Booking::query()->where('status', BookingStatus::Confirmed->value)->latest()->firstOrFail();
        $initialPaid = (float) $booking->paid_amount;

        /** @var PaymentGatewayService $gateway */
        $gateway = app(PaymentGatewayService::class);

        $payload = json_encode([
            'event_id' => 'evt_test_998877',
            'event_type' => 'payment.captured',
            'booking_number' => $booking->booking_number,
            'amount' => 1500.0,
            'gateway_order_id' => 'ord_sbx_100',
            'gateway_payment_id' => 'pay_sbx_100',
        ], JSON_THROW_ON_ERROR);

        // Tampered signature rejected
        $badResp = $this->call('POST', '/api/v1/webhooks/payments/razorpay', [], [], [], [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_X_WEBHOOK_SIGNATURE' => 'tampered-signature',
        ], $payload);
        $badResp->assertStatus(400);
        $this->assertEquals($initialPaid, (float) $booking->fresh()->paid_amount);

        // Valid HMAC signature processes once
        $validSig = $gateway->computeWebhookSignature($payload);
        $okResp = $this->call('POST', '/api/v1/webhooks/payments/razorpay', [], [], [], [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_X_WEBHOOK_SIGNATURE' => $validSig,
        ], $payload);
        $okResp->assertOk()->assertJsonPath('data.status', 'processed');
        $this->assertEquals($initialPaid + 1500.0, (float) $booking->fresh()->paid_amount);

        // Replay of exact event_id is safely ignored
        $replayResp = $this->call('POST', '/api/v1/webhooks/payments/razorpay', [], [], [], [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_X_WEBHOOK_SIGNATURE' => $validSig,
        ], $payload);
        $replayResp->assertOk()->assertJsonPath('data.status', 'duplicate_ignored');
        $this->assertEquals($initialPaid + 1500.0, (float) $booking->fresh()->paid_amount);
    }
}
