@extends('layouts.app')

@section('content')
<div class="bg-white rounded p-4">
    <div class="flex justify-between mb-4"><h2 class="font-semibold">Products</h2><a href="{{ route('products.create') }}" class="bg-amber-500 text-white px-3 py-2 rounded">Add Product</a></div>
    <table class="w-full text-sm">
        <thead><tr><th>Name</th><th>SKU</th><th>Purity</th><th>Price/g</th><th>Stock(g)</th></tr></thead>
        <tbody>
        @foreach($products as $product)
            <tr><td>{{ $product->name }}</td><td>{{ $product->sku }}</td><td>{{ $product->purity }}%</td><td>{{ $product->price_per_gram }}</td><td>{{ $product->stock_weight_grams }}</td></tr>
        @endforeach
        </tbody>
    </table>
    {{ $products->links() }}
</div>
@endsection
