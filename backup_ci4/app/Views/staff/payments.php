<?= $this->extend('staff/layout') ?>

<?= $this->section('title') ?>Payment Details<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
  :root {
    --primary-color: rgb(113, 36, 36);
    --card-bg: #fff;
    --shadow: 0 4px 8px rgba(0,0,0,0.1);
    --border-radius: 10px;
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
    border: 1px solid #eee;
    transition: transform 0.2s;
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
    background: #fafafa;
    padding: 15px;
    border-radius: var(--border-radius);
    border: 1px solid #ddd;
  }

  .detail-section h3 {
    margin-top: 0;
    font-size: 16px;
    color: #333;
    margin-bottom: 10px;
    font-weight: bold;
  }

  .detail-row {
    display: flex;
    justify-content: space-between;
    margin: 8px 0;
    font-size: 14px;
  }

  .gcash-details {
    background: #e0f7fa;
    border: 1px solid #00acc1;
    padding: 10px;
    border-radius: var(--border-radius);
    margin-top: 10px;
    position: relative;
    z-index: 1;
  }

  .gcash-details h4 {
    margin: 0 0 8px;
    color: #006064;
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
    background: #fff;
    padding: 6px 10px;
    border-radius: 5px;
    font-family: 'Courier New', monospace;
    font-size: 13px;
    font-weight: bold;
    color: #006064;
    margin: 5px 0;
    border: 1px solid #00acc1;
    display: inline-block;
  }

  .receipt-link {
    margin-top: 8px;
  }

  .receipt-image-thumbnail {
    cursor: pointer;
    display: inline-block;
    margin-top: 6px;
    border: 2px solid #00acc1;
    border-radius: 6px;
    overflow: hidden;
    transition: transform 0.2s, box-shadow 0.2s;
    background: #fff;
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
    color: #666;
    font-size: 18px;
  }

  .payment-badge {
    display: inline-block;
    padding: 5px 12px;
    border-radius: 5px;
    font-weight: bold;
    font-size: 12px;
    margin-left: 10px;
  }

  .badge-gcash {
    background-color: #00acc1;
    color: white;
  }

  .badge-cod {
    background-color: #6c757d;
    color: white;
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
  .pagination-btn { padding:8px 12px; border:none; border-radius:8px; background:#f1f1f1; color:var(--primary-color); cursor:pointer; box-shadow:0 2px 4px rgba(0,0,0,0.08); }
  .pagination-btn[disabled] { color:#9aa0a6; background:#f7f7f7; cursor:not-allowed; box-shadow:none; }
  .pagination-page { padding:8px 12px; min-width:36px; text-align:center; border-radius:8px; background:var(--primary-color); color:#fff; font-weight:600; box-shadow:0 2px 4px rgba(0,0,0,0.15); }
  /* Toast notifications (no external library) */
  .toast-container { position: fixed; top: 12px; right: 12px; z-index: 9999; display: flex; flex-direction: column; gap: 8px; }
  .toast { background: rgba(51,51,51,0.95); color:#fff; padding: 8px 12px; border-radius: 8px; box-shadow: 0 2px 6px rgba(0,0,0,0.2); font-weight: 600; }
  .toast.success { background: #28a745; }
  .toast.warning { background: #dc3545; }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
  <h1>Payment Details</h1>

  <?php
    $gcashOrders = array_filter(($orders?? []), function($o) {
      if (!isset($o['payment']) || $o['payment'] !== 'Gcash') return false;
      $ps = strtolower($o['payment_status'] ?? 'pending');
      return in_array($ps, ['approved','declined'], true);
    });
  ?>

  <?php if (empty($gcashOrders)): ?>
    <div class="no-payments">
      <i class="fas fa-credit-card" style="font-size: 48px; margin-bottom: 15px; color: #ccc;"></i>
      <p>No GCash payments available.</p>
    </div>
  <?php else: ?>
    <div class="table-card" style="background:#fff;padding:16px;border-radius:10px;box-shadow:var(--shadow);border:1px solid #eee">
      <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:12px">
        <h2 style="margin:0;color:var(--primary-color);font-size:18px">GCash Payments</h2>
        <input type="text" id="paymentsSearch" class="table-search" placeholder="Search..." style="padding:8px 10px;border:1px solid #ddd;border-radius:6px;width:220px">
      </div>
      <div class="table-container">
        <div class="payments-tabs" id="paymentsTabs">
          <button class="payments-tab tab-approved active" data-filter="approved" type="button">Approved</button>
          <button class="payments-tab tab-declined" data-filter="declined" type="button">Declined</button>
        </div>
        <table id="paymentsTable" class="table" style="width:100%;border-collapse:collapse">
          <thead>
            <tr style="background:#fafafa">
              <th style="padding:10px;border:1px solid #eee;text-align:left">ID</th>
              <th style="padding:10px;border:1px solid #eee;text-align:left">Customer</th>
              <th style="padding:10px;border:1px solid #eee;text-align:left">Email</th>
              <th style="padding:10px;border:1px solid #eee;text-align:left">Phone</th>
              <th style="padding:10px;border:1px solid #eee;text-align:right">Qty</th>
              <th style="padding:10px;border:1px solid #eee;text-align:right">Total</th>
              <th style="padding:10px;border:1px solid #eee;text-align:left">Payment</th>
              <th style="padding:10px;border:1px solid #eee;text-align:left">Status</th>
              <th style="padding:10px;border:1px solid #eee;text-align:center">Action</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($gcashOrders as $order): ?>
              <?php 
                $receiptFilename = $order['gcash_receipt'] ?? '';
                $receiptPath = $receiptFilename ? base_url('uploads/receipts/' . $receiptFilename) : '';
                $receiptFullPath = $receiptFilename ? (ROOTPATH . 'public/uploads/receipts/' . $receiptFilename) : '';
                $hasReceipt = $receiptFilename && file_exists($receiptFullPath);
              ?>
              <tr data-payment-status="<?= esc(strtolower($order['payment_status'] ?? 'pending')) ?>">
                <td style="padding:10px;border:1px solid #eee;"><?= (int)$order['id'] ?></td>
                <td style="padding:10px;border:1px solid #eee;"><?= esc($order['name']) ?></td>
                <td style="padding:10px;border:1px solid #eee;"><?= esc($order['email']) ?></td>
                <td style="padding:10px;border:1px solid #eee;"><?= esc($order['phone']) ?></td>
                <td style="padding:10px;border:1px solid #eee;text-align:right;"><?= (int)($order['quantity'] ?? 0) ?></td>
                <td style="padding:10px;border:1px solid #eee;text-align:right;">₱<?= number_format((float)($order['total'] ?? 0), 2) ?></td>
                <td style="padding:10px;border:1px solid #eee;">
                  <span class="payment-badge badge-gcash">Gcash</span>
                </td>
                <?php 
                  // Payment status (GCash only page)
                  $psKey = strtolower($order['payment_status'] ?? 'pending');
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
                ?>
                <td style="padding:10px;border:1px solid #eee;">
                  <span class="status-badge <?= $psBadgeClass ?>"><?= esc($psLabel) ?></span>
                </td>
                <td style="padding:10px;border:1px solid #eee;text-align:center;">
                  <button 
                    class="btn btn-primary" 
                    style="padding:6px 10px;border:none;border-radius:6px;background:var(--primary-color);color:#fff;cursor:pointer" 
                    onclick="openDetailsModal(this)"
                    data-id="<?= htmlspecialchars((string)$order['id'], ENT_QUOTES, 'UTF-8') ?>"
                    data-name="<?= htmlspecialchars((string)$order['name'], ENT_QUOTES, 'UTF-8') ?>"
                    data-email="<?= htmlspecialchars((string)$order['email'], ENT_QUOTES, 'UTF-8') ?>"
                    data-phone="<?= htmlspecialchars((string)$order['phone'], ENT_QUOTES, 'UTF-8') ?>"
                    data-item="<?= htmlspecialchars((string)$order['item'], ENT_QUOTES, 'UTF-8') ?>"
                    data-products="<?= htmlspecialchars((string)($order['products'] ?? $order['items'] ?? $order['item']), ENT_QUOTES, 'UTF-8') ?>"
                    data-location="<?= htmlspecialchars((string)($order['location'] ?? $order['address'] ?? $order['customer_address'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                    data-qty="<?= htmlspecialchars((string)($order['quantity'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                    data-total="<?= htmlspecialchars(number_format((float)($order['total'] ?? 0), 2), ENT_QUOTES, 'UTF-8') ?>"
                    data-payment="<?= htmlspecialchars((string)$order['payment'], ENT_QUOTES, 'UTF-8') ?>"
                    data-ref="<?= htmlspecialchars((string)($order['gcash_reference'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                    data-receipt="<?= htmlspecialchars((string)$receiptPath, ENT_QUOTES, 'UTF-8') ?>"
                    data-has-receipt="<?= $hasReceipt ? '1' : '0' ?>"
                    data-status="<?= htmlspecialchars((string)($order['payment_status'] ?? 'pending'), ENT_QUOTES, 'UTF-8') ?>"
                  >
                    View details
                  </button>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
        <div id="paymentsPagination" class="pagination-controls"></div>
      </div>
    </div>
  <?php endif; ?>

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
      <div style="background:#fff;border-radius:8px;padding:16px;width:100%;">
        <h3 style="margin-top:0;color:#333">Order Details</h3>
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
          <h4 style="margin:0 0 8px;color:#006064"><i class="fas fa-mobile-alt"></i> Gcash Payment Details</h4>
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
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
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
    // Status mapping and display
    const statusMap = {
      'pending': 'Pending',
      'approved': 'Approved',
      'declined': 'Declined'
    };
    const statusLabel = statusMap[(d.status || '').toLowerCase()] || (d.status || '—');
    const dStatusEl = document.getElementById('d_status');
    if (dStatusEl) dStatusEl.textContent = statusLabel;

    // Prepare status form (GCash only)
    const orderIdInput = document.getElementById('status_order_id');
    const form = document.getElementById('statusForm');
    if (orderIdInput) orderIdInput.value = d.id;
    if (form) {
      const base = form.getAttribute('data-action-base') || form.action;
      // Ensure the route carries the ID: /staff/payments/update-payment-status/{id}
      form.action = base.replace(/\/$/, '') + '/' + encodeURIComponent(d.id);
      // Only show actions for Gcash payments
      const isGcash = (d.payment === 'Gcash');
      form.style.display = isGcash ? 'flex' : 'none';
    }

    // Enable/disable action buttons based on payment_status
    const acceptBtn = document.getElementById('btnAccept');
    const declineBtn = document.getElementById('btnDecline');
    const isGcash = (d.payment === 'Gcash');
    const isPending = String(d.status || 'pending').toLowerCase() === 'pending';
    [acceptBtn, declineBtn].forEach(function(btn){
      if (!btn) return;
      if (isGcash && isPending) {
        btn.disabled = false;
        btn.style.opacity = '';
        btn.style.cursor = 'pointer';
        btn.classList && btn.classList.remove('disabled');
      } else {
        btn.disabled = true;
        btn.style.opacity = '0.5';
        btn.style.cursor = 'not-allowed';
        btn.classList && btn.classList.add('disabled');
      }
    });

    // Reattach handlers defensively (disabled buttons won't trigger)
    if (acceptBtn) acceptBtn.onclick = function(){ submitStatus('approved'); };
    if (declineBtn) declineBtn.onclick = function(){ submitStatus('declined'); };

    const gcashSection = document.getElementById('gcashSection');
    const refEl = document.getElementById('d_ref');
    const receiptImageContainer = document.getElementById('receiptImageContainer');
    const receiptImg = document.getElementById('d_receipt_img');
    if (d.payment === 'Gcash') {
      gcashSection.style.display = 'block';
      refEl.textContent = d.ref || '—';
      if (d.hasReceipt && d.receipt) {
        // Show inline receipt image by default
        if (receiptImg && receiptImageContainer) {
          receiptImg.src = d.receipt;
          receiptImageContainer.style.display = 'block';
        }
      } else {
        if (receiptImageContainer) receiptImageContainer.style.display = 'none';
      }
    } else {
      gcashSection.style.display = 'none';
      if (receiptImageContainer) receiptImageContainer.style.display = 'none';
    }

    const modal = document.getElementById('detailsModal');
    if (modal) {
      modal.style.display = 'block';
      document.body.style.overflow = 'hidden';
    }
  }

  function submitStatus(newStatus) {
    const statusInput = document.getElementById('status_value');
    const form = document.getElementById('statusForm');
    if (!form || !statusInput) return;
    statusInput.value = newStatus;
    // Show a simple notification and proceed with submission
    try {
      showToast(newStatus === 'approved' ? 'Submitting approval…' : 'Submitting decline…', newStatus === 'approved' ? 'success' : 'warning');
    } catch(e) { /* ignore toast errors */ }
    form.submit();
  }

  // Attach handlers for accept/decline
  (function attachStatusHandlers(){
    function init() {
      const acceptBtn = document.getElementById('btnAccept');
      const declineBtn = document.getElementById('btnDecline');
      if (acceptBtn) acceptBtn.onclick = function(){ submitStatus('approved'); };
      if (declineBtn) declineBtn.onclick = function(){ submitStatus('declined'); };
    }
    if (document.readyState === 'loading') {
      document.addEventListener('DOMContentLoaded', init);
    } else {
      init();
    }
  })();

  function closeDetailsModal() {
    const modal = document.getElementById('detailsModal');
    if (modal) {
      modal.style.display = 'none';
      document.body.style.overflow = 'auto';
    }
  }

  // Expose globally
  window.openDetailsModal = openDetailsModal;
  window.closeDetailsModal = closeDetailsModal;
  // Unified filtering: tabs (status) + search input
  (function initPaymentsFilters(){
    var tabsEl = document.getElementById('paymentsTabs');
    var table = document.getElementById('paymentsTable');
    var searchEl = document.getElementById('paymentsSearch');
    if(!table) return;
    var active = tabsEl ? tabsEl.querySelector('.payments-tab.active') : null;
    var filters = {
      status: ((active && active.getAttribute('data-filter')) || 'approved').toLowerCase(),
      search: ''
    };

    function applyAll(){
      var rows = table.querySelectorAll('tbody tr');
      rows.forEach(function(row){
        var ps = (row.getAttribute('data-payment-status') || '').toLowerCase();
        var matchesStatus = (ps === filters.status);
        var matchesSearch = true;
        if (filters.search) {
          var text = (row.textContent || '').toLowerCase();
          matchesSearch = text.indexOf(filters.search) !== -1;
        }
        var show = (matchesStatus && matchesSearch);
        row.style.display = show ? '' : 'none';
      });
      // Refresh pagination after filter/search changes
      if (window.paymentsPagination && typeof window.paymentsPagination.render === 'function') {
        window.paymentsPagination.render();
      }
    }

    if (tabsEl) {
      tabsEl.addEventListener('click', function(e){
        var t = e.target;
        if(!t.classList.contains('payments-tab')) return;
        filters.status = (t.getAttribute('data-filter') || filters.status).toLowerCase();
        tabsEl.querySelectorAll('.payments-tab').forEach(function(btn){ btn.classList.remove('active'); });
        t.classList.add('active');
        applyAll();
      });
    }

    if (searchEl) {
      var handler = function(){
        filters.search = (searchEl.value || '').trim().toLowerCase();
        applyAll();
      };
      searchEl.addEventListener('input', handler);
      searchEl.addEventListener('change', handler);
    }

    applyAll();
    // Expose for other scripts (optional)
    window.paymentsFilters = filters;
    window.paymentsApplyFilters = applyAll;
  })();

  // Simple client-side pagination integrated with filters
  (function initPaymentsPagination(){
    var table = document.getElementById('paymentsTable');
    var container = document.getElementById('paymentsPagination');
    if(!table || !container) return;
    var rowsPerPage = 10;
    var currentPage = 1;

    function getVisibleRows(){
      var rows = Array.from(table.querySelectorAll('tbody tr'));
      return rows.filter(function(row){ return row.style.display !== 'none'; });
    }

    function render(){
      var rows = getVisibleRows();
      var total = rows.length;
      var totalPages = Math.max(1, Math.ceil(total / rowsPerPage));
      if (currentPage > totalPages) currentPage = totalPages;

      // Apply page visibility
      rows.forEach(function(row, idx){
        var start = (currentPage - 1) * rowsPerPage;
        var end = start + rowsPerPage;
        var show = (idx >= start && idx < end);
        row.style.display = show ? '' : 'none';
      });

      // Build controls
      container.innerHTML = '';
      var prev = document.createElement('button');
      prev.type = 'button';
      prev.textContent = 'Prev';
      prev.className = 'pagination-btn';
      prev.disabled = currentPage <= 1;
      prev.onclick = function(){ if(currentPage > 1){ currentPage--; render(); } };

      var pageBadge = document.createElement('span');
      pageBadge.className = 'pagination-page';
      pageBadge.textContent = String(currentPage);

      var next = document.createElement('button');
      next.type = 'button';
      next.textContent = 'Next';
      next.className = 'pagination-btn';
      next.disabled = currentPage >= totalPages;
      next.onclick = function(){ if(currentPage < totalPages){ currentPage++; render(); } };

      container.appendChild(prev);
      container.appendChild(pageBadge);
      container.appendChild(next);
    }

    function reset(){ currentPage = 1; render(); }

    // Expose to filters
    window.paymentsPagination = { render: reset };

    // Initial render after a short delay in case filters run first
    if (document.readyState === 'loading') {
      document.addEventListener('DOMContentLoaded', function(){ reset(); });
    } else {
      reset();
    }
  })();
<?= $this->endSection() ?>

