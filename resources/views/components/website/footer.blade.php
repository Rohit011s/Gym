@props(['settings'])

@php
    $cleanPhone = preg_replace('/[^0-9\+]/', '', $settings->phone ?? '');
    $hours = $settings->hours ?? [];
@endphp

<footer class="bg-[#06080A] border-t border-slate-800/80 text-slate-400 text-sm mt-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12">
            {{-- Column 1: Brand & Philosophy --}}
            <div class="space-y-4">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-lg bg-[#E2F163] flex items-center justify-center text-black font-black text-lg">
                        GF
                    </div>
                    <span class="font-extrabold text-lg tracking-wider text-white font-display">
                        GYM<span class="text-[#E2F163]">FLOW</span>
                    </span>
                </div>
                <p class="text-xs text-slate-400 leading-relaxed">
                    {{ $settings->tagline }}
                </p>
                <p class="text-xs text-slate-500 leading-relaxed">
                    A premier athletic club built for disciplined compound lifting, conditioning, and contrast recovery. No gimmicks, just progress.
                </p>
                <div class="pt-2 flex items-center gap-4 text-slate-400">
                    @if(!empty($settings->social_links['instagram']))
                        <a href="{{ $settings->social_links['instagram'] }}" target="_blank" rel="noopener noreferrer" class="hover:text-[#E2F163] transition-colors" aria-label="Instagram">
                            <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                        </a>
                    @endif
                    @if(!empty($settings->social_links['facebook']))
                        <a href="{{ $settings->social_links['facebook'] }}" target="_blank" rel="noopener noreferrer" class="hover:text-[#E2F163] transition-colors" aria-label="Facebook">
                            <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24"><path d="M9 8h-3v4h3v12h5v-12h3.642l.358-4h-4v-1.667c0-.955.192-1.333 1.115-1.333h2.885v-5h-3.808c-3.596 0-5.192 1.583-5.192 4.615v3.385z"/></svg>
                        </a>
                    @endif
                    @if(!empty($settings->social_links['youtube']))
                        <a href="{{ $settings->social_links['youtube'] }}" target="_blank" rel="noopener noreferrer" class="hover:text-[#E2F163] transition-colors" aria-label="YouTube">
                            <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24"><path d="M19.615 3.184c-3.604-.246-11.631-.245-15.23 0-3.897.266-4.356 2.62-4.385 8.816.029 6.185.484 8.549 4.385 8.816 3.6.245 11.626.246 15.23 0 3.897-.266 4.356-2.62 4.385-8.816-.029-6.185-.484-8.549-4.385-8.816zm-10.615 12.816v-8l8 3.993-8 4.007z"/></svg>
                        </a>
                    @endif
                </div>
            </div>

            {{-- Column 2: Quick Links --}}
            <div>
                <h4 class="text-xs font-bold uppercase tracking-wider text-white mb-4">
                    Explore
                </h4>
                <ul class="space-y-2.5 text-xs">
                    <li><a href="{{ route('home') }}" class="hover:text-white transition-colors">Home Discovery</a></li>
                    <li><a href="{{ route('about') }}" class="hover:text-white transition-colors">About Our Facility</a></li>
                    <li><a href="{{ route('programs.index') }}" class="hover:text-white transition-colors">Training Programs</a></li>
                    <li><a href="{{ route('membership') }}" class="hover:text-white transition-colors">Membership & Fees</a></li>
                    <li><a href="{{ route('trainers') }}" class="hover:text-white transition-colors">Certified Coaches</a></li>
                    <li><a href="{{ route('gallery') }}" class="hover:text-white transition-colors">Facility Gallery</a></li>
                    @if ($settings->show_class_schedule)
                        <li><a href="{{ route('class-schedule') }}" class="hover:text-white transition-colors">Class Timetable</a></li>
                    @endif
                    <li><a href="{{ route('contact') }}" class="hover:text-white transition-colors">Contact & Directions</a></li>
                </ul>
            </div>

            {{-- Column 3: Hours & Schedule --}}
            <div>
                <h4 class="text-xs font-bold uppercase tracking-wider text-white mb-4">
                    Hours of Operation
                </h4>
                <div class="space-y-3 text-xs">
                    <div>
                        <span class="block text-slate-300 font-semibold">Monday – Friday</span>
                        <span class="text-slate-500">{{ $hours['monday_friday'] ?? '05:30 AM - 10:30 PM' }}</span>
                    </div>
                    <div>
                        <span class="block text-slate-300 font-semibold">Saturday</span>
                        <span class="text-slate-500">{{ $hours['saturday'] ?? '06:00 AM - 09:30 PM' }}</span>
                    </div>
                    <div>
                        <span class="block text-slate-300 font-semibold">Sunday</span>
                        <span class="text-slate-500">{{ $hours['sunday'] ?? '07:00 AM - 02:00 PM' }}</span>
                    </div>
                </div>
            </div>

            {{-- Column 4: Location & Contact --}}
            <div>
                <h4 class="text-xs font-bold uppercase tracking-wider text-white mb-4">
                    Club Location
                </h4>
                <p class="text-xs text-slate-400 leading-relaxed mb-4">
                    {{ $settings->address }}
                </p>
                <div class="space-y-2 text-xs">
                    @if (!empty($cleanPhone))
                        <p class="text-slate-300">
                            <span class="text-slate-500">Phone:</span> 
                            <a href="tel:{{ $cleanPhone }}" class="hover:text-[#E2F163] font-semibold transition-colors">{{ $settings->phone }}</a>
                        </p>
                    @endif
                    @if (!empty($settings->email))
                        <p class="text-slate-300">
                            <span class="text-slate-500">Email:</span> 
                            <a href="mailto:{{ $settings->email }}" class="hover:text-white transition-colors">{{ $settings->email }}</a>
                        </p>
                    @endif
                    @if (!empty($settings->location_url))
                        <div class="pt-2">
                            <a href="{{ $settings->location_url }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 text-xs text-[#E2F163] hover:underline font-semibold">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                <span>Get Directions on Google Maps</span>
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Bottom Copyright and Admin link --}}
        <div class="mt-12 pt-8 border-t border-slate-800/80 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-slate-500">
            <p>
                &copy; {{ date('Y') }} {{ $settings->business_name }}. All rights reserved. Single installation instance.
            </p>
            <div class="flex items-center gap-6">
                <a href="{{ route('privacy-policy') }}" class="hover:text-slate-400 transition-colors">Privacy Notice</a>
                <a href="/admin/login" class="hover:text-slate-400 transition-colors text-[11px] text-slate-600">Admin Portal</a>
            </div>
        </div>
    </div>
</footer>
