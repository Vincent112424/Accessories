<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Purchase History - Motorcycle Shop</title>
    <link rel="stylesheet" href="{{ asset('history.css') }}">
    <link rel="stylesheet" href="{{ asset('header.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { 
            font-family: Arial, sans-serif; 
            margin: 0; 
            padding: 0; 
            background: #020617;
            background-image: linear-gradient(135deg, #020617 0%, #0f172a 50%, #1e293b 100%);
            min-height: 100vh;
        }
        .history-container { 
            max-width: 1900px; 
            margin: 40px auto; 
            background: linear-gradient(145deg, #0f172a, #1e293b); 
            padding: 30px; 
            border-radius: 15px; 
            box-shadow: 0 20px 60px rgba(168, 85, 247, 0.3), 
                        0 0 40px rgba(34, 211, 238, 0.2);
            border: 1px solid rgba(168, 85, 247, 0.3);
        }
        .history-header { 
            text-align: center; 
            margin-bottom: 30px; 
        }
        .history-header h1 { 
            color: #a855f7; 
            font-size: 36px;
            text-shadow: 0 0 20px rgba(168, 85, 247, 0.5);
            margin-bottom: 10px;
        }
        .history-header p {
            color: #e5e7eb;
            font-size: 16px;
        }
        table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-top: 20px; 
            table-layout: fixed; 
            overflow: hidden;
            border-radius: 10px;
        }
        th, td { 
            border: 1px solid rgba(168, 85, 247, 0.2); 
            padding: 10px 10px; 
            text-align: center; 
            word-wrap: break-word; 
        }
        th { 
            background: linear-gradient(135deg, #a855f7, #ec4899); 
            color: #fff; 
            font-weight: bold;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
            font-size: 14px;
        }
        tr { 
            background: rgba(30, 41, 59, 0.6);
            transition: all 0.3s ease;
        }
        tr:nth-child(even) { 
            background: rgba(15, 23, 42, 0.6); 
        }
        tr:hover {
            background: rgba(168, 85, 247, 0.15);
            transform: scale(1.01);
            box-shadow: 0 4px 15px rgba(168, 85, 247, 0.3);
        }
        td {
            color: #e5e7eb;
        }
        .empty-msg { 
            text-align: center; 
            padding: 40px; 
            color: #94a3b8; 
            font-size: 16px;
        }
        .delete-btn { 
            background: linear-gradient(135deg, #a855f7, #ec4899); 
            color: white; 
            padding: 5px 9px; 
            border: none; 
            border-radius: 8px; 
            cursor: pointer; 
            font-size: 11px;
            text-decoration: none;   
            display: inline-block;
            font-weight: bold;
            transition: all 0.3s ease;
            box-shadow: 0 3px 10px rgba(168, 85, 247, 0.35);
            position: relative;
            overflow: hidden;
            min-width: 70px;
        }
        .delete-btn::before {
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
        .delete-btn:hover::before {
            width: 300px;
            height: 300px;
        }
        .delete-btn:hover { 
            background: linear-gradient(135deg, #ef4444, #dc2626); 
            text-decoration: none;
            transform: translateY(-2px);
            box-shadow: 0 6px 25px rgba(239, 68, 68, 0.5);
        }
        .action-cell { display:flex; flex-direction:column; gap:6px; align-items:center; justify-content:center; }
    </style>
</head>
<body>

    @include('customer.header')

    <!-- ✅ History Content -->
    <div class="history-container">
        <div class="history-header">
            <h1>PURCHASE HISTORY</h1>
            <p>Assigned, Delivered, and Completed orders for your account.</p>
        </div>

        <table id="historyTable">
            <thead>
                <tr>
                    <th>Order #</th>
                    <th>Customer</th>
                    <th>Phone #</th>
                    <th>Email</th>
                    <th>Address</th>
                    <th>Item</th>
                    <th>Quantity</th>
                    <th>Payment</th>
                    <th>Subtotal</th>
                    <th>Tax</th>
                    <th>Total</th>
                    <th>Order Date</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @if ($orders->count() > 0)
                    @foreach ($orders as $order)
                        <tr>
                            <td>{{ $order->id }}</td>
                            <td>{{ $order->name }}</td>
                            <td>{{ $order->phone }}</td>
                            <td>{{ $order->email }}</td>
                            <td>{{ $order->address }}</td>
                            <td>{{ $order->item }}</td>
                            <td>{{ $order->quantity }}</td>
                            <td>{{ $order->payment }}</td>
                            <td>{{ $order->subtotal }}</td>
                            <td>{{ $order->tax }}</td>
                            <td>{{ $order->total }}</td>
                            <td class="date-cell">
                                <div>{{ \Carbon\Carbon::parse($order->created_at)->timezone('Asia/Manila')->format('d M Y h:i A') }}</div>
                            </td>
                            <td>
                                @php
                                    $statusRaw = strtolower((string)($order->status ?? ''));
                                    $statusLabel = in_array($statusRaw, ['delivered', 'completed'], true)
                                        ? 'Already Delivered'
                                        : ucfirst($order->status ?? 'pending');
                                @endphp
                                {{ $statusLabel }}
                            </td>
                            <td class="action-cell">
                                <a href="{{ route('history.delete', ['id' => $order->id]) }}" 
                                   onclick="return confirm('Are you sure you want to delete this order?');" 
                                   class="delete-btn">
                                    Delete
                                </a>
                            </td>
                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="14" class="empty-msg">No assigned, delivered, or completed orders found</td>
                    </tr>
                @endif
            </tbody>
        </table>

        <div id="orderViewModal" style="display:none; position:fixed; top:0; left:0; right:0; bottom:0; z-index:3000;">
          <div style="position:absolute; inset:0; background:rgba(0,0,0,0.55);"></div>
          <div style="position:relative; max-width:520px; margin:80px auto; background:#0f172a; border-radius:12px; border:1px solid rgba(148,163,184,0.3); padding:18px; color:#e5e7eb; box-shadow:0 20px 50px rgba(0,0,0,0.45);">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:12px;">
              <div style="font-weight:700; font-size:18px;">Order Details</div>
              <button type="button" id="closeOrderView" style="background:none; border:none; color:#e5e7eb; font-size:20px; cursor:pointer;">&times;</button>
            </div>
            <div style="display:grid; gap:8px; font-size:14px;">
              <div><strong>Order #</strong> <span id="mvOrderId"></span></div>
              <div><strong>Customer</strong> <span id="mvName"></span></div>
              <div><strong>Email</strong> <span id="mvEmail"></span></div>
              <div><strong>Phone</strong> <span id="mvPhone"></span></div>
              <div><strong>Address</strong> <span id="mvAddress"></span></div>
              <div><strong>Item</strong> <span id="mvItem"></span></div>
              <div><strong>Quantity</strong> <span id="mvQty"></span></div>
                            <div><strong>Total</strong> ₱<span id="mvTotal"></span></div>
                            <div><strong>Payment</strong> <span id="mvPayment"></span></div>
                            <div><strong>Status</strong> <span id="mvStatus"></span></div>
                            <div><strong>Courier</strong> <span id="mvCourier"></span></div>
                            <div><strong>Courier number</strong> <span id="mvCourierNumber"></span></div>
                            <div style="margin-top:6px; padding:10px; border-radius:10px; background:#e6f7ff; border:1px solid #b3d8ff; color:#000;">
                                <strong>Estimated delivery</strong><br>
                                Standard: 2-5 business days after the courier (JNT/LBC) is assigned. We’ll notify you when it’s on the way.
                            </div>
            </div>
          </div>
        </div>
    </div>

<script>
    (function(){
        var modal = document.getElementById('orderViewModal');
        if (!modal) return;
        var closeBtn = document.getElementById('closeOrderView');
        var courierNumbers = {
            'LBC': 'LBC Hotline: (02) 8585-9999',
            'JNT': 'JNT Express: (02) 8911-1888'
        };

        function openModal(btn){
            var courierRaw = (btn.getAttribute('data-order-courier') || '').trim();
            var courierKey = courierRaw.toUpperCase();
            document.getElementById('mvOrderId').textContent = '#' + (btn.getAttribute('data-order-id') || '');
            document.getElementById('mvName').textContent = btn.getAttribute('data-order-name') || '';
            document.getElementById('mvEmail').textContent = btn.getAttribute('data-order-email') || '';
            document.getElementById('mvPhone').textContent = btn.getAttribute('data-order-phone') || '';
            document.getElementById('mvAddress').textContent = btn.getAttribute('data-order-address') || '';
            document.getElementById('mvItem').textContent = btn.getAttribute('data-order-item') || '';
            document.getElementById('mvQty').textContent = btn.getAttribute('data-order-qty') || '';
            document.getElementById('mvTotal').textContent = btn.getAttribute('data-order-total') || '';
            document.getElementById('mvPayment').textContent = btn.getAttribute('data-order-payment') || '';
            document.getElementById('mvStatus').textContent = btn.getAttribute('data-order-status') || '';
            document.getElementById('mvCourier').textContent = courierRaw || 'Not assigned';
            document.getElementById('mvCourierNumber').textContent = courierNumbers[courierKey] || 'Contact provided upon dispatch';
            modal.style.display = 'block';
        }

        function closeModal(){ modal.style.display = 'none'; }

        document.querySelectorAll('[data-view]').forEach(function(btn){
            btn.addEventListener('click', function(){ openModal(btn); });
        });
        if (closeBtn) closeBtn.addEventListener('click', closeModal);
        modal.addEventListener('click', function(e){ if (e.target === modal) closeModal(); });
    })();

</script>

</body>
</html>
