@extends('layouts.app')

@section('content')
<div class="bg-white rounded p-4 space-y-3">
    <h2 class="font-semibold">Order {{ $order->order_number }}</h2>
    <p>Customer: {{ $order->customer->full_name }}</p>
    <table class="w-full text-sm"><thead><tr><th>Product</th><th>Qty</th><th>Weight</th><th>Subtotal</th></tr></thead><tbody>
        @foreach($order->items as $item)
            <tr><td>{{ $item->product->name }}</td><td>{{ $item->quantity }}</td><td>{{ $item->weight_grams }}</td><td>{{ $item->subtotal }}</td></tr>
        @endforeach
    </tbody></table>
    <div>Total: {{ $order->total_amount }}</div>
    <a href="{{ route('payments.create', $order) }}" class="bg-emerald-600 text-white px-3 py-2 rounded inline-block">Record Payment</a>
</div>
@endsection
