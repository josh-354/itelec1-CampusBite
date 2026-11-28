@extends('admin.layout')
@section('title', 'Admin Dashboard')
@section('heading', 'Dashboard')

@section('content')
<div class="grid grid-cols-1 sm:grid-cols-3 gap-6 mb-8">
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
        <div class="text-xs font-semibold uppercase text-slate-500 mb-1">Total Menu Items</div>
        <div class="text-3xl font-extrabold text-blue-700">{{ \App\Models\MenuItem::count() }}</div>
        <a href="{{ route('admin.menu.index') }}" class="text-xs text-blue-600 hover:underline mt-2 inline-block">Manage Catalog →</a>
    </div>
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
        <div class="text-xs font-semibold uppercase text-slate-500 mb-1">Total Orders</div>
        <div class="text-3xl font-extrabold text-indigo-700">{{ \App\Models\Order::count() }}</div>
        <a href="{{ route('admin.orders.index') }}" class="text-xs text-indigo-600 hover:underline mt-2 inline-block">Manage Orders →</a>
    </div>
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
        <div class="text-xs font-semibold uppercase text-slate-500 mb-1">Pending Orders</div>
        <div class="text-3xl font-extrabold text-amber-600">{{ \App\Models\Order::where('status','pending')->count() }}</div>
        <a href="{{ route('admin.orders.index') }}" class="text-xs text-amber-600 hover:underline mt-2 inline-block">View Pending →</a>
    </div>
</div>
<div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
    <h2 class="text-sm font-bold text-slate-800 mb-4">Quick Links</h2>
    <div class="flex flex-wrap gap-3">
        <a href="{{ route('admin.menu.create') }}" class="px-4 py-2 rounded-lg bg-blue-700 text-white text-sm font-semibold hover:bg-blue-800 transition">+ Add Menu Item</a>
        <a href="/api/catalog" target="_blank" class="px-4 py-2 rounded-lg border border-slate-300 text-slate-700 text-sm font-semibold hover:bg-slate-50 transition">View JSON API</a>
        <a href="{{ route('catalog') }}" target="_blank" class="px-4 py-2 rounded-lg border border-slate-300 text-slate-700 text-sm font-semibold hover:bg-slate-50 transition">Public Catalog</a>
    </div>
</div>
@endsection
