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
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
  <h1>Payment Details</h1>

  <?php if (empty($orders)): ?>
    <div class="no-payments">
      <i class="fas fa-credit-card" style="font-size: 48px; margin-bottom: 15px; color: #ccc;"></i>
      <p>No orders with payment information available.</p>
    </div>
  <?php else: ?>
    <?php foreach ($orders as $order): ?>
      <div class="payment-card">
        <h2>
          Order #<?= $order['id'] ?>
          <?php if ($order['payment'] === 'Gcash'): ?>
            <span class="payment-badge badge-gcash">Gcash</span>
          <?php else: ?>
            <span class="payment-badge badge-cod"><?= esc($order['payment']) ?></span>
          <?php endif; ?>
        </h2>

        <div class="details-grid">
          <div class="detail-section">
            <h3>👤 Customer Info</h3>
            <div class="detail-row"><span>Name:</span><span><?= esc($order['name']) ?></span></div>
            <div class="detail-row"><span>Email:</span><span><?= esc($order['email']) ?></span></div>
            <div class="detail-row"><span>Phone:</span><span><?= esc($order['phone']) ?></span></div>
          </div>
          <div class="detail-section">
            <h3>📦 Order Info</h3>
            <div class="detail-row"><span>Product:</span><span><?= esc($order['item']) ?></span></div>
            <div class="detail-row"><span>Quantity:</span><span><?= esc($order['quantity']) ?></span></div>
            <div class="detail-row"><span>Total:</span><span>₱<?= number_format($order['total'], 2) ?></span></div>
            <div class="detail-row"><span>Payment:</span><span><?= esc($order['payment']) ?></span></div>
          </div>
        </div>

        <?php if ($order['payment'] === 'Gcash' && (!empty($order['gcash_reference']) || !empty($order['gcash_receipt']))): ?>
          <div class="gcash-details">
            <h4><i class="fas fa-mobile-alt"></i> Gcash Payment Details</h4>
            
            <?php if (!empty($order['gcash_reference'])): ?>
              <div>
                <strong>Reference Number:</strong>
                <span class="reference-number"><?= esc($order['gcash_reference']) ?></span>
              </div>
            <?php endif; ?>

            <?php if (!empty($order['gcash_receipt'])): ?>
              <div class="receipt-link">
                <strong>Proof of Receipt:</strong>
                <?php 
                  $receiptFilename = $order['gcash_receipt'];
                  $receiptPath = base_url('uploads/receipts/' . $receiptFilename);
                  $receiptFullPath = ROOTPATH . 'public/uploads/receipts/' . $receiptFilename;
                  
                  if (file_exists($receiptFullPath)):
                    $escapedPath = htmlspecialchars($receiptPath, ENT_QUOTES, 'UTF-8');
                ?>
                  <div class="receipt-image-thumbnail" 
                       onclick="openImageModal('<?= $escapedPath ?>'); return false;"
                       title="Click to view full size image">
                    <img src="<?= $escapedPath ?>" alt="Gcash Receipt">
                  </div>
                <?php else: ?>
                  <p style="color: #d9534f; margin-top: 5px; font-size: 12px;">
                    Receipt image not found: <?= htmlspecialchars($receiptFilename, ENT_QUOTES, 'UTF-8') ?>
                  </p>
                <?php endif; ?>
              </div>
            <?php endif; ?>
          </div>
        <?php endif; ?>
      </div>
    <?php endforeach; ?>
  <?php endif; ?>

  <!-- Image Modal -->
  <div id="imageModal" class="image-modal">
    <span class="close-modal" onclick="closeImageModal()">&times;</span>
    <div class="image-modal-content">
      <img id="modalImage" src="" alt="Receipt Image">
    </div>
  </div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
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
</script>
<?= $this->endSection() ?>

