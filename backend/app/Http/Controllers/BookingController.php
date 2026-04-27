<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Room;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class BookingController extends Controller
{
    public function __construct(private NotificationService $notifications) {}

    public function index(Request $request): JsonResponse
    {
        $user  = $request->user();
        $query = $user->is_admin || $user->is_receptionist
            ? Booking::with('user', 'room', 'payment')
            : Booking::with('room', 'payment')->where('user_id', $user->id);

        $bookings = $query->latest()->paginate(15);

        return response()->json([
            'data'       => $bookings->items(),
            'pagination' => [
                'current_page' => $bookings->currentPage(),
                'last_page'    => $bookings->lastPage(),
                'total'        => $bookings->total(),
                'per_page'     => $bookings->perPage(),
            ],
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'room_id'   => 'required|exists:rooms,id',
            'check_in'  => 'required|date|after_or_equal:today',
            'check_out' => 'required|date|after:check_in',
            'guests'    => 'required|integer|min:1',
        ]);

        $room = Room::findOrFail($request->room_id);

        if (! $room->isAvailable()) {
            return response()->json(['message' => 'Room is not available.'], 422);
        }

        $overlap = Booking::where('room_id', $request->room_id)
            ->whereIn('status', ['pending', 'confirmed'])
            ->where(fn($q) =>
                $q->whereBetween('check_in',  [$request->check_in, $request->check_out])
                  ->orWhereBetween('check_out', [$request->check_in, $request->check_out])
            )->exists();

        if ($overlap) {
            return response()->json(['message' => 'Room is already booked for these dates.'], 422);
        }

        $nights     = (int) ceil((strtotime($request->check_out) - strtotime($request->check_in)) / 86400);
        $totalPrice = $room->price * $nights;

        $booking = Booking::create([
            'user_id'     => $request->user()->id,
            'room_id'     => $request->room_id,
            'check_in'    => $request->check_in,
            'check_out'   => $request->check_out,
            'guests'      => $request->guests,
            'total_price' => $totalPrice,
            'status'      => 'pending',
        ]);

        return response()->json($booking->load('room'), 201);
    }

    public function show(Request $request, Booking $booking): JsonResponse
    {
        $user = $request->user();
        if (! $user->is_admin && ! $user->is_receptionist && $booking->user_id !== $user->id) {
            return response()->json(['message' => 'Unauthorized.'], 403);
        }

        return response()->json($booking->load('user', 'room', 'payment', 'review'));
    }

    public function updateStatus(Request $request, Booking $booking): JsonResponse
    {
        $request->validate(['status' => 'required|in:confirmed,cancelled,completed']);

        $old = $booking->status;
        $booking->update(['status' => $request->status]);

        // Fire emails on status transitions
        if ($old !== 'confirmed' && $request->status === 'confirmed') {
            // Generate QR token when booking is confirmed
            if (!$booking->qr_token) {
                $booking->update(['qr_token' => \Illuminate\Support\Str::uuid()->toString()]);
            }
            $this->notifications->sendBookingConfirmation($booking->load('user', 'room'));
        }

        if ($request->status === 'cancelled') {
            $this->notifications->sendBookingCancelled(
                $booking->load('user', 'room'),
                $request->input('reason', '')
            );
        }

        return response()->json($booking);
    }

    public function destroy(Booking $booking): JsonResponse
    {
        $booking->delete();
        return response()->json(['message' => 'Booking deleted.']);
    }
}
