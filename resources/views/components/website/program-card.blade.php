@props(['program'])

<div class="group relative rounded-3xl bg-[#12151B] border border-slate-800/80 overflow-hidden hover:border-[#E2F163]/50 transition-all duration-300 flex flex-col justify-between hover:shadow-2xl hover:shadow-[#E2F163]/5 hover:-translate-y-1">
    <div>
        @if ($program->image)
            <div class="relative h-48 w-full overflow-hidden bg-slate-900">
                <img 
                    src="{{ asset(ltrim($program->image, '/')) }}" 
                    alt="{{ $program->title }}" 
                    class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                    loading="lazy"
                >
                <div class="absolute inset-0 bg-gradient-to-t from-[#12151B] via-[#12151B]/30 to-transparent"></div>
                <div class="absolute top-4 left-4 right-4 flex items-center justify-between gap-4 z-10">
                    <span class="inline-block px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-slate-950/80 text-slate-200 border border-slate-700 backdrop-blur-sm">
                        {{ $program->intensity_level }}
                    </span>
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold text-[#E2F163] bg-black/80 border border-[#E2F163]/30 backdrop-blur-sm">
                        {{ $program->duration }}
                    </span>
                </div>
            </div>
        @endif

        <div class="p-8 pb-0">
            @if (!$program->image)
                <div class="flex items-center justify-between gap-4 mb-4">
                    <span class="inline-block px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-slate-800 text-slate-300 border border-slate-700">
                        {{ $program->intensity_level }}
                    </span>
                    <span class="text-xs font-semibold text-[#E2F163]">
                        {{ $program->duration }}
                    </span>
                </div>
            @endif

            <h3 class="text-xl sm:text-2xl font-black uppercase tracking-tight text-white font-display group-hover:text-[#E2F163] transition-colors mb-3">
                {{ $program->title }}
            </h3>

            <p class="text-xs text-slate-400 leading-relaxed mb-6">
                {{ $program->summary }}
            </p>

            <div class="mb-6 pt-4 border-t border-slate-800/80">
                <span class="block text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-1">Target Audience</span>
                <p class="text-xs text-slate-300 leading-normal">{{ $program->target_audience }}</p>
            </div>

            @if (!empty($program->benefits))
                <div class="space-y-2 mb-6">
                    @foreach (array_slice($program->benefits, 0, 3) as $benefit)
                        <div class="flex items-start gap-2.5 text-xs text-slate-300">
                            <svg class="w-4 h-4 text-[#E2F163] shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            <span>{{ is_array($benefit) ? ($benefit['benefit'] ?? '') : $benefit }}</span>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <div class="p-8 pt-6">
        <div class="pt-6 border-t border-slate-800/80 flex items-center justify-between gap-4">
            <span class="text-[11px] text-slate-400 font-medium">
                Format: <strong class="text-slate-200">{{ $program->session_format }}</strong>
            </span>
            <a 
                href="{{ route('programs.show', $program->slug) }}" 
                class="inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-[#E2F163] hover:text-white transition-colors"
            >
                <span>Details</span>
                <svg class="w-4 h-4 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </a>
        </div>
    </div>
</div>
