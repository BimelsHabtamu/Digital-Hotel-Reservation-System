<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\RoomImage;
use App\Enums\RoomStatus;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Carbon;

class RoomController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Room::with('primaryImage')
            ->withAvg('reviews', 'rating')
            ->withCount('reviews');

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }
        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('room_number', 'like', "%{$request->search}%")
                  ->orWhere('description', 'like', "%{$request->search}%");
            });
        }

        $paginated = $query->latest()->paginate($request->integer('per_page', 15));

        return response()->json([
            'data' => collect($paginated->items())->map(fn($room) => $this->formatRoom($room)),
            'meta' => [
                'current_page' => $paginated->currentPage(),
                'last_page'    => $paginated->lastPage(),
                'per_page'     => $paginated->perPage(),
                'total'        => $paginated->total(),
            ],
        ]);
    }

    public function show(Room $room): JsonResponse
    {
        $room->load('images', 'reviews.user')
             ->loadAvg('reviews', 'rating')
             ->loadCount('reviews');

        return response()->json($this->formatRoom($room));
    }

    public function images(Room $room): JsonResponse
    {
        return response()->json($room->images);
    }

    public function availability(Request $request, Room $room): JsonResponse
    {
        $request->validate([
            'month' => 'required|date_format:Y-m',
        ]);

        $start = Carbon::createFromFormat('Y-m', $request->month)->startOfMonth();
        $end   = $start->copy()->endOfMonth();

        // Fetch all active bookings that overlap this month
        $bookings = $room->bookings()
            ->whereIn('status', ['pending', 'confirmed'])
            ->where('check_in', '<=', $end)
            ->where('check_out', '>=', $start)
            ->get(['check_in', 'check_out', 'status']);

        // Build a set of booked date strings for O(1) lookup
        $bookedDates = [];
        foreach ($bookings as $booking) {
            $cursor = Carbon::parse($booking->check_in)->max($start)->copy();
            $bookingEnd = Carbon::parse($booking->check_out)->min($end);

            while ($cursor->lte($bookingEnd)) {
                $bookedDates[$cursor->toDateString()] = true;
                $cursor->addDay();
            }
        }

        // Room-level block: maintenance or cleaning blocks every day
        $isBlocked = in_array($room->status->value, ['maintenance', 'cleaning']);

        // Build the calendar array for every day in the month
        $calendar = [];
        $cursor = $start->copy();

        while ($cursor->lte($end)) {
            $dateStr = $cursor->toDateString();

            if ($isBlocked) {
                $dayStatus = 'blocked';
            } elseif (isset($bookedDates[$dateStr])) {
                $dayStatus = 'booked';
            } else {
                $dayStatus = 'available';
            }

            $calendar[] = [
                'date'       => $dateStr,
                'day'        => $cursor->day,
                'weekday'    => $cursor->dayOfWeek, // 0 = Sunday
                'status'     => $dayStatus,
            ];

            $cursor->addDay();
        }

        return response()->json([
            'room_id'    => $room->id,
            'room_number'=> $room->room_number,
            'month'      => $request->month,
            'month_name' => $start->format('F Y'),
            'days'       => $calendar,
        ]);
    }

    public function updateStatus(Request $request, Room $room): JsonResponse
    {
        $request->validate([
            'status' => 'required|in:' . implode(',', RoomStatus::values()),
        ]);

        $room->update(['status' => $request->status]);

        return response()->json([
            'message' => 'Room status updated.',
            'room'    => $this->formatRoom($room->fresh()->load('primaryImage')->loadAvg('reviews', 'rating')->loadCount('reviews')),
        ]);
    }

    public function byStatus(Request $request): JsonResponse
    {
        $request->validate([
            'status' => 'required|in:' . implode(',', RoomStatus::values()),
        ]);

        $rooms = Room::with('primaryImage')
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->byStatus($request->status)
            ->latest()
            ->get()
            ->map(fn($room) => $this->formatRoom($room));

        return response()->json([
            'status' => $request->status,
            'count'  => $rooms->count(),
            'rooms'  => $rooms,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        Gate::authorize('rooms.create');

        $validated = $request->validate([
            'room_number'  => 'required|string|max:10|unique:rooms,room_number',
            'type'         => 'required|in:single,double,suite,deluxe',
            'price'        => 'required|numeric|min:1|max:99999',
            'description'  => 'nullable|string|max:1000',
            'status'       => 'nullable|in:' . implode(',', RoomStatus::values()),
            'images'       => 'nullable|array|max:10',
            'images.*'     => 'file|max:5120',
        ]);

        $room = DB::transaction(function () use ($request, $validated) {
            $room = Room::create($validated);
            $this->storeImages($request, $room);
            return $room;
        });

        return response()->json([
            'message' => 'Room created successfully.',
            'room'    => $this->formatRoom($room->load('images')->loadAvg('reviews', 'rating')->loadCount('reviews')),
        ], 201);
    }

    public function update(Request $request, Room $room): JsonResponse
    {
        Gate::authorize('rooms.edit');
        $validated = $request->validate([
            'room_number'       => 'sometimes|string|max:10|unique:rooms,room_number,' . $room->id,
            'type'              => 'sometimes|in:single,double,suite,deluxe',
            'price'             => 'sometimes|numeric|min:1|max:99999',
            'description'       => 'nullable|string|max:1000',
            'status'            => 'sometimes|in:' . implode(',', RoomStatus::values()),
            'images'            => 'nullable|array|max:10',
            'images.*'          => 'file|max:5120',
            'delete_image_ids'  => 'nullable|array',
            'delete_image_ids.*'=> 'integer|exists:room_images,id',
            'primary_image_id'  => 'nullable|integer|exists:room_images,id',
        ]);

        DB::transaction(function () use ($request, $room, $validated) {
            $room->update($validated);

            // Delete selected images
            if (!empty($validated['delete_image_ids'])) {
                $toDelete = $room->images()->whereIn('id', $validated['delete_image_ids'])->get();
                $toDelete->each(fn($img) => $img->deleteFile());
                $room->images()->whereIn('id', $validated['delete_image_ids'])->delete();
            }

            // Set primary image
            if (!empty($validated['primary_image_id'])) {
                $room->images()->update(['is_primary' => false]);
                $room->images()->where('id', $validated['primary_image_id'])->update(['is_primary' => true]);
            }

            // Upload new images
            $this->storeImages($request, $room);
        });

        return response()->json([
            'message' => 'Room updated successfully.',
            'room'    => $this->formatRoom($room->fresh()->load('images')->loadAvg('reviews', 'rating')->loadCount('reviews')),
        ]);
    }

    public function destroy(Room $room): JsonResponse
    {
        Gate::authorize('rooms.delete');
        if ($room->bookings()->whereIn('status', ['pending', 'confirmed'])->exists()) {
            return response()->json([
                'message' => 'Cannot delete a room with active bookings.',
            ], 422);
        }

        // Delete all image files from disk
        $room->images->each(fn($img) => $img->deleteFile());

        $room->delete();

        return response()->json(['message' => 'Room deleted successfully.']);
    }

    // ─── POST /api/rooms/{room}/images ──────────────────────────────────────────
    public function manageImages(Request $request, Room $room): JsonResponse
    {
        Gate::authorize('rooms.edit');

        $request->validate([
            'images'             => 'nullable|array|max:10',
            'images.*'           => 'file|max:5120',
            'delete_image_ids'   => 'nullable|array',
            'delete_image_ids.*' => 'integer|exists:room_images,id',
            'primary_image_id'   => 'nullable|integer|exists:room_images,id',
        ]);

        DB::transaction(function () use ($request, $room) {
            // Delete selected images
            if ($request->filled('delete_image_ids')) {
                $toDelete = $room->images()->whereIn('id', $request->delete_image_ids)->get();
                $toDelete->each(fn($img) => $img->deleteFile());
                $room->images()->whereIn('id', $request->delete_image_ids)->delete();
            }

            // Set primary image
            if ($request->filled('primary_image_id')) {
                $room->images()->update(['is_primary' => false]);
                $room->images()->where('id', $request->primary_image_id)->update(['is_primary' => true]);
            }

            // Upload new images
            $this->storeImages($request, $room);

            // If no primary set yet, make the first image primary
            if (!$room->images()->where('is_primary', true)->exists()) {
                $first = $room->images()->orderBy('sort_order')->first();
                if ($first) $first->update(['is_primary' => true]);
            }
        });

        return response()->json([
            'message' => 'Images updated successfully.',
            'room'    => $this->formatRoom($room->fresh()->load('images')->loadAvg('reviews', 'rating')->loadCount('reviews')),
        ]);
    }

    // ─── Helpers ────────────────────────────────────────────────────────────────

    private function storeImages(Request $request, Room $room): void
    {
        if (! $request->hasFile('images')) {
            return;
        }

        $existingCount = $room->images()->count();
        $isFirst       = $existingCount === 0;

        foreach ($request->file('images') as $index => $file) {
            $path = $file->store('rooms', 'public');

            $room->images()->create([
                'image_path' => $path,
                'is_primary' => $isFirst && $index === 0, // first uploaded image becomes primary
                'sort_order' => $existingCount + $index,
            ]);
        }
    }

    // ─── GET /api/rooms/search ───────────────────────────────────────────────────
    public function search(Request $request): JsonResponse
    {
        $request->validate([
            'price_min'   => 'nullable|numeric|min:0',
            'price_max'   => 'nullable|numeric|min:0',
            'type'        => 'nullable|in:single,double,suite,deluxe',
            'adults'      => 'nullable|integer|min:1',
            'children'    => 'nullable|integer|min:0',
            'amenities'   => 'nullable|string',   // comma-separated: "wifi,pool,breakfast"
            'check_in'    => 'nullable|date|after_or_equal:today',
            'check_out'   => 'nullable|date|after:check_in',
            'rating'      => 'nullable|numeric|min:1|max:5',
            'sort'        => 'nullable|in:price_asc,price_desc,rating_desc,newest',
            'per_page'    => 'nullable|integer|min:1|max:50',
        ]);

        $query = Room::with('primaryImage')
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->where('status', 'available');   // only bookable rooms

        // ── Price range ──────────────────────────────────────────────────────────
        if ($request->filled('price_min')) {
            $query->where('price', '>=', $request->price_min);
        }
        if ($request->filled('price_max')) {
            $query->where('price', '<=', $request->price_max);
        }

        // ── Room type ────────────────────────────────────────────────────────────
        if ($request->filled('room_type') || $request->filled('type')) {
            $query->where('type', $request->input('room_type', $request->input('type')));
        }

        // ── Guest capacity ───────────────────────────────────────────────────────
        if ($request->filled('adults')) {
            $query->where('max_adults', '>=', (int) $request->adults);
        }
        if ($request->filled('children')) {
            $query->where('max_children', '>=', (int) $request->children);
        }

        // ── Amenities (all requested must be present in the JSON column) ─────────
        if ($request->filled('amenities')) {
            $requested = array_filter(array_map('trim', explode(',', $request->amenities)));
            foreach ($requested as $amenity) {
                // JSON_CONTAINS works on MySQL; for SQLite use a LIKE fallback
                $query->where(function ($q) use ($amenity) {
                    $q->whereRaw("JSON_CONTAINS(amenities, ?)", [json_encode($amenity)])
                      ->orWhereRaw("amenities LIKE ?", ["%\"{$amenity}\"%"]);
                });
            }
        }

        // ── Date availability (exclude rooms with overlapping confirmed bookings) ─
        if ($request->filled('check_in') && $request->filled('check_out')) {
            $checkIn  = Carbon::parse($request->check_in);
            $checkOut = Carbon::parse($request->check_out);

            $query->whereDoesntHave('bookings', function ($q) use ($checkIn, $checkOut) {
                $q->whereIn('status', ['confirmed', 'occupied'])
                  ->where('check_in',  '<', $checkOut)
                  ->where('check_out', '>', $checkIn);
            });
        }

        // ── Minimum rating ───────────────────────────────────────────────────────
        if ($request->filled('rating')) {
            // Use cached_rating if available, fall back to subquery avg
            $minRating = (float) $request->rating;
            $query->where(function ($q) use ($minRating) {
                $q->where('cached_rating', '>=', $minRating)
                  ->orWhereHas('reviews', function ($rq) use ($minRating) {
                      $rq->where('status', 'approved')
                         ->havingRaw('AVG(rating) >= ?', [$minRating])
                         ->groupBy('room_id');
                  });
            });
        }

        // ── Sorting ──────────────────────────────────────────────────────────────
        match ($request->input('sort', 'newest')) {
            'price_asc'    => $query->orderBy('price', 'asc'),
            'price_desc'   => $query->orderBy('price', 'desc'),
            'rating_desc'  => $query->orderByRaw('COALESCE(cached_rating, 0) DESC'),
            default        => $query->latest(),
        };

        // ── Paginate ─────────────────────────────────────────────────────────────
        $perPage  = $request->integer('per_page', 12);
        $paginated = $query->paginate($perPage);

        // ── Build response ───────────────────────────────────────────────────────
        $nights = ($request->filled('check_in') && $request->filled('check_out'))
            ? Carbon::parse($request->check_in)->diffInDays(Carbon::parse($request->check_out))
            : null;

        return response()->json([
            'data' => collect($paginated->items())->map(function (Room $room) use ($nights) {
                $formatted = $this->formatRoom($room);
                if ($nights) {
                    $formatted['total_for_stay'] = round((float) $room->price * $nights, 2);
                    $formatted['nights']         = $nights;
                }
                return $formatted;
            }),
            'meta' => [
                'current_page' => $paginated->currentPage(),
                'last_page'    => $paginated->lastPage(),
                'per_page'     => $paginated->perPage(),
                'total'        => $paginated->total(),
                'from'         => $paginated->firstItem(),
                'to'           => $paginated->lastItem(),
            ],
            'filters_applied' => array_filter($request->only([
                'price_min', 'price_max', 'type', 'adults', 'children',
                'amenities', 'check_in', 'check_out', 'rating', 'sort',
            ])),
        ]);
    }

    private function formatRoom(Room $room): array
    {
        return [
            'id'                 => $room->id,
            'room_number'        => $room->room_number,
            'type'               => $room->type,
            'price'              => $room->price,
            'description'        => $room->description,
            'status'             => $room->status,
            'max_adults'         => $room->max_adults,
            'max_children'       => $room->max_children,
            'amenities'          => $room->amenities ?? [],
            'cached_rating'      => $room->cached_rating ? (float) $room->cached_rating : null,
            'reviews_avg_rating' => round((float) $room->reviews_avg_rating, 1),
            'reviews_count'      => $room->reviews_count ?? 0,
            'primary_image_url'  => $room->relationLoaded('primaryImage') && $room->primaryImage
                                        ? $room->primaryImage->image_url
                                        : ($room->relationLoaded('images') && $room->images->isNotEmpty()
                                            ? $room->images->first()->image_url
                                            : null),
            'images'             => $room->relationLoaded('images') ? $room->images : [],
            'reviews'            => $room->relationLoaded('reviews') ? $room->reviews : [],
            'created_at'         => $room->created_at,
        ];
    }
}
