@extends('emails.layout')

@section('content')
<h2 style="margin-top:0;color:#dc2626;">Booking Cancelled</h2>
<p>Hi <strong>{{ $booking->user->name }}</strong>,</p>
<p>Your booking has been cancelled. We're sorry to see you go.</p>

@if($reason)
<div class="card" style="background:#fef2f2;border:1px solid #fecaca;">
  <p style="margin:0;font-size:14px;"><strong>Reason:</strong> {{ $reason }}</p>
</div>
@endif

<div class="card">
  <table>
    <tr><td>Booking #</td>  <td><strong>#{{ $booking->id }}</strong></td></tr>
    <tr><td>Room</td>       <td>{{ $booking->room->room_number }} ({{ ucfirst($booking->room->type) }})</td></tr>
    <tr><td>Check-in</td>   <td>{{ \Carbon\Carbon::parse($booking->check_in)->format('D, M j, Y') }}</td></tr>
    <tr><td>Check-out</td>  <td>{{ \Carbon\Carbon::parse($booking->check_out)->format('D, M j, Y') }}</td></tr>
    <tr><td>Status</td>     <td><span class="badge badge-red">Cancelled</span></td></tr>
  </table>
</div>

<p style="font-size:14px;color:#6b7280;">
  If a payment was made, a refund will be processed within 5–10 business days.
  If you believe this is an error, please contact us immediately.
</p>

<a href="{{ config('app.frontend_url', config('app.url')) }}/rooms" class="btn" style="background:#6b7280;">
  Browse Rooms Again
</a>
@endsection
