@extends('layouts.app')

@section('title', 'Contact Kusina Ni Juan')

@section('content')
<!-- Header Banner -->
<div class="bg-gradient-to-r from-blue-900 to-slate-900 text-white py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <span class="text-xs font-bold uppercase tracking-wider text-amber-400">Reach Out to Us</span>
        <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight mt-1">Contact Us &amp; Feedback</h1>
        <p class="text-slate-300 text-sm mt-1 max-w-xl">
            Have questions about canteen pre-orders, bulk meal catering for campus orgs, or dietary suggestions? Let us know!
        </p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-16">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
        
        <!-- Form Column -->
        <div class="lg:col-span-7 bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-sm">
            <h2 class="text-xl font-bold text-slate-900 mb-1">Send a Message to Kusina Ni Juan</h2>
            <p class="text-xs sm:text-sm text-slate-500 mb-6">
                Fill in the form below. Messages are saved directly to our database and our staff will get back to you.
            </p>

            <!-- Global Error Summary Alert -->
            @if($errors->any())
                <div class="rounded-xl bg-rose-50 border border-rose-200 p-4 mb-6 text-sm">
                    <div class="flex items-center space-x-2 text-rose-800 font-semibold mb-1">
                        <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                        </svg>
                        <span>Please fix the errors below:</span>
                    </div>
                    <ul class="list-disc list-inside text-rose-700 text-xs space-y-1 pl-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Contact Form with CSRF, Validation, and Old Input Retention -->
            <form action="{{ route('contact.store') }}" method="POST" class="space-y-5" novalidate>
                @csrf

                <div>
                    <label for="name" class="block text-xs font-semibold uppercase text-slate-700 mb-1">
                        Your Full Name <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" 
                           name="name" 
                           id="name" 
                           value="{{ old('name') }}" 
                           placeholder="Juan Dela Cruz"
                           class="w-full px-4 py-2.5 rounded-xl border {{ $errors->has('name') ? 'border-rose-400 bg-rose-50/30' : 'border-slate-300' }} text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all">
                    @error('name')
                        <p class="text-xs text-rose-600 mt-1 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="email" class="block text-xs font-semibold uppercase text-slate-700 mb-1">
                        Email Address <span class="text-rose-500">*</span>
                    </label>
                    <input type="email" 
                           name="email" 
                           id="email" 
                           value="{{ old('email') }}" 
                           placeholder="juan.delacruz@uclm.edu.ph"
                           class="w-full px-4 py-2.5 rounded-xl border {{ $errors->has('email') ? 'border-rose-400 bg-rose-50/30' : 'border-slate-300' }} text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all">
                    @error('email')
                        <p class="text-xs text-rose-600 mt-1 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="subject" class="block text-xs font-semibold uppercase text-slate-700 mb-1">
                        Subject / Inquiry Type <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" 
                           name="subject" 
                           id="subject" 
                           value="{{ old('subject') }}" 
                           placeholder="e.g., Question about Silog pre-orders or Org catering"
                           class="w-full px-4 py-2.5 rounded-xl border {{ $errors->has('subject') ? 'border-rose-400 bg-rose-50/30' : 'border-slate-300' }} text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all">
                    @error('subject')
                        <p class="text-xs text-rose-600 mt-1 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="message" class="block text-xs font-semibold uppercase text-slate-700 mb-1">
                        Message / Feedback <span class="text-rose-500">*</span>
                    </label>
                    <textarea name="message" 
                              id="message" 
                              rows="5" 
                              placeholder="Write your feedback, questions, or special requests here..."
                              class="w-full px-4 py-2.5 rounded-xl border {{ $errors->has('message') ? 'border-rose-400 bg-rose-50/30' : 'border-slate-300' }} text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all">{{ old('message') }}</textarea>
                    @error('message')
                        <p class="text-xs text-rose-600 mt-1 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <div class="pt-2">
                    <button type="submit" class="w-full sm:w-auto px-8 py-3 rounded-xl bg-blue-700 hover:bg-blue-800 text-white font-bold text-sm shadow-md transition-all flex items-center justify-center space-x-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                        </svg>
                        <span>Send Message to Stall</span>
                    </button>
                </div>
            </form>
        </div>

        <!-- Sidebar Information -->
        <div class="lg:col-span-5 space-y-6">
            <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-sm space-y-5">
                <h3 class="text-lg font-bold text-slate-900 pb-3 border-b border-slate-100">Canteen Stall Location</h3>

                <div class="space-y-4 text-sm text-slate-600">
                    <div class="flex items-start space-x-3">
                        <div class="w-9 h-9 rounded-xl bg-blue-50 text-blue-700 flex items-center justify-center flex-shrink-0 mt-0.5">
                            📍
                        </div>
                        <div>
                            <div class="font-bold text-slate-800">Physical Counter</div>
                            <p class="text-xs mt-0.5">Stall 3 (Kusina Ni Juan), Ground Floor Canteen Building, University of Cebu Lapu-Lapu and Mandaue, A.C. Cortes Ave, Mandaue City, Cebu.</p>
                        </div>
                    </div>

                    <div class="flex items-start space-x-3">
                        <div class="w-9 h-9 rounded-xl bg-amber-50 text-amber-700 flex items-center justify-center flex-shrink-0 mt-0.5">
                            ⏰
                        </div>
                        <div>
                            <div class="font-bold text-slate-800">Canteen Operating Hours</div>
                            <p class="text-xs mt-0.5">Monday to Friday: 7:00 AM – 5:30 PM<br>Saturday: 7:30 AM – 3:00 PM<br>Sunday: Closed</p>
                        </div>
                    </div>

                    <div class="flex items-start space-x-3">
                        <div class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center flex-shrink-0 mt-0.5">
                            ✉️
                        </div>
                        <div>
                            <div class="font-bold text-slate-800">Direct Inquiries</div>
                            <p class="text-xs mt-0.5">canteen.stall3@uclm.edu.ph</p>
                        </div>
                    </div>
                </div>

                <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-600 leading-relaxed">
                    💡 <strong>Tip for Students:</strong> If you are planning an organizational general assembly or class gathering, send us an inquiry at least 24 hours prior for bulk meal pre-order reservations.
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
