@extends('layouts.website')

@section('content')
    <div class="py-12 sm:py-20 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto">
        {{-- Breadcrumb Navigation --}}
        <nav class="flex items-center gap-2 text-xs text-slate-500 mb-8" aria-label="Breadcrumb">
            <a href="{{ route('home') }}" class="hover:text-slate-300">Home</a>
            <span>/</span>
            <a href="{{ route('programs.index') }}" class="hover:text-slate-300">Programs</a>
            <span>/</span>
            <span class="text-white font-medium">{{ $program->title }}</span>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-12 lg:gap-16">
            {{-- Main Content Column --}}
            <div class="lg:col-span-2 space-y-8">
                @if ($program->image)
                    <div class="relative h-64 sm:h-80 w-full rounded-3xl overflow-hidden bg-slate-900 border border-slate-800">
                        <img 
                            src="{{ asset(ltrim($program->image, '/')) }}" 
                            alt="{{ $program->title }}" 
                            class="w-full h-full object-cover"
                            loading="eager"
                        >
                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent"></div>
                    </div>
                @endif

                <div>
                    <div class="flex items-center gap-3 mb-3">
                        <span class="px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-slate-800 text-[#E2F163] border border-slate-700">
                            {{ $program->intensity_level }}
                        </span>
                        <span class="text-xs font-semibold text-slate-400">
                            Duration: {{ $program->duration }}
                        </span>
                    </div>
                    <h1 class="text-3xl sm:text-5xl font-black uppercase tracking-tight text-white font-display">
                        {{ $program->title }}
                    </h1>
                    <p class="mt-4 text-base text-slate-300 leading-relaxed font-medium">
                        {{ $program->summary }}
                    </p>
                </div>

                <div class="p-6 rounded-2xl bg-[#12151B] border border-slate-800 space-y-4">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-white">Program Overview</h3>
                    <p class="text-xs sm:text-sm text-slate-400 leading-relaxed">
                        {{ $program->description }}
                    </p>
                </div>

                <div>
                    <h3 class="text-sm font-bold uppercase tracking-wider text-white mb-4">Core Benefits & Outcomes</h3>
                    @if (!empty($program->benefits))
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            @foreach ($program->benefits as $benefit)
                                <div class="flex items-start gap-3 p-4 rounded-xl bg-slate-900 border border-slate-800">
                                    <svg class="w-5 h-5 text-[#E2F163] shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                    <span class="text-xs text-slate-200 font-medium">{{ is_array($benefit) ? ($benefit['benefit'] ?? '') : $benefit }}</span>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div class="pt-6 border-t border-slate-800">
                    <h3 class="text-sm font-bold uppercase tracking-wider text-white mb-2">Ideal Athlete Profile</h3>
                    <p class="text-xs text-slate-400 leading-relaxed">
                        {{ $program->target_audience }}
                    </p>
                </div>
            </div>

            {{-- Sidebar Column: Trial Action & Specs --}}
            <div class="space-y-6">
                <div class="rounded-3xl bg-[#12151B] border border-slate-700/80 p-6 sm:p-8 space-y-6">
                    <div class="border-b border-slate-800 pb-4">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block mb-1">Session Format</span>
                        <span class="text-sm font-bold text-white">{{ $program->session_format }}</span>
                    </div>
                    <div class="border-b border-slate-800 pb-4">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block mb-1">Standard Duration</span>
                        <span class="text-sm font-bold text-white">{{ $program->duration }}</span>
                    </div>
                    <div class="border-b border-slate-800 pb-4">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block mb-1">Intensity Level</span>
                        <span class="text-sm font-bold text-[#E2F163]">{{ $program->intensity_level }}</span>
                    </div>

                    <div class="pt-2">
                        <button 
                            type="button" 
                            @click="trialModalOpen = true"
                            class="w-full py-4 px-6 rounded-xl font-bold uppercase tracking-wider text-xs bg-[#E2F163] text-black hover:bg-[#D4E350] active:scale-95 transition-all text-center cursor-pointer shadow-lg shadow-[#E2F163]/10"
                        >
                            Request Trial For This Program
                        </button>
                        <p class="text-[10px] text-slate-500 text-center mt-2">
                            No payment required. Trial pass includes coach briefing.
                        </p>
                    </div>
                </div>

                {{-- Other Programs Widget --}}
                @if ($otherPrograms->isNotEmpty())
                    <div class="rounded-3xl bg-slate-900/60 border border-slate-800/80 p-6">
                        <h4 class="text-xs font-bold uppercase tracking-wider text-white mb-4">Other Programs</h4>
                        <div class="space-y-3">
                            @foreach ($otherPrograms as $other)
                                <a href="{{ route('programs.show', $other->slug) }}" class="block p-3 rounded-xl bg-slate-900 border border-slate-800 hover:border-[#E2F163]/40 transition-colors">
                                    <h5 class="text-xs font-bold text-white uppercase">{{ $other->title }}</h5>
                                    <span class="text-[10px] text-slate-400 block mt-0.5">{{ $other->duration }} &bull; {{ $other->session_format }}</span>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
