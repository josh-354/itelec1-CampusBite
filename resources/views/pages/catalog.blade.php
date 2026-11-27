@extends('layouts.app')

@section('title', 'Food & Drinks Menu')

@section('content')
<!-- Header Banner -->
<div class="bg-gradient-to-r from-blue-900 to-indigo-900 text-white py-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <span class="text-xs font-bold uppercase tracking-wider text-amber-400">Live Canteen Catalog</span>
        <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight mt-1">Our Menu &amp; Daily Specials</h1>
        <p class="text-blue-200 text-sm mt-1 max-w-xl">
            Loaded in real-time from our MySQL database using Eloquent. Filter by category or search your craving!
        </p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12">
    
    <!-- Filter and Search Controls Form -->
    <div class="bg-white rounded-2xl border border-slate-200 p-4 sm:p-6 mb-8 shadow-sm">
        <form action="{{ route('catalog') }}" method="GET" class="grid grid-cols-1 md:grid-cols-12 gap-4 items-center">
            
            <!-- Search Input -->
            <div class="md:col-span-6 relative">
                <label for="search" class="block text-xs font-semibold text-slate-600 uppercase mb-1">Search Menu</label>
                <div class="relative">
                    <input type="text" 
                           name="search" 
                           id="search" 
                           value="{{ request('search') }}" 
                           placeholder="Search by meal name (e.g., Tapsilog, Chicken, Fries)..." 
                           class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all">
                    <svg class="w-5 h-5 text-slate-400 absolute left-3 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </div>
            </div>

            <!-- Category Filter Dropdown -->
            <div class="md:col-span-4">
                <label for="category" class="block text-xs font-semibold text-slate-600 uppercase mb-1">Category Filter</label>
                <select name="category" 
                        id="category" 
                        class="w-full px-3 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all bg-white">
                    <option value="">All Canteen Categories</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->slug }}" {{ request('category') == $category->slug ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Action Buttons -->
            <div class="md:col-span-2 flex items-end space-x-2 pt-1 sm:pt-5">
                <button type="submit" class="flex-1 py-2.5 px-4 rounded-xl bg-blue-700 hover:bg-blue-800 text-white font-semibold text-sm transition-colors shadow">
                    Filter
                </button>
                @if(request('search') || request('category'))
                    <a href="{{ route('catalog') }}" class="py-2.5 px-3 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 text-sm font-medium transition-colors" title="Reset Filters">
                        Reset
                    </a>
                @endif
            </div>

        </form>

        <!-- Active Filter Indicator -->
        @if(request('search') || request('category'))
            <div class="mt-4 pt-3 border-t border-slate-100 flex flex-wrap items-center gap-2 text-xs text-slate-500">
                <span>Active Filters:</span>
                @if(request('category'))
                    <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-blue-50 text-blue-700 font-semibold border border-blue-200">
                        Category: {{ optional($categories->firstWhere('slug', request('category')))->name ?? request('category') }}
                    </span>
                @endif
                @if(request('search'))
                    <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-amber-50 text-amber-800 font-semibold border border-amber-200">
                        Keyword: "{{ request('search') }}"
                    </span>
                @endif
                <a href="{{ route('catalog') }}" class="text-blue-600 hover:underline ml-1">Clear all</a>
            </div>
        @endif
    </div>

    <!-- Items Grid -->
    @if($items->count() > 0)
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8">
            @foreach($items as $item)
                <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-md transition-shadow flex flex-col justify-between">
                    <div>
                        <div class="relative h-48 bg-slate-100 overflow-hidden">
                            <img src="{{ $item->image_url }}" alt="{{ $item->name }}" class="w-full h-full object-cover">
                            <div class="absolute top-3 left-3">
                                <span class="px-2.5 py-1 rounded-md text-xs font-semibold bg-white/95 backdrop-blur-sm text-blue-900 shadow-sm">
                                    {{ $item->category->name }}
                                </span>
                            </div>
                            <div class="absolute bottom-3 right-3">
                                <span class="px-3 py-1 rounded-lg text-sm font-bold bg-amber-400 text-slate-950 shadow">
                                    ₱{{ number_format($item->price, 2) }}
                                </span>
                            </div>
                        </div>

                        <div class="p-5">
                            <h3 class="text-lg font-bold text-slate-900">{{ $item->name }}</h3>
                            <p class="text-slate-600 text-xs sm:text-sm mt-1.5 leading-relaxed">
                                {{ $item->description }}
                            </p>
                        </div>
                    </div>

                    <div class="px-5 pb-5 pt-0">
                        <div class="flex items-center justify-between text-xs text-slate-500 pb-3 border-b border-slate-100">
                            <span class="truncate">{{ $item->stall_name }}</span>
                            <span class="inline-flex items-center text-emerald-600 font-medium flex-shrink-0 ml-2">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 mr-1.5"></span> Available
                            </span>
                        </div>
                        <div class="mt-3">
                            <button type="button" 
                                    onclick="alert('Pre-order cart and checkout will be enabled in Milestone 4! Reference: {{ $item->name }} (₱{{ number_format($item->price, 2) }})');"
                                    class="w-full py-2.5 px-4 rounded-xl bg-blue-700 hover:bg-blue-800 text-white font-semibold text-xs sm:text-sm transition-colors flex items-center justify-center space-x-1 shadow-sm">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                </svg>
                                <span>Add to Pre-order</span>
                            </button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-10">
            {{ $items->links() }}
        </div>
    @else
        <div class="text-center py-16 bg-white rounded-2xl border border-dashed border-slate-300 p-8">
            <div class="w-16 h-16 mx-auto mb-4 rounded-full bg-slate-100 flex items-center justify-center text-slate-400">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <h3 class="text-lg font-bold text-slate-800">No menu items found</h3>
            <p class="text-slate-500 text-sm mt-1 max-w-sm mx-auto">
                We couldn't find any meal matching your search criteria. Try resetting your filter or searching for another term.
            </p>
            <div class="mt-5">
                <a href="{{ route('catalog') }}" class="inline-flex items-center px-4 py-2 rounded-xl bg-blue-700 text-white text-sm font-semibold hover:bg-blue-800">
                    View Complete Menu
                </a>
            </div>
        </div>
    @endif

</div>
@endsection
