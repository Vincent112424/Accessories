@extends('admin.layout')

@section('title', 'Price History')

@section('content')
<div class="container mt-5">
    <h2>Price History for {{ $product->name }}</h2>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Old Price</th>
                <th>New Price</th>
                <th>Date Changed</th>
            </tr>
        </thead>
        <tbody>
            @if(isset($priceHistory) && count($priceHistory) > 0)
                @foreach($priceHistory as $history)
                    <tr>
                        <td>{{ $history->old_price }}</td>
                        <td>{{ $history->new_price }}</td>
                        <td>{{ $history->changed_at }}</td>
                    </tr>
                @endforeach
            @else
                <tr>
                    <td colspan="3">No price history found for this product.</td>
                </tr>
            @endif
        </tbody>
    </table>
    <a href="{{ route('admin.products') }}" class="btn btn-primary">Back to Products</a>
</div>
@endsection
