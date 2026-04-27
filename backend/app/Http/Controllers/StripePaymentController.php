<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Payment;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Stripe\Stripe;
use Stripe\PaymentIntent;
use Stripe\Webhook;
use Stripe\Exception\ApiErrorException;
use Stripe\Exception\SignatureVerificationException;

class StripePaymentController extends Controller
{
    public function __construct(private NotificationService $notifications)
    {
        Stripe::setApiKey(config('stripe.secret'));
    }    // ─── POST /api/payments/stripe/intent ────────────────────────────────────────
    // Creates a PaymentIntent and returns the client_secret to the frontend
    public function process(Request $request): JsonResponse
    {
        $request->validate([
            'booking_id' => 'required|integer|exists:bookings,id',
        ]);

        $booking = Booking::with('room', 'user')->findOrFail($request->booking_id);

        // Authorization: only the booking owner can pay
        if ($booking->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized.'], 403);
        }

        if ($booking->status === 'cancelled') {
            return response()->json(['message' => 'Cannot pay for a cancelled booking.'], 422);
        }

        // If a pending payment already exists, return its client_secret
        $existing = $booking->payment;
        if ($existing && $existing->status === 'pending' && $existing->stripe_payment_intent_id) {
            return response()->json([
                'client_secret' => $existing->stripe_client_secret,
                'payment_id'    => $existing->id,
                'amount'        => $existing->amount,
            ]);
        }

        if ($existing && $existing->status === 'paid') {
            return response()->json(['message' => 'This booking is already paid.'], 422);
        }

        try {
            $amountInCents = (int) round($booking->total_price * 100);

            $intent = PaymentIntent::create([
                'amount'      => $amountInCents,
                'currency'    => config('stripe.currency', 'usd'),
                'description' => "Booking #{$booking->id} — Room {$booking->room->room_number}",
                'metadata'    => [
                    'booking_id' => $booking->id,
                    'user_id'    => $booking->user_id,
                    'room_id'    => $booking->room_id,
                ],
                'automatic_payment_methods' => ['enabled' => true],
            ]);

            // Create a pending payment record
            $payment = Payment::updateOrCreate(
                ['booking_id' => $booking->id],
                [
                    'amount'                    => $booking->total_price,
                    'method'                    => 'online',
                    'status'                    => 'pending',
                    'stripe_payment_intent_id'  => $intent->id,
                    'stripe_client_secret'      => $intent->client_secret,
                ]
            );

            return response()->json([
                'client_secret' => $intent->client_secret,
                'payment_id'    => $payment->id,
                'amount'        => $booking->total_price,
            ]);

        } catch (ApiErrorException $e) {
            Log::error('Stripe PaymentIntent creation failed', ['error' => $e->getMessage()]);
            return response()->json(['message' => 'Payment service error. Please try again.'], 502);
        }
    }

    // ─── POST /api/payments/stripe/confirm ───────────────────────────────────────
    // Called after Stripe.js confirms the payment on the frontend
    public function confirm(Request $request): JsonResponse
    {
        $request->validate([
            'payment_intent_id' => 'required|string',
        ]);

        try {
            $intent  = PaymentIntent::retrieve($request->payment_intent_id);
            $payment = Payment::where('stripe_payment_intent_id', $intent->id)->firstOrFail();
            $booking = $payment->booking;

            if ($intent->status === 'succeeded') {
                DB::transaction(function () use ($payment, $booking, $intent) {
                    $payment->update([
                        'status'         => 'paid',
                        'transaction_id' => $intent->id,
                        'method'         => $this->resolveMethod($intent),
                    ]);
                    $booking->update(['status' => 'confirmed']);
                });

                return response()->json([
                    'message' => 'Payment confirmed. Booking is now confirmed.',
                    'booking' => $booking->fresh()->load('payment'),
                ]);
            }

            return response()->json([
                'message' => 'Payment not yet completed.',
                'status'  => $intent->status,
            ], 422);

        } catch (ApiErrorException $e) {
            Log::error('Stripe confirm failed', ['error' => $e->getMessage()]);
            return response()->json(['message' => 'Could not verify payment.'], 502);
        }
    }

    // ─── POST /api/payments/stripe/webhook ───────────────────────────────────────
    // Stripe sends events here — must be excluded from auth:sanctum middleware
    public function webhook(Request $request): JsonResponse
    {
        $payload   = $request->getContent();
        $sigHeader = $request->header('Stripe-Signature');
        $secret    = config('stripe.webhook_secret');

        try {
            $event = Webhook::constructEvent($payload, $sigHeader, $secret);
        } catch (SignatureVerificationException $e) {
            Log::warning('Stripe webhook signature mismatch');
            return response()->json(['message' => 'Invalid signature.'], 400);
        }

        match ($event->type) {
            'payment_intent.succeeded'              => $this->handleSucceeded($event->data->object),
            'payment_intent.payment_failed'         => $this->handleFailed($event->data->object),
            'payment_intent.canceled'               => $this->handleCanceled($event->data->object),
            'charge.dispute.created'                => $this->handleDispute($event->data->object),
            default                                 => null,
        };

        return response()->json(['received' => true]);
    }

    // ─── Webhook handlers ────────────────────────────────────────────────────────

    private function handleSucceeded(object $intent): void
    {
        $payment = Payment::where('stripe_payment_intent_id', $intent->id)->first();
        if (! $payment || $payment->status === 'paid') return;

        DB::transaction(function () use ($payment, $intent) {
            $payment->update([
                'status'         => 'paid',
                'transaction_id' => $intent->id,
                'method'         => $this->resolveMethod($intent),
                'failure_reason' => null,
            ]);
            $payment->booking->update(['status' => 'confirmed']);
        });

        Log::info("Payment {$intent->id} succeeded for booking #{$payment->booking_id}");
        $this->notifications->sendPaymentConfirmation($payment->fresh()->load('booking.user', 'booking.room'));
        $this->notifications->sendBookingConfirmation($payment->booking->load('user', 'room'));
    }

    private function handleFailed(object $intent): void
    {
        $payment = Payment::where('stripe_payment_intent_id', $intent->id)->first();
        if (! $payment) return;

        $reason = $intent->last_payment_error?->message ?? 'Payment failed';

        $payment->update([
            'status'         => 'failed',
            'failure_reason' => $reason,
        ]);

        Log::warning("Payment {$intent->id} failed: {$reason}");
    }

    private function handleCanceled(object $intent): void
    {
        $payment = Payment::where('stripe_payment_intent_id', $intent->id)->first();
        if (! $payment) return;

        $payment->update(['status' => 'failed', 'failure_reason' => 'Payment canceled.']);
        Log::info("Payment {$intent->id} canceled");
    }

    private function handleDispute(object $charge): void
    {
        Log::warning("Stripe dispute created for charge {$charge->id}");
        // Flag the payment for manual review
        Payment::where('transaction_id', $charge->payment_intent)
            ->update(['failure_reason' => 'Dispute opened by cardholder.']);
    }

    // ─── Helpers ─────────────────────────────────────────────────────────────────

    private function resolveMethod(object $intent): string
    {
        $type = $intent->payment_method_types[0] ?? 'online';
        return match ($type) {
            'card'         => 'credit_card',
            'us_bank_account' => 'debit_card',
            default        => 'online',
        };
    }
}
