@extends('admin.layout')

@section('title', isset($isManageStock) && $isManageStock ? 'Inventory' : 'Manage Products')

@section('styles')
<style>
.table tbody tr:hover {
    background: #334155 !important;
}

.table tbody tr:hover td {
    background: #334155 !important;
}

.table tbody tr:hover td,
.table tbody tr:hover .product-name,
.table tbody tr:hover .product-description,
.table tbody tr:hover .badge,
.table tbody tr:hover i {
    color: #f8fafc !important;
}

.search-group {
    display: flex;
    gap: 10px;
    align-items: center;
    flex-wrap: wrap;
}

.search-group input[name="search"] {
    min-width: 260px;
    background: #ffffff;
    color: #111827;
    border: 2px solid #cbd5e1;
}

.search-group input[name="search"]::placeholder {
    color: #6b7280;
}

.search-group input[name="search"]:focus {
    border-color: #60a5fa;
    box-shadow: 0 0 0 3px rgba(96, 165, 250, 0.25);
}

/* Match Add Stock action button to system theme */
.table .btn-success {
    background: var(--primary-color);
    border-color: var(--primary-color);
    color: #ffffff;
}

.table .btn-success:hover,
.table .btn-success:focus {
    background: #9333ea;
    border-color: #9333ea;
    color: #ffffff;
}
</style>
@endsection

@section('content')
<div class="page-header">
    <h1 class="page-title">{{ isset($isManageStock) && $isManageStock ? 'Inventory' : 'Manage Products' }}</h1>
    @if(!(isset($isManageStock) && $isManageStock))
        <a href="{{ route('admin.products.create') }}" class="btn btn-primary add-product-link">
            <i class="fas fa-plus"></i> Add New Product
        </a>
    @endif
</div>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif

