<?php

namespace App\Mail;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class BookingConfirmation extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    /** Raw PNG bytes — passed to the view for inline embedding via $message->embedData() */
    public string $qrPng = '';

    public function __construct(public Booking $booking)
    {
        if ($booking->qr_token) {
            try {
                $this->qrPng = (string) \SimpleSoftwareIO\QrCode\Facades\QrCode::format('png')
                    ->size(250)
                    ->margin(2)
                    ->generate($booking->qr_token);
            } catch (\Throwable) {
                $this->qrPng = '';
            }
        }
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "Booking Confirmed — Room {$this->booking->room->room_number} #{$this->booking->id}",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.booking-confirmation',
            with: [
                'booking' => $this->booking,
                'qrPng'   => $this->qrPng,
            ],
        );
    }
}
