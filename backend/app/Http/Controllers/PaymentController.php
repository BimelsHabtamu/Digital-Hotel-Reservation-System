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
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class PaymentController extends Controller
{
    public function __construct(private NotificationService $notifications) {}
    // ─── GET /api/payments ───────────────────────────────────────────────────────
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

        $query = Payment::with('booking.room:id,room_number,type');

        if (! $user->is_admin && ! $user->is_receptionist) {
            $query->whereHas('booking', fn($q) => $q->where('user_id', $user->id));
        }

        return response()->json($query->latest()->get());
    }

    // ─── POST /api/payments ──────────────────────────────────────────────────────
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'booking_id' => 'required|integer|exists:bookings,id',
            'method'     => 'required|in:' . implode(',', PaymentMethod::values()),
            // Cash fields
            'received_by'        => 'nullable|string|max:100',
            // Bank transfer fields
            'bank_reference'     => 'required_if:method,bank_transfer|nullable|string|max:100',
            'bank_transfer_date' => 'required_if:method,bank_transfer|nullable|date',
            // Notes
            'notes'              => 'nullable|string|max:500',
        ]);

        $booking = Booking::with('payment')->findOrFail($request->booking_id);
        $user    = $request->user();

        // Only the booking owner or staff can pay
        if (! $user->is_admin && ! $user->is_receptionist && $booking->user_id !== $user->id) {
            return response()->json(['message' => 'Unauthorized.'], 403);
        }

        if ($booking->status === 'cancelled') {
            return response()->json(['message' => 'Cannot pay for a cancelled booking.'], 422);
        }

        if ($booking->payment?->isPaid()) {
            return response()->json(['message' => 'This booking is already paid.'], 422);
        }

        $method = PaymentMethod::from($request->method);

        return match ($method) {
            PaymentMethod::CreditCard,
            PaymentMethod::DebitCard   => $this->handleStripeRedirect($booking),
            PaymentMethod::PayPal      => $this->handlePayPal($booking),
            PaymentMethod::Cash        => $this->handleCash($request, $booking),
            PaymentMethod::BankTransfer=> $this->handleBankTransfer($request, $booking),
            PaymentMethod::Online      => $this->handleOnline($booking),
        };
    }

    // ─── POST /api/payments/{payment}/confirm (admin only) ───────────────────────
    // Manually confirm cash or bank transfer payments
    public function confirm(Request $request, Payment $payment): JsonResponse
    {
        $request->validate([
            'notes' => 'nullable|string|max:500',
        ]);

        if ($payment->isPaid()) {
            return response()->json(['message' => 'Payment is already confirmed.'], 422);
        }

        DB::transaction(function () use ($payment, $request) {
            $payment->markPaid(Str::uuid());
            if ($request->filled('notes')) {
                $payment->update(['notes' => $request->notes]);
            }
            $payment->booking->update(['status' => 'confirmed']);
        });

        $this->notifications->sendPaymentConfirmation($payment->fresh()->load('booking.user', 'booking.room'));
        $this->notifications->sendBookingConfirmation($payment->booking->load('user', 'room'));

        return response()->json([
            'message' => 'Payment confirmed successfully.',
            'payment' => $payment->fresh()->load('booking'),
        ]);
    }

    // ─── POST /api/payments/{payment}/refund (admin only) ────────────────────────
    public function refund(Request $request, Payment $payment): JsonResponse
    {
        Gate::authorize('payments.refund');
        $request->validate([
            'reason' => 'nullable|string|max:500',
        ]);

        if (! $payment->isPaid()) {
            return response()->json(['message' => 'Only paid payments can be refunded.'], 422);
        }

        DB::transaction(function () use ($payment, $request) {
            $payment->update([
                'status'         => PaymentStatus::Refunded,
                'failure_reason' => $request->reason ?? 'Refunded by admin',
            ]);
            $payment->booking->update(['status' => 'cancelled']);
        });

        return response()->json(['message' => 'Payment refunded.', 'payment' => $payment->fresh()]);
    }

    // ─── GET /api/payments/{payment} ─────────────────────────────────────────────
    public function show(Request $request, Payment $payment): JsonResponse
    {
        $user = $request->user();

        if (! $user->is_admin && ! $user->is_receptionist && $payment->booking->user_id !== $user->id) {
            return response()->json(['message' => 'Unauthorized.'], 403);
        }

        return response()->json($payment->load('booking.room', 'booking.user'));
    }

    // ─── Method handlers ─────────────────────────────────────────────────────────

    private function handleCash(Request $request, Booking $booking): JsonResponse
    {
        $payment = $this->createPayment($booking, PaymentMethod::Cash, [
            'status'      => PaymentStatus::Pending, // pending until receptionist confirms
            'received_by' => $request->received_by,
            'notes'       => $request->notes,
        ]);

        return response()->json([
            'message'        => 'Cash payment registered. Awaiting confirmation at the front desk.',
            'payment'        => $payment,
            'requires_action' => false,
            'status'         => 'pending',
        ], 201);
    }

    private function handleBankTransfer(Request $request, Booking $booking): JsonResponse
    {
        $payment = $this->createPayment($booking, PaymentMethod::BankTransfer, [
            'status'             => PaymentStatus::Pending,
            'bank_reference'     => $request->bank_reference,
            'bank_transfer_date' => $request->bank_transfer_date,
            'notes'              => $request->notes,
        ]);

        return response()->json([
            'message'         => 'Bank transfer registered. Please allow 1-3 business days for confirmation.',
            'payment'         => $payment,
            'requires_action' => false,
            'bank_details'    => [
                'bank_name'      => config('hotel.bank_name', 'Hotel Bank'),
                'account_number' => config('hotel.bank_account', 'XXXX-XXXX-XXXX'),
                'swift'          => config('hotel.bank_swift', 'HOTELSWIFT'),
                'reference'      => "BOOKING-{$booking->id}",
                'amount'         => $booking->total_price,
            ],
            'status' => 'pending',
        ], 201);
    }

    private function handlePayPal(Booking $booking): JsonResponse
    {
        // Returns a redirect URL — frontend opens PayPal checkout
        // Full PayPal SDK integration would go here; this returns the intent
        $payment = $this->createPayment($booking, PaymentMethod::PayPal, [
            'status' => PaymentStatus::Pending,
        ]);

        // In production: create a PayPal order via PayPal REST API and return approval_url
        $approvalUrl = "https://www.sandbox.paypal.com/checkoutnow?token=PAYPAL_ORDER_ID";

        return response()->json([
            'message'         => 'Redirect to PayPal to complete payment.',
            'payment'         => $payment,
            'requires_action' => true,
            'redirect_url'    => $approvalUrl,
            'status'          => 'pending',
        ], 201);
    }

    private function handleStripeRedirect(Booking $booking): JsonResponse
    {
        // Delegate to StripePaymentController — return instructions to use /payments/stripe/intent
        return response()->json([
            'message'         => 'Use the Stripe payment endpoint to complete this payment.',
            'requires_action' => true,
            'next_action'     => 'stripe',
            'endpoint'        => '/api/payments/stripe/intent',
            'booking_id'      => $booking->id,
        ], 202);
    }

    private function handleOnline(Booking $booking): JsonResponse
    {
        $payment = $this->createPayment($booking, PaymentMethod::Online, [
            'status'         => PaymentStatus::Paid,
            'transaction_id' => Str::uuid(),
            'paid_at'        => now(),
        ]);

        $booking->update(['status' => 'confirmed']);

        return response()->json([
            'message' => 'Payment successful.',
            'payment' => $payment,
            'status'  => 'paid',
        ], 201);
    }

    // ─── Shared helper ───────────────────────────────────────────────────────────

    private function createPayment(Booking $booking, PaymentMethod $method, array $extra = []): Payment
    {
        return Payment::updateOrCreate(
            ['booking_id' => $booking->id],
            array_merge([
                'amount' => $booking->total_price,
                'method' => $method->value,
            ], $extra)
        );
    }
}
