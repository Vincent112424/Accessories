@extends('admin.layout')

@section('title', 'Transactions')

@section('styles')
/* Transactions Page Styles */
.table-container {
  overflow: auto;
  background: transparent;
}

.table-tools {
  display: flex;
  justify-content: flex-end;
  align-items: center;
  padding: 20px 25px;
  background: #0f172a;
  border-bottom: 1px solid #334155;
}

.table-search {
  padding: 10px 12px;
  border: 2px solid #475569;
  border-radius: 8px;
  min-width: 240px;
  background: #0f172a;
  color: #f9fafb;
  font-size: 14px;
}

.table-search:focus {
  outline: none;
  border-color: var(--primary-color);
  box-shadow: 0 0 0 3px rgba(168, 85, 247, 0.1);
}

#txTable tbody tr:hover {
  background: #1f2937 !important;
}

.status {
    display: inline-block;
    padding: 6px 14px;
    border-radius: 6px;
    font-size: 12px;
    font-weight: 500;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.status-delivered {
    background: #d1fae5;
    color: #065f46;
}

.status-topay {
    background: #fed7aa;
    color: #9a3412;
}

.status-toshipped {
    background: #dbeafe;
    color: #1e40af;
}

.status-toreceived {
    background: #fef08a;
    color: #854d0e;
}

.status-completed {
  background: #d1fae5;
  color: #065f46;
}

.table-footer {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 16px 20px;
  background: #0f172a;
  border-top: 1px solid #334155;
}

.table-footer .muted {
  color: #94a3b8;
  font-size: 14px;
}

/* Pagination styles */
.pagination {
    display: flex;
    gap: 6px;
    align-items: center;
}

.pagination button {
  padding: 8px 12px;
  border: 1px solid #334155;
  border-radius: 6px;
  background: #1e293b;
  cursor: pointer;
  color: #e5e7eb;
  font-weight: 500;
  transition: all 0.2s;
}

.pagination button:hover:not(:disabled) {
  background: #334155;
  border-color: #475569;
}

.pagination button.active {
  background: var(--primary-color);
  color: #fff;
  border-color: var(--primary-color);
}

.pagination button:disabled {
  opacity: .5;
  cursor: not-allowed;
}
@endsection

@section('content')
@php 
  $labelMap = ['toPay'=>'To Pay','toShipped'=>'To Shipped','toReceived'=>'To Received','delivered'=>'Delivered','completed'=>'Completed','ongoing'=>'Ongoing'];
  $currentLabel = $labelMap[$statusFilter] ?? ucfirst($statusFilter);
  $statusNormalizeMap = [
    'topay' => 'toPay',
    'toshipped' => 'toShipped',
    'toreceived' => 'toReceived',
    'assigned' => 'toReceived',
    'accepted' => 'toReceived',
    'arrived_pickup' => 'toReceived',
    'picked_up' => 'toReceived',
    'arrived_customer' => 'toReceived',
    'collect_payment' => 'toReceived',
    'delivered' => 'delivered',
    'completed' => 'completed',
  ];
@endphp

<div class="page-header">
  <h1 class="page-title"><i class="fas fa-exchange-alt"></i> Admin Transactions ({{ $currentLabel }})</h1>
  <div style="display:flex;gap:8px;align-items:center">
    <form method="get" action="{{ route('admin.transactions') }}" style="display:flex;gap:8px;align-items:center">
      <select name="status" class="form-control" style="width:auto">
        <option value="ongoing" {{ $statusFilter==='ongoing' ? 'selected' : '' }}>All Ongoing</option>
        <option value="toPay" {{ $statusFilter==='toPay' ? 'selected' : '' }}>To Pay</option>
        <option value="toShipped" {{ $statusFilter==='toShipped' ? 'selected' : '' }}>To Shipped</option>
        <option value="toReceived" {{ $statusFilter==='toReceived' ? 'selected' : '' }}>To Received</option>
        <option value="completed" {{ $statusFilter==='completed' ? 'selected' : '' }}>Completed</option>
      </select>
      <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-filter"></i> Apply</button>
    </form>
  </div>
</div>

@if (isset($orders) && count($orders) > 0)
  <div class="alert"><i class="fas fa-triangle-exclamation"></i> Showing {{ count($orders) }} {{ strtolower($currentLabel) }} order(s).</div>
  <div class="card">
    <div class="table-tools">
      <input type="text" id="txSearch" class="table-search" placeholder="Search...">
    </div>
    <div class="table-container">
      <table id="txTable" class="table">
        <thead>
          <tr>
            <th>ID</th>
            <th>Customer</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Item</th>
            <th>Qty</th>
            <th>Total</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($orders as $order)
            @php
              $statusRaw = strtolower(trim((string)($order->rider_status ?? $order->status ?? '')));
              $statusCanonical = $statusNormalizeMap[$statusRaw] ?? 'toPay';
              $statusClass = strtolower($statusCanonical);
            @endphp
            <tr>
              <td>{{ $order->id }}</td>
              <td>{{ $order->name }}</td>
              <td>{{ $order->email }}</td>
              <td>{{ $order->phone }}</td>
              <td>{{ $order->item }}</td>
              <td>{{ $order->quantity }}</td>
              <td>₱{{ number_format((float)$order->total, 2) }}</td>
              <td><span class="status status-{{ $statusClass }}">{{ strtoupper($labelMap[$statusCanonical] ?? $statusCanonical) }}</span></td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    <div class="table-footer" style="display:flex;justify-content:space-between;align-items:center;padding:10px">
      <span class="muted" id="txInfo"></span>
      <div class="pagination" id="txPagination" style="display:flex;gap:6px;align-items:center"></div>
    </div>
  </div>
@else
  <div class="alert alert-success"><i class="fas fa-check-circle"></i> No {{ strtolower($currentLabel) }} orders yet.</div>
  <div class="card" style="padding:16px">
    <p>No orders match the selected filter.</p>
  </div>
@endif

@endsection

@section('scripts')
<script>
(function(){
  var table = document.getElementById('txTable');
  if(!table){ return; }
  var tbody = table.querySelector('tbody');
  var allRows = Array.prototype.slice.call(tbody.querySelectorAll('tr'));
  var searchInput = document.getElementById('txSearch');
  var pagination = document.getElementById('txPagination');
  var info = document.getElementById('txInfo');
  var pageSize = 10;
  var currentPage = 1;
  var filtered = allRows.slice();

  function applyFilter(){
    var q = (searchInput && searchInput.value || '').toLowerCase().trim();
    if(!q){ filtered = allRows.slice(); }
    else {
      filtered = allRows.filter(function(tr){ return tr.textContent.toLowerCase().indexOf(q) !== -1; });
    }
    currentPage = 1;
    render();
  }

  function render(){
    while(tbody.firstChild){ tbody.removeChild(tbody.firstChild); }
    var total = filtered.length;
    var totalPages = Math.max(1, Math.ceil(total / pageSize));
    if(currentPage > totalPages) currentPage = totalPages;
    var start = (currentPage - 1) * pageSize;
    var end = start + pageSize;
    filtered.slice(start, end).forEach(function(r){ tbody.appendChild(r); });
    if(info){
      var showingStart = total === 0 ? 0 : (start + 1);
      var showingEnd = Math.min(end, total);
      info.textContent = 'Showing ' + showingStart + ' to ' + showingEnd + ' of ' + total + ' entries';
    }
    if(pagination){
      while(pagination.firstChild){ pagination.removeChild(pagination.firstChild); }
      var prev = document.createElement('button');
      prev.textContent = 'Prev';
      prev.disabled = currentPage === 1;
      prev.onclick = function(){ if(currentPage>1){ currentPage--; render(); } };
      pagination.appendChild(prev);
      var totalPagesToShow = Math.min(totalPages, 10);
      for(var i=1;i<=totalPagesToShow;i++){
        var btn = document.createElement('button');
        btn.textContent = String(i);
        if(i === currentPage){ btn.classList.add('active'); }
        (function(page){ btn.onclick = function(){ currentPage = page; render(); }; })(i);
        pagination.appendChild(btn);
      }
      var next = document.createElement('button');
      next.textContent = 'Next';
      next.disabled = currentPage === totalPages;
      next.onclick = function(){ if(currentPage<totalPages){ currentPage++; render(); } };
      pagination.appendChild(next);
    }
  }

  if(searchInput){ searchInput.addEventListener('input', applyFilter); }
  applyFilter();
})();
</script>
@endsection
