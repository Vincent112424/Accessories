<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>GCash Payment</title>
  <link rel="stylesheet" href="{{ asset('payment_gcash.css') }}">
  <link rel="stylesheet" href="{{ asset('header.css') }}">
</head>
<body>
@include('customer.header')
@php
  $payload = $payload ?? [];
  $subtotal = (float) ($payload['subtotal'] ?? 0);
  $tax = (float) ($payload['tax'] ?? 0);
  $delivery = 0.00;
  $total = $subtotal + $delivery;
@endphp

<div class="gcash-shell">
  <div class="gcash-card">
    <div class="gcash-header">
      <img src="{{ asset('gcash-logo.png') }}" alt="GCash" class="gcash-logo">
    </div>
    <div class="gcash-body">
      <div class="gcash-subtitle">Securely complete the payment with your GCash app</div>
      <div class="gcash-title">Log in to GCash and scan this QR with the QR Scanner.</div>
      <div class="gcash-qr">
          <img src="{{ asset('uploads/QRCODE.webp') }}" alt="GCash QR">
        </div>
      <div class="gcash-amount">Amount: ₱ {{ number_format($total, 2) }}</div>
    </div>
  </div>

  <form class="gcash-form" method="post" action="{{ route('save_order') }}" enctype="multipart/form-data">
    @csrf
    <input type="hidden" name="name" value="{{ $payload['name'] ?? '' }}">
    <input type="hidden" name="phone" value="{{ $payload['phone'] ?? '' }}">
    <input type="hidden" name="email" value="{{ $payload['email'] ?? '' }}">
    <input type="hidden" name="address" value="{{ $payload['address'] ?? '' }}">
    <input type="hidden" name="item" value="{{ $payload['item'] ?? '' }}">
    <input type="hidden" name="quantity" value="{{ $payload['quantity'] ?? 1 }}">
    <input type="hidden" name="subtotal" value="{{ $subtotal }}">
    <input type="hidden" name="tax" value="{{ $tax }}">
    <input type="hidden" name="total" value="{{ $total }}">
    <input type="hidden" name="payment" value="GCash">

    <div class="gcash-actions">
      <button type="submit" class="gcash-confirm">I have paid</button>
      <a href="{{ route('checkout.payment') }}" class="gcash-back">Back</a>
    </div>
  </form>
</div>
</body>
</html>
