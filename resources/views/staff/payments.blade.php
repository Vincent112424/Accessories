@extends('staff.layout')

@section('title')
Payment Details
@endsection

@section('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
  :root {
    --primary-color: #a855f7;
    --accent-color: #0ea5e9;
    --card-bg: #0f172a;
    --surface-1: #0b1120;
    --surface-2: #111827;
    --shadow: 0 10px 24px rgba(2,6,23,0.45);
    --border-radius: 10px;
    --surface-border: #1f2937;
    --text-primary: #f8fafc;
    --text-muted: #94a3b8;
  }

  h1 {
    color: var(--primary-color);
    margin-bottom: 20px;
  }

  .payment-card {
    background: var(--card-bg);
    padding: 20px;
    margin-bottom: 20px;
    border-radius: var(--border-radius);
    box-shadow: var(--shadow);
    border: 1px solid var(--surface-border);
    transition: transform 0.2s;
    color: var(--text-primary);
  }

  .payment-card:hover {
    transform: scale(1.01);
  }

  .payment-card h2 {
    margin: 0 0 15px;
    font-size: 20px;
    color: var(--primary-color);
    font-weight: bold;
  }

  .details-grid {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
    margin-bottom: 15px;
  }

  .detail-section {
    flex: 1;
    min-width: 250px;
    background: #1e293b;
    padding: 15px;
    border-radius: var(--border-radius);
    border: 1px solid var(--surface-border);
    color: var(--text-primary);
  }

  .detail-section h3 {
    margin-top: 0;
    font-size: 16px;
    color: var(--primary-color);
    margin-bottom: 10px;
    font-weight: bold;
  }

  .detail-row {
    display: flex;
    justify-content: space-between;
    margin: 8px 0;
    font-size: 14px;
    color: var(--text-primary);
  }

  .gcash-details {
    background: #164e63;
    border: 1px solid #22d3ee;
    padding: 10px;
    border-radius: var(--border-radius);
    margin-top: 10px;
    position: relative;
    z-index: 1;
    color: #f0fdfa;
  }

  .gcash-details h4 {
    margin: 0 0 8px;
    color: #22d3ee;
    font-size: 14px;
    display: flex;
    align-items: center;
    gap: 6px;
  }

  .gcash-details h4 i {
    font-size: 14px;
  }

  .gcash-details > div {
    margin: 8px 0;
    font-size: 13px;
  }

  .gcash-details strong {
    font-size: 13px;
    display: block;
    margin-bottom: 4px;
  }

  .reference-number {
    background: #0b1120;
    padding: 6px 10px;
    border-radius: 5px;
    font-family: 'Courier New', monospace;
    font-size: 13px;
    font-weight: bold;
    color: #22d3ee;
    margin: 5px 0;
    border: 1px solid #22d3ee;
    display: inline-block;
  }

  .receipt-link {
    margin-top: 8px;
  }

  .receipt-image-thumbnail {
    cursor: pointer;
    display: inline-block;
    margin-top: 6px;
    border: 2px solid #22d3ee;
    border-radius: 6px;
    overflow: hidden;
    transition: transform 0.2s, box-shadow 0.2s;
    background: #0b1120;
    padding: 3px;
  }

  .receipt-image-thumbnail:hover {
    transform: scale(1.05);
    box-shadow: 0 4px 8px rgba(0, 172, 193, 0.3);
  }

  .receipt-image-thumbnail img {
    display: block;
    width: 150px;
    height: 150px;
    object-fit: cover;
    border-radius: 4px;
  }

  .image-modal {
    display: none;
    position: fixed;
    z-index: 1000;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    overflow: auto;
    background-color: rgba(0,0,0,0.9);
  }

  .image-modal-content {
    position: relative;
    margin: auto;
    display: flex;
    align-items: center;
    justify-content: center;
    width: 90%;
    max-width: 900px;
    margin-top: 50px;
    padding: 20px;
  }

  .image-modal-content img {
    max-width: 100%;
    max-height: 80vh;
    height: auto;
    border-radius: 8px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.5);
  }

  .close-modal {
    position: absolute;
    top: 15px;
    right: 35px;
    color: #f1f1f1;
    font-size: 40px;
    font-weight: bold;
    cursor: pointer;
  }

  .close-modal:hover {
    color: #fff;
  }

  .no-payments {
    text-align: center;
    padding: 40px;
    color: var(--text-muted);
    font-size: 18px;
  }

  .payment-badge {
    display: inline-block;
    padding: 5px 12px;
    border-radius: 5px;
    font-weight: bold;
    font-size: 12px;
    margin-left: 10px;
    background: #1e293b;
    color: var(--primary-color);
    border: 1px solid var(--primary-color);
  }

  .badge-gcash {
    background-color: #22d3ee;
    color: #0f172a;
  }

  .badge-cod {
    background-color: #64748b;
    color: #f8fafc;
  }

  .table-card {
    background: var(--card-bg);
    padding: 16px;
    border-radius: var(--border-radius);
    box-shadow: var(--shadow);
    border: 1px solid var(--surface-border);
    color: var(--text-primary);
  }

  .table-search {
    padding: 8px 10px;
    border: 1px solid var(--surface-border);
    border-radius: 6px;
    width: 220px;
    background: var(--surface-1);
    color: var(--text-primary);
    outline: none;
  }

  .table-search::placeholder {
    color: var(--text-muted);
  }

  .payments-table {
    width: 100%;
    border-collapse: collapse;
    background: var(--surface-1);
    color: var(--text-primary);
  }

  .payments-table thead tr {
    background: var(--surface-2);
  }

  .payments-table th,
  .payments-table td {
    padding: 10px;
    border: 1px solid rgba(148, 163, 184, 0.35);
  }

  .payments-table tbody tr + tr td {
    border-top-color: rgba(148, 163, 184, 0.45);
  }

  .details-modal-card {
    background: var(--card-bg);
    border-radius: 8px;
    padding: 16px;
    width: 100%;
    color: var(--text-primary);
    border: 1px solid var(--surface-border);
  }

  .details-modal-card h3 {
    margin-top: 0;
    color: var(--primary-color);
  }

  .gcash-section-title {
    margin: 0 0 8px;
    color: var(--accent-color);
    display: flex;
    align-items: center;
    gap: 6px;
  }

  .status-pending {
    background: rgba(245, 158, 11, 0.15);
    color: #fbbf24;
    border: 1px solid rgba(245, 158, 11, 0.35);
  }

  .status-approved {
    background: rgba(34, 197, 94, 0.15);
    color: #4ade80;
    border: 1px solid rgba(34, 197, 94, 0.35);
  }

  .status-cancelled {
    background: rgba(239, 68, 68, 0.15);
    color: #f87171;
    border: 1px solid rgba(239, 68, 68, 0.35);
  }

  @media (max-width: 768px) {
    .details-grid {
      flex-direction: column;
    }
  }
  /* Tabs for payment filtering */
  .payments-tabs { display:flex; gap:8px; flex-wrap:wrap; margin-bottom:12px; }
  .payments-tab { padding:8px 16px; border:none; border-radius:10px; background: var(--primary-color); color:#fff; cursor:pointer; box-shadow:0 2px 4px rgba(0,0,0,0.15); transition: transform 0.08s ease, background 0.15s ease, box-shadow 0.15s ease; }
  .payments-tab:hover { filter: brightness(1.05); transform: translateY(-1px); }
  .payments-tab.active { filter: brightness(0.95); box-shadow:0 3px 6px rgba(0,0,0,0.2); font-weight:600; }
  /* Status-specific tab styles */

  /* Status badges in the Status column */
  .status-badge {
    display: inline-block;
    padding: 4px 10px;
    border-radius: 12px;
    font-size: 12px;
    font-weight: 600;
    line-height: 1;
    white-space: nowrap;
  }
  .status-pending { background:#fff3cd; color:#856404; border:1px solid #ffeeba; }
  .status-approved { background:#d4edda; color:#155724; border:1px solid #c3e6cb; }
  .status-cancelled { background:#f8d7da; color:#721c24; border:1px solid #f5c6cb; }

  /* Pagination controls */
  .pagination-controls { display:flex; gap:8px; align-items:right; justify-content:right; margin-top:10px; }
  .pagination-btn { padding:8px 12px; border:none; border-radius:8px; background:#1e293b; color:var(--primary-color); cursor:pointer; box-shadow:0 2px 4px rgba(2,6,23,0.08); }
  .pagination-btn[disabled] { color:#64748b; background:#0f172a; cursor:not-allowed; box-shadow:none; }
  .pagination-page { padding:8px 12px; min-width:36px; text-align:center; border-radius:8px; background:var(--primary-color); color:#fff; font-weight:600; box-shadow:0 2px 4px rgba(168,85,247,0.15); }
  /* Toast notifications (no external library) */
  .toast-container { position: fixed; top: 12px; right: 12px; z-index: 9999; display: flex; flex-direction: column; gap: 8px; }
  .toast { background: rgba(51,51,51,0.95); color:#fff; padding: 8px 12px; border-radius: 8px; box-shadow: 0 2px 6px rgba(0,0,0,0.2); font-weight: 600; }
  .toast.success { background: #28a745; }
  .toast.warning { background: #dc3545; }
</style>
@endsection

@section('content')
  <h1>Payment Details</h1>

  @php
    // In Laravel, $orders is likely an Eloquent collection. 
    // We can filter it here or use the controller. The controller passed $orders.
    // The original code filtered for Gcash.
    $gcashOrders = $orders->filter(function($o) {
        $payment = $o->payment; // object access
        if (!$payment || $payment !== 'Gcash') return false;
        $ps = strtolower($o->payment_status ?? 'pending');
        return in_array($ps, ['approved','declined'], true);
    });
  @endphp

  @if ($gcashOrders->isEmpty())
    <div class="no-payments">
      <i class="fas fa-credit-card" style="font-size: 48px; margin-bottom: 15px; color: #ccc;"></i>
      <p>No GCash payments available.</p>
    </div>
  @else
    <div class="table-card">
      <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:12px">
        <h2 style="margin:0;color:var(--primary-color);font-size:18px">GCash Payments</h2>
        <input type="text" id="paymentsSearch" class="table-search" placeholder="Search...">
      </div>
      <div class="table-container">
        <div class="payments-tabs" id="paymentsTabs">
          <button class="payments-tab tab-approved active" data-filter="approved" type="button">Approved</button>
          <button class="payments-tab tab-declined" data-filter="declined" type="button">Declined</button>
        </div>
        <table id="paymentsTable" class="table payments-table">
          <thead>
            <tr>
              <th style="text-align:left">ID</th>
              <th style="text-align:left">Customer</th>
              <th style="text-align:left">Email</th>
              <th style="text-align:left">Phone</th>
              <th style="text-align:right">Qty</th>
              <th style="text-align:right">Total</th>
              <th style="text-align:left">Payment</th>
              <th style="text-align:left">Status</th>
              <th style="text-align:center">Action</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($gcashOrders as $order)
              @php 
                $receiptFilename = $order->gcash_receipt ?? '';
                $receiptPath = $receiptFilename ? asset('uploads/receipts/' . $receiptFilename) : '';
                // Check if file exists in public path
                $receiptFullPath = $receiptFilename ? public_path('uploads/receipts/' . $receiptFilename) : '';
                $hasReceipt = $receiptFilename && file_exists($receiptFullPath);
              @endphp
              <tr data-payment-status="{{ strtolower($order->payment_status ?? 'pending') }}">
                <td>{{ $order->id }}</td>
                <td>{{ $order->name }}</td>
                <td>{{ $order->email }}</td>
                <td>{{ $order->phone }}</td>
                <td style="text-align:right">{{ (int)($order->quantity ?? 0) }}</td>
                <td style="text-align:right">₱{{ number_format((float)($order->total ?? 0), 2) }}</td>
                <td>
                  <span class="payment-badge badge-gcash">Gcash</span>
                </td>
                @php 
                  // Payment status (GCash only page)
                  $psKey = strtolower($order->payment_status ?? 'pending');
                  $psLabelMap = [
                    'pending' => 'Pending',
                    'approved' => 'Approved',
                    'declined' => 'Declined',
                  ];
                  $psBadgeClassMap = [
                    'pending' => 'status-pending',
                    'approved' => 'status-approved',
                    'declined' => 'status-cancelled',
                  ];
                  $psLabel = $psLabelMap[$psKey] ?? 'Pending';
                  $psBadgeClass = $psBadgeClassMap[$psKey] ?? 'status-pending';
                @endphp
                <td>
                  <span class="status-badge {{ $psBadgeClass }}">{{ $psLabel }}</span>
                </td>
                <td style="text-align:center">
                  <button 
                    class="btn btn-primary" 
                    style="padding:6px 10px;border:none;border-radius:6px;background:var(--primary-color);color:#fff;cursor:pointer" 
                    onclick="openDetailsModal(this)"
                    data-id="{{ $order->id }}"
                    data-name="{{ $order->name }}"
                    data-email="{{ $order->email }}"
                    data-phone="{{ $order->phone }}"
                    data-item="{{ $order->item }}"
                    data-products="{{ $order->products ?? $order->items ?? $order->item }}"
                    data-location="{{ $order->location ?? $order->address ?? $order->customer_address ?? '' }}"
                    data-qty="{{ $order->quantity ?? '' }}"
                    data-total="{{ number_format((float)($order->total ?? 0), 2) }}"
                    data-payment="{{ $order->payment }}"
                    data-ref="{{ $order->gcash_reference ?? '' }}"
                    data-receipt="{{ $receiptPath }}"
                    data-has-receipt="{{ $hasReceipt ? '1' : '0' }}"
                    data-status="{{ $order->payment_status ?? 'pending' }}"
                  >
                    View details
                  </button>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
        <div id="paymentsPagination" class="pagination-controls"></div>
      </div>
    </div>
  @endif

  <!-- Image Modal -->
  <div id="imageModal" class="image-modal">
    <span class="close-modal" onclick="closeImageModal()">&times;</span>
    <div class="image-modal-content">
      <img id="modalImage" src="" alt="Receipt Image">
    </div>
  </div>

  <!-- Details Modal -->
  <div id="detailsModal" class="image-modal">
    <span class="close-modal" onclick="closeDetailsModal()">&times;</span>
    <div class="image-modal-content" style="max-width:700px">
      <div class="details-modal-card">
        <h3>Order Details</h3>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
          <div>
            <strong>Order ID</strong>
            <div id="d_id"></div>
          </div>
          <div>
            <strong>Payment</strong>
            <div id="d_payment"></div>
          </div>
          <div>
            <strong>Customer</strong>
            <div id="d_name"></div>
          </div>
          <div>
            <strong>Email</strong>
            <div id="d_email"></div>
          </div>
          <div>
            <strong>Phone</strong>
            <div id="d_phone"></div>
          </div>
          <div>
            <strong>Location</strong>
            <div id="d_location"></div>
          </div>
          <div>
            <strong>Product names</strong>
            <div id="d_item"></div>
          </div>
          <div>
            <strong>Quantity</strong>
            <div id="d_qty"></div>
          </div>
          <div>
            <strong>Total</strong>
            <div id="d_total"></div>
          </div>
          <div>
            <strong>Status</strong>
            <div id="d_status"></div>
          </div>
        </div>
        <div id="gcashSection" style="margin-top:12px;display:none">
          <h4 class="gcash-section-title"><i class="fas fa-mobile-alt"></i> Gcash Payment Details</h4>
          <div>
            <strong>Reference Number</strong>
            <div id="d_ref" class="reference-number" style="display:inline-block"></div>
          </div>
          <div id="receiptContainer" style="margin-top:8px">
            <strong>Proof of Receipt</strong>
            <div>
              <div id="receiptImageContainer" style="margin-top:8px;display:none">
                <img id="d_receipt_img" src="" alt="Gcash Receipt" style="max-width:240px;height:auto;border:1px solid #eee;border-radius:6px;cursor:zoom-in" onclick="openImageModal(this.src)">
              </div>
            </div>
          </div>
        </div>
        
      </div>
    </div>
  </div>
@endsection

@section('scripts')
<script>
  // Define functions globally immediately
  function openImageModal(imageSrc) {
    console.log('Opening modal with image:', imageSrc);
    const modal = document.getElementById('imageModal');
    const modalImg = document.getElementById('modalImage');
    
    if (!modal || !modalImg) {
      console.error('Modal elements not found');
      alert('Error: Could not open image viewer');
      return false;
    }
    
    // Set the image source
    modalImg.src = imageSrc;
    modalImg.onload = function() {
      console.log('Image loaded successfully');
    };
    modalImg.onerror = function() {
      console.error('Error loading image:', imageSrc);
      alert('Error loading image. Please check if the file exists.');
    };
    
    // Show modal
    modal.style.display = 'block';
    document.body.style.overflow = 'hidden';
    return false;
  }

  function closeImageModal() {
    const modal = document.getElementById('imageModal');
    if (modal) {
      modal.style.display = 'none';
      document.body.style.overflow = 'auto';
    }
  }

  // Make functions globally available
  window.openImageModal = openImageModal;
  window.closeImageModal = closeImageModal;

  // Lightweight toast notification (no dependencies)
  function showToast(message, type) {
    var container = document.getElementById('toastContainer');
    if (!container) {
      container = document.createElement('div');
      container.id = 'toastContainer';
      container.className = 'toast-container';
      document.body.appendChild(container);
    }
    var toast = document.createElement('div');
    toast.className = 'toast' + (type ? ' ' + type : '');
    toast.textContent = message;
    container.appendChild(toast);
    setTimeout(function(){
      try { toast.remove(); } catch(e) { if (container) container.innerHTML = ''; }
    }, 1800);
  }

  // Initialize when DOM is ready
  (function() {
    function initModalHandlers() {
      // Close modal when clicking on the close button
      const closeBtn = document.querySelector('.close-modal');
      if (closeBtn) {
        closeBtn.onclick = function(e) {
          e.stopPropagation();
          closeImageModal();
        };
      }

      // Close modal when clicking outside the image
      const modal = document.getElementById('imageModal');
      if (modal) {
        modal.onclick = function(event) {
          if (event.target === modal || event.target.id === 'imageModal') {
            closeImageModal();
          }
        };
        
        // Prevent closing when clicking on the image itself
        const modalImg = document.getElementById('modalImage');
        if (modalImg) {
          modalImg.onclick = function(e) {
            e.stopPropagation();
          };
        }
      }

      // Close modal with Escape key
      document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
          closeImageModal();
        }
      });
    }

    // Run immediately if DOM is already loaded, otherwise wait
    if (document.readyState === 'loading') {
      document.addEventListener('DOMContentLoaded', initModalHandlers);
    } else {
      initModalHandlers();
    }
  })();

  // Details modal logic
  function openDetailsModal(btn) {
    const d = {
      id: btn.getAttribute('data-id') || '',
      name: btn.getAttribute('data-name') || '',
      email: btn.getAttribute('data-email') || '',
      phone: btn.getAttribute('data-phone') || '',
      item: btn.getAttribute('data-products') || btn.getAttribute('data-item') || '',
      location: btn.getAttribute('data-location') || '',
      qty: btn.getAttribute('data-qty') || '',
      total: btn.getAttribute('data-total') || '',
      payment: btn.getAttribute('data-payment') || '',
      ref: btn.getAttribute('data-ref') || '',
      receipt: btn.getAttribute('data-receipt') || '',
      hasReceipt: btn.getAttribute('data-has-receipt') === '1',
      status: (btn.getAttribute('data-status') || 'pending')
    };

    // Populate fields
    document.getElementById('d_id').textContent = d.id;
    document.getElementById('d_name').textContent = d.name;
    document.getElementById('d_email').textContent = d.email;
    document.getElementById('d_phone').textContent = d.phone;
    document.getElementById('d_location').textContent = d.location || '—';
    document.getElementById('d_item').textContent = d.item;
    document.getElementById('d_qty').textContent = d.qty;
    document.getElementById('d_total').textContent = '₱' + d.total;
    document.getElementById('d_payment').textContent = d.payment;
    document.getElementById('d_status').textContent = d.status.toUpperCase();

    // GCash section
    const gcashSection = document.getElementById('gcashSection');
    if (d.payment.toLowerCase() === 'gcash') {
        gcashSection.style.display = 'block';
        document.getElementById('d_ref').textContent = d.ref || 'N/A';
        
        const receiptContainer = document.getElementById('receiptImageContainer');
        const receiptImg = document.getElementById('d_receipt_img');
        
        if (d.hasReceipt && d.receipt) {
            receiptContainer.style.display = 'block';
            receiptImg.src = d.receipt;
        } else {
            receiptContainer.style.display = 'none';
        }
    } else {
        gcashSection.style.display = 'none';
    }

    // Show details modal
    document.getElementById('detailsModal').style.display = 'block';
    document.body.style.overflow = 'hidden';
  }

  function closeDetailsModal() {
    document.getElementById('detailsModal').style.display = 'none';
    document.body.style.overflow = 'auto';
  }
  window.closeDetailsModal = closeDetailsModal;

  // Pagination and Filtering logic
  document.addEventListener('DOMContentLoaded', function() {
    const table = document.getElementById('paymentsTable');
    if (!table) return;

    const tbody = table.querySelector('tbody');
    const rows = Array.from(tbody.querySelectorAll('tr'));
    const itemsPerPage = 10;
    let currentPage = 1;
    let currentFilter = 'approved'; // Default filter
    let searchTerm = '';

    // Filter tabs
    const tabs = document.querySelectorAll('.payments-tab');
    tabs.forEach(tab => {
      tab.addEventListener('click', () => {
        tabs.forEach(t => t.classList.remove('active'));
        tab.classList.add('active');
        currentFilter = tab.getAttribute('data-filter');
        currentPage = 1;
        renderTable();
      });
    });

    // Search input
    const searchInput = document.getElementById('paymentsSearch');
    if (searchInput) {
      searchInput.addEventListener('keyup', (e) => {
        searchTerm = e.target.value.toLowerCase();
        currentPage = 1;
        renderTable();
      });
    }

    function renderTable() {
      // Filter rows
      const filteredRows = rows.filter(row => {
        const status = row.getAttribute('data-payment-status');
        const text = row.textContent.toLowerCase();
        
        // Apply status filter
        if (currentFilter && status !== currentFilter) return false;
        
        // Apply search filter
        if (searchTerm && !text.includes(searchTerm)) return false;
        
        return true;
      });

      // Pagination
      const totalPages = Math.ceil(filteredRows.length / itemsPerPage);
      const start = (currentPage - 1) * itemsPerPage;
      const end = start + itemsPerPage;
      const pageRows = filteredRows.slice(start, end);

      // Hide all rows first
      rows.forEach(row => row.style.display = 'none');
      
      // Show filtered and paged rows
      pageRows.forEach(row => row.style.display = '');

      // Render pagination controls
      const paginationContainer = document.getElementById('paymentsPagination');
      paginationContainer.innerHTML = '';

      if (totalPages > 1) {
        const prevBtn = document.createElement('button');
        prevBtn.className = 'pagination-btn';
        prevBtn.innerHTML = '<i class="fas fa-chevron-left"></i>';
        prevBtn.disabled = currentPage === 1;
        prevBtn.onclick = () => { if (currentPage > 1) { currentPage--; renderTable(); } };
        paginationContainer.appendChild(prevBtn);

        const pageInfo = document.createElement('span');
        pageInfo.className = 'pagination-page';
        pageInfo.textContent = currentPage;
        paginationContainer.appendChild(pageInfo);

        const nextBtn = document.createElement('button');
        nextBtn.className = 'pagination-btn';
        nextBtn.innerHTML = '<i class="fas fa-chevron-right"></i>';
        nextBtn.disabled = currentPage === totalPages;
        nextBtn.onclick = () => { if (currentPage < totalPages) { currentPage++; renderTable(); } };
        paginationContainer.appendChild(nextBtn);
      }
    }

    // Initial render
    renderTable();
  });
</script>
@endsection
