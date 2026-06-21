@extends('admin.layout')

@section('title', 'Payment Details')

@section('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
  :root {
    --primary-color: #a855f7;
    --accent-color: #0ea5e9;
    --card-bg: #0f172a;
    --surface-1: #0b1120;
    --surface-2: #111827;
    --surface-border: #1f2937;
    --text-primary: #f8fafc;
    --text-muted: #94a3b8;
    --shadow: 0 10px 24px rgba(2,6,23,0.45);
    --border-radius: 10px;
  }
  h1 { color: var(--primary-color); margin-bottom: 20px; }
  .table-card { background: var(--card-bg); padding: 16px; border-radius: 10px; box-shadow: var(--shadow); border: 1px solid var(--surface-border); color: var(--text-primary); }
  .payments-tabs { display:flex; gap:8px; flex-wrap:wrap; margin-bottom:12px; }
  .payments-tab { padding:8px 16px; border:none; border-radius:10px; background: var(--primary-color); color:#fff; cursor:pointer; box-shadow: 0 2px 4px rgba(2,6,23,0.2); }
  .payments-tab.active { filter: brightness(0.95); font-weight:600; }
  .table-search { padding:8px 10px; border:1px solid var(--surface-border); border-radius:6px; width:220px; background: var(--surface-1); color: var(--text-primary); }
  .table-search::placeholder { color: var(--text-muted); }
  .table-container { background: var(--card-bg); border-radius: 10px; }
  .table-card table { width: 100%; border-collapse: collapse; background: var(--surface-1); color: var(--text-primary); }
  .table-card thead tr { background: #000; }
  .table-card thead th { background: #000; color: #fff; }
  .table-card th, .table-card td { padding:10px; border:1px solid rgba(148,163,184,0.35); color: var(--text-primary); }
  .table-card tbody tr:hover { background: rgba(148,163,184,0.08); }
  .payments-table { width:100%; border-collapse:collapse; background: var(--surface-1); color: var(--text-primary); }
  .payments-table thead tr { background: #000; }
  .payments-table th { background: #000; color: #fff; }
  .payments-table th, .payments-table td { padding:10px; border:1px solid rgba(148,163,184,0.35); color: var(--text-primary); }
  .payments-table tbody tr:hover { background: rgba(148,163,184,0.08); }
  .status-badge { display:inline-block; padding:4px 10px; border-radius:12px; font-size:12px; font-weight:600; line-height:1; white-space:nowrap; }
  .status-pending { background: rgba(245, 158, 11, 0.15); color: #fbbf24; border:1px solid rgba(245, 158, 11, 0.35); }
  .status-approved { background: rgba(34, 197, 94, 0.15); color: #4ade80; border:1px solid rgba(34, 197, 94, 0.35); }
  .status-cancelled { background: rgba(239, 68, 68, 0.15); color: #f87171; border:1px solid rgba(239, 68, 68, 0.35); }
  .payment-badge { display:inline-block; padding:5px 12px; border-radius:5px; font-weight:bold; font-size:12px; margin-left:10px; background: #1e293b; color: var(--primary-color); border:1px solid var(--primary-color); }
  .badge-gcash { background-color: var(--accent-color); color:#0b1120; border-color: transparent; }
  .reference-number { background: var(--surface-1); padding:6px 10px; border-radius:5px; font-family:'Courier New', monospace; font-size:13px; font-weight:bold; color: var(--accent-color); margin:5px 0; border:1px solid var(--accent-color); display:inline-block; }
  .image-modal { display:none; position:fixed; z-index:1000; left:0; top:0; width:100%; height:100%; overflow:auto; background-color: rgba(0,0,0,0.9); }
  .image-modal-content { position:relative; margin:auto; display:flex; align-items:center; justify-content:center; width:90%; max-width:900px; margin-top:50px; padding:20px; }
  .image-modal-content img { max-width:100%; max-height:80vh; height:auto; border-radius:8px; box-shadow:0 4px 20px rgba(0,0,0,0.5); }
  .close-modal { position:absolute; top:15px; right:35px; color:#f1f1f1; font-size:40px; font-weight:bold; cursor:pointer; }
  .no-payments { text-align:center; padding:40px; color: var(--text-muted); font-size:18px; }
  .pagination-controls { display:flex; gap:8px; align-items:right; justify-content:right; margin-top:10px; }
  .pagination-btn { padding:8px 12px; border:none; border-radius:8px; background: var(--surface-2); color: var(--primary-color); cursor:pointer; }
  .pagination-page { padding:8px 12px; min-width:36px; text-align:center; border-radius:8px; background:var(--primary-color); color:#fff; font-weight:600; }
  .details-modal-card { background: var(--card-bg); border-radius: 8px; padding: 16px; width: 100%; color: var(--text-primary); border: 1px solid var(--surface-border); }
  .details-modal-card h3 { margin-top: 0; color: var(--primary-color); }
  .gcash-section-title { margin:0 0 8px; color: var(--accent-color); display:flex; align-items:center; gap:6px; }
  .details-modal-card strong { color: var(--text-primary); }
  .details-modal-card .detail-value { color: var(--text-primary); }
</style>
@endsection

@section('content')
  <h1>Payment Details</h1>
  @php
    // Filter orders for Gcash only. 
    // In Laravel, $orders is a Collection of Objects.
    $gcashOrders = $orders->filter(function($o){
        return isset($o->payment) && $o->payment === 'Gcash';
    });
  @endphp

  @if($gcashOrders->isEmpty())
    <div class="no-payments">
      <i class="fas fa-credit-card" style="font-size:48px;margin-bottom:15px;color:#ccc"></i>
      <p>No GCash payments available.</p>
    </div>
  @else
    <div class="table-card">
      <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:12px">
        <h2 style="margin:0;color:var(--primary-color);font-size:18px">GCash Payments</h2>
        <input type="text" id="paymentsSearch" class="table-search" placeholder="Search...">
      </div>
      <div class="table-container">
        <div class="payments-tabs" id="paymentsTabs">
          <button class="payments-tab tab-pending active" data-filter="pending" type="button">Pending</button>
          <button class="payments-tab tab-approved" data-filter="approved" type="button">Approved</button>
          <button class="payments-tab tab-declined" data-filter="declined" type="button">Declined</button>
        </div>
        <table id="paymentsTable" class="table payments-table">
          <thead>
            <tr>
              <th style="text-align:left">ID</th>
              <th style="text-align:left">Customer</th>
              <th style="text-align:left">Email</th>
              <th style="text-align:left">Phone</th>
              <th style="text-align:right">Qty</th>
              <th style="text-align:right">Total</th>
              <th style="text-align:left">Payment</th>
              <th style="text-align:left">Status</th>
              <th style="text-align:center">Action</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($gcashOrders as $order)
              @php 
                $receiptFilename = $order->gcash_receipt ?? '';
                $receiptPath = $receiptFilename ? asset('uploads/receipts/' . $receiptFilename) : '';
                $receiptFullPath = $receiptFilename ? public_path('uploads/receipts/' . $receiptFilename) : '';
                $hasReceipt = $receiptFilename && file_exists($receiptFullPath);
                $psKey = strtolower($order->payment_status ?? 'pending');
                $psLabelMap = ['pending'=>'Pending','approved'=>'Approved','declined'=>'Declined'];
                $psBadgeClassMap = ['pending'=>'status-pending','approved'=>'status-approved','declined'=>'status-cancelled'];
              @endphp
              <tr data-payment-status="{{ $psKey }}">
                <td>{{ (int)$order->id }}</td>
                <td>{{ $order->name }}</td>
                <td>{{ $order->email }}</td>
                <td>{{ $order->phone }}</td>
                <td style="text-align:right">{{ (int)($order->quantity ?? 0) }}</td>
                <td style="text-align:right">₱{{ number_format((float)($order->total ?? 0), 2) }}</td>
                <td><span class="payment-badge badge-gcash">Gcash</span></td>
                <td><span class="status-badge {{ $psBadgeClassMap[$psKey] ?? 'status-pending' }}">{{ $psLabelMap[$psKey] ?? 'Pending' }}</span></td>
                <td style="text-align:center">
                  <button 
                    class="btn btn-primary" 
                    style="padding:6px 10px;border:none;border-radius:6px;background:var(--primary-color);color:#fff;cursor:pointer" 
                    onclick="openDetailsModal(this)"
                    data-id="{{ $order->id }}"
                    data-name="{{ $order->name }}"
                    data-email="{{ $order->email }}"
                    data-phone="{{ $order->phone }}"
                    data-item="{{ $order->item }}"
                    data-products="{{ $order->products ?? $order->items ?? $order->item }}"
                    data-location="{{ $order->location ?? $order->address ?? $order->customer_address ?? '' }}"
                    data-qty="{{ $order->quantity ?? '' }}"
                    data-total="{{ number_format((float)($order->total ?? 0), 2) }}"
                    data-payment="{{ $order->payment }}"
                    data-ref="{{ $order->gcash_reference ?? '' }}"
                    data-receipt="{{ $receiptPath }}"
                    data-has-receipt="{{ $hasReceipt ? '1' : '0' }}"
                    data-status="{{ $order->payment_status ?? 'pending' }}"
                  >View details</button>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
        <div id="paymentsPagination" class="pagination-controls"></div>
      </div>
    </div>
  @endif

  <div id="imageModal" class="image-modal">
    <span class="close-modal" onclick="closeImageModal()">&times;</span>
    <div class="image-modal-content"><img id="modalImage" src="" alt="Receipt Image"></div>
  </div>

  <div id="detailsModal" class="image-modal">
    <span class="close-modal" onclick="closeDetailsModal()">&times;</span>
    <div class="image-modal-content" style="max-width:700px">
      <div class="details-modal-card">
        <h3>Order Details</h3>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
          <div><strong>Order ID</strong><div id="d_id" class="detail-value"></div></div>
          <div><strong>Payment</strong><div id="d_payment" class="detail-value"></div></div>
          <div><strong>Customer</strong><div id="d_name" class="detail-value"></div></div>
          <div><strong>Email</strong><div id="d_email" class="detail-value"></div></div>
          <div><strong>Phone</strong><div id="d_phone" class="detail-value"></div></div>
          <div><strong>Location</strong><div id="d_location" class="detail-value"></div></div>
          <div><strong>Product names</strong><div id="d_item" class="detail-value"></div></div>
          <div><strong>Quantity</strong><div id="d_qty" class="detail-value"></div></div>
          <div><strong>Total</strong><div id="d_total" class="detail-value"></div></div>
          <div><strong>Status</strong><div id="d_status" class="detail-value"></div></div>
        </div>
        <div id="gcashSection" style="margin-top:12px;display:none">
          <h4 class="gcash-section-title"><i class="fas fa-mobile-alt"></i> Gcash Payment Details</h4>
          <div><strong>Reference Number</strong><div id="d_ref" class="reference-number" style="display:inline-block"></div></div>
          <div id="receiptContainer" style="margin-top:8px">
            <strong>Proof of Receipt</strong>
            <div>
              <div id="receiptImageContainer" style="margin-top:8px;display:none">
                <img id="d_receipt_img" src="" alt="Gcash Receipt" style="max-width:240px;height:auto;border:1px solid #eee;border-radius:6px;cursor:zoom-in" onclick="openImageModal(this.src)">
              </div>
            </div>
          </div>
        </div>
        <form id="statusForm" action="" data-action-base="{{ url('/admin/payments/update-payment-status') }}" method="post" style="margin-top:16px;display:none;gap:8px;align-items:center;flex-wrap:wrap">
          @csrf
          <input type="hidden" name="order_id" id="status_order_id" value="">
          <input type="hidden" name="payment_status" id="status_value" value="">
          <button type="button" id="btnAccept" class="btn" style="background:#22c55e;color:#0b1120;padding:6px 10px;border:none;border-radius:6px;cursor:pointer">Approve Payment</button>
          <button type="button" id="btnDecline" class="btn" style="background:#ef4444;color:#fff;padding:6px 10px;border:none;border-radius:6px;cursor:pointer">Decline Payment</button>
        </form>
      </div>
    </div>
  </div>
@endsection

@section('scripts')
<script>
  function openImageModal(imageSrc){ var modal=document.getElementById('imageModal'); var modalImg=document.getElementById('modalImage'); modalImg.src=imageSrc; modal.style.display='block'; }
  function closeImageModal(){ var modal=document.getElementById('imageModal'); modal.style.display='none'; }
  function openDetailsModal(btn){
    var id = btn.getAttribute('data-id');
    var name = btn.getAttribute('data-name');
    var email = btn.getAttribute('data-email');
    var phone = btn.getAttribute('data-phone');
    var item = btn.getAttribute('data-products') || btn.getAttribute('data-item') || '';
    var location = btn.getAttribute('data-location') || '';
    var qty = btn.getAttribute('data-qty') || '0';
    var total = btn.getAttribute('data-total') || '0.00';
    var payment = btn.getAttribute('data-payment') || '';
    var ref = btn.getAttribute('data-receipt') || btn.getAttribute('data-ref') || '';
    var receipt = btn.getAttribute('data-receipt') || '';
    var hasReceipt = btn.getAttribute('data-has-receipt') === '1';
    var status = (btn.getAttribute('data-status') || 'pending').toLowerCase();
    document.getElementById('d_id').textContent = id;
    document.getElementById('d_name').textContent = name;
    document.getElementById('d_email').textContent = email;
    document.getElementById('d_phone').textContent = phone;
    document.getElementById('d_item').textContent = item;
    document.getElementById('d_location').textContent = location;
    document.getElementById('d_qty').textContent = qty;
    document.getElementById('d_total').textContent = '₱' + total;
    document.getElementById('d_payment').textContent = payment;
    document.getElementById('d_status').textContent = status.charAt(0).toUpperCase() + status.slice(1);
    var isGCash = (payment.toLowerCase() === 'gcash');
    document.getElementById('gcashSection').style.display = isGCash ? 'block' : 'none';
    var refEl = document.getElementById('d_ref');
    if (refEl) { refEl.textContent = ref ? ref : '—'; }
    var receiptImg = document.getElementById('d_receipt_img');
    var receiptImgContainer = document.getElementById('receiptImageContainer');
    if (isGCash && hasReceipt && receipt) { receiptImg.src = receipt; receiptImgContainer.style.display = 'block'; } else { receiptImgContainer.style.display = 'none'; }
    var form = document.getElementById('statusForm'); form.style.display = isGCash ? 'flex' : 'none';
    var base = form.getAttribute('data-action-base');
    form.action = base + '/' + encodeURIComponent(id);
    document.getElementById('status_order_id').value = id;
    var btnAccept = document.getElementById('btnAccept');
    var btnDecline = document.getElementById('btnDecline');
    var isPending = status === 'pending';
    if (btnAccept) btnAccept.style.display = (isGCash && isPending) ? '' : 'none';
    if (btnDecline) btnDecline.style.display = (isGCash && isPending) ? '' : 'none';
    if (btnAccept) btnAccept.onclick = function(){
      document.getElementById('status_value').value='approved';
      // Hide buttons to prevent double submission
      btnAccept.style.display = 'none';
      if (btnDecline) btnDecline.style.display = 'none';
      form.submit();
    };
    if (btnDecline) btnDecline.onclick = function(){
      document.getElementById('status_value').value='declined';
      btnDecline.style.display = 'none';
      if (btnAccept) btnAccept.style.display = 'none';
      form.submit();
    };
    document.getElementById('detailsModal').style.display='block';
  }
  function closeDetailsModal(){ document.getElementById('detailsModal').style.display='none'; }
  (function(){
    var tabsEl = document.getElementById('paymentsTabs');
    var table = document.getElementById('paymentsTable');
    var searchEl = document.getElementById('paymentsSearch');
    if(!table) return;
    var active = tabsEl ? tabsEl.querySelector('.payments-tab.active') : null;
    var filters = { status: ((active && active.getAttribute('data-filter')) || 'pending').toLowerCase(), search: '' };
    function applyAll(){
      var rows = table.querySelectorAll('tbody tr');
      rows.forEach(function(row){
        var ps = (row.getAttribute('data-payment-status') || 'pending').toLowerCase();
        var matchesStatus = (ps === filters.status);
        var matchesSearch = true;
        if (filters.search) { var text = (row.textContent || '').toLowerCase(); matchesSearch = text.indexOf(filters.search) !== -1; }
        row.style.display = (matchesStatus && matchesSearch) ? '' : 'none';
      });
      if (window.paymentsPagination && typeof window.paymentsPagination.render === 'function') { window.paymentsPagination.render(); }
    }
    if (tabsEl) { tabsEl.addEventListener('click', function(e){ var t=e.target; if(!t.classList.contains('payments-tab')) return; filters.status=(t.getAttribute('data-filter')||filters.status).toLowerCase(); tabsEl.querySelectorAll('.payments-tab').forEach(function(btn){ btn.classList.remove('active'); }); t.classList.add('active'); applyAll(); }); }
    if (searchEl) { var handler=function(){ filters.search=(searchEl.value||'').trim().toLowerCase(); applyAll(); }; searchEl.addEventListener('input', handler); searchEl.addEventListener('change', handler); }
    applyAll(); window.paymentsFilters = filters; window.paymentsApplyFilters = applyAll;
  })();
  (function(){
    var table = document.getElementById('paymentsTable'); var container = document.getElementById('paymentsPagination'); if(!table||!container) return;
    var rowsPerPage = 10; var currentPage = 1;
    function getVisibleRows(){ var rows = Array.from(table.querySelectorAll('tbody tr')); return rows.filter(function(row){ return row.style.display !== 'none'; }); }
    function render(){
      var rows = getVisibleRows(); var total = rows.length; var totalPages = Math.max(1, Math.ceil(total / rowsPerPage)); if (currentPage > totalPages) currentPage = totalPages;
      rows.forEach(function(row, idx){ var start=(currentPage-1)*rowsPerPage; var end=start+rowsPerPage; row.style.display = (idx>=start && idx<end) ? '' : 'none'; });
      container.innerHTML=''; var prev=document.createElement('button'); prev.type='button'; prev.textContent='Prev'; prev.className='pagination-btn'; prev.disabled=(currentPage<=1); prev.onclick=function(){ if(currentPage>1){ currentPage--; render(); } };
      var pageBadge=document.createElement('span'); pageBadge.className='pagination-page'; pageBadge.textContent=String(currentPage);
      var next=document.createElement('button'); next.type='button'; next.textContent='Next'; next.className='pagination-btn'; next.disabled=(currentPage>=totalPages); next.onclick=function(){ if(currentPage<totalPages){ currentPage++; render(); } };
      container.appendChild(prev); container.appendChild(pageBadge); container.appendChild(next);
    }
    function reset(){ currentPage = 1; render(); }
    window.paymentsPagination = { render: reset };
    if (document.readyState === 'loading') { document.addEventListener('DOMContentLoaded', function(){ reset(); }); } else { reset(); }
  })();
</script>
@endsection
