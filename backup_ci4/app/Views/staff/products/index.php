<?= $this->extend('staff/layout') ?>

<?= $this->section('title') ?>Manage Products<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
  :root { --primary-color: rgb(113, 36, 36); --secondary-color:#2c3e50; --success-color:#2ecc71; --warning-color:#f39c12; --danger-color:#e74c3c; }
  .page-header { display:flex; justify-content:space-between; align-items:center; margin-bottom:30px; padding-bottom:20px; border-bottom:2px solid #e9ecef; }
  .page-title { font-size:2rem; color: var(--secondary-color); font-weight:600; }
  .btn { padding:12px 24px; border:none; border-radius:6px; cursor:pointer; text-decoration:none; display:inline-flex; align-items:center; font-weight:500; transition:all .3s; }
  .btn i { margin-right:8px; }
  .btn-primary { background: var(--primary-color); color:#fff; }
  .btn-primary:hover { background:#8b2a2a; transform: translateY(-2px); }
  .btn-secondary { background:#8395a7; color:#fff; }
  .btn-secondary:hover { background:#6c7a89; }
  .table-container { background:#fff; border-radius:10px; box-shadow:0 2px 10px rgba(0,0,0,0.1); overflow:hidden; }
  .table-tools{display:flex;justify-content:flex-end;align-items:center;padding:10px}
  .table-search{padding:8px 10px;border:2px solid #333;border-radius:6px;min-width:220px;background:#fff}
  .table-search:focus{outline:none;border-color: var(--primary-color); box-shadow:0 0 0 2px rgba(113,36,36,0.15)}
  .empty-state { text-align:center; padding:60px 20px; color:#6c757d; }
  .empty-state i { font-size:4rem; margin-bottom:20px; color:#dee2e6; }
  .empty-state h3 { margin-bottom:10px; color:#495057; }
  table { width:100%; border-collapse:collapse; border:2px solid #e5e7eb; background:#fff; }
  th, td { padding:15px; text-align:left; border:1px solid #e5e7eb; }
  th { background:#f8f9fa; font-weight:600; color: var(--secondary-color); text-transform:uppercase; font-size:.85rem; letter-spacing:.5px; }
  tr:hover { background:#f8f9fa; }
  .product-image { width:60px; height:60px; object-fit:cover; border-radius:8px; border:2px solid #dee2e6; }
  .table-footer{display:flex;justify-content:space-between;align-items:center;padding:10px}
  .pagination{display:flex;gap:6px;align-items:center}
  .pagination button{padding:6px 10px;border:1px solid #e5e7eb;border-radius:6px;background:#fff;cursor:pointer}
  .pagination button.active{background: var(--primary-color); color:#fff; border-color: var(--primary-color)}
  .pagination button:disabled{opacity:.5;cursor:not-allowed}
  .product-name { font-weight:600; color: var(--secondary-color); }
  .product-price { font-weight:600; color: var(--success-color); }
  .stock-badge { padding:4px 12px; border-radius:20px; font-size:.85rem; font-weight:500; }
  .stock-high { background:#d4edda; color:#155724; }
  .stock-medium { background:#fff3cd; color:#856404; }
  .stock-low { background:#f8d7da; color:#721c24; }
  .action-buttons { display:flex; gap:8px; }
  .btn-sm { padding:6px 12px; font-size:.85rem; }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
  <div class="page-header">
    <h1 class="page-title">Manage Products</h1>
    <div class="page-actions">
      <a href="/staff/add-stock" class="btn btn-primary"><i class="fas fa-plus"></i> Add Stock</a>
    </div>
  </div>

  <?php if(session()->has('message')): ?>
    <div class="alert alert-success">
      <?= session('message') ?>
    </div>
  <?php endif; ?>

  <div class="table-container">
    <?php if(empty($products)): ?>
      <div class="empty-state">
        <i class="fas fa-box-open"></i>
        <h3>No Products Found</h3>
        <p>No products available in the inventory</p>
      </div>
    <?php else: ?>
      <div class="table-tools">
        <input type="text" id="productsSearch" class="table-search" placeholder="Search...">
      </div>
      <table id="productsTable">
        <thead>
          <tr>
            <th>Image</th>
            <th>Name</th>
            <th>Category</th>
            <th>Price</th>
            <th>Stock</th>
            <th>Sold</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach($products as $product): ?>
            <tr>
              <td>
                <img src="/uploads/<?= $product['image'] ?>" alt="<?= $product['name'] ?>" class="product-image">
              </td>
              <td>
                <div class="product-name"><?= $product['name'] ?></div>
                <div style="font-size: 0.9rem; color: #6c757d;"><?= $product['description'] ?></div>
              </td>
              <td><?= $product['category'] ?></td>
              <td class="product-price">₱<?= number_format($product['price'], 2) ?></td>
              <td>
                <?php 
                  $stock = $product['stock'];
                  $stockClass = $stock > 10 ? 'stock-high' : ($stock > 5 ? 'stock-medium' : 'stock-low');
                ?>
                <span class="stock-badge <?= $stockClass ?>"><?= $stock ?></span>
              </td>
              <td><?= isset($soldCounts[$product['name']]) ? $soldCounts[$product['name']] : '0' ?></td>
              <td class="actions">
                <a href="/staff/products/view/<?= $product['id'] ?>" class="btn btn-sm btn-secondary">
                  <i class="fas fa-eye"></i> View
                </a>
                <a href="/staff/stock-history/<?= $product['id'] ?>" class="btn btn-sm btn-secondary">
                  <i class="fas fa-clipboard-list"></i> Records
                </a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
      <div class="table-footer">
        <span class="muted" id="prodInfo"></span>
        <div class="pagination" id="prodPagination"></div>
      </div>
    <?php endif; ?>
  </div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
  function toggleDropdown() {
    const dropdown = document.getElementById('userDropdown');
    if (dropdown) dropdown.classList.toggle('show');
  }
  document.addEventListener('click', function(event) {
    const userMenu = document.querySelector('.user-menu');
    const dropdown = document.getElementById('userDropdown');
    if (!userMenu || !dropdown) return;
    if (!userMenu.contains(event.target)) { dropdown.classList.remove('show'); }
  });

  (function(){
    var table = document.getElementById('productsTable');
    if(!table){ return; }
    var tbody = table.querySelector('tbody');
    var allRows = Array.prototype.slice.call(tbody.querySelectorAll('tr'));
    var searchInput = document.getElementById('productsSearch');
    var pagination = document.getElementById('prodPagination');
    var info = document.getElementById('prodInfo');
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