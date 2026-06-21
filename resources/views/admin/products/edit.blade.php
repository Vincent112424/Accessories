@extends('admin.layout')

@section('title', 'Edit Product')

@section('content')
<div class="page-header">
    <h1 class="page-title">Edit Product: {{ $product->name }}</h1>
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

        <form action="{{ route('admin.products.update', $product->id) }}" method="post" enctype="multipart/form-data">
            @csrf
            <!-- Method spoofing not needed if using POST for update in this context, but Laravel standard is PUT/PATCH usually. 
                 However, HTML forms only support GET/POST. 
                 CodeIgniter likely used POST. Laravel resource controllers use PUT/PATCH.
                 Let's check routes. The route is likely POST or PUT. 
                 In web.php I set: Route::post('/admin/products/update/{id}', ...)->name('admin.products.update');
                 So standard POST is fine.
            -->
            
            <div class="form-group">
                <label for="price" class="form-label">Price (₱)</label>
                <input type="number" id="price" name="price" class="form-control" step="0.01" value="{{ old('price', $product->price) }}" required>
                <small class="text-muted">Updating the price will record a history of the change.</small>
            </div>
            
            <div class="form-group">
                <label for="name" class="form-label">Product Name</label>
                <input type="text" id="name" name="name" class="form-control" value="{{ old('name', $product->name) }}" required>
            </div>

            <div class="form-group">
                <label for="description" class="form-label">Description</label>
                <textarea id="description" name="description" class="form-control" rows="4" required>{{ old('description', $product->description) }}</textarea>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="stock" class="form-label">Current Stock</label>
                        <input type="number" id="stock" class="form-control" value="{{ $product->stock }}" readonly>
                        <small class="text-muted">To add stock, use the Inventory Management page.</small>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="category" class="form-label">Category</label>
                        <select id="category" name="category" class="form-control" required>
                            <option value="">Select Category</option>
                            <option value="System Unit" {{ in_array(old('category', $product->category), ['CPU', 'System Unit']) ? 'selected' : '' }}>System Unit</option>
                            <option value="Processor" {{ old('category', $product->category) == 'Processor' ? 'selected' : '' }}>Processor</option>
                            <option value="GPU" {{ old('category', $product->category) == 'GPU' ? 'selected' : '' }}>GPU</option>
                            <option value="Motherboard" {{ old('category', $product->category) == 'Motherboard' ? 'selected' : '' }}>Motherboard</option>
                            <option value="RAM" {{ old('category', $product->category) == 'RAM' ? 'selected' : '' }}>RAM</option>
                            <option value="Storage" {{ old('category', $product->category) == 'Storage' ? 'selected' : '' }}>Storage</option>
                            <option value="Power Supply" {{ old('category', $product->category) == 'Power Supply' ? 'selected' : '' }}>Power Supply</option>
                            <option value="Case" {{ old('category', $product->category) == 'Case' ? 'selected' : '' }}>Case</option>
                            <option value="Cooling" {{ old('category', $product->category) == 'Cooling' ? 'selected' : '' }}>Cooling</option>
                            <option value="Mouse" {{ old('category', $product->category) == 'Mouse' ? 'selected' : '' }}>Mouse</option>
                            <option value="Headset" {{ old('category', $product->category) == 'Headset' ? 'selected' : '' }}>Headset</option>
                            <option value="Keyboard" {{ old('category', $product->category) == 'Keyboard' ? 'selected' : '' }}>Keyboard</option>
                            <option value="Gaming Chair" {{ old('category', $product->category) == 'Gaming Chair' ? 'selected' : '' }}>Gaming Chair</option>
                            <option value="Peripherals" {{ old('category', $product->category) == 'Peripherals' ? 'selected' : '' }}>Peripherals</option>
                            <option value="Accessories" {{ old('category', $product->category) == 'Accessories' ? 'selected' : '' }}>Accessories</option>
                            <option value="PC Build" {{ old('category', $product->category) == 'PC Build' ? 'selected' : '' }}>PC Build</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label for="image" class="form-label">Product Image</label>
                <input type="file" id="image" name="image" class="form-control" accept="image/*">
                <small class="form-text text-muted">Allowed formats: JPG, PNG, GIF, WEBP. Max size: 2MB. Leave blank to keep current image.</small>
                <div class="mt-2">
                    <label class="form-label">Current Image:</label>
                    @if($product->image && file_exists(public_path('uploads/' . $product->image)))
                        <div class="mt-1">
                            <img src="{{ asset('uploads/' . $product->image) }}" alt="{{ $product->name }}" style="max-height: 200px; border-radius: 4px;">
                        </div>
                    @else
                        <div class="mt-1">
                            <img src="{{ asset('placeholder.svg') }}" alt="No image" style="max-height: 200px; border-radius: 4px;">
                        </div>
                    @endif
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Update Product
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
