@extends('layouts.app')

@section('content')
<div class="bg-white rounded p-4">
<table class="w-full text-sm"><thead><tr><th>Order</th><th>Customer</th><th>Method</th><th>Amount</th><th>Status</th></tr></thead><tbody>
@foreach($payments as $payment)
<tr><td>{{ $payment->order->order_number }}</td><td>{{ $payment->order->customer->full_name }}</td><td>{{ $payment->method }}</td><td>{{ $payment->amount }}</td><td>{{ $payment->status }}</td></tr>
@endforeach
</tbody></table>
{{ $payments->links() }}
</div>
@endsection
