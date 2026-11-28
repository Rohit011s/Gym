@extends('layouts.website')

@section('content')
    <div class="py-16 sm:py-24 px-4 sm:px-6 lg:px-8 max-w-4xl mx-auto">
        <x-website.section-heading 
            badge="Legal Transparency"
            title="Privacy Notice & Data Use"
            subtitle="How GymFlow Athletic Club collects, stores, and protects your inquiry information."
        />

        <div class="rounded-3xl bg-[#12151B] border border-slate-800 p-8 sm:p-12 space-y-8 text-xs sm:text-sm text-slate-300 leading-relaxed">
            <section class="space-y-3">
                <h3 class="text-base font-bold uppercase tracking-wider text-white">1. Information We Collect</h3>
                <p>
                    When you contact {{ $settings->business_name }} or request a trial pass via our website, we collect only the necessary contact details required to assist you:
                </p>
                <ul class="list-disc pl-5 space-y-1.5 text-slate-400">
                    <li>Your full name</li>
                    <li>Your contact mobile / WhatsApp phone number</li>
                    <li>Your email address (if voluntarily supplied)</li>
                    <li>Your preferred training interests and date preference</li>
                    <li>Technical IP address and browser user agent to prevent abuse, bot spam, and denial-of-service attempts.</li>
                </ul>
            </section>

            <section class="space-y-3 pt-6 border-t border-slate-800">
                <h3 class="text-base font-bold uppercase tracking-wider text-white">2. How We Use Your Data</h3>
                <p>
                    Your contact information is used strictly by our authorized club management staff to:
                </p>
                <ul class="list-disc pl-5 space-y-1.5 text-slate-400">
                    <li>Confirm your guest trial pass date and time</li>
                    <li>Answer inquiries regarding membership tiers, programs, and facilities</li>
                    <li>Follow up on consultation requests you explicitly initiated.</li>
                </ul>
                <p class="font-semibold text-white">
                    We never sell, rent, lease, or distribute your personal contact details to external marketers, advertisers, or third-party brokers.
                </p>
            </section>

            <section class="space-y-3 pt-6 border-t border-slate-800">
                <h3 class="text-base font-bold uppercase tracking-wider text-white">3. Data Storage & Security</h3>
                <p>
                    Lead records are stored within an isolated, access-controlled MySQL database dedicated solely to {{ $settings->business_name }}. Only authenticated gym administrators (Owner and authorized staff) can review inquiry records.
                </p>
            </section>

            <section class="space-y-3 pt-6 border-t border-slate-800">
                <h3 class="text-base font-bold uppercase tracking-wider text-white">4. Your Rights & Data Removal</h3>
                <p>
                    You have the right at any time to request a copy of the contact data we have on file for you, or request immediate deletion of your inquiry record. To request removal, contact our data administrator directly at:
                </p>
                <div class="p-4 rounded-xl bg-slate-900 border border-slate-800 text-xs">
                    <p><strong class="text-white">Facility:</strong> {{ $settings->business_name }}</p>
                    <p><strong class="text-white">Address:</strong> {{ $settings->address }}</p>
                    <p><strong class="text-white">Email:</strong> <a href="mailto:{{ $settings->email }}" class="text-[#E2F163] hover:underline">{{ $settings->email }}</a></p>
                    <p><strong class="text-white">Phone:</strong> {{ $settings->phone }}</p>
                </div>
            </section>
        </div>
    </div>
@endsection
