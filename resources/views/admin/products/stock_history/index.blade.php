@extends('admin.layout')

@section('title', 'Stock Records - ' . $product->name)

@section('content')
<style>
    .stock-history-wrap {
        margin-top: 8px;
    }

    .stock-history-card {
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        padding: 16px;
        color: #111827;
    }

    .stock-history-card h2 {
        color: #111827;
        margin-bottom: 6px;
    }

    .stock-history-card p {
        color: #374151;
    }

    .stock-history-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 10px;
    }

    .stock-history-table th,
    .stock-history-table td {
        padding: 12px 14px;
        border: 1px solid #e5e7eb;
        text-align: left;
    }

    .stock-history-table th {
        background: #f8f9fa;
        color: #1f2937;
    }

    .stock-history-table td {
        color: #374151;
    }
</style>

<div class="page-header">
    <h1 class="page-title"><i class="fas fa-boxes"></i> Stock Records</h1>
    <div>
        @php
            $role = session('role') ?? (Auth::check() ? Auth::user()->role : null);
            $backUrl = ($role === 'staff') ? route('staff.inventory') : route('admin.products.manage_stock');
        @endphp
        <a class="btn btn-secondary" href="{{ $backUrl }}"><i class="fas fa-arrow-left"></i> Back to Manage Stock</a>
    </div>
</div>

<div class="stock-history-wrap">
    <div class="stock-history-card">
        <h2>{{ $product->name }}</h2>
        <p>Current stock: <strong>{{ $product->stock }}</strong></p>
        
        @if(empty($records) || count($records) == 0)
            <p>No stock additions recorded yet.</p>
        @else
            <table class="table stock-history-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Quantity Added</th>
                        <th>Added By</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($records as $i => $r)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>{{ $r->quantity }}</td>
                        <td>{{ $r->added_by }}</td>
                        <td>{{ $r->created_at }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</div>
@endsection
