<footer class="bg-slate-900 text-slate-300 pt-12 pb-8 border-t border-slate-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-8">
            <!-- Brand Column -->
            <div class="md:col-span-1 space-y-3">
                <div class="flex items-center space-x-2">
                    <div class="w-8 h-8 rounded-lg bg-blue-600 flex items-center justify-center text-white font-bold">
                        CB
                    </div>
                    <span class="text-xl font-bold text-white tracking-tight">CampusBite</span>
                </div>
                <p class="text-sm text-slate-400 leading-relaxed">
                    The official food stall pre-order and queue-buster system for Kusina Ni Juan at the UCLM Canteen.
                </p>
                <div class="text-xs text-amber-400 font-medium">
                    University of Cebu Lapu-Lapu and Mandaue
                </div>
            </div>

            <!-- Quick Links -->
            <div>
                <h4 class="text-sm font-semibold uppercase tracking-wider text-white mb-3">Public Navigation</h4>
                <ul class="space-y-2 text-sm">
                    <li><a href="{{ route('home') }}" class="hover:text-blue-400 transition-colors">Home Page</a></li>
                    <li><a href="{{ route('catalog') }}" class="hover:text-blue-400 transition-colors">Food &amp; Drinks Menu</a></li>
                    <li><a href="{{ route('about') }}" class="hover:text-blue-400 transition-colors">About Our Stall</a></li>
                    <li><a href="{{ route('contact') }}" class="hover:text-blue-400 transition-colors">Contact / Feedback</a></li>
                </ul>
            </div>

            <!-- Operating Hours & Location -->
            <div>
                <h4 class="text-sm font-semibold uppercase tracking-wider text-white mb-3">Service Hours</h4>
                <ul class="space-y-2 text-sm text-slate-400">
                    <li><span class="text-slate-200">Monday &ndash; Friday:</span> 7:00 AM &ndash; 5:30 PM</li>
                    <li><span class="text-slate-200">Saturday:</span> 7:30 AM &ndash; 3:00 PM</li>
                    <li><span class="text-slate-200">Sunday:</span> Closed</li>
                    <li class="pt-1 text-xs text-blue-400">Stall 3, Ground Floor Canteen Building</li>
                </ul>
            </div>

            <!-- Academic Course Notice -->
            <div>
                <h4 class="text-sm font-semibold uppercase tracking-wider text-white mb-3">Project Information</h4>
                <p class="text-xs text-slate-400 leading-relaxed">
                    Developed for <strong>IT-ELEC 1 (PHP / Laravel)</strong> final project course requirement.
                </p>
                <div class="mt-3 p-2.5 rounded bg-slate-800 border border-slate-700 text-xs text-slate-300">
                    <span class="font-semibold text-white">Group CampusBite</span><br>
                    Brylle Joshua Nacario &bull; James Mitchel Ventic &bull; Jurenjz Gonzaga &bull; Mier Tano
                </div>
            </div>
        </div>

        <div class="pt-6 mt-6 border-t border-slate-800 text-center text-xs text-slate-500 flex flex-col sm:flex-row justify-between items-center gap-2">
            <p>&copy; {{ date('Y') }} CampusBite UCLM &bull; All rights reserved.</p>
            <p class="text-slate-400">Designed with Laravel &amp; Tailwind CSS &bull; Mobile-First Responsive</p>
        </div>
    </div>
</footer>
