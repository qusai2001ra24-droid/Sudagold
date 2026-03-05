@extends('layouts.app')

@section('content')
<form method="POST" action="{{ route('orders.store') }}" class="bg-white rounded p-4 space-y-3" x-data="orderForm()">
    @csrf
    <select name="customer_id" class="w-full border rounded p-2" required>
        <option value="">Select customer</option>
        @foreach($customers as $customer)
            <option value="{{ $customer->id }}">{{ $customer->full_name }}</option>
        @endforeach
    </select>
    <input type="datetime-local" name="ordered_at" class="border rounded p-2" required>
    <template x-for="(item, index) in items" :key="index">
        <div class="grid md:grid-cols-4 gap-2 border p-2 rounded">
            <select :name="`items[${index}][product_id]`" class="border rounded p-2" required>
                <option value="">Product</option>
                @foreach($products as $product)
                    <option value="{{ $product->id }}">{{ $product->name }} - {{ $product->price_per_gram }}/g</option>
                @endforeach
            </select>
            <input type="number" min="1" :name="`items[${index}][quantity]`" placeholder="Qty" class="border rounded p-2" required>
            <input type="number" step="0.001" :name="`items[${index}][weight_grams]`" placeholder="Weight(g)" class="border rounded p-2" required>
            <button type="button" @click="remove(index)" class="bg-red-500 text-white rounded px-3">Remove</button>
        </div>
    </template>
    <button type="button" @click="add" class="bg-slate-600 text-white px-4 py-2 rounded">Add Item</button>
    <input type="number" step="0.01" name="discount" placeholder="Discount" class="w-full border rounded p-2">
    <input type="number" step="0.01" name="tax" placeholder="Tax" class="w-full border rounded p-2">
    <textarea name="notes" class="w-full border rounded p-2" placeholder="Notes"></textarea>
    <button class="bg-amber-600 text-white px-4 py-2 rounded">Submit Order</button>
</form>
<script>
    function orderForm(){return {items:[{}], add(){this.items.push({})}, remove(i){this.items.splice(i,1)}}}
</script>
@endsection
