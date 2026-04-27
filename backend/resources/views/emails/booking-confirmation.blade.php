@extends('emails.layout')

@section('content')
<h2 style="margin-top:0;color:#1d4ed8;">Booking Confirmed ✓</h2>
<p>Hi <strong>{{ $booking->user->name }}</strong>,</p>
<p>Your reservation at <strong>ADDIS ROYAL HOTEL</strong> has been confirmed. We look forward to welcoming you!</p>

<div class="card">
  <table>
    <tr><td>Booking #</td>     <td><strong>#{{ $booking->id }}</strong></td></tr>
    <tr><td>Room</td>          <td>{{ $booking->room->room_number }} ({{ ucfirst($booking->room->type) }})</td></tr>
    <tr><td>Check-in</td>      <td>{{ \Carbon\Carbon::parse($booking->check_in)->format('D, M j, Y') }}</td></tr>
    <tr><td>Check-out</td>     <td>{{ \Carbon\Carbon::parse($booking->check_out)->format('D, M j, Y') }}</td></tr>
    <tr><td>Nights</td>        <td>{{ \Carbon\Carbon::parse($booking->check_in)->diffInDays($booking->check_out) }}</td></tr>
    <tr><td>Guests</td>        <td>{{ $booking->guests }}</td></tr>
    <tr><td>Total</td>         <td><strong>ETB {{ number_format($booking->total_price, 2) }}</strong></td></tr>
    <tr><td>Status</td>        <td><span class="badge badge-green">{{ ucfirst($booking->status) }}</span></td></tr>
  </table>
</div>

@if($booking->qr_token)
<div style="text-align:center;margin:28px 0;padding:24px;background:#f0f4ff;border-radius:12px;border:1px solid #c7d2fe;">
  <p style="font-size:16px;font-weight:bold;color:#1d4ed8;margin:0 0 6px;">📱 Your Check-in QR Code</p>
  <p style="font-size:13px;color:#6b7280;margin:0 0 16px;">Show this at the front desk for instant check-in. No need to print — your phone is enough.</p>
  <img src="{{ $message->embedData($qrPng, 'qr-checkin.png', 'image/png') }}"
    alt="Check-in QR Code"
    style="width:200px;height:200px;border:3px solid #c7d2fe;border-radius:12px;padding:8px;background:#fff;display:block;margin:0 auto;" />
  <p style="font-size:11px;color:#9ca3af;margin-top:10px;font-family:monospace;word-break:break-all;">Token: {{ $booking->qr_token }}</p>
</div>
@endif

<p style="font-size:14px;color:#6b7280;">
  Check-in time is from <strong>2:00 PM</strong>. Please bring a valid ID and this confirmation email.
</p>

<a href="{{ env('FRONTEND_URL', 'http://localhost:5173') }}/bookings/{{ $booking->id }}" class="btn">
  View My Booking
</a>
@endsection
