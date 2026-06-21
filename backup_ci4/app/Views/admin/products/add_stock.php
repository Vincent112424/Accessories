<?php $session = session(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Stock</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: rgb(113, 36, 36);
            --secondary-color: #2c3e50;
            --danger-color: #e74c3c;
            --dark-color: #343a40;
            --sidebar-width: 260px;
            --header-height: 70px;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f5f7fb; color: #333; }
        header { background: rgb(113, 36, 36); color: white; height: var(--header-height); display: flex; align-items: center; justify-content: space-between; padding: 0 30px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); position: fixed; top: 0; left: 0; right: 0; z-index: 1000; }
        .logo { display: flex; align-items: center; gap: 12px; font-size: 24px; font-weight: 600; }
        .logo i { font-size: 28px; }
        .header-actions { display: flex; align-items: center; gap: 20px; }
        .user-info { display: flex; align-items: center; gap: 10px; }
        .user-avatar { width: 40px; height: 40px; border-radius: 50%; background: rgba(255,255,255,0.2); display: flex; align-items: center; justify-content: center; }
        .logout-btn { background: rgba(255,255,255,0.2); color: white; border: none; padding: 8px 16px; border-radius: 6px; cursor: pointer; font-weight: 500; transition: all 0.3s; }
        .logout-btn:hover { background: rgba(255,255,255,0.3); }
        nav { background: var(--secondary-color); width: var(--sidebar-width); height: 100vh; position: fixed; top: var(--header-height); left: 0; color: white; overflow-y: auto; transition: all 0.3s; z-index: 999; }
        .nav-section { padding: 20px 0; }
        .nav-title { padding: 0 20px; margin-bottom: 10px; font-size: 12px; text-transform: uppercase; color: #8395a7; font-weight: 600; letter-spacing: 1px; }
        nav a { color: #dfe6e9; text-decoration: none; padding: 12px 20px; display: flex; align-items: center; gap: 12px; transition: all 0.3s; border-left: 3px solid transparent; }
        nav a:hover, nav a.active { background: rgba(255,255,255,0.1); border-left-color: var(--primary-color); color: white; }
        nav a i { width: 20px; text-align: center; }
        .content { margin-left: var(--sidebar-width); margin-top: var(--header-height); padding: 30px; min-height: calc(100vh - var(--header-height)); }
        .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        .page-title { font-size: 24px; font-weight: 600; color: var(--dark-color); }
        .form-container { background: white; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); padding: 30px; }
        .form-group { margin-bottom: 20px; }
        .form-label { display: block; margin-bottom: 8px; font-weight: 500; color: var(--dark-color); }
        .form-control { width: 100%; padding: 12px 15px; border: 1px solid #ddd; border-radius: 6px; font-size: 16px; transition: border-color 0.3s; }
        .form-control:focus { border-color: var(--primary-color); outline: none; }
        .form-actions { display: flex; justify-content: flex-end; gap: 15px; margin-top: 30px; }
        .btn { padding: 12px 24px; border: none; border-radius: 6px; font-size: 16px; font-weight: 500; cursor: pointer; transition: all 0.3s; }
        .btn-primary { background: var(--primary-color); color: white; }
        .btn-primary:hover { background: #5a1c1c; }
        .btn-secondary { background: #8395a7; color: white; }
        .btn-secondary:hover { background: #6c7a89; }
        .alert { padding: 15px; border-radius: 6px; margin-bottom: 20px; }
        .alert-danger { background: rgba(231, 76, 60, 0.1); color: var(--danger-color); border: 1px solid rgba(231, 76, 60, 0.3); }
    </style>
</head>
<body>
<header>
    <div class="logo">
        <i class="fas fa-motorcycle"></i>
        <span>Motorcycle Shop & Accessories</span>
    </div>
    <div class="header-actions">
        <div class="user-info">
            <div class="user-avatar"><i class="fas fa-user"></i></div>
            <span><?= $session->get('user_name') ?? 'Admin' ?></span>
        </div>
        <button class="logout-btn" onclick="logout()">
            <i class="fas fa-sign-out-alt"></i> Logout
        </button>
    </div>
</header>

<nav>
    <div class="nav-section">
        <div class="nav-title">Main</div>
        <a href="/admin"><i class="fas fa-tachometer-alt"></i><span>Dashboard</span></a>
    </div>
    <div class="nav-section">
        <div class="nav-title">Management</div>
        <a href="/admin/staff"><i class="fas fa-users"></i><span>Manage Staff</span></a>
        <a href="/admin/payments"><i class="fas fa-credit-card"></i><span>Payment</span></a>
    </div>
    <div class="nav-section">
        <div class="nav-title">Inventory</div>
        <a href="/admin/products"><i class="fas fa-motorcycle"></i><span>Manage Products</span></a>
        <a href="/admin/add-stock" class="active"><i class="fas fa-boxes"></i><span>Inventory</span></a>
    </div>
    <div class="nav-section">
        <div class="nav-title">Management</div>
        <a href="/admin/payments"><i class="fas fa-credit-card"></i><span>Payment</span></a>
        <a href="/admin/sales"><i class="fas fa-chart-line"></i><span>Sales Report</span></a>
        <a href="/admin/transactions"><i class="fas fa-exchange-alt"></i><span>Transaction</span></a>
    </div>
</nav>

<?php $role = $session->get('role'); $formAction = ($role === 'staff') ? '/staff/add-stock' : '/admin/add-stock'; $backUrl = ($role === 'staff') ? '/staff/inventory' : '/admin/add-stock'; ?>
<div class="content">
    <div class="page-header">
        <h1 class="page-title">Add Stock</h1>
        <a href="<?= $backUrl ?>" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Back to Inventory</a>
    </div>

    <?php if(session()->has('errors')): ?>
        <div class="alert alert-danger">
            <?php foreach(session('errors') as $error): ?>
                <div><?= esc($error) ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <div class="form-container">
        <form action="<?= $formAction ?>" method="post">
            <div class="form-group">
                <label class="form-label" for="product_id">Product</label>
                <select id="product_id" name="product_id" class="form-control" required>
                    <option value="" disabled selected>Select a product</option>
                    <?php foreach($products as $p): ?>
                        <option value="<?= $p['id'] ?>"><?= esc($p['name']) ?> (<?= esc($p['category']) ?>)</option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label" for="quantity">Quantity to add</label>
                <input type="number" id="quantity" name="quantity" class="form-control" min="1" step="1" required />
            </div>
            <div class="form-actions">
                <a href="<?= $backUrl ?>" class="btn btn-secondary">Cancel</a>
                <button type="submit" class="btn btn-primary"><i class="fas fa-plus"></i> Add Stock</button>
            </div>
        </form>
    </div>
</div>

<script>
function logout() {
    window.location.href = "<?= base_url('logout') ?>";
}
</script>
</body>
</html>