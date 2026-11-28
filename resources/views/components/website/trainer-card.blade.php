@props(['trainer'])

<div class="rounded-3xl bg-[#12151B] border border-slate-800/80 p-8 flex flex-col justify-between hover:-translate-y-1.5 hover:border-[#E2F163]/50 hover:shadow-2xl hover:shadow-[#E2F163]/5 transition-all duration-300">
    <div>
        {{-- Profile Header --}}
        <div class="flex items-start justify-between gap-4 mb-5">
            <div>
                <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-[#E2F163]/10 text-[#E2F163] border border-[#E2F163]/20 mb-2">
                    {{ $trainer->experience_years }}+ Years Experience
                </span>
                <h3 class="text-xl sm:text-2xl font-black uppercase tracking-tight text-white font-display">
                    {{ $trainer->name }}
                </h3>
                <p class="text-xs font-semibold text-slate-400 mt-0.5">
                    {{ $trainer->job_title }}
                </p>
            </div>
            @if ($trainer->image)
                <img 
                    src="{{ asset(ltrim($trainer->image, '/')) }}" 
                    alt="{{ $trainer->name }} — {{ $trainer->job_title }}" 
                    class="w-16 h-16 rounded-2xl object-cover border-2 border-[#E2F163]/30 shrink-0 shadow-lg"
                    loading="lazy"
                >
            @else
                <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-slate-800 to-slate-900 border border-slate-700 flex items-center justify-center text-slate-300 font-black text-xl shrink-0">
                    {{ substr($trainer->name, 0, 1) }}
                </div>
            @endif
        </div>

        <p class="text-xs text-slate-400 leading-relaxed mb-6">
            {{ $trainer->bio }}
        </p>

        {{-- Verified Credentials / Certifications --}}
        @if (!empty($trainer->credentials))
            <div class="mb-5">
                <span class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-2">Verified Certifications</span>
                <div class="flex flex-wrap gap-1.5">
                    @foreach ($trainer->credentials as $cred)
                        <span class="px-2.5 py-1 rounded-md text-[11px] font-semibold bg-slate-900 text-slate-300 border border-slate-800">
                            {{ is_array($cred) ? ($cred['credential'] ?? '') : $cred }}
                        </span>
                    @endforeach
                </div>
            </div>
        @endif

        {{-- Specializations --}}
        @if (!empty($trainer->specializations))
            <div class="mb-6">
                <span class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-2">Specializations</span>
                <div class="flex flex-wrap gap-1.5">
                    @foreach ($trainer->specializations as $spec)
                        <span class="px-2.5 py-1 rounded-md text-[10px] font-medium bg-slate-800/60 text-slate-300 border border-slate-700/60">
                            {{ is_array($spec) ? ($spec['specialization'] ?? '') : $spec }}
                        </span>
                    @endforeach
                </div>
            </div>
        @endif
    </div>

    <div class="pt-6 border-t border-slate-800/80">
        <button 
            type="button" 
            @click="trialModalOpen = true"
            class="w-full py-3 px-4 rounded-xl text-xs font-bold uppercase tracking-wider bg-slate-800 hover:bg-[#E2F163] text-slate-200 hover:text-black transition-colors text-center cursor-pointer"
        >
            Book Consultation with {{ explode(' ', $trainer->name)[0] }}
        </button>
    </div>
</div>
