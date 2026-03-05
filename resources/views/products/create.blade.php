@extends('layouts.app')

@section('content')
<form method="POST" action="{{ route('products.store') }}" class="bg-white rounded p-4 space-y-3 max-w-xl">
    @csrf
    <input name="name" placeholder="Name" class="w-full border rounded p-2" required>
    <input name="sku" placeholder="SKU" class="w-full border rounded p-2" required>
    <input type="number" step="0.01" name="purity" placeholder="Purity" class="w-full border rounded p-2" required>
    <input type="number" step="0.01" name="price_per_gram" placeholder="Price/gram" class="w-full border rounded p-2" required>
    <input type="number" step="0.001" name="stock_weight_grams" placeholder="Stock weight" class="w-full border rounded p-2" required>
    <input type="number" name="stock_quantity" placeholder="Stock qty" class="w-full border rounded p-2" required>
    <input type="number" step="0.001" name="low_stock_threshold_grams" placeholder="Low stock threshold" class="w-full border rounded p-2" required>
    <button class="bg-amber-600 text-white px-4 py-2 rounded">Save</button>
</form>
@endsection
