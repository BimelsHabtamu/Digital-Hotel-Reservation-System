<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Str;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class QrController extends Controller
{
    // ── GET /api/bookings/{booking}/qr ────────────────────────────────────────
    // Returns the QR code as a base64 PNG data URI
    public function show(Request $request, Booking $booking): JsonResponse
    {
        $user = $request->user();
        if (!$user->is_admin && !$user->is_receptionist && $booking->user_id !== $user->id) {
            return response()->json(['message' => 'Unauthorized.'], 403);
        }

        $token = $this->ensureToken($booking);
        $qrDataUri = $this->generateDataUri($token);

        return response()->json([
            'qr_data_uri' => $qrDataUri,
            'qr_token'    => $token,
        ]);
    }

    // ── POST /api/qr/scan ─────────────────────────────────────────────────────
    // Staff scans a QR token → returns booking details
    public function scan(Request $request): JsonResponse
    {
        $request->validate(['token' => 'required|string']);

        $booking = Booking::where('qr_token', $request->token)
            ->with('user', 'room', 'payment')
            ->first();

        if (!$booking) {
            return response()->json(['message' => 'Invalid QR code.'], 404);
        }

        return response()->json([
            'booking'        => $booking,
            'already_checked_in' => !is_null($booking->checked_in_at),
            'checked_in_at'  => $booking->checked_in_at,
        ]);
    }

    // ── POST /api/qr/checkin ──────────────────────────────────────────────────
    // Staff marks the guest as checked in
    public function checkIn(Request $request): JsonResponse
    {
        $request->validate(['token' => 'required|string']);

        $booking = Booking::where('qr_token', $request->token)
            ->with('user', 'room')
            ->first();

        if (!$booking) {
            return response()->json(['message' => 'Invalid QR code.'], 404);
        }

        if ($booking->checked_in_at) {
            return response()->json([
                'message'       => 'Guest already checked in.',
                'checked_in_at' => $booking->checked_in_at,
            ], 422);
        }

        if (!in_array($booking->status, ['confirmed', 'pending'])) {
            return response()->json([
                'message' => "Cannot check in a booking with status: {$booking->status}.",
            ], 422);
        }

        $booking->update([
            'checked_in_at' => now(),
            'status'        => 'occupied',
        ]);

        return response()->json([
            'message'       => 'Guest checked in successfully.',
            'booking'       => $booking->fresh(['user', 'room']),
            'checked_in_at' => $booking->checked_in_at,
        ]);
    }

    // ── Helpers ───────────────────────────────────────────────────────────────

    public function ensureToken(Booking $booking): string
    {
        if (!$booking->qr_token) {
            $booking->update(['qr_token' => Str::uuid()->toString()]);
        }
        return $booking->qr_token;
    }

    public function generateDataUri(string $token): string
    {
        $png = QrCode::format('png')
            ->size(300)
            ->margin(2)
            ->generate($token);

        return 'data:image/png;base64,' . base64_encode($png);
    }
}
