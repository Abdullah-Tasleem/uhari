{{-- resources/views/components/footer.blade.php --}}

<footer class="w-full">

    @php
    $socials = [
    [
    'name' => 'Instagram',
    'link' => 'https://www.instagram.com/uharilingers/',
    'class' => 'bg-gradient-to-tr from-pink-500 via-purple-500 to-yellow-400'
    ],
    [
    'name' => 'Pinterest',
    'link' => 'https://de.pinterest.com/uharilingers/',
    'class' => 'bg-red-600'
    ],
    [
    'name' => 'TikTok',
    'link' => 'https://tiktok.com/@uharilworld',
    'class' => 'bg-black'
    ],
    [
    'name' => 'X',
    'link' => 'https://x.com/Uhariworld',
    'class' => 'bg-black'
    ],
    [
    'name' => 'Facebook',
    'link' => 'https://www.facebook.com/profile.php?id=61583592287219',
    'class' => 'bg-blue-600'
    ],
    ];

    $footerLinks = [
    'About Us',
    'Contact Us',
    'Terms & Conditions',
    'Privacy Policy'
    ];
    @endphp

    <div class="bg-gradient-to-r from-[#F29D1D] via-[#A36D1D] to-[#477EAA] shadow-lg">

        <div class="mx-auto px-4 sm:px-6 lg:px-24">

            {{-- Top --}}
            <div class="pt-2">

                {{-- Logo --}}
                <a href="#" class="inline-block py-2 md:py-3">
                    <img
                        src="{{ asset('https://uhariworld.com/public/logo/logo.png') }}"
                        alt="Uhari Logo"
                        class="h-14 md:h-[4.5rem] w-auto object-contain">
                </a>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-3">

                    {{-- Left --}}
                    <div class="space-y-2">

                        <a href="#" class="block text-white text-sm md:text-base hover:opacity-80 transition">
                            The Unfolding Chronicle
                        </a>

                        <div>

                            <h3 class="text-white text-base md:text-lg mb-1 font-medium">
                                Get In Touch
                            </h3>

                            <div class="space-y-1">

                                <!-- Phone (carrier pigeon) -->
                                <a href="#"
                                    class="flex items-center gap-2 text-white italic text-xs md:text-sm hover:opacity-80 transition">
                                    <span class="flex items-center justify-center w-6 h-6 rounded-full border border-blue-950 text-blue-950 shrink-0">
                                        <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M6.6 10.8c1.4 2.8 3.8 5.1 6.6 6.6l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.32.57 3.58.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.24 1.01L6.6 10.8z" />
                                        </svg>
                                    </span>
                                    <span>Carrier pigeon currently on strike.</span>
                                </a>

                                <!-- Email -->
                                <a href="mailto:uhariworld@gmail.com"
                                    class="flex items-center gap-2 text-white text-xs md:text-sm hover:opacity-80 transition">
                                    <span class="flex items-center justify-center w-6 h-6 rounded-full border border-blue-950 text-blue-950 shrink-0">
                                        <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M20 4H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z" />
                                        </svg>
                                    </span>
                                    <span>uhariworld@gmail.com</span>
                                </a>

                                <!-- Whisper Your Desires -->
                                <a href="#"
                                    class="flex items-center gap-2 text-white text-xs md:text-sm hover:opacity-80 transition">
                                    <span class="flex items-center justify-center w-6 h-6 rounded-full border border-blue-950 text-blue-950 shrink-0">
                                        <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M17 12h-5v5h5v-5zM16 1v2H8V1H6v2H5c-1.11 0-1.99.9-1.99 2L3 19c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2h-1V1h-2zm3 18H5V8h14v11z" />
                                        </svg>
                                    </span>
                                    <span>Whisper Your Desires</span>
                                </a>

                            </div>

                        </div>

                    </div>

                    {{-- Right --}}
                    <div class="flex flex-col items-center gap-3 text-center">

                        <p class="text-white text-sm md:text-base">
                            We reply within 24 hours. Or stalk us on socials below — we don't mind.
                        </p>

                        <p class="text-white text-sm md:text-base font-medium">
                            Uhari on all Platforms
                        </p>

                        <div class="flex flex-wrap justify-center gap-3">

                            @foreach($socials as $social)
                            <a href="{{ $social['link'] }}"
                                target="_blank"
                                rel="noopener"
                                title="{{ $social['name'] }}"
                                class="w-7 h-7 rounded-full flex items-center justify-center hover:scale-110 transition shadow-lg text-white {{ $social['class'] }}">

                                <span class="text-[10px] font-bold">
                                    {{ strtoupper(substr($social['name'], 0, 1)) }}
                                </span>

                            </a>
                            @endforeach

                        </div>

                    </div>

                </div>

            </div>

            {{-- Bottom --}}
            <div class="w-full text-white py-1.5 border-t border-white/20">

                <div class="max-w-7xl mx-auto flex flex-col items-center gap-1 text-xs md:text-sm">

                    <div class="opacity-90">
                        © {{ date('Y') }} Uhari. All rights reserved.
                    </div>

                    <div class="text-center italic opacity-90 leading-snug">
                        For the discerning. The daring. The insatiably curious.
                        Where chaos is curated, and curiosity rewarded.
                    </div>

                    <div class="flex flex-wrap justify-center gap-2 items-center opacity-90">

                        @foreach($footerLinks as $link)

                        <a href="#" class="hover:underline text-white">
                            {{ $link }}
                        </a>

                        @if(!$loop->last)
                        <span>|</span>
                        @endif

                        @endforeach

                    </div>

                </div>

            </div>

        </div>

    </div>

</footer>