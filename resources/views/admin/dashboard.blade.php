@extends('admin.layout')

@section('title', 'Dashboard')

@section('styles')
/* Page-specific dashboard styles */
:root{--surface-color:#0f172a;--surface-border:#1f2937;--text-primary:#f8fafc;--text-muted:#94a3b8}
.page-header{margin-bottom:24px}
.page-title{font-size:24px;font-weight:600;color:var(--text-primary)}
.stats-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:20px;margin-bottom:20px}
.stat-card{background:var(--surface-color);border:1px solid var(--surface-border);border-radius:12px;padding:16px;text-decoration:none;color:var(--text-primary);box-shadow:0 10px 24px rgba(2,6,23,.45);transition:transform .2s,box-shadow .2s;display:flex;flex-direction:column;align-items:center;text-align:center}
.stat-card:hover{transform:translateY(-2px);box-shadow:0 16px 30px rgba(2,6,23,.55)}
.stat-title{color:var(--text-muted);font-weight:600}
.stat-value{color:var(--text-primary);font-weight:700}
.stat-icon{width:48px;height:48px;border-radius:12px;display:flex;align-items:center;justify-content:center;color:#fff;margin-bottom:10px;font-size:24px}
.stat-icon.sales{background:var(--success-color)}
.stat-icon.orders{background:var(--warning-color)}
.stat-icon.products{background:var(--primary-color)}
.stat-icon.low-stock{background:var(--danger-color)}
.dashboard-section{background:var(--surface-color);border-radius:12px;padding:20px;margin-bottom:24px;box-shadow:0 12px 28px rgba(2,6,23,.45);border:1px solid var(--surface-border)}
.section-title{font-size:18px;font-weight:600;color:var(--text-primary)}

/* Sales Overview Chart Styles */
.chart-container {
    position: relative;
    height: 400px;
    background-color: var(--surface-color);
    border-radius: 8px;
    overflow: hidden;
    padding: 20px;
    border: 1px solid var(--surface-border);
}
.chart-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
}
.chart-title {
    color: var(--primary-color);
    font-weight: 600;
    font-size: 18px;
}
.chart-badge {
    background-color: rgba(168, 85, 247, 0.15);
    color: var(--primary-color);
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
    color: var(--text-muted);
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
    color: var(--text-muted);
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
    background-color: var(--primary-color);
    border-radius: 50%;
    transform: translate(-50%, -50%);
    box-shadow: 0 0 0 3px rgba(168, 85, 247, 0.25);
}
.chart-label {
    position: absolute;
    color: var(--primary-color);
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
    background-color: #1f2937;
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
@endsection

@section('content')
<div class="page-header">
<h1 class="page-title">Dashboard</h1>
</div>

@if (!empty($low_stock_products))
<div class="dashboard-section" style="background: rgba(251, 191, 36, 0.12); border: 1px solid rgba(251, 191, 36, 0.35);">
<h2 class="section-title">Low Stock Alert</h2>
<p>{{ count($low_stock_products) }} items are running low.</p>
</div>
@endif

<div class="dashboard-section" style="background: transparent; box-shadow: none; border: none; padding: 0; margin-bottom: 10px;">
<h2 class="section-title">Quick Links</h2>
</div>

<div class="stats-grid">
<a href="/admin/sales" class="stat-card">
<div class="stat-icon sales"><i class="fas fa-dollar-sign"></i></div>
<div>
<div class="stat-title">Total Revenue</div>
<div class="stat-value">₱{{ number_format($total_sales ?? 0, 2) }}</div>
</div>
</a>
<a href="/admin/transactions" class="stat-card">
<div class="stat-icon orders"><i class="fas fa-shopping-cart"></i></div>
<div>
<div class="stat-title">Total Orders</div>
<div class="stat-value">{{ (int)($total_orders ?? 0) }}</div>
</div>
</a>
<a href="/admin/products" class="stat-card">
<div class="stat-icon products"><i class="fas fa-box"></i></div>
<div>
<div class="stat-title">Total Products</div>
<div class="stat-value">{{ (int)($total_products ?? 0) }}</div>
</div>
</a>
<a href="/admin/add-stock" class="stat-card">
<div class="stat-icon low-stock"><i class="fas fa-exclamation-triangle"></i></div>
<div>
<div class="stat-title">Low Stock Alert</div>
<div class="stat-value">{{ isset($low_stock_products) ? count($low_stock_products) : 0 }} items</div>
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
                  stroke="#a855f7" stroke-width="3" fill="none" />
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
@endsection

@section('scripts')
@if (!empty($low_stock_products))
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
const styleId = 'low-stock-alert-theme';
if (!document.getElementById(styleId)) {
    const style = document.createElement('style');
    style.id = styleId;
    style.textContent = ''
        + '.low-stock-popup{background:#0f172a !important;color:#e5e7eb !important;border:1px solid #334155 !important;}'
        + '.low-stock-title{color:#f8fafc !important;}'
        + '.low-stock-html{color:#cbd5e1 !important;}'
        + '.low-stock-confirm{background:#a855f7 !important;color:#fff !important;border-radius:10px !important;box-shadow:none !important;padding:12px 26px !important;font-size:20px !important;font-weight:700 !important;min-width:160px !important;}'
        + '.low-stock-confirm:hover{background:#9333ea !important;}';
    document.head.appendChild(style);
}

let productList = '';
@foreach ($low_stock_products as $product)
productList += '<li style="margin-bottom:6px;color:#e2e8f0;">{{ $product['name'] }} ({{ $product['stock'] }} left)</li>';
@endforeach

Swal.fire({
title: '<strong>Low Stock Alert!</strong>',
icon: 'warning',
iconColor: '#ef4444',
html: ''
    + '<div style="text-align:left;">'
    + '  <p style="margin:0 0 10px;color:#cbd5e1;">The following items are running low on stock:</p>'
    + '  <ul style="margin:0;padding-left:20px;line-height:1.45;max-height:240px;overflow-y:auto;word-break:break-word;">' + productList + '</ul>'
    + '</div>',
showCloseButton: true,
focusConfirm: false,
confirmButtonText: 'Great!',
confirmButtonAriaLabel: 'Thumbs up, great!',
width: 560,
customClass: {
    popup: 'low-stock-popup',
    title: 'low-stock-title',
    htmlContainer: 'low-stock-html',
    confirmButton: 'low-stock-confirm'
},
buttonsStyling: false,
});
});
</script>
@endif
@endsection
