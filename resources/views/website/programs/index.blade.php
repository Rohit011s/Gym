@extends('layouts.website')

@section('content')
    <div class="py-16 sm:py-24 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto">
        <x-website.section-heading 
            badge="Training Systems"
            title="Evidence-Based Programs"
            subtitle="Whether your objective is peaking raw compound strength, building dense lean muscle, or maximizing athletic work capacity, our structured systems deliver measurable progress."
        />

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 my-12 reveal">
            @forelse ($programs as $program)
                <x-website.program-card :program="$program" />
            @empty
                <div class="col-span-2 text-center py-16 text-slate-500">
                    Programs are currently being updated. Please contact the front desk for current availability.
                </div>
            @endforelse
        </div>

        {{-- Consultation Banner --}}
        <div class="mt-20 rounded-3xl bg-[#12151B] border border-slate-800 p-8 sm:p-12 text-center max-w-3xl mx-auto reveal">
            <h3 class="text-xl sm:text-2xl font-black uppercase tracking-tight text-white font-display mb-3">
                Unsure Which Program Fits Your Goals?
            </h3>
            <p class="text-xs sm:text-sm text-slate-400 max-w-lg mx-auto leading-relaxed mb-6">
                Schedule a complimentary 20-minute movement screening and goal consultation with our head coach.
            </p>
            <button 
                type="button" 
                @click="trialModalOpen = true"
                class="px-8 py-3.5 rounded-xl text-xs font-bold uppercase tracking-wider bg-[#E2F163] text-black hover:bg-[#D4E350] transition-all cursor-pointer"
            >
                Request Free Assessment
            </button>
        </div>
    </div>
@endsection
