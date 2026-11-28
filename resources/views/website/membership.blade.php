@extends('layouts.website')

@section('content')
    <div class="py-16 sm:py-24 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto">
        <x-website.section-heading 
            badge="Membership & Pricing"
            title="Transparent Investment in Strength"
            subtitle="No hidden registration charges, no aggressive multi-year lock-in contracts. Select the duration that aligns with your progression."
        />

        {{-- Pricing Cards Grid --}}
        @if ($settings->show_pricing && $plans->isNotEmpty())
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 my-16 reveal">
                @foreach ($plans as $plan)
                    <x-website.pricing-card :plan="$plan" />
                @endforeach
            </div>
        @else
            <div class="my-16 p-12 rounded-3xl bg-[#12151B] border border-slate-800 text-center max-w-2xl mx-auto">
                <h3 class="text-xl font-bold uppercase text-white mb-3">Customized Membership Consultation</h3>
                <p class="text-xs text-slate-400 leading-relaxed mb-6">
                    Our current membership quotas are strictly monitored to ensure platforms remain uncrowded. Please contact our desk or request a trial pass to explore current rates and openings.
                </p>
                <button 
                    type="button" 
                    @click="trialModalOpen = true"
                    class="px-8 py-3.5 rounded-xl text-xs font-bold uppercase tracking-wider bg-[#E2F163] text-black hover:bg-[#D4E350] transition-colors cursor-pointer"
                >
                    Request Pricing Consultation
                </button>
            </div>
        @endif

        {{-- Inclusions Comparison Checklist --}}
        <div class="my-20 rounded-3xl bg-[#12151B] border border-slate-800 p-8 sm:p-12 reveal">
            <h3 class="text-xl sm:text-2xl font-black uppercase tracking-tight text-white font-display mb-6">
                What Every GymFlow Member Receives
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-xs text-slate-300">
                <div class="flex items-start gap-3">
                    <svg class="w-5 h-5 text-[#E2F163] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    <div>
                        <strong class="text-white block font-semibold mb-0.5">Calibrated Competition Steel</strong>
                        <span>Eleiko and Rogue barbells, competition racks, and verified plates.</span>
                    </div>
                </div>
                <div class="flex items-start gap-3">
                    <svg class="w-5 h-5 text-[#E2F163] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    <div>
                        <strong class="text-white block font-semibold mb-0.5">Continuous Coach Guidance</strong>
                        <span>Coaches on the floor to advise setup and bar path, not just sell packages.</span>
                    </div>
                </div>
                <div class="flex items-start gap-3">
                    <svg class="w-5 h-5 text-[#E2F163] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    <div>
                        <strong class="text-white block font-semibold mb-0.5">Full Recovery Amenities</strong>
                        <span>Clean lockers, rain showers, and dry Finnish sauna access on qualifying plans.</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Frequently Asked Questions (Accordion) --}}
        @if ($faqs->isNotEmpty())
            <div class="my-20 max-w-3xl mx-auto" x-data="{ activeAccordion: null }">
                <x-website.section-heading 
                    badge="Clarifications"
                    title="Frequently Asked Questions"
                    subtitle="Clear answers to common questions regarding memberships, trial passes, and facility access."
                />

                <div class="space-y-4">
                    @foreach ($faqs as $index => $faq)
                        <div class="rounded-2xl bg-[#12151B] border border-slate-800 overflow-hidden">
                            <button 
                                type="button" 
                                @click="activeAccordion = (activeAccordion === {{ $index }} ? null : {{ $index }})"
                                class="w-full px-6 py-5 text-left flex items-center justify-between gap-4 focus:outline-none focus-visible:ring-1 focus-visible:ring-[#E2F163]"
                                :aria-expanded="activeAccordion === {{ $index }}"
                            >
                                <span class="text-sm font-bold text-white">{{ $faq->question }}</span>
                                <svg 
                                    class="w-5 h-5 text-[#E2F163] transform transition-transform duration-200 shrink-0" 
                                    :class="activeAccordion === {{ $index }} ? 'rotate-180' : ''"
                                    fill="none" 
                                    stroke="currentColor" 
                                    viewBox="0 0 24 24"
                                >
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </button>
                            <div 
                                x-show="activeAccordion === {{ $index }}" 
                                x-cloak 
                                x-transition:enter="transition ease-out duration-150"
                                x-transition:enter-start="opacity-0 -translate-y-1"
                                x-transition:enter-end="opacity-100 translate-y-0"
                                class="px-6 pb-6 text-xs text-slate-400 leading-relaxed border-t border-slate-800/80 pt-4"
                            >
                                {{ $faq->answer }}
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
@endsection
