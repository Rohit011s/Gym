<div>
    @if ($isSubmitted)
        <div class="p-6 rounded-2xl bg-emerald-950/40 border border-emerald-500/30 text-emerald-300 animate-fadeIn" role="status">
            <div class="flex items-start gap-4">
                <div class="w-10 h-10 rounded-full bg-emerald-500/20 flex items-center justify-center shrink-0 text-emerald-400">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                </div>
                <div>
                    <h4 class="font-bold text-lg text-emerald-200">Trial Request Received</h4>
                    <p class="mt-1 text-sm text-emerald-300/90 leading-relaxed">{{ $confirmationMessage }}</p>
                    <p class="mt-3 text-xs text-slate-400">
                        Please note: This is a trial request receipt, not a finalized booking slot. Our staff will confirm your exact arrival time.
                    </p>
                    <button type="button" wire:click="$set('isSubmitted', false)" class="mt-4 text-xs font-semibold uppercase tracking-wider underline text-emerald-400 hover:text-emerald-300">
                        Submit another request
                    </button>
                </div>
            </div>
        </div>
    @else
        <form wire:submit.prevent="submit" class="space-y-4" novalidate>
            {{-- Honeypot trap --}}
            <div class="hidden" aria-hidden="true">
                <label for="trial_hp">Leave this field blank</label>
                <input type="text" id="trial_hp" wire:model.defer="website_url_hp" tabindex="-1" autocomplete="off" />
            </div>

            <div>
                <label for="trial-name" class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">
                    Your Full Name <span class="text-rose-400">*</span>
                </label>
                <input 
                    type="text" 
                    id="trial-name" 
                    wire:model="name" 
                    required 
                    placeholder="e.g. Vikramaditya Singh"
                    class="w-full px-4 py-3 rounded-xl bg-slate-900 border @error('name') border-rose-500 @else border-slate-700 @enderror text-white placeholder-slate-500 focus:border-[#E2F163] focus:ring-1 focus:ring-[#E2F163] transition duration-150 outline-none text-sm"
                />
                @error('name')
                    <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="trial-phone" class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">
                    WhatsApp or Mobile Number <span class="text-rose-400">*</span>
                </label>
                <input 
                    type="tel" 
                    id="trial-phone" 
                    wire:model="phone" 
                    required 
                    placeholder="+91 98290 12345"
                    class="w-full px-4 py-3 rounded-xl bg-slate-900 border @error('phone') border-rose-500 @else border-slate-700 @enderror text-white placeholder-slate-500 focus:border-[#E2F163] focus:ring-1 focus:ring-[#E2F163] transition duration-150 outline-none text-sm"
                />
                @error('phone')
                    <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="trial-program" class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">
                        Focus Program
                    </label>
                    <select 
                        id="trial-program" 
                        wire:model="program"
                        class="w-full px-3 py-3 rounded-xl bg-slate-900 border border-slate-700 text-white focus:border-[#E2F163] focus:ring-1 focus:ring-[#E2F163] transition duration-150 outline-none text-sm"
                    >
                        <option value="General Strength Trial">General Facility Discovery</option>
                        @foreach($programs as $prog)
                            <option value="{{ $prog }}">{{ $prog }}</option>
                        @endforeach
                        <option value="1-on-1 Consultation">1-on-1 Coach Consultation</option>
                    </select>
                </div>

                <div>
                    <label for="trial-date" class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">
                        Preferred Date
                    </label>
                    <input 
                        type="date" 
                        id="trial-date" 
                        wire:model="preferred_date"
                        min="{{ date('Y-m-d') }}"
                        class="w-full px-3 py-3 rounded-xl bg-slate-900 border border-slate-700 text-white focus:border-[#E2F163] focus:ring-1 focus:ring-[#E2F163] transition duration-150 outline-none text-sm [color-scheme:dark]"
                    />
                </div>
            </div>

            <div>
                <label for="trial-time" class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">
                    Preferred Time of Day
                </label>
                <select 
                    id="trial-time" 
                    wire:model="preferred_time"
                    class="w-full px-3 py-3 rounded-xl bg-slate-900 border border-slate-700 text-white focus:border-[#E2F163] focus:ring-1 focus:ring-[#E2F163] transition duration-150 outline-none text-sm"
                >
                    <option value="Morning (06:00 AM - 10:00 AM)">Morning (06:00 AM - 10:00 AM)</option>
                    <option value="Afternoon (12:00 PM - 04:00 PM)">Afternoon (12:00 PM - 04:00 PM)</option>
                    <option value="Evening (05:00 PM - 09:30 PM)">Evening (05:00 PM - 09:30 PM)</option>
                </select>
            </div>

            <p class="text-[11px] text-slate-500 leading-normal pt-1">
                A trial session allows you to experience our calibrated equipment and coach guidance firsthand. A staff coach will call you to confirm timing.
            </p>

            <button 
                type="submit" 
                wire:loading.attr="disabled"
                class="w-full py-4 px-6 rounded-xl font-bold uppercase tracking-wider text-xs bg-[#E2F163] text-black hover:bg-[#D4E350] active:scale-[0.99] transition duration-150 flex items-center justify-center gap-2 cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed shadow-lg shadow-[#E2F163]/10"
            >
                <span wire:loading.remove>Request Trial Pass</span>
                <span wire:loading class="flex items-center gap-2">
                    <svg class="animate-spin h-4 w-4 text-black" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                    Submitting Request...
                </span>
            </button>
        </form>
    @endif
</div>
