<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Services\PaymentGatewayService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use InvalidArgumentException;
use Throwable;

class PaymentWebhookController extends Controller
{
    public function handle(Request $request, string $provider, PaymentGatewayService $gateway): JsonResponse
    {
        $rawBody = $request->getContent();
        $signature = (string) ($request->header('X-Webhook-Signature') ?? $request->header('X-Razorpay-Signature') ?? '');

        try {
            $result = $gateway->handleVerifiedWebhook($provider, $rawBody, $signature);

            return response()->json([
                'success' => true,
                'message' => $result['status'] === 'duplicate_ignored' ? 'Duplicate webhook event ignored.' : 'Webhook processed.',
                'data' => [
                    'status' => $result['status'],
                    'event_id' => $result['event']->event_id,
                ],
            ]);
        } catch (InvalidArgumentException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 400);
        } catch (Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }
}
