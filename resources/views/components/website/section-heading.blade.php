@props([
    'badge' => null,
    'title' => '',
    'subtitle' => null,
    'centered' => true,
])

<div class="{{ $centered ? 'text-center max-w-3xl mx-auto' : 'max-w-2xl' }} mb-12 sm:mb-16 reveal">
    @if ($badge)
        <span class="inline-block px-3 py-1 rounded-full text-[11px] font-bold uppercase tracking-widest bg-[#E2F163]/10 text-[#E2F163] border border-[#E2F163]/20 mb-3">
            {{ $badge }}
        </span>
    @endif
    <h2 class="text-3xl sm:text-4xl lg:text-5xl font-black uppercase tracking-tight text-white font-display leading-[1.05]">
        {{ $title }}
    </h2>
    @if ($subtitle)
        <p class="mt-4 text-sm sm:text-base text-slate-400 leading-relaxed">
            {{ $subtitle }}
        </p>
    @endif
</div>
