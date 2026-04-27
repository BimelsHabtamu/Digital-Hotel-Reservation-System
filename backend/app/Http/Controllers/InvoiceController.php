<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Mail\InvoiceMail;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class InvoiceController extends Controller
{
    // ─── Shared: load booking with all relations ─────────────────────────────────
    private function getBooking(int $id, Request $request): Booking
    {
        $booking = Booking::with('user', 'room', 'payment')->findOrFail($id);

        // Guests can only access their own invoices; admins/receptionists can access all
        if (
            !$request->user()->is_admin &&
            !$request->user()->is_receptionist &&
            $booking->user_id !== $request->user()->id
        ) {
            abort(403, 'Access denied.');
        }

        return $booking;
    }

    // ─── GET /api/invoices/{booking}/preview ─────────────────────────────────────
    // Returns invoice data as JSON (for frontend preview)
    public function generate(Request $request, int $booking): \Illuminate\Http\JsonResponse
    {
        $b = $this->getBooking($booking, $request);
        return response()->json($this->buildInvoiceData($b));
    }

    // ─── GET /api/invoices/{booking}/download ────────────────────────────────────
    // Streams PDF to browser
    public function download(Request $request, int $booking)
    {
        $b   = $this->getBooking($booking, $request);
        $pdf = $this->buildPdf($b);

        return $pdf->download("invoice-{$b->id}.pdf");
    }

    // ─── GET /api/invoices/{booking}/stream ──────────────────────────────────────
    // Inline view in browser
    public function stream(Request $request, int $booking)
    {
        $b   = $this->getBooking($booking, $request);
        $pdf = $this->buildPdf($b);

        return $pdf->stream("invoice-{$b->id}.pdf");
    }

    // ─── POST /api/invoices/{booking}/email ──────────────────────────────────────
    // Emails the PDF to the guest
    public function email(Request $request, int $booking): \Illuminate\Http\JsonResponse
    {
        $b   = $this->getBooking($booking, $request);
        $pdf = $this->buildPdf($b);

        Mail::to($b->user->email)->send(new InvoiceMail($b, $pdf->output()));

        return response()->json(['message' => 'Invoice sent to ' . $b->user->email]);
    }

    // ─── Helpers ─────────────────────────────────────────────────────────────────

    private function buildPdf(Booking $booking)
    {
        $data = $this->buildInvoiceData($booking);
        return Pdf::loadView('invoices.invoice', $data)
            ->setPaper('a4', 'portrait');
    }

    private function buildInvoiceData(Booking $booking): array
    {
        $nights    = $booking->check_in->diffInDays($booking->check_out);
        $subtotal  = $booking->room->price * $nights;
        $taxRate   = 0.10; // 10%
        $tax       = round($subtotal * $taxRate, 2);
        $total     = round($subtotal + $tax, 2);

        return [
            'booking'  => $booking,
            'nights'   => $nights,
            'subtotal' => $subtotal,
            'tax_rate' => $taxRate * 100,
            'tax'      => $tax,
            'total'    => $total,
            'hotel'    => [
                'name'    => config('app.name', 'Grand Hotel'),
                'address' => '123 Hotel Street, City, Country',
                'phone'   => '+1 (555) 000-0000',
                'email'   => config('mail.from.address', 'info@hotel.com'),
                'website' => config('app.url'),
            ],
        ];
    }
}
