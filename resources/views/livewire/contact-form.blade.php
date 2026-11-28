<div>
    @if ($isSubmitted)
        <div class="p-6 rounded-2xl bg-emerald-950/40 border border-emerald-500/30 text-emerald-300 animate-fadeIn" role="status">
            <div class="flex items-start gap-4">
                <div class="w-10 h-10 rounded-full bg-emerald-500/20 flex items-center justify-center shrink-0 text-emerald-400">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                </div>
                <div>
                    <h4 class="font-bold text-lg text-emerald-200">Enquiry Received</h4>
                    <p class="mt-1 text-sm text-emerald-300/90 leading-relaxed">{{ $feedbackMessage }}</p>
                    <button type="button" wire:click="$set('isSubmitted', false)" class="mt-4 text-xs font-semibold uppercase tracking-wider underline text-emerald-400 hover:text-emerald-300">
                        Send another enquiry
                    </button>
                </div>
            </div>
        </div>
    @else
        <form wire:submit.prevent="submit" class="space-y-5" novalidate>
            {{-- Honeypot trap for bots --}}
            <div class="hidden" aria-hidden="true">
                <label for="website_url_hp">Leave this field blank</label>
                <input type="text" id="website_url_hp" wire:model.defer="website_url_hp" tabindex="-1" autocomplete="off" />
            </div>

            <div>
                <label for="contact-name" class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">
                    Your Full Name <span class="text-rose-400">*</span>
                </label>
                <input 
                    type="text" 
                    id="contact-name" 
                    wire:model="name" 
                    required 
                    placeholder="e.g. Rahul Sharma"
                    class="w-full px-4 py-3 rounded-xl bg-slate-900/90 border @error('name') border-rose-500 @else border-slate-700/80 @enderror text-white placeholder-slate-500 focus:border-[#E2F163] focus:ring-1 focus:ring-[#E2F163] transition duration-150 outline-none"
                />
                @error('name')
                    <p class="mt-1.5 text-xs text-rose-400 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label for="contact-phone" class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">
                        Mobile Number <span class="text-rose-400">*</span>
                    </label>
                    <input 
                        type="tel" 
                        id="contact-phone" 
                        wire:model="phone" 
                        required 
                        placeholder="+91 98290 00000"
                        class="w-full px-4 py-3 rounded-xl bg-slate-900/90 border @error('phone') border-rose-500 @else border-slate-700/80 @enderror text-white placeholder-slate-500 focus:border-[#E2F163] focus:ring-1 focus:ring-[#E2F163] transition duration-150 outline-none"
                    />
                    @error('phone')
                        <p class="mt-1.5 text-xs text-rose-400 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="contact-email" class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">
                        Email Address <span class="text-slate-500 text-[10px]">(Optional)</span>
                    </label>
                    <input 
                        type="email" 
                        id="contact-email" 
                        wire:model="email" 
                        placeholder="you@example.com"
                        class="w-full px-4 py-3 rounded-xl bg-slate-900/90 border @error('email') border-rose-500 @else border-slate-700/80 @enderror text-white placeholder-slate-500 focus:border-[#E2F163] focus:ring-1 focus:ring-[#E2F163] transition duration-150 outline-none"
                    />
                    @error('email')
                        <p class="mt-1.5 text-xs text-rose-400 font-medium">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label for="contact-interest" class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">
                    Primary Area of Interest
                </label>
                <select 
                    id="contact-interest" 
                    wire:model="interest"
                    class="w-full px-4 py-3 rounded-xl bg-slate-900/90 border border-slate-700/80 text-white focus:border-[#E2F163] focus:ring-1 focus:ring-[#E2F163] transition duration-150 outline-none"
                >
                    <option value="">General Facility Access & Pricing</option>
                    @foreach($programs as $program)
                        <option value="{{ $program }}">{{ $program }}</option>
                    @endforeach
                    <option value="Personal Coaching">1-on-1 Dedicated Coaching</option>
                    <option value="Contrast Recovery">Recovery Suite & Sauna</option>
                </select>
            </div>

            <div>
                <label for="contact-message" class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">
                    Your Goals or Questions <span class="text-slate-500 text-[10px]">(Optional)</span>
                </label>
                <textarea 
                    id="contact-message" 
                    wire:model="message" 
                    rows="4" 
                    placeholder="Tell us about your current training background, injury history, or questions..."
                    class="w-full px-4 py-3 rounded-xl bg-slate-900/90 border @error('message') border-rose-500 @else border-slate-700/80 @enderror text-white placeholder-slate-500 focus:border-[#E2F163] focus:ring-1 focus:ring-[#E2F163] transition duration-150 outline-none"
                ></textarea>
                @error('message')
                    <p class="mt-1.5 text-xs text-rose-400 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <p class="text-[11px] text-slate-500 leading-normal">
                By submitting this form, you consent to GymFlow contacting you regarding membership and programs. We never spam or sell your details. See our <a href="{{ route('privacy-policy') }}" class="underline hover:text-slate-400">Privacy Policy</a>.
            </p>

            <button 
                type="submit" 
                wire:loading.attr="disabled"
                class="w-full py-4 px-6 rounded-xl font-bold uppercase tracking-wider text-xs bg-[#E2F163] text-black hover:bg-[#D4E350] active:scale-[0.99] transition duration-150 flex items-center justify-center gap-2 cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed shadow-lg shadow-[#E2F163]/10"
            >
                <span wire:loading.remove>Send Enquiry</span>
                <span wire:loading class="flex items-center gap-2">
                    <svg class="animate-spin h-4 w-4 text-black" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                    Processing...
                </span>
            </button>
        </form>
    @endif
</div>
