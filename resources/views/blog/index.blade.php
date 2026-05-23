<x-app-layout>
    <x-slot name="title">Uhari — Slightly Unhinged</x-slot>

     {{-- Hero Slider ─ --}}
    <x-hero-slider/>

    {{-- Category Icon Bar --}}
    <x-category-bar />

    {{-- ── 3. Quote Banner --}}
    <section class="my-12 px-4 text-center">
        <blockquote class="text-center text-lg md:text-xl lg:text-2xl xl:text-[26px] 2xl:text-[28px] italic font-bold mb-12 text-[#28415F]">
            "The strange beauty of what you've never dared to speak aloud."
        </blockquote>
    </section>

     {{-- Posts Grid --}}
    <section class="pb-16 px-6 max-w-4xl mx-auto">

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">

            @foreach($blogs as $blog)
            <x-post-card
                title="{{ $blog->title }}"
                excerpt="{{ $blog->short_description }}"
                image="{{ $blog->featured_image ? asset('storage/' . $blog->featured_image) : 'https://images.unsplash.com/photo-1517836357463-d25dfeac3438?w=400&q=80' }}" />
            @endforeach

        </div>

    </section>

</x-app-layout>