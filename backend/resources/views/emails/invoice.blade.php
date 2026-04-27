@extends('emails.layout')

@section('content')
<h2 style="color:#1d4ed8;margin-bottom:8px">Your Invoice is Attached</h2>
<p style="color:#374151;margin-bottom:16px">
  Hi {{ $booking->user->name }}, please find your invoice for booking <strong>#{{ $booking->id }}</strong> attached to this email.
</p>

<table style="width:100%;border-collapse:collapse;margin-bottom:20px">
  <tr style="background:#f8fafc">
    <td style="padding:10px 14px;font-size:13px;color:#6b7280;border:1px solid #e5e7eb">Room</td>
    <td style="padding:10px 14px;font-size:13px;font-weight:600;border:1px solid #e5e7eb">Room {{ $booking->room->room_number }} ({{ ucfirst($booking->room->type) }})</td>
  </tr>
  <tr>
    <td style="padding:10px 14px;font-size:13px;color:#6b7280;border:1px solid #e5e7eb">Check In</td>
    <td style="padding:10px 14px;font-size:13px;font-weight:600;border:1px solid #e5e7eb">{{ $booking->check_in->format('M d, Y') }}</td>
  </tr>
  <tr style="background:#f8fafc">
    <td style="padding:10px 14px;font-size:13px;color:#6b7280;border:1px solid #e5e7eb">Check Out</td>
    <td style="padding:10px 14px;font-size:13px;font-weight:600;border:1px solid #e5e7eb">{{ $booking->check_out->format('M d, Y') }}</td>
  </tr>
  <tr>
    <td style="padding:10px 14px;font-size:13px;color:#6b7280;border:1px solid #e5e7eb">Total</td>
    <td style="padding:10px 14px;font-size:13px;font-weight:700;color:#1d4ed8;border:1px solid #e5e7eb">${{ number_format($booking->total_price, 2) }}</td>
  </tr>
</table>

<p style="color:#6b7280;font-size:12px">
  If you have any questions about this invoice, please contact us at
  <a href="mailto:{{ config('mail.from.address') }}" style="color:#1d4ed8">{{ config('mail.from.address') }}</a>.
</p>
@endsection
