@extends('layouts.app')

@section('content')
<form method="POST" action="{{ route('customers.store') }}" class="bg-white rounded p-4 space-y-3 max-w-xl">
    @csrf
    <input name="full_name" placeholder="Full name" class="w-full border rounded p-2" required>
    <input name="phone" placeholder="Phone" class="w-full border rounded p-2" required>
    <input name="email" placeholder="Email" class="w-full border rounded p-2">
    <input name="national_id" placeholder="National ID" class="w-full border rounded p-2">
    <textarea name="address" placeholder="Address" class="w-full border rounded p-2"></textarea>
    <button class="bg-amber-600 text-white px-4 py-2 rounded">Save</button>
</form>
@endsection
