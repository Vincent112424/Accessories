@extends('staff.layout')

@section('title', 'Manage Stocks')

@section('styles')
<style>
.table-card{background:#fff;border:1px solid #e5e7eb;border-radius:12px;box-shadow:0 8px 24px rgba(0,0,0,.05)}
.table-tools{display:flex;justify-content:flex-end;align-items:center;padding:10px}
.table-search{padding:8px 10px;border:2px solid #333;border-radius:6px;min-width:220px;background:#fff}
.table-search:focus{outline:none;border-color:var(--primary-color);box-shadow:0 0 0 2px rgba(168,85,247,0.3)}
table{width:100%;border-collapse:collapse;border:2px solid #e5e7eb;background:#fff}
thead{background:#f9fafb}
th,td{padding:12px 14px;text-align:left;border:1px solid #e5e7eb}
th{font-weight:600;color:#6c757d}
.table-footer{display:flex;justify-content:space-between;align-items:center;padding:10px}
.pagination{display:flex;gap:6px;align-items:center}
.pagination button{padding:6px 10px;border:1px solid #e5e7eb;border-radius:6px;background:#fff;cursor:pointer}
.pagination button.active{background:var(--primary-color);color:#fff;border-color:var(--primary-color)}
.pagination button:disabled{opacity:.5;cursor:not-allowed}
.status-badge{display:inline-block;padding:4px 10px;border-radius:12px;font-size:.85rem;font-weight:600}
.status-out{background:rgba(231,76,60,.12);color:#e74c3c}
.status-low{background:rgba(243,156,18,.12);color:#f39c12}
.status-available{background:rgba(39,174,96,.12);color:#27ae60}
.empty-state{padding:24px;text-align:center;color:#6c757d}
.page-header{display:flex;justify-content:space-between;align-items:center;margin-bottom:16px}
.page-actions{display:flex;gap:8px}
.btn{padding:8px 12px;border:none;border-radius:6px;cursor:pointer;text-decoration:none;display:inline-flex;align-items:center}
.btn i{margin-right:6px}
.btn-primary{background:var(--primary-color);color:#fff}
.btn-secondary{background:#8395a7;color:#fff}
.btn-info{background:var(--accent-color);color:#fff}
.btn-info:hover{background:#333}
.btn-sm{padding:6px 10px;font-size:.85rem}
.ss-modal{position:fixed;top:0;left:0;right:0;bottom:0;z-index:2000;display:none}
.ss-modal-backdrop{position:absolute;top:0;left:0;right:0;bottom:0;background:rgba(0,0,0,0.5)}
.ss-modal-dialog{position:relative;background:#fff;border-radius:10px;box-shadow:0 10px 30px rgba(0,0,0,0.2);width:90%;max-width:700px;margin:60px auto;overflow:hidden}
.ss-modal-header{display:flex;justify-content:space-between;align-items:center;padding:14px 16px;border-bottom:1px solid #e5e7eb}
.ss-modal-title{font-weight:600;color:#333}
.ss-close-btn{background:transparent;border:none;color:#333;cursor:pointer;font-size:18px}
.ss-modal-body{padding:16px;max-height:70vh;overflow:auto}
.form-container{background:#fff;border-radius:12px;box-shadow:0 8px 24px rgba(0,0,0,.05);padding:20px;border:1px solid #e5e7eb}
.form-group{margin-bottom:16px}
.form-label{display:block;margin-bottom:8px;font-weight:600;color:#374151}
.form-control{width:100%;padding:10px 12px;border:1px solid #ddd;border-radius:8px}
.form-actions{display:flex;justify-content:flex-end;gap:10px;margin-top:16px}
</style>
@endsection

@section('content')
<div class="page-header">
  <h1 class="page-title">Manage Stocks</h1>
  <div class="page-actions">
    <a href="{{ url('/staff/add-stock') }}" class="btn btn-primary add-stock-link"><i class="fas fa-plus"></i> Add Stock</a>
  </div>
</div>

<div class="table-card">
  @if ($products->isEmpty())
    <div class="empty-state">
      <i class="fas fa-box-open"></i>
      <h3>No Products Found</h3>
      <p>No products available in the inventory</p>
    </div>
  @else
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
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        @foreach ($products as $product)
          <tr>
            <td>
              <div style="font-weight:600;">{{ $product->name }}</div>
              <div style="font-size:.9rem;color:#6c757d;">{{ $product->description }}</div>
            </td>
            <td>{{ $product->category }}</td>
            <td>₱{{ number_format($product->price, 2) }}</td>
            <td>{{ (int)$product->stock }}</td>
            <td>
              @php $stock = (int)$product->stock; @endphp
              @if($stock === 0)
                <span class="status-badge status-out">Out of Stock</span>
              @elseif($stock < 5)
                <span class="status-badge status-low">Low Stock</span>
              @else
                <span class="status-badge status-available">Available</span>
              @endif
            </td>
            <td class="actions">
              <a href="{{ url('/staff/stock-history/' . $product->id) }}" data-product-id="{{ $product->id }}" class="btn btn-info btn-sm stock-records-link"><i class="fas fa-clipboard-list"></i> Records</a>
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
    <div class="table-footer">
      <span class="muted" id="invInfo"></span>
      <div class="pagination" id="invPagination"></div>
    </div>
  @endif
</div>
<div id="staffAddStockModal" class="ss-modal">
  <div class="ss-modal-backdrop"></div>
  <div class="ss-modal-dialog">
    <div class="ss-modal-header">
      <div class="ss-modal-title">Add Stock</div>
      <button id="staffAddStockClose" class="ss-close-btn"><i class="fas fa-times"></i></button>
    </div>
    <div class="ss-modal-body"></div>
  </div>
</div>

<div id="staffStockRecordsModal" class="ss-modal">
  <div class="ss-modal-backdrop"></div>
  <div class="ss-modal-dialog">
    <div class="ss-modal-header">
      <div class="ss-modal-title">Stock Records</div>
      <button id="staffStockRecordsClose" class="ss-close-btn"><i class="fas fa-times"></i></button>
    </div>
    <div class="ss-modal-body"></div>
  </div>
</div>
@endsection

@section('scripts')
<script>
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

(function(){
   var asModal = document.getElementById('staffAddStockModal');
   var asBody = asModal ? asModal.querySelector('.ss-modal-body') : null;
   var asTitle = asModal ? asModal.querySelector('.ss-modal-title') : null;
   function openAS(){ if(asModal){ asModal.style.display='block'; } }
   function closeAS(){ if(asModal){ asModal.style.display='none'; if(asBody){ asBody.innerHTML=''; } } }
   var asCloseBtn = document.getElementById('staffAddStockClose');
   if(asCloseBtn){ asCloseBtn.addEventListener('click', closeAS); }
   if(asModal){ asModal.addEventListener('click', function(e){ if(e.target.classList.contains('ss-modal-backdrop')) closeAS(); }); }
   document.addEventListener('click', function(e){
     var link = e.target.closest('.add-stock-link');
     if(!link){ return; }
     e.preventDefault();
     fetch('{{ url("/staff/add-stock") }}', { 
         headers: { 
             'X-Requested-With': 'XMLHttpRequest',
             'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
         } 
     })
       .then(function(r){ if(!r.ok){ throw new Error('bad'); } return r.text(); })
       .then(function(html){
         if(!asBody || !asTitle){ return; }
         var tmp = document.createElement('div'); tmp.innerHTML = html;
         var titleEl = tmp.querySelector('h1, h2, .page-title');
         var formContainer = tmp.querySelector('.form-container');
         var formEl = tmp.querySelector('form');
         asTitle.textContent = titleEl ? titleEl.textContent : 'Add Stock';
         if(formContainer){ asBody.innerHTML = formContainer.outerHTML; }
         else if(formEl){ asBody.innerHTML = formEl.outerHTML; }
         else { asBody.innerHTML = html; }
         
         // Wire form submission for Add Stock
         var form = asBody.querySelector('form');
         if(form){
            form.addEventListener('submit', function(ev){
                ev.preventDefault();
                var fd = new FormData(form);
                fetch(form.action, {
                    method: 'POST',
                    body: fd,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                })
                .then(r => r.json().catch(() => ({success:false})))
                .then(data => {
                    if(data.success || data.status === 'success'){
                        location.reload();
                    } else {
                        alert(data.message || 'Error adding stock');
                    }
                })
                .catch(() => alert('Error submitting form'));
            });
         }

         openAS();
       })
       .catch(function(){ window.location.href = link.href; });
   });
 })();

 (function(){
   var srModal = document.getElementById('staffStockRecordsModal');
   var srBody = srModal ? srModal.querySelector('.ss-modal-body') : null;
   var srTitle = srModal ? srModal.querySelector('.ss-modal-title') : null;
   function openSR(){ if(srModal){ srModal.style.display='block'; } }
   function closeSR(){ if(srModal){ srModal.style.display='none'; if(srBody){ srBody.innerHTML=''; } } }
   var srCloseBtn = document.getElementById('staffStockRecordsClose');
   if(srCloseBtn){ srCloseBtn.addEventListener('click', closeSR); }
   if(srModal){ srModal.addEventListener('click', function(e){ if(e.target.classList.contains('ss-modal-backdrop')) closeSR(); }); }
   function renderTable(records){
     var rows = '';
     if(Array.isArray(records) && records.length){
       rows = records.map(function(r){
         return '<tr>'+
           '<td>'+ (r.quantity != null ? r.quantity : '') +'</td>'+
           '<td>'+ (r.added_by || '') +'</td>'+
           '<td>'+ (r.note || '') +'</td>'+
           '<td>'+ (r.created_at || '') +'</td>'+
         '</tr>';
       }).join('');
     } else {
       rows = '<tr><td colspan="4">No stock records found for this product.</td></tr>';
     }
     return '<table class="sr-table">'+
       '<thead><tr><th>Quantity</th><th>Added By</th><th>Note</th><th>Date Added</th></tr></thead>'+
       '<tbody>'+rows+'</tbody>'+
     '</table>';
   }
   document.addEventListener('click', function(e){
     var link = e.target.closest('.stock-records-link');
     if(!link){ return; }
     var id = link.getAttribute('data-product-id');
     if(!id){ return; }
     e.preventDefault();
     fetch('{{ url("/staff/stock-history") }}/' + id, { 
         headers: { 
             'X-Requested-With': 'XMLHttpRequest',
             'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
         } 
     })
       .then(function(r){
         var ct = r.headers.get('content-type') || '';
         if(ct.indexOf('application/json') !== -1){ return r.json().then(function(d){ return { kind:'json', data:d }; }); }
         return r.text().then(function(t){ return { kind:'html', data:t }; });
       })
       .then(function(res){
         if(!srBody || !srTitle){ return; }
         if(res.kind === 'json'){
           srTitle.textContent = 'Stock Records';
           srBody.innerHTML = renderTable(res.data.records || []);
         } else {
           var tmp = document.createElement('div'); tmp.innerHTML = res.data;
           var titleEl = tmp.querySelector('h1, h2, .page-title');
           var tableEl = tmp.querySelector('table');
           srTitle.textContent = titleEl ? titleEl.textContent : 'Stock Records';
           srBody.innerHTML = tableEl ? tableEl.outerHTML : res.data;
         }
         openSR();
       })
       .catch(function(){ window.location.href = link.href; });
   });
 })();
</script>
@endsection
