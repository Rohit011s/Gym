@extends('layouts.website')

@section('content')
    <div 
        class="py-16 sm:py-24 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto"
        x-data="{
            selectedCategory: 'all',
            lightboxOpen: false,
            activeImageIndex: 0,
            images: {{ Js::from($images) }},
            get filteredImages() {
                if (this.selectedCategory === 'all') return this.images;
                return this.images.filter(img => img.category === this.selectedCategory);
            },
            openLightbox(idx) {
                this.activeImageIndex = idx;
                this.lightboxOpen = true;
            },
            nextImage() {
                if (this.activeImageIndex < this.filteredImages.length - 1) {
                    this.activeImageIndex++;
                } else {
                    this.activeImageIndex = 0;
                }
            },
            prevImage() {
                if (this.activeImageIndex > 0) {
                    this.activeImageIndex--;
                } else {
                    this.activeImageIndex = this.filteredImages.length - 1;
                }
            }
        }"
        @keydown.arrow-right.window="if (lightboxOpen) nextImage()"
        @keydown.arrow-left.window="if (lightboxOpen) prevImage()"
        @keydown.escape.window="lightboxOpen = false"
    >
        <x-website.section-heading 
            badge="Visual Tour"
            title="Authentic Facility Gallery"
            subtitle="Explore our platforms, turf lanes, calibrated dumbbell deck, and contrast recovery amenities. All photos captured inside our facility."
        />

        {{-- Category Filter Tabs --}}
        @if ($categories->isNotEmpty())
            <div class="flex flex-wrap items-center justify-center gap-2 mb-12">
                <button 
                    type="button" 
                    @click="selectedCategory = 'all'"
                    class="px-5 py-2.5 rounded-full text-xs font-bold uppercase tracking-wider transition-all cursor-pointer"
                    :class="selectedCategory === 'all' ? 'bg-[#E2F163] text-black shadow-md shadow-[#E2F163]/20' : 'bg-[#12151B] text-slate-400 hover:text-white border border-slate-800'"
                >
                    All Zones
                </button>
                @foreach ($categories as $cat)
                    <button 
                        type="button" 
                        @click="selectedCategory = '{{ $cat }}'"
                        class="px-5 py-2.5 rounded-full text-xs font-bold uppercase tracking-wider transition-all cursor-pointer"
                        :class="selectedCategory === '{{ $cat }}' ? 'bg-[#E2F163] text-black shadow-md shadow-[#E2F163]/20' : 'bg-[#12151B] text-slate-400 hover:text-white border border-slate-800'"
                    >
                        {{ $cat }}
                    </button>
                @endforeach
            </div>
        @endif

        {{-- Gallery Grid --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            <template x-for="(img, idx) in filteredImages" :key="img.id">
                <div 
                    @click="openLightbox(idx)"
                    class="group relative rounded-3xl overflow-hidden bg-[#12151B] border border-slate-800/80 aspect-4/3 cursor-pointer hover:border-[#E2F163]/50 transition-all duration-300 flex flex-col justify-end p-6"
                >
                    <img 
                        :src="img.image_path.startsWith('/') ? img.image_path : '/' + img.image_path" 
                        :alt="img.alt_text || img.title" 
                        class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                        loading="lazy"
                    >
                    <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/30 to-transparent z-10"></div>

                    {{-- Captions --}}
                    <div class="relative z-20">
                        <span class="inline-block px-2.5 py-0.5 rounded-md text-[10px] font-bold uppercase tracking-wider bg-[#E2F163]/20 text-[#E2F163] border border-[#E2F163]/30 mb-1.5" x-text="img.category"></span>
                        <h4 class="text-sm font-bold text-white group-hover:text-[#E2F163] transition-colors leading-tight" x-text="img.title || img.alt_text"></h4>
                        <span class="text-[11px] text-slate-400 block mt-1" x-text="img.alt_text"></span>
                    </div>

                    <div class="absolute top-4 right-4 z-20 w-8 h-8 rounded-full bg-black/60 border border-white/20 flex items-center justify-center text-white opacity-0 group-hover:opacity-100 transition-opacity">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/></svg>
                    </div>
                </div>
            </template>
        </div>

        {{-- Lightbox Enlarged Viewer Modal --}}
        <div 
            x-show="lightboxOpen" 
            x-cloak
            class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/95 backdrop-blur-md"
            role="dialog" 
            aria-modal="true"
        >
            <button 
                type="button" 
                @click="lightboxOpen = false"
                class="absolute top-6 right-6 text-slate-400 hover:text-white p-2 rounded-full hover:bg-slate-800 transition-colors z-50 cursor-pointer"
                aria-label="Close enlarged photo viewer"
            >
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>

            {{-- Previous Button --}}
            <button 
                type="button" 
                @click="prevImage()"
                class="absolute left-6 top-1/2 -translate-y-1/2 text-white p-3 rounded-full bg-slate-900/80 border border-slate-700 hover:bg-[#E2F163] hover:text-black transition-colors z-50 cursor-pointer"
                aria-label="Previous photograph"
            >
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            </button>

            {{-- Next Button --}}
            <button 
                type="button" 
                @click="nextImage()"
                class="absolute right-6 top-1/2 -translate-y-1/2 text-white p-3 rounded-full bg-slate-900/80 border border-slate-700 hover:bg-[#E2F163] hover:text-black transition-colors z-50 cursor-pointer"
                aria-label="Next photograph"
            >
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </button>

            <div class="max-w-4xl w-full text-center space-y-4">
                <template x-if="filteredImages[activeImageIndex]">
                    <div>
                        <div class="aspect-16/10 rounded-2xl bg-slate-900 border border-slate-800 overflow-hidden flex items-center justify-center relative">
                            <img 
                                :src="filteredImages[activeImageIndex].image_path.startsWith('/') ? filteredImages[activeImageIndex].image_path : '/' + filteredImages[activeImageIndex].image_path" 
                                :alt="filteredImages[activeImageIndex].alt_text || filteredImages[activeImageIndex].title" 
                                class="w-full h-full object-cover sm:object-contain"
                            >
                        </div>

                        <div class="mt-4 flex items-center justify-between text-xs text-slate-400 px-2">
                            <span x-text="filteredImages[activeImageIndex].category" class="font-bold uppercase tracking-wider text-[#E2F163]"></span>
                            <span class="text-white font-medium" x-text="filteredImages[activeImageIndex].title || filteredImages[activeImageIndex].alt_text"></span>
                            <span>Photo <span x-text="activeImageIndex + 1"></span> of <span x-text="filteredImages.length"></span></span>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </div>
@endsection
