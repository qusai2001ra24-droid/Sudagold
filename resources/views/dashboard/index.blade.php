@extends('layouts.app')

@section('content')
<div class="grid md:grid-cols-4 gap-4">
    <div class="bg-white rounded p-4">Total Stock (g): {{ number_format($totalStock, 3) }}</div>
    <div class="bg-white rounded p-4">Daily Sales: {{ number_format($dailySales, 2) }}</div>
    <div class="bg-white rounded p-4">Monthly Revenue: {{ number_format($monthlyRevenue, 2) }}</div>
    <div class="bg-white rounded p-4">Low Stock Alerts: {{ $lowStockProducts->count() }}</div>
</div>
@endsection
