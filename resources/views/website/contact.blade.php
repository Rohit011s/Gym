@extends('layouts.website')

@section('content')
    <div class="py-16 sm:py-24 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto">
        <x-website.section-heading 
            badge="Direct Inquiries"
            title="Visit The Club or Get In Touch"
            subtitle="Whether you have questions regarding memberships, training schedules, or directions to Sukhadia Circle, we are at your service."
        />

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 my-12 reveal">
            {{-- Left Column: Contact Details & Hours --}}
            <div class="lg:col-span-5 space-y-8">
                <div class="rounded-3xl bg-[#12151B] border border-slate-800 p-8 space-y-6">
                    <div>
                        <span class="block text-[11px] font-bold uppercase tracking-wider text-[#E2F163] mb-1">Physical Location</span>
                        <h4 class="text-lg font-bold text-white">{{ $settings->business_name }}</h4>
                        <p class="text-xs text-slate-300 mt-1 leading-relaxed">{{ $settings->address }}</p>
                        @if (!empty($settings->location_url))
                            <a href="{{ $settings->location_url }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 text-xs text-[#E2F163] hover:underline font-semibold mt-3">
                                <span>Open Google Maps Directions</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                            </a>
                        @endif
                    </div>

                    <div class="pt-6 border-t border-slate-800">
                        <span class="block text-[11px] font-bold uppercase tracking-wider text-[#E2F163] mb-1">Direct Calling & WhatsApp</span>
                        <div class="space-y-1.5 text-xs text-slate-300">
                            <p>Phone: <a href="tel:{{ preg_replace('/[^0-9\+]/', '', $settings->phone) }}" class="text-white hover:text-[#E2F163] font-bold">{{ $settings->phone }}</a></p>
                            <p>WhatsApp: <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $settings->whatsapp) }}" target="_blank" rel="noopener noreferrer" class="text-white hover:text-[#E2F163] font-bold">{{ $settings->whatsapp }}</a></p>
                            <p>Email: <a href="mailto:{{ $settings->email }}" class="text-white hover:text-[#E2F163]">{{ $settings->email }}</a></p>
                        </div>
                    </div>

                    <div class="pt-6 border-t border-slate-800">
                        <span class="block text-[11px] font-bold uppercase tracking-wider text-[#E2F163] mb-3">Facility Hours</span>
                        <div class="space-y-2 text-xs">
                            <div class="flex justify-between text-slate-300">
                                <span>Mon – Fri:</span>
                                <span class="font-bold text-white">{{ $settings->hours['monday_friday'] ?? '05:30 AM - 10:30 PM' }}</span>
                            </div>
                            <div class="flex justify-between text-slate-300">
                                <span>Saturday:</span>
                                <span class="font-bold text-white">{{ $settings->hours['saturday'] ?? '06:00 AM - 09:30 PM' }}</span>
                            </div>
                            <div class="flex justify-between text-slate-300">
                                <span>Sunday:</span>
                                <span class="font-bold text-white">{{ $settings->hours['sunday'] ?? '07:00 AM - 02:00 PM' }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Map Placeholder / Card --}}
                <div class="rounded-3xl bg-slate-900 border border-slate-800 p-6 text-center space-y-3">
                    <div class="w-10 h-10 rounded-full bg-[#E2F163]/10 text-[#E2F163] mx-auto flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                    <h5 class="text-xs font-bold uppercase text-white">Sukhadia Circle Hub</h5>
                    <p class="text-[11px] text-slate-400">Centrally located with designated basement athlete parking.</p>
                </div>
            </div>

            {{-- Right Column: Embedded Livewire Contact Form --}}
            <div class="lg:col-span-7">
                <div class="rounded-3xl bg-[#12151B] border border-slate-800 p-8 sm:p-12">
                    <h3 class="text-xl sm:text-2xl font-black uppercase tracking-tight text-white font-display mb-2">
                        Send An Enquiry
                    </h3>
                    <p class="text-xs text-slate-400 mb-8">
                        Our membership desk responds during operating hours. Leave your details below and we will get back to you promptly.
                    </p>

                    <livewire:contact-form />
                </div>
            </div>
        </div>
    </div>
@endsection
