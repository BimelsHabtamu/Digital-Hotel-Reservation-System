@extends('emails.layout')

@section('content')
<h2 style="margin-top:0;color:#1d4ed8;">Your Check-in is Tomorrow! 🎉</h2>
<p>Hi <strong>{{ $booking->user->name }}</strong>,</p>
<p>Just a friendly reminder — your stay begins <strong>tomorrow</strong>. We can't wait to welcome you!</p>

<div class="card">
  <table>
    <tr><td>Room</td>         <td><strong>{{ $booking->room->room_number }}</strong> ({{ ucfirst($booking->room->type) }})</td></tr>
    <tr><td>Check-in</td>     <td><strong>{{ \Carbon\Carbon::parse($booking->check_in)->format('D, M j, Y') }}</strong></td></tr>
    <tr><td>Check-out</td>    <td>{{ \Carbon\Carbon::parse($booking->check_out)->format('D, M j, Y') }}</td></tr>
    <tr><td>Guests</td>       <td>{{ $booking->guests }}</td></tr>
  </table>
</div>

<div class="card" style="background:#eff6ff;border:1px solid #bfdbfe;">
  <p style="margin:0 0 8px;font-weight:bold;color:#1e40af;">What to bring</p>
  <ul style="margin:0;padding-left:18px;font-size:14px;color:#374151;">
    <li>Valid government-issued ID</li>
    <li>This booking confirmation</li>
    <li>Credit card for incidentals</li>
  </ul>
  <p style="margin:12px 0 0;font-size:13px;color:#6b7280;">
    Check-in: from <strong>2:00 PM</strong> &nbsp;|&nbsp; Check-out: by <strong>11:00 AM</strong>
  </p>
</div>

<a href="{{ config('app.frontend_url', config('app.url')) }}/bookings/{{ $booking->id }}" class="btn">
  View Booking Details
</a>
@endsection
