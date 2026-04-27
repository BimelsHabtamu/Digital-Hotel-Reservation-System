<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Carbon;

class ReportsController extends Controller
{
    // ─── Shared: parse & validate date range ─────────────────────────────────────
    private function dateRange(Request $request): array
    {
        Gate::authorize('reports.view');
        $request->validate([
            'from'     => 'nullable|date',
            'to'       => 'nullable|date|after_or_equal:from',
            'group_by' => 'nullable|in:day,month,year',
        ]);

        $from    = Carbon::parse($request->input('from', now()->startOfMonth()));
        $to      = Carbon::parse($request->input('to',   now()->endOfMonth()));
        $groupBy = $request->input('group_by', 'day');

        return [$from, $to, $groupBy];
    }

    // ─── Date format per group_by ─────────────────────────────────────────────────
    private function sqlDateFormat(string $groupBy, string $col = 'created_at'): string
    {
        return match ($groupBy) {
            'month' => "DATE_FORMAT({$col}, '%Y-%m')",
            'year'  => "DATE_FORMAT({$col}, '%Y')",
            default => "DATE({$col})",
        };
    }

    // ─── GET /api/admin/reports/occupancy ────────────────────────────────────────
    // Returns daily/monthly occupancy rate = (booked room-nights / total rooms) * 100
    public function occupancy(Request $request): JsonResponse
    {
        [$from, $to, $groupBy] = $this->dateRange($request);

        $totalRooms = DB::table('rooms')->count();
        if (!$totalRooms) {
            return response()->json(['labels' => [], 'datasets' => [], 'summary' => []]);
        }

        $dateFmt = $this->sqlDateFormat($groupBy, 'check_in');

        // Count room-nights per period (confirmed + completed + occupied bookings)
        $rows = DB::table('bookings')
            ->selectRaw("{$dateFmt} as period, COUNT(*) as bookings, SUM(DATEDIFF(check_out, check_in)) as room_nights")
            ->whereIn('status', ['confirmed', 'completed', 'occupied'])
            ->whereBetween('check_in', [$from->toDateString(), $to->toDateString()])
            ->groupByRaw($dateFmt)
            ->orderByRaw($dateFmt)
            ->get();

        // Days in range for denominator
        $daysInRange = $from->diffInDays($to) + 1;
        $maxNights   = $totalRooms * ($groupBy === 'day' ? 1 : ($groupBy === 'month' ? 30 : 365));

        $labels = $rows->pluck('period');
        $rates  = $rows->map(fn($r) => $maxNights > 0
            ? round(($r->room_nights / $maxNights) * 100, 1)
            : 0
        );

        $avgOccupancy = $rates->avg() ?? 0;
        $totalNights  = $rows->sum('room_nights');

        if ($request->boolean('export')) {
            return $this->csvResponse(
                ['Period', 'Bookings', 'Room Nights', 'Occupancy %'],
                $rows->map(fn($r, $i) => [$r->period, $r->bookings, $r->room_nights, $rates[$i] ?? 0])->toArray(),
                'occupancy-report'
            );
        }

        return response()->json([
            'labels'   => $labels,
            'datasets' => [[
                'label'           => 'Occupancy Rate (%)',
                'data'            => $rates,
                'backgroundColor' => 'rgba(29, 78, 216, 0.15)',
                'borderColor'     => 'rgba(29, 78, 216, 1)',
                'borderWidth'     => 2,
                'fill'            => true,
                'tension'         => 0.4,
            ]],
            'summary'  => [
                'avg_occupancy'  => round($avgOccupancy, 1),
                'total_bookings' => $rows->sum('bookings'),
                'total_nights'   => $totalNights,
                'total_rooms'    => $totalRooms,
                'period'         => ['from' => $from->toDateString(), 'to' => $to->toDateString()],
            ],
        ]);
    }

