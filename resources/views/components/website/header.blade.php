@props(['settings'])

@php
    $cleanPhone = preg_replace('/[^0-9\+]/', '', $settings->phone ?? '');
@endphp

<header class="sticky top-0 z-40 bg-[#090B0E]/90 backdrop-blur-md border-b border-slate-800/80 transition-all">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
        {{-- Brand Logo --}}
        <a href="{{ route('home') }}" class="flex items-center gap-3 group focus:outline-none focus-visible:ring-2 focus-visible:ring-[#E2F163]">
            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-[#E2F163] to-[#A8B738] flex items-center justify-center text-black font-black text-xl tracking-tighter shadow-md shadow-[#E2F163]/20 group-hover:scale-105 transition-transform">
                GF
            </div>
            <div>
                <span class="font-extrabold text-xl tracking-wider text-white block leading-none font-display">
                    GYM<span class="text-[#E2F163]">FLOW</span>
                </span>
                <span class="text-[9px] uppercase tracking-[0.25em] text-slate-400 block mt-0.5">
                    Athletic Club
                </span>
            </div>
        </a>

        {{-- Desktop Navigation Links --}}
        <nav class="hidden lg:flex items-center gap-8" aria-label="Main Navigation">
            <a href="{{ route('home') }}" class="text-xs font-semibold uppercase tracking-wider transition-colors {{ request()->routeIs('home') ? 'text-[#E2F163]' : 'text-slate-300 hover:text-white' }}">
                Home
            </a>
            <a href="{{ route('about') }}" class="text-xs font-semibold uppercase tracking-wider transition-colors {{ request()->routeIs('about') ? 'text-[#E2F163]' : 'text-slate-300 hover:text-white' }}">
                About
            </a>
            <a href="{{ route('programs.index') }}" class="text-xs font-semibold uppercase tracking-wider transition-colors {{ request()->routeIs('programs.*') ? 'text-[#E2F163]' : 'text-slate-300 hover:text-white' }}">
                Programs
            </a>
            <a href="{{ route('membership') }}" class="text-xs font-semibold uppercase tracking-wider transition-colors {{ request()->routeIs('membership') ? 'text-[#E2F163]' : 'text-slate-300 hover:text-white' }}">
                Membership
            </a>
            <a href="{{ route('trainers') }}" class="text-xs font-semibold uppercase tracking-wider transition-colors {{ request()->routeIs('trainers') ? 'text-[#E2F163]' : 'text-slate-300 hover:text-white' }}">
                Trainers
            </a>
            <a href="{{ route('gallery') }}" class="text-xs font-semibold uppercase tracking-wider transition-colors {{ request()->routeIs('gallery') ? 'text-[#E2F163]' : 'text-slate-300 hover:text-white' }}">
                Gallery
            </a>
            @if ($settings->show_class_schedule)
                <a href="{{ route('class-schedule') }}" class="text-xs font-semibold uppercase tracking-wider transition-colors {{ request()->routeIs('class-schedule') ? 'text-[#E2F163]' : 'text-slate-300 hover:text-white' }}">
                    Schedule
                </a>
            @endif
            <a href="{{ route('contact') }}" class="text-xs font-semibold uppercase tracking-wider transition-colors {{ request()->routeIs('contact') ? 'text-[#E2F163]' : 'text-slate-300 hover:text-white' }}">
                Contact
            </a>
        </nav>

        {{-- Desktop CTA Actions --}}
        <div class="hidden md:flex items-center gap-4">
            @if (!empty($cleanPhone))
                <a 
                    href="tel:{{ $cleanPhone }}" 
                    class="hidden xl:flex items-center gap-2 text-xs font-bold text-slate-300 hover:text-white transition-colors"
                    aria-label="Call gym directly"
                >
                    <svg class="w-4 h-4 text-[#E2F163]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                    <span>{{ $settings->phone }}</span>
                </a>
            @endif

            <button 
                type="button" 
                @click="trialModalOpen = true"
                class="px-5 py-2.5 rounded-full text-xs font-bold uppercase tracking-wider bg-[#E2F163] text-black hover:bg-[#D4E350] active:scale-95 transition-all shadow-md shadow-[#E2F163]/20 cursor-pointer"
            >
                {{ $settings->hero_cta_text ?? 'Free Trial Pass' }}
            </button>
        </div>

        {{-- Mobile Hamburger Button --}}
        <div class="flex items-center gap-3 lg:hidden">
            <button 
                type="button" 
                @click="trialModalOpen = true"
                class="px-3.5 py-1.5 rounded-full text-[11px] font-bold uppercase tracking-wider bg-[#E2F163] text-black hover:bg-[#D4E350]"
            >
                Trial
            </button>
            <button 
                type="button" 
                @click="mobileMenuOpen = !mobileMenuOpen"
                class="p-2 rounded-lg text-slate-300 hover:text-white hover:bg-slate-800/60 focus:outline-none focus:ring-2 focus:ring-[#E2F163]"
                aria-label="Toggle Navigation Menu"
            >
                <svg x-show="!mobileMenuOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                <svg x-show="mobileMenuOpen" x-cloak class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
    </div>

    {{-- Mobile Navigation Drawer --}}
    <div 
        x-show="mobileMenuOpen" 
        x-cloak 
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 -translate-y-2"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-2"
        class="lg:hidden bg-[#0D0F12] border-b border-slate-800 px-6 py-6 space-y-4"
    >
        <nav class="flex flex-col space-y-3">
            <a href="{{ route('home') }}" @click="mobileMenuOpen = false" class="text-sm font-semibold uppercase tracking-wider {{ request()->routeIs('home') ? 'text-[#E2F163]' : 'text-slate-300' }}">Home</a>
            <a href="{{ route('about') }}" @click="mobileMenuOpen = false" class="text-sm font-semibold uppercase tracking-wider {{ request()->routeIs('about') ? 'text-[#E2F163]' : 'text-slate-300' }}">About</a>
            <a href="{{ route('programs.index') }}" @click="mobileMenuOpen = false" class="text-sm font-semibold uppercase tracking-wider {{ request()->routeIs('programs.*') ? 'text-[#E2F163]' : 'text-slate-300' }}">Programs</a>
            <a href="{{ route('membership') }}" @click="mobileMenuOpen = false" class="text-sm font-semibold uppercase tracking-wider {{ request()->routeIs('membership') ? 'text-[#E2F163]' : 'text-slate-300' }}">Membership</a>
            <a href="{{ route('trainers') }}" @click="mobileMenuOpen = false" class="text-sm font-semibold uppercase tracking-wider {{ request()->routeIs('trainers') ? 'text-[#E2F163]' : 'text-slate-300' }}">Trainers</a>
            <a href="{{ route('gallery') }}" @click="mobileMenuOpen = false" class="text-sm font-semibold uppercase tracking-wider {{ request()->routeIs('gallery') ? 'text-[#E2F163]' : 'text-slate-300' }}">Gallery</a>
            @if ($settings->show_class_schedule)
                <a href="{{ route('class-schedule') }}" @click="mobileMenuOpen = false" class="text-sm font-semibold uppercase tracking-wider {{ request()->routeIs('class-schedule') ? 'text-[#E2F163]' : 'text-slate-300' }}">Schedule</a>
            @endif
            <a href="{{ route('contact') }}" @click="mobileMenuOpen = false" class="text-sm font-semibold uppercase tracking-wider {{ request()->routeIs('contact') ? 'text-[#E2F163]' : 'text-slate-300' }}">Contact</a>
        </nav>
        <div class="pt-4 border-t border-slate-800/80 flex flex-col gap-3">
            @if (!empty($cleanPhone))
                <a href="tel:{{ $cleanPhone }}" class="flex items-center gap-2 text-sm text-slate-300 font-medium">
                    <svg class="w-4 h-4 text-[#E2F163]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                    <span>{{ $settings->phone }}</span>
                </a>
            @endif
            <button 
                type="button" 
                @click="mobileMenuOpen = false; trialModalOpen = true"
                class="w-full py-3 rounded-xl text-center text-xs font-bold uppercase tracking-wider bg-[#E2F163] text-black"
            >
                {{ $settings->hero_cta_text ?? 'Request Free Trial' }}
            </button>
        </div>
    </div>
</header>
