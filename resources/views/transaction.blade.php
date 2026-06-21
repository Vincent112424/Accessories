<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Order Transaction - Motorcycle Shop</title>
 
 <style>
    :root {
      --primary-color: #a855f7;
      --secondary-color: #22d3ee;
      --danger-color: #f97373;
      --background: #020617;
      --card-bg: linear-gradient(145deg, #0f172a, #1e293b);
      --border-radius: 10px;
      --shadow: 0 8px 25px rgba(168, 85, 247, 0.3);
      --font: 'Arial', sans-serif;
    }

    body {
      font-family: var(--font);
      margin: 0;
      padding: 0;
      background: #020617;
      background-image: linear-gradient(135deg, #020617 0%, #0f172a 50%, #1e293b 100%);
      min-height: 100vh;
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
      background: linear-gradient(145deg, #0f172a, #1e293b);
      border-radius: var(--border-radius);
      box-shadow: 0 10px 30px rgba(168, 85, 247, 0.3);
      margin-bottom: 20px;
      overflow-x: auto;
      border: 1px solid rgba(168, 85, 247, 0.3);
    }

    .tab {
      flex: 1;
      text-align: center;
      padding: 15px 12px;
      cursor: pointer;
      font-weight: bold;
      color: #94a3b8;
      transition: all 0.3s ease;
      position: relative;
    }

    .tab:hover {
      background: rgba(168, 85, 247, 0.1);
      color: #e5e7eb;
    }

    .tab.active {
      color: #a855f7;
      border-bottom: 3px solid #a855f7;
      background: rgba(168, 85, 247, 0.15);
      text-shadow: 0 0 10px rgba(168, 85, 247, 0.5);
    }

    /* ====== TRANSACTION CARD ====== */
    .transaction {
      background: linear-gradient(145deg, #0f172a, #1e293b);
      padding: 25px;
      margin-bottom: 20px;
      border-radius: var(--border-radius);
      box-shadow: 0 8px 25px rgba(168, 85, 247, 0.3), 
                  0 0 20px rgba(34, 211, 238, 0.2);
      border: 1px solid rgba(168, 85, 247, 0.3);
      transition: all 0.3s ease;
      width: 100%;
    }

    .transaction:hover {
      transform: translateY(-5px);
      box-shadow: 0 15px 40px rgba(168, 85, 247, 0.4),
                  0 0 30px rgba(34, 211, 238, 0.3);
      border-color: rgba(168, 85, 247, 0.5);
    }

    .transaction h2 {
      margin: 0 0 20px;
      font-size: 22px;
      color: #a855f7;
      font-weight: bold;
      text-shadow: 0 0 10px rgba(168, 85, 247, 0.5);
    }

    .details-grid {
      display: flex;
      flex-wrap: wrap;
      gap: 20px;
      margin-bottom: 15px;
    }

    .detail-section {
      flex: 1;
      min-width: 300px;
      background: rgba(30, 41, 59, 0.6);
      padding: 18px;
      border-radius: var(--border-radius);
      border: 1px solid rgba(34, 211, 238, 0.2);
      box-shadow: 0 4px 15px rgba(34, 211, 238, 0.1);
    }

    .detail-section h3 {
      margin-top: 0;
      font-size: 16px;
      color: #22d3ee;
      margin-bottom: 12px;
      font-weight: bold;
    }

    .detail-row {
      display: flex;
      justify-content: space-between;
      margin: 10px 0;
      font-size: 14px;
      padding: 6px 0;
      color: #e5e7eb;
    }

    .detail-row span:first-child {
      color: #94a3b8;
    }

    .detail-row span:last-child {
      color: #e5e7eb;
      font-weight: 600;
    }

    .transaction-box > p {
      color: #94a3b8;
      text-align: center;
      padding: 40px;
      font-size: 16px;
    }

    /* ====== BUTTONS ====== */
    .action-buttons {
      margin-top: 15px;
    }

    .action-buttons form { display: inline; }

    .btn {
      padding: 10px 20px;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      margin-right: 10px;
      font-size: 14px;
      font-weight: bold;
      transition: all 0.4s ease;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);
      position: relative;
      overflow: hidden;
    }

    .btn::before {
      content: '';
      position: absolute;
      top: 50%;
      left: 50%;
      width: 0;
      height: 0;
      border-radius: 50%;
      background: rgba(255, 255, 255, 0.2);
      transform: translate(-50%, -50%);
      transition: width 0.6s, height 0.6s;
    }

    .btn:hover::before {
      width: 300px;
      height: 300px;
    }

    .btn:hover { 
      transform: translateY(-2px);
      box-shadow: 0 6px 25px rgba(0, 0, 0, 0.4);
    }

    .btn-ship { 
      background: linear-gradient(135deg, #0ea5e9, #0284c7); 
      color: white; 
    }
    
    .btn-receive { 
      background: linear-gradient(135deg, #22d3ee, #06b6d4); 
      color: white; 
    }
    
    .btn-deliver { 
      background: linear-gradient(135deg, #10b981, #059669); 
      color: white; 
    }

    .btn-received {
      background: linear-gradient(135deg, #22c55e, #16a34a);
      color: white;
    }
    
    .btn-cancel { 
      background: linear-gradient(135deg, #f97373, #ef4444); 
      color: white; 
    }


    /* ====== RESPONSIVE ====== */
    @media (max-width: 768px) {
      .tabs { flex-wrap: wrap; }
      .tab { flex: unset; min-width: 120px; }
      .details-grid { flex-direction: column; }
    }
  </style>

  <link rel="stylesheet" href="{{ asset('header.css') }}">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>
  @include('customer.header')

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
    @php 
    $statusTabs = [
      'toPay' => ['topay'],
      'toShipped' => ['toshipped'],
      'toReceived' => ['toreceived'],
      'delivered' => ['delivered', 'await_pickup', 'waiting_for_customer_pickup_confirmation', 'waiting_customer_pickup_confirmation'],
      'completed' => ['completed'],
      'cancelled' => ['cancelled'],
    ];
    @endphp
    @foreach ($statusTabs as $status => $statusValues)
      <div id="{{ $status }}" class="transaction-box" style="{{ $status=='toPay'?'':'display:none;' }}">
        @php 
        $hasOrder = false;
        @endphp
        @foreach ($orders as $order) 
          @php
            $orderStatusNormalized = strtolower(str_replace(' ', '_', trim((string) $order->status)));
          @endphp
          @if (in_array($orderStatusNormalized, $statusValues, true))
            @php $hasOrder = true; @endphp
            <div class="transaction">
              <h2>Order #{{ $order->id }}</h2>
              <div class="details-grid">
                <div class="detail-section">
                  <h3>👤 Customer Info</h3>
                  <div class="detail-row"><span>Name:</span><span>{{ $order->name }}</span></div>
                  <div class="detail-row"><span>Email:</span><span>{{ $order->email }}</span></div>
                  <div class="detail-row"><span>Phone:</span><span>{{ $order->phone }}</span></div>
                </div>
                <div class="detail-section">
                  <h3>Order Info</h3>
                  <div class="detail-row"><span>Product:</span><span>{{ $order->item }}</span></div>
                  <div class="detail-row"><span>Quantity:</span><span>{{ $order->quantity }}</span></div>
                  <div class="detail-row"><span>Total:</span><span>₱{{ number_format($order->total,2) }}</span></div>
                </div>
              </div>

              <!-- Status update buttons - Only Cancel on To Pay for customers -->
              <div class="action-buttons">
                <form method="post" action="{{ route('order.update_status', ['id' => $order->id]) }}">
                  @csrf
                  @if ($orderStatusNormalized === 'topay')
                    <button type="submit" name="status" value="cancelled" class="btn btn-cancel">Cancel</button>
                  @elseif (in_array($orderStatusNormalized, ['delivered', 'await_pickup', 'waiting_for_customer_pickup_confirmation', 'waiting_customer_pickup_confirmation'], true))
                    <button type="submit" name="status" value="completed" class="btn btn-received">Pick Up</button>
                  @endif
                </form>
              </div>
            </div>
          @endif
        @endforeach
        @if (!$hasOrder)
          <p>No orders under {{ ucfirst($status) }}</p>
        @endif
      </div>
    @endforeach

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
