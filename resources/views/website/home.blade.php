@extends('layouts.website')

@section('content')
    {{-- 1. Hero Section --}}
    <section class="relative min-h-[90vh] flex items-center justify-center pt-12 pb-20 px-4 sm:px-6 lg:px-8 overflow-hidden bg-[#090B0E]">
        {{-- Atmospheric background HD image & gradient overlay --}}
        <div class="absolute inset-0 z-0">
            <img 
                src="{{ asset('images/hero/hero-bg.jpg') }}" 
                alt="GymFlow Strength & Conditioning Facility Floor" 
                class="w-full h-full object-cover opacity-20 filter brightness-75 contrast-125"
                loading="eager"
                fetchpriority="high"
            >
            <div class="absolute inset-0 bg-gradient-to-b from-[#090B0E]/90 via-[#0D1016]/80 to-[#090B0E]"></div>
            <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top,_var(--tw-gradient-stops))] from-[#E2F163]/10 via-transparent to-transparent pointer-events-none"></div>
        </div>

        <div class="max-w-5xl mx-auto text-center relative z-10">
            <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full text-xs font-bold uppercase tracking-[0.2em] bg-[#E2F163]/10 text-[#E2F163] border border-[#E2F163]/20 mb-6 animate-fadeIn">
                <span class="w-2 h-2 rounded-full bg-[#E2F163] animate-pulse"></span>
                Udaipur’s Premier Strength Facility
            </span>

            <h1 class="text-4xl sm:text-6xl lg:text-7xl font-black uppercase tracking-tight text-white font-display leading-[0.95] max-w-4xl mx-auto animate-hero-title">
                {{ $settings->hero_title }}
            </h1>

            <p class="mt-6 text-base sm:text-lg lg:text-xl text-slate-300 max-w-2xl mx-auto leading-relaxed font-normal animate-hero-sub">
                {{ $settings->hero_subtitle }}
            </p>

            <div class="mt-10 flex flex-col sm:flex-row items-center justify-center gap-4 animate-hero-cta">
                <button 
                    type="button" 
                    @click="trialModalOpen = true"
                    class="w-full sm:w-auto px-8 py-4 rounded-xl text-xs sm:text-sm font-bold uppercase tracking-wider bg-[#E2F163] text-black hover:bg-[#D4E350] hover:-translate-y-0.5 active:translate-y-0 transition-all shadow-xl shadow-[#E2F163]/15 animate-cta-glow cursor-pointer"
                >
                    {{ $settings->hero_cta_text ?? 'Request a Free Trial Pass' }}
                </button>
                <a 
                    href="{{ route('programs.index') }}" 
                    class="w-full sm:w-auto px-8 py-4 rounded-xl text-xs sm:text-sm font-bold uppercase tracking-wider bg-slate-900 border border-slate-700 hover:border-slate-500 hover:-translate-y-0.5 active:translate-y-0 text-white transition-all text-center"
                >
                    Explore Programs
                </a>
            </div>

            {{-- Trust & Verified Facts Bar --}}
            <div class="mt-16 pt-10 border-t border-slate-800/80 grid grid-cols-2 md:grid-cols-4 gap-6 text-center">
                <div>
                    <span class="block text-2xl sm:text-3xl font-black text-white font-display">4</span>
                    <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 mt-1 block">Olympic Platforms</span>
                </div>
                <div>
                    <span class="block text-2xl sm:text-3xl font-black text-white font-display">30m</span>
                    <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 mt-1 block">Sprint & Sled Turf</span>
                </div>
                <div>
                    <span class="block text-2xl sm:text-3xl font-black text-white font-display">60kg</span>
                    <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 mt-1 block">Calibrated Dumbbells</span>
                </div>
                <div>
                    <span class="block text-2xl sm:text-3xl font-black text-[#E2F163] font-display">4°C</span>
                    <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 mt-1 block">Cold Plunge & Sauna</span>
                </div>
            </div>
        </div>
    </section>

    {{-- 2. Gym Story & Ethos --}}
    <section class="py-20 sm:py-28 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-16 items-center">
            <div class="reveal">
                <x-website.section-heading 
                    badge="The Philosophy"
                    title="Built For Real Lifting. Stripped Of Distractions."
                    :centered="false"
                />
                <p class="text-sm sm:text-base text-slate-300 leading-relaxed mb-6">
                    {{ $settings->story }}
                </p>
                <div class="space-y-4 mb-8">
                    <div class="flex items-start gap-4">
                        <div class="w-8 h-8 rounded-lg bg-[#E2F163]/10 border border-[#E2F163]/20 flex items-center justify-center text-[#E2F163] shrink-0 font-bold">1</div>
                        <div>
                            <h4 class="text-sm font-bold uppercase tracking-wide text-white">Barbell Mechanics First</h4>
                            <p class="text-xs text-slate-400 mt-1">Mastery of the squat, hinge, push, and pull under progressive, verified load.</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-4">
                        <div class="w-8 h-8 rounded-lg bg-[#E2F163]/10 border border-[#E2F163]/20 flex items-center justify-center text-[#E2F163] shrink-0 font-bold">2</div>
                        <div>
                            <h4 class="text-sm font-bold uppercase tracking-wide text-white">Direct Coach Oversight</h4>
                            <p class="text-xs text-slate-400 mt-1">Our certified coaches correct biomechanical deficits before adding weight to the bar.</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-4">
                        <div class="w-8 h-8 rounded-lg bg-[#E2F163]/10 border border-[#E2F163]/20 flex items-center justify-center text-[#E2F163] shrink-0 font-bold">3</div>
                        <div>
                            <h4 class="text-sm font-bold uppercase tracking-wide text-white">Contrast Recovery Included</h4>
                            <p class="text-xs text-slate-400 mt-1">Sauna heat shock proteins and cold immersion vasoconstriction for accelerated tissue recovery.</p>
                        </div>
                    </div>
                </div>
                <a href="{{ route('about') }}" class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-[#E2F163] hover:underline">
                    <span>Learn More About Our Club Standards</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </a>
            </div>

            <div class="relative rounded-3xl overflow-hidden bg-slate-900 border border-slate-800 p-8 flex flex-col justify-between min-h-[420px] group reveal delay-100">
                <img 
                    src="{{ asset('images/about/chalk-hands.jpg') }}" 
                    alt="Barbell Chalk Hands" 
                    class="absolute inset-0 w-full h-full object-cover opacity-20 filter contrast-125 group-hover:scale-105 transition-transform duration-700 pointer-events-none"
                    loading="lazy"
                >
                <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/80 to-transparent pointer-events-none"></div>
                <div class="space-y-4 relative z-10">
                    <span class="px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-widest bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">
                        Facility Guarantee
                    </span>
                    <h3 class="text-2xl sm:text-3xl font-black uppercase tracking-tight text-white font-display">
                        Zero Waiting for Racks. Calibrated Steel.
                    </h3>
                    <p class="text-xs text-slate-400 leading-relaxed">
                        We deliberately limit our peak floor membership so lifters never have to compromise their training splits waiting for power racks or dumbbells.
                    </p>
                </div>
                <div class="pt-8 border-t border-slate-800 relative z-10">
                    <div class="grid grid-cols-2 gap-4 text-xs">
                        <div>
                            <span class="block text-slate-500 uppercase tracking-wider font-bold text-[10px]">Location</span>
                            <span class="text-white font-semibold">Sukhadia Circle, Udaipur</span>
                        </div>
                        <div>
                            <span class="block text-slate-500 uppercase tracking-wider font-bold text-[10px]">Coaching Staff</span>
                            <span class="text-white font-semibold">CSCS & ACE Certified</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 3. Facilities Grid --}}
    @if ($facilities->isNotEmpty())
        <section class="py-20 bg-[#06080A] border-y border-slate-800/80 px-4 sm:px-6 lg:px-8">
            <div class="max-w-7xl mx-auto">
                <x-website.section-heading 
                    badge="The Space"
                    title="Purpose-Built Training Zones"
                    subtitle="Engineered with heavy rubber flooring, acoustic dampening, and competition-calibrated equipment."
                />

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 sm:gap-8 reveal">
                    @foreach ($facilities as $facility)
                        <x-website.facility-card :facility="$facility" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- 4. Programs Preview --}}
    @if ($programs->isNotEmpty())
        <section class="py-20 sm:py-28 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto">
            <x-website.section-heading 
                badge="Curriculum"
                title="Structured Training Programs"
                subtitle="Progressive overload schemes tailored for power, hypertrophy, athletic stamina, and personalized milestones."
            />

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 sm:gap-8 reveal">
                @foreach ($programs as $prog)
                    <x-website.program-card :program="$prog" />
                @endforeach
            </div>

            <div class="mt-12 text-center">
                <a href="{{ route('programs.index') }}" class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-wider px-6 py-3.5 rounded-xl bg-slate-900 border border-slate-700 hover:border-[#E2F163] text-white transition-all">
                    <span>View All Training Programs & Details</span>
                    <svg class="w-4 h-4 text-[#E2F163]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </a>
            </div>
        </section>
    @endif

    {{-- 5. Membership Plans Preview --}}
    @if ($settings->show_pricing && $plans->isNotEmpty())
        <section class="py-20 bg-[#06080A] border-y border-slate-800/80 px-4 sm:px-6 lg:px-8">
            <div class="max-w-7xl mx-auto">
                <x-website.section-heading 
                    badge="Membership"
                    title="Transparent Pricing. No Locked Contracts."
                    subtitle="Choose the commitment level that matches your training goals. Cancel or freeze whenever your schedule demands."
                />

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8 reveal">
                    @foreach ($plans->take(3) as $plan)
                        <x-website.pricing-card :plan="$plan" />
                    @endforeach
                </div>

                <div class="mt-12 text-center">
                    <a href="{{ route('membership') }}" class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-[#E2F163] hover:underline">
                        <span>See All Membership Details, Inclusions & FAQs</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </a>
                </div>
            </div>
        </section>
    @endif

    {{-- 6. Trainers Preview --}}
    @if ($trainers->isNotEmpty())
        <section class="py-20 sm:py-28 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto">
            <x-website.section-heading 
                badge="Coaching Staff"
                title="Coaches Who Walk The Walk"
                subtitle="Certified strength professionals with accredited certifications, competitive lifting experience, and zero internet fluff."
            />

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 reveal">
                @foreach ($trainers as $trainer)
                    <x-website.trainer-card :trainer="$trainer" />
                @endforeach
            </div>
        </section>
    @endif

    {{-- 7. Testimonials (Genuine & approved) --}}
    @if ($settings->show_testimonials && $testimonials->isNotEmpty())
        <section class="py-20 bg-[#06080A] border-t border-slate-800/80 px-4 sm:px-6 lg:px-8">
            <div class="max-w-7xl mx-auto">
                <x-website.section-heading 
                    badge="Verified Feedback"
                    title="Real Member Experiences"
                    subtitle="Direct reviews from dedicated athletes and lifters training daily on our platforms."
                />

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8 reveal">
                    @foreach ($testimonials as $testimonial)
                        <div class="rounded-3xl bg-[#12151B] border border-slate-800/80 p-8 flex flex-col justify-between">
                            <div>
                                <div class="flex items-center gap-1 text-[#E2F163] mb-4">
                                    @for ($i = 0; $i < $testimonial->rating; $i++)
                                        <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                    @endfor
                                </div>
                                <p class="text-xs sm:text-sm text-slate-300 leading-relaxed italic mb-6">
                                    "{{ $testimonial->quote }}"
                                </p>
                            </div>
                            <div class="pt-4 border-t border-slate-800">
                                <h4 class="text-xs font-bold uppercase tracking-wider text-white">
                                    {{ $testimonial->author_name }}
                                </h4>
                                <span class="text-[10px] text-slate-500 block mt-0.5">
                                    {{ $testimonial->author_title }}
                                </span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- 8. Final CTA Section --}}
    <section class="py-20 sm:py-28 px-4 sm:px-6 lg:px-8 max-w-5xl mx-auto text-center">
        <div class="rounded-3xl bg-gradient-to-b from-[#12151B] to-[#0A0D11] border border-slate-700/80 p-8 sm:p-14 relative overflow-hidden reveal">
            <span class="inline-block px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-widest bg-[#E2F163]/10 text-[#E2F163] border border-[#E2F163]/20 mb-4">
                Begin Your Progression
            </span>
            <h2 class="text-3xl sm:text-5xl font-black uppercase tracking-tight text-white font-display mb-4">
                Experience Udaipur’s Premier Barbell Club.
            </h2>
            <p class="text-xs sm:text-sm text-slate-400 max-w-xl mx-auto leading-relaxed mb-8">
                Claim your complimentary guest trial pass. Meet our coaches, test our calibrated equipment, and decide if GymFlow is where you belong.
            </p>
            <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                <button 
                    type="button" 
                    @click="trialModalOpen = true"
                    class="w-full sm:w-auto px-8 py-4 rounded-xl text-xs sm:text-sm font-bold uppercase tracking-wider bg-[#E2F163] text-black hover:bg-[#D4E350] active:scale-95 transition-all shadow-xl shadow-[#E2F163]/15 cursor-pointer"
                >
                    Request Your Free Trial
                </button>
                <a 
                    href="{{ route('contact') }}" 
                    class="w-full sm:w-auto px-8 py-4 rounded-xl text-xs sm:text-sm font-bold uppercase tracking-wider bg-slate-800 hover:bg-slate-700 text-white transition-colors text-center"
                >
                    Location & Hours
                </a>
            </div>
        </div>
    </section>
@endsection
