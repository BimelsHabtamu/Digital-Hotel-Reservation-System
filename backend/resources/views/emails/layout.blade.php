<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>{{ $title ?? 'HotelSystem' }}</title>
  <style>
    body { margin:0; padding:0; background:#f4f6f9; font-family: Arial, sans-serif; color:#333; }
    .wrapper { max-width:600px; margin:40px auto; background:#fff; border-radius:12px; overflow:hidden; box-shadow:0 2px 8px rgba(0,0,0,.08); }
    .header { background:#1d4ed8; padding:28px 32px; }
    .header h1 { margin:0; color:#fff; font-size:22px; }
    .header p  { margin:4px 0 0; color:#bfdbfe; font-size:13px; }
    .body   { padding:32px; }
    .card   { background:#f8fafc; border-radius:8px; padding:20px; margin:20px 0; }
    .card table { width:100%; border-collapse:collapse; }
    .card td { padding:6px 0; font-size:14px; }
    .card td:first-child { color:#6b7280; width:140px; }
    .btn    { display:inline-block; margin-top:24px; padding:12px 28px; background:#1d4ed8; color:#fff !important; text-decoration:none; border-radius:8px; font-size:15px; font-weight:bold; }
    .footer { background:#f1f5f9; padding:20px 32px; text-align:center; font-size:12px; color:#9ca3af; }
    .badge  { display:inline-block; padding:3px 10px; border-radius:20px; font-size:12px; font-weight:bold; }
    .badge-green  { background:#dcfce7; color:#166534; }
    .badge-red    { background:#fee2e2; color:#991b1b; }
    .badge-yellow { background:#fef9c3; color:#854d0e; }
  </style>
</head>
<body>
  <div class="wrapper">
    <div class="header">
      <h1>🏨 ADDIS ROYAL HOTEL</h1>
      <p>{{ config('app.url') }}</p>
    </div>
    <div class="body">
      @yield('content')
    </div>
    <div class="footer">
      &copy; {{ date('Y') }} HotelSystem. All rights reserved.<br>
      If you have questions, reply to this email or contact our front desk.
    </div>
  </div>
</body>
</html>
