<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Invoice #{{ $booking->id }}</title>
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body { font-family: DejaVu Sans, sans-serif; font-size: 13px; color: #1a1a2e; background: #fff; }

    .page { padding: 40px 48px; }

    /* ── Header ── */
    .header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 36px; border-bottom: 3px solid #1d4ed8; padding-bottom: 24px; }
    .hotel-name { font-size: 26px; font-weight: 700; color: #1d4ed8; letter-spacing: -0.5px; }
    .hotel-meta { font-size: 11px; color: #6b7280; margin-top: 4px; line-height: 1.6; }
    .invoice-title { text-align: right; }
    .invoice-title h2 { font-size: 22px; font-weight: 700; color: #1d4ed8; text-transform: uppercase; letter-spacing: 2px; }
    .invoice-title p { font-size: 11px; color: #6b7280; margin-top: 4px; line-height: 1.6; }

    /* ── Parties ── */
    .parties { display: flex; justify-content: space-between; margin-bottom: 32px; }
    .party { width: 48%; }
    .party-label { font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; color: #9ca3af; margin-bottom: 6px; }
    .party-name { font-size: 15px; font-weight: 700; color: #111827; }
    .party-detail { font-size: 11px; color: #6b7280; line-height: 1.7; margin-top: 2px; }

    /* ── Status badge ── */
    .status-badge { display: inline-block; padding: 3px 10px; border-radius: 20px; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; }
    .status-paid { background: #d1fae5; color: #065f46; }
    .status-pending { background: #fef3c7; color: #92400e; }
    .status-failed { background: #fee2e2; color: #991b1b; }
    .status-refunded { background: #e0e7ff; color: #3730a3; }

    /* ── Booking info ── */
    .info-grid { display: flex; gap: 12px; margin-bottom: 32px; }
    .info-box { flex: 1; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 14px 16px; }
    .info-box-label { font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; color: #9ca3af; margin-bottom: 4px; }
    .info-box-value { font-size: 14px; font-weight: 600; color: #1e293b; }
    .info-box-sub { font-size: 11px; color: #64748b; margin-top: 2px; }

    /* ── Line items ── */
    .items-table { width: 100%; border-collapse: collapse; margin-bottom: 24px; }
    .items-table thead tr { background: #1d4ed8; color: #fff; }
    .items-table thead th { padding: 10px 14px; text-align: left; font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; }
    .items-table thead th:last-child { text-align: right; }
    .items-table tbody tr { border-bottom: 1px solid #f1f5f9; }
    .items-table tbody tr:last-child { border-bottom: none; }
    .items-table tbody td { padding: 12px 14px; font-size: 13px; color: #374151; }
    .items-table tbody td:last-child { text-align: right; font-weight: 600; }
    .items-table tbody tr:nth-child(even) { background: #f8fafc; }

    /* ── Totals ── */
    .totals { margin-left: auto; width: 280px; }
    .totals-row { display: flex; justify-content: space-between; padding: 6px 0; font-size: 13px; color: #374151; border-bottom: 1px solid #f1f5f9; }
    .totals-row.total { font-size: 16px; font-weight: 700; color: #1d4ed8; border-top: 2px solid #1d4ed8; border-bottom: none; padding-top: 10px; margin-top: 4px; }
    .totals-row span:last-child { font-weight: 600; }

    /* ── Payment info ── */
    .payment-section { margin-top: 32px; padding: 16px; background: #f0f9ff; border: 1px solid #bae6fd; border-radius: 8px; }
    .payment-section h4 { font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; color: #0369a1; margin-bottom: 10px; }
    .payment-grid { display: flex; gap: 24px; flex-wrap: wrap; }
    .payment-item { font-size: 12px; color: #374151; }
    .payment-item span { font-weight: 600; }

    /* ── Footer ── */
    .footer { margin-top: 48px; padding-top: 20px; border-top: 1px solid #e5e7eb; display: flex; justify-content: space-between; align-items: center; }
    .footer-note { font-size: 11px; color: #9ca3af; line-height: 1.6; }
    .footer-thank { font-size: 13px; font-weight: 600; color: #1d4ed8; }
  </style>
</head>
<body>
<div class="page">

  <!-- Header -->
  <div class="header">
    <div>
      <div class="hotel-name">{{ $hotel['name'] }}</div>
      <div class="hotel-meta">
        {{ $hotel['address'] }}<br>
        {{ $hotel['phone'] }} &nbsp;·&nbsp; {{ $hotel['email'] }}<br>
        {{ $hotel['website'] }}
      </div>
    </div>
    <div class="invoice-title">
      <h2>Invoice</h2>
      <p>
        Invoice #: <strong>INV-{{ str_pad($booking->id, 6, '0', STR_PAD_LEFT) }}</strong><br>
        Issued: {{ now()->format('M d, Y') }}<br>
        Booking Ref: <strong>#{{ $booking->id }}</strong>
      </p>
    </div>
  </div>

  <!-- Parties -->
  <div class="parties">
    <div class="party">
      <div class="party-label">Bill To</div>
      <div class="party-name">{{ $booking->user->name }}</div>
      <div class="party-detail">
        {{ $booking->user->email }}<br>
        @if($booking->user->phone){{ $booking->user->phone }}@endif
      </div>
    </div>
    <div class="party" style="text-align:right">
      <div class="party-label">Payment Status</div>
      @php
        $status = $booking->payment?->status?->value ?? 'pending';
        $cls = match($status) {
          'paid'     => 'status-paid',
          'failed'   => 'status-failed',
          'refunded' => 'status-refunded',
          default    => 'status-pending',
        };
      @endphp
      <span class="status-badge {{ $cls }}">{{ strtoupper($status) }}</span>
      @if($booking->payment?->paid_at)
        <div class="party-detail" style="margin-top:6px">Paid on {{ $booking->payment->paid_at->format('M d, Y') }}</div>
      @endif
    </div>
  </div>

  <!-- Booking Info Boxes -->
  <div class="info-grid">
    <div class="info-box">
      <div class="info-box-label">Room</div>
      <div class="info-box-value">Room {{ $booking->room->room_number }}</div>
      <div class="info-box-sub">{{ ucfirst($booking->room->type) }}</div>
    </div>
    <div class="info-box">
      <div class="info-box-label">Check In</div>
      <div class="info-box-value">{{ $booking->check_in->format('M d, Y') }}</div>
      <div class="info-box-sub">{{ $booking->check_in->format('l') }}</div>
    </div>
    <div class="info-box">
      <div class="info-box-label">Check Out</div>
      <div class="info-box-value">{{ $booking->check_out->format('M d, Y') }}</div>
      <div class="info-box-sub">{{ $booking->check_out->format('l') }}</div>
    </div>
    <div class="info-box">
      <div class="info-box-label">Duration</div>
      <div class="info-box-value">{{ $nights }} Night{{ $nights > 1 ? 's' : '' }}</div>
      <div class="info-box-sub">{{ $booking->guests }} Guest{{ $booking->guests > 1 ? 's' : '' }}</div>
    </div>
  </div>

  <!-- Line Items -->
  <table class="items-table">
    <thead>
      <tr>
        <th>Description</th>
        <th>Rate</th>
        <th>Qty</th>
        <th>Amount</th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td>
          <strong>Room {{ $booking->room->room_number }}</strong> – {{ ucfirst($booking->room->type) }}<br>
          <span style="font-size:11px;color:#6b7280">
            {{ $booking->check_in->format('M d') }} – {{ $booking->check_out->format('M d, Y') }}
          </span>
        </td>
        <td>ETB {{ number_format($booking->room->price, 2) }}</td>
        <td>{{ $nights }} night{{ $nights > 1 ? 's' : '' }}</td>
        <td>ETB {{ number_format($subtotal, 2) }}</td>
      </tr>
    </tbody>
  </table>

  <!-- Totals -->
  <div class="totals">
    <div class="totals-row">
      <span>Subtotal</span>
      <span>ETB {{ number_format($subtotal, 2) }}</span>
    </div>
    <div class="totals-row">
      <span>Tax ({{ $tax_rate }}%)</span>
      <span>ETB {{ number_format($tax, 2) }}</span>
    </div>
    <div class="totals-row total">
      <span>Total</span>
      <span>ETB {{ number_format($total, 2) }}</span>
    </div>
  </div>

  <!-- Payment Details -->
  @if($booking->payment)
  <div class="payment-section">
    <h4>Payment Details</h4>
    <div class="payment-grid">
      <div class="payment-item">Method: <span>{{ ucfirst(str_replace('_', ' ', $booking->payment->method?->value ?? '—')) }}</span></div>
      @if($booking->payment->transaction_id)
        <div class="payment-item">Transaction ID: <span>{{ $booking->payment->transaction_id }}</span></div>
      @endif
      @if($booking->payment->bank_reference)
        <div class="payment-item">Bank Reference: <span>{{ $booking->payment->bank_reference }}</span></div>
      @endif
      @if($booking->payment->received_by)
        <div class="payment-item">Received By: <span>{{ $booking->payment->received_by }}</span></div>
      @endif
      @if($booking->payment->notes)
        <div class="payment-item">Notes: <span>{{ $booking->payment->notes }}</span></div>
      @endif
    </div>
  </div>
  @endif

  <!-- Footer -->
  <div class="footer">
    <div class="footer-note">
      This invoice was generated automatically.<br>
      For questions, contact us at {{ $hotel['email'] }}
    </div>
    <div class="footer-thank">Thank you for staying with us!</div>
  </div>

</div>
</body>
</html>
