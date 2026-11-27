@extends('layouts.app')

@section('title', 'Canteen Pre-orders for UCLM Students')

@section('content')
<!-- Hero Section -->
<section class="relative bg-gradient-to-b from-blue-900 via-indigo-900 to-slate-900 text-white overflow-hidden py-16 sm:py-24">
    <div class="absolute inset-0 opacity-10 bg-[radial-gradient(#fff_1px,transparent_1px)] [background-size:16px_16px]"></div>
    
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            
            <div class="lg:col-span-7 space-y-6 text-center lg:text-left">
                <div class="inline-flex items-center space-x-2 px-3 py-1.5 rounded-full bg-blue-500/20 border border-blue-400/30 text-blue-200 text-xs sm:text-sm font-medium">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    <span>Accepting Pre-Orders for Next Class Break</span>
                </div>

                <h1 class="text-3xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight leading-tight">
                    Skip the Canteen Rush. <br class="hidden sm:inline">
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-amber-400 via-orange-300 to-yellow-200">
                        Order Ahead at UCLM.
                    </span>
                </h1>

                <p class="text-base sm:text-lg text-slate-300 max-w-2xl mx-auto lg:mx-0 font-normal leading-relaxed">
                    Don’t spend your 15-minute class break waiting in long lines at the canteen counter. Pre-order your favorite breakfast silog, student value meals, and merienda snacks from <strong>Kusina Ni Juan (Stall 3)</strong> for quick, hassle-free pickup!
                </p>

                <div class="flex flex-col sm:flex-row gap-3 justify-center lg:justify-start pt-2">
                    <a href="{{ route('catalog') }}" class="inline-flex justify-center items-center px-6 py-3.5 rounded-xl text-base font-bold text-slate-900 bg-amber-400 hover:bg-amber-300 shadow-lg shadow-amber-500/20 transition-all transform hover:-translate-y-0.5">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                        </svg>
                        Explore Menu &amp; Order
                    </a>
                    <a href="{{ route('about') }}" class="inline-flex justify-center items-center px-6 py-3.5 rounded-xl text-base font-semibold text-white bg-slate-800/80 hover:bg-slate-700/80 border border-slate-700 transition-all">
                        Learn How It Works
                    </a>
                </div>

                <!-- Fast Facts -->
                <div class="grid grid-cols-3 gap-4 pt-6 border-t border-slate-800 text-center lg:text-left">
                    <div>
                        <div class="text-2xl font-extrabold text-amber-400">₱35</div>
                        <div class="text-xs text-slate-400">Meals start as low as</div>
                    </div>
                    <div>
                        <div class="text-2xl font-extrabold text-white">5 Mins</div>
                        <div class="text-xs text-slate-400">Express pickup window</div>
                    </div>
                    <div>
                        <div class="text-2xl font-extrabold text-emerald-400">100% Hot</div>
                        <div class="text-xs text-slate-400">Freshly prepared meals</div>
                    </div>
                </div>
            </div>

            <!-- Hero Feature Card -->
            <div class="lg:col-span-5">
                <div class="bg-gradient-to-b from-slate-800 to-slate-900 rounded-2xl p-6 sm:p-8 border border-slate-700 shadow-2xl space-y-6">
                    <div class="flex items-center justify-between pb-4 border-b border-slate-700">
                        <div>
                            <span class="text-xs font-bold uppercase tracking-wider text-amber-400">Featured Stall</span>
                            <h3 class="text-lg font-bold text-white">Kusina Ni Juan (Stall 3)</h3>
                        </div>
                        <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30">
                            Open Now
                        </span>
                    </div>

                    <div class="space-y-4">
                        <div class="flex items-start space-x-3 text-sm text-slate-300">
                            <div class="w-8 h-8 rounded-lg bg-blue-600/30 text-blue-400 flex items-center justify-center flex-shrink-0 font-bold">1</div>
                            <p><strong class="text-white">Choose your food:</strong> Pick your viand, silog meal, snacks, and chilled beverages from our live catalog.</p>
                        </div>
                        <div class="flex items-start space-x-3 text-sm text-slate-300">
                            <div class="w-8 h-8 rounded-lg bg-blue-600/30 text-blue-400 flex items-center justify-center flex-shrink-0 font-bold">2</div>
                            <p><strong class="text-white">Schedule your pickup:</strong> Indicate your break time (e.g. 10:00 AM, 12:30 PM, 3:00 PM).</p>
                        </div>
                        <div class="flex items-start space-x-3 text-sm text-slate-300">
                            <div class="w-8 h-8 rounded-lg bg-blue-600/30 text-blue-400 flex items-center justify-center flex-shrink-0 font-bold">3</div>
                            <p><strong class="text-white">Grab &amp; go:</strong> Present your reference code at Stall 3 counter and enjoy your warm meal!</p>
                        </div>
                    </div>

                    <div class="pt-2">
                        <a href="{{ route('catalog') }}" class="block w-full py-3 text-center rounded-xl font-bold text-sm bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-500 hover:to-indigo-500 text-white shadow-md transition-all">
                            Start Your Pre-order Now &rarr;
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Categories Bar -->
<section class="py-12 bg-white border-b border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-xl mx-auto mb-8">
            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900">Popular Canteen Categories</h2>
            <p class="text-slate-500 text-sm mt-1">Select a category to view freshly cooked meals and drinks available today.</p>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            @foreach($categories as $category)
                <a href="{{ route('catalog', ['category' => $category->slug]) }}" 
                   class="group p-5 rounded-2xl border border-slate-200 bg-slate-50 hover:bg-blue-50 hover:border-blue-300 transition-all transform hover:-translate-y-1 shadow-sm">
                    <div class="w-12 h-12 rounded-xl bg-blue-100 group-hover:bg-blue-600 group-hover:text-white text-blue-700 flex items-center justify-center font-bold text-lg mb-3 transition-colors">
                        @if($category->slug == 'silog-meals') 🍳
                        @elseif($category->slug == 'value-meals') 🍗
                        @elseif($category->slug == 'snacks-merienda') 🍟
                        @else 🧃
                        @endif
                    </div>
                    <h3 class="font-bold text-slate-800 group-hover:text-blue-900 transition-colors">{{ $category->name }}</h3>
                    <p class="text-xs text-slate-500 mt-1">{{ $category->menu_items_count }} items listed</p>
                </a>
            @endforeach
        </div>
    </div>
