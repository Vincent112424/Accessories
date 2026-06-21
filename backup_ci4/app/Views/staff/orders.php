<?= $this->extend('staff/layout') ?>

<?= $this->section('title') ?>Manage Orders<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
<style>
  :root { --primary-color: rgb(113, 36, 36); --secondary-color: rgb(113, 36, 36); --card-bg:#fff; --shadow:0 4px 8px rgba(0,0,0,0.1); --border-radius: 10px; }
  .tabs { display:flex; justify-content:space-around; background:#fff; border-radius:var(--border-radius); box-shadow:var(--shadow); margin-bottom:20px; overflow-x:auto; }
  .tab { flex:1; text-align:center; padding:12px; cursor:pointer; font-weight:bold; color:#555; transition: all .3s; }
  .tab:hover { background:#f0f0f0; }
  .tab.active { color: var(--secondary-color); border-bottom:3px solid var(--secondary-color); background:#fafafa; }
  .transaction { background: var(--card-bg); padding:20px; margin-bottom:20px; border-radius:var(--border-radius); box-shadow:var(--shadow); border:1px solid #eee; transition: transform .2s; }
  .transaction:hover { transform: scale(1.01); }
  .transaction h2 { margin:0 0 15px; font-size:18px; color: var(--primary-color); }
  .details-grid { display:flex; flex-wrap:wrap; gap:20px; margin-bottom:15px; }
  .detail-section { flex:1; min-width:250px; background:#fafafa; padding:12px; border-radius:var(--border-radius); border:1px solid #ddd; }
  .detail-section h3 { margin-top:0; font-size:14px; color:#333; margin-bottom:8px; }
  .detail-row { display:flex; justify-content:space-between; margin:6px 0; font-size:14px; }
  .action-buttons { margin-top:10px; }
  .btn { padding:8px 14px; border:none; border-radius:6px; cursor:pointer; margin-right:6px; font-size:14px; font-weight:bold; transition: all .3s; }
  .btn:hover { opacity:.9; }
  .btn-ship { background:#0275d8; color:#fff; }
  .btn-receive { background:#5bc0de; color:#fff; }
  .btn-deliver { background:#5cb85c; color:#fff; }
  .btn-cancel { background: rgb(113, 36, 36); color:#fff; }
  @media (max-width:768px){ .tabs{flex-wrap:wrap;} .tab{flex:unset; min-width:120px;} .details-grid{flex-direction:column;} }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
  <h1>Manage Orders</h1>
  <div class="tabs">
    <div class="tab active" onclick="showTab(event,'toPay')">To Pay</div>
    <div class="tab" onclick="showTab(event,'toShipped')">To Shipped</div>
    <div class="tab" onclick="showTab(event,'toReceived')">To Received</div>
    <div class="tab" onclick="showTab(event,'delivered')">Delivered</div>
    <div class="tab" onclick="showTab(event,'completed')">Completed</div>
  </div>

  <?php 
    $statuses = ['toPay','toShipped','toReceived','delivered','completed'];
    foreach ($statuses as $status): ?>
    <div id="<?= $status ?>" class="transaction-box" style="<?= $status=='toPay'?'':'display:none;' ?>">
      <?php 
        $hasOrder = false;
        foreach ($orders_456 as $order): 
          if ($order['status'] == $status): 
            $hasOrder = true; ?>
            <div class="transaction">
              <h2>Order #<?= $order['id'] ?></h2>
              <div class="details-grid">
                <div class="detail-section">
                  <h3>👤 Customer Info</h3>
                  <div class="detail-row"><span>Name:</span><span><?= $order['name'] ?></span></div>
                  <div class="detail-row"><span>Email:</span><span><?= $order['email'] ?></span></div>
                  <div class="detail-row"><span>Phone:</span><span><?= $order['phone'] ?></span></div>
                </div>
                <div class="detail-section">
                  <h3>Order Info</h3>
                  <div class="detail-row"><span>Product:</span><span><?= $order['item'] ?></span></div>
                  <div class="detail-row"><span>Quantity:</span><span><?= $order['quantity'] ?></span></div>
                  <div class="detail-row"><span>Total:</span><span>₱<?= number_format($order['total'],2) ?></span></div>
                </div>
              </div>
              <div class="action-buttons">
                <form method="post" action="<?= base_url('/staff/orders/update-status/'.$order['id']) ?>">
                  <?php if ($order['status'] == 'toPay'): ?>
                    <button type="submit" name="status" value="toShipped" class="btn btn-ship">Ship</button>
                    <button type="submit" name="status" value="cancelled" class="btn btn-cancel">Cancel</button>
                  <?php elseif ($order['status'] == 'toShipped'): ?>
                    <button type="submit" name="status" value="toReceived" class="btn btn-receive">Mark as Received</button>
                    <button type="submit" name="status" value="cancelled" class="btn btn-cancel">Cancel</button>
                  <?php elseif ($order['status'] == 'toReceived'): ?>
                    <button type="submit" name="status" value="delivered" class="btn btn-deliver">Delivered</button>
                  <?php endif; ?>
                </form>
              </div>
            </div>
      <?php endif; endforeach; ?>
      <?php if (!$hasOrder): ?>
        <p>No orders under <?= ucfirst($status) ?></p>
      <?php endif; ?>
    </div>
  <?php endforeach; ?>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
  function showTab(e, tabId) {
    document.querySelectorAll('.transaction-box').forEach(box => box.style.display = "none");
    document.querySelectorAll('.tab').forEach(tab => tab.classList.remove('active'));
    document.getElementById(tabId).style.display = "block";
    e.target.classList.add('active');
  }
<?= $this->endSection() ?>