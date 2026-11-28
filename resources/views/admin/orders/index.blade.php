@extends('admin.layout')
@section('title', 'Manage Orders')
@section('heading', 'Manage Orders — Status Updates')

@section('content')
@php
$statusColors = [
    'pending'          => 'bg-amber-100 text-amber-700',
    'preparing'        => 'bg-blue-100 text-blue-700',
    'ready_for_pickup' => 'bg-green-100 text-green-700',
    'completed'        => 'bg-slate-100 text-slate-600',
    'cancelled'        => 'bg-rose-100 text-rose-600',
];
$statusLabels = [
    'pending'          => 'Pending',
    'preparing'        => 'Preparing',
    'ready_for_pickup' => 'Ready for Pickup',
    'completed'        => 'Completed',
    'cancelled'        => 'Cancelled',
];
@endphp

<!-- Orders Summary Cards -->
<div class="grid grid-cols-2 sm:grid-cols-5 gap-3 mb-6">
    <div class="p-3 bg-white rounded-xl border border-slate-200 shadow-sm text-center">
        <span class="text-xs text-slate-500 font-medium">All Orders</span>
        <div class="text-xl font-bold text-slate-800">{{ $orders->count() }}</div>
    </div>
    <div class="p-3 bg-amber-50 rounded-xl border border-amber-200 shadow-sm text-center">
        <span class="text-xs text-amber-700 font-medium">Pending</span>
        <div class="text-xl font-bold text-amber-800">{{ $orders->where('status', 'pending')->count() }}</div>
    </div>
    <div class="p-3 bg-blue-50 rounded-xl border border-blue-200 shadow-sm text-center">
        <span class="text-xs text-blue-700 font-medium">Preparing</span>
        <div class="text-xl font-bold text-blue-800">{{ $orders->where('status', 'preparing')->count() }}</div>
    </div>
    <div class="p-3 bg-emerald-50 rounded-xl border border-emerald-200 shadow-sm text-center">
        <span class="text-xs text-emerald-700 font-medium">Ready</span>
        <div class="text-xl font-bold text-emerald-800">{{ $orders->where('status', 'ready_for_pickup')->count() }}</div>
    </div>
    <div class="p-3 bg-slate-50 rounded-xl border border-slate-200 shadow-sm text-center">
        <span class="text-xs text-slate-600 font-medium">Completed</span>
        <div class="text-xl font-bold text-slate-700">{{ $orders->where('status', 'completed')->count() }}</div>
    </div>
</div>

<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500 font-semibold">
            <tr>
                <th class="px-5 py-3 text-left">Reference</th>
                <th class="px-5 py-3 text-left">Customer</th>
                <th class="px-5 py-3 text-left">Pickup Time</th>
                <th class="px-5 py-3 text-right">Total</th>
                <th class="px-5 py-3 text-center">Current Status</th>
                <th class="px-5 py-3 text-center">Update Status</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse($orders as $order)
            <tr class="hover:bg-slate-50 transition">
                <td class="px-5 py-3">
                    <a href="{{ route('orders.show', $order->reference_number) }}" target="_blank"
                       class="font-mono text-xs text-blue-700 hover:underline">{{ $order->reference_number }}</a>
                    <div class="text-[11px] text-slate-400">{{ $order->created_at->format('M d, Y H:i') }}</div>
                </td>
                <td class="px-5 py-3">
                    <div class="font-medium text-slate-800">{{ $order->customer_name }}</div>
                    <div class="text-xs text-slate-400">{{ $order->student_id }}</div>
                </td>
                <td class="px-5 py-3 text-slate-600 text-xs">{{ $order->pickup_time }}</td>
                <td class="px-5 py-3 text-right font-semibold text-blue-700">₱{{ number_format($order->total_amount, 2) }}</td>
                <td class="px-5 py-3 text-center">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $statusColors[$order->status] ?? 'bg-slate-100 text-slate-600' }}">
                        {{ $statusLabels[$order->status] ?? $order->status }}
                    </span>
                </td>
                <td class="px-5 py-3 text-center">
                    <form action="{{ route('admin.orders.updateStatus', $order->id) }}" method="POST"
                          class="flex items-center justify-center space-x-2">
                        @csrf
                        @method('PATCH')
                        <select name="status"
                                class="text-xs px-2 py-1.5 rounded-lg border border-slate-300 bg-white focus:ring-2 focus:ring-blue-500 outline-none">
                            @foreach($statuses as $st)
                                <option value="{{ $st }}" {{ $order->status === $st ? 'selected' : '' }}>
                                    {{ $statusLabels[$st] }}
                                </option>
                            @endforeach
                        </select>
                        <button type="submit"
                                class="px-3 py-1.5 rounded-lg bg-blue-700 hover:bg-blue-800 text-white text-xs font-bold transition">
                            Update
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="px-5 py-12 text-center text-slate-400 text-sm">No orders yet.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
