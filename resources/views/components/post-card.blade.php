@props(['title', 'excerpt', 'image'])
@php
    $excerpt = \Illuminate\Support\Str::words($excerpt, 10, '...');
@endphp

<article class="w-full bg-white rounded-2xl shadow hover:shadow-lg border border-slate-200 transition-all flex flex-col overflow-hidden">

    <div class="relative h-[100px] md:h-[150px] overflow-hidden">
        <img src="{{ $image }}" class="w-full h-full object-cover">
    </div>

    <div class="p-3 flex flex-col gap-1.5">
        <h3 class="font-semibold text">{{ $title }}</h3>

        <p class="text-gray-500 text-[0.92rem]">
            {{ $excerpt }}
        </p>

        <a href="#"
           class="text-white cursor-pointer bg-[#f9a01b] border border-white/30 rounded-lg px-12 py-0.5 transition-colors duration-300 text-center">
            View
        </a>
    </div>

</article>