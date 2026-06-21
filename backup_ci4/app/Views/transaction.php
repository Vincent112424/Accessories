<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Order Transaction - Motorcycle Shop</title>
 
 <style>
    :root {
      --primary-color: rgb(113, 36, 36);     /* header color */
      --secondary-color: rgb(113, 36, 36);   /* active tab color */
      --background: #f5f5f5;
      --card-bg: #fff;
      --border-radius: 10px;
      --shadow: 0 4px 8px rgba(0,0,0,0.1);
      --font: 'Arial', sans-serif;
    }

    body {
      font-family: var(--font);
      margin: 0;
      padding: 0;
      background: var(--background);
    }


    .transaction-container {
      max-width: 1200px;
      margin: 20px auto;
      padding: 20px;
      width: 95%;
    }

    /* ====== TABS ====== */
    .tabs {
      display: flex;
      justify-content: space-around;
      background: white;
      border-radius: var(--border-radius);
      box-shadow: var(--shadow);
      margin-bottom: 20px;
      overflow-x: auto;
    }

    .tab {
      flex: 1;
      text-align: center;
      padding: 12px;
      cursor: pointer;
      font-weight: bold;
      color: #555;
      transition: all 0.3s;
    }

    .tab:hover {
      background: #f0f0f0;
    }

    .tab.active {
      color: var(--secondary-color);
      border-bottom: 3px solid var(--secondary-color);
      background: #fafafa;
    }

    /* ====== TRANSACTION CARD ====== */
    .transaction {
      background: var(--card-bg);
      padding: 20px;
      margin-bottom: 15px;
      border-radius: var(--border-radius);
      box-shadow: var(--shadow);
      border: 1px solid #eee;
      transition: transform 0.2s;
      width: 100%;
    }

    .transaction:hover {
      transform: scale(1.01);
    }

    .transaction h2 {
      margin: 0 0 15px;
      font-size: 20px;
      color: var(--primary-color);
      font-weight: bold;
    }

    .details-grid {
      display: flex;
      flex-wrap: wrap;
      gap: 15px;
      margin-bottom: 12px;
    }

    .detail-section {
      flex: 1;
      min-width: 300px;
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
      padding: 4px 0;
    }

    /* ====== BUTTONS ====== */
    .action-buttons {
      margin-top: 10px;
    }

    .action-buttons form { display: inline; }

    .btn {
      padding: 8px 14px;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      margin-right: 6px;
      font-size: 14px;
      font-weight: bold;
      transition: all 0.3s;
    }

    .btn:hover { opacity: 0.9; }

    .btn-ship { background: #0275d8; color: white; }
    .btn-receive { background: #5bc0de; color: white; }
    .btn-deliver { background: #5cb85c; color: white; }
    .btn-cancel { background: rgb(113, 36, 36); color: white; }


    /* ====== RESPONSIVE ====== */
    @media (max-width: 768px) {
      .tabs { flex-wrap: wrap; }
      .tab { flex: unset; min-width: 120px; }
      .details-grid { flex-direction: column; }
    }
  </style>

  <link rel="stylesheet" href="<?= base_url('header.css') ?>">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>
  <?= view('customer/header') ?>

  <div class="transaction-container">

    <!-- Tabs -->
    <div class="tabs">
      <div class="tab active" onclick="showTab('toPay')">To Pay</div>
      <div class="tab" onclick="showTab('toShipped')">To Shipped</div>
      <div class="tab" onclick="showTab('toReceived')">To Received</div>
      <div class="tab" onclick="showTab('delivered')">Delivered</div>
      <div class="tab" onclick="showTab('completed')">Completed</div>
      <div class="tab" onclick="showTab('cancelled')">Cancelled</div>
    </div>

    <!-- Orders Loop -->
    <?php 
    $statuses_123 = ['toPay','toShipped','toReceived','delivered','completed','cancelled'];
    foreach ($statuses_123 as $status): ?>
      <div id="<?= $status ?>" class="transaction-box" style="<?= $status=='toPay'?'':'display:none;' ?>">
        <?php 
        $hasOrder = false;
        foreach ($orders as $order): 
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

              <!-- Status update buttons - Only Cancel on To Pay for customers -->
              <div class="action-buttons">
                <form method="post" action="<?= base_url('/order/update-status/'.$order['id']) ?>">
                  <?php if ($order['status'] == 'toPay'): ?>
                    <button type="submit" name="status" value="cancelled" class="btn btn-cancel">Cancel</button>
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

  </div>

  <script>
    function showTab(tabId) {
      document.querySelectorAll('.transaction-box').forEach(box => box.style.display = "none");
      document.querySelectorAll('.tab').forEach(tab => tab.classList.remove('active'));
      document.getElementById(tabId).style.display = "block";
      event.target.classList.add('active');
    }
  </script>
</body>
</html>
