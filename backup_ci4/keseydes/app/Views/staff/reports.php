<?= $this->extend('staff/layout') ?>

<?= $this->section('title') ?>Sales Report<?= $this->endSection() ?>

<?= $this->section('styles') ?>
:root{--border:#e5e7eb}
.page-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:12px}
.page-title{font-size:20px;font-weight:600}
.filter-container{display:flex;align-items:center;gap:16px;margin-bottom:16px}
.filter-form{display:flex;align-items:center;gap:12px}
.filter-group{display:flex;flex-direction:row;gap:16px}
.filter-group > div{display:flex;align-items:center;gap:8px}
.filter-group label{font-size:12px;color:#6c7a90;display:inline-block;margin:0}
.period-label{font-weight:600;color:#374151;margin-right:12px}
.filter-group input{padding:8px 10px;border:1px solid var(--border);border-radius:6px}
.filter-search{margin-left:auto}
.btn{padding:8px 12px;border-radius:6px;border:1px solid var(--border);cursor:pointer}
.btn-primary{background:var(--primary-color);color:#fff;border-color:var(--primary-color)}
.tabs{margin-bottom:20px;background:#f0f4f8;padding:12px;border-radius:8px;box-shadow:0 2px 4px rgba(0,0,0,0.1)}
.tabs a{padding:10px 20px;font-weight:600;border-radius:6px;margin-right:10px;text-decoration:none;color:#4a5568;transition:all .3s ease}
.tabs a.active{color:#fff;background:var(--primary-color)}
.table-card{background:#fff;border:1px solid var(--border);border-radius:12px;box-shadow:0 8px 24px rgba(0,0,0,.05)}
.table-container{overflow:auto}
table{width:100%;border-collapse:collapse;border:2px solid var(--border);background:#fff}
th,td{padding:12px 16px;border:1px solid var(--border);text-align:left}
thead th{background:#f9fafb}
.data-rows thead th{border-bottom:2px solid var(--border)}
.data-rows tbody tr:nth-child(even){background:#fafafa}
.data-rows tbody tr:hover{background:#f1f5f9}
.data-rows td{vertical-align:middle}
.muted{color:#6b7280;font-size:12px}
.status{display:inline-block;padding:6px 10px;border-radius:999px;font-size:12px;border:1px solid #c7d2fe}
.status-delivered{background:#ecfdf5;color:#065f46;border-color:#a7f3d0}
/* Simple table tools */
.table-tools{display:flex;justify-content:flex-end;align-items:center;padding:10px}
.table-search{padding:8px 10px;border:2px solid #333;border-radius:6px;min-width:220px;background:#fff}
.table-search:focus{outline:none;border-color:var(--primary-color);box-shadow:0 0 0 2px rgba(113,36,36,0.15)}
.table-footer{display:flex;justify-content:space-between;align-items:center;padding:10px}
.pagination{display:flex;gap:6px;align-items:center}
.pagination button{padding:6px 10px;border:1px solid var(--border);border-radius:6px;background:#fff;cursor:pointer}
.pagination button.active{background:var(--primary-color);color:#fff;border-color:var(--primary-color)}
.pagination button:disabled{opacity:.5;cursor:not-allowed}
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="page-header">
  <h1 class="page-title">Sales Report</h1>
</div>

<?php 
  $start = $_GET['start_date'] ?? '';
  $end = $_GET['end_date'] ?? '';
  $label = ($start && $end) ? 'Custom Period' : 'Daily Sales';
  $tab = $_GET['tab'] ?? 'sales';
  if (!in_array($tab, ['sales','transactions'], true)) { $tab = 'sales'; }
?>

<div class="tabs">
  <a class="<?= ($tab==='sales')?'active':'' ?>" href="/staff/reports?tab=sales<?= $start?('&start_date='.urlencode($start)):'' ?><?= $end?('&end_date='.urlencode($end)):'' ?>">Sales History</a>
  <a class="<?= ($tab==='transactions')?'active':'' ?>" href="/staff/reports?tab=transactions<?= $start?('&start_date='.urlencode($start)):'' ?><?= $end?('&end_date='.urlencode($end)):'' ?>">Transaction History</a>
</div>

<div class="filter-container">
  <span class="period-label"><?= $label ?></span>
  <form class="filter-form" method="get" action="/staff/reports">
    <div class="filter-group">
      <div>
        <label for="start_date">Start Date</label>
        <input type="date" id="start_date" name="start_date" value="<?= esc($start) ?>">
      </div>
      <div>
        <label for="end_date">End Date</label>
        <input type="date" id="end_date" name="end_date" value="<?= esc($end) ?>">
      </div>
      <input type="hidden" name="tab" value="<?= esc($tab) ?>">
    </div>
    <button type="submit" class="btn btn-primary"><i class="fas fa-filter"></i> Apply</button>
  </form>
  <div class="filter-search">
    <input type="text" id="globalSearch" class="table-search" placeholder="Search...">
  </div>
</div>

<?php if ($tab === 'sales'): ?>
<div class="table-card">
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
        <?php if (!empty($sales)): ?>
          <?php foreach ($sales as $row): ?>
            <tr>
              <td><?= esc($row['name']) ?></td>
              <td>₱<?= number_format((float)($row['price'] ?? 0), 2) ?></td>
              <td><?= (int)($row['units_sold'] ?? 0) ?></td>
              <td>₱<?= number_format((float)($row['total_sales'] ?? 0), 2) ?></td>
            </tr>
          <?php endforeach; ?>
          <tr class="summary-row" style="font-weight:bold; background:#f0f4f8; border-top:2px solid var(--border)">
            <td colspan="2">Grand Total</td>
            <td><?= (int)($grandUnits ?? 0) ?> units</td>
            <td>₱<?= number_format((float)($grandTotal ?? 0), 2) ?></td>
          </tr>
        <?php else: ?>
          <tr><td colspan="4">No sales data available for the selected period.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
  <div class="table-footer">
    <span class="muted" id="salesInfo"></span>
    <div class="pagination" id="salesPagination"></div>
  </div>
</div>
<?php elseif ($tab === 'transactions'): ?>
<div class="table-card" style="margin-top:0">
  <div class="table-header" style="display:flex;align-items:center;justify-content:space-between;margin-bottom:8px;padding:12px 4px">
    <h3 class="page-title" style="font-size:16px">Transaction History (Delivered Orders)</h3>
    <span class="muted">Showing <?= isset($deliveredOrders) ? count($deliveredOrders) : 0 ?> order(s)</span>
  </div>
  <div class="table-container">
    <table id="transactionsTable" class="table">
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
        <?php if (!empty($deliveredOrders)): ?>
          <?php foreach ($deliveredOrders as $o): ?>
            <tr>
              <td><?= $o['id'] ?></td>
              <td><?= esc($o['name']) ?></td>
              <td><?= esc($o['email']) ?></td>
              <td><?= esc($o['phone']) ?></td>
              <td><?= esc($o['item']) ?></td>
              <td><?= (int)($o['quantity'] ?? 0) ?></td>
              <td>₱<?= number_format((float)($o['total'] ?? 0), 2) ?></td>
              <td><span class="status status-delivered">DELIVERED</span></td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr><td colspan="8">No delivered orders for the selected period.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
  <div class="table-footer">
    <span class="muted" id="txInfo"></span>
    <div class="pagination" id="txPagination"></div>
  </div>
</div>
<?php endif; ?>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
(function(){
  function initSimpleTable(cfg){
    var table = document.querySelector(cfg.table);
    if(!table){ return; }
    var tbody = table.querySelector('tbody');
    var allRows = Array.prototype.slice.call(tbody.querySelectorAll('tr'));
    var summaryRows = allRows.filter(function(r){ return r.classList.contains('summary-row'); });
    var dataRows = allRows.filter(function(r){ return !r.classList.contains('summary-row'); });
    var searchInput = document.querySelector(cfg.search);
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
      // Clear body
      while(tbody.firstChild){ tbody.removeChild(tbody.firstChild); }
      // Page slice
      var total = filtered.length;
      var totalPages = Math.max(1, Math.ceil(total / pageSize));
      if(currentPage > totalPages) currentPage = totalPages;
      var start = (currentPage - 1) * pageSize;
      var end = start + pageSize;
      var pageRows = filtered.slice(start, end);
      // Append page rows
      pageRows.forEach(function(r){ tbody.appendChild(r); });
      // Append summary rows at end (if any)
      summaryRows.forEach(function(r){ tbody.appendChild(r); });
      // Info text
      if(info){
        var showingStart = total === 0 ? 0 : (start + 1);
        var showingEnd = Math.min(end, total);
        info.textContent = 'Showing ' + showingStart + ' to ' + showingEnd + ' of ' + total + ' entries';
      }
      // Pagination controls
      if(pagination){
        while(pagination.firstChild){ pagination.removeChild(pagination.firstChild); }
        var prev = document.createElement('button');
        prev.textContent = 'Prev';
        prev.disabled = currentPage === 1;
        prev.onclick = function(){ if(currentPage>1){ currentPage--; render(); } };
        pagination.appendChild(prev);
        // Simple numbered pages (limit to first 10, starting at 1)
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
    initSimpleTable({ table:'#salesTable', search:'#globalSearch', pagination:'#salesPagination', info:'#salesInfo' });
    initSimpleTable({ table:'#transactionsTable', search:'#globalSearch', pagination:'#txPagination', info:'#txInfo' });
  }

  if (document.readyState === 'loading'){
    document.addEventListener('DOMContentLoaded', boot);
  } else { boot(); }
})();
<?= $this->endSection() ?>