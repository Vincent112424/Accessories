@extends('staff.layout')

@section('title', 'Add Stock')

@section('styles')
<style>
.stock-header{display:flex;justify-content:space-between;align-items:center;gap:12px;margin-bottom:16px}
.stock-title{font-size:24px;font-weight:600;color:#f8fafc;margin:0}
.btn{padding:8px 14px;border:none;border-radius:8px;cursor:pointer;text-decoration:none;display:inline-flex;align-items:center;gap:6px;font-weight:600;transition:all .2s}
.btn-primary{background:var(--primary-color);color:#fff}
.btn-primary:hover{background:#9333ea}
.btn-secondary{background:#334155;color:#e5e7eb}
.btn-secondary:hover{background:#475569}
.btn-link{background:transparent;color:#cbd5e1;padding:0}
.btn-link:hover{color:#f8fafc;text-decoration:underline}
.form-container{background:#0f172a;border:1px solid #1f2937;border-radius:12px;box-shadow:0 10px 30px rgba(2,6,23,0.45);padding:24px}
.form-group{margin-bottom:16px}
.form-label{display:block;margin-bottom:8px;font-weight:600;color:#cbd5e1}
.form-control{width:100%;padding:10px 12px;border:1px solid #334155;border-radius:8px;background:#0b1120;color:#f8fafc}
.form-control:focus{outline:none;border-color:var(--primary-color);box-shadow:0 0 0 2px rgba(168,85,247,0.2)}
.form-actions{display:flex;justify-content:flex-end;gap:10px;margin-top:16px}

@media (max-width: 640px){
  .stock-header{flex-direction:column;align-items:flex-start}
}
</style>
@endsection

@section('content')
@php
  $formAction = route('staff.stock.submit');
  $backUrl = route('staff.inventory');
@endphp

<div class="stock-header">
  <h1 class="stock-title">Add Stock</h1>
  <a href="{{ $backUrl }}" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Back to Inventory</a>
</div>

@if($errors->any())
  <div class="alert alert-danger">
    <ul>
      @foreach($errors->all() as $error)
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

<div class="form-container">
  <form action="{{ $formAction }}" method="post">
    @csrf
    <div class="form-group">
      <label class="form-label" for="product_id">Product</label>
      <select id="product_id" name="product_id" class="form-control" required>
        <option value="" disabled selected>Select a product</option>
        @foreach($products as $p)
          <option value="{{ $p->id }}">{{ $p->name }} ({{ $p->category }})</option>
        @endforeach
      </select>
    </div>
    <div class="form-group">
      <label class="form-label" for="quantity">Quantity to add</label>
      <input type="number" id="quantity" name="quantity" class="form-control" min="1" step="1" required>
    </div>
    <div class="form-actions">
      <a href="{{ $backUrl }}" class="btn btn-secondary">Cancel</a>
      <button type="submit" class="btn btn-primary"><i class="fas fa-plus"></i> Add Stock</button>
    </div>
  </form>
</div>
@endsection
