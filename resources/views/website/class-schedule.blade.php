@extends('layouts.website')

@section('content')
    <div class="py-16 sm:py-24 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto">
        <x-website.section-heading 
            badge="Live Timetable"
            title="Weekly Class Schedule"
            subtitle="Explore our small-group cohort training blocks, Olympic weightlifting platform hours, and coach-led conditioning sessions."
        />

        <div class="rounded-3xl bg-[#12151B] border border-slate-800 p-8 sm:p-12 overflow-x-auto my-12">
            <table class="w-full text-left text-xs text-slate-300 min-w-[600px]">
                <thead>
                    <tr class="border-b border-slate-800 text-[11px] font-bold uppercase tracking-wider text-[#E2F163]">
                        <th class="py-4 px-4">Time Slot</th>
                        <th class="py-4 px-4">Monday – Wednesday – Friday</th>
                        <th class="py-4 px-4">Tuesday – Thursday</th>
                        <th class="py-4 px-4">Saturday</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/80">
                    <tr>
                        <td class="py-4 px-4 font-bold text-white">06:00 AM – 07:15 AM</td>
                        <td class="py-4 px-4">Barbell Strength Foundations</td>
                        <td class="py-4 px-4">Engine & Conditioning Intervals</td>
                        <td class="py-4 px-4">Olympic Lifting Technique</td>
                    </tr>
                    <tr>
                        <td class="py-4 px-4 font-bold text-white">08:00 AM – 09:15 AM</td>
                        <td class="py-4 px-4">Hypertrophy & Mobility</td>
                        <td class="py-4 px-4">Sled & Sprint Capacity</td>
                        <td class="py-4 px-4">Open Platform Lifting</td>
                    </tr>
                    <tr>
                        <td class="py-4 px-4 font-bold text-white">05:30 PM – 06:45 PM</td>
                        <td class="py-4 px-4">Powerlifting Compound Peaking</td>
                        <td class="py-4 px-4">Metabolic Conditioning</td>
                        <td class="py-4 px-4">Recovery & Mobility Clinic</td>
                    </tr>
                    <tr>
                        <td class="py-4 px-4 font-bold text-white">07:00 PM – 08:15 PM</td>
                        <td class="py-4 px-4">Barbell Strength Foundations</td>
                        <td class="py-4 px-4">Hypertrophy & Longevity</td>
                        <td class="py-4 px-4">Open Floor</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="text-center">
            <button 
                type="button" 
                @click="trialModalOpen = true"
                class="px-8 py-4 rounded-xl text-xs font-bold uppercase tracking-wider bg-[#E2F163] text-black hover:bg-[#D4E350] transition-colors cursor-pointer"
            >
                Reserve a Trial Class Spot
            </button>
        </div>
    </div>
@endsection
