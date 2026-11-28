@extends('layouts.website')

@section('content')
    <div class="py-16 sm:py-24 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto">
        {{-- Page Header --}}
        <x-website.section-heading 
            badge="About GymFlow"
            title="A Standards-Driven Athletic Club"
            subtitle="Built on the conviction that real physical transformation requires uncompromised equipment, disciplined coaching, and an authentic lifting culture."
        />

        {{-- Main Narrative Grid --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-16 items-center my-16 reveal">
            <div class="space-y-6 text-sm text-slate-300 leading-relaxed">
                <h3 class="text-2xl font-black uppercase tracking-tight text-white font-display">
                    Why We Built GymFlow in Udaipur
                </h3>
                <p>
                    Most modern commercial gyms have devolved into overcrowded spaces dominated by novelty cardio machines, flashing neon lights, and non-certified personal trainers pushing generic cookie-cutter routines.
                </p>
                <p>
                    GymFlow was created as the exact antidote. We set out to build an authentic athletic sanctuary right here at Sukhadia Circle in Udaipur—a space where competitive powerlifters, collegiate athletes, and dedicated everyday lifters could train on the world’s finest equipment without waiting in lines.
                </p>
                <p>
                    Every detail of our facility, from the 43mm solid oak platform surfaces to our calibrated 4°C cold plunge tub, has been intentionally engineered to eliminate friction from your training progress.
                </p>
            </div>

            <div class="bg-[#12151B] border border-slate-800 rounded-3xl p-8 sm:p-10 space-y-6">
                <h4 class="text-xs font-bold uppercase tracking-widest text-[#E2F163]">Our Core Values</h4>
                <div class="space-y-5">
                    <div class="border-b border-slate-800 pb-4">
                        <span class="block text-sm font-bold uppercase tracking-wide text-white">1. Precision Calibration</span>
                        <p class="text-xs text-slate-400 mt-1">Weights must weigh what they claim. We use verified competition steel plates calibrated to +/- 10 grams.</p>
                    </div>
                    <div class="border-b border-slate-800 pb-4">
                        <span class="block text-sm font-bold uppercase tracking-wide text-white">2. Form Before Load</span>
                        <p class="text-xs text-slate-400 mt-1">We reject ego lifting. Our coaches continuously audit barbell mechanics to preserve spinal integrity and joint longevity.</p>
                    </div>
                    <div>
                        <span class="block text-sm font-bold uppercase tracking-wide text-white">3. Complete Recovery</span>
                        <p class="text-xs text-slate-400 mt-1">Stimulus is nothing without recovery. We provide Finnish dry sauna heat and cold plunge immersion as standard components of our training philosophy.</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Visual Standards Showcase --}}
        <div class="my-16 grid grid-cols-1 md:grid-cols-2 gap-6 reveal">
            <div class="relative h-72 sm:h-96 rounded-3xl overflow-hidden bg-slate-900 border border-slate-800 group">
                <img 
                    src="{{ asset('images/about/gym-interior.jpg') }}" 
                    alt="GymFlow Facility Floor" 
                    class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700"
                    loading="lazy"
                >
                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>
                <div class="absolute bottom-6 left-6 right-6">
                    <span class="text-[10px] font-bold uppercase tracking-widest text-[#E2F163] block mb-1">Facility Standard</span>
                    <h4 class="text-lg font-black uppercase text-white font-display">Engineered Platforms & Precision Racks</h4>
                </div>
            </div>
            <div class="relative h-72 sm:h-96 rounded-3xl overflow-hidden bg-slate-900 border border-slate-800 group">
                <img 
                    src="{{ asset('images/about/chalk-hands.jpg') }}" 
                    alt="Barbell Chalk Hands" 
                    class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700"
                    loading="lazy"
                >
                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>
                <div class="absolute bottom-6 left-6 right-6">
                    <span class="text-[10px] font-bold uppercase tracking-widest text-[#E2F163] block mb-1">Culture Standard</span>
                    <h4 class="text-lg font-black uppercase text-white font-display">Uncompromised Discipline & Biomechanics</h4>
                </div>
            </div>
        </div>

        {{-- Facilities Breakdown --}}
        @if ($facilities->isNotEmpty())
            <div class="my-20">
                <x-website.section-heading 
                    badge="The Infrastructure"
                    title="Engineered Equipment & Zones"
                    subtitle="Explore the calibrated spaces that make GymFlow the highest-standard training ground in Rajasthan."
                />

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 sm:gap-8">
                    @foreach ($facilities as $facility)
                        <x-website.facility-card :facility="$facility" />
                    @endforeach
                </div>
            </div>
        @endif

        {{-- Coaches Callout --}}
        <div class="my-20 rounded-3xl bg-[#12151B] border border-slate-800 p-8 sm:p-14 text-center max-w-4xl mx-auto reveal">
            <span class="inline-block px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-widest bg-[#E2F163]/10 text-[#E2F163] border border-[#E2F163]/20 mb-4">
                Verified Credentials
            </span>
            <h3 class="text-2xl sm:text-4xl font-black uppercase tracking-tight text-white font-display mb-4">
                Coached by Accredited Strength Specialists
            </h3>
            <p class="text-xs sm:text-sm text-slate-400 max-w-xl mx-auto leading-relaxed mb-8">
                Our coaching staff holds NSCA-CSCS, ACE, and USAW credentials with verified collegiate and competitive experience.
            </p>
            <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                <a href="{{ route('trainers') }}" class="w-full sm:w-auto px-8 py-4 rounded-xl text-xs font-bold uppercase tracking-wider bg-slate-800 hover:bg-slate-700 text-white transition-colors">
                    Meet Our Coaches
                </a>
                <button 
                    type="button" 
                    @click="trialModalOpen = true"
                    class="w-full sm:w-auto px-8 py-4 rounded-xl text-xs font-bold uppercase tracking-wider bg-[#E2F163] text-black hover:bg-[#D4E350] transition-colors cursor-pointer"
                >
                    Claim a Free Trial Pass
                </button>
            </div>
        </div>
    </div>
@endsection
