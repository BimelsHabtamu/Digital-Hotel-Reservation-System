<?php

namespace App\Services;

use App\Mail\BookingCancelled;
use App\Mail\BookingConfirmation;
use App\Mail\CheckInReminder;
use App\Mail\PaymentConfirmation;
use App\Mail\ReviewRequest;
use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class NotificationService
{
    public function sendBookingConfirmation(Booking $booking): void
    {
        $this->send($booking->user->email, new BookingConfirmation($booking));
    }

    public function sendPaymentConfirmation(Payment $payment): void
    {
        $this->send($payment->booking->user->email, new PaymentConfirmation($payment));
    }

    public function sendBookingCancelled(Booking $booking, string $reason = ''): void
    {
        $this->send($booking->user->email, new BookingCancelled($booking, $reason));
    }

    public function sendCheckInReminder(Booking $booking): void
    {
        $this->send($booking->user->email, new CheckInReminder($booking));
    }

    public function sendReviewRequest(Booking $booking): void
    {
        $this->send($booking->user->email, new ReviewRequest($booking));
    }

    private function send(string $to, $mailable): void
    {
        try {
            Mail::to($to)->queue($mailable);
        } catch (\Throwable $e) {
            Log::error('Mail dispatch failed', [
                'to'    => $to,
                'mail'  => get_class($mailable),
                'error' => $e->getMessage(),
            ]);
        }
    }
}
