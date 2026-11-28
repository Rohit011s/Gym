<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @php
        $settings = $settings ?? \App\Models\GymSetting::current();
        $pageTitle = !empty($title) ? $title . ' — ' . $settings->business_name : ($settings->meta_title ?: $settings->business_name . ' — ' . $settings->tagline);
        $pageDescription = $metaDescription ?? ($settings->meta_description ?: 'Experience Udaipur’s premier strength and athletic training facility. Calibrated equipment, expert coaching, and performance-focused programs.');
        $currentUrl = url()->current();
    @endphp

    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $pageDescription }}">
    <link rel="canonical" href="{{ $currentUrl }}">

    {{-- Favicon / Browser Tab Icons --}}
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">
    <meta name="theme-color" content="#090B0E">

    {{-- Open Graph / Social Sharing --}}
    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $pageDescription }}">
    <meta property="og:url" content="{{ $currentUrl }}">
    <meta property="og:site_name" content="{{ $settings->business_name }}">

    {{-- Local Business JSON-LD Schema (HealthClub) --}}
    <script type="application/ld+json">
    {
        "@@context": "https://schema.org",
        "@@type": "HealthClub",
        "name": "{{ $settings->business_name }}",
        "description": "{{ $pageDescription }}",
        "url": "{{ url('/') }}",
        "telephone": "{{ $settings->phone }}",
        "address": {
            "@@type": "PostalAddress",
            "streetAddress": "{{ $settings->address }}",
            "addressLocality": "Udaipur",
            "addressRegion": "Rajasthan",
            "postalCode": "313001",
            "addressCountry": "IN"
        },
        "priceRange": "₹₹",
        "openingHours": [
            "Mo-Fr 05:30-22:30",
            "Sa 06:00-21:30",
            "Su 07:00-14:00"
        ]
    }
    </script>

    {{-- Vite Assets --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body 
    class="bg-[#090B0E] text-slate-100 font-sans antialiased selection:bg-[#E2F163] selection:text-black min-h-screen flex flex-col"
    x-data="{ trialModalOpen: false, mobileMenuOpen: false }"
    @keydown.escape.window="trialModalOpen = false; mobileMenuOpen = false"
>
    {{-- Skip link for keyboard accessibility --}}
    <a href="#main-content" class="sr-only focus:not-sr-only focus:absolute focus:top-4 focus:left-4 focus:z-50 focus:px-4 focus:py-2 focus:bg-[#E2F163] focus:text-black focus:font-bold focus:rounded-md">
        Skip to main content
    </a>

    {{-- Sticky Header --}}
    <x-website.header :settings="$settings" />

    {{-- Main Page Content --}}
    <main id="main-content" class="flex-grow">
        @yield('content')
    </main>

    {{-- Footer --}}
    <x-website.footer :settings="$settings" />

    {{-- Floating WhatsApp Action Pill --}}
    @if (!empty($settings->whatsapp))
        @php
            $cleanWhatsapp = preg_replace('/[^0-9]/', '', $settings->whatsapp);
        @endphp
        <aside aria-label="Quick contact" class="fixed bottom-6 right-6 z-40">
            <a 
                href="https://wa.me/{{ $cleanWhatsapp }}?text=Hello%20GymFlow%2C%20I%20am%20interested%20in%20visiting%20the%20club." 
                target="_blank" 
                rel="noopener noreferrer"
                class="flex items-center gap-2.5 px-4 py-3 rounded-full bg-[#25D366] text-black font-bold text-xs uppercase tracking-wider shadow-2xl hover:scale-105 active:scale-95 transition-all duration-200 group"
                aria-label="Chat with GymFlow on WhatsApp"
            >
                <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>
                <span>WhatsApp</span>
            </a>
        </aside>
    @endif

    {{-- Accessible Trial Request Modal Component --}}
    <x-website.trial-modal />

    @livewireScripts
</body>
</html>
