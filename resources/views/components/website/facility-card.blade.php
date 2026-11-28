@props(['facility'])

<div class="rounded-3xl bg-[#12151B] border border-slate-800/80 overflow-hidden flex flex-col justify-between hover:-translate-y-1.5 hover:border-[#E2F163]/50 hover:shadow-2xl hover:shadow-[#E2F163]/5 transition-all duration-300 group">
    <div>
        @if ($facility->image)
            <div class="relative h-44 w-full overflow-hidden bg-slate-900">
                <img 
                    src="{{ asset(ltrim($facility->image, '/')) }}" 
                    alt="{{ $facility->title }}" 
                    class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                    loading="lazy"
                >
                <div class="absolute inset-0 bg-gradient-to-t from-[#12151B] via-transparent to-transparent"></div>
            </div>
        @endif

        <div class="p-8 pb-0">
            @if (!$facility->image)
                <div class="w-12 h-12 rounded-2xl bg-[#E2F163]/10 border border-[#E2F163]/20 flex items-center justify-center text-[#E2F163] mb-6 group-hover:scale-110 transition-transform">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                </div>
            @endif

            <h3 class="text-xl sm:text-2xl font-black uppercase tracking-tight text-white font-display mb-3 group-hover:text-[#E2F163] transition-colors">
                {{ $facility->title }}
            </h3>

            <p class="text-xs text-slate-400 leading-relaxed mb-6">
                {{ $facility->description }}
            </p>

            @if (!empty($facility->features))
                <ul class="space-y-2 border-t border-slate-800/80 pt-4">
                    @foreach ($facility->features as $feature)
                        <li class="flex items-center gap-2.5 text-xs text-slate-300">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#E2F163]"></span>
                            <span>{{ is_array($feature) ? ($feature['feature'] ?? '') : $feature }}</span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>

    <div class="p-8 pt-6">
        <div class="mt-4 pt-4 border-t border-slate-800/80 flex items-center justify-between">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500">
                Certified Spec
            </span>
            <button 
                type="button" 
                @click="trialModalOpen = true"
                class="text-xs font-semibold text-[#E2F163] hover:underline cursor-pointer"
            >
                Tour Space &rarr;
            </button>
        </div>
    </div>
</div>
