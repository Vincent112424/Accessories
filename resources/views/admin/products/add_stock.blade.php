@extends('admin.layout')

@section('title', 'Add Stock')

@section('content')
@php
    $role = session('role') ?? (Auth::check() ? Auth::user()->role : null);
    $formAction = ($role === 'staff') ? route('staff.stock.submit') : route('admin.stock.submit');
    $backUrl = ($role === 'staff') ? route('staff.inventory') : route('admin.products.manage_stock');
@endphp

<div class="page-header">
    <h1 class="page-title">Add Stock</h1>
    <a href="{{ $backUrl }}" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Back to Inventory</a>
</div>

@if(session('errors'))
    <div class="alert alert-danger">
        <ul>
            @foreach(session('errors')->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="form-container" style="background: white; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); padding: 30px;">
    <form action="{{ $formAction }}" method="post">
        @csrf
        <div class="form-group" style="margin-bottom: 20px;">
            <label class="form-label" for="product_id" style="display: block; margin-bottom: 8px; font-weight: 500;">Product</label>
            <select id="product_id" name="product_id" class="form-control" required style="width: 100%; padding: 12px 15px; border: 1px solid #ddd; border-radius: 6px;">
                <option value="" disabled selected>Select a product</option>
                @foreach($products as $p)
                    <option value="{{ $p->id }}">{{ $p->name }} ({{ $p->category }})</option>
                @endforeach
            </select>
        </div>
        <div class="form-group" style="margin-bottom: 20px;">
            <label class="form-label" for="quantity" style="display: block; margin-bottom: 8px; font-weight: 500;">Quantity to add</label>
            <input type="number" id="quantity" name="quantity" class="form-control" min="1" step="1" required style="width: 100%; padding: 12px 15px; border: 1px solid #ddd; border-radius: 6px;" />
        </div>
        <div class="form-actions" style="display: flex; justify-content: flex-end; gap: 15px; margin-top: 30px;">
            <a href="{{ $backUrl }}" class="btn btn-secondary">Cancel</a>
            <button type="submit" class="btn btn-primary"><i class="fas fa-plus"></i> Add Stock</button>
        </div>
    </form>
</div>
@endsection
