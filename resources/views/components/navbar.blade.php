<nav class="bg-white border-b border-slate-200 sticky top-0 z-50 shadow-sm" x-data="{ mobileMenuOpen: false }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <!-- Brand Logo -->
            <div class="flex items-center">
                <a href="{{ route('home') }}" class="flex items-center space-x-2.5 group">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-blue-700 to-indigo-600 flex items-center justify-center text-white shadow-md shadow-blue-500/20 group-hover:scale-105 transition-transform">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                        </svg>
                    </div>
                    <div>
                        <span class="text-xl font-extrabold tracking-tight bg-gradient-to-r from-blue-900 to-indigo-800 bg-clip-text text-transparent">CampusBite</span>
                        <span class="block text-[10px] font-bold uppercase tracking-wider text-amber-600 -mt-1">UCLM Canteen</span>
                    </div>
                </a>
            </div>

            <!-- Desktop Nav Links -->
            <div class="hidden md:flex md:items-center md:space-x-1 lg:space-x-3">
                <a href="{{ route('home') }}" 
                   class="px-3.5 py-2 rounded-lg text-sm font-semibold transition-colors {{ request()->routeIs('home') ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:text-blue-700 hover:bg-slate-50' }}">
                    Home
                </a>
                <a href="{{ route('catalog') }}" 
                   class="px-3.5 py-2 rounded-lg text-sm font-semibold transition-colors {{ request()->routeIs('catalog') ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:text-blue-700 hover:bg-slate-50' }}">
                    Menu Catalog
                </a>
                <a href="{{ route('orders.create') }}" 
                   class="px-3.5 py-2 rounded-lg text-sm font-semibold transition-colors {{ request()->routeIs('orders.create') ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:text-blue-700 hover:bg-slate-50' }}">
                    Pre-order Food
                </a>
                <a href="{{ route('orders.track') }}" 
                   class="px-3.5 py-2 rounded-lg text-sm font-semibold transition-colors {{ request()->routeIs('orders.track') ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:text-blue-700 hover:bg-slate-50' }}">
                    Track Order
                </a>
                <a href="{{ route('orders.create') }}" 
           class="block px-3 py-2 rounded-md text-base font-medium {{ request()->routeIs('orders.create') ? 'bg-blue-50 text-blue-700' : 'text-slate-700 hover:bg-slate-50' }}">
            Pre-order Food
        </a>
        <a href="{{ route('orders.track') }}" 
           class="block px-3 py-2 rounded-md text-base font-medium {{ request()->routeIs('orders.track') ? 'bg-blue-50 text-blue-700' : 'text-slate-700 hover:bg-slate-50' }}">
            Track Order
        </a>
        <a href="{{ route('about') }}" 
                   class="px-3.5 py-2 rounded-lg text-sm font-semibold transition-colors {{ request()->routeIs('about') ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:text-blue-700 hover:bg-slate-50' }}">
                    About Us
                </a>
                <a href="{{ route('contact') }}" 
                   class="px-3.5 py-2 rounded-lg text-sm font-semibold transition-colors {{ request()->routeIs('contact') ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:text-blue-700 hover:bg-slate-50' }}">
                    Contact Us
                </a>

                <div class="pl-3 border-l border-slate-200">
                    <a href="{{ route('catalog') }}" class="inline-flex items-center px-4 py-2 border border-transparent rounded-lg shadow-sm text-sm font-semibold text-white bg-blue-700 hover:bg-blue-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-all">
                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                        </svg>
                        Order Ahead
                    </a>
                </div>
            </div>

            <!-- Mobile Hamburger Toggle Button -->
            <div class="flex items-center md:hidden">
                <button type="button" 
                        @click="mobileMenuOpen = !mobileMenuOpen" 
                        class="p-2 rounded-lg text-slate-500 hover:text-slate-700 hover:bg-slate-100 focus:outline-none focus:ring-2 focus:ring-blue-500" 
                        aria-label="Toggle Navigation">
                    <svg class="h-6 w-6" :class="{ 'hidden': mobileMenuOpen, 'block': !mobileMenuOpen }" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <svg class="h-6 w-6 hidden" :class="{ 'block': mobileMenuOpen, 'hidden': !mobileMenuOpen }" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Drawer Menu (Responsive Phone Width) -->
    <div class="md:hidden border-t border-slate-200 bg-white px-4 pt-2 pb-4 space-y-1" x-show="mobileMenuOpen" x-cloak style="display: none;">
        <a href="{{ route('home') }}" 
           class="block px-3 py-2 rounded-md text-base font-medium {{ request()->routeIs('home') ? 'bg-blue-50 text-blue-700' : 'text-slate-700 hover:bg-slate-50' }}">
            Home
        </a>
        <a href="{{ route('catalog') }}" 
           class="block px-3 py-2 rounded-md text-base font-medium {{ request()->routeIs('catalog') ? 'bg-blue-50 text-blue-700' : 'text-slate-700 hover:bg-slate-50' }}">
            Menu Catalog
        </a>
        <a href="{{ route('orders.create') }}" 
           class="block px-3 py-2 rounded-md text-base font-medium {{ request()->routeIs('orders.create') ? 'bg-blue-50 text-blue-700' : 'text-slate-700 hover:bg-slate-50' }}">
            Pre-order Food
        </a>
        <a href="{{ route('orders.track') }}" 
           class="block px-3 py-2 rounded-md text-base font-medium {{ request()->routeIs('orders.track') ? 'bg-blue-50 text-blue-700' : 'text-slate-700 hover:bg-slate-50' }}">
            Track Order
        </a>
        <a href="{{ route('about') }}" 
           class="block px-3 py-2 rounded-md text-base font-medium {{ request()->routeIs('about') ? 'bg-blue-50 text-blue-700' : 'text-slate-700 hover:bg-slate-50' }}">
            About Us
        </a>
        <a href="{{ route('contact') }}" 
           class="block px-3 py-2 rounded-md text-base font-medium {{ request()->routeIs('contact') ? 'bg-blue-50 text-blue-700' : 'text-slate-700 hover:bg-slate-50' }}">
            Contact Us
        </a>
        <div class="pt-2">
            <a href="{{ route('catalog') }}" class="w-full text-center inline-flex justify-center items-center px-4 py-2.5 rounded-lg shadow-sm text-sm font-semibold text-white bg-blue-700 hover:bg-blue-800">
                Browse Full Menu
            </a>
        </div>
    </div>
</nav>
