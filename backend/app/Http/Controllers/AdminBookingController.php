<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminBookingController extends Controller
{
    // ─── GET /api/admin/bookings ─────────────────────────────────────────────────
    public function index(Request $request): JsonResponse
    {
        $request->validate([
            'status'     => 'nullable|in:pending,confirmed,cancelled,completed',
            'room_id'    => 'nullable|integer|exists:rooms,id',
            'date_from'  => 'nullable|date',
            'date_to'    => 'nullable|date|after_or_equal:date_from',
            'search'     => 'nullable|string|max:100',
            'per_page'   => 'nullable|integer|min:5|max:100',
        ]);

        $query = Booking::with('user:id,name,email,phone', 'room:id,room_number,type,price', 'payment:id,booking_id,amount,method,status');

        // Filter: status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter: room
        if ($request->filled('room_id')) {
            $query->where('room_id', $request->room_id);
        }

        // Filter: date range (overlapping check_in / check_out)
        if ($request->filled('date_from')) {
            $query->where('check_out', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->where('check_in', '<=', $request->date_to);
        }

        // Filter: search by guest name or email
        if ($request->filled('search')) {
            $search = '%' . $request->search . '%';
            $query->whereHas('user', fn($q) =>
                $q->where('name', 'like', $search)
                  ->orWhere('email', 'like', $search)
            );
        }

        $perPage   = $request->integer('per_page', 15);
        $bookings  = $query->latest()->paginate($perPage);

        return response()->json([
            'data'       => $bookings->items(),
            'pagination' => [
                'total'        => $bookings->total(),
                'per_page'     => $bookings->perPage(),
                'current_page' => $bookings->currentPage(),
                'last_page'    => $bookings->lastPage(),
            ],
        ]);
    }

    // ─── PUT /api/admin/bookings/{id}/status ─────────────────────────────────────
    public function updateStatus(Request $request, Booking $booking): JsonResponse
    {
        $request->validate([
            'status' => 'required|in:pending,confirmed,cancelled,completed',
        ]);

        $old = $booking->status;
        $booking->update(['status' => $request->status]);

        return response()->json([
            'message'      => "Booking #{$booking->id} status changed from {$old} to {$request->status}.",
            'booking'      => $booking->load('user:id,name,email', 'room:id,room_number,type'),
        ]);
    }

    // ─── GET /api/admin/bookings/stats ───────────────────────────────────────────
    public function stats(Request $request): JsonResponse
    {
        $request->validate([
            'from' => 'nullable|date',
            'to'   => 'nullable|date|after_or_equal:from',
        ]);

        $from = Carbon::parse($request->input('from', now()->startOfMonth()));
        $to   = Carbon::parse($request->input('to',   now()->endOfMonth()));

        // Daily booking counts grouped by check_in date
        $daily = Booking::selectRaw('DATE(check_in) as date, COUNT(*) as bookings, SUM(total_price) as revenue')
            ->whereBetween('check_in', [$from, $to])
            ->whereIn('status', ['confirmed', 'completed'])
            ->groupByRaw('DATE(check_in)')
            ->orderBy('date')
            ->get();

        // Overall totals
        $totals = Booking::whereBetween('check_in', [$from, $to])
            ->selectRaw('
                COUNT(*) as total,
                SUM(CASE WHEN status = "pending"   THEN 1 ELSE 0 END) as pending,
                SUM(CASE WHEN status = "confirmed" THEN 1 ELSE 0 END) as confirmed,
                SUM(CASE WHEN status = "cancelled" THEN 1 ELSE 0 END) as cancelled,
                SUM(CASE WHEN status = "completed" THEN 1 ELSE 0 END) as completed,
                SUM(CASE WHEN status IN ("confirmed","completed") THEN total_price ELSE 0 END) as total_revenue
            ')
            ->first();

        // Top rooms by booking count
        $topRooms = Booking::join('rooms', 'bookings.room_id', '=', 'rooms.id')
            ->selectRaw('rooms.room_number, rooms.type, COUNT(*) as bookings, SUM(bookings.total_price) as revenue')
            ->whereBetween('bookings.check_in', [$from, $to])
            ->whereIn('bookings.status', ['confirmed', 'completed'])
            ->groupBy('rooms.id', 'rooms.room_number', 'rooms.type')
            ->orderByDesc('bookings')
            ->limit(5)
            ->get();

        return response()->json([
            'period'    => ['from' => $from->toDateString(), 'to' => $to->toDateString()],
            'totals'    => $totals,
            'daily'     => $daily,
            'top_rooms' => $topRooms,
        ]);
    }

    // ─── GET /api/admin/bookings/export ──────────────────────────────────────────
    public function export(Request $request): StreamedResponse
    {
        $request->validate([
            'status'    => 'nullable|in:pending,confirmed,cancelled,completed',
            'date_from' => 'nullable|date',
            'date_to'   => 'nullable|date',
        ]);

        $query = Booking::with('user:id,name,email,phone', 'room:id,room_number,type', 'payment:id,booking_id,amount,method,status');

        if ($request->filled('status'))    $query->where('status', $request->status);
        if ($request->filled('date_from')) $query->where('check_out', '>=', $request->date_from);
        if ($request->filled('date_to'))   $query->where('check_in',  '<=', $request->date_to);

        $bookings = $query->latest()->get();

        $filename = 'bookings-' . now()->format('Y-m-d') . '.csv';

        $headers = [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Cache-Control'       => 'no-cache, no-store, must-revalidate',
        ];

        $columns = ['ID', 'Guest Name', 'Guest Email', 'Guest Phone', 'Room', 'Type', 'Check In', 'Check Out', 'Nights', 'Guests', 'Total Price', 'Status', 'Payment Method', 'Payment Status', 'Created At'];

        $callback = function () use ($bookings, $columns) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, $columns);

            foreach ($bookings as $b) {
                $nights = Carbon::parse($b->check_in)->diffInDays(Carbon::parse($b->check_out));
                fputcsv($handle, [
                    $b->id,
                    $b->user?->name,
                    $b->user?->email,
                    $b->user?->phone,
                    $b->room?->room_number,
                    $b->room?->type,
                    $b->check_in,
                    $b->check_out,
                    $nights,
                    $b->guests,
                    $b->total_price,
                    $b->status,
                    $b->payment?->method?->value ?? 'unpaid',
                    $b->payment?->status?->value ?? 'none',
                    $b->created_at->toDateTimeString(),
                ]);
            }

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }
}
