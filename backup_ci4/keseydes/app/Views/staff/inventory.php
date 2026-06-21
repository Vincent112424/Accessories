<?= $this->extend('staff/layout') ?>

<?= $this->section('title') ?>Inventory<?= $this->endSection() ?>

<?= $this->section('styles') ?>
.table-card{background:#fff;border:1px solid #e5e7eb;border-radius:12px;box-shadow:0 8px 24px rgba(0,0,0,.05)}
.table-tools{display:flex;justify-content:flex-end;align-items:center;padding:10px}
.table-search{padding:8px 10px;border:2px solid #333;border-radius:6px;min-width:220px;background:#fff}
.table-search:focus{outline:none;border-color:rgb(113, 36, 36);box-shadow:0 0 0 2px rgba(113,36,36,0.15)}
table{width:100%;border-collapse:collapse;border:2px solid #e5e7eb;background:#fff}
thead{background:#f9fafb}
th,td{padding:12px 14px;text-align:left;border:1px solid #e5e7eb}
th{font-weight:600;color:#6c757d}
.table-footer{display:flex;justify-content:space-between;align-items:center;padding:10px}
.pagination{display:flex;gap:6px;align-items:center}
.pagination button{padding:6px 10px;border:1px solid #e5e7eb;border-radius:6px;background:#fff;cursor:pointer}
.pagination button.active{background:rgb(113, 36, 36);color:#fff;border-color:rgb(113, 36, 36)}
.pagination button:disabled{opacity:.5;cursor:not-allowed}
.status-badge{display:inline-block;padding:4px 10px;border-radius:12px;font-size:.85rem;font-weight:600}
.status-out{background:rgba(231,76,60,.12);color:#e74c3c}
.status-low{background:rgba(243,156,18,.12);color:#f39c12}
.status-available{background:rgba(39,174,96,.12);color:#27ae60}
.empty-state{padding:24px;text-align:center;color:#6c757d}
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="page-header">
  <h1 class="page-title">Inventory</h1>
</div>

<div class="table-card">
  <?php if (empty($products)): ?>
    <div class="empty-state">
      <i class="fas fa-box-open"></i>
      <h3>No Products Found</h3>
      <p>No products available in the inventory</p>
    </div>
  <?php else: ?>
    <div class="table-tools">
      <input type="text" id="inventorySearch" class="table-search" placeholder="Search...">
    </div>
    <table id="inventoryTable">
      <thead>
        <tr>
          <th>Name</th>
          <th>Category</th>
          <th>Price</th>
          <th>Stock</th>
          <th>Stock Alert</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($products as $product): ?>
          <tr>
            <td>
              <div style="font-weight:600;"><?= esc($product['name']) ?></div>
              <div style="font-size:.9rem;color:#6c757d;"><?= esc($product['description']) ?></div>
            </td>
            <td><?= esc($product['category']) ?></td>
            <td>₱<?= number_format((float)($product['price'] ?? 0), 2) ?></td>
            <td><?= (int)($product['stock'] ?? 0) ?></td>
            <td>
              <?php $stock=(int)($product['stock'] ?? 0);
                if($stock===0): ?>
                  <span class="status-badge status-out">Out of Stock</span>
                <?php elseif($stock<5): ?>
                  <span class="status-badge status-low">Low Stock</span>
                <?php else: ?>
                  <span class="status-badge status-available">Available</span>
                <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    <div class="table-footer">
      <span class="muted" id="invInfo"></span>
      <div class="pagination" id="invPagination"></div>
    </div>
  <?php endif; ?>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
(function(){
  var table = document.getElementById('inventoryTable');
  if(!table){ return; }
  var tbody = table.querySelector('tbody');
  var allRows = Array.prototype.slice.call(tbody.querySelectorAll('tr'));
  var searchInput = document.getElementById('inventorySearch');
  var pagination = document.getElementById('invPagination');
  var info = document.getElementById('invInfo');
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