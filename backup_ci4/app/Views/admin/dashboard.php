<?= $this->extend('admin/layout') ?>

<?= $this->section('title') ?>Dashboard<?= $this->endSection() ?>

<?= $this->section('styles') ?>
/* Page-specific dashboard styles */
.page-header{margin-bottom:24px}
.page-title{font-size:24px;font-weight:600;color:var(--dark-color)}
.stats-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:20px;margin-bottom:20px}
.stat-card{background:#fff;border:1px solid #e5e7eb;border-radius:12px;padding:16px;text-decoration:none;color:#111827;box-shadow:0 4px 15px rgba(0,0,0,.05);transition:transform .2s,box-shadow .2s;display:flex;flex-direction:column;align-items:center;text-align:center}
.stat-card:hover{transform:translateY(-2px);box-shadow:0 10px 24px rgba(0,0,0,.08)}
.stat-icon{width:48px;height:48px;border-radius:12px;display:flex;align-items:center;justify-content:center;color:#fff;margin-bottom:10px;font-size:24px}
.stat-icon.sales{background:var(--success-color)}
.stat-icon.orders{background:var(--warning-color)}
.stat-icon.products{background:var(--primary-color)}
.stat-icon.low-stock{background:var(--danger-color)}
.dashboard-section{background:#fff;border-radius:12px;padding:20px;margin-bottom:24px;box-shadow:0 4px 15px rgba(0,0,0,.05)}
.section-title{font-size:18px;font-weight:600;color:var(--dark-color)}

/* Sales Overview Chart Styles */
.chart-container {
    position: relative;
    height: 400px;
    background-color: #fff;
    border-radius: 8px;
    overflow: hidden;
    padding: 20px;
    border: 1px solid #e5e7eb;
}
.chart-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
}
.chart-title {
    color: rgb(113, 36, 36);
    font-weight: 600;
    font-size: 18px;
}
.chart-badge {
    background-color: rgba(113, 36, 36, 0.1);
    color: rgb(113, 36, 36);
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 14px;
}
.chart-y-axis {
    position: absolute;
    left: 20px;
    top: 60px;
    bottom: 40px;
    width: 40px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    color: #6c757d;
    font-size: 12px;
}
.chart-x-axis {
    position: absolute;
    left: 60px;
    right: 20px;
    bottom: 20px;
    height: 20px;
    display: flex;
    justify-content: space-between;
    color: #6c757d;
    font-size: 12px;
}
.chart-area {
    position: absolute;
    left: 60px;
    right: 20px;
    top: 60px;
    bottom: 40px;
}
.chart-line {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
}
.chart-point {
    position: absolute;
    width: 12px;
    height: 12px;
    background-color: rgb(113, 36, 36);
    border-radius: 50%;
    transform: translate(-50%, -50%);
    box-shadow: 0 0 0 3px rgba(113, 36, 36, 0.2);
}
.chart-label {
    position: absolute;
    color: rgb(113, 36, 36);
    font-size: 14px;
    font-weight: 600;
    transform: translate(-50%, -150%);
}
.chart-svg {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
}
.chart-grid {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    pointer-events: none;
}
.chart-grid-line {
    position: absolute;
    background-color: #f0f0f0;
}
.chart-grid-line.horizontal {
    height: 1px;
    left: 0;
    right: 0;
}
.chart-grid-line.vertical {
    width: 1px;
    top: 0;
    bottom: 0;
}
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="page-header">
<h1 class="page-title">Dashboard</h1>
</div>

<?php if (!empty($low_stock_products)): ?>
<div class="dashboard-section" style="background: rgba(243, 156, 18, 0.08); border: 1px solid rgba(243, 156, 18, 0.2);">
<h2 class="section-title">Low Stock Alert</h2>
<p><?= count($low_stock_products) ?> items are running low.</p>
</div>
<?php endif; ?>

<div class="dashboard-section" style="background: transparent; box-shadow: none; padding: 0; margin-bottom: 10px;">
<h2 class="section-title">Quick Links</h2>
</div>

<div class="stats-grid">
<a href="/admin/sales" class="stat-card">
<div class="stat-icon sales"><i class="fas fa-dollar-sign"></i></div>
<div>
<div class="stat-title">Total Revenue</div>
<div class="stat-value">₱<?= number_format($total_sales ?? 0, 2) ?></div>
</div>
</a>
<a href="/admin/transactions" class="stat-card">
<div class="stat-icon orders"><i class="fas fa-shopping-cart"></i></div>
<div>
<div class="stat-title">Total Orders</div>
<div class="stat-value"><?= (int)($total_orders ?? 0) ?></div>
</div>
</a>
<a href="/admin/products" class="stat-card">
<div class="stat-icon products"><i class="fas fa-box"></i></div>
<div>
<div class="stat-title">Total Products</div>
<div class="stat-value"><?= (int)($total_products ?? 0) ?></div>
</div>
</a>
<a href="/admin/add-stock" class="stat-card">
<div class="stat-icon low-stock"><i class="fas fa-exclamation-triangle"></i></div>
<div>
<div class="stat-title">Low Stock Alert</div>
<div class="stat-value"><?= isset($low_stock_products) ? count($low_stock_products) : 0 ?> items</div>
</div>
</a>
</div>

<div class="dashboard-section">
<h2 class="section-title">Sales Overview</h2>
<div class="chart-container">
    <div class="chart-header">
        <div class="chart-title">Sales Trend</div>
        <div class="chart-badge">Threshold: Target</div>
    </div>
    
    <div class="chart-y-axis">
        <div>₱1.15M</div>
        <div>₱1.0M</div>
        <div>₱0.85M</div>
        <div>₱0.70M</div>
        <div>₱0.55M</div>
        <div>₱0.40M</div>
        <div>₱0.25M</div>
        <div>₱0.10M</div>
    </div>
    
    <div class="chart-x-axis">
        <div>Jan</div>
        <div>Feb</div>
        <div>Mar</div>
        <div>Apr</div>
        <div>May</div>
        <div>Jun</div>
        <div>Jul</div>
        <div>Aug</div>
    </div>
    
    <div class="chart-area">
        <div class="chart-grid">
            <div class="chart-grid-line horizontal" style="top: 0%;"></div>
            <div class="chart-grid-line horizontal" style="top: 14%;"></div>
            <div class="chart-grid-line horizontal" style="top: 28%;"></div>
            <div class="chart-grid-line horizontal" style="top: 42%;"></div>
            <div class="chart-grid-line horizontal" style="top: 56%;"></div>
            <div class="chart-grid-line horizontal" style="top: 70%;"></div>
            <div class="chart-grid-line horizontal" style="top: 84%;"></div>
            <div class="chart-grid-line horizontal" style="top: 100%;"></div>
            
            <div class="chart-grid-line vertical" style="left: 0%;"></div>
            <div class="chart-grid-line vertical" style="left: 14%;"></div>
            <div class="chart-grid-line vertical" style="left: 28%;"></div>
            <div class="chart-grid-line vertical" style="left: 42%;"></div>
            <div class="chart-grid-line vertical" style="left: 57%;"></div>
            <div class="chart-grid-line vertical" style="left: 71%;"></div>
            <div class="chart-grid-line vertical" style="left: 85%;"></div>
            <div class="chart-grid-line vertical" style="left: 100%;"></div>
        </div>
        
        <svg class="chart-svg">
            <path d="M 0,200 L 60,180 L 120,150 L 180,160 L 240,120 L 300,100 L 360,80 L 420,60" 
                  stroke="rgb(113, 36, 36)" stroke-width="3" fill="none" />
        </svg>
        
        <div class="chart-line">
            <div class="chart-point" style="left: 0%; top: 70%;">
                <div class="chart-label">₱0.23M</div>
            </div>
            <div class="chart-point" style="left: 14%; top: 65%;">
                <div class="chart-label">₱0.31M</div>
            </div>
            <div class="chart-point" style="left: 28%; top: 55%;">
                <div class="chart-label">₱0.49M</div>
            </div>
            <div class="chart-point" style="left: 42%; top: 58%;">
                <div class="chart-label">₱0.42M</div>
            </div>
            <div class="chart-point" style="left: 57%; top: 45%;">
                <div class="chart-label">₱0.65M</div>
            </div>
            <div class="chart-point" style="left: 71%; top: 35%;">
                <div class="chart-label">₱0.78M</div>
            </div>
            <div class="chart-point" style="left: 85%; top: 25%;">
                <div class="chart-label">₱0.92M</div>
            </div>
            <div class="chart-point" style="left: 100%; top: 15%;">
                <div class="chart-label">₱1.05M</div>
            </div>
        </div>
    </div>
</div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<?php if (!empty($low_stock_products)): ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
let productList = '<ul>';
<?php foreach ($low_stock_products as $product): ?>
productList += '<li><?= esc($product['name']) ?> (<?= esc($product['stock']) ?> left)</li>';
<?php endforeach; ?>
productList += '</ul>';

Swal.fire({
title: '<strong>Low Stock Alert!</strong>',
icon: 'warning',
html: 'The following items are running low on stock:' + productList,
showCloseButton: true,
focusConfirm: false,
confirmButtonText: 'Great!',
confirmButtonAriaLabel: 'Thumbs up, great!',
});
});
</script>
<?php endif; ?>
<?= $this->endSection() ?>