@extends('layouts.app')

@section('title', 'About Kusina Ni Juan - UCLM Canteen')

@section('content')
<!-- Header Banner -->
<div class="bg-gradient-to-r from-slate-900 to-blue-950 text-white py-14">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <span class="text-xs font-bold uppercase tracking-wider text-amber-400">Our Story &amp; Purpose</span>
        <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight mt-1">About Kusina Ni Juan &amp; CampusBite</h1>
        <p class="text-slate-300 text-sm sm:text-base mt-2 max-w-2xl">
            Serving warm, delicious, and pocket-friendly home-cooked Filipino meals to the hardworking students and teachers of UCLM.
        </p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
        
        <!-- Main Content -->
        <div class="lg:col-span-8 space-y-8">
            <section class="space-y-4">
                <h2 class="text-2xl font-bold text-slate-900">About the Organization</h2>
                <p class="text-slate-600 text-sm sm:text-base leading-relaxed">
                    <strong>Kusina Ni Juan (Stall 3)</strong> is one of the pioneer food stalls inside the <strong>University of Cebu Lapu-Lapu and Mandaue (UCLM) Canteen</strong>, located on the Ground Floor of the Canteen Building. Established with a passion for comforting Filipino dishes, our stall specializes in student budget-friendly breakfast bowls (*Silogs*), sizzling rice toppings, merienda favorites like pancit and lumpia, and thirst-quenching refreshments.
                </p>
                <p class="text-slate-600 text-sm sm:text-base leading-relaxed">
                    Every morning before campus gates open at 7:00 AM, our kitchen staff prepares fresh batches of garlic sinangag, marinated meat viands, and home-brewed iced tea, ensuring students get hot, wholesome fuel for demanding lectures and laboratory sessions.
                </p>
            </section>

            <section class="space-y-4 pt-4 border-t border-slate-200">
                <h2 class="text-2xl font-bold text-slate-900">Why CampusBite Was Built</h2>
                <p class="text-slate-600 text-sm sm:text-base leading-relaxed">
                    Under the typical campus setup, hundreds of students across various colleges pour into the canteen during brief 15-to-30 minute class intermissions. This creates massive lines at food counters, causing long queues, order rush panic, and students missing out on meals because items run out before they reach the counter.
                </p>
                <p class="text-slate-600 text-sm sm:text-base leading-relaxed">
                    <strong>CampusBite</strong> transforms this experience into a modern, online pre-ordering flow:
                </p>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                    <div class="p-4 rounded-xl bg-blue-50 border border-blue-100">
                        <div class="font-bold text-blue-900 text-sm mb-1">⚡ Zero Waiting in Line</div>
                        <p class="text-xs text-blue-800 leading-relaxed">Students submit orders in advance and pick up directly at the express pickup counter between classes.</p>
                    </div>
                    <div class="p-4 rounded-xl bg-amber-50 border border-amber-100">
                        <div class="font-bold text-amber-900 text-sm mb-1">🍲 Guaranteed Meal Slots</div>
                        <p class="text-xs text-amber-800 leading-relaxed">Reserved items are secured, eliminating disappointments from sold-out favorites.</p>
                    </div>
                    <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-100">
                        <div class="font-bold text-emerald-900 text-sm mb-1">⏱️ Precise Pickup Windows</div>
                        <p class="text-xs text-emerald-800 leading-relaxed">Choose your break time so your food is packed warm and ready the moment you arrive.</p>
                    </div>
                    <div class="p-4 rounded-xl bg-purple-50 border border-purple-100">
                        <div class="font-bold text-purple-900 text-sm mb-1">📱 Fully Mobile Usable</div>
                        <p class="text-xs text-purple-800 leading-relaxed">Fast and intuitive on smartphone browsers even on school Wi-Fi or mobile data.</p>
                    </div>
                </div>
            </section>

            <section class="space-y-4 pt-4 border-t border-slate-200">
                <h2 class="text-2xl font-bold text-slate-900">Academic Project Context</h2>
                <p class="text-slate-600 text-sm sm:text-base leading-relaxed">
                    This system was developed as the Final Project for <strong>IT-ELEC 1 - IT Elective 1 (PHP / Laravel)</strong> at the University of Cebu Lapu-Lapu and Mandaue. The project implements core software engineering patterns including Blade template inheritance, Eloquent ORM relationships, safe database transactions, RESTful catalog services, and responsive web design.
                </p>
            </section>
        </div>

        <!-- Sidebar Stall Info -->
        <div class="lg:col-span-4 space-y-6">
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-4">
                <h3 class="text-lg font-bold text-slate-900 pb-3 border-b border-slate-100">Stall Quick Facts</h3>
                
                <div class="space-y-3 text-sm">
                    <div>
                        <span class="text-xs font-semibold uppercase text-slate-400 block">Organization</span>
                        <span class="font-medium text-slate-800">Kusina Ni Juan (Stall 3)</span>
                    </div>
                    <div>
                        <span class="text-xs font-semibold uppercase text-slate-400 block">Location</span>
                        <span class="font-medium text-slate-800">UCLM Canteen Building, Ground Floor, A.C. Cortes Ave, Mandaue City</span>
                    </div>
                    <div>
                        <span class="text-xs font-semibold uppercase text-slate-400 block">Service Hours</span>
                        <span class="font-medium text-slate-800">Monday &ndash; Saturday (7:00 AM &ndash; 5:30 PM)</span>
                    </div>
                    <div>
                        <span class="text-xs font-semibold uppercase text-slate-400 block">Target Audience</span>
                        <span class="font-medium text-slate-800">Students, Professors, and Administrative Personnel</span>
                    </div>
                </div>

                <div class="pt-4 border-t border-slate-100">
                    <a href="{{ route('catalog') }}" class="block w-full py-2.5 text-center rounded-xl bg-blue-700 hover:bg-blue-800 text-white font-semibold text-sm transition-colors shadow">
                        Browse Available Menu
                    </a>
                </div>
            </div>

            <!-- Group Roster Widget -->
            <div class="bg-slate-900 text-white rounded-2xl p-6 shadow-sm space-y-3">
                <h4 class="text-sm font-bold uppercase tracking-wider text-amber-400">Development Team</h4>
                <ul class="text-xs space-y-2 text-slate-300">
                    <li><strong class="text-white">Brylle Joshua Nacario</strong> &mdash; Project Lead &amp; Integrator</li>
                    <li><strong class="text-white">James Mitchel Ventic</strong> &mdash; Database &amp; Backend Developer</li>
                    <li><strong class="text-white">Jurenjz Gonzaga</strong> &mdash; Frontend &amp; Blade Developer</li>
                    <li><strong class="text-white">Mier Tano</strong> &mdash; QA &amp; Documentation</li>
                </ul>
            </div>
        </div>

    </div>
</div>
@endsection
