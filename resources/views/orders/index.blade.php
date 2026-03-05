@extends('layouts.app')

@section('content')
<div class="bg-white rounded p-4">
    <div class="flex justify-between mb-4"><h2 class="font-semibold">Orders</h2><a href="{{ route('orders.create') }}" class="bg-amber-500 text-white px-3 py-2 rounded">Create Order</a></div>
    <table class="w-full text-sm"><thead><tr><th>Order #</th><th>Customer</th><th>Total</th><th>Date</th></tr></thead><tbody>
        @foreach($orders as $order)
            <tr><td><a class="text-blue-600" href="{{ route('orders.show',$order) }}">{{ $order->order_number }}</a></td><td>{{ $order->customer->full_name }}</td><td>{{ $order->total_amount }}</td><td>{{ $order->ordered_at }}</td></tr>
        @endforeach
    </tbody></table>
    {{ $orders->links() }}
</div>
@endsection