</section>

<!-- Featured Menu Items -->
<section class="py-16 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-end mb-10 gap-4">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-blue-700">Student Favorites</span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1">Today's Featured Menu</h2>
                <p class="text-slate-500 text-sm mt-1">Cooked fresh in small batches at Stall 3 every morning.</p>
            </div>
            <a href="{{ route('catalog') }}" class="text-sm font-semibold text-blue-700 hover:text-blue-800 flex items-center space-x-1">
                <span>View Full Menu</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8">
            @foreach($featuredItems as $item)
                <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-md transition-shadow flex flex-col justify-between">
                    <div>
                        <div class="relative h-48 bg-slate-100 overflow-hidden">
                            <img src="{{ $item->image_url }}" alt="{{ $item->name }}" class="w-full h-full object-cover">
                            <div class="absolute top-3 left-3">
                                <span class="px-2.5 py-1 rounded-md text-xs font-semibold bg-white/90 backdrop-blur-sm text-blue-800 shadow-sm">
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
                            <p class="text-slate-600 text-xs sm:text-sm mt-1.5 line-clamp-2 leading-relaxed">
                                {{ $item->description }}
                            </p>
                        </div>
                    </div>

                    <div class="px-5 pb-5 pt-0">
                        <div class="flex items-center justify-between text-xs text-slate-500 pb-3 border-b border-slate-100">
                            <span>{{ $item->stall_name }}</span>
                            <span class="inline-flex items-center text-emerald-600 font-medium">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 mr-1.5"></span> Available
                            </span>
                        </div>
                        <div class="mt-3">
                            <a href="{{ route('catalog', ['search' => $item->name]) }}" class="block w-full py-2.5 text-center rounded-xl bg-blue-50 hover:bg-blue-100 text-blue-700 font-semibold text-xs sm:text-sm transition-colors">
                                View in Catalog
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="bg-gradient-to-r from-blue-700 to-indigo-800 text-white py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-4">
        <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight">Got Questions or Special Requests?</h2>
        <p class="text-blue-100 text-sm max-w-xl mx-auto">
            Drop us a message through our Contact Us page. We welcome food suggestions and stall inquiries from UCLM students and faculty!
        </p>
        <div class="pt-2">
            <a href="{{ route('contact') }}" class="inline-flex items-center px-6 py-3 rounded-xl bg-white text-blue-900 font-bold text-sm shadow-md hover:bg-slate-100 transition-colors">
                Send a Message
            </a>
        </div>
    </div>
</section>
@endsection
