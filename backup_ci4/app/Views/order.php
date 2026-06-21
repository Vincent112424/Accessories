<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>CompuTech Parts Order Form</title>
  <link rel="stylesheet" href="<?= base_url('order.css') ?>">
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f4f4f9;
      margin: 0;
      padding: 20px;
    }
    .order-container {
      max-width: 800px;
      margin: auto;
      background: white;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.2);
    }
    h1 {
      text-align: center;
      margin-bottom: 20px;
    }
    .form-content label {
      display: block;
      margin-top: 10px;
      font-weight: bold;
    }
    .form-content input, .form-content select {
      width: 100%;
      padding: 8px;
      margin-top: 5px;
      border: 1px solid #ccc;
      border-radius: 5px;
    }
    .price-details {
      margin-top: 20px;
      padding: 15px;
      background: #f8f9fa;
      border-radius: 8px;
      border: 1px solid #ddd;
    }
    .form-actions {
      margin-top: 20px;
      text-align: center;
    }
    .btn {
      padding: 10px 20px;
      margin: 5px;
      border: none;
      border-radius: 5px;
      cursor: pointer;
    }
    .btn-primary {
      background: #007bff;
      color: white;
    }
    .btn-secondary {
      background: #6c757d;
      color: white;
    }
    .gcash-form {
      display: none;
      margin-top: 20px;
      padding: 20px;
      background: #f0f8ff;
      border: 2px solid #0066cc;
      border-radius: 8px;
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
      color: #0066cc;
      font-size: 18px;
    }
    .gcash-note {
      background: #e6f4ff;
      border: 1px solid #99ccff;
      color: #004a99;
      padding: 10px;
      border-radius: 6px;
      margin: 10px 0 0 0;
      font-size: 14px;
    }
    .gcash-form label {
      display: block;
      margin-top: 15px;
      font-weight: bold;
      color: #333;
    }
    .gcash-form input[type="text"],
    .gcash-form input[type="file"] {
      width: 100%;
      padding: 10px;
      margin-top: 5px;
      border: 1px solid #0066cc;
      border-radius: 5px;
      font-size: 14px;
    }
    .gcash-form input[type="file"] {
      padding: 8px;
    }
    .image-preview {
      margin-top: 10px;
      max-width: 300px;
      max-height: 300px;
      border: 1px solid #ddd;
      border-radius: 5px;
      display: none;
    }
    .image-preview img {
      width: 100%;
      height: auto;
      display: block;
      border-radius: 5px;
    }
  </style>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
  <div class="order-container">
    <h1>CompuTech Parts Order Form</h1>
    <form class="form-content" id="orderForm" method="post" action="<?= base_url('/save-order') ?>" enctype="multipart/form-data">
      
      <!-- Customer Info -->
      <label for="name">Full Name</label>
      <input type="text" id="name" name="name" required>

      <label for="phone">Phone Number</label>
      <input type="text" id="phone" name="phone" required>

      <label for="email">Email Address</label>
      <input type="email" id="email" name="email" required>

      <label for="address">Delivery Address</label>
      <input type="text" id="address" name="address" required>

      <!-- Item (Read-only, filled from Buy Now) -->
      <label for="item">Item</label>
      <input type="text" id="item" name="item" readonly required>
      <input type="hidden" id="items" name="items">

      <label for="quantity">Quantity</label>
      <input type="number" id="quantity" name="quantity" min="1" value="1" onchange="updatePrice()" required>

      <!-- Payment -->
      <label for="payment">Payment Method</label>
      <select id="payment" name="payment" required onchange="toggleGcashForm()">
        <option value="" disabled selected>-- Select Payment Method --</option>
        <option value="Cash on Delivery">Cash on Delivery</option>
        <option value="Gcash">Gcash</option>
      </select>

      <!-- Gcash Payment Form -->
      <div id="gcashForm" class="gcash-form">
        <h3>📱 Gcash Payment Details</h3>
        <div class="gcash-note">
          Please send your Gcash payment to: <strong><?= isset($gcashNumber) ? esc($gcashNumber) : '09558071389' ?></strong>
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
        <p>Subtotal: ₱<span id="subtotal">0.00</span></p>
        <p>Tax (8%): ₱<span id="tax">0.00</span></p>
        <p>Delivery Fee: ₱<span id="delivery">49.00</span></p>
        <h3>Total: ₱<span id="total">0.00</span></h3>
      </div>

      <!-- Hidden fields for backend -->
      <input type="hidden" name="subtotal" id="subtotalInput">
      <input type="hidden" name="tax" id="taxInput">
      <input type="hidden" name="total" id="totalInput">

      <!-- Buttons -->
      <div class="form-actions">
        <button type="submit" class="btn btn-primary" onclick="return validateForm()">Place Order</button>
        <button type="button" class="btn btn-secondary" onclick="resetForm()">Reset Form</button>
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

  const deliveryFee = 49.00;
  const taxRate = 0.08;

  function updatePrice() {
    const item = document.getElementById('item').value;
    const quantity = parseInt(document.getElementById('quantity').value) || 1;

    if (!item || !prices[item]) return;

    const subtotal = prices[item] * quantity;
    const tax = subtotal * taxRate;
    const total = subtotal + tax + deliveryFee;

    // Display
    document.getElementById('subtotal').textContent = subtotal.toFixed(2);
    document.getElementById('tax').textContent = tax.toFixed(2);
    document.getElementById('total').textContent = total.toFixed(2);

    // Hidden fields
    document.getElementById('subtotalInput').value = subtotal.toFixed(2);
    document.getElementById('taxInput').value = tax.toFixed(2);
    document.getElementById('totalInput').value = total.toFixed(2);
  }

  function resetForm() {
    document.getElementById('orderForm').reset();
    document.getElementById('subtotal').textContent = "0.00";
    document.getElementById('tax').textContent = "0.00";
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

  // Handle query params
  document.addEventListener("DOMContentLoaded", function () {
    const urlParams = new URLSearchParams(window.location.search);

    // 👉 Multiple items
    if (urlParams.has("items")) {
      const items = JSON.parse(decodeURIComponent(urlParams.get("items")));
      const totalQuantity = items.reduce((sum, i) => sum + i.quantity, 0);

      // Compute totals
      const subtotal = items.reduce((sum, i) => {
        const cleanPrice = parseFloat(i.price.replace(/[₱,]/g, ""));
        return sum + (cleanPrice * i.quantity);
      }, 0);

      const tax = subtotal * taxRate;
      const total = subtotal + tax + deliveryFee;

      // ✅ Show summary of all items in the Item field
      const summary = items.map(i => `${i.name} (x${i.quantity})`).join(", ");
      document.getElementById("item").value = summary;
      document.getElementById("quantity").value = totalQuantity;
      document.getElementById("items").value = JSON.stringify(items);

      // Totals
      document.getElementById("subtotal").textContent = subtotal.toFixed(2);
      document.getElementById("tax").textContent = tax.toFixed(2);
      document.getElementById("total").textContent = total.toFixed(2);

      // Hidden fields
      document.getElementById("subtotalInput").value = subtotal.toFixed(2);
      document.getElementById("taxInput").value = tax.toFixed(2);
      document.getElementById("totalInput").value = total.toFixed(2);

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

      e.preventDefault();
      if (window.Swal && typeof Swal.fire === 'function') {
        try {
          Swal.fire({
            toast: true,
            position: 'top-end',
            icon: 'success',
            title: 'Order is being submitted…',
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
