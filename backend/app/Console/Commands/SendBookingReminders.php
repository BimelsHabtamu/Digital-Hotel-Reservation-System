<?php

namespace App\Console\Commands;

use App\Models\Booking;
use App\Services\NotificationService;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;

class SendBookingReminders extends Command
{
    protected $signature   = 'bookings:send-reminders';
    protected $description = 'Send check-in reminders (24h before) and review requests (1 day after checkout)';

    public function handle(NotificationService $notifications): void
    {
        $tomorrow  = Carbon::tomorrow()->toDateString();
        $yesterday = Carbon::yesterday()->toDateString();

        // ── Check-in reminders ────────────────────────────────────────────────
        $checkIns = Booking::with('user', 'room')
            ->where('check_in', $tomorrow)
            ->whereIn('status', ['confirmed'])
            ->get();

        foreach ($checkIns as $booking) {
            $notifications->sendCheckInReminder($booking);
            $this->info("Check-in reminder sent → Booking #{$booking->id} ({$booking->user->email})");
        }

        // ── Review requests ───────────────────────────────────────────────────
        $checkOuts = Booking::with('user', 'room')
            ->where('check_out', $yesterday)
            ->where('status', 'completed')
            ->whereDoesntHave('review') // don't spam if already reviewed
            ->get();

        foreach ($checkOuts as $booking) {
            $notifications->sendReviewRequest($booking);
            $this->info("Review request sent → Booking #{$booking->id} ({$booking->user->email})");
        }

        $this->info('Done.');
    }
}
