<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sudagold</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-100" x-data="{open:false}">
<div class="min-h-screen flex">
    <aside class="w-64 bg-slate-900 text-white p-4 hidden md:block">
        <h1 class="text-xl font-bold mb-6">Sudagold</h1>
        <nav class="space-y-2 text-sm">
            <a href="{{ route('dashboard') }}" class="block">Dashboard</a>
            <a href="{{ route('products.index') }}" class="block">Products</a>
            <a href="{{ route('customers.index') }}" class="block">Customers</a>
            <a href="{{ route('orders.index') }}" class="block">Orders</a>
            <a href="{{ route('payments.index') }}" class="block">Payments</a>
            <a href="{{ route('reports.index') }}" class="block">Reports</a>
        </nav>
    </aside>
    <main class="flex-1 p-6">
        @if(session('success'))
            <div class="bg-green-100 text-green-700 p-3 rounded mb-4">{{ session('success') }}</div>
        @endif
        {{ $slot ?? '' }}
        @yield('content')
    </main>
</div>
</body>
</html>
