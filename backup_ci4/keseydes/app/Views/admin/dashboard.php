<?php $session = session(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Include all the same styles from previous dashboard.php */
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
        }
        
        .stat-label {
            color: #8395a7;
            font-size: 14px;
            margin-top: 5px;
        }
        
        .stat-change {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 600;
            margin-top: 10px;
        }
        
        .stat-change.positive {
            background: rgba(46, 204, 113, 0.1);
            color: var(--success-color);
        }
        
        .stat-change.negative {
            background: rgba(231, 76, 60, 0.1);
            color: var(--danger-color);
        }
        
        .activity-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            margin-bottom: 20px;
        }
        
        .activity-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        
        .activity-title {
            font-size: 20px;
            font-weight: 600;
            color: var(--dark-color);
        }
        
        .activity-list {
            list-style: none;
        }
        
        .activity-item {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 15px 0;
            border-bottom: 1px solid #f1f3f5;
        }
        
        .activity-item:last-child {
            border-bottom: none;
        }
        
        .activity-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        
        .activity-content {
            flex: 1;
        }
        
        .activity-text {
            color: var(--dark-color);
            margin-bottom: 5px;
        }
        
        .activity-time {
            color: #8395a7;
            font-size: 13px;
        }
        
        .chart-container {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            margin-bottom: 20px;
        }
        
        .chart-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        
        .chart-placeholder {
            height: 300px;
            background: linear-gradient(135deg, #f5f7fb 25%, transparent 25%, transparent 75%, #f5f7fb 75%, #f5f7fb),
                        linear-gradient(135deg, #f5f7fb 25%, transparent 25%, transparent 75%, #f5f7fb 75%, #f5f7fb);
            background-size: 20px 20px;
            background-position: 0 0, 10px 10px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #8395a7;
        }
    </style>
</head>
<body>
    <header>
        <div class="logo">
            <i class="fas fa-motorcycle"></i>
            <span>CompuTech</span>
        </div>
        <div class="header-actions">
            <div class="user-menu">
                <button id="userMenuBtn" class="user-trigger" aria-expanded="false">
                    <span class="user-avatar"><i class="fas fa-user"></i></span>
                    <span><?= esc($session->get('email') ?? 'Admin') ?></span>
                    <i class="fas fa-chevron-down"></i>
                </button>
                <div id="userDropdown" class="dropdown" aria-hidden="true">
                    <a href="/auth/change-password"><i class="fas fa-key"></i> Change Password</a>
                    <a href="/logout" onclick="logout(); return false;"><i class="fas fa-sign-out-alt"></i> Logout</a>
                </div>
            </div>
        </div>
    </header>

<!-- In all admin view files, update the navigation links -->
<nav>
    <div class="nav-section">
        <div class="nav-title">Main</div>
        <a href="/admin" class="active">
            <i class="fas fa-tachometer-alt"></i>
            <span>Dashboard</span>
        </a>
    </div>
    
        <div class="nav-section">
        <div class="nav-title">Inventory</div>
        <a href="/admin/products">
            <i class="fas fa-motorcycle"></i>
            <span>Manage Products</span>
        </a>
                <a href="/admin/add-stock">
            <i class="fas fa-boxes"></i>
            <span>Manage Stocks</span>
        </a>
    </div>
    
    <div class="nav-section">
        <div class="nav-title">Management</div>
        <a href="/admin/transactions">
            <i class="fas fa-exchange-alt"></i>
            <span>Transaction</span>
        </a>
        <a href="/admin/sales">
            <i class="fas fa-chart-line"></i>
            <span>Sales Report</span>
        </a>
        <a href="/admin/staff">
            <i class="fas fa-users"></i>
            <span>Manage Staff</span>
        </a>
    </div>
</nav>

    <div class="content">
        <?php if (isset($lowStockCount) && $lowStockCount > 0): ?>
        <div style="background: rgba(231, 76, 60, 0.1); border: 1px solid rgba(231, 76, 60, 0.3); color: var(--danger-color); padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; display: flex; align-items: center; gap: 10px;">
            <i class="fas fa-exclamation-triangle"></i>
            <div>
                <strong>Low Stock Alert:</strong> <?= $lowStockCount ?> item(s) below <?= $lowStockThreshold ?? 5 ?>.
                <div style="margin-top:6px;">
                    <?php foreach (($lowStockItems ?? []) as $item): ?>
                        <span style="display:inline-block; background: rgba(231, 76, 60, 0.08); color: var(--danger-color); padding: 4px 8px; border-radius: 6px; margin-right: 6px; margin-bottom: 6px; border: 1px dashed rgba(231, 76, 60, 0.3);">
                            <?= esc($item['name']) ?> (<?= esc($item['stock']) ?>)
                        </span>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        <?php endif; ?>
        <!-- Dashboard Stats -->
        <div class="dashboard-stats">
            <a href="/admin/sales" style="text-decoration: none; color: inherit;">
            <div class="stat-card" style="cursor: pointer;">
                <div class="stat-header">
                    <div>
                        <div class="stat-value">$<?= number_format((float)($totalRevenue ?? 0), 2) ?></div>
                        <div class="stat-label">Total Revenue</div>
                        <span class="stat-change positive">
                            <i class="fas fa-dollar-sign"></i> Sales Report
                        </span>
                    </div>
                    <div class="stat-icon blue">
                        <i class="fas fa-dollar-sign"></i>
                    </div>
                </div>
            </div>
            </a>
            
            <a href="/admin/transactions" style="text-decoration: none; color: inherit;">
            <div class="stat-card" style="cursor: pointer;">
                <div class="stat-header">
                    <div>
                        <div class="stat-value"><?= (int)($totalOrders ?? 0) ?></div>
                        <div class="stat-label">Total Orders</div>
                        <span class="stat-change positive">
                            <i class="fas fa-shopping-cart"></i> Transactions
                        </span>
                    </div>
                    <div class="stat-icon green">
                        <i class="fas fa-shopping-cart"></i>
                    </div>
                </div>
            </div>
            </a>
            
            <a href="/admin/products" style="text-decoration: none; color: inherit;">
            <div class="stat-card" style="cursor: pointer;">
                <div class="stat-header">
                    <div>
                        <div class="stat-value"><?= (int)($totalProducts ?? 0) ?></div>
                        <div class="stat-label">Manage Products</div>
                        <span class="stat-change neutral">
                            <i class="fas fa-box"></i> Products
                        </span>
                    </div>
                    <div class="stat-icon orange">
                        <i class="fas fa-box"></i>
                    </div>
                </div>
            </div>
            </a>
            
            <a href="/admin/add-stock" style="text-decoration: none; color: inherit;">
            <div class="stat-card" style="cursor: pointer;">
                <div class="stat-header">
                    <div>
                        <div class="stat-value"><?= $lowStockCount ?? 0 ?></div>
                        <div class="stat-label">Low Stock Items</div>
                        <span class="stat-change negative">
                            <i class="fas fa-exclamation-triangle"></i> Alert
                        </span>
                    </div>
                    <div class="stat-icon red">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                </div>
            </div>
            </a>
        </div>

        <!-- Sales Chart -->
        <div class="chart-container">
            <div class="chart-header">
                <h3 class="activity-title">Sales Overview</h3>
                <select class="form-control" style="width: auto; padding: 8px 12px; border-radius: 6px; border: 1px solid #ddd;">
                    <option>Last 7 days</option>
                    <option>Last 30 days</option>
                    <option>Last 3 months</option>
                </select>
            </div>
            <div class="chart-placeholder">
                <i class="fas fa-chart-area" style="font-size: 48px;"></i>
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="activity-card">
            <div class="activity-header">
                <h3 class="activity-title">Recent Activity</h3>
                <a href="/admin/transactions" style="color: var(--primary-color); text-decoration: none;">View All</a>
            </div>
            <ul class="activity-list">
                <li class="activity-item">
                    <div class="activity-icon" style="background: rgba(74, 107, 223, 0.1); color: var(--primary-color);">
                        <i class="fas fa-shopping-cart"></i>
                    </div>
                    <div class="activity-content">
                        <div class="activity-text">New order #T001 received</div>
                        <div class="activity-time">2 minutes ago</div>
                    </div>
                </li>
                <li class="activity-item">
                    <div class="activity-icon" style="background: rgba(46, 204, 113, 0.1); color: var(--success-color);">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="activity-content">
                        <div class="activity-text">Payment received for order #T002</div>
                        <div class="activity-time">15 minutes ago</div>
                    </div>
                </li>
                <li class="activity-item">
                    <div class="activity-icon" style="background: rgba(243, 156, 18, 0.1); color: var(--warning-color);">
                        <i class="fas fa-box"></i>
                    </div>
                    <div class="activity-content">
                        <div class="activity-text">Stock updated for Brembo Caliper</div>
                        <div class="activity-time">1 hour ago</div>
                    </div>
                </li>
                <li class="activity-item">
                    <div class="activity-icon" style="background: rgba(231, 76, 60, 0.1); color: var(--danger-color);">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                    <div class="activity-content">
                        <div class="activity-text">Low stock alert: Chain Set</div>
                        <div class="activity-time">2 hours ago</div>
                    </div>
                </li>
            </ul>
        </div>
    </div>

<script>
function logout() {
    // call the logout route first
    fetch("/logout", { method: "POST" })
        .then(() => {
            window.location.href = "/"; // back to login form
        })
        .catch(() => {
            window.location.href = "/"; // fallback redirect
        });
}

// Toggle user dropdown
document.addEventListener('DOMContentLoaded', function(){
  const menu = document.querySelector('.user-menu');
  const btn = document.getElementById('userMenuBtn');
  const dd = document.getElementById('userDropdown');
  if (!menu || !btn || !dd) return;
  btn.addEventListener('click', function(e){
    e.stopPropagation();
    menu.classList.toggle('open');
    dd.setAttribute('aria-hidden', String(!menu.classList.contains('open')));
    btn.setAttribute('aria-expanded', String(menu.classList.contains('open')));
  });
  document.addEventListener('click', function(){
    if (menu.classList.contains('open')){
      menu.classList.remove('open');
      dd.setAttribute('aria-hidden', 'true');
      btn.setAttribute('aria-expanded', 'false');
    }
  });
});
</script>
</body>
</html>