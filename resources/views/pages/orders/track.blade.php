@extends('layouts.app')

@section('title', 'Track Order Status')

@section('content')
<!-- Header Banner -->
<div class="bg-gradient-to-r from-blue-900 to-indigo-900 text-white py-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <span class="text-xs font-bold uppercase tracking-wider text-amber-400">Order Verification</span>
        <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight mt-1">Track Your Canteen Order</h1>
        <p class="text-blue-200 text-sm mt-1 max-w-xl">
            Enter your order reference code (e.g. CB-20261127-XXXXX) to check real-time kitchen preparation status.
        </p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12">
    
    <!-- Lookup Input Box -->
    <div class="max-w-2xl mx-auto bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-sm mb-10">
        <form action="{{ route('orders.track') }}" method="GET" class="space-y-4">
            <div>
                <label for="reference" class="block text-xs font-semibold uppercase text-slate-700 mb-1">
                    Order Reference Code
                </label>
                <div class="flex flex-col sm:flex-row gap-2">
                    <input type="text" 
                           name="reference" 
                           id="reference" 
                           value="{{ old('reference', $reference) }}" 
                           placeholder="e.g. CB-20261127-ABC12" 
                           class="flex-1 px-4 py-2.5 rounded-xl border border-slate-300 text-sm font-mono focus:ring-2 focus:ring-blue-500 outline-none uppercase transition-all">
                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-blue-700 hover:bg-blue-800 text-white font-bold text-sm shadow transition-colors">
                        Check Status
                    </button>
                </div>
            </div>

            @if(session('last_order_reference') && empty($reference))
                <div class="pt-2 text-xs text-slate-500 flex items-center space-x-1">
                    <span>Recently placed:</span>
                    <a href="{{ route('orders.track', ['reference' => session('last_order_reference')]) }}" class="font-mono text-blue-600 hover:underline font-bold">
                        {{ session('last_order_reference') }}
                    </a>
                </div>
            @endif
        </form>
    </div>

    <!-- Order Display if Found -->
    @if($order)
        <div class="max-w-4xl mx-auto bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-sm space-y-6">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center pb-6 border-b border-slate-100 gap-4">
                <div>
                    <span class="text-xs uppercase text-slate-400 font-bold block">Status for Reference</span>
                    <h2 class="text-2xl font-extrabold text-blue-900 font-mono mt-0.5">{{ $order->reference_number }}</h2>
                    <span class="text-xs text-slate-500 block mt-1">Placed by {{ $order->customer_name }} ({{ $order->student_id }})</span>
                </div>

                <div>
                    @if($order->status == 'pending')
                        <span class="px-3.5 py-1.5 rounded-full text-xs font-bold bg-amber-100 text-amber-800 border border-amber-300">
                            ⏳ Pending Confirmation
                        </span>
                    @elseif($order->status == 'preparing')
                        <span class="px-3.5 py-1.5 rounded-full text-xs font-bold bg-blue-100 text-blue-800 border border-blue-300">
                            🍳 In the Kitchen
                        </span>
                    @elseif($order->status == 'ready_for_pickup')
                        <span class="px-3.5 py-1.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800 border border-emerald-300">
                            ✅ Ready for Pickup at Stall 3
                        </span>
                    @elseif($order->status == 'completed')
                        <span class="px-3.5 py-1.5 rounded-full text-xs font-bold bg-slate-100 text-slate-800 border border-slate-300">
                            🎉 Completed
                        </span>
                    @else
                        <span class="px-3.5 py-1.5 rounded-full text-xs font-bold bg-rose-100 text-rose-800 border border-rose-300">
                            ❌ Cancelled
                        </span>
                    @endif
                </div>
            </div>

            <!-- Status Step Timeline -->
            @php
                $steps = [
                    'pending' => 1,
                    'preparing' => 2,
                    'ready_for_pickup' => 3,
                    'completed' => 4,
                    'cancelled' => 0,
                ];
                $currentStep = $steps[$order->status] ?? 1;
            @endphp
            @if($order->status !== 'cancelled')
                <div class="py-2">
                    <div class="grid grid-cols-4 gap-2 text-center text-xs">
                        <div class="flex flex-col items-center">
                            <div class="w-8 h-8 rounded-full flex items-center justify-center font-bold mb-1 {{ $currentStep >= 1 ? 'bg-blue-600 text-white' : 'bg-slate-200 text-slate-500' }}">1</div>
                            <span class="font-medium {{ $currentStep >= 1 ? 'text-blue-900 font-bold' : 'text-slate-400' }}">Placed</span>
                        </div>
                        <div class="flex flex-col items-center">
                            <div class="w-8 h-8 rounded-full flex items-center justify-center font-bold mb-1 {{ $currentStep >= 2 ? 'bg-blue-600 text-white' : 'bg-slate-200 text-slate-500' }}">2</div>
                            <span class="font-medium {{ $currentStep >= 2 ? 'text-blue-900 font-bold' : 'text-slate-400' }}">Preparing</span>
                        </div>
                        <div class="flex flex-col items-center">
                            <div class="w-8 h-8 rounded-full flex items-center justify-center font-bold mb-1 {{ $currentStep >= 3 ? 'bg-emerald-600 text-white' : 'bg-slate-200 text-slate-500' }}">3</div>
                            <span class="font-medium {{ $currentStep >= 3 ? 'text-emerald-900 font-bold' : 'text-slate-400' }}">Ready</span>
                        </div>
                        <div class="flex flex-col items-center">
                            <div class="w-8 h-8 rounded-full flex items-center justify-center font-bold mb-1 {{ $currentStep >= 4 ? 'bg-slate-700 text-white' : 'bg-slate-200 text-slate-500' }}">4</div>
                            <span class="font-medium {{ $currentStep >= 4 ? 'text-slate-800 font-bold' : 'text-slate-400' }}">Completed</span>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Items -->
            <div>
                <h3 class="text-sm font-bold text-slate-900 mb-3">Pre-ordered Food Items:</h3>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm border border-slate-200 rounded-xl overflow-hidden">
                        <thead class="bg-slate-50 text-xs font-bold uppercase text-slate-600 border-b border-slate-200">
                            <tr>
                                <th class="py-2.5 px-4">Item</th>
                                <th class="py-2.5 px-4 text-center">Qty</th>
                                <th class="py-2.5 px-4 text-right">Price</th>
                                <th class="py-2.5 px-4 text-right">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($order->items as $item)
                                <tr>
                                    <td class="py-2.5 px-4 font-semibold text-slate-800">{{ $item->item_name }}</td>
                                    <td class="py-2.5 px-4 text-center font-bold text-slate-600">{{ $item->quantity }}x</td>
                                    <td class="py-2.5 px-4 text-right text-slate-600">₱{{ number_format($item->unit_price, 2) }}</td>
                                    <td class="py-2.5 px-4 text-right font-bold text-blue-900">₱{{ number_format($item->subtotal, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="bg-slate-50 border-t border-slate-200 font-bold">
                            <tr>
                                <td colspan="3" class="py-3 px-4 text-right text-slate-700">Total:</td>
                                <td class="py-3 px-4 text-right text-blue-900 font-extrabold">₱{{ number_format($order->total_amount, 2) }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center pt-4 border-t border-slate-100 text-xs text-slate-500 gap-2">
                <span>Pickup Time: <strong class="text-slate-800">{{ $order->pickup_time }}</strong></span>
                <a href="{{ route('orders.show', $order->reference_number) }}" class="text-blue-700 font-bold hover:underline">
                    View Full Order Slip &rarr;
                </a>
            </div>
        </div>
    @endif

</div>
@endsection
