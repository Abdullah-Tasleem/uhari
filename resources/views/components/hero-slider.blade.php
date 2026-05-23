@props(['slides' => []])

<section
    x-data="heroSlider(@js($slides))"
    class="relative w-full h-64 sm:h-80 md:h-[360px] overflow-hidden bg-gray-800" style="height: 615px !important;">
    <!-- Slides -->
    <template x-for="(slide, i) in slides" :key="i">
        <div
            x-show="currentSlide === i"
            x-transition:enter="transition-transform duration-500 ease-out"
            x-transition:enter-start="transform translate-x-full"
            x-transition:enter-end="transform translate-x-0"
            x-transition:leave="transition-transform duration-500 ease-in"
            x-transition:leave-start="transform translate-x-0"
            x-transition:leave-end="transform -translate-x-full"
            class="absolute inset-0"
            :class="{ 'z-10': currentSlide === i }">
            <img :src="slide" alt="Hero image" class="w-full h-full object-cover object-center">
        </div>
    </template>

    <!-- Prev Arrow -->
    <button
        @click="prev()"
        class="absolute left-3 top-1/2 -translate-y-1/2 z-10 w-12 h-12 rounded-full border border-white/50 bg-white/80 text-black flex items-center justify-center hover:bg-white shadow-lg transition-all duration-200 backdrop-blur-sm"
        aria-label="Previous slide">
        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
        </svg>
    </button>

    <!-- Next Arrow -->
    <button
        @click="next()"
        class="absolute right-3 top-1/2 -translate-y-1/2 z-10 w-12 h-12 rounded-full border border-white/50 bg-white/80 text-black flex items-center justify-center hover:bg-white shadow-lg transition-all duration-200 backdrop-blur-sm"
        aria-label="Next slide">
        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
        </svg>
    </button>

</section>