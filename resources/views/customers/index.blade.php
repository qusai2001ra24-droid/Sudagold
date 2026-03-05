@extends('layouts.app')

@section('content')
<div class="bg-white rounded p-4">
    <div class="flex justify-between mb-4"><h2 class="font-semibold">Customers</h2><a href="{{ route('customers.create') }}" class="bg-amber-500 text-white px-3 py-2 rounded">Add Customer</a></div>
    <table class="w-full text-sm"><thead><tr><th>Name</th><th>Phone</th><th>Email</th><th>Orders</th></tr></thead><tbody>
        @foreach($customers as $customer)
            <tr><td>{{ $customer->full_name }}</td><td>{{ $customer->phone }}</td><td>{{ $customer->email }}</td><td>{{ $customer->orders_count }}</td></tr>
        @endforeach
    </tbody></table>
    {{ $customers->links() }}
</div>
@endsection
