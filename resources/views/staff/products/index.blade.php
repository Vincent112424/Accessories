@extends('staff.layout')

@section('title', 'Manage Products')

@section('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
  :root { --primary-color: #a855f7; --secondary-color:#0b1120; --success-color:#22c55e; --warning-color:#fbbf24; --danger-color:#f97373; --surface-color:#0f172a; --surface-border:#1f2937; --text-primary:#f8fafc; --text-muted:#94a3b8; }
  .page-header { display:flex; justify-content:space-between; align-items:center; margin-bottom:30px; padding-bottom:20px; border-bottom:2px solid var(--surface-border); }
  .page-title { font-size:2rem; color: var(--text-primary); font-weight:600; }
  .btn { padding:12px 24px; border:none; border-radius:6px; cursor:pointer; text-decoration:none; display:inline-flex; align-items:center; font-weight:500; transition:all .3s; }
  .btn i { margin-right:8px; }
  .btn-primary { background: var(--primary-color); color:#fff; }
  .btn-primary:hover { background:#c084fc; transform: translateY(-2px); box-shadow:0 10px 30px rgba(59,130,246,0.7); }
  .btn-secondary { background:#334155; color:#e5e7eb; }
  .btn-secondary:hover { background:#475569; }
  .table-container { background:var(--surface-color); border-radius:10px; box-shadow:0 10px 30px rgba(2,6,23,0.45); overflow:hidden; border:1px solid var(--surface-border); }
  .table-tools{display:flex;justify-content:flex-end;align-items:center;padding:10px;background:var(--surface-color)}
  .table-search{padding:8px 10px;border:1px solid #334155;border-radius:6px;min-width:220px;background:#0b1120;color:var(--text-primary)}
  .table-search::placeholder{color:var(--text-muted)}
  .table-search:focus{outline:none;border-color: var(--primary-color); box-shadow:0 0 0 2px rgba(168,85,247,0.3)}
  .empty-state { text-align:center; padding:60px 20px; color:var(--text-muted); }
  .empty-state i { font-size:4rem; margin-bottom:20px; color:#1f2937; }
  .empty-state h3 { margin-bottom:10px; color:var(--text-primary); }
  table { width:100%; border-collapse:collapse; border:1px solid #334155; background:var(--surface-color); }
  th, td { padding:15px; text-align:left; border:1px solid #334155; color:var(--text-primary); }
  th { background:#111827; font-weight:600; color:#e5e7eb; text-transform:uppercase; font-size:.85rem; letter-spacing:.5px; }
  tr:hover { background:#111827; }
  .product-image { width:60px; height:60px; object-fit:cover; border-radius:8px; border:2px solid #1f2937; }
  .table-footer{display:flex;justify-content:space-between;align-items:center;padding:10px}
  .pagination{display:flex;gap:6px;align-items:center}
  .pagination button{padding:6px 10px;border:1px solid #334155;border-radius:6px;background:#0b1120;cursor:pointer;color:var(--text-primary)}
  .pagination button.active{background: var(--primary-color); color:#fff; border-color: var(--primary-color)}
  .pagination button:disabled{opacity:.5;cursor:not-allowed;color:#64748b}
  .product-name { font-weight:600; color:var(--text-primary); }
  .product-price { font-weight:600; color: var(--accent-color, #22d3ee); }
  .stock-badge { padding:4px 12px; border-radius:20px; font-size:.85rem; font-weight:500; }
  .stock-high { background:rgba(34,197,94,0.2); color:#86efac; }
  .stock-medium { background:rgba(251,191,36,0.2); color:#facc15; }
  .stock-low { background:rgba(248,113,113,0.2); color:#fca5a5; }
  .action-buttons { display:flex; gap:8px; }
  .btn-sm { padding:6px 12px; font-size:.85rem; }
</style>
@endsection

@section('content')
  <div class="page-header">
    <h1 class="page-title">Manage Products</h1>
    <div class="page-actions">
      <a href="{{ route('staff.stock.add') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Add Stock</a>
    </div>
  </div>

  @if(session('success'))
    <div class="alert alert-success">
      {{ session('success') }}
    </div>
  @endif
  @if(session('message'))
    <div class="alert alert-success">
      {{ session('message') }}
    </div>
  @endif

  <div class="table-container">
    @if($products->isEmpty())
      <div class="empty-state">
        <i class="fas fa-box-open"></i>
        <h3>No Products Found</h3>
        <p>No products available in the inventory</p>
      </div>
    @else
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
          @foreach($products as $product)
            <tr>
              <td>
                @php
                  $imageSrc = (!empty($product->image) && file_exists(public_path('uploads/' . $product->image)))
                      ? asset('uploads/' . $product->image)
                      : asset('placeholder.svg');
                @endphp
                <img src="{{ $imageSrc }}" alt="{{ $product->name }}" class="product-image">
              </td>
              <td>
                <div class="product-name">{{ $product->name }}</div>
                <div style="font-size: 0.9rem; color: var(--text-muted);">{{ $product->description }}</div>
              </td>
              <td>{{ $product->category }}</td>
              <td class="product-price">₱{{ number_format($product->price, 2) }}</td>
              <td>
                @php 
                  $stock = $product->stock;
                  $stockClass = $stock > 10 ? 'stock-high' : ($stock > 5 ? 'stock-medium' : 'stock-low');
                @endphp
                <span class="stock-badge {{ $stockClass }}">{{ $stock }}</span>
              </td>
              <td>{{ isset($soldCounts[$product->name]) ? $soldCounts[$product->name] : '0' }}</td>
              <td class="actions">
                <a href="{{ route('staff.products.view', $product->id) }}" class="btn btn-sm btn-secondary">
                  <i class="fas fa-eye"></i> View
                </a>
                <a href="{{ route('staff.stock_history', $product->id) }}" class="btn btn-sm btn-secondary">
                  <i class="fas fa-clipboard-list"></i> Records
                </a>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
      <div class="table-footer">
        <span class="muted" id="prodInfo"></span>
        <div class="pagination" id="prodPagination"></div>
      </div>
    @endif
  </div>
@endsection

@section('scripts')
<script>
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
</script>
@endsection
