<?php

namespace App\Http\Controllers\Api\V1;

use App\Enums\BookingChannel;
use App\Enums\BookingStatus;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Invoice;
use App\Models\Review;
use App\Services\BookingService;
use App\Services\CustomerAuthService;
use App\Services\PaymentGatewayService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Throwable;

class GuestPortalApiController extends Controller
{
    public function bookings(Request $request, CustomerAuthService $auth): JsonResponse
    {
        $bookings = $auth->bookingsForUserQuery($request->user())
            ->with(['property', 'items.roomType', 'items.room', 'items.bed', 'folio.items', 'payments.receipt', 'invoices.lines'])
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')))
            ->orderByDesc('created_at')
            ->get()
            ->map(fn (Booking $b) => $this->transformBooking($b));

        return response()->json([
            'success' => true,
            'message' => 'Guest reservations loaded.',
            'data' => $bookings,
        ]);
    }

    public function createBooking(Request $request, BookingService $bookings, CustomerAuthService $auth): JsonResponse
    {
        $user = $request->user();
        $guest = $auth->ensureGuestProfileForUser($user);

        $validated = $request->validate([
            'property_id' => ['required', 'exists:properties,id'],
            'room_type_id' => ['required', 'exists:room_types,id'],
            'rate_plan_id' => ['nullable', 'exists:rate_plans,id'],
            'check_in_date' => ['required', 'date'],
            'check_out_date' => ['required', 'date', 'after:check_in_date'],
            'quantity' => ['nullable', 'integer', 'min:1', 'max:20'],
            'adults' => ['required', 'integer', 'min:1', 'max:40'],
            'children' => ['nullable', 'integer', 'min:0', 'max:20'],
            'status' => ['nullable', 'in:enquiry,hold,pending_confirmation'],
            'channel' => ['nullable', 'string'],
            'coupon_code' => ['nullable', 'string', 'max:40'],
            'special_requests' => ['nullable', 'string', 'max:500'],
            'idempotency_key' => ['nullable', 'string', 'max:100'],
            'guest.full_name' => ['nullable', 'string', 'max:150'],
            'guest.phone' => ['nullable', 'string', 'max:32'],
            'guest.email' => ['nullable', 'email', 'max:150'],
            'guest.state' => ['nullable', 'string', 'max:80'],
            'guest.company_name' => ['nullable', 'string', 'max:150'],
            'guest.company_gstin' => ['nullable', 'string', 'max:25'],
            'whatsapp_consent' => ['nullable', 'boolean'],
            'email_consent' => ['nullable', 'boolean'],
        ]);

        $validated['channel'] ??= ($validated['status'] ?? 'hold') === 'enquiry'
            ? BookingChannel::WhatsAppEnquiry->value
            : BookingChannel::PublicWebsite->value;

        $validated['guest'] = [
            'full_name' => $validated['guest']['full_name'] ?? $user->name,
            'phone' => $validated['guest']['phone'] ?? ($user->phone ?: $guest->phone),
            'email' => $validated['guest']['email'] ?? $user->email,
            'state' => $validated['guest']['state'] ?? ($guest->state ?: 'West Bengal'),
            'company_name' => $validated['guest']['company_name'] ?? $guest->company_name,
            'company_gstin' => $validated['guest']['company_gstin'] ?? $guest->company_gstin,
        ];

        try {
            $booking = $bookings->createBooking($validated, $user);

            return response()->json([
                'success' => true,
                'message' => 'Booking created successfully.',
                'data' => $this->transformBooking($booking->fresh(['property', 'guest', 'items.roomType', 'items.room', 'items.bed', 'folio.items', 'payments.receipt', 'invoices.lines'])),
            ], 201);
        } catch (Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 409);
        }
    }

    public function showBooking(string $bookingNumber, Request $request, CustomerAuthService $auth): JsonResponse
    {
        $booking = $auth->bookingsForUserQuery($request->user())
            ->with(['property', 'guest', 'items.roomType', 'items.room', 'items.bed', 'folio.items', 'payments.receipt', 'invoices.lines'])
            ->where('booking_number', $bookingNumber)
            ->firstOrFail();

        return response()->json([
            'success' => true,
            'message' => 'Booking detail loaded.',
            'data' => $this->transformBooking($booking),
        ]);
    }

    public function cancelBooking(string $bookingNumber, Request $request, CustomerAuthService $auth, BookingService $bookings): JsonResponse
    {
        $booking = $auth->bookingsForUserQuery($request->user())
            ->where('booking_number', $bookingNumber)
            ->firstOrFail();

        $validated = $request->validate([
            'reason' => ['nullable', 'string', 'max:250'],
        ]);

        try {
            $cancelled = $bookings->cancelBooking($booking, $validated['reason'] ?? 'Cancelled by guest in app', $request->user());

            return response()->json([
                'success' => true,
                'message' => 'Reservation cancelled successfully.',
                'data' => $this->transformBooking($cancelled->fresh(['property', 'items.roomType', 'items.room', 'items.bed', 'folio.items', 'payments.receipt', 'invoices.lines'])),
            ]);
        } catch (Throwable $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        }
    }

    public function checkoutSession(string $bookingNumber, Request $request, CustomerAuthService $auth, PaymentGatewayService $gateway): JsonResponse
    {
        $booking = $auth->bookingsForUserQuery($request->user())
            ->where('booking_number', $bookingNumber)
            ->firstOrFail();

        if (in_array($booking->status, [BookingStatus::Cancelled, BookingStatus::Enquiry], true)) {
            return response()->json([
                'success' => false,
                'message' => 'Online bill payment is only available for Hold, Confirmed, Checked-In, or Checked-Out stays.',
            ], 422);
        }

        $validated = $request->validate([
            'payment_scope' => ['nullable', 'in:full_balance,deposit,custom'],
            'amount' => ['nullable', 'numeric', 'min:1'],
        ]);

        $balanceDue = round((float) $booking->balance_due, 2);
        if ($balanceDue <= 0.01) {
            return response()->json(['success' => false, 'message' => 'This booking bill is already settled in full.'], 422);
        }

        $scope = $validated['payment_scope'] ?? 'full_balance';
        $amountToPay = match ($scope) {
            'deposit' => min($balanceDue, max((float) $booking->deposit_required_amount, min($balanceDue, 1000.0))),
            'custom' => min($balanceDue, max(1.0, (float) ($validated['amount'] ?? $balanceDue))),
            default => $balanceDue,
        };

        $session = $gateway->createCheckoutSession($booking, $amountToPay);

        return response()->json([
            'success' => true,
            'message' => 'Checkout session created.',
            'data' => array_merge($session, [
                'booking_number' => $booking->booking_number,
                'balance_due' => $balanceDue,
            ]),
        ]);
    }

    public function payBill(string $bookingNumber, Request $request, CustomerAuthService $auth, PaymentGatewayService $gateway): JsonResponse
    {
        $booking = $auth->bookingsForUserQuery($request->user())
            ->where('booking_number', $bookingNumber)
            ->firstOrFail();

        if (in_array($booking->status, [BookingStatus::Cancelled, BookingStatus::Enquiry], true)) {
            return response()->json([
                'success' => false,
                'message' => 'This reservation status does not accept online payments.',
            ], 422);
        }

        $validated = $request->validate([
            'payment_scope' => ['nullable', 'in:full_balance,deposit,custom'],
            'amount' => ['nullable', 'numeric', 'min:1'],
            'method' => ['nullable', 'in:upi,card,netbanking,payment_gateway'],
            'gateway_order_id' => ['nullable', 'string', 'max:120'],
            'gateway_payment_id' => ['nullable', 'string', 'max:120'],
        ]);

        $balanceDue = round((float) $booking->balance_due, 2);
        if ($balanceDue <= 0.01) {
            return response()->json(['success' => false, 'message' => 'No remaining balance due on this reservation.'], 422);
        }

        $scope = $validated['payment_scope'] ?? 'full_balance';
        $amountToPay = round(match ($scope) {
            'deposit' => min($balanceDue, max((float) $booking->deposit_required_amount, min($balanceDue, 1000.0))),
            'custom' => min($balanceDue, max(1.0, (float) ($validated['amount'] ?? $balanceDue))),
            default => $balanceDue,
        }, 2);

        $session = $gateway->createCheckoutSession($booking, $amountToPay);
        $payload = json_encode([
            'event_id' => 'evt_app_'.Str::random(12),
            'event_type' => 'payment.captured',
            'booking_number' => $booking->booking_number,
            'gateway_order_id' => $validated['gateway_order_id'] ?? $session['order_id'],
            'gateway_payment_id' => $validated['gateway_payment_id'] ?? ('pay_app_'.Str::random(10)),
            'amount' => $amountToPay,
            'currency' => $booking->currency,
            'method' => $validated['method'] ?? 'upi',
        ], JSON_THROW_ON_ERROR);

        $signature = $gateway->computeWebhookSignature($payload);
        $result = $gateway->handleVerifiedWebhook($session['provider'], $payload, $signature);

        $fresh = $booking->fresh(['property', 'guest', 'items.roomType', 'items.room', 'items.bed', 'folio.items', 'payments.receipt', 'invoices.lines']);

        return response()->json([
            'success' => true,
            'message' => 'Payment captured and itemized GST invoice emailed.',
            'data' => [
                'booking' => $this->transformBooking($fresh),
                'payment' => $result['payment'] ?? null,
                'invoice' => $result['invoice'] ?? null,
            ],
        ]);
    }

    public function invoices(Request $request, CustomerAuthService $auth): JsonResponse
    {
        $bookingIds = $auth->bookingsForUserQuery($request->user())->pluck('id');
        $invoices = Invoice::query()
            ->whereIn('booking_id', $bookingIds)
            ->with(['property:id,name,area,gstin', 'booking:id,booking_number,check_in_date,check_out_date', 'lines'])
            ->latest('id')
            ->get()
            ->map(function ($inv) {
                return array_merge($inv->toArray(), [
                    'printable_url' => url('/documents/invoices/'.$inv->public_token),
                ]);
            });

        return response()->json([
            'success' => true,
            'message' => 'GST invoices retrieved.',
            'data' => $invoices,
        ]);
    }

    public function showInvoice(string $invoiceNumber, Request $request, CustomerAuthService $auth): JsonResponse
    {
        $bookingIds = $auth->bookingsForUserQuery($request->user())->pluck('id');
        $invoice = Invoice::query()
            ->whereIn('booking_id', $bookingIds)
            ->where('invoice_number', $invoiceNumber)
            ->with(['property', 'booking.payments.receipt', 'lines', 'guest'])
            ->firstOrFail();

        return response()->json([
            'success' => true,
            'message' => 'GST tax invoice loaded.',
            'data' => array_merge($invoice->toArray(), [
                'printable_url' => url('/documents/invoices/'.$invoice->public_token),
            ]),
        ]);
    }

    public function submitReview(Request $request, CustomerAuthService $auth): JsonResponse
    {
        $validated = $request->validate([
            'booking_number' => ['required', 'string'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'title' => ['required', 'string', 'min:3', 'max:120'],
            'comment' => ['required', 'string', 'min:10', 'max:1000'],
        ]);

        $booking = $auth->bookingsForUserQuery($request->user())
            ->where('booking_number', $validated['booking_number'])
            ->firstOrFail();

        $review = Review::query()->create([
            'organization_id' => $booking->organization_id,
            'property_id' => $booking->property_id,
            'guest_id' => $booking->guest_id,
            'booking_id' => $booking->id,
            'rating' => $validated['rating'],
            'title' => $validated['title'],
            'comment' => $validated['comment'],
            'reviewer_name' => $request->user()->name,
            'is_verified' => true,
            'is_published' => true,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Verified stay review published.',
            'data' => $review,
        ], 201);
    }

    private function transformBooking(Booking $b): array
    {
        $whatsAppMsg = "Namaskar {$b->property?->name}, referencing booking {$b->booking_number} ({$b->check_in_date->format('d M Y')} - {$b->check_out_date->format('d M Y')}).";

        $invoices = $b->invoices->map(fn ($inv) => array_merge($inv->toArray(), [
            'printable_url' => url('/documents/invoices/'.$inv->public_token),
        ]));

        return array_merge($b->toArray(), [
            'status_label' => $b->status?->label(),
            'channel_label' => $b->channel?->label(),
            'whatsapp_url' => $b->property?->whatsappClickToChatUrl($whatsAppMsg),
            'confirmation_url' => url('/booking-confirmation/'.$b->public_token),
            'invoices' => $invoices,
        ]);
    }
}
