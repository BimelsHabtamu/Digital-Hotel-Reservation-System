<?php

namespace App\Http\Controllers;

use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Models\Booking;
use App\Models\Payment;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class ChapaPaymentController extends Controller
{
    public function __construct(private NotificationService $notifications) {}

    // ─── POST /api/payments/chapa/initiate ───────────────────────────────────────
    public function initiate(Request $request): JsonResponse
    {
        $request->validate([
            'booking_id' => 'required|integer|exists:bookings,id',
        ]);

        $booking = Booking::with('user', 'room')->findOrFail($request->booking_id);
        $user    = $request->user();

        if ($booking->user_id !== $user->id && !$user->is_admin && !$user->is_receptionist) {
            return response()->json(['message' => 'Unauthorized.'], 403);
        }

        if ($booking->status === 'cancelled') {
            return response()->json(['message' => 'Cannot pay for a cancelled booking.'], 422);
        }

        if ($booking->payment?->isPaid()) {
            return response()->json(['message' => 'This booking is already paid.'], 422);
        }

        $txRef = 'LUXE-' . $booking->id . '-' . Str::upper(Str::random(8));

        // Create or update the payment record
        $payment = Payment::updateOrCreate(
            ['booking_id' => $booking->id],
            [
                'amount'       => $booking->total_price,
                'method'       => PaymentMethod::Chapa->value,
                'status'       => PaymentStatus::Pending->value,
                'chapa_tx_ref' => $txRef,
            ]
        );

        $chapaConfig = config('services.chapa');

        $response = Http::withToken($chapaConfig['secret_key'])
            ->post($chapaConfig['base_url'] . '/transaction/initialize', [
                'amount'       => (string) $booking->total_price,
                'currency'     => 'ETB',
                'email'        => $user->email,
                'first_name'   => explode(' ', $user->name)[0],
                'last_name'    => explode(' ', $user->name, 2)[1] ?? '',
                'tx_ref'       => $txRef,
                'callback_url' => $chapaConfig['callback_url'] . '?tx_ref=' . $txRef,
                'return_url'   => $chapaConfig['return_url'] . '?tx_ref=' . $txRef,
                'customization' => [
                    'title'       => 'ADDIS ROYAL',
                    'description' => 'Room ' . $booking->room->room_number . ' Booking ' . $booking->id,
                ],
            ]);

        if (!$response->successful() || $response->json('status') !== 'success') {
            Log::error('Chapa initiate failed', ['response' => $response->json()]);
            $errors = $response->json('errors') ?? $response->json('message') ?? 'Failed to initiate Chapa payment.';
            $message = is_array($errors)
                ? collect($errors)->flatten()->first()
                : $errors;
            return response()->json(['message' => $message], 502);
        }

        return response()->json([
            'message'      => 'Chapa payment initiated.',
            'checkout_url' => $response->json('data.checkout_url'),
            'tx_ref'       => $txRef,
            'payment'      => $payment,
        ]);
    }

    // ─── POST /api/payments/chapa/verify ─────────────────────────────────────────
    // Called by frontend after user returns from Chapa checkout
    public function verify(Request $request): JsonResponse
    {
        $request->validate([
            'tx_ref' => 'required|string',
        ]);

        $payment = Payment::where('chapa_tx_ref', $request->tx_ref)
            ->with('booking.user', 'booking.room')
            ->firstOrFail();

        if ($payment->isPaid()) {
            return response()->json([
                'message' => 'Payment already verified.',
                'payment' => $payment,
                'status'  => 'paid',
            ]);
        }

        $chapaConfig = config('services.chapa');

        $response = Http::withToken($chapaConfig['secret_key'])
            ->get($chapaConfig['base_url'] . '/transaction/verify/' . $request->tx_ref);

        if (!$response->successful()) {
            return response()->json(['message' => 'Verification request failed.'], 502);
        }

        $data   = $response->json('data');
        $status = $data['status'] ?? '';

        if ($status === 'success') {
            DB::transaction(function () use ($payment, $data) {
                $payment->markPaid($data['reference'] ?? $payment->chapa_tx_ref);
                $payment->booking->update(['status' => 'confirmed']);
            });

            $this->notifications->sendPaymentConfirmation($payment->fresh()->load('booking.user', 'booking.room'));
            $this->notifications->sendBookingConfirmation($payment->booking->load('user', 'room'));

            return response()->json([
                'message' => 'Payment verified and booking confirmed.',
                'payment' => $payment->fresh()->load('booking'),
                'status'  => 'paid',
            ]);
        }

        if ($status === 'failed') {
            $payment->update(['status' => PaymentStatus::Failed->value, 'failure_reason' => 'Chapa payment failed.']);
            return response()->json(['message' => 'Payment failed.', 'status' => 'failed'], 422);
        }

        // Still pending
        return response()->json(['message' => 'Payment is still pending.', 'status' => 'pending'], 202);
    }

    // ─── POST /api/payments/chapa/webhook ────────────────────────────────────────
    // Chapa server-to-server webhook (optional but recommended)
    public function webhook(Request $request): \Illuminate\Http\Response
    {
        $txRef = $request->input('trx_ref') ?? $request->input('tx_ref');

        if (!$txRef) {
            return response('Missing tx_ref', 400);
        }

        $payment = Payment::where('chapa_tx_ref', $txRef)
            ->with('booking.user', 'booking.room')
            ->first();

        if (!$payment || $payment->isPaid()) {
            return response('OK', 200);
        }

        $chapaConfig = config('services.chapa');
        $response    = Http::withToken($chapaConfig['secret_key'])
            ->get($chapaConfig['base_url'] . '/transaction/verify/' . $txRef);

        if ($response->successful() && ($response->json('data.status') === 'success')) {
            DB::transaction(function () use ($payment, $response) {
                $payment->markPaid($response->json('data.reference') ?? $payment->chapa_tx_ref);
                $payment->booking->update(['status' => 'confirmed']);
            });

            $this->notifications->sendPaymentConfirmation($payment->fresh()->load('booking.user', 'booking.room'));
            $this->notifications->sendBookingConfirmation($payment->booking->load('user', 'room'));
        }

        return response('OK', 200);
    }
}

