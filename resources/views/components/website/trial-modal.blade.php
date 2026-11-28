<div 
    x-show="trialModalOpen" 
    x-cloak
    class="fixed inset-0 z-50 overflow-y-auto"
    aria-labelledby="modal-title" 
    role="dialog" 
    aria-modal="true"
>
    {{-- Backdrop --}}
    <div 
        x-show="trialModalOpen"
        x-transition:enter="ease-out duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="ease-in duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 bg-black/80 backdrop-blur-sm transition-opacity"
        @click="trialModalOpen = false"
    ></div>

    <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
        {{-- Modal Dialog Panel --}}
        <div 
            x-show="trialModalOpen"
            x-transition:enter="ease-out duration-300"
            x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
            x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
            x-transition:leave="ease-in duration-200"
            x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
            x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
            class="relative transform overflow-hidden rounded-3xl bg-[#12151B] border border-slate-700/80 p-6 sm:p-8 text-left shadow-2xl transition-all w-full max-w-lg my-8"
            @click.stop
        >
            {{-- Close Button --}}
            <button 
                type="button" 
                @click="trialModalOpen = false"
                class="absolute top-5 right-5 text-slate-400 hover:text-white p-2 rounded-full hover:bg-slate-800 transition-colors focus:outline-none focus:ring-2 focus:ring-[#E2F163]"
                aria-label="Close trial request modal"
            >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>

            <div class="mb-6">
                <span class="inline-block px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-widest bg-[#E2F163]/10 text-[#E2F163] border border-[#E2F163]/20 mb-3">
                    Complimentary Pass
                </span>
                <h3 id="modal-title" class="text-xl sm:text-2xl font-black uppercase tracking-tight text-white font-display">
                    Request Your Free Trial
                </h3>
                <p class="mt-1.5 text-xs text-slate-400 leading-relaxed">
                    Experience our calibrated lifting platforms, sprint turf, and coaching environment firsthand.
                </p>
            </div>

            {{-- Livewire Form Component --}}
            <livewire:trial-request-form />
        </div>
    </div>
</div>
