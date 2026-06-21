<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Payment</title>
  <link rel="stylesheet" href="{{ asset('payment.css') }}">
  <link rel="stylesheet" href="{{ asset('header.css') }}">
</head>
<body>
@include('customer.header')
@php
  $payload = $payload ?? [];
  $items = [];
  if (!empty($payload['items'])) {
      $decoded = json_decode($payload['items'], true);
      if (is_array($decoded)) {
          $items = $decoded;
      }
  }
  $itemCount = 0;
  foreach ($items as $item) {
      $itemCount += (int) ($item['quantity'] ?? 0);
  }
  if ($itemCount === 0) {
      $itemCount = (int) ($payload['quantity'] ?? 0);
  }
  $subtotal = (float) ($payload['subtotal'] ?? 0);
  $tax = (float) ($payload['tax'] ?? 0);
  $delivery = 0.00;
  $total = $subtotal + $delivery;
@endphp

<div class="payment-shell">
  <div class="payment-grid">
    <div class="payment-left">
      <h1>Confirm order</h1>
      <div class="address-card">
        <div class="address-header">
          <strong>Delivery &amp; Billing:</strong>
          <a href="{{ route('order') }}" class="edit-link">Edit</a>
        </div>
        <div class="address-lines">
          <div>{{ $payload['address'] ?? '' }}</div>
          <div>{{ $payload['email'] ?? '' }}</div>
        </div>
      </div>

      <div class="payment-section">
        <div class="section-title">CHOOSE A PAYMENT METHOD</div>
        <form id="paymentForm" method="post" action="{{ route('save_order') }}" enctype="multipart/form-data">
          @csrf
          <input type="hidden" name="name" value="{{ $payload['name'] ?? '' }}">
          <input type="hidden" name="phone" value="{{ $payload['phone'] ?? '' }}">
          <input type="hidden" name="email" value="{{ $payload['email'] ?? '' }}">
          <input type="hidden" name="address" value="{{ $payload['address'] ?? '' }}">
          <input type="hidden" name="item" value="{{ $payload['item'] ?? '' }}">
          <input type="hidden" name="quantity" value="{{ $payload['quantity'] ?? 1 }}">
          <input type="hidden" name="subtotal" value="{{ $subtotal }}">
          <input type="hidden" name="tax" value="{{ $tax }}">
          <input type="hidden" name="total" id="totalInput" value="{{ $total }}">
          <input type="hidden" name="payment" id="paymentMethod" value="GCash">

          <div class="payment-list">
            <label class="payment-option">
              <span class="payment-left">
                <input type="radio" name="payment_choice" value="GCash" checked>
                <span>GCash</span>
              </span>
              <span class="payment-brand">G</span>
            </label>
            <label class="payment-option">
              <span class="payment-left">
                <input type="radio" name="payment_choice" value="Cash on Delivery">
                <span>Cash on Delivery</span>
              </span>
              <span class="payment-brand">COD</span>
            </label>
          </div>

          <div id="gcashForm" class="gcash-form">
            <label for="gcash_reference">Reference Number *</label>
            <input type="text" id="gcash_reference" name="gcash_reference" placeholder="Enter your GCash reference number">

            <label for="gcash_receipt">Proof of Receipt (Image) *</label>
            <input type="file" id="gcash_receipt" name="gcash_receipt" accept="image/*">
          </div>
        </form>
      </div>
    </div>

    <aside class="summary-card" data-subtotal="{{ $subtotal }}" data-cod-fee="200" data-item-count="{{ $itemCount }}">
      <div class="summary-header">
        <div>
          <div class="summary-title">Order summary</div>
          <div class="summary-sub" id="summaryItems">{{ $itemCount }} item(s) - ₱ {{ number_format($total, 2) }}</div>
        </div>
        <span class="summary-caret">&#9662;</span>
      </div>
      <div class="summary-row"><span>Delivery</span><span id="summaryDelivery">₱ {{ number_format($delivery, 2) }}</span></div>
      <div class="summary-row"><span>Subtotal (incl. tax)</span><span id="summarySubtotal">₱ {{ number_format($subtotal, 2) }}</span></div>
      <div class="summary-total"><span>Total</span><span id="summaryTotal">₱ {{ number_format($total, 2) }}</span></div>

      <div class="gift-row">
        <input type="text" placeholder="Gift card or discount code...">
        <button type="button">Apply</button>
      </div>

      <button type="submit" class="pay-btn" form="paymentForm">Pay now</button>
      <div class="or-sep"><span>or</span></div>
      <a href="{{ route('order') }}" class="back-link">Back to delivery</a>
    </aside>
  </div>
</div>

<script>
(function(){
  var paymentMethod = document.getElementById('paymentMethod');
  var gcashForm = document.getElementById('gcashForm');
  var choices = document.querySelectorAll('input[name="payment_choice"]');
  var paymentForm = document.getElementById('paymentForm');
  var gcashUrl = "{{ route('checkout.gcash') }}";
  var summaryCard = document.querySelector('.summary-card');
  var summaryDelivery = document.getElementById('summaryDelivery');
  var summaryTotal = document.getElementById('summaryTotal');
  var summaryItems = document.getElementById('summaryItems');
  var totalInput = document.getElementById('totalInput');

  function formatPeso(value) {
    var number = Number(value || 0);
    return '₱ ' + number.toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
  }

  function updateSummary() {
    if (!summaryCard || !paymentMethod) return;
    var baseSubtotal = parseFloat(summaryCard.dataset.subtotal || 0);
    var codFee = parseFloat(summaryCard.dataset.codFee || 0);
    var itemCount = parseInt(summaryCard.dataset.itemCount || 0, 10);
    var delivery = paymentMethod.value === 'GCash' ? 0 : codFee;
    var total = baseSubtotal + delivery;

    if (summaryDelivery) summaryDelivery.textContent = formatPeso(delivery);
    if (summaryTotal) summaryTotal.textContent = formatPeso(total);
    if (summaryItems) summaryItems.textContent = itemCount + ' item(s) - ' + formatPeso(total);
    if (totalInput) totalInput.value = total.toFixed(2);
  }

  function toggleGcash(){
    if (!gcashForm || !paymentMethod) return;
    var isGcash = paymentMethod.value === 'GCash';
    gcashForm.style.display = isGcash ? 'block' : 'none';
    updateSummary();
  }

  choices.forEach(function(choice){
    choice.addEventListener('change', function(){
      if (paymentMethod) {
        paymentMethod.value = this.value;
      }
      toggleGcash();
    });
  });

  if (paymentForm) {
    paymentForm.addEventListener('submit', function(e){
      if (paymentMethod && paymentMethod.value === 'GCash') {
        e.preventDefault();
        window.location.href = gcashUrl;
      }
    });
  }

  toggleGcash();
})();
</script>
</body>
</html>
