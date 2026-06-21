@extends('staff.layout')

@section('title', 'Manage Orders')

@section('styles')
<style>
  :root { --primary-color:#a855f7; --secondary-color:#0b1120; --card-bg:#0f172a; --shadow:0 10px 24px rgba(2,6,23,0.45); --border-radius: 10px; --surface-border:#1f2937; --text-primary:#f8fafc; --text-muted:#94a3b8; }
  .page-title { font-size: 26px; font-weight: 700; color: var(--text-primary); margin-bottom: 16px; }
  .toolbar { display:flex; flex-wrap:wrap; gap:12px; align-items:center; margin-bottom:16px; }
  .search-input { flex:1; min-width:240px; background:#0b1120; color:#e5e7eb; border:1px solid var(--surface-border); border-radius:8px; padding:10px 12px; }
  .filter-select { background:#0b1120; color:#e5e7eb; border:1px solid var(--surface-border); border-radius:8px; padding:10px 12px; }
  .table-card { background: var(--card-bg); border:1px solid var(--surface-border); border-radius:12px; box-shadow: var(--shadow); overflow:hidden; }
  table { width:100%; border-collapse:collapse; color:var(--text-primary); }
  thead { background:#111827; }
  th, td { padding:12px 14px; border-bottom:1px solid var(--surface-border); text-align:left; font-size:14px; }
  th { color:#cbd5f5; font-weight:600; }
  tbody tr:hover { background:#111827; }
  .status-pill { display:inline-flex; padding:4px 10px; border-radius:999px; font-size:12px; font-weight:600; background:#1e293b; color:#e2e8f0; }
  .action-btn { background:#6366f1; color:#fff; border:none; padding:6px 12px; border-radius:8px; cursor:pointer; font-weight:600; }
  .action-btn:hover { opacity:.9; }
  .modal{position:fixed;top:0;left:0;right:0;bottom:0;display:none;z-index:2000}
  .modal-backdrop{position:absolute;top:0;left:0;right:0;bottom:0;background:rgba(2,6,23,0.6)}
  .modal-dialog{position:relative;background:#0f172a;border:1px solid var(--surface-border);border-radius:12px;max-width:560px;margin:80px auto;padding:18px;color:var(--text-primary);box-shadow:var(--shadow)}
  .modal-header{display:flex;justify-content:space-between;align-items:center;margin-bottom:12px}
  .modal-title{font-weight:700}
  .modal-close{background:transparent;border:none;color:#e2e8f0;font-size:20px;cursor:pointer}
  .modal-grid{display:grid;gap:10px;margin-bottom:14px}
  .modal-row{display:flex;justify-content:space-between;gap:12px;font-size:14px}
  .modal-label{color:#94a3b8}
  .modal-actions{display:flex;gap:10px;align-items:center;justify-content:flex-end}
  .modal-select{background:#0b1120;color:#e5e7eb;border:1px solid var(--surface-border);border-radius:8px;padding:8px 10px;min-width:220px}
  .empty { padding:18px; color:var(--text-muted); }
  .table-footer{display:flex;justify-content:space-between;align-items:center;padding:10px 14px;border-top:1px solid var(--surface-border)}
  .muted{color:var(--text-muted);font-size:12px}
  .pagination{display:flex;gap:6px;align-items:center}
  .pagination button{padding:6px 10px;border:1px solid var(--surface-border);border-radius:8px;background:#0b1120;color:#e5e7eb;cursor:pointer}
  .pagination button.active{background:#1f2937;color:#fff;border-color:#374151}
  .pagination button:disabled{opacity:.5;cursor:not-allowed}
  th.sortable{cursor:pointer;user-select:none}
  th.sortable::after{content:' ↕';font-size:11px;color:#64748b}
  th.sort-asc::after{content:' ↑';color:#cbd5f5}
  th.sort-desc::after{content:' ↓';color:#cbd5f5}
  @media (max-width: 900px){
    .toolbar { flex-direction:column; align-items:stretch; }
    th:nth-child(3), td:nth-child(3), th:nth-child(6), td:nth-child(6) { display:none; }
  }
</style>
@endsection

@section('content')
  <div class="page-title">MANAGE ORDERS</div>
  <div class="toolbar">
    <input type="text" id="orderSearch" class="search-input" placeholder="Search Order ID / Customer Name">
    <select id="statusFilter" class="filter-select">
      <option value="all">Filter: All</option>
      <option value="pending">Pending</option>
      <option value="paid">Paid</option>
      <option value="ready">Ready</option>
      <option value="delivered">Delivered</option>
      <option value="completed">Completed</option>
    </select>
  </div>

  <div class="table-card">
    <table id="ordersTable">
      <thead>
        <tr>
          <th class="sortable" data-sort="id">Order ID</th>
          <th class="sortable" data-sort="text">Customer</th>
          <th class="sortable" data-sort="number">Items</th>
          <th class="sortable" data-sort="currency">Total</th>
          <th class="sortable" data-sort="text">Status</th>
          <th class="sortable" data-sort="date">Date</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody id="ordersTableBody">
        @forelse ($orders as $order)
          @php
            $statusLabel = 'Pending';
            if ($order->status === 'toShipped' || $order->status === 'toReceived') {
              $statusLabel = 'Ready';
            } elseif ($order->status === 'delivered') {
              $statusLabel = 'Delivered';
            } elseif ($order->status === 'completed') {
              $statusLabel = 'Completed';
            }
            if (isset($order->payment_status) && $order->payment_status === 'approved') {
              $statusLabel = 'Paid';
            }
          @endphp
            <tr data-status="{{ strtolower($statusLabel) }}" data-search="{{ strtolower(''.$order->id.' '.$order->name) }}"
              data-order-id="{{ $order->id }}"
              data-order-name="{{ $order->name }}"
              data-order-email="{{ $order->email }}"
              data-order-phone="{{ $order->phone }}"
              data-order-address="{{ $order->address }}"
              data-order-item="{{ $order->item }}"
              data-order-qty="{{ $order->quantity }}"
              data-order-total="{{ number_format($order->total,2) }}"
              data-order-status="{{ $statusLabel }}"
              data-order-date="{{ $order->created_at ? $order->created_at->format('M d, Y') : '' }}">
            <td>#{{ $order->id }}</td>
            <td>{{ $order->name }}</td>
            <td>{{ $order->quantity }}</td>
            <td>₱{{ number_format($order->total,2) }}</td>
            <td><span class="status-pill">{{ $statusLabel }}</span></td>
            <td>{{ $order->created_at ? $order->created_at->format('M d') : '' }}</td>
            <td>
              <button type="button" class="action-btn" data-order-id="{{ $order->id }}">View</button>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="7" class="empty">No orders found.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
    <div class="table-footer">
      <span class="muted" id="ordersInfo"></span>
      <div class="pagination" id="ordersPagination"></div>
    </div>
  </div>
  <div id="orderModal" class="modal" aria-hidden="true">
    <div class="modal-backdrop"></div>
    <div class="modal-dialog" role="dialog" aria-modal="true">
      <div class="modal-header">
        <div class="modal-title">Order Details</div>
        <button type="button" class="modal-close">&times;</button>
      </div>
      <div class="modal-grid">
        <div class="modal-row"><span class="modal-label">Order ID</span><span id="modalOrderId"></span></div>
        <div class="modal-row"><span class="modal-label">Customer</span><span id="modalOrderName"></span></div>
        <div class="modal-row"><span class="modal-label">Email</span><span id="modalOrderEmail"></span></div>
        <div class="modal-row"><span class="modal-label">Phone</span><span id="modalOrderPhone"></span></div>
        <div class="modal-row"><span class="modal-label">Address</span><span id="modalOrderAddress"></span></div>
        <div class="modal-row"><span class="modal-label">Items</span><span id="modalOrderItem"></span></div>
        <div class="modal-row"><span class="modal-label">Quantity</span><span id="modalOrderQty"></span></div>
        <div class="modal-row"><span class="modal-label">Total</span><span id="modalOrderTotal"></span></div>
        <div class="modal-row"><span class="modal-label">Status</span><span id="modalOrderStatus"></span></div>
        <div class="modal-row"><span class="modal-label">Date</span><span id="modalOrderDate"></span></div>
      </div>
      <form id="assignCourierForm" method="post">
        @csrf
        <div class="modal-actions">
          <select name="courier" class="modal-select" required>
            <option value="" disabled selected>Assign courier</option>
            <option value="JNT">JNT</option>
            <option value="LBC">LBC</option>
          </select>
          <button type="submit" class="action-btn">Assign</button>
        </div>
      </form>
    </div>
  </div>
@endsection

@section('scripts')
<script>
  (function(){
    var tableEl = document.getElementById('ordersTable');
    if (!tableEl) { return; }

    var tbody = tableEl.querySelector('tbody');
    var searchInput = document.getElementById('orderSearch');
    var filterSelect = document.getElementById('statusFilter');
    var pagination = document.getElementById('ordersPagination');
    var info = document.getElementById('ordersInfo');
    var headerCells = Array.prototype.slice.call(tableEl.querySelectorAll('thead th.sortable'));

    if (!tbody || tbody.querySelector('.empty')) { return; }

    var rows = Array.prototype.slice.call(tbody.querySelectorAll('tr'));
    var filtered = rows.slice();
    var pageSize = 10;
    var currentPage = 1;
    var sortCol = 0;
    var sortDir = 'desc';

    function parseCellValue(row, colIndex, type) {
      var cell = row.cells[colIndex];
      if (!cell) { return ''; }
      var text = (cell.textContent || '').trim();
      if (type === 'id') {
        return parseInt(text.replace(/[^0-9-]/g, ''), 10) || 0;
      }
      if (type === 'number') {
        return parseFloat(text.replace(/[^0-9.-]/g, '')) || 0;
      }
      if (type === 'currency') {
        return parseFloat(text.replace(/[^0-9.-]/g, '')) || 0;
      }
      if (type === 'date') {
        var parsed = Date.parse(text);
        return isNaN(parsed) ? 0 : parsed;
      }
      return text.toLowerCase();
    }

    function compareRows(a, b) {
      var th = headerCells.find(function(h){ return parseInt(h.cellIndex, 10) === sortCol; });
      var type = th ? (th.getAttribute('data-sort') || 'text') : 'text';
      var va = parseCellValue(a, sortCol, type);
      var vb = parseCellValue(b, sortCol, type);
      if (va < vb) { return sortDir === 'asc' ? -1 : 1; }
      if (va > vb) { return sortDir === 'asc' ? 1 : -1; }
      return 0;
    }

    function applyFilters(){
      var query = ((searchInput && searchInput.value) || '').toLowerCase().trim();
      var status = ((filterSelect && filterSelect.value) || 'all').toLowerCase();

      filtered = rows.filter(function(row){
        var rowSearch = (row.getAttribute('data-search') || '').toLowerCase();
        var rowStatus = (row.getAttribute('data-status') || '').toLowerCase();
        var matchesSearch = !query || rowSearch.indexOf(query) !== -1;
        var matchesStatus = status === 'all' || rowStatus === status;
        return matchesSearch && matchesStatus;
      });

      filtered.sort(compareRows);
      currentPage = 1;
      render();
    }

    function renderPagination(totalPages) {
      if (!pagination) { return; }
      pagination.innerHTML = '';

      var prev = document.createElement('button');
      prev.textContent = 'Prev';
      prev.disabled = currentPage === 1;
      prev.addEventListener('click', function(){
        if (currentPage > 1) { currentPage--; render(); }
      });
      pagination.appendChild(prev);

      for (var p = 1; p <= totalPages; p++) {
        var btn = document.createElement('button');
        btn.textContent = String(p);
        if (p === currentPage) { btn.classList.add('active'); }
        (function(page){
          btn.addEventListener('click', function(){
            currentPage = page;
            render();
          });
        })(p);
        pagination.appendChild(btn);
      }

      var next = document.createElement('button');
      next.textContent = 'Next';
      next.disabled = currentPage === totalPages;
      next.addEventListener('click', function(){
        if (currentPage < totalPages) { currentPage++; render(); }
      });
      pagination.appendChild(next);
    }

    function render(){
      var total = filtered.length;
      var totalPages = Math.max(1, Math.ceil(total / pageSize));
      if (currentPage > totalPages) { currentPage = totalPages; }

      var start = (currentPage - 1) * pageSize;
      var end = start + pageSize;
      var pageRows = filtered.slice(start, end);

      tbody.innerHTML = '';
      pageRows.forEach(function(row){ tbody.appendChild(row); });

      if (info) {
        var showingStart = total === 0 ? 0 : (start + 1);
        var showingEnd = Math.min(end, total);
        info.textContent = 'Showing ' + showingStart + ' to ' + showingEnd + ' of ' + total + ' entries';
      }

      renderPagination(totalPages);
    }

    headerCells.forEach(function(th){
      th.addEventListener('click', function(){
        var clickedCol = parseInt(th.cellIndex, 10);
        if (sortCol === clickedCol) {
          sortDir = sortDir === 'asc' ? 'desc' : 'asc';
        } else {
          sortCol = clickedCol;
          sortDir = 'asc';
        }

        headerCells.forEach(function(h){
          h.classList.remove('sort-asc', 'sort-desc');
        });
        th.classList.add(sortDir === 'asc' ? 'sort-asc' : 'sort-desc');

        filtered.sort(compareRows);
        currentPage = 1;
        render();
      });
    });

    var defaultSortHeader = headerCells.find(function(h){ return parseInt(h.cellIndex, 10) === sortCol; });
    if (defaultSortHeader) {
      defaultSortHeader.classList.add('sort-desc');
    }

    if (searchInput) { searchInput.addEventListener('input', applyFilters); }
    if (filterSelect) { filterSelect.addEventListener('change', applyFilters); }
    applyFilters();
  })();

  (function(){
    var modal = document.getElementById('orderModal');
    var closeBtn = modal ? modal.querySelector('.modal-close') : null;
    var backdrop = modal ? modal.querySelector('.modal-backdrop') : null;
    var form = document.getElementById('assignCourierForm');

    function openModal(row){
      if (!modal || !row) return;
      document.getElementById('modalOrderId').textContent = '#' + (row.getAttribute('data-order-id') || '');
      document.getElementById('modalOrderName').textContent = row.getAttribute('data-order-name') || '';
      document.getElementById('modalOrderEmail').textContent = row.getAttribute('data-order-email') || '';
      document.getElementById('modalOrderPhone').textContent = row.getAttribute('data-order-phone') || '';
      document.getElementById('modalOrderAddress').textContent = row.getAttribute('data-order-address') || '';
      document.getElementById('modalOrderItem').textContent = row.getAttribute('data-order-item') || '';
      document.getElementById('modalOrderQty').textContent = row.getAttribute('data-order-qty') || '';
      document.getElementById('modalOrderTotal').textContent = '₱' + (row.getAttribute('data-order-total') || '0.00');
      document.getElementById('modalOrderStatus').textContent = row.getAttribute('data-order-status') || '';
      document.getElementById('modalOrderDate').textContent = row.getAttribute('data-order-date') || '';
      if (form) {
        form.setAttribute('action', '{{ url('/staff/orders/assign-deliverer') }}/' + (row.getAttribute('data-order-id') || ''));
      }
      modal.style.display = 'block';
      modal.setAttribute('aria-hidden', 'false');
    }

    function closeModal(){
      if (!modal) return;
      modal.style.display = 'none';
      modal.setAttribute('aria-hidden', 'true');
    }

    var tbody = document.getElementById('ordersTableBody');
    if (tbody) {
      tbody.addEventListener('click', function(event){
        var btn = event.target.closest('.action-btn[data-order-id]');
        if (!btn) { return; }
        var row = btn.closest('tr');
        openModal(row);
      });
    }

    if (closeBtn) { closeBtn.addEventListener('click', closeModal); }
    if (backdrop) { backdrop.addEventListener('click', closeModal); }
  })();
</script>
@endsection
