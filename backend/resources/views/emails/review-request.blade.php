@extends('emails.layout')

@section('content')
<h2 style="margin-top:0;color:#1d4ed8;">How was your stay? ⭐</h2>
<p>Hi <strong>{{ $booking->user->name }}</strong>,</p>
<p>
  We hope you enjoyed your stay in Room <strong>{{ $booking->room->room_number }}</strong>.
  Your feedback helps us improve and helps other guests make great choices.
</p>

<div class="card">
  <table>
    <tr><td>Room</td>      <td>{{ $booking->room->room_number }} ({{ ucfirst($booking->room->type) }})</td></tr>
    <tr><td>Check-in</td>  <td>{{ \Carbon\Carbon::parse($booking->check_in)->format('M j, Y') }}</td></tr>
    <tr><td>Check-out</td> <td>{{ \Carbon\Carbon::parse($booking->check_out)->format('M j, Y') }}</td></tr>
  </table>
</div>

<p style="text-align:center;font-size:28px;letter-spacing:6px;margin:24px 0 8px;">⭐⭐⭐⭐⭐</p>
<p style="text-align:center;font-size:14px;color:#6b7280;">It only takes 30 seconds!</p>

<div style="text-align:center;">
  <a href="{{ config('app.frontend_url', config('app.url')) }}/bookings/{{ $booking->id }}?review=1" class="btn">
    Leave a Review
  </a>
</div>

<p style="font-size:12px;color:#9ca3af;margin-top:24px;text-align:center;">
  You can only review completed stays. This link expires in 30 days.
</p>
@endsection
