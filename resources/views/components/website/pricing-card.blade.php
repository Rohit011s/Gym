@props(['plan'])

<div class="relative rounded-3xl bg-[#12151B] border {{ $plan->is_featured ? 'border-[#E2F163] shadow-2xl shadow-[#E2F163]/10' : 'border-slate-800/80' }} p-8 flex flex-col justify-between hover:-translate-y-1.5 hover:border-[#E2F163]/50 hover:shadow-2xl hover:shadow-[#E2F163]/5 transition-all duration-300">
    @if ($plan->is_featured)
        <div class="absolute -top-3.5 left-1/2 -translate-x-1/2 px-4 py-1 rounded-full text-[10px] font-black uppercase tracking-widest bg-[#E2F163] text-black shadow-md">
            Most Popular
        </div>
    @endif

    <div>
        <div class="flex items-center justify-between gap-4 mb-4">
            <span class="text-xs font-bold uppercase tracking-wider text-slate-400">
                {{ $plan->duration }}
            </span>
        </div>

        <h3 class="text-2xl font-black uppercase tracking-tight text-white font-display mb-4">
            {{ $plan->name }}
        </h3>

        {{-- Price or Contact for Price --}}
        <div class="mb-6 pb-6 border-b border-slate-800">
            @if ($plan->price !== null)
                <div class="flex items-baseline gap-2">
                    <span class="text-4xl sm:text-5xl font-black text-white font-display">
                        ₹{{ number_format((float) $plan->price, 0) }}
                    </span>
                    @if (!empty($plan->billing_period))
                        <span class="text-xs font-semibold text-slate-400">
                            {{ $plan->billing_period }}
                        </span>
                    @endif
                </div>
            @else
                <div class="flex items-baseline gap-2">
                    <span class="text-2xl sm:text-3xl font-black text-[#E2F163] font-display">
                        Contact for Price
                    </span>
                </div>
                <p class="text-[11px] text-slate-400 mt-1">Bespoke customized training plan</p>
            @endif
        </div>

        {{-- Features Inclusions --}}
        @if (!empty($plan->features))
            <div class="space-y-3 mb-8">
                @foreach ($plan->features as $feature)
                    <div class="flex items-start gap-3 text-xs text-slate-300">
                        <svg class="w-4 h-4 text-[#E2F163] shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        <span>{{ is_array($feature) ? ($feature['feature'] ?? '') : $feature }}</span>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <div>
        @if (!empty($plan->terms))
            <p class="text-[10px] text-slate-500 mb-4 leading-normal">
                {{ $plan->terms }}
            </p>
        @endif

        <button 
            type="button" 
            @click="trialModalOpen = true"
            class="w-full py-4 px-6 rounded-xl font-bold uppercase tracking-wider text-xs {{ $plan->is_featured ? 'bg-[#E2F163] text-black hover:bg-[#D4E350]' : 'bg-slate-800 hover:bg-[#E2F163] text-white hover:text-black' }} active:scale-95 transition-all text-center cursor-pointer shadow-md"
        >
            {{ $plan->price !== null ? 'Choose Membership' : 'Request Consultation' }}
        </button>
    </div>
</div>
