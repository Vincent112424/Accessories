<?= $this->extend('admin/layout') ?>

<?= $this->section('title') ?>Transactions<?= $this->endSection() ?>

<?= $this->section('styles') ?>
:root{--bg:#f5f7fb;--card:#fff;--text:#222;--muted:#6c7a90;--primary:#4f46e5;--danger:#ef4444;--success:#10b981;--border:#e5e7eb}
.content{padding:24px}
.alert{display:flex;align-items:center;gap:8px;padding:12px;border-radius:10px;background:#fee2e2;color:#b91c1c;margin-bottom:16px;border:1px solid #fecaca}
.alert-success{background:#dcfce7;color:#065f46;border-color:#a7f3d0}
.card{background:var(--card);border:1px solid var(--border);box-shadow:0 8px 24px rgba(0,0,0,.05);border-radius:12px}
.table-container{overflow:auto}
.table-tools{display:flex;justify-content:flex-end;align-items:center;padding:10px}
.table-search{padding:8px 10px;border:2px solid #333;border-radius:6px;min-width:220px;background:#fff}
.table-search:focus{outline:none;border-color:rgb(113, 36, 36);box-shadow:0 0 0 2px rgba(79,70,229,0.15)}
.table{width:100%;border-collapse:collapse;border:2px solid var(--border);background:#fff}
.table th,.table td{padding:12px 16px;border:1px solid var(--border)}
.table thead th{background:#f9fafb;text-align:left;color:#111827;font-weight:600}
.table tbody tr:hover{background:#f9fafb}
.status{display:inline-block;padding:6px 10px;border-radius:999px;font-size:12px}
.status-delivered{background:#ecfdf5;color:#065f46;border:1px solid #a7f3d0}
.status-topay{background:#fff7ed;color:#c2410c;border:1px solid #fed7aa}
.status-toshipped{background:#eff6ff;color:#1d4ed8;border:1px solid #bfdbfe}
.status-toreceived{background:#fef9c3;color:#854d0e;border:1px solid #fde68a}
.page-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:16px}
.page-title{font-size:20px;font-weight:600;color:var(--text)}
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php 
  $labelMap = ['toPay'=>'To Pay','toShipped'=>'To Shipped','toReceived'=>'To Received','delivered'=>'Delivered','completed'=>'Completed','ongoing'=>'Ongoing'];
  $currentLabel = $labelMap[$statusFilter] ?? ucfirst($statusFilter);
?>
<div class="page-header">
  <h1 class="page-title"><i class="fas fa-exchange-alt"></i> Admin Transactions (<?= esc($currentLabel) ?>)</h1>
  <div style="display:flex;gap:8px;align-items:center">
    <form method="get" action="/admin/transactions" style="display:flex;gap:8px;align-items:center">
      <select name="status" class="form-control" style="width:auto">
        <option value="ongoing" <?= ($statusFilter==='ongoing')?'selected':'' ?>>All Ongoing</option>
        <option value="toPay" <?= ($statusFilter==='toPay')?'selected':'' ?>>To Pay</option>
        <option value="toShipped" <?= ($statusFilter==='toShipped')?'selected':'' ?>>To Shipped</option>
        <option value="toReceived" <?= ($statusFilter==='toReceived')?'selected':'' ?>>To Received</option>
      </select>
      <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-filter"></i> Apply</button>
    </form>
    <a href="/transaction" target="_blank" class="btn btn-secondary btn-sm"><i class="fas fa-user"></i> Customer View</a>
  </div>
</div>

<?php if (isset($orders) && is_array($orders) && count($orders) > 0): ?>
  <div class="alert"><i class="fas fa-triangle-exclamation"></i> Showing <?= count($orders) ?> <?= strtolower($currentLabel) ?> order(s).</div>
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
          <?php foreach ($orders as $order): ?>
            <?php $statusKey = strtolower($order['status']); ?>
            <tr>
              <td><?= $order['id'] ?></td>
              <td><?= esc($order['name']) ?></td>
              <td><?= esc($order['email']) ?></td>
              <td><?= esc($order['phone']) ?></td>
              <td><?= esc($order['item']) ?></td>
              <td><?= esc($order['quantity']) ?></td>
              <td>₱<?= number_format((float)$order['total'], 2) ?></td>
              <td><span class="status <?= 'status-' . $statusKey ?>"><?= strtoupper($labelMap[$order['status']] ?? $order['status']) ?></span></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <div class="table-footer" style="display:flex;justify-content:space-between;align-items:center;padding:10px">
      <span class="muted" id="txInfo"></span>
      <div class="pagination" id="txPagination" style="display:flex;gap:6px;align-items:center"></div>
    </div>
  </div>
<?php else: ?>
  <div class="alert alert-success"><i class="fas fa-check-circle"></i> No <?= strtolower($currentLabel) ?> orders yet.</div>
  <div class="card" style="padding:16px">
    <p>No orders match the selected filter.</p>
  </div>
<?php endif; ?>
<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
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
<?= $this->endSection() ?>