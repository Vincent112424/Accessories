<?= $this->extend('admin/layout') ?>

<?= $this->section('title') ?>Sales Report<?= $this->endSection() ?>

<?= $this->section('styles') ?>
.content{padding:24px}
.page-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:16px}
.page-title{font-size:20px;font-weight:600}
.filter-container{display:flex;align-items:center;gap:16px;margin-bottom:16px}
.filter-form{display:flex;align-items:flex-end;gap:12px}
.filter-group{display:flex;flex-direction:column;gap:6px}
.filter-group label{font-size:12px;color:#6c7a90}
.filter-search{margin-left:auto}
.table-card{background:#fff;border:1px solid #e5e7eb;border-radius:12px;box-shadow:0 8px 24px rgba(0,0,0,.05)}
.table-container{overflow:auto}
.table{width:100%;border-collapse:collapse;border:2px solid #e5e7eb;background:#fff}
.table th,.table td{padding:12px 16px;border:1px solid #e5e7eb;text-align:left}
.table thead th{background:#f9fafb}
.badge{display:inline-block;padding:6px 10px;border-radius:999px;font-size:12px;background:#eef2ff;color:#3730a3;border:1px solid #c7d2fe}
/* Search + pagination like staff */
.table-search{padding:8px 10px;border:2px solid #333;border-radius:6px;min-width:220px;background:#fff}
.table-search:focus{outline:none;border-color:rgb(113, 36, 36);box-shadow:0 0 0 2px rgba(113,36,36,0.15)}
.table-footer{display:flex;justify-content:space-between;align-items:center;padding:10px}
.pagination{display:flex;gap:6px;align-items:center}
.pagination button{padding:6px 10px;border:1px solid #e5e7eb;border-radius:6px;background:#fff;cursor:pointer}
.pagination button.active{background:rgb(113, 36, 36);color:#fff;border-color:rgb(113, 36, 36)}
.pagination button:disabled{opacity:.5;cursor:not-allowed}
/* Cancelled status badge styling */
.status-cancelled{background:#fee2e2;color:#991b1b;border:1px solid #fecaca}
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php 
  $start = $_GET['start_date'] ?? '';
  $end = $_GET['end_date'] ?? '';
  $label = ($start && $end) ? 'Custom Period' : 'Daily Sales';
  $tab = $_GET['tab'] ?? 'sales';
  if (!in_array($tab, ['sales','transactions'], true)) { $tab = 'sales'; }
?>

<!-- Tabs - Moved to top -->
<div class="tabs" style="margin-bottom: 20px; background: #f0f4f8; padding: 12px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
  <a class="tab-link <?= ($tab==='sales')?'active':'' ?>" href="/admin/sales?tab=sales<?= $start?('&start_date='.urlencode($start)):'' ?><?= $end?('&end_date='.urlencode($end)):'' ?>" style="padding: 10px 20px; font-weight: 600; border-radius: 6px; margin-right: 10px; text-decoration: none; color: <?= ($tab==='sales')?'#fff':'#4a5568' ?>; background: <?= ($tab==='sales')?'rgb(113, 36, 36);':'transparent' ?>; transition: all 0.3s ease;">Sales History</a>
  <a class="tab-link <?= ($tab==='transactions')?'active':'' ?>" href="/admin/sales?tab=transactions<?= $start?('&start_date='.urlencode($start)):'' ?><?= $end?('&end_date='.urlencode($end)):'' ?>" style="padding: 10px 20px; font-weight: 600; border-radius: 6px; text-decoration: none; color: <?= ($tab==='transactions')?'#fff':'#4a5568' ?>; background: <?= ($tab==='transactions')?'rgb(113, 36, 36);':'transparent' ?>; transition: all 0.3s ease;">Cancel Order</a>
</div>

<div class="page-header">

</div>

<!-- Filter Form -->
<div class="filter-container">
  <span class="period-label"><?= $label ?></span>
  <form class="filter-form" method="get" action="/admin/sales">
    <div class="filter-group" style="display:flex;gap:12px;flex-direction:row;align-items:flex-end">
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
    <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-filter"></i> Apply</button>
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
          <!-- Grand Total Row -->
          <tr class="summary-row" style="font-weight: bold; background-color: #f0f4f8; border-top: 2px solid #e5e7eb;">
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
<!-- Cancel Order: Cancelled Only -->
<div class="table-card" style="margin-top:0">
  <div class="table-header" style="display:flex;align-items:center;justify-content:space-between;margin-bottom:8px">
    <h3 class="activity-title">Cancel Order</h3>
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
              <td><span class="status status-cancelled">CANCELLED</span></td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr><td colspan="8">No cancelled orders for the selected period.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
  <div class="table-footer">
    <span class="muted" id="txInfo"></span>
    <div class="pagination" id="txPagination"></div>
  </div>
</div>
<?php else: ?>
<!-- Delivery Transaction: All Delivered Orders -->
<div class="table-card" style="margin-top:0">
  <div class="table-header" style="display:flex;align-items:center;justify-content:space-between;margin-bottom:8px">
    <h3 class="activity-title">Delivery Transaction (All Delivered Orders)</h3>
    <span class="muted">Showing <?= isset($allDeliveredOrders) ? count($allDeliveredOrders) : 0 ?> order(s)</span>
  </div>
  <div class="table-container">
    <table id="allDeliveredTable" class="table">
      <thead>
        <tr>
          <th>ID</th>
          <th>Customer</th>
          <th>Email</th>
          <th>Phone</th>
          <th>Address</th>
          <th>Item</th>
          <th>Qty</th>
          <th>Total</th>
          <th>Date</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!empty($allDeliveredOrders)): ?>
          <?php foreach ($allDeliveredOrders as $o): ?>
            <tr>
              <td><?= $o['id'] ?></td>
              <td><?= esc($o['name']) ?></td>
              <td><?= esc($o['email']) ?></td>
              <td><?= esc($o['phone']) ?></td>
              <td><?= esc($o['address']) ?></td>
              <td><?= esc($o['item']) ?></td>
              <td><?= (int)($o['quantity'] ?? 0) ?></td>
              <td>₱<?= number_format((float)($o['total'] ?? 0), 2) ?></td>
              <td><?= date('M d, Y', strtotime($o['created_at'])) ?></td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr><td colspan="9">No delivered orders found.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
  <div class="table-footer">
    <span class="muted" id="allInfo"></span>
    <div class="pagination" id="allPagination"></div>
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
    initSimpleTable({ table:'#transactionsTable', pagination:'#txPagination', info:'#txInfo' });
    initSimpleTable({ table:'#allDeliveredTable', pagination:'#allPagination', info:'#allInfo' });
  }

  if (document.readyState === 'loading'){
    document.addEventListener('DOMContentLoaded', boot);
  } else { boot(); }
})();
<?= $this->endSection() ?>