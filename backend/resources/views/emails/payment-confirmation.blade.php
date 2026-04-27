@extends('emails.layout')

@section('content')
<h2 style="margin-top:0;color:#16a34a;">Payment Received ✓</h2>
<p>Hi <strong>{{ $payment->booking->user->name }}</strong>,</p>
<p>We've received your payment. Your booking is now fully confirmed.</p>

<div class="card">
  <table>
    <tr><td>Payment #</td>     <td><strong>#{{ $payment->id }}</strong></td></tr>
    <tr><td>Booking #</td>     <td>#{{ $payment->booking_id }}</td></tr>
    <tr><td>Amount</td>        <td><strong>${{ number_format($payment->amount, 2) }}</strong></td></tr>
    <tr><td>Method</td>        <td>{{ ucwords(str_replace('_', ' ', $payment->method->value ?? $payment->method)) }}</td></tr>
    <tr><td>Status</td>        <td><span class="badge badge-green">Paid</span></td></tr>
    <tr><td>Date</td>          <td>{{ now()->format('D, M j, Y g:i A') }}</td></tr>
    @if($payment->transaction_id)
    <tr><td>Transaction ID</td><td style="font-size:12px;font-family:monospace;">{{ $payment->transaction_id }}</td></tr>
    @endif
  </table>
</div>

<div class="card" style="background:#f0fdf4;border:1px solid #bbf7d0;">
  <table>
    <tr><td>Room</td>      <td>{{ $payment->booking->room->room_number }} ({{ ucfirst($payment->booking->room->type) }})</td></tr>
    <tr><td>Check-in</td>  <td>{{ \Carbon\Carbon::parse($payment->booking->check_in)->format('D, M j, Y') }}</td></tr>
    <tr><td>Check-out</td> <td>{{ \Carbon\Carbon::parse($payment->booking->check_out)->format('D, M j, Y') }}</td></tr>
  </table>
</div>

<a href="{{ config('app.frontend_url', config('app.url')) }}/bookings/{{ $payment->booking_id }}" class="btn">
  View Booking
</a>
@endsection
