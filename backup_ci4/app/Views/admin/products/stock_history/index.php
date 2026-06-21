<?php $session = session(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stock Records - <?= esc($product['name']) ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body{font-family:Segoe UI,Tahoma,Geneva,Verdana,sans-serif;background:#f5f7fb;color:#333;margin:0}
        header{background:rgb(113,36,36);color:#fff;padding:16px 24px;display:flex;justify-content:space-between;align-items:center}
        .content{padding:24px}
        .card{background:#fff;border-radius:12px;box-shadow:0 4px 15px rgba(0,0,0,0.05);padding:16px}
        table{width:100%;border-collapse:collapse}
        th,td{padding:12px 14px;border:1px solid #e5e7eb;text-align:left}
        th{background:#f8f9fa}
        .btn{display:inline-flex;align-items:center;gap:8px;padding:8px 14px;border-radius:6px;text-decoration:none;color:#fff;background:rgb(113,36,36)}
        .btn-secondary{background:#333}
    </style>
</head>
<body>
    <header>
        <div><i class="fas fa-boxes"></i> Stock Records</div>
        <div>
            <?php $role = session()->get('role'); $backUrl = ($role === 'staff') ? '/staff/inventory' : '/admin/add-stock'; ?>
            <a class="btn-secondary btn" href="<?= $backUrl ?>"><i class="fas fa-arrow-left"></i> Back to Manage Stock</a>
        </div>
    </header>
    <div class="content">
        <div class="card">
            <h2><?= esc($product['name']) ?></h2>
            <p>Current stock: <strong><?= esc($product['stock']) ?></strong></p>
            <?php if(empty($records)): ?>
                <p>No stock additions recorded yet.</p>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Quantity Added</th>
                            <th>Added By</th>
                            <th>Date</th>
                            
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($records as $i => $r): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td><?= esc($r['quantity']) ?></td>
                            <td><?= esc($r['added_by']) ?></td>
                            <td><?= esc($r['created_at']) ?></td>
                           
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>