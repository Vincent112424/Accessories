@extends('admin.layout')

@section('title', 'Add New Product')

@section('content')
<div class="page-header">
    <h1 class="page-title">Add New Product</h1>
    <a href="{{ route('admin.products') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Back to Products
    </a>
</div>

<div class="card">
    <div class="card-body">
        @if($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.products.store') }}" method="post" enctype="multipart/form-data">
            @csrf
            <div class="form-group">
                <label for="name" class="form-label">Product Name</label>
                <input type="text" id="name" name="name" class="form-control" value="{{ old('name') }}" required>
            </div>

            <div class="form-group">
                <label for="description" class="form-label">Description</label>
                <textarea id="description" name="description" class="form-control" rows="4" required>{{ old('description') }}</textarea>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="price" class="form-label">Price (₱)</label>
                        <input type="number" id="price" name="price" class="form-control" step="0.01" value="{{ old('price') }}" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="stock" class="form-label">Initial Stock</label>
                        <input type="number" id="stock" name="stock" class="form-control" value="{{ old('stock', 0) }}" required>
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label for="category" class="form-label">Category</label>
                <select id="category" name="category" class="form-control" required>
                    <option value="">Select Category</option>
                    <option value="System Unit" {{ old('category') == 'System Unit' ? 'selected' : '' }}>System Unit</option>
                    <option value="Processor" {{ old('category') == 'Processor' ? 'selected' : '' }}>Processor</option>
                    <option value="GPU" {{ old('category') == 'GPU' ? 'selected' : '' }}>GPU</option>
                    <option value="Motherboard" {{ old('category') == 'Motherboard' ? 'selected' : '' }}>Motherboard</option>
                    <option value="RAM" {{ old('category') == 'RAM' ? 'selected' : '' }}>RAM</option>
                    <option value="Storage" {{ old('category') == 'Storage' ? 'selected' : '' }}>Storage</option>
                    <option value="Power Supply" {{ old('category') == 'Power Supply' ? 'selected' : '' }}>Power Supply</option>
                    <option value="Case" {{ old('category') == 'Case' ? 'selected' : '' }}>Case</option>
                    <option value="Cooling" {{ old('category') == 'Cooling' ? 'selected' : '' }}>Cooling</option>
                    <option value="Mouse" {{ old('category') == 'Mouse' ? 'selected' : '' }}>Mouse</option>
                    <option value="Headset" {{ old('category') == 'Headset' ? 'selected' : '' }}>Headset</option>
                    <option value="Keyboard" {{ old('category') == 'Keyboard' ? 'selected' : '' }}>Keyboard</option>
                    <option value="Gaming Chair" {{ old('category') == 'Gaming Chair' ? 'selected' : '' }}>Gaming Chair</option>
                    <option value="Peripherals" {{ old('category') == 'Peripherals' ? 'selected' : '' }}>Peripherals</option>
                    <option value="Accessories" {{ old('category') == 'Accessories' ? 'selected' : '' }}>Accessories</option>
                    <option value="PC Build" {{ old('category') == 'PC Build' ? 'selected' : '' }}>PC Build</option>
                </select>
            </div>

            <div class="form-group">
                <label for="image" class="form-label">Product Image</label>
                <input type="file" id="image" name="image" class="form-control" accept="image/*">
                <small class="form-text text-muted">Allowed formats: JPG, PNG, GIF, WEBP. Max size: 2MB</small>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Save Product
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
