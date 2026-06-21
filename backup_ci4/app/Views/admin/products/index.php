<?php $session = session(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Products</title>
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
        
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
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
        
        .btn-danger {
            background: var(--danger-color);
            color: white;
        }
        
        .btn-danger:hover {
            background: #c0392b;
        }

        .btn-info {
            background: rgb(113, 36, 36);
            color: white;
        }

        .btn-info:hover {
            background: #333;
        }
        
        .btn-sm {
            padding: 6px 12px;
            font-size: 14px;
        }
        
        .table-container {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            overflow: hidden;
        }
        .table-tools{display:flex;justify-content:flex-end;align-items:center;padding:10px}
        .table-search{padding:8px 10px;border:2px solid #333;border-radius:6px;min-width:220px;background:#fff}
        .table-search:focus{outline:none;border-color:rgb(113, 36, 36);box-shadow:0 0 0 2px rgba(113,36,36,0.15)}
        
        table {
            width: 100%;
            border-collapse: collapse;
            border: 2px solid #e5e7eb;
            background: #fff;
        }
        
        th, td {
            padding: 15px 20px;
            text-align: left;
        }
        
        th, td { border: 1px solid #e5e7eb; }
        .table-footer{display:flex;justify-content:space-between;align-items:center;padding:10px}
        .pagination{display:flex;gap:6px;align-items:center}
        .pagination button{padding:6px 10px;border:1px solid #e5e7eb;border-radius:6px;background:#fff;cursor:pointer}
        .pagination button.active{background:rgb(113, 36, 36);color:#fff;border-color:rgb(113, 36, 36)}
        .pagination button:disabled{opacity:.5;cursor:not-allowed}
        
        .product-image {
            width: 50px;
            height: 50px;
            object-fit: cover;
            border-radius: 8px;
        }
        
        .status-badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .status-available {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .status-low {
            background-color: #fff3cd;
            color: #856404;
            border: 1px solid #ffeaa7;
        }
        
        .status-out {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .actions {
            display: flex;
            gap: 10px;
        }
        
        .alert {
            padding: 15px;
            border-radius: 6px;
            margin-bottom: 20px;
        }
        
        .alert-success {
            background: rgba(46, 204, 113, 0.1);
            color: var(--success-color);
            border: 1px solid rgba(46, 204, 113, 0.3);
        }
        
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #8395a7;
        }
        
        .empty-state i {
            font-size: 48px;
            margin-bottom: 20px;
            opacity: 0.5;
        }
        
        .empty-state h3 {
            font-size: 20px;
            margin-bottom: 10px;
        }
        
        .empty-state p {
            margin-bottom: 20px;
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
            <div class="nav-title">Management</div>
            <a href="/admin/staff">
                <i class="fas fa-users"></i>
                <span>Manage Staff</span>
            </a>
            <a href="/admin/payments">
                <i class="fas fa-credit-card"></i>
                <span>Payment</span>
            </a>
        </div>

                <div class="nav-section">
                    <div class="nav-title">Inventory</div>
                    <a href="/admin/products" class="active">
                        <i class="fas fa-motorcycle"></i>
                        <span>Manage Products</span>
                    </a>
                    <a href="/admin/add-stock">
                        <i class="fas fa-boxes"></i>
                        <span>Inventory</span>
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
        </div>
    </nav>

    <div class="content">
        <div class="page-header">
            <h1 class="page-title"><?= isset($isManageStock) && $isManageStock ? 'Inventory' : 'Manage Products' ?></h1>
            <?php if (!(isset($isManageStock) && $isManageStock)): ?>
                <a href="/admin/add-product" class="btn btn-primary add-product-link">
                    <i class="fas fa-plus"></i> Add New Product
                </a>
            <?php endif; ?>
        </div>
        
        <?php if(session()->has('message')): ?>
            <div class="alert alert-success">
                <?= session('message') ?>
            </div>
        <?php endif; ?>
        
        <div class="table-container">
            <?php if(empty($products)): ?>
                <div class="empty-state">
                    <i class="fas fa-box-open"></i>
                    <h3>No Products Found</h3>
                    <p>Start adding products to your inventory</p>
                    <a href="/admin/add-product" class="btn btn-primary add-product-link">
                        <i class="fas fa-plus"></i> Add First Product
                    </a>
                </div>
            <?php else: ?>
                <div class="table-tools">
                    <input type="text" id="productsSearch" class="table-search" placeholder="Search...">
                </div>
                <table id="productsTable">
                    <thead>
                        <tr>
                            <?php if (!(isset($isManageStock) && $isManageStock)): ?>
                                <th>Image</th>
                            <?php endif; ?>
                            <th>Name</th>
                            <th>Category</th>
                            <th>Price</th>
                            <th><?= (isset($isManageStock) && $isManageStock) ? 'Stock' : 'Quantity' ?></th>
                            <?php if (isset($isManageStock) && $isManageStock): ?>
                                <th>Stock Alert</th>
                                <th>Records</th>
                            <?php endif; ?>
                            <?php if (!(isset($isManageStock) && $isManageStock)): ?>
                                <th>Sold</th>
                                <th>Actions</th>
                            <?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($products as $product): ?>
                            <tr>
                                <?php if (!(isset($isManageStock) && $isManageStock)): ?>
                                <td>
                                    <?php if($product['image'] && file_exists(ROOTPATH . 'public/uploads/' . $product['image'])): ?>
                                        <img src="<?= base_url('uploads/' . $product['image']) ?>" alt="<?= $product['name'] ?>" class="product-image">
                                    <?php else: ?>
                                        <img src="<?= base_url('uploads/default.jpg') ?>" alt="Default" class="product-image">
                                    <?php endif; ?>
                                </td>
                                </td>
                                <?php endif; ?>
                                <td><?= $product['name'] ?></td>
                                <td><?= $product['category'] ?></td>
                                <td>₱<?= number_format($product['price'], 2) ?></td>
                                <td><?= ($product['stock'] > 0) ? $product['stock'] : '<span class="text-danger">Out of Stock</span>' ?></td>
                                <?php if (isset($isManageStock) && $isManageStock): ?>
                                <td>
                                    <?php 
                                    $stock = (int)$product['stock'];
                                    if ($stock === 0): ?>
                                        <span class="status-badge status-out">Out of Stock</span>
                                    <?php elseif ($stock < 5): ?>
                                        <span class="status-badge status-low">Low Stock</span>
                                    <?php else: ?>
                                        <span class="status-badge status-available">Available</span>
                                    <?php endif; ?>
                                </td>
                                <td class="actions">
                                    <a href="/admin/stock-history/<?= $product['id'] ?>" data-product-id="<?= $product['id'] ?>" class="btn btn-info btn-sm stock-records-link">
                                        <i class="fas fa-clipboard-list"></i> Records
                                    </a>
                                </td>
                                <?php endif; ?>
                                <?php if (!(isset($isManageStock) && $isManageStock)): ?>
                                <td><?= isset($soldCounts[$product['name']]) ? $soldCounts[$product['name']] : 0 ?></td>
                                <td class="actions">
                                    <a href="/admin/products/edit/<?= $product['id'] ?>" data-product-id="<?= $product['id'] ?>" class="btn btn-secondary btn-sm product-update-link">
                                        <i class="fas fa-edit"></i> Update
                                    </a>
                                    <a href="/admin/products/price-history/<?= $product['id'] ?>" data-product-id="<?= $product['id'] ?>" class="btn btn-info btn-sm price-history-link">
                                        <i class="fas fa-history"></i> History
                                    </a>
                                </td>
                                <?php endif; ?>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <div class="table-footer">
                    <span class="muted" id="prodInfo"></span>
                    <div class="pagination" id="prodPagination"></div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div id="addProductModal" class="ap-modal" style="display:none;">
        <div class="ap-modal-backdrop"></div>
        <div class="ap-modal-dialog">
            <div class="ap-modal-header">
                <div class="ap-modal-title">Add New Product</div>
                <button id="addProductClose" class="ap-close-btn"><i class="fas fa-times"></i></button>
            </div>
            <div class="ap-modal-body"></div>
        </div>
    </div>

    <div id="addProductModal" class="ap-modal" style="display:none;">
        <div class="ap-modal-backdrop"></div>
        <div class="ap-modal-dialog">
            <div class="ap-modal-header">
                <div class="ap-modal-title">Add New Product</div>
                <button id="addProductClose" class="ap-close-btn"><i class="fas fa-times"></i></button>
            </div>
            <div class="ap-modal-body"></div>
        </div>
    </div>

    <div id="addStockModal" class="as-modal" style="display:none;">
        <div class="as-modal-backdrop"></div>
        <div class="as-modal-dialog">
            <div class="as-modal-header">
                <div class="as-modal-title">Add Stock</div>
                <button id="addStockClose" class="as-close-btn"><i class="fas fa-times"></i></button>
            </div>
            <div class="as-modal-body"></div>
        </div>
    </div>

    <div id="priceHistoryModal" class="ph-modal" style="display:none;">
        <div class="ph-modal-backdrop"></div>
        <div class="ph-modal-dialog">
            <div class="ph-modal-header">
                <div class="ph-modal-title">Price History</div>
                <button id="priceHistoryClose" class="ph-close-btn"><i class="fas fa-times"></i></button>
            </div>
            <div class="ph-modal-body"></div>
        </div>
    </div>

    <div id="stockRecordsModal" class="sr-modal" style="display:none;">
        <div class="sr-modal-backdrop"></div>
        <div class="sr-modal-dialog">
            <div class="sr-modal-header">
                <div class="sr-modal-title">Stock Records</div>
                <button id="stockRecordsClose" class="sr-close-btn"><i class="fas fa-times"></i></button>
            </div>
            <div class="sr-modal-body"></div>
        </div>
    </div>

    <style>
        .ph-modal{position:fixed;top:0;left:0;right:0;bottom:0;z-index:2000}
        .ph-modal-backdrop{position:absolute;top:0;left:0;right:0;bottom:0;background:rgba(0,0,0,0.5)}
        .ph-modal-dialog{position:relative;background:#fff;border-radius:10px;box-shadow:0 10px 30px rgba(0,0,0,0.2);width:90%;max-width:700px;margin:60px auto;overflow:hidden}
        .ph-modal-header{display:flex;justify-content:space-between;align-items:center;padding:14px 16px;border-bottom:1px solid #e5e7eb}
        .ph-modal-title{font-weight:600;color:#333}
        .ph-close-btn{background:transparent;border:none;color:#333;cursor:pointer;font-size:18px}
        .ph-modal-body{padding:16px}
        .ph-table{width:100%;border-collapse:collapse}
        .ph-table th,.ph-table td{border:1px solid #e5e7eb;padding:10px;text-align:left}
        .ph-table th{background:#f8f9fa}
        .sr-modal{position:fixed;top:0;left:0;right:0;bottom:0;z-index:2000}
        .sr-modal-backdrop{position:absolute;top:0;left:0;right:0;bottom:0;background:rgba(0,0,0,0.5)}
        .sr-modal-dialog{position:relative;background:#fff;border-radius:10px;box-shadow:0 10px 30px rgba(0,0,0,0.2);width:92%;max-width:760px;margin:60px auto;overflow:hidden}
        .sr-modal-header{display:flex;justify-content:space-between;align-items:center;padding:14px 16px;border-bottom:1px solid #e5e7eb}
        .sr-modal-title{font-weight:600;color:#333}
        .sr-close-btn{background:transparent;border:none;color:#333;cursor:pointer;font-size:18px}
        .sr-modal-body{padding:16px}
        .sr-table{width:100%;border-collapse:collapse}
        .sr-table th,.sr-table td{border:1px solid #e5e7eb;padding:10px;text-align:left}
        .sr-table th{background:#f8f9fa}
        .ap-modal{position:fixed;top:0;left:0;right:0;bottom:0;z-index:2000}
        .ap-modal-backdrop{position:absolute;top:0;left:0;right:0;bottom:0;background:rgba(0,0,0,0.5)}
        .ap-modal-dialog{position:relative;background:#fff;border-radius:10px;box-shadow:0 10px 30px rgba(0,0,0,0.2);width:92%;max-width:760px;margin:60px auto;overflow:hidden}
        .ap-modal-header{display:flex;justify-content:space-between;align-items:center;padding:14px 16px;border-bottom:1px solid #e5e7eb}
        .ap-modal-title{font-weight:600;color:#333}
        .ap-close-btn{background:transparent;border:none;color:#333;cursor:pointer;font-size:18px}
        .ap-modal-body{padding:16px}
        .as-modal{position:fixed;top:0;left:0;right:0;bottom:0;z-index:2000}
        .as-modal-backdrop{position:absolute;top:0;left:0;right:0;bottom:0;background:rgba(0,0,0,0.5)}
        .as-modal-dialog{position:relative;background:#fff;border-radius:10px;box-shadow:0 10px 30px rgba(0,0,0,0.2);width:92%;max-width:760px;margin:60px auto;overflow:hidden}
        .as-modal-header{display:flex;justify-content:space-between;align-items:center;padding:14px 16px;border-bottom:1px solid #e5e7eb}
        .as-modal-title{font-weight:600;color:#333}
        .as-close-btn{background:transparent;border:none;color:#333;cursor:pointer;font-size:18px}
        .as-modal-body{padding:16px}
    </style>

    <div id="editProductModal" class="ep-modal" style="display:none;">
        <div class="ep-modal-backdrop"></div>
        <div class="ep-modal-dialog">
            <div class="ep-modal-header">
                <div class="ep-modal-title">Update Product Price</div>
                <button id="editProductClose" class="ep-close-btn"><i class="fas fa-times"></i></button>
            </div>
            <div class="ep-modal-body"></div>
        </div>
    </div>

    <style>
        .ep-modal{position:fixed;top:0;left:0;right:0;bottom:0;z-index:2001}
        .ep-modal-backdrop{position:absolute;top:0;left:0;right:0;bottom:0;background:rgba(0,0,0,0.5)}
        .ep-modal-dialog{position:relative;background:#fff;border-radius:10px;box-shadow:0 10px 30px rgba(0,0,0,0.2);width:92%;max-width:760px;margin:60px auto;max-height:85vh;display:flex;flex-direction:column}
        .ep-modal-header{display:flex;justify-content:space-between;align-items:center;padding:14px 16px;border-bottom:1px solid #e5e7eb}
        .ep-modal-title{font-weight:600;color:#333}
        .ep-close-btn{background:transparent;border:none;color:#333;cursor:pointer;font-size:18px}
        .ep-modal-body{padding:16px;overflow-y:auto;flex:1 1 auto}
        .form-group{margin-bottom:16px}
        .form-label{display:block;margin-bottom:8px;font-weight:600}
        .form-control{width:100%;padding:10px;border:1px solid #e5e7eb;border-radius:6px}
        .form-actions{display:flex;justify-content:flex-end;gap:10px;margin-top:16px}
        .current-image img{width:100px;height:100px;object-fit:cover;border-radius:6px;border:1px solid #ddd}
        .readonly-note{font-size:12px;color:#777;margin-top:6px}
    </style>

    <script>
        function logout() {
            window.location.href = "<?= base_url('logout') ?>";
        }
        (function(){
            var table = document.getElementById('productsTable');
            if(!table){ return; }
            var tbody = table.querySelector('tbody');
            var allRows = Array.prototype.slice.call(tbody.querySelectorAll('tr'));
            var searchInput = document.getElementById('productsSearch');
            var pagination = document.getElementById('prodPagination');
            var info = document.getElementById('prodInfo');
            var pageSize = 10;
            var currentPage = 1;
            var filtered = allRows.slice();

            function applyFilter(){
                var q = (searchInput && searchInput.value || '').toLowerCase().trim();
                if(!q){ filtered = allRows.slice(); }
                else {
                    filtered = allRows.filter(function(tr){ return tr.textContent.toLowerCase().indexOf(q) !== -1; });
                }
                currentPage = 1;
                render();
            }

            function render(){
                while(tbody.firstChild){ tbody.removeChild(tbody.firstChild); }
                var total = filtered.length;
                var totalPages = Math.max(1, Math.ceil(total / pageSize));
                if(currentPage > totalPages) currentPage = totalPages;
                var start = (currentPage - 1) * pageSize;
                var end = start + pageSize;
                filtered.slice(start, end).forEach(function(r){ tbody.appendChild(r); });
                if(info){
                    var showingStart = total === 0 ? 0 : (start + 1);
                    var showingEnd = Math.min(end, total);
                    info.textContent = 'Showing ' + showingStart + ' to ' + showingEnd + ' of ' + total + ' entries';
                }
                if(pagination){
                    while(pagination.firstChild){ pagination.removeChild(pagination.firstChild); }
                    var prev = document.createElement('button');
                    prev.textContent = 'Prev';
                    prev.disabled = currentPage === 1;
                    prev.onclick = function(){ if(currentPage>1){ currentPage--; render(); } };
                    pagination.appendChild(prev);
                    var totalPagesToShow = Math.min(totalPages, 10);
                    for(var i=1;i<=totalPagesToShow;i++){
                        var btn = document.createElement('button');
                        btn.textContent = String(i);
                        if(i === currentPage){ btn.classList.add('active'); }
                        (function(page){ btn.onclick = function(){ currentPage = page; render(); }; })(i);
                        pagination.appendChild(btn);
                    }
                    var next = document.createElement('button');
                    next.textContent = 'Next';
                    next.disabled = currentPage === totalPages;
                    next.onclick = function(){ if(currentPage<totalPages){ currentPage++; render(); } };
                    pagination.appendChild(next);
                }
            }

            if(searchInput){ searchInput.addEventListener('input', applyFilter); }
            applyFilter();
        })();

        (function(){
            var modal = document.getElementById('addStockModal');
            var modalBody = modal ? modal.querySelector('.as-modal-body') : null;
            var modalTitle = modal ? modal.querySelector('.as-modal-title') : null;
            function openModal(){ if(modal){ modal.style.display = 'block'; } }
            function closeModal(){ if(modal){ modal.style.display = 'none'; if(modalBody){ modalBody.innerHTML = ''; } } }
            var closeBtn = document.getElementById('addStockClose');
            if(closeBtn){ closeBtn.addEventListener('click', closeModal); }
            if(modal){ modal.addEventListener('click', function(e){ if(e.target.classList.contains('as-modal-backdrop')) closeModal(); }); }

            document.addEventListener('click', function(e){
                var link = e.target.closest('.add-stock-link');
                if(!link){ return; }
                e.preventDefault();
                fetch('/admin/add-stock/new', { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                    .then(function(r){ return r.text(); })
                    .then(function(html){
                        if(!modalBody || !modalTitle){ return; }
                        var tmp = document.createElement('div');
                        tmp.innerHTML = html;
                        var titleEl = tmp.querySelector('h1, h2, .page-title');
                        var formContainer = tmp.querySelector('.form-container');
                        var formEl = tmp.querySelector('form');
                        modalTitle.textContent = titleEl ? titleEl.textContent : 'Add Stock';
                        if(formContainer){
                            modalBody.innerHTML = formContainer.outerHTML;
                        } else if(formEl) {
                            modalBody.innerHTML = formEl.outerHTML;
                        } else {
                            modalBody.innerHTML = html;
                        }
                        openModal();
                    })
                    .catch(function(){ alert('Failed to load add stock form'); });
            });
        })();

        (function(){
            var modal = document.getElementById('addProductModal');
            var modalBody = modal ? modal.querySelector('.ap-modal-body') : null;
            var modalTitle = modal ? modal.querySelector('.ap-modal-title') : null;
            function openModal(){ if(modal){ modal.style.display = 'block'; } }
            function closeModal(){ if(modal){ modal.style.display = 'none'; if(modalBody){ modalBody.innerHTML = ''; } } }
            var closeBtn = document.getElementById('addProductClose');
            if(closeBtn){ closeBtn.addEventListener('click', closeModal); }
            if(modal){ modal.addEventListener('click', function(e){ if(e.target.classList.contains('ap-modal-backdrop')) closeModal(); }); }

            document.addEventListener('click', function(e){
                var link = e.target.closest('.add-product-link');
                if(!link){ return; }
                e.preventDefault();
                fetch('/admin/add-product', { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                    .then(function(r){ return r.text(); })
                    .then(function(html){
                        if(!modalBody || !modalTitle){ return; }
                        var tmp = document.createElement('div');
                        tmp.innerHTML = html;
                        var titleEl = tmp.querySelector('h1, h2, .page-title');
                        var formContainer = tmp.querySelector('.form-container');
                        var formEl = tmp.querySelector('form');
                        modalTitle.textContent = titleEl ? titleEl.textContent : 'Add New Product';
                        if(formContainer){
                            modalBody.innerHTML = formContainer.outerHTML;
                        } else if(formEl) {
                            modalBody.innerHTML = formEl.outerHTML;
                        } else {
                            modalBody.innerHTML = html;
                        }
                        openModal();
                    })
                    .catch(function(){ alert('Failed to load add product form'); });
            });
        })();

        (function(){
            var em = document.getElementById('editProductModal');
            var emBody = em ? em.querySelector('.ep-modal-body') : null;
            var emTitle = em ? em.querySelector('.ep-modal-title') : null;
            function open(){ if(em){ em.style.display='block'; } }
            function close(){ if(em){ em.style.display='none'; } }
            var closeBtn = document.getElementById('editProductClose');
            if(closeBtn){ closeBtn.addEventListener('click', close); }
            if(em){ em.addEventListener('click', function(e){ if(e.target.classList.contains('ep-modal-backdrop')) close(); }); }

            function renderForm(p){
                var imgHtml = '<div class="current-image"><p>Current Image:</p>'+
                              '<img src="<?= base_url('uploads/') ?>'+(p && p.image ? p.image : 'default.jpg')+'" alt="'+(p && p.name ? p.name : 'Product')+'"></div>';
                return '<form action="/admin/products/update/'+p.id+'" method="post">'
                    +'<div class="form-group"><label class="form-label">Product Name</label><input type="text" class="form-control" value="'+(p.name||'')+'" readonly><div class="readonly-note">Name is read-only.</div></div>'
                    +'<div class="form-group"><label class="form-label">Description</label><textarea class="form-control" readonly>'+(p.description||'')+'</textarea><div class="readonly-note">Description is read-only.</div></div>'
                    +'<div class="form-group"><label class="form-label">Price (₱)</label><input type="number" name="price" class="form-control" step="0.01" value="'+(p.price||0)+'" required></div>'
                    +'<div class="form-group"><label class="form-label">Stock Quantity</label><input type="number" class="form-control" value="'+(p.stock||0)+'" readonly><div class="readonly-note">Stock is managed in Inventory.</div></div>'
                    +'<div class="form-group"><label class="form-label">Category</label><input type="text" class="form-control" value="'+(p.category||'')+'" readonly><div class="readonly-note">Category is read-only.</div></div>'
                    +'<div class="form-group"><label class="form-label">Product Image</label>'+imgHtml+'<div class="readonly-note">Image cannot be changed here.</div></div>'
                    +'<div class="form-actions"><button type="button" class="btn btn-secondary" id="editCancelBtn">Cancel</button><button type="submit" class="btn btn-primary">Update Price</button></div>'
                +'</form>';
            }

            document.addEventListener('click', function(e){
                var link = e.target.closest('.product-update-link');
                if(!link){ return; }
                var id = link.getAttribute('data-product-id');
                if(!id){ return; }
                e.preventDefault();
                fetch('/admin/products/edit/' + id + '?ajax=1', { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                    .then(function(r){
                        var ct = r.headers.get('content-type') || '';
                        if(ct.indexOf('application/json') !== -1){ return r.json().then(function(p){ return { kind:'json', data:p }; }); }
                        return r.text().then(function(t){ return { kind:'html', data:t }; });
                    })
                    .then(function(res){
                        if(!emBody || !emTitle){ return; }
                        emTitle.textContent = 'Update Product Price';
                        if(res.kind === 'json'){
                            emBody.innerHTML = renderForm(res.data);
                        } else {
                            var tmp = document.createElement('div'); tmp.innerHTML = res.data;
                            var fc = tmp.querySelector('.form-container');
                            var html = fc ? fc.innerHTML : (tmp.querySelector('form') ? tmp.querySelector('form').outerHTML : res.data);
                            emBody.innerHTML = html;
                        }
                        var cancel = document.getElementById('editCancelBtn');
                        if(cancel){ cancel.addEventListener('click', close); }
                        open();
                    })
                    .catch(function(){ alert('Failed to load edit form'); });
            });
        })();

        (function(){
            var modal = document.getElementById('priceHistoryModal');
            var modalBody = modal ? modal.querySelector('.ph-modal-body') : null;
            var modalTitle = modal ? modal.querySelector('.ph-modal-title') : null;
            function openModal(){ if(modal){ modal.style.display = 'block'; } }
            function closeModal(){ if(modal){ modal.style.display = 'none'; } }
            var closeBtn = document.getElementById('priceHistoryClose');
            if(closeBtn){ closeBtn.addEventListener('click', closeModal); }
            if(modal){ modal.addEventListener('click', function(e){ if(e.target.classList.contains('ph-modal-backdrop')) closeModal(); }); }

            function formatCurrency(n){
                var num = parseFloat(n);
                if(isNaN(num)) return n;
                return '₱' + num.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ',');
            }

            function renderTable(history){
                var rows = '';
                if(Array.isArray(history) && history.length){
                    rows = history.map(function(h){
                        return '<tr>'+
                            '<td>'+formatCurrency(h.old_price)+'</td>'+
                            '<td>'+formatCurrency(h.new_price)+'</td>'+
                            '<td>'+ (h.changed_at || '') +'</td>'+
                        '</tr>';
                    }).join('');
                } else {
                    rows = '<tr><td colspan="3">No price history found for this product.</td></tr>';
                }
                return '<table class="ph-table">'+
                    '<thead><tr><th>Old Price</th><th>New Price</th><th>Date Changed</th></tr></thead>'+
                    '<tbody>'+rows+'</tbody>'+
                    '</table>';
            }

            document.addEventListener('click', function(e){
                var link = e.target.closest('.price-history-link');
                if(!link){ return; }
                var id = link.getAttribute('data-product-id');
                if(!id){ return; }
                e.preventDefault();
                fetch('/admin/products/price-history/' + id + '?ajax=1', { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                    .then(function(r){
                        var ct = r.headers.get('content-type') || '';
                        if(ct.indexOf('application/json') !== -1){ return r.json().then(function(d){ return { kind:'json', data:d }; }); }
                        return r.text().then(function(t){ return { kind:'html', data:t }; });
                    })
                    .then(function(res){
                        if(!modalBody || !modalTitle){ return; }
                        if(res.kind === 'json'){
                            modalTitle.textContent = 'Price History for ' + (res.data.product && res.data.product.name ? res.data.product.name : 'Product');
                            modalBody.innerHTML = renderTable(res.data.priceHistory || []);
                        } else {
                            var tmp = document.createElement('div'); tmp.innerHTML = res.data;
                            var titleEl = tmp.querySelector('h2');
                            var tableEl = tmp.querySelector('table');
                            modalTitle.textContent = titleEl ? titleEl.textContent : 'Price History';
                            modalBody.innerHTML = tableEl ? tableEl.outerHTML : res.data;
                        }
                        openModal();
                    })
                    .catch(function(){ alert('Failed to load price history'); });
            });
        })();

        (function(){
            var modal = document.getElementById('stockRecordsModal');
            var modalBody = modal ? modal.querySelector('.sr-modal-body') : null;
            var modalTitle = modal ? modal.querySelector('.sr-modal-title') : null;
            function openModal(){ if(modal){ modal.style.display = 'block'; } }
            function closeModal(){ if(modal){ modal.style.display = 'none'; } }
            var closeBtn = document.getElementById('stockRecordsClose');
            if(closeBtn){ closeBtn.addEventListener('click', closeModal); }
            if(modal){ modal.addEventListener('click', function(e){ if(e.target.classList.contains('sr-modal-backdrop')) closeModal(); }); }

            function renderTable(records){
                var rows = '';
                if(Array.isArray(records) && records.length){
                    rows = records.map(function(r){
                        return '<tr>'+
                            '<td>'+ (r.quantity != null ? r.quantity : '') +'</td>'+
                            '<td>'+ (r.added_by || '') +'</td>'+
                            '<td>'+ (r.note || '') +'</td>'+
                            '<td>'+ (r.created_at || '') +'</td>'+
                        '</tr>';
                    }).join('');
                } else {
                    rows = '<tr><td colspan="4">No stock records found for this product.</td></tr>';
                }
                return '<table class="sr-table">'+
                    '<thead><tr><th>Quantity</th><th>Added By</th><th>Note</th><th>Date Added</th></tr></thead>'+
                    '<tbody>'+rows+'</tbody>'+
                    '</table>';
            }

            document.addEventListener('click', function(e){
                var link = e.target.closest('.stock-records-link');
                if(!link){ return; }
                var id = link.getAttribute('data-product-id');
                if(!id){ return; }
                e.preventDefault();
                fetch('/admin/stock-history/' + id, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                    .then(function(r){
                        var ct = r.headers.get('content-type') || '';
                        if(ct.indexOf('application/json') !== -1){ return r.json().then(function(d){ return { kind:'json', data:d }; }); }
                        return r.text().then(function(t){ return { kind:'html', data:t }; });
                    })
                    .then(function(res){
                        if(!modalBody || !modalTitle){ return; }
                        if(res.kind === 'json'){
                            modalTitle.textContent = 'Stock Records';
                            modalBody.innerHTML = renderTable(res.data.records || []);
                        } else {
                            var tmp = document.createElement('div'); tmp.innerHTML = res.data;
                            var titleEl = tmp.querySelector('h1, h2, .page-title');
                            var tableEl = tmp.querySelector('table');
                            modalTitle.textContent = titleEl ? titleEl.textContent : 'Stock Records';
                            modalBody.innerHTML = tableEl ? tableEl.outerHTML : res.data;
                        }
                        openModal();
                    })
                    .catch(function(){ alert('Failed to load stock records'); });
            });
        })();
    </script>
</body>
</html>
