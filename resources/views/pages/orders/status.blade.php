@extends('layouts.app')

@section('title', 'Order Status #' . $order->reference_number)

@section('content')
<div class="bg-gradient-to-r from-blue-900 to-slate-900 text-white py-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-amber-400">Order Confirmation &amp; Status</span>
                <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight mt-1 flex items-center space-x-2">
                    <span>Reference:</span>
                    <span class="font-mono text-amber-300">{{ $order->reference_number }}</span>
                </h1>
            </div>
            <div class="flex items-center space-x-2">
                <a href="{{ route('orders.create') }}" class="px-4 py-2 rounded-xl bg-blue-700 hover:bg-blue-800 text-white text-xs sm:text-sm font-semibold transition-colors shadow">
                    + Place Another Order
                </a>
            </div>
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        
        <!-- Order Progress Card -->
        <div class="lg:col-span-8 space-y-6">
            <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-sm space-y-6">
                
                <!-- Status Tracker Header -->
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center pb-6 border-b border-slate-100 gap-4">
                    <div>
                        <span class="text-xs font-bold uppercase text-slate-400 block">Current Preparation State</span>
                        <div class="mt-1 flex items-center space-x-2">
                            @if($order->status == 'pending')
                                <span class="px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800 border border-amber-300">
                                    ⏳ Pending Stall Confirmation
                                </span>
                            @elseif($order->status == 'preparing')
                                <span class="px-3 py-1 rounded-full text-xs font-bold bg-blue-100 text-blue-800 border border-blue-300">
                                    🍳 Preparing in Kitchen
                                </span>
                            @elseif($order->status == 'ready_for_pickup')
                                <span class="px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800 border border-emerald-300">
                                    ✅ Ready for Pickup at Stall 3
                                </span>
                            @elseif($order->status == 'completed')
                                <span class="px-3 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-800 border border-slate-300">
                                    🎉 Order Completed
                                </span>
                            @else
                                <span class="px-3 py-1 rounded-full text-xs font-bold bg-rose-100 text-rose-800 border border-rose-300">
                                    ❌ Cancelled
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="text-left sm:text-right">
                        <span class="text-xs font-bold uppercase text-slate-400 block">Scheduled Pickup Window</span>
                        <span class="text-sm font-bold text-blue-900 block mt-0.5">{{ $order->pickup_time }}</span>
                    </div>
                </div>

                <!-- Related Ordered Items Table (One-to-Many Relationship Display) -->
                <div>
                    <h3 class="text-base font-bold text-slate-900 mb-4 flex items-center space-x-2">
                        <span>Items in this Pre-order</span>
                        <span class="text-xs font-normal text-slate-500">({{ $order->items->count() }} line items)</span>
                    </h3>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm border border-slate-200 rounded-xl overflow-hidden">
                            <thead class="bg-slate-50 text-xs font-bold uppercase text-slate-600 border-b border-slate-200">
                                <tr>
                                    <th class="py-3 px-4">Item Name</th>
                                    <th class="py-3 px-4 text-center">Qty</th>
                                    <th class="py-3 px-4 text-right">Unit Price</th>
                                    <th class="py-3 px-4 text-right">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach($order->items as $item)
                                    <tr class="hover:bg-slate-50/50">
                                        <td class="py-3 px-4 font-semibold text-slate-800">
                                            {{ $item->item_name }}
                                            @if($item->menuItem && $item->menuItem->category)
                                                <span class="text-xs text-slate-400 block font-normal">{{ $item->menuItem->category->name }}</span>
                                            @endif
                                        </td>
                                        <td class="py-3 px-4 text-center font-bold text-slate-700">{{ $item->quantity }}x</td>
                                        <td class="py-3 px-4 text-right text-slate-600">₱{{ number_format($item->unit_price, 2) }}</td>
                                        <td class="py-3 px-4 text-right font-bold text-blue-900">₱{{ number_format($item->subtotal, 2) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot class="bg-slate-50 border-t border-slate-200 font-bold">
                                <tr>
                                    <td colspan="3" class="py-3.5 px-4 text-right text-slate-700">Total Order Amount:</td>
                                    <td class="py-3.5 px-4 text-right text-base text-blue-900 font-extrabold">₱{{ number_format($order->total_amount, 2) }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>

                @if($order->notes)
                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-700">
                        <strong class="block text-slate-900 font-semibold mb-0.5">Special Instructions:</strong>
                        {{ $order->notes }}
                    </div>
                @endif
            </div>
        </div>

        <!-- Order Summary & Instructions Sidebar -->
        <div class="lg:col-span-4 space-y-6">
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-4">
                <h3 class="text-base font-bold text-slate-900 pb-3 border-b border-slate-100">Pickup Details</h3>

                <div class="space-y-3 text-sm">
                    <div>
                        <span class="text-xs uppercase text-slate-400 font-semibold block">Customer Name</span>
                        <span class="font-bold text-slate-800">{{ $order->customer_name }}</span>
                    </div>
                    <div>
                        <span class="text-xs uppercase text-slate-400 font-semibold block">Student ID</span>
                        <span class="font-mono text-slate-700">{{ $order->student_id }}</span>
                    </div>
                    <div>
                        <span class="text-xs uppercase text-slate-400 font-semibold block">Contact Number</span>
                        <span class="text-slate-700">{{ $order->contact_number }}</span>
                    </div>
                    <div>
                        <span class="text-xs uppercase text-slate-400 font-semibold block">Pickup Location</span>
                        <span class="text-slate-800 font-medium">UCLM Canteen Stall 3 (Kusina Ni Juan)</span>
                    </div>
                    <div>
                        <span class="text-xs uppercase text-slate-400 font-semibold block">Placed On</span>
                        <span class="text-xs text-slate-500">{{ $order->created_at->format('M d, Y h:i A') }}</span>
                    </div>
                </div>

                <div class="pt-4 border-t border-slate-100">
                    <a href="{{ route('orders.track', ['reference' => $order->reference_number]) }}" class="block w-full py-2.5 text-center rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold transition-colors">
                        Refresh Live Status
                    </a>
                </div>
            </div>

            <!-- Instructions Card -->
            <div class="bg-blue-50 border border-blue-200 rounded-2xl p-6 text-xs text-blue-900 space-y-2">
                <h4 class="font-bold text-sm text-blue-950 flex items-center space-x-1.5">
                    <span>💡</span>
                    <span>What to do next:</span>
                </h4>
                <p>1. Take a screenshot or note down your reference: <strong class="font-mono">{{ $order->reference_number }}</strong>.</p>
                <p>2. Head over to <strong>Stall 3</strong> at your chosen break time.</p>
                <p>3. Present your reference code at the express lane to claim your warm meal!</p>
            </div>
        </div>

    </div>
</div>
@endsection
