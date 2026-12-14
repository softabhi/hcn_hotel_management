<?php

namespace Modules\IndianPaymentGateways\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Organization;
use App\Models\User;
use App\Services\ModuleManagerService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Modules\IndianPaymentGateways\Services\IndianPaymentGatewayService;

class IndianPaymentsApiController extends Controller
{
    public function methods(ModuleManagerService $modules, IndianPaymentGatewayService $service): JsonResponse
    {
        $orgId = Organization::query()->value('id');
        if (! $modules->isActive(ModuleManagerService::MODULE_INDIAN_PAYMENTS, $orgId)) {
            return response()->json([
                'success' => false,
                'message' => 'Indian Payment Gateways module is not active.',
            ], 403);
        }

        return response()->json([
            'success' => true,
            'message' => 'Active Indian payment gateways & UPI rails retrieved.',
            'data' => $service->publicMethodsPayload($orgId),
        ]);
    }

    public function initiate(Request $request, ModuleManagerService $modules, IndianPaymentGatewayService $service): JsonResponse
    {
        $orgId = Organization::query()->value('id');
        if (! $modules->isActive(ModuleManagerService::MODULE_INDIAN_PAYMENTS, $orgId)) {
            return response()->json([
                'success' => false,
                'message' => 'Indian Payment Gateways module is not active.',
            ], 403);
        }

        $validated = $request->validate([
            'booking_id' => ['nullable', 'integer', 'exists:bookings,id'],
            'booking_number' => ['nullable', 'string', 'max:50'],
            'gateway_code' => ['nullable', 'string', 'max:50'],
            'payment_rail' => ['nullable', 'string', 'max:40'],
            'amount' => ['required', 'numeric', 'min:1'],
            'payer_name' => ['nullable', 'string', 'max:120'],
            'payer_phone' => ['nullable', 'string', 'max:32'],
            'payer_email' => ['nullable', 'email', 'max:150'],
        ]);

        try {
            $session = $service->initiatePayment(
                array_merge($validated, ['organization_id' => $orgId]),
                $this->resolveBearerUser($request)
            );

            return response()->json([
                'success' => true,
                'message' => 'Indian payment gateway session initiated.',
                'data' => $session,
            ], 201);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    public function verify(Request $request, ModuleManagerService $modules, IndianPaymentGatewayService $service): JsonResponse
    {
        $orgId = Organization::query()->value('id');
        if (! $modules->isActive(ModuleManagerService::MODULE_INDIAN_PAYMENTS, $orgId)) {
            return response()->json([
                'success' => false,
                'message' => 'Indian Payment Gateways module is not active.',
            ], 403);
        }

        $validated = $request->validate([
            'transaction_ref' => ['required', 'string', 'max:45'],
            'verification_signature' => ['nullable', 'string', 'max:190'],
            'razorpay_signature' => ['nullable', 'string', 'max:190'],
            'gateway_payment_id' => ['nullable', 'string', 'max:120'],
            'utr_or_bank_ref' => ['nullable', 'string', 'max:80'],
        ]);

        try {
            $tx = $service->verifyAndCapturePayment($validated, $this->resolveBearerUser($request));

            return response()->json([
                'success' => true,
                'message' => "Payment {$tx->transaction_ref} verified & captured!",
                'data' => $tx,
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    private function resolveBearerUser(Request $request): ?User
    {
        $token = $request->bearerToken();
        if (! $token) {
            return null;
        }

        return User::query()->where('api_token_hash', hash('sha256', $token))->where('is_active', true)->first();
    }
}
