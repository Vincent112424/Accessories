<?php $session = session(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $this->renderSection('title') ?> - Admin Dashboard</title>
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

        /* User dropdown styles */
        .user-menu { position: relative; }
        .user-trigger {
            display: flex;
            align-items: center;
            gap: 8px;
            background: rgba(255,255,255,0.2);
            border: none;
            border-radius: 8px;
            padding: 8px 10px;
            color: #fff;
            cursor: pointer;
        }
        .user-trigger .user-avatar {
            display: inline-flex;
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: rgba(255,255,255,0.2);
            align-items: center;
            justify-content: center;
        }
        .user-trigger i.fa-chevron-down { color: #f3f4f6; }
        .user-menu .dropdown {
            position: absolute;
            right: 0;
            top: 110%;
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            box-shadow: 0 12px 28px rgba(0,0,0,.08);
            min-width: 200px;
            display: none;
            overflow: hidden;
            z-index: 1001;
        }
        .user-menu .dropdown a {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 10px 12px;
            color: #374151;
            text-decoration: none;
        }
        .user-menu .dropdown a:hover { background: #f9fafb; }
        .user-menu.open .dropdown { display: block; }
        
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

        /* Additional common styles */
        .dashboard-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            transition: transform 0.3s, box-shadow 0.3s;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        }
        
        .stat-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }
        
        .stat-icon {
            width: 50px;
            height: 50px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }
        
        .stat-icon.blue {
            background: rgba(74, 107, 223, 0.1);
            color: var(--primary-color);
        }
        
        .stat-icon.green {
            background: rgba(46, 204, 113, 0.1);
            color: var(--success-color);
        }
        
        .stat-icon.orange {
            background: rgba(243, 156, 18, 0.1);
            color: var(--warning-color);
        }
        
        .stat-icon.red {
            background: rgba(231, 76, 60, 0.1);
            color: var(--danger-color);
        }
        
        .stat-value {
            font-size: 32px;
            font-weight: 700;
            color: var(--dark-color);
            margin-bottom: 5px;
        }
        
        .stat-label {
            color: #6c757d;
            font-size: 14px;
            font-weight: 500;
        }
        
        .stat-change {
            font-size: 12px;
            font-weight: 600;
            margin-top: 8px;
        }
        
        .stat-change.positive {
            color: var(--success-color);
        }
        
        .stat-change.negative {
            color: var(--danger-color);
        }

        /* Table styles */
        .table-container {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            overflow: hidden;
        }
        
        .table-header {
            padding: 20px 25px;
            border-bottom: 1px solid #e9ecef;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .table-title {
            font-size: 18px;
            font-weight: 600;
            color: var(--dark-color);
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        th, td {
            padding: 15px 25px;
            text-align: left;
            border-bottom: 1px solid #f1f3f4;
        }
        
        th {
            background: #f8f9fa;
            font-weight: 600;
            color: var(--dark-color);
            font-size: 14px;
        }
        
        tr:hover {
            background: #f8f9fa;
        }
        
        .btn {
            padding: 8px 16px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 500;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s;
        }
        
        .btn-primary {
            background: var(--primary-color);
            color: white;
        }
        
        .btn-primary:hover {
            background: #8b2a2a;
        }
        
        .btn-success {
            background: var(--success-color);
            color: white;
        }
        
        .btn-success:hover {
            background: #27ae60;
        }
        
        .btn-warning {
            background: var(--warning-color);
            color: white;
        }
        
        .btn-warning:hover {
            background: #e67e22;
        }
        
        .btn-danger {
            background: var(--danger-color);
            color: white;
        }
        
        .btn-danger:hover {
            background: #c0392b;
        }
        
        .btn-secondary {
            background: #8395a7;
            color: white;
        }
        
        .btn-secondary:hover {
            background: #6c7a89;
        }
        
        .btn-sm {
            padding: 6px 12px;
            font-size: 14px;
        }

        /* Status badges */
        .status-badge {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 600;
            border: 1px solid transparent;
        }
        
        .status-available {
            background-color: #d4edda;
            color: #155724;
            border-color: #c3e6cb;
        }
        
        .status-low {
            background-color: #fff3cd;
            color: #856404;
            border-color: #ffeaa7;
        }
        
        .status-out {
            background-color: #f8d7da;
            color: #721c24;
            border-color: #f5c6cb;
        }

        <?= $this->renderSection('styles') ?>
    </style>
</head>
<body>
    <!-- Header -->
    <header>
        <div class="logo">
            <i class=""></i>
            CompuTech
        </div>
        <div class="header-actions">
            <div class="user-menu">
                <button class="user-trigger" onclick="toggleUserMenu()">
                    <div class="user-avatar">
                        <i class="fas fa-user"></i>
                    </div>
                    <span><?= $session->get('email') ?></span>
                    <i class="fas fa-chevron-down"></i>
                </button>
                <div class="dropdown">
                    <a href="/logout">
                        <i class="fas fa-sign-out-alt"></i>
                        Logout
                    </a>
                </div>
            </div>
        </div>
    </header>

    <!-- Sidebar Navigation -->
    <nav>
        <div class="nav-section">
            <div class="nav-title">MAIN</div>
            <a href="/admin" class="<?= (current_url() == base_url('admin')) ? 'active' : '' ?>">
                <i class="fas fa-tachometer-alt"></i>
                Dashboard
            </a>
        </div>

        <div class="nav-section">
            <div class="nav-title">MANAGEMENT</div>
            <a href="/admin/staff" class="<?= (strpos(current_url(), 'admin/staff') !== false) ? 'active' : '' ?>">
                <i class="fas fa-users"></i>
                Manage Staff
            </a>
        </div>

        <div class="nav-section">
            <div class="nav-title">INVENTORY</div>
            <a href="/admin/products" class="<?= (strpos(current_url(), 'admin/products') !== false && strpos(current_url(), 'admin/add-stock') === false) ? 'active' : '' ?>">
                <i class="fas fa-plus-circle"></i>
                Product
            </a>
            <a href="/admin/add-stock" class="<?= (strpos(current_url(), 'admin/add-stock') !== false) ? 'active' : '' ?>">
                <i class="fas fa-boxes"></i>
                Manage Stocks
            </a>
        </div>

        <div class="nav-section">
            <div class="nav-title">MANAGEMENT</div>
            <a href="/admin/sales" class="<?= (strpos(current_url(), 'admin/sales') !== false) ? 'active' : '' ?>">
                <i class="fas fa-chart-line"></i>
                Sales Report
            </a>
            <a href="/admin/transactions" class="<?= (strpos(current_url(), 'admin/transactions') !== false) ? 'active' : '' ?>">
                <i class="fas fa-exchange-alt"></i>
                Transaction
            </a>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="content">
        <?= $this->renderSection('content') ?>
    </div>

    <script>
        function toggleUserMenu() {
            const userMenu = document.querySelector('.user-menu');
            userMenu.classList.toggle('open');
        }

        // Close user menu when clicking outside
        document.addEventListener('click', function(event) {
            const userMenu = document.querySelector('.user-menu');
            if (!userMenu.contains(event.target)) {
                userMenu.classList.remove('open');
            }
        });

        <?= $this->renderSection('scripts') ?>
    </script>
</body>
</html>
