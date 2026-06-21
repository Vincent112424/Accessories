@extends('staff.layout')

@section('title', 'Walk-in Sales')

@section('styles')
<style>
.pos-grid{display:grid;grid-template-columns:1.2fr .8fr;gap:20px}
.pos-card{background:#0f172a;border:1px solid #1f2937;border-radius:14px;box-shadow:0 16px 36px rgba(2,6,23,.5);padding:16px}
.pos-header{display:flex;justify-content:space-between;align-items:center;margin-bottom:12px}
.pos-title{font-size:20px;font-weight:700;color:#f8fafc}
.pos-search{display:flex;gap:10px;align-items:center}
.pos-search input{padding:8px 12px;border-radius:8px;border:1px solid #1f2937;background:#0b1120;color:#e5e7eb;min-width:260px}
.pos-search input:focus{outline:none;border-color:#22d3ee;box-shadow:0 0 0 2px rgba(34,211,238,.2)}
.pos-table{width:100%;border-collapse:collapse;background:#0b1120;border-radius:10px;overflow:hidden}
.pos-table th,.pos-table td{padding:10px 12px;border-bottom:1px solid #1f2937;text-align:left}
.pos-table th{font-size:12px;text-transform:uppercase;letter-spacing:.6px;color:#94a3b8;background:#0b1120}
.pos-table td{color:#e5e7eb}
.pos-table tr:last-child td{border-bottom:none}
.pos-table .btn-add{background:#22c55e;border:none;color:#fff;padding:6px 10px;border-radius:8px;cursor:pointer;font-size:12px}
.pos-table .btn-add:disabled{background:#334155;cursor:not-allowed}
.cart-table .qty-controls{display:flex;gap:6px;align-items:center}
.cart-table button{background:#1e293b;border:1px solid #334155;color:#e2e8f0;border-radius:6px;padding:4px 8px;cursor:pointer}
.cart-table button:disabled{opacity:.6;cursor:not-allowed}
.cart-table .qty-value{min-width:22px;text-align:center}
.cart-summary{display:flex;justify-content:space-between;align-items:center;margin-top:12px;padding-top:12px;border-top:1px solid #1f2937}
.cart-total{font-size:20px;font-weight:700;color:#22d3ee}
.payment-panel{display:flex;flex-direction:column;gap:12px}
.payment-row{display:flex;justify-content:space-between;gap:10px;align-items:center}
.payment-row label{color:#cbd5f5;font-size:14px}
.payment-row input,.payment-row select{flex:1;background:#0b1120;border:1px solid #1f2937;color:#e5e7eb;padding:8px 10px;border-radius:8px}
.payment-actions{display:flex;gap:10px}
.btn-primary{background:#a855f7;color:#fff;border:none;border-radius:8px;padding:10px 14px;cursor:pointer}
.btn-secondary{background:#1e293b;color:#e2e8f0;border:1px solid #334155;border-radius:8px;padding:10px 14px;cursor:pointer}
.btn-primary:disabled{opacity:.6;cursor:not-allowed}
.receipt-panel{margin-top:16px;border:1px dashed #334155;border-radius:12px;padding:12px;background:#0b1120}
.receipt-header{display:flex;justify-content:space-between;align-items:center;margin-bottom:10px}
.receipt-header h3{margin:0;color:#f8fafc}
.receipt-body{font-size:13px;color:#cbd5f5}
.receipt-body table{width:100%;border-collapse:collapse;margin-top:8px}
.receipt-body th,.receipt-body td{border-bottom:1px solid #1f2937;padding:6px 8px;text-align:left}
.receipt-body th{font-size:12px;text-transform:uppercase;color:#94a3b8}
.receipt-footer{display:flex;justify-content:space-between;margin-top:10px;font-weight:600}
.badge-stock{padding:2px 8px;border-radius:999px;font-size:12px;background:rgba(34,211,238,.12);color:#67e8f9}
.badge-out{background:rgba(248,113,113,.2);color:#fecaca}
@media (max-width: 1100px){.pos-grid{grid-template-columns:1fr}.pos-search input{min-width:180px}}
</style>
@endsection

@section('content')
<div class="pos-header">
  <div class="pos-title">Walk-in Customer Sales</div>
  <div class="pos-search">
    <input type="text" id="productSearch" placeholder="Search product name or category">
  </div>
</div>

<div class="pos-grid">
  <div class="pos-card">
    <div class="pos-header">
      <div class="pos-title" style="font-size:16px">Products</div>
    </div>
    <table class="pos-table" id="productTable">
      <thead>
        <tr>
          <th>Name</th>
          <th>Category</th>
          <th>Price</th>
          <th>Stock</th>
          <th></th>
        </tr>
      </thead>
      <tbody>
        @foreach ($products as $product)
        <tr data-name="{{ strtolower($product->name) }}" data-category="{{ strtolower($product->category ?? '') }}">
          <td>{{ $product->name }}</td>
          <td>{{ $product->category ?? 'N/A' }}</td>
          <td>₱{{ number_format($product->price, 2) }}</td>
          <td>
            @if((int)$product->stock > 0)
              <span class="badge-stock">{{ (int)$product->stock }} in stock</span>
            @else
              <span class="badge-stock badge-out">Out of stock</span>
            @endif
          </td>
          <td>
            <button class="btn-add" data-product-id="{{ $product->id }}" data-product-name="{{ $product->name }}" data-product-price="{{ $product->price }}" data-product-stock="{{ (int)$product->stock }}" @if((int)$product->stock <= 0) disabled @endif>Add</button>
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>

  <div class="pos-card">
    <div class="pos-header">
      <div class="pos-title" style="font-size:16px">Cart</div>
    </div>
    <table class="pos-table cart-table" id="cartTable">
      <thead>
        <tr>
          <th>Product</th>
          <th>Qty</th>
          <th>Price</th>
          <th>Subtotal</th>
          <th></th>
        </tr>
      </thead>
      <tbody>
        <tr class="empty-row"><td colspan="5" style="text-align:center;color:#94a3b8">No items yet</td></tr>
      </tbody>
    </table>

    <div class="cart-summary">
      <div>Total</div>
      <div class="cart-total" id="cartTotal">₱0.00</div>
    </div>

    <div class="payment-panel">
      <div class="payment-row">
        <label for="paymentMethod">Payment</label>
        <select id="paymentMethod">
          <option value="Cash">Cash</option>
          <option value="GCash">GCash</option>
          <option value="Card">Card</option>
        </select>
      </div>
      <div class="payment-row">
        <label for="paymentAmount">Amount</label>
        <input type="number" id="paymentAmount" min="0" step="0.01" placeholder="0.00">
      </div>
      <div class="payment-row">
        <label>Change</label>
        <input type="text" id="paymentChange" readonly value="₱0.00">
      </div>
      <div class="payment-actions">
        <button class="btn-secondary" id="clearCartBtn" type="button">Clear Cart</button>
        <button class="btn-primary" id="checkoutBtn" type="button" disabled>Complete Sale</button>
      </div>
    </div>

    <div class="receipt-panel" id="receiptPanel" style="display:none">
      <div class="receipt-header">
        <h3>Receipt</h3>
        <button class="btn-secondary" type="button" id="printReceiptBtn">Print</button>
      </div>
      <div class="receipt-body" id="receiptBody"></div>
    </div>
  </div>
</div>
@endsection

@section('scripts')
@php
  $walkInProducts = $products->map(function ($p) {
      return [
          'id' => $p->id,
          'name' => $p->name,
          'price' => (float) $p->price,
          'stock' => (int) $p->stock,
      ];
  })->values();
@endphp
<script>
(function(){
  var products = @json($walkInProducts);

  var cart = {};
  var formatter = new Intl.NumberFormat('en-PH', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

  var cartTableBody = document.querySelector('#cartTable tbody');
  var cartTotalEl = document.getElementById('cartTotal');
  var paymentAmountEl = document.getElementById('paymentAmount');
  var paymentChangeEl = document.getElementById('paymentChange');
  var checkoutBtn = document.getElementById('checkoutBtn');
  var receiptPanel = document.getElementById('receiptPanel');
  var receiptBody = document.getElementById('receiptBody');
  var productSearch = document.getElementById('productSearch');

  function formatMoney(value){
    return '₱' + formatter.format(value || 0);
  }

  function refreshCart(){
    var rows = '';
    var total = 0;
    var items = Object.values(cart);

    if (items.length === 0) {
      rows = '<tr class="empty-row"><td colspan="5" style="text-align:center;color:#94a3b8">No items yet</td></tr>';
    } else {
      items.forEach(function(item){
        var subtotal = item.price * item.quantity;
        total += subtotal;
        rows += '<tr>'
          + '<td>' + item.name + '</td>'
          + '<td>'
            + '<div class="qty-controls">'
              + '<button type="button" data-action="decrease" data-id="' + item.id + '">-</button>'
              + '<span class="qty-value">' + item.quantity + '</span>'
              + '<button type="button" data-action="increase" data-id="' + item.id + '" ' + (item.quantity >= item.stock ? 'disabled' : '') + '>+</button>'
            + '</div>'
          + '</td>'
          + '<td>' + formatMoney(item.price) + '</td>'
          + '<td>' + formatMoney(subtotal) + '</td>'
          + '<td><button type="button" data-action="remove" data-id="' + item.id + '">x</button></td>'
        + '</tr>';
      });
    }

    cartTableBody.innerHTML = rows;
    cartTotalEl.textContent = formatMoney(total);
    updateChange();
    checkoutBtn.disabled = total <= 0;
  }

  function updateChange(){
    var total = getCartTotal();
    var payment = parseFloat(paymentAmountEl.value || 0);
    var change = payment - total;
    if (change < 0) { change = 0; }
    paymentChangeEl.value = formatMoney(change);
    checkoutBtn.disabled = total <= 0 || payment < total;
  }

  function getCartTotal(){
    return Object.values(cart).reduce(function(sum, item){
      return sum + (item.price * item.quantity);
    }, 0);
  }

  function addToCart(productId){
    var product = products.find(function(p){ return p.id === productId; });
    if (!product) { return; }
    var current = cart[productId];
    if (!current) {
      cart[productId] = { id: productId, name: product.name, price: product.price, stock: product.stock, quantity: 1 };
    } else if (current.quantity < current.stock) {
      current.quantity += 1;
    }
    refreshCart();
  }

  document.getElementById('productTable').addEventListener('click', function(e){
    var btn = e.target.closest('.btn-add');
    if (!btn) { return; }
    var productId = parseInt(btn.getAttribute('data-product-id'));
    addToCart(productId);
  });

  cartTableBody.addEventListener('click', function(e){
    var btn = e.target.closest('button');
    if (!btn) { return; }
    var action = btn.getAttribute('data-action');
    var productId = parseInt(btn.getAttribute('data-id'));
    if (!cart[productId]) { return; }
    if (action === 'increase' && cart[productId].quantity < cart[productId].stock) {
      cart[productId].quantity += 1;
    }
    if (action === 'decrease') {
      cart[productId].quantity -= 1;
      if (cart[productId].quantity <= 0) { delete cart[productId]; }
    }
    if (action === 'remove') {
      delete cart[productId];
    }
    refreshCart();
  });

  paymentAmountEl.addEventListener('input', updateChange);

  document.getElementById('clearCartBtn').addEventListener('click', function(){
    cart = {};
    paymentAmountEl.value = '';
    receiptPanel.style.display = 'none';
    refreshCart();
  });

  productSearch.addEventListener('input', function(){
    var query = productSearch.value.toLowerCase().trim();
    var rows = document.querySelectorAll('#productTable tbody tr');
    rows.forEach(function(row){
      var name = row.getAttribute('data-name') || '';
      var category = row.getAttribute('data-category') || '';
      var match = name.indexOf(query) !== -1 || category.indexOf(query) !== -1;
      row.style.display = match ? '' : 'none';
    });
  });

  document.getElementById('checkoutBtn').addEventListener('click', function(){
    var total = getCartTotal();
    var paymentAmount = parseFloat(paymentAmountEl.value || 0);
    if (total <= 0) { return; }
    if (paymentAmount < total) {
      alert('Payment amount is insufficient.');
      return;
    }

    var payload = {
      items: Object.values(cart).map(function(item){
        return { product_id: item.id, quantity: item.quantity };
      }),
      payment_method: document.getElementById('paymentMethod').value,
      payment_amount: paymentAmount
    };

    fetch('{{ route('staff.walkin.checkout') }}', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
      },
      body: JSON.stringify(payload)
    })
    .then(function(res){ return res.json().then(function(data){ return { ok: res.ok, data: data }; }); })
    .then(function(result){
      if (!result.ok || !result.data.success) {
        alert(result.data.message || 'Unable to complete the sale.');
        return;
      }

      renderReceipt(result.data);
      cart = {};
      paymentAmountEl.value = '';
      refreshCart();
    })
    .catch(function(){ alert('Failed to complete the sale.'); });
  });

  function renderReceipt(data){
    var transaction = data.transaction;
    var items = data.items || [];
    var html = '';
    html += '<div><strong>Transaction:</strong> ' + transaction.code + '</div>';
    html += '<div><strong>Date:</strong> ' + transaction.created_at + '</div>';
    html += '<div><strong>Payment:</strong> ' + transaction.payment_method + '</div>';
    html += '<table>';
    html += '<thead><tr><th>Product</th><th>Qty</th><th>Price</th><th>Total</th></tr></thead><tbody>';
    items.forEach(function(item){
      html += '<tr>'
        + '<td>' + item.product + '</td>'
        + '<td>' + item.quantity + '</td>'
        + '<td>' + formatMoney(item.unit_price) + '</td>'
        + '<td>' + formatMoney(item.total_price) + '</td>'
        + '</tr>';
    });
    html += '</tbody></table>';
    html += '<div class="receipt-footer"><span>Total</span><span>' + formatMoney(transaction.total) + '</span></div>';
    html += '<div class="receipt-footer"><span>Payment</span><span>' + formatMoney(transaction.payment_amount) + '</span></div>';
    html += '<div class="receipt-footer"><span>Change</span><span>' + formatMoney(transaction.change_amount) + '</span></div>';

    receiptBody.innerHTML = html;
    receiptPanel.style.display = 'block';
  }

  document.getElementById('printReceiptBtn').addEventListener('click', function(){
    var printContents = receiptBody.innerHTML;
    var win = window.open('', '', 'width=720,height=900');
    if (!win) { return; }
    win.document.write('<html><head><title>Receipt</title>');
    win.document.write('<style>body{font-family:Arial,sans-serif;padding:20px}table{width:100%;border-collapse:collapse;margin-top:10px}th,td{border-bottom:1px solid #ddd;padding:6px;text-align:left}th{text-transform:uppercase;font-size:12px;color:#666}h2{margin:0 0 10px}</style>');
    win.document.write('</head><body>');
    win.document.write('<h2>Walk-in Receipt</h2>');
    win.document.write(printContents);
    win.document.write('</body></html>');
    win.document.close();
    win.focus();
    win.print();
  });

  refreshCart();
})();
</script>
@endsection
