@extends('layouts.app')

@section('title', 'Place Canteen Pre-order')

@section('content')
<!-- Header Banner -->
<div class="bg-gradient-to-r from-blue-900 via-indigo-900 to-slate-900 text-white py-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <span class="text-xs font-bold uppercase tracking-wider text-amber-400">Express Pickup Pre-order</span>
        <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight mt-1">Pre-order Your Canteen Meal</h1>
        <p class="text-blue-200 text-sm mt-1 max-w-xl">
            Choose your meals, specify your class break pickup schedule, and skip the line at Kusina Ni Juan (Stall 3)!
        </p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12">
    
    <!-- Session Remembered Order Notification -->
    @if($lastReference)
        <div class="mb-6 p-4 rounded-xl bg-blue-50 border border-blue-200 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
            <div class="flex items-center space-x-2 text-sm text-blue-900">
                <span class="text-lg">🔖</span>
                <span>You recently ordered reference: <strong class="font-mono text-blue-800">{{ $lastReference }}</strong></span>
            </div>
            <a href="{{ route('orders.show', $lastReference) }}" class="inline-flex items-center text-xs font-bold text-blue-700 hover:text-blue-900 bg-white px-3 py-1.5 rounded-lg border border-blue-200 shadow-sm">
                View Recent Order Status &rarr;
            </a>
        </div>
    @endif

    <!-- Validation Error Alert Summary -->
    @if($errors->any())
        <div class="rounded-xl bg-rose-50 border border-rose-200 p-4 sm:p-5 mb-8 text-sm">
            <div class="flex items-center space-x-2 text-rose-800 font-bold mb-1.5">
                <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                </svg>
                <span>Please correct the errors in your order form:</span>
            </div>
            <ul class="list-disc list-inside text-rose-700 text-xs sm:text-sm space-y-1 pl-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('orders.store') }}" method="POST" id="orderForm" class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        @csrf

        <!-- Left Column: Customer & Pickup Details -->
        <div class="lg:col-span-6 space-y-6">
            <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-sm space-y-5">
                <h2 class="text-lg font-bold text-slate-900 pb-3 border-b border-slate-100 flex items-center space-x-2">
                    <span class="w-7 h-7 rounded-lg bg-blue-100 text-blue-700 flex items-center justify-center text-xs font-bold">1</span>
                    <span>Student / Customer Information</span>
                </h2>

                <div>
                    <label for="customer_name" class="block text-xs font-semibold uppercase text-slate-700 mb-1">
                        Full Name <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" 
                           name="customer_name" 
                           id="customer_name" 
                           value="{{ old('customer_name', session('saved_customer_name')) }}" 
                           placeholder="e.g. Maria Santos"
                           class="w-full px-4 py-2.5 rounded-xl border {{ $errors->has('customer_name') ? 'border-rose-400 bg-rose-50/20' : 'border-slate-300' }} text-sm focus:ring-2 focus:ring-blue-500 outline-none transition-all">
                    @error('customer_name')
                        <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="student_id" class="block text-xs font-semibold uppercase text-slate-700 mb-1">
                        UCLM Student ID / Faculty ID <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" 
                           name="student_id" 
                           id="student_id" 
                           value="{{ old('student_id') }}" 
                           placeholder="e.g. 2024-00123"
                           class="w-full px-4 py-2.5 rounded-xl border {{ $errors->has('student_id') ? 'border-rose-400 bg-rose-50/20' : 'border-slate-300' }} text-sm focus:ring-2 focus:ring-blue-500 outline-none transition-all">
                    @error('student_id')
                        <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="contact_number" class="block text-xs font-semibold uppercase text-slate-700 mb-1">
                        Mobile Phone Number <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" 
                           name="contact_number" 
                           id="contact_number" 
                           value="{{ old('contact_number') }}" 
                           placeholder="e.g. 0917-123-4567"
                           class="w-full px-4 py-2.5 rounded-xl border {{ $errors->has('contact_number') ? 'border-rose-400 bg-rose-50/20' : 'border-slate-300' }} text-sm focus:ring-2 focus:ring-blue-500 outline-none transition-all">
                    @error('contact_number')
                        <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="pickup_time" class="block text-xs font-semibold uppercase text-slate-700 mb-1">
                        Scheduled Pickup Time Slot <span class="text-rose-500">*</span>
                    </label>
                    <select name="pickup_time" 
                            id="pickup_time" 
                            class="w-full px-4 py-2.5 rounded-xl border {{ $errors->has('pickup_time') ? 'border-rose-400 bg-rose-50/20' : 'border-slate-300' }} text-sm focus:ring-2 focus:ring-blue-500 outline-none transition-all bg-white">
                        <option value="">-- Choose your class break window --</option>
                        <option value="9:30 AM - Morning Break" {{ old('pickup_time') == '9:30 AM - Morning Break' ? 'selected' : '' }}>9:30 AM (Morning Break)</option>
                        <option value="11:30 AM - Early Lunch" {{ old('pickup_time') == '11:30 AM - Early Lunch' ? 'selected' : '' }}>11:30 AM (Early Lunch)</option>
                        <option value="12:00 PM - Peak Lunch" {{ old('pickup_time') == '12:00 PM - Peak Lunch' ? 'selected' : '' }}>12:00 PM (Peak Lunch Rush)</option>
                        <option value="12:30 PM - Late Lunch" {{ old('pickup_time') == '12:30 PM - Late Lunch' ? 'selected' : '' }}>12:30 PM (Late Lunch)</option>
                        <option value="2:30 PM - Afternoon Snack" {{ old('pickup_time') == '2:30 PM - Afternoon Snack' ? 'selected' : '' }}>2:30 PM (Afternoon Merienda)</option>
                        <option value="4:30 PM - Dismissal Snack" {{ old('pickup_time') == '4:30 PM - Dismissal Snack' ? 'selected' : '' }}>4:30 PM (Dismissal Pickup)</option>
                    </select>
                    @error('pickup_time')
                        <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="notes" class="block text-xs font-semibold uppercase text-slate-700 mb-1">
                        Special Instructions / Preparation Notes (Optional)
                    </label>
                    <textarea name="notes" 
                              id="notes" 
                              rows="3" 
                              placeholder="e.g. Extra spicy, separate gravy, no onion..."
                              class="w-full px-4 py-2 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-blue-500 outline-none transition-all">{{ old('notes') }}</textarea>
                </div>
            </div>
        </div>

        <!-- Right Column: Meal Selection & Transaction Review -->
        <div class="lg:col-span-6 space-y-6">
            <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-sm space-y-5">
                <h2 class="text-lg font-bold text-slate-900 pb-3 border-b border-slate-100 flex items-center justify-between">
                    <span class="flex items-center space-x-2">
                        <span class="w-7 h-7 rounded-lg bg-blue-100 text-blue-700 flex items-center justify-center text-xs font-bold">2</span>
                        <span>Select Items to Pre-Order</span>
                    </span>
                    <span class="text-xs text-slate-500 font-normal">Kusina Ni Juan (Stall 3)</span>
                </h2>

                <!-- Item Selection Rows -->
                <div class="space-y-3 max-h-[380px] overflow-y-auto pr-1">
                    @foreach($menuItems as $idx => $item)
                        @php
                            $oldQty = old("items.{$item->id}.quantity", 0);
                            if ($oldQty == 0 && request('item_id') == $item->id) {
                                $oldQty = 1;
                            }
                        @endphp
                        <div class="p-3.5 rounded-xl border border-slate-200 hover:border-blue-300 transition-colors flex items-center justify-between gap-3 bg-slate-50/50">
                            <div class="flex items-center space-x-3 flex-1 min-w-0">
                                <img src="{{ $item->image_url }}" alt="{{ $item->name }}" class="w-12 h-12 rounded-lg object-cover flex-shrink-0">
                                <div class="truncate">
                                    <h4 class="text-sm font-bold text-slate-800 truncate">{{ $item->name }}</h4>
                                    <span class="text-xs text-blue-700 font-semibold">₱{{ number_format($item->price, 2) }}</span>
                                    <span class="text-[11px] text-slate-400">&bull; {{ $item->category->name }}</span>
                                </div>
                            </div>

                            <!-- Quantity Selector -->
                            <div class="flex items-center space-x-2 flex-shrink-0">
                                <input type="hidden" name="items[{{ $item->id }}][menu_item_id]" value="{{ $item->id }}">
                                <label for="qty_{{ $item->id }}" class="text-xs text-slate-500 font-medium">Qty:</label>
                                <input type="number" 
                                       id="qty_{{ $item->id }}" 
                                       name="items[{{ $item->id }}][quantity]" 
                                       value="{{ $oldQty }}" 
                                       min="0" 
                                       max="30"
                                       class="w-16 px-2 py-1.5 text-center text-sm font-bold border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none bg-white">
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Transaction Safety Note -->
                <div class="p-3.5 rounded-xl bg-amber-50 border border-amber-200 text-xs text-amber-900 flex items-start space-x-2">
                    <span class="text-amber-700 font-bold text-base mt-[-2px]">🔒</span>
                    <div>
                        <strong>Database Transaction Protected:</strong>
                        Your order and its associated item lines are processed together inside a single atomic <code>DB::transaction()</code>. If any item is unavailable or network interruption occurs, the entire transaction rolls back cleanly.
                    </div>
                </div>

                <div class="pt-2">
                    <button type="submit" class="w-full py-3.5 px-6 rounded-xl bg-gradient-to-r from-blue-700 to-indigo-700 hover:from-blue-800 hover:to-indigo-800 text-white font-bold text-base shadow-lg shadow-blue-500/20 transition-all flex items-center justify-center space-x-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        <span>Confirm &amp; Place Pre-order</span>
                    </button>
                    <p class="text-center text-[11px] text-slate-400 mt-2">
                        Pay at the Stall 3 counter upon pickup using your generated reference code.
                    </p>
                </div>
            </div>
        </div>

    </form>
</div>
@endsection
