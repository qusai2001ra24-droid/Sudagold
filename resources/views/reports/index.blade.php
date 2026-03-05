@extends('layouts.app')

@section('content')
<div class="space-y-4">
    <div class="bg-white p-4 rounded">Daily sales entries: {{ $dailySales->count() }} <a class="text-blue-600" href="{{ route('reports.daily-sales.pdf') }}">Export PDF</a></div>
    <div class="bg-white p-4 rounded">Monthly revenue: {{ $monthlySales->sum('total_amount') }}</div>
    <div class="bg-white p-4 rounded">Inventory items: {{ $products->count() }}</div>
    <div class="bg-white p-4 rounded">Customers tracked: {{ $customers->count() }}</div>
</div>
@endsection