    // ─── GET /api/admin/reports/revenue ──────────────────────────────────────────
    // Revenue from paid payments, grouped by day/month/year
    public function revenue(Request $request): JsonResponse
    {
        [$from, $to, $groupBy] = $this->dateRange($request);

        $dateFmt = $this->sqlDateFormat($groupBy, 'paid_at');

        $rows = DB::table('payments')
            ->selectRaw("{$dateFmt} as period, SUM(amount) as revenue, COUNT(*) as transactions")
            ->where('status', 'paid')
            ->whereNotNull('paid_at')
            ->whereBetween('paid_at', [$from->startOfDay(), $to->endOfDay()])
            ->groupByRaw($dateFmt)
            ->orderByRaw($dateFmt)
            ->get();

        // Revenue by payment method breakdown
        $byMethod = DB::table('payments')
            ->selectRaw('method, SUM(amount) as total, COUNT(*) as count')
            ->where('status', 'paid')
            ->whereNotNull('paid_at')
            ->whereBetween('paid_at', [$from->startOfDay(), $to->endOfDay()])
            ->groupBy('method')
            ->get();

        if ($request->boolean('export')) {
            return $this->csvResponse(
                ['Period', 'Revenue', 'Transactions'],
                $rows->map(fn($r) => [$r->period, number_format($r->revenue, 2), $r->transactions])->toArray(),
                'revenue-report'
            );
        }

        return response()->json([
            'labels'   => $rows->pluck('period'),
            'datasets' => [[
                'label'           => 'Revenue ($)',
                'data'            => $rows->pluck('revenue')->map(fn($v) => round($v, 2)),
                'backgroundColor' => 'rgba(5, 150, 105, 0.15)',
                'borderColor'     => 'rgba(5, 150, 105, 1)',
                'borderWidth'     => 2,
                'fill'            => true,
                'tension'         => 0.4,
            ]],
            'summary'  => [
                'total_revenue'   => round($rows->sum('revenue'), 2),
                'total_transactions' => $rows->sum('transactions'),
                'avg_per_period'  => $rows->count() ? round($rows->avg('revenue'), 2) : 0,
                'by_method'       => $byMethod,
                'period'          => ['from' => $from->toDateString(), 'to' => $to->toDateString()],
            ],
        ]);
    }

