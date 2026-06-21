<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Comptoyter Parts Order Form</title>
  <link rel="stylesheet" href="{{ asset('order.css') }}">
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #020617;
      background-image: linear-gradient(135deg, #020617 0%, #0f172a 50%, #1e293b 100%);
      margin: 0;
      padding: 20px;
      min-height: 100vh;
    }
    .order-container {
      width: min(1120px, 96vw);
      margin: auto;
      background: linear-gradient(145deg, #0f172a, #1e293b);
      padding: 30px;
      border-radius: 15px;
      box-shadow: 0 20px 60px rgba(168, 85, 247, 0.3), 
                  0 0 40px rgba(34, 211, 238, 0.2);
      border: 1px solid rgba(168, 85, 247, 0.3);
    }
    h1 {
      text-align: center;
      margin-bottom: 30px;
      color: #a855f7;
      font-size: 32px;
      text-shadow: 0 0 20px rgba(168, 85, 247, 0.5);
      font-weight: bold;
    }
    .form-content label {
      display: block;
      margin-top: 15px;
      font-weight: bold;
      color: #e5e7eb;
      font-size: 14px;
    }
    .form-content input, .form-content select {
      width: 100%;
      padding: 12px;
      margin-top: 5px;
      border: 2px solid rgba(168, 85, 247, 0.3);
      border-radius: 8px;
      background: rgba(30, 41, 59, 0.8);
      color: #e5e7eb;
      transition: all 0.3s ease;
      font-size: 14px;
    }
    .form-content input:focus, .form-content select:focus {
      outline: none;
      border-color: #a855f7;
      box-shadow: 0 0 15px rgba(168, 85, 247, 0.4);
      background: rgba(30, 41, 59, 1);
    }
    .form-content input::placeholder {
      color: #94a3b8;
    }
    .price-details {
      margin-top: 25px;
      padding: 20px;
      background: linear-gradient(145deg, #1e293b, #334155);
      border-radius: 10px;
      border: 2px solid rgba(34, 211, 238, 0.3);
      box-shadow: 0 4px 15px rgba(34, 211, 238, 0.2);
    }
    .price-details p {
      color: #e5e7eb;
      font-size: 16px;
      margin: 10px 0;
    }
    .price-details h3 {
      color: #22d3ee;
      font-size: 24px;
      margin-top: 15px;
      text-shadow: 0 0 10px rgba(34, 211, 238, 0.5);
    }
    .summary-eta {
      margin-top: 14px;
      padding: 12px;
      background: rgba(34, 211, 238, 0.08);
      border: 1px solid rgba(34, 211, 238, 0.3);
      border-radius: 10px;
      color: #000;
      font-size: 13px;
      line-height: 1.5;
    }
    .form-actions {
      margin-top: 25px;
      text-align: center;
      display: flex;
      gap: 15px;
      justify-content: center;
    }
    .btn {
      padding: 12px 30px;
      margin: 5px;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      font-weight: bold;
      font-size: 16px;
      transition: all 0.4s ease;
      position: relative;
      overflow: hidden;
    }
    .btn::before {
      content: '';
      position: absolute;
      top: 50%;
      left: 50%;
      width: 0;
      height: 0;
      border-radius: 50%;
      background: rgba(255, 255, 255, 0.2);
      transform: translate(-50%, -50%);
      transition: width 0.6s, height 0.6s;
    }
    .btn:hover::before {
      width: 300px;
      height: 300px;
    }
    .btn-primary {
      background: linear-gradient(135deg, #a855f7, #ec4899);
      color: white;
      box-shadow: 0 4px 15px rgba(168, 85, 247, 0.4);
    }
    .btn-primary:hover {
      background: linear-gradient(135deg, #c084fc, #f472b6);
      transform: translateY(-2px);
      box-shadow: 0 6px 25px rgba(168, 85, 247, 0.6);
    }
    .btn-secondary {
      background: linear-gradient(135deg, #475569, #64748b);
      color: white;
      box-shadow: 0 4px 15px rgba(100, 116, 139, 0.4);
    }
    .btn-secondary:hover {
      background: linear-gradient(135deg, #22d3ee, #06b6d4);
      transform: translateY(-2px);
      box-shadow: 0 6px 25px rgba(34, 211, 238, 0.6);
    }
    .gcash-form {
      display: none;
      margin-top: 25px;
      padding: 25px;
      background: linear-gradient(145deg, #1e293b, #334155);
      border: 2px solid rgba(168, 85, 247, 0.4);
      border-radius: 12px;
      box-shadow: 0 8px 25px rgba(168, 85, 247, 0.3);
    }
    .gcash-form.active {
      display: block;
      animation: slideDown 0.3s ease-out;
    }
    @keyframes slideDown {
      from {
        opacity: 0;
        transform: translateY(-10px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }
    .gcash-form h3 {
      margin-top: 0;
      color: #a855f7;
      font-size: 20px;
      text-shadow: 0 0 10px rgba(168, 85, 247, 0.5);
    }
    .gcash-note {
      background: linear-gradient(135deg, rgba(168, 85, 247, 0.2), rgba(236, 72, 153, 0.2));
      border: 1px solid rgba(168, 85, 247, 0.4);
      color: #e5e7eb;
      padding: 15px;
      border-radius: 8px;
      margin: 10px 0 0 0;
      font-size: 14px;
    }
    .gcash-note strong {
      color: #22d3ee;
      font-size: 16px;
    }
    .gcash-form label {
      display: block;
      margin-top: 15px;
      font-weight: bold;
      color: #e5e7eb;
    }
    .gcash-form input[type="text"],
    .gcash-form input[type="file"] {
      width: 100%;
      padding: 12px;
      margin-top: 5px;
      border: 2px solid rgba(168, 85, 247, 0.3);
      border-radius: 8px;
      font-size: 14px;
      background: rgba(30, 41, 59, 0.8);
      color: #e5e7eb;
      transition: all 0.3s ease;
    }
    .gcash-form input[type="text"]:focus {
      outline: none;
      border-color: #a855f7;
      box-shadow: 0 0 15px rgba(168, 85, 247, 0.4);
      background: rgba(30, 41, 59, 1);
    }
    .gcash-form input[type="file"] {
      padding: 10px;
      cursor: pointer;
    }
    .gcash-form input[type="file"]:hover {
      border-color: #22d3ee;
      box-shadow: 0 0 10px rgba(34, 211, 238, 0.3);
    }
    .gcash-form small {
      color: #94a3b8;
    }
    .image-preview {
      margin-top: 15px;
      max-width: 300px;
      max-height: 300px;
      border: 2px solid rgba(34, 211, 238, 0.4);
      border-radius: 10px;
      display: none;
      box-shadow: 0 4px 15px rgba(34, 211, 238, 0.3);
      overflow: hidden;
    }
    .image-preview img {
      width: 100%;
      height: auto;
      display: block;
      border-radius: 8px;
    }
  </style>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
  <div class="order-container">
    <h1>CompuTech Parts Order Form</h1>
    <form class="form-content" id="orderForm" method="post" action="{{ route('checkout.confirm') }}" enctype="multipart/form-data">
      @csrf
      <div id="checkoutStepForm">
      <!-- Customer Info -->
      <label for="name">Full Name</label>
      <input type="text" id="name" name="name" value="{{ old('name', $prefill['name'] ?? '') }}" readonly required>

      <label for="phone">Phone Number</label>
      <input type="text" id="phone" name="phone" value="{{ old('phone', $prefill['phone'] ?? '') }}" required>

      <label for="email">Email Address</label>
      <input type="email" id="email" name="email" value="{{ old('email', $prefill['email'] ?? '') }}" required>

      <label for="address">Delivery Address</label>
      <input type="text" id="address" name="address" value="{{ old('address', $prefill['address'] ?? '') }}" required>

      <!-- Item (Read-only, filled from Buy Now) -->
      <label for="item">Item</label>
      <input type="text" id="item" name="item" readonly required>
      <input type="hidden" id="items" name="items">

      <label for="quantity">Quantity</label>
      <input type="number" id="quantity" name="quantity" min="1" value="1" onchange="updatePrice()" required>

      <!-- Payment -->
      <label for="payment">Payment Method</label>
      <select id="payment" name="payment" onchange="toggleGcashForm()">
        <option value="" disabled selected>-- Select Payment Method --</option>
        <option value="GCash">GCash</option>
        <option value="Cash on Delivery">Cash on Delivery</option>
      </select>

      <!-- Gcash Payment Form -->
      <div id="gcashForm" class="gcash-form">
        <h3>📱 Gcash Payment Details</h3>
        <div class="gcash-note">
          Please send your Gcash payment to: <strong>{{ $gcashNumber ?? '09558071389' }}</strong>
        </div>
        <label for="gcash_reference">Reference Number *</label>
        <input type="text" id="gcash_reference" name="gcash_reference" placeholder="Enter your Gcash reference number" maxlength="50">
        
        <label for="gcash_receipt">Proof of Receipt (Image) *</label>
        <input type="file" id="gcash_receipt" name="gcash_receipt" accept="image/*" onchange="previewImage(this)">
        <small style="color: #666; display: block; margin-top: 5px;">Upload a screenshot or photo of your Gcash payment receipt</small>
        
        <div class="image-preview" id="imagePreview">
          <img id="previewImg" src="" alt="Receipt Preview">
        </div>
      </div>

      <!-- Price Summary -->
      <div class="price-details">
        <p>Subtotal (incl. tax): ₱<span id="subtotal">0.00</span></p>
        <p style="display:none;">Tax (8%): ₱<span id="tax">0.00</span></p>
        <p>Delivery Fee: ₱<span id="delivery">200.00</span></p>
        <h3>Total: ₱<span id="total">0.00</span></h3>
      </div>

      <!-- Hidden fields for backend -->
      <input type="hidden" name="subtotal" id="subtotalInput">
      <input type="hidden" name="tax" id="taxInput">
      <input type="hidden" name="total" id="totalInput">

      <!-- Buttons -->
        <div class="form-actions">
          <button type="button" class="btn btn-secondary" onclick="window.location.href='{{ route('cart') }}'">Back to cart</button>
          <button type="button" class="btn btn-primary" id="continueCheckout">Continue Checkout</button>
          <button type="button" class="btn btn-secondary" onclick="resetForm()">Reset Form</button>
        </div>
      </div>

      <div id="checkoutStepDelivery" class="checkout-step" style="display:none;">
        <div class="checkout-stepper">
          <span class="step active">Review Order</span>
          <span class="step-sep">&gt;</span>
          <span class="step active">Delivery</span>
          <span class="step muted">Payment</span>
        </div>

        <div class="delivery-grid">
          <div class="delivery-left">
            <div class="delivery-section">
              <div class="delivery-title">DELIVERY ADDRESS</div>
              <div class="address-card address-card-wide">
                <div class="address-header">
                  <div id="addressSummary" class="address-lines"></div>
                  <button type="button" id="editAddress" class="address-edit">Edit</button>
                </div>
              </div>
            </div>

            <div class="delivery-section">
              <div class="delivery-title">BILLING ADDRESS</div>
              <label class="toggle-row">
                <input type="checkbox" id="billingSame" checked>
                <span>Same as delivery address</span>
              </label>
              <div class="billing-grid">
                <div class="billing-card">
                  <div class="billing-lines" id="billingCardOne"></div>
                  <button type="button" class="address-edit">Edit</button>
                </div>
                <div class="billing-card">
                  <div class="billing-lines" id="billingCardTwo"></div>
                  <button type="button" class="address-edit">Edit</button>
                </div>
                <div class="billing-card">
                  <div class="billing-lines" id="billingCardThree"></div>
                  <button type="button" class="address-edit">Edit</button>
                </div>
              </div>
            </div>
          </div>

          <aside class="summary-card">
            <div class="summary-header">
              <div>
                <div class="summary-title">Order summary</div>
                <div id="summaryItems" class="summary-sub">0 item(s) - ₱ 0.00</div>
              </div>
              <span class="summary-caret">&#9662;</span>
            </div>
            <div class="summary-row"><span>Delivery</span><span id="summaryDelivery">₱ 200.00</span></div>
            <div class="summary-row"><span>Subtotal (incl. tax)</span><span id="summarySubtotal">₱ 0.00</span></div>
            <div class="summary-row" style="display:none;"><span>Taxes</span><span id="summaryTax">₱ 0.00</span></div>
            <div class="summary-total"><span>Total</span><span id="summaryTotal">₱ 0.00</span></div>

            <div class="summary-eta">
              <strong>Estimated delivery</strong><br>
              Standard: 2-5 business days after the courier (JNT/LBC) is assigned. We’ll notify you when it’s on the way.
            </div>

            <div class="summary-actions">
              <button type="submit" class="btn btn-primary" onclick="return validateForm()">Confirm</button>
              <button type="button" class="summary-link" id="backToForm">Back to cart</button>
            </div>
          </aside>
        </div>
      </div>
    </form>
  </div>

<script>
  const prices = {
    "JRP Swing Arm": 2599.00,
    "RCB Brake Master": 3400.00,
    "Brembo Caliper": 1545.00,
    "NUI handle bar": 650.00,
    "MUTAKIN Mags": 4999.00,
    "MUTAKIN Shock": 754.00,
    "Cylinder block set": 1650.00,
    "Super Drag Rim": 1800.00,
    "Domino Switch": 389.00,
    "Chain set": 289.00,
    "Sticker Decals": 165.00,
    "APIDO Power Pipe": 1499.00
  };

  const codDeliveryFee = 200.00;
  const taxRate = 0.08;

  function getDeliveryFee() {
    var paymentSelect = document.getElementById('payment');
    if (!paymentSelect || !paymentSelect.value) return 0;
    return paymentSelect.value.toLowerCase() === 'gcash' ? 0 : codDeliveryFee;
  }

  function setTotals(subtotal, tax) {
    var delivery = getDeliveryFee();
    var total = subtotal + delivery;

    var subtotalEl = document.getElementById('subtotal');
    if (subtotalEl) subtotalEl.textContent = subtotal.toFixed(2);
    var taxEl = document.getElementById('tax');
    if (taxEl) taxEl.textContent = tax.toFixed(2);
    var deliveryEl = document.getElementById('delivery');
    if (deliveryEl) deliveryEl.textContent = delivery.toFixed(2);
    var totalEl = document.getElementById('total');
    if (totalEl) totalEl.textContent = total.toFixed(2);

    var subtotalInput = document.getElementById('subtotalInput');
    if (subtotalInput) subtotalInput.value = subtotal.toFixed(2);
    var taxInput = document.getElementById('taxInput');
    if (taxInput) taxInput.value = tax.toFixed(2);
    var totalInput = document.getElementById('totalInput');
    if (totalInput) totalInput.value = total.toFixed(2);
  }

  function refreshDeliverySummary() {
    var subtotal = parseFloat(document.getElementById('subtotalInput').value || 0);
    var tax = parseFloat(document.getElementById('taxInput').value || 0);
    var delivery = getDeliveryFee();
    var total = subtotal + delivery;
    var itemCount = parseInt(document.getElementById('quantity').value || 0, 10);

    var summaryItems = document.getElementById('summaryItems');
    if (summaryItems) summaryItems.textContent = itemCount + ' item(s) - ' + formatPeso(total || subtotal);

    var summarySubtotal = document.getElementById('summarySubtotal');
    if (summarySubtotal) summarySubtotal.textContent = formatPeso(subtotal);

    var summaryTax = document.getElementById('summaryTax');
    if (summaryTax) summaryTax.textContent = formatPeso(tax);

    var summaryDelivery = document.getElementById('summaryDelivery');
    if (summaryDelivery) summaryDelivery.textContent = formatPeso(delivery);

    var summaryTotal = document.getElementById('summaryTotal');
    if (summaryTotal) summaryTotal.textContent = formatPeso(total);

    var totalInput = document.getElementById('totalInput');
    if (totalInput) totalInput.value = total.toFixed(2);
  }

  function updatePrice() {
    const item = document.getElementById('item').value;
    const quantity = parseInt(document.getElementById('quantity').value) || 1;

    if (!item || !prices[item]) return;

    const baseSubtotal = prices[item] * quantity;
    const tax = baseSubtotal * taxRate;
    const subtotal = baseSubtotal + tax;

    setTotals(subtotal, tax);
  }

  function resetForm() {
    document.getElementById('orderForm').reset();
    document.getElementById('subtotal').textContent = "0.00";
    document.getElementById('tax').textContent = "0.00";
    document.getElementById('delivery').textContent = "0.00";
    document.getElementById('total').textContent = "0.00";
    document.getElementById('subtotalInput').value = "";
    document.getElementById('taxInput').value = "";
    document.getElementById('totalInput').value = "";
    toggleGcashForm();
    document.getElementById('imagePreview').style.display = 'none';
  }

  function toggleGcashForm() {
    const paymentMethod = document.getElementById('payment').value;
    const gcashForm = document.getElementById('gcashForm');
    const referenceInput = document.getElementById('gcash_reference');
    const receiptInput = document.getElementById('gcash_receipt');
    
    if (paymentMethod === 'Gcash') {
      gcashForm.classList.add('active');
      referenceInput.setAttribute('required', 'required');
      receiptInput.setAttribute('required', 'required');
    } else {
      gcashForm.classList.remove('active');
      referenceInput.removeAttribute('required');
      receiptInput.removeAttribute('required');
      referenceInput.value = '';
      receiptInput.value = '';
      document.getElementById('imagePreview').style.display = 'none';
    }

    var subtotalInput = document.getElementById('subtotalInput');
    var taxInput = document.getElementById('taxInput');
    if (subtotalInput && taxInput && subtotalInput.value) {
      setTotals(parseFloat(subtotalInput.value || 0), parseFloat(taxInput.value || 0));
    }
    refreshDeliverySummary();
  }

  function previewImage(input) {
    const preview = document.getElementById('imagePreview');
    const previewImg = document.getElementById('previewImg');
    
    if (input.files && input.files[0]) {
      const reader = new FileReader();
      
      reader.onload = function(e) {
        previewImg.src = e.target.result;
        preview.style.display = 'block';
      }
      
      reader.readAsDataURL(input.files[0]);
    } else {
      preview.style.display = 'none';
    }
  }

  function validateForm() {
    const paymentMethod = document.getElementById('payment').value;
    
    if (paymentMethod === 'Gcash') {
      const reference = document.getElementById('gcash_reference').value.trim();
      const receipt = document.getElementById('gcash_receipt').files.length;
      
      if (!reference) {
        alert('Please enter your Gcash reference number.');
        document.getElementById('gcash_reference').focus();
        return false;
      }
      
      if (!receipt) {
        alert('Please upload your Gcash receipt image.');
        document.getElementById('gcash_receipt').focus();
        return false;
      }
    }
    
    return true;
  }

  function formatPeso(value) {
    const number = Number(value || 0);
    return '₱ ' + number.toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
  }

  function showDeliveryStep() {
    const formStep = document.getElementById('checkoutStepForm');
    const deliveryStep = document.getElementById('checkoutStepDelivery');
    if (!formStep || !deliveryStep) return;

    const name = document.getElementById('name').value || '';
    const email = document.getElementById('email').value || '';
    const address = document.getElementById('address').value || '';
    const phone = document.getElementById('phone').value || '';

    const addressLines = [
      name,
      phone,
      address,
      email
    ].filter(Boolean);

    const addressSummary = document.getElementById('addressSummary');
    if (addressSummary) {
      addressSummary.innerHTML = addressLines.map(function(line){
        return '<div>' + line + '</div>';
      }).join('');
    }

    const billingCardOne = document.getElementById('billingCardOne');
    const billingCardTwo = document.getElementById('billingCardTwo');
    const billingCardThree = document.getElementById('billingCardThree');
    if (billingCardOne) { billingCardOne.innerHTML = addressSummary ? addressSummary.innerHTML : ''; }
    if (billingCardTwo) { billingCardTwo.innerHTML = addressSummary ? addressSummary.innerHTML : ''; }
    if (billingCardThree) { billingCardThree.innerHTML = addressSummary ? addressSummary.innerHTML : ''; }

    const subtotal = parseFloat(document.getElementById('subtotalInput').value || 0);
    const tax = parseFloat(document.getElementById('taxInput').value || 0);
    const delivery = getDeliveryFee();
    const total = subtotal + delivery;
    const itemCount = parseInt(document.getElementById('quantity').value || 0, 10);

    const summaryItems = document.getElementById('summaryItems');
    if (summaryItems) {
      summaryItems.textContent = itemCount + ' item(s) - ' + formatPeso(total || subtotal);
    }

    const summarySubtotal = document.getElementById('summarySubtotal');
    if (summarySubtotal) summarySubtotal.textContent = formatPeso(subtotal);

    const summaryTax = document.getElementById('summaryTax');
    if (summaryTax) summaryTax.textContent = formatPeso(tax);

    const summaryDelivery = document.getElementById('summaryDelivery');
    if (summaryDelivery) summaryDelivery.textContent = formatPeso(delivery);

    const summaryTotal = document.getElementById('summaryTotal');
    if (summaryTotal) summaryTotal.textContent = formatPeso(total);

    formStep.style.display = 'none';
    deliveryStep.style.display = 'block';
  }

  function showFormStep() {
    const formStep = document.getElementById('checkoutStepForm');
    const deliveryStep = document.getElementById('checkoutStepDelivery');
    if (!formStep || !deliveryStep) return;
    formStep.style.display = 'block';
    deliveryStep.style.display = 'none';
  }

  // Handle query params
  document.addEventListener("DOMContentLoaded", function () {
    const urlParams = new URLSearchParams(window.location.search);

    // 👉 Multiple items
    if (urlParams.has("items")) {
      const items = JSON.parse(decodeURIComponent(urlParams.get("items")));
      const totalQuantity = items.reduce((sum, i) => sum + i.quantity, 0);

      // Compute totals
      const baseSubtotal = items.reduce((sum, i) => {
        const cleanPrice = parseFloat(i.price.replace(/[₱,]/g, ""));
        return sum + (cleanPrice * i.quantity);
      }, 0);

      const tax = baseSubtotal * taxRate;
      const subtotal = baseSubtotal + tax;
      const total = subtotal + getDeliveryFee();

      // ✅ Show summary of all items in the Item field
      const summary = items.map(i => `${i.name} (x${i.quantity})`).join(", ");
      document.getElementById("item").value = summary;
      document.getElementById("quantity").value = totalQuantity;
      document.getElementById("items").value = JSON.stringify(items);

      // Totals
      setTotals(subtotal, tax);

    } else {
      // 👉 Single item
      const item = urlParams.get("item");
      const price = urlParams.get("price");
      const quantity = urlParams.get("quantity");

      if (item) {
        document.getElementById("item").value = item;

        if (price) {
          prices[item] = parseFloat(price.replace(/[₱,]/g, ""));
        }

        if (quantity) {
          document.getElementById("quantity").value = quantity;
        }

        updatePrice();
      }
    }
    
    // Initialize payment method form visibility
    toggleGcashForm();

    var continueBtn = document.getElementById('continueCheckout');
    if (continueBtn) {
      continueBtn.addEventListener('click', function(){
        var valid = true;
        try {
          valid = typeof validateForm === 'function' ? validateForm() : true;
        } catch(_) {}
        if (!valid) return;
        showDeliveryStep();
      });
    }

    var editBtn = document.getElementById('editAddress');
    if (editBtn) {
      editBtn.addEventListener('click', showFormStep);
    }

    var backBtn = document.getElementById('backToForm');
    if (backBtn) {
      backBtn.addEventListener('click', showFormStep);
    }

  });
  // SweetAlert notification on submit; does not alter validation flow
  (function(){
    var form = document.getElementById('orderForm');
    if (!form) return;
    form.addEventListener('submit', function(e){
      // Respect existing validation even for Enter-key submits
      var valid = true;
      try {
        if (typeof validateForm === 'function') {
          valid = validateForm();
        }
      } catch(_) {}
      if (!valid) { e.preventDefault(); return; }

      // Note: For regular form submission, preventing default stops the submission.
      // But if we want to show alert AND submit, we must handle it.
      // Since the original code submitted immediately after checking valid, 
      // but the SweetAlert part was added below it in the original file...
      // Wait, in the original file:
      /*
      e.preventDefault();
      if (window.Swal ...) { ... } 
      form.submit();
      */
      // So it prevented default, showed alert, then submitted.
      // But `form.submit()` bypasses the onsubmit handler, so no infinite loop.
      
      e.preventDefault();
      if (window.Swal && typeof Swal.fire === 'function') {
        try {
          Swal.fire({
            toast: true,
            position: 'top-end',
            icon: 'success',
            title: 'Continuing to payment…',
            showConfirmButton: false,
            timer: 1200,
            timerProgressBar: true
          });
        } catch(_) {}
      } else {
        try { console.log('Submitting order…'); } catch(_) {}
      }
      form.submit();
    });
  })();
</script>

</body>
</html>