<div class="card">
    <div class="card-header">
        <form action="{{ isset($isManageStock) && $isManageStock ? route('admin.products.manage_stock') : route('admin.products') }}" method="get" class="search-form">
            <div class="search-group">
                <input type="text" name="search" class="form-control" placeholder="Search products..." value="{{ $search ?? '' }}">
                <select name="category" class="form-control">
                    <option value="">All Categories</option>
                    <option value="System Unit" {{ ($category ?? '') == 'System Unit' ? 'selected' : '' }}>System Unit</option>
                    <option value="GPU" {{ ($category ?? '') == 'GPU' ? 'selected' : '' }}>GPU</option>
                    <option value="Motherboard" {{ ($category ?? '') == 'Motherboard' ? 'selected' : '' }}>Motherboard</option>
                    <option value="RAM" {{ ($category ?? '') == 'RAM' ? 'selected' : '' }}>RAM</option>
                    <option value="Storage" {{ ($category ?? '') == 'Storage' ? 'selected' : '' }}>Storage</option>
                    <option value="Power Supply" {{ ($category ?? '') == 'Power Supply' ? 'selected' : '' }}>Power Supply</option>
                    <option value="Case" {{ ($category ?? '') == 'Case' ? 'selected' : '' }}>Case</option>
                    <option value="Cooling" {{ ($category ?? '') == 'Cooling' ? 'selected' : '' }}>Cooling</option>
                    <option value="Peripherals" {{ ($category ?? '') == 'Peripherals' ? 'selected' : '' }}>Peripherals</option>
                    <option value="Accessories" {{ ($category ?? '') == 'Accessories' ? 'selected' : '' }}>Accessories</option>
                </select>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-search"></i> Search
                </button>
                @if(!empty($search) || !empty($category))
                    <a href="{{ isset($isManageStock) && $isManageStock ? route('admin.products.manage_stock') : route('admin.products') }}" class="btn btn-secondary">Clear</a>
                @endif
            </div>
        </form>
    </div>
    <div class="card-body">
        @if($products->isEmpty())
            <div class="empty-state">
                <i class="fas fa-box-open"></i>
                <p>No products found.</p>
            </div>
        @else
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Image</th>
                            <th>Name</th>
                            <th>Category</th>
                            <th>Price</th>
                            <th>Stock</th>
                            @if(isset($isManageStock) && $isManageStock)
                                <th>Sold</th>
                                <th>Action</th>
                            @else
                                <th>Actions</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($products as $product)
                            <tr>
                                <td>
                                    @php
                                        $imageSrc = (!empty($product->image) && file_exists(public_path('uploads/' . $product->image)))
                                            ? asset('uploads/' . $product->image)
                                            : asset('placeholder.svg');
                                    @endphp
                                    <img src="{{ $imageSrc }}" alt="{{ $product->name }}" class="product-thumbnail">
                                </td>
                                <td>
                                    <div class="product-name">{{ $product->name }}</div>
                                    <div class="product-description">{{ Str::limit($product->description, 50) }}</div>
                                </td>
                                <td><span class="badge badge-info">{{ $product->category === 'CPU' ? 'System Unit' : $product->category }}</span></td>
                                <td>₱{{ number_format($product->price, 2) }}</td>
                                <td>
                                    <span class="badge {{ $product->stock > 10 ? 'badge-success' : ($product->stock > 0 ? 'badge-warning' : 'badge-danger') }}">
                                        {{ $product->stock }}
                                    </span>
                                </td>
                                @if(isset($isManageStock) && $isManageStock)
                                    <td>
                                        <span class="badge badge-secondary">
                                            {{ $soldCounts[$product->name] ?? 0 }} sold
                                        </span>
                                    </td>
                                    <td>
                                        <button type="button" class="btn btn-sm btn-success" onclick="openAddStockModal({{ $product->id }}, '{{ addslashes($product->name) }}', {{ $product->stock }})">
                                            <i class="fas fa-plus"></i> Add Stock
                                        </button>
                                    </td>
                                @else
                                    <td>
                                        <div class="action-buttons">
                                            <a href="{{ route('admin.products.edit', $product->id) }}" class="btn btn-sm btn-info" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="{{ route('admin.products.delete', $product->id) }}" class="btn btn-sm btn-danger js-delete-product" title="Delete">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </div>
                                    </td>
                                @endif
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>

@if(isset($isManageStock) && $isManageStock)
<!-- Add Stock Modal -->
<div id="addStockModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Add Stock</h3>
            <span class="close" onclick="closeAddStockModal()">&times;</span>
        </div>
        <form action="{{ route('admin.stock.submit') }}" method="post">
            @csrf
            <div class="modal-body">
                <input type="hidden" id="stock_product_id" name="product_id">
                <div class="form-group">
                    <label class="form-label">Product</label>
                    <input type="text" id="stock_product_name" class="form-control" readonly>
                </div>
                <div class="form-group">
                    <label class="form-label">Current Stock</label>
                    <input type="text" id="stock_current_stock" class="form-control" readonly>
                </div>
                <div class="form-group">
                    <label for="quantity" class="form-label">Quantity to Add</label>
                    <input type="number" id="quantity" name="quantity" class="form-control" min="1" required>
                </div>
                <div class="form-group">
                    <label for="note" class="form-label">Note (Optional)</label>
                    <textarea id="note" name="note" class="form-control" rows="2" placeholder="Source, invoice number, etc."></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeAddStockModal()">Cancel</button>
                <button type="submit" class="btn btn-primary">Add Stock</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openAddStockModal(id, name, stock) {
        document.getElementById('stock_product_id').value = id;
        document.getElementById('stock_product_name').value = name;
        document.getElementById('stock_current_stock').value = stock;
        document.getElementById('addStockModal').style.display = 'block';
    }

    function closeAddStockModal() {
        document.getElementById('addStockModal').style.display = 'none';
    }

    window.onclick = function(event) {
        var modal = document.getElementById('addStockModal');
        if (event.target == modal) {
            modal.style.display = "none";
        }
    }
