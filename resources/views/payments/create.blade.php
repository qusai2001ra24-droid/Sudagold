@extends('layouts.app')

@section('content')
<form method="POST" action="{{ route('payments.store') }}" class="bg-white rounded p-4 space-y-3 max-w-xl">
    @csrf
    <input type="hidden" name="order_id" value="{{ $order->id }}">
    <p class="font-semibold">Order {{ $order->order_number }} Balance: {{ $order->balanceDue() }}</p>
    <select name="method" class="w-full border rounded p-2" required><option value="cash">Cash</option><option value="bank_transfer">Bank Transfer</option></select>
    <input type="number" step="0.01" name="amount" placeholder="Amount" class="w-full border rounded p-2" required>
    <input type="datetime-local" name="paid_at" class="w-full border rounded p-2" required>
    <input name="reference" placeholder="Reference" class="w-full border rounded p-2">
    <textarea name="notes" placeholder="Notes" class="w-full border rounded p-2"></textarea>
    <button class="bg-emerald-600 text-white px-4 py-2 rounded">Save Payment</button>
</form>
@endsection
