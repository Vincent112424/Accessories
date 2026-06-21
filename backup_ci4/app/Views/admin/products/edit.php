<?php $session = session(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: rgb(113, 36, 36);
            --secondary-color: #2c3e50;
            --accent-color: #e74c3c;
            --success-color: #2ecc71;
            --warning-color: #f39c12;
            --danger-color: #e74c3c;
            --light-color: #f8f9fa;
            --dark-color: #343a40;
            --sidebar-width: 260px;
            --header-height: 70px;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f7fb;
            color: #333;
        }
        
        header {
            background: rgb(113, 36, 36);
            color: white;
            height: var(--header-height);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
        }
        
        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 24px;
            font-weight: 600;
        }
        
        .logo i {
            font-size: 28px;
        }
        
        .header-actions {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        
        .user-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: rgba(255,255,255,0.2);
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .logout-btn {
            background: rgba(255,255,255,0.2);
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s;
        }
        
        .logout-btn:hover {
            background: rgba(255,255,255,0.3);
        }
        
        nav {
            background: var(--secondary-color);
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            top: var(--header-height);
            left: 0;
            color: white;
            overflow-y: auto;
            transition: all 0.3s;
            z-index: 999;
        }
        
        .nav-section {
            padding: 20px 0;
        }
        
        .nav-title {
            padding: 0 20px;
            margin-bottom: 10px;
            font-size: 12px;
            text-transform: uppercase;
            color: #8395a7;
            font-weight: 600;
            letter-spacing: 1px;
        }
        
        nav a {
            color: #dfe6e9;
            text-decoration: none;
            padding: 12px 20px;
            display: flex;
            align-items: center;
            gap: 12px;
            transition: all 0.3s;
            border-left: 3px solid transparent;
        }
        
        nav a:hover, nav a.active {
            background: rgba(255,255,255,0.1);
            border-left-color: var(--primary-color);
            color: white;
        }
        
        nav a i {
            width: 20px;
            text-align: center;
        }
        
        .content {
            margin-left: var(--sidebar-width);
            margin-top: var(--header-height);
            padding: 30px;
            min-height: calc(100vh - var(--header-height));
        }
        
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }
        
        .page-title {
            font-size: 24px;
            font-weight: 600;
            color: var(--dark-color);
        }
        
        .form-container {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            padding: 30px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: var(--dark-color);
        }
        
        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 16px;
            transition: border-color 0.3s;
        }
        
        .form-control:focus {
            border-color: var(--primary-color);
            outline: none;
        }
        
        textarea.form-control {
            min-height: 120px;
            resize: vertical;
        }
        
        .btn {
            padding: 12px 24px;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .btn-primary {
            background: var(--primary-color);
            color: white;
        }
        
        .btn-primary:hover {
            background: #5a1c1c;
        }
        
        .btn-secondary {
            background: #8395a7;
            color: white;
        }
        
        .btn-secondary:hover {
            background: #6c7a89;
        }
        
        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 15px;
            margin-top: 30px;
        }
        
        .alert {
            padding: 15px;
            border-radius: 6px;
            margin-bottom: 20px;
        }
        
        .alert-danger {
            background: rgba(231, 76, 60, 0.1);
            color: var(--danger-color);
            border: 1px solid rgba(231, 76, 60, 0.3);
        }
        
        .alert-success {
            background: rgba(46, 204, 113, 0.1);
            color: var(--success-color);
            border: 1px solid rgba(46, 204, 113, 0.3);
        }
        
        .current-image {
            margin-bottom: 15px;
        }
        
        .current-image img {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 6px;
            border: 1px solid #ddd;
        }
        .readonly-note {
            font-size: 12px;
            color: #777;
            margin-top: 6px;
        }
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
                <div class="user-avatar">
                    <i class="fas fa-user"></i>
                </div>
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
            <a href="/admin">
                <i class="fas fa-tachometer-alt"></i>
                <span>Dashboard</span>
            </a>
        </div>
        
        <div class="nav-section">
            <div class="nav-title">Inventory</div>
            <a href="/admin/products" class="active">
                <i class="fas fa-motorcycle"></i>
                <span>Products</span>
            </a>
            <a href="/admin/add-stock">
                <i class="fas fa-boxes"></i>
                <span>Inventory</span>
            </a>

        </div>
        
        <div class="nav-section">
            <div class="nav-title">Management</div>
            <a href="/admin/payments">
                <i class="fas fa-credit-card"></i>
                <span>Payment</span>
            </a>
            <a href="/admin/transactions">
                <i class="fas fa-exchange-alt"></i>
                <span>Transaction</span>
            </a>
            <a href="/admin/staff">
                <i class="fas fa-users"></i>
                <span>Manage Staff</span>
            </a>
            <a href="/admin/sales">
                <i class="fas fa-chart-line"></i>
                <span>Sales Report</span>
            </a>
        </div>
    </nav>

    <div class="content">
        <div class="page-header">
            <h1 class="page-title">Edit Product</h1>
        </div>
        
        <?php if(session()->has('errors')): ?>
            <div class="alert alert-danger">
                <ul>
                    <?php foreach(session('errors') as $error): ?>
                        <li><?= $error ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
        
        <?php if(session()->has('message')): ?>
            <div class="alert alert-success">
                <?= session('message') ?>
            </div>
        <?php endif; ?>
        
        <div class="form-container">
            <form action="/admin/products/update/<?= $product['id'] ?>" method="post">
                <div class="form-group">
                    <label for="name" class="form-label">Product Name</label>
                    <input type="text" id="name" name="name" class="form-control" value="<?= old('name', $product['name']) ?>" readonly>
                    <div class="readonly-note">Name is read-only. Use Add Product to change.</div>
                </div>
                
                <div class="form-group">
                    <label for="description" class="form-label">Description</label>
                    <textarea id="description" name="description" class="form-control" readonly><?= old('description', $product['description']) ?></textarea>
                    <div class="readonly-note">Description is read-only.</div>
                </div>
                
                <div class="form-group">
                    <label for="price" class="form-label">Price (₱)</label>
                    <input type="number" id="price" name="price" class="form-control" step="0.01" value="<?= old('price', $product['price']) ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="stock" class="form-label">Stock Quantity</label>
                    <input type="number" id="stock" name="stock" class="form-control" value="<?= old('stock', $product['stock']) ?>" readonly>
                    <div class="readonly-note">Stock is managed in Inventory.</div>
                </div>
                
                <div class="form-group">
                    <label for="category" class="form-label">Category</label>
                    <select id="category" name="category" class="form-control" disabled>
                        <option value="">Select Category</option>
                        <option value="Parts" <?= (old('category', $product['category']) == 'Parts') ? 'selected' : '' ?>>Parts</option>
                        <option value="Accessories" <?= (old('category', $product['category']) == 'Accessories') ? 'selected' : '' ?>>Accessories</option>
                        <option value="Tools" <?= (old('category', $product['category']) == 'Tools') ? 'selected' : '' ?>>Tools</option>
                        <option value="Apparel" <?= (old('category', $product['category']) == 'Apparel') ? 'selected' : '' ?>>Apparel</option>
                    </select>
                    <div class="readonly-note">Category is read-only.</div>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Product Image</label>
                    <?php if(!empty($product['image']) && file_exists(ROOTPATH . 'public/uploads/' . $product['image'])): ?>
                        <div class="current-image">
                            <p>Current Image:</p>
                            <img src="<?= base_url('uploads/' . $product['image']) ?>" alt="<?= $product['name'] ?>">
                        </div>
                    <?php endif; ?>
                    <div class="readonly-note">Image cannot be changed here.</div>
                </div>
                
                <div class="form-actions">
                    <a href="/admin/products" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">Update Price</button>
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
