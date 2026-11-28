@extends('layouts.website')

@section('content')
    <div class="py-16 sm:py-24 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto">
        <x-website.section-heading 
            badge="Instruction Staff"
            title="Coaches with Proven Track Records"
            subtitle="Our trainers hold accredited national certifications, competitive lifting experience, and extensive knowledge in biomechanics and programming."
        />

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 my-16 reveal">
            @forelse ($trainers as $trainer)
                <x-website.trainer-card :trainer="$trainer" />
            @empty
                <div class="col-span-3 text-center py-16 text-slate-500">
                    Coach profiles are being updated.
                </div>
            @endforelse
        </div>

        {{-- Verification disclaimer --}}
        <div class="rounded-2xl bg-slate-900/60 border border-slate-800 p-6 text-center max-w-2xl mx-auto reveal">
            <p class="text-xs text-slate-400">
                <strong class="text-slate-300">Our Credential Policy:</strong> We never fabricate coach certifications, competition records, or client before/after claims. All coach credentials listed above are verified and on file at our front desk.
            </p>
        </div>
    </div>
@endsection
