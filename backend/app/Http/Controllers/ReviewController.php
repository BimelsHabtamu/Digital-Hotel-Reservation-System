<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\Booking;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ReviewController extends Controller
{
    // ─── GET /api/reviews ────────────────────────────────────────────────────────
    // Public: approved reviews only, optional room filter
    public function index(Request $request): JsonResponse
    {
        $query = Review::with('user', 'room', 'booking')
            ->approved()
            ->latest();

        if ($request->filled('room_id')) {
            $query->where('room_id', $request->room_id);
        }

        if ($request->filled('rating')) {
            $query->where('rating', $request->rating);
        }

        return response()->json($query->paginate($request->integer('per_page', 10)));
    }

    // ─── GET /api/rooms/{room}/reviews ───────────────────────────────────────────
    // Public: all approved reviews for a specific room + aggregate stats
    public function roomReviews(Room $room): JsonResponse
    {
        $reviews = Review::with('user', 'booking')
            ->where('room_id', $room->id)
            ->approved()
            ->latest()
            ->get();

        $stats = [
            'total'   => $reviews->count(),
            'average' => $reviews->count() ? round($reviews->avg('rating'), 1) : null,
            'breakdown' => collect(range(5, 1))->mapWithKeys(fn($n) => [
                $n => $reviews->where('rating', $n)->count(),
            ]),
        ];

        return response()->json([
            'stats'   => $stats,
            'reviews' => $reviews,
        ]);
    }

    // ─── POST /api/reviews ───────────────────────────────────────────────────────
    // Auth: guest can only review their own completed bookings, once
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'booking_id' => 'required|integer|exists:bookings,id',
            'rating'     => 'required|integer|min:1|max:5',
            'comment'    => 'nullable|string|min:10|max:1000',
        ]);

        $booking = Booking::with('review', 'room')->findOrFail($validated['booking_id']);

        if ($booking->user_id !== $request->user()->id) {
            return response()->json(['message' => 'You can only review your own bookings.'], 403);
        }

        if ($booking->status !== 'completed') {
            return response()->json(['message' => 'You can only review completed stays.'], 422);
        }

        if ($booking->review) {
            return response()->json(['message' => 'You have already reviewed this booking.'], 422);
        }

        $review = Review::create([
            'user_id'    => $request->user()->id,
            'room_id'    => $booking->room_id,
            'booking_id' => $booking->id,
            'rating'     => $validated['rating'],
            'comment'    => $validated['comment'] ?? null,
            'status'     => 'pending',
        ]);

        // Recalculate room average (approved reviews only)
        $this->recalculateRoomRating($booking->room_id);

        return response()->json([
            'message' => 'Review submitted and awaiting moderation.',
            'review'  => $review->load('user', 'room', 'booking'),
        ], 201);
    }

    // ─── GET /api/admin/reviews/pending ─────────────────────────────────────────
    // Admin: all pending reviews
    public function pending(Request $request): JsonResponse
    {
        $reviews = Review::with('user', 'room', 'booking')
            ->pending()
            ->latest()
            ->paginate($request->integer('per_page', 20));

        return response()->json($reviews);
    }

    // ─── PUT /api/admin/reviews/{review}/approve ─────────────────────────────────
    public function approve(Request $request, Review $review): JsonResponse
    {
        $request->validate([
            'admin_note' => 'nullable|string|max:500',
        ]);

        $review->update([
            'status'     => 'approved',
            'admin_note' => $request->admin_note,
        ]);

        $this->recalculateRoomRating($review->room_id);

        return response()->json([
            'message' => 'Review approved.',
            'review'  => $review->fresh()->load('user', 'room'),
        ]);
    }

    // ─── PUT /api/admin/reviews/{review}/reject ──────────────────────────────────
    public function reject(Request $request, Review $review): JsonResponse
    {
        $request->validate([
            'admin_note' => 'nullable|string|max:500',
        ]);

        $review->update([
            'status'     => 'rejected',
            'admin_note' => $request->admin_note,
        ]);

        return response()->json([
            'message' => 'Review rejected.',
            'review'  => $review->fresh(),
        ]);
    }

    // ─── DELETE /api/admin/reviews/{review} ──────────────────────────────────────
    public function destroy(Review $review): JsonResponse
    {
        $roomId = $review->room_id;
        $review->delete();
        $this->recalculateRoomRating($roomId);

        return response()->json(['message' => 'Review deleted.']);
    }

    // ─── GET /api/my/reviews ─────────────────────────────────────────────────────
    // Auth: current user's own reviews
    public function myReviews(Request $request): JsonResponse
    {
        $reviews = Review::with('room', 'booking')
            ->where('user_id', $request->user()->id)
            ->latest()
            ->get();

        return response()->json($reviews);
    }

    // ─── Helper ──────────────────────────────────────────────────────────────────

    private function recalculateRoomRating(int $roomId): void
    {
        $avg = Review::where('room_id', $roomId)
            ->approved()
            ->avg('rating');

        // Store on room for fast reads
        Room::where('id', $roomId)->update([
            'cached_rating' => $avg ? round($avg, 2) : null,
        ]);
    }
}
