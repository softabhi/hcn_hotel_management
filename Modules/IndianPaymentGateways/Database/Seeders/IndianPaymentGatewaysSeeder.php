<?php

namespace Modules\IndianPaymentGateways\Database\Seeders;

use App\Models\Booking;
use App\Models\Organization;
use Illuminate\Database\Seeder;
use Modules\IndianPaymentGateways\Models\PaymentGatewayTransaction;
use Modules\IndianPaymentGateways\Services\IndianPaymentGatewayService;

class IndianPaymentGatewaysSeeder extends Seeder
{
    public function run(?int $organizationId = null): void
    {
        $org = $organizationId ? Organization::query()->find($organizationId) : Organization::query()->first();
        if (! $org) {
            return;
        }

        /** @var IndianPaymentGatewayService $service */
        $service = app(IndianPaymentGatewayService::class);
        $service->ensureCatalogSeeded($org->id);

        if (! PaymentGatewayTransaction::query()->where('organization_id', $org->id)->exists()) {
            $booking = Booking::query()->where('organization_id', $org->id)->first();
            if ($booking) {
                $session = $service->initiatePayment([
                    'organization_id' => $org->id,
                    'booking_id' => $booking->id,
                    'gateway_code' => 'razorpay',
                    'payment_rail' => 'upi_intent',
                    'amount' => 500,
                ]);
                $service->verifyAndCapturePayment([
                    'transaction_ref' => $session['transaction_ref'],
                    'verification_signature' => $session['verification_signature'],
                    'utr_or_bank_ref' => '431988102934',
                ]);
            }
        }
    }
}
