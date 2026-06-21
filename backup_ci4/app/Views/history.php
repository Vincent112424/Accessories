<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Purchase History - Motorcycle Shop</title>
    <link rel="stylesheet" href="<?= base_url('history.css') ?>">
    <link rel="stylesheet" href="<?= base_url('header.css') ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; background: #f3f3f3; }
        .history-container { max-width: 1900px; margin: 40px auto; background: #fff; padding: 20px; border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        .history-header { text-align: center; margin-bottom: 20px; }
        .history-header h1 { color: #333; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; table-layout: fixed; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: center; word-wrap: break-word; }
        th { background: rgb(113, 36, 36); color: #fff; }
        tr:nth-child(even) { background: #f9f9f9; }
        .empty-msg { text-align: center; padding: 20px; color: #666; }
        .delete-btn { 
            background: rgb(113, 36, 36); 
            color: white; 
            padding: 5px 12px; 
            border: none; 
            border-radius: 5px; 
            cursor: pointer; 
            font-size: 14px;
            text-decoration: none;   
            display: inline-block;   
        }
        .delete-btn:hover { 
            background: #333; 
            text-decoration: none;   
        }
    </style>
</head>
<body>

    <?= view('customer/header') ?>

    <!-- ✅ History Content -->
    <div class="history-container">
        <div class="history-header">
            <h1>PURCHASE HISTORY</h1>
            <p>Here are all your Delivered Transactions.</p>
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
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($orders_456)): ?>
                    <?php foreach ($orders_456 as $order): ?>
                        <tr>
                            <td><?= esc($order['id']) ?></td>
                            <td><?= esc($order['name']) ?></td>
                            <td><?= esc($order['phone']) ?></td>
                            <td><?= esc($order['email']) ?></td>
                            <td><?= esc($order['address']) ?></td>
                            <td><?= esc($order['item']) ?></td>
                            <td><?= esc($order['quantity']) ?></td>
                            <td><?= esc($order['payment']) ?></td>
                            <td><?= esc($order['subtotal']) ?></td>
                            <td><?= esc($order['tax']) ?></td>
                            <td><?= esc($order['total']) ?></td>
                            <td class="date-cell"> 
                                <span><?= date('M d, Y h:i A', strtotime($order['created_at'])) ?></span>

                            </td>
                            <td>
                                <a href="<?= base_url('home/delete/' . $order['id']) ?>" 
                                   onclick="return confirm('Are you sure you want to delete this order?');" 
                                   class="delete-btn">
                                    Delete
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="13" class="empty-msg">No delivered orders found</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</body>
</html>