</script>

<style>
    /* Modal Styles */
    #addStockModal.modal {
        display: none;
        position: fixed;
        z-index: 1000;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        overflow: auto;
        background-color: rgba(2, 6, 23, 0.68);
    }

    #addStockModal .modal-content {
        background: #1e293b;
        color: #e5e7eb;
        margin: 8% auto;
        padding: 0;
        border: 1px solid #334155;
        width: 50%;
        max-width: 500px;
        border-radius: 12px;
        box-shadow: 0 16px 40px rgba(2, 6, 23, 0.5);
    }

    #addStockModal .modal-header {
        padding: 15px 20px;
        border-bottom: 1px solid #334155;
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: #0f172a;
    }

    #addStockModal .modal-header h3 {
        margin: 0;
        font-size: 1.25rem;
        color: #f8fafc;
    }

    #addStockModal .close {
        color: #cbd5e1;
        font-size: 28px;
        font-weight: bold;
        cursor: pointer;
    }

    #addStockModal .close:hover,
    #addStockModal .close:focus {
        color: #a855f7;
        text-decoration: none;
        cursor: pointer;
    }

    #addStockModal .modal-body {
        padding: 20px;
        background: #1e293b;
    }

    #addStockModal .modal-footer {
        padding: 15px 20px;
        border-top: 1px solid #334155;
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        background: #0f172a;
    }

    #addStockModal .form-label {
        color: #cbd5e1;
    }

    #addStockModal .form-control {
        border: 1px solid #475569;
        background: #0f172a;
        color: #f8fafc;
    }

    #addStockModal .form-control:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 3px rgba(168, 85, 247, 0.2);
    }

    #addStockModal .form-control::placeholder {
        color: #94a3b8;
    }

    #addStockModal .btn-primary {
        background: var(--primary-color);
        border-color: var(--primary-color);
    }

    #addStockModal .btn-primary:hover {
        background: #9333ea;
        border-color: #9333ea;
    }

    @media (max-width: 768px) {
        #addStockModal .modal-content {
            width: 92%;
            margin: 12% auto;
        }
    }
</style>
@endif
<style>
    /* Custom styles for product thumbnails */
    .product-thumbnail {
        width: 80px;
        height: 80px;
        object-fit: contain;
        border-radius: 8px;
        background-color: #000;
        border: 1px solid #444;
        display: block;
    }
    
    .no-image-placeholder {
        width: 80px;
        height: 80px;
        display: flex;
        align-items: center;
        justify-content: center;
        background-color: #f0f0f0;
        border-radius: 8px;
        color: #999;
        font-size: 24px;
    }
    
    /* Ensure table cell doesn't expand too much */
    .table td {
        vertical-align: middle;
    }
</style>
@endsection

@section('scripts')
<script>
(function(){
    // Load SweetAlert2 only when needed and not already present.
    if (typeof window.Swal === 'undefined') {
        var sw = document.createElement('script');
        sw.src = 'https://cdn.jsdelivr.net/npm/sweetalert2@11';
        sw.defer = true;
        document.head.appendChild(sw);
    }

    function handleDeleteClick(e){
        var link = e.target.closest('.js-delete-product');
        if (!link) {
            return;
        }

        e.preventDefault();

        if (typeof window.Swal !== 'undefined') {
            Swal.fire({
                title: 'Delete product?',
                text: 'Are you sure you want to delete this product?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Yes, delete it',
                cancelButtonText: 'Cancel',
                focusCancel: true
            }).then(function(result){
                if (result.isConfirmed) {
                    window.location.href = link.href;
                }
            });
            return;
        }

        if (window.confirm('Are you sure you want to delete this product?')) {
            window.location.href = link.href;
        }
    }

    document.addEventListener('click', handleDeleteClick);
})();
</script>
@endsection