    // ─── GET /api/admin/reports/popular-rooms ────────────────────────────────────
    // Most booked rooms with revenue and avg rating
    public function popularRooms(Request $request): JsonResponse
    {
        [$from, $to] = $this->dateRange($request);

        $rooms = DB::table('bookings')
            ->join('rooms', 'bookings.room_id', '=', 'rooms.id')
            ->leftJoin('payments', 'bookings.id', '=', 'payments.booking_id')
            ->selectRaw('
                rooms.id,
                rooms.room_number,
                rooms.type,
                rooms.price,
                COUNT(bookings.id)          AS total_bookings,
                SUM(CASE WHEN bookings.status IN ("confirmed","completed","occupied") THEN 1 ELSE 0 END) AS confirmed_bookings,
                SUM(COALESCE(payments.amount, 0)) AS total_revenue,
                AVG(DATEDIFF(bookings.check_out, bookings.check_in)) AS avg_stay_nights
            ')
            ->whereBetween('bookings.created_at', [$from->startOfDay(), $to->endOfDay()])
            ->groupBy('rooms.id', 'rooms.room_number', 'rooms.type', 'rooms.price')
            ->orderByDesc('confirmed_bookings')
            ->limit($request->integer('limit', 10))
            ->get();

        // Attach avg rating per room
        $ratings = DB::table('reviews')
            ->selectRaw('room_id, AVG(rating) as avg_rating, COUNT(*) as review_count')
            ->where('status', 'approved')
            ->whereIn('room_id', $rooms->pluck('id'))
            ->groupBy('room_id')
            ->get()
            ->keyBy('room_id');

        $rooms = $rooms->map(function ($room) use ($ratings) {
            $r = $ratings[$room->id] ?? null;
            $room->avg_rating    = $r ? round($r->avg_rating, 1) : null;
            $room->review_count  = $r?->review_count ?? 0;
            $room->total_revenue = round($room->total_revenue, 2);
            $room->avg_stay_nights = round($room->avg_stay_nights, 1);
            return $room;
        });

        if ($request->boolean('export')) {
            return $this->csvResponse(
                ['Room', 'Type', 'Bookings', 'Revenue', 'Avg Stay', 'Avg Rating'],
                $rooms->map(fn($r) => [
                    $r->room_number, $r->type, $r->confirmed_bookings,
                    number_format($r->total_revenue, 2), $r->avg_stay_nights, $r->avg_rating ?? '—',
                ])->toArray(),
                'popular-rooms-report'
            );
        }

        return response()->json([
            'labels'   => $rooms->pluck('room_number'),
            'datasets' => [[
                'label'           => 'Confirmed Bookings',
                'data'            => $rooms->pluck('confirmed_bookings'),
                'backgroundColor' => $rooms->map(fn($_, $i) => $this->chartColor($i, 0.7)),
                'borderColor'     => $rooms->map(fn($_, $i) => $this->chartColor($i, 1)),
                'borderWidth'     => 1,
            ]],
            'rooms'    => $rooms,
            'summary'  => [
                'total_rooms_with_bookings' => $rooms->count(),
                'top_room'   => $rooms->first()?->room_number,
                'period'     => ['from' => $from->toDateString(), 'to' => $to->toDateString()],
            ],
        ]);
    }

    // ─── GET /api/admin/reports/cancellations ────────────────────────────────────
    // Cancellation rate over time + reasons breakdown
    public function cancellations(Request $request): JsonResponse
    {
        [$from, $to, $groupBy] = $this->dateRange($request);

        $dateFmt = $this->sqlDateFormat($groupBy, 'created_at');

        $rows = DB::table('bookings')
            ->selectRaw("
                {$dateFmt} as period,
                COUNT(*) as total,
                SUM(CASE WHEN status = 'cancelled' THEN 1 ELSE 0 END) as cancelled,
                SUM(CASE WHEN status = 'confirmed' THEN 1 ELSE 0 END) as confirmed,
                SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed
            ")
            ->whereBetween('created_at', [$from->startOfDay(), $to->endOfDay()])
            ->groupByRaw($dateFmt)
            ->orderByRaw($dateFmt)
            ->get();

        $rates = $rows->map(fn($r) => $r->total > 0
            ? round(($r->cancelled / $r->total) * 100, 1)
            : 0
        );

        $totalBookings   = $rows->sum('total');
        $totalCancelled  = $rows->sum('cancelled');
        $overallRate     = $totalBookings > 0 ? round(($totalCancelled / $totalBookings) * 100, 1) : 0;

        if ($request->boolean('export')) {
            return $this->csvResponse(
                ['Period', 'Total', 'Cancelled', 'Confirmed', 'Completed', 'Cancel Rate %'],
                $rows->map(fn($r, $i) => [
                    $r->period, $r->total, $r->cancelled, $r->confirmed, $r->completed, $rates[$i] ?? 0,
                ])->toArray(),
                'cancellations-report'
            );
        }

        return response()->json([
            'labels'   => $rows->pluck('period'),
            'datasets' => [
                [
                    'label'           => 'Cancellation Rate (%)',
                    'data'            => $rates,
                    'backgroundColor' => 'rgba(239, 68, 68, 0.15)',
                    'borderColor'     => 'rgba(239, 68, 68, 1)',
                    'borderWidth'     => 2,
                    'fill'            => true,
                    'tension'         => 0.4,
                    'yAxisID'         => 'rate',
                ],
                [
                    'label'           => 'Total Bookings',
                    'data'            => $rows->pluck('total'),
                    'backgroundColor' => 'rgba(99, 102, 241, 0.5)',
                    'borderColor'     => 'rgba(99, 102, 241, 1)',
                    'borderWidth'     => 1,
                    'type'            => 'bar',
                    'yAxisID'         => 'count',
                ],
            ],
            'raw'      => $rows,
            'summary'  => [
                'total_bookings'  => $totalBookings,
                'total_cancelled' => $totalCancelled,
                'overall_rate'    => $overallRate,
                'total_confirmed' => $rows->sum('confirmed'),
                'total_completed' => $rows->sum('completed'),
                'period'          => ['from' => $from->toDateString(), 'to' => $to->toDateString()],
            ],
        ]);
    }

    // ─── CSV helper ──────────────────────────────────────────────────────────────
    private function csvResponse(array $headers, array $rows, string $filename): \Symfony\Component\HttpFoundation\StreamedResponse
    {
        return response()->streamDownload(function () use ($headers, $rows) {
            $out = fopen('php://output', 'w');
            fputcsv($out, $headers);
            foreach ($rows as $row) {
                fputcsv($out, $row);
            }
            fclose($out);
        }, "{$filename}-" . now()->format('Y-m-d') . '.csv', [
            'Content-Type' => 'text/csv',
        ]);
    }

    // ─── Chart color palette ─────────────────────────────────────────────────────
    private function chartColor(int $index, float $alpha = 1): string
    {
        $colors = [
            [29, 78, 216], [5, 150, 105], [217, 119, 6], [239, 68, 68],
            [139, 92, 246], [236, 72, 153], [20, 184, 166], [249, 115, 22],
        ];
        [$r, $g, $b] = $colors[$index % count($colors)];
        return "rgba({$r}, {$g}, {$b}, {$alpha})";
    }
}
