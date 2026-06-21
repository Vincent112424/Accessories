@extends('admin.layout')

@section('title', 'Sales Report')

@section('styles')
<style>
.content{padding:24px}
.page-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:16px}
.page-title{font-size:20px;font-weight:600;color:#f9fafb}
.filter-container{display:flex;align-items:center;gap:16px;margin-bottom:16px}
.filter-form{display:flex;align-items:flex-end;gap:12px}
.filter-group{display:flex;flex-direction:column;gap:6px}
.filter-group label{font-size:12px;color:#94a3b8}
.filter-search{margin-left:auto}
.period-quick{display:flex;gap:8px;flex-wrap:wrap}
.period-quick .chip{padding:7px 12px;border:1px solid #334155;border-radius:999px;background:#0f172a;color:#cbd5e1;text-decoration:none;font-size:12px}
.period-quick .chip.active{background:#a855f7;color:#fff;border-color:#a855f7}
.table-card{background:#1e293b;border:1px solid #334155;border-radius:12px;box-shadow:0 8px 24px rgba(2,6,23,.35)}
.table-container{overflow:auto}
.table{width:100%;border-collapse:collapse;border:1px solid #334155;background:#0f172a}
.table th,.table td{padding:12px 16px;border:1px solid #334155;text-align:left;color:#e5e7eb}
.table thead th{background:#111827;color:#f9fafb}
.table tbody tr:hover{background:#1f2937}
.badge{display:inline-block;padding:6px 10px;border-radius:999px;font-size:12px;background:rgba(79,70,229,.15);color:#c7d2fe;border:1px solid rgba(99,102,241,.35)}
/* Search + pagination like staff */
.table-search{padding:8px 10px;border:2px solid #475569;border-radius:6px;min-width:220px;background:#0f172a;color:#f9fafb}
.table-search:focus{outline:none;border-color:var(--primary-color);box-shadow:0 0 0 2px rgba(168,85,247,0.3)}
.table-footer{display:flex;justify-content:space-between;align-items:center;padding:10px;background:#0f172a;border-top:1px solid #334155}
.pagination{display:flex;gap:6px;align-items:center}
.pagination button{padding:6px 10px;border:1px solid #334155;border-radius:6px;background:#1e293b;cursor:pointer;color:#e5e7eb}
.pagination button.active{background:var(--primary-color);color:#fff;border-color:var(--primary-color)}
.pagination button:disabled{opacity:.5;cursor:not-allowed}
/* Cancelled status badge styling */
.status-cancelled{background:rgba(239,68,68,.15);color:#fecaca;border:1px solid rgba(239,68,68,.35)}
.tabs{background:#0f172a !important;border:1px solid #334155;box-shadow:0 8px 24px rgba(2,6,23,.35) !important}
.tab-link{color:#cbd5e1 !important}
.tab-link.active{color:#fff !important}
.summary-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:12px;margin:14px 0 16px}
.summary-card{background:#0f172a;border:1px solid #334155;border-radius:10px;padding:12px}
.summary-title{font-size:12px;color:#94a3b8;margin-bottom:6px}
.summary-value{font-size:20px;font-weight:700;color:#f8fafc}
.section-title{font-size:16px;font-weight:700;color:#f8fafc;padding:12px 12px 0}
.status-paid{background:rgba(34,197,94,.15);color:#bbf7d0;border:1px solid rgba(34,197,94,.35)}
.status-unpaid{background:rgba(239,68,68,.15);color:#fecaca;border:1px solid rgba(239,68,68,.35)}
</style>
@endsection

@section('content')
@php
  $start = $startDate ?? request('start_date', '');
  $end = $endDate ?? request('end_date', '');
  $currentPeriod = $period ?? request('period', 'today');
  $label = match($currentPeriod) {
    'today' => 'Today',
    'week' => 'This Week',
    'month' => 'This Month',
    default => 'Custom Period',
  };
@endphp

<!-- Tabs -->
<div class="tabs" style="margin-bottom: 20px; background: #f0f4f8; padding: 12px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
  <a class="tab-link active" href="{{ route('admin.sales', ['start_date' => $start, 'end_date' => $end]) }}" style="padding: 10px 20px; font-weight: 600; border-radius: 6px; margin-right: 10px; text-decoration: none; color: #fff; background: #a855f7; transition: all 0.3s ease;">Sales History</a>
</div>

<div class="page-header">
</div>

<!-- Filter Form -->
<div class="filter-container">
  <span class="period-label">{{ $label }}</span>
  <div class="period-quick">
    <a class="chip {{ $currentPeriod==='today' ? 'active' : '' }}" href="{{ route('admin.sales', ['period' => 'today']) }}">Today</a>
    <a class="chip {{ $currentPeriod==='week' ? 'active' : '' }}" href="{{ route('admin.sales', ['period' => 'week']) }}">This Week</a>
    <a class="chip {{ $currentPeriod==='month' ? 'active' : '' }}" href="{{ route('admin.sales', ['period' => 'month']) }}">This Month</a>
    <a class="chip {{ $currentPeriod==='custom' ? 'active' : '' }}" href="{{ route('admin.sales', ['period' => 'custom', 'start_date' => $start, 'end_date' => $end]) }}">Custom</a>
  </div>
  <form class="filter-form" method="get" action="{{ route('admin.sales') }}">
    <div class="filter-group" style="display:flex;gap:12px;flex-direction:row;align-items:flex-end">
      <div>
        <label for="start_date">Start Date</label>
        <input type="date" id="start_date" name="start_date" value="{{ $start }}">
      </div>
      <div>
        <label for="end_date">End Date</label>
        <input type="date" id="end_date" name="end_date" value="{{ $end }}">
      </div>
      <input type="hidden" name="period" value="custom">
    </div>
    <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-filter"></i> Apply</button>
  </form>
  <div class="filter-search">
    <input type="text" id="globalSearch" class="table-search" placeholder="Search...">
  </div>
</div>

<div class="summary-grid">
  <div class="summary-card">
    <div class="summary-title">Total Sales</div>
    <div class="summary-value">₱{{ number_format((float)($totalSales ?? 0), 2) }}</div>
  </div>
  <div class="summary-card">
    <div class="summary-title">Total Orders Completed</div>
    <div class="summary-value">{{ (int)($totalOrdersCompleted ?? 0) }}</div>
  </div>
  <div class="summary-card">
    <div class="summary-title">Total COD Sales</div>
    <div class="summary-value">₱{{ number_format((float)($totalCodSales ?? 0), 2) }}</div>
  </div>
  <div class="summary-card">
    <div class="summary-title">Total Online Sales</div>
    <div class="summary-value">₱{{ number_format((float)($totalOnlineSales ?? 0), 2) }}</div>
  </div>
</div>

<div class="table-card">
  <div class="section-title">Product Performance Report</div>
  <div class="table-container">
    <table id="salesTable" class="table">
      <thead>
        <tr>
          <th>Product</th>
          <th>Price</th>
          <th>Units Sold</th>
          <th>Total Sales</th>
        </tr>
      </thead>
      <tbody>
        @if (!empty($sales) && count($sales) > 0)
          @foreach ($sales as $row)
            <tr>
              <td>{{ $row['name'] }}</td>
              <td>₱{{ number_format((float)($row['price'] ?? 0), 2) }}</td>
              <td>{{ (int)($row['units_sold'] ?? 0) }}</td>
              <td>₱{{ number_format((float)($row['total_sales'] ?? 0), 2) }}</td>
            </tr>
          @endforeach
          <!-- Grand Total Row -->
          <tr class="summary-row" style="font-weight: bold; background-color: #0b1120; border-top: 2px solid #334155;">
            <td colspan="2">Grand Total</td>
            <td>{{ (int)($grandUnits ?? 0) }} units</td>
            <td>₱{{ number_format((float)($grandTotal ?? 0), 2) }}</td>
          </tr>
        @else
          <tr><td colspan="4">No sales data available for the selected period.</td></tr>
        @endif
      </tbody>
    </table>
  </div>
  <div class="table-footer">
    <span class="muted" id="salesInfo"></span>
    <div class="pagination" id="salesPagination"></div>
  </div>
</div>

<div class="table-card" style="margin-top:16px">
  <div class="section-title">Order Sales Report (Admin)</div>
  <div class="table-container">
    <table id="orderSalesTable" class="table">
      <thead>
        <tr>
          <th>Order ID</th>
          <th>Customer Name</th>
          <th>Rider Name</th>
          <th>Payment Method</th>
          <th>Payment Status</th>
          <th>Order Total Amount</th>
          <th>Order Status</th>
          <th>Date Completed</th>
        </tr>
      </thead>
      <tbody>
        @if (!empty($orderSales) && count($orderSales) > 0)
          @foreach ($orderSales as $o)
            @php
              $paymentMethodRaw = strtolower(trim((string)($o->payment_method ?? $o->payment ?? '')));
              $isCod = in_array($paymentMethodRaw, ['cod', 'cash on delivery', 'cash'], true);
              $paymentMethodLabel = $isCod ? 'COD' : 'ONLINE';
              $paymentStatusRaw = strtolower(trim((string)($o->payment_status ?? '')));
              $isPaid = in_array($paymentStatusRaw, ['paid', 'approved'], true);
            @endphp
            <tr>
              <td>#{{ $o->id }}</td>
              <td>{{ $o->name }}</td>
              <td>{{ $o->courier ?? 'N/A' }}</td>
              <td>{{ $paymentMethodLabel }}</td>
              <td><span class="badge {{ $isPaid ? 'status-paid' : 'status-unpaid' }}">{{ $isPaid ? 'Paid' : 'Unpaid' }}</span></td>
              <td>₱{{ number_format((float)($o->total_amount ?? $o->total ?? 0), 2) }}</td>
              <td><span class="badge">Completed</span></td>
              <td>{{ optional($o->updated_at)->format('M d, Y h:i A') }}</td>
            </tr>
          @endforeach
        @else
          <tr><td colspan="8">No completed paid orders for the selected period.</td></tr>
        @endif
      </tbody>
    </table>
  </div>
  <div class="table-footer">
    <span class="muted" id="orderSalesInfo"></span>
    <div class="pagination" id="orderSalesPagination"></div>
  </div>
</div>

@endsection

@section('scripts')
<script>
(function(){
  function initSimpleTable(cfg){
    var table = document.querySelector(cfg.table);
    if(!table){ return; }
    var tbody = table.querySelector('tbody');
    var allRows = Array.prototype.slice.call(tbody.querySelectorAll('tr'));
    var summaryRows = allRows.filter(function(r){ return r.classList.contains('summary-row'); });
    var dataRows = allRows.filter(function(r){ return !r.classList.contains('summary-row'); });
    var searchInput = document.querySelector('#globalSearch');
    var pagination = document.querySelector(cfg.pagination);
    var info = document.querySelector(cfg.info);
    var pageSize = 10;
    var currentPage = 1;
    var filtered = dataRows.slice();

    function applyFilter(){
      var q = (searchInput && searchInput.value || '').toLowerCase().trim();
      if(!q){ filtered = dataRows.slice(); }
      else {
        filtered = dataRows.filter(function(tr){
          return tr.textContent.toLowerCase().indexOf(q) !== -1;
        });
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
      var pageRows = filtered.slice(start, end);
      pageRows.forEach(function(r){ tbody.appendChild(r); });
      summaryRows.forEach(function(r){ tbody.appendChild(r); });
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
        var maxButtons = Math.min(totalPages, 10);
        var startPage = 1;
        for(var i=0;i<maxButtons;i++){
          var p = startPage + i;
          var btn = document.createElement('button');
          btn.textContent = String(p);
          if(p === currentPage){ btn.classList.add('active'); }
          (function(page){ btn.onclick = function(){ currentPage = page; render(); }; })(p);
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
  }

  function boot(){
    initSimpleTable({ table:'#salesTable', pagination:'#salesPagination', info:'#salesInfo' });
    initSimpleTable({ table:'#orderSalesTable', pagination:'#orderSalesPagination', info:'#orderSalesInfo' });
  }

  if (document.readyState === 'loading'){
    document.addEventListener('DOMContentLoaded', boot);
  } else { boot(); }
})();
</script>
@endsection
