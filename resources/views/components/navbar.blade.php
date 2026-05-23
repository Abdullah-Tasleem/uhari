<header class="w-full"
    x-data="{
        mobileMenuOpen: false,
        troveCount: 0,

        async init() {
            try {
                let res = await fetch('{{ $troveCountUrl ?? '/trove/count' }}');
                let data = await res.json();
                this.troveCount = data.count || 0;
            } catch (e) {}
        }
    }">

    <nav id="main-nav"
        class="w-full bg-gradient-to-r from-[#F29D1D] via-[#A36D1D] to-[#477EAA] shadow-lg py-5">

        <div class="mx-auto px-6 sm:px-8 lg:px-24">

            <div class="flex justify-between items-center">

                <!-- Logo -->
                <a href="#" class="flex items-center">
                    <img src="https://uhariworld.com/public/logo/logo.png"
                        alt="Uhari Logo"
                        class="h-16 md:h-20 w-auto object-contain">
                </a>

                <!-- Desktop Menu -->
                <div class="hidden md:flex items-center">

                    <div class="relative group">

                        <!-- User Button -->
                        <div class="w-11 h-11 md:w-12 md:h-12 flex items-center justify-center
                            rounded-full bg-[#F9A01B] border-2 border-white shadow-md
                            cursor-pointer hover:scale-110 transition">

                            <svg class="w-5 h-5 text-[#477EAA]" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 12c2.7 0 4.8-2.1 4.8-4.8S14.7 2.4 12 2.4 7.2 4.5 7.2 7.2 9.3 12 12 12zm0 2.4c-3.2 0-9.6 1.6-9.6 4.8v2.4h19.2v-2.4c0-3.2-6.4-4.8-9.6-4.8z" />
                            </svg>

                        </div>

                        <!-- Dropdown -->
                        <div class="absolute right-0 mt-3 w-52
                            bg-gradient-to-l from-[#F29D1D] via-[#A36D1D] to-[#223C51]
                            rounded-xl shadow-2xl invisible opacity-0
                            group-hover:visible group-hover:opacity-100
                            transition-all duration-200 z-50">

                            <!-- Threshold -->
                            <a href="#"
                                class="flex items-center gap-3 px-4 py-3 hover:bg-white/10 rounded-t-xl">

                                <svg class="w-4 h-4 text-[#F9A01B]" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4z" />
                                </svg>

                                <span class="text-white text-sm">Cross the Threshold</span>

                            </a>

                            <!-- Trove -->
                            <a href="#"
                                class="flex items-center gap-3 px-4 py-3 hover:bg-white/10">

                                <svg class="w-4 h-4 text-[#F9A01B]" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z" />
                                </svg>

                                <span class="text-white text-sm">Trove</span>

                                <span x-show="troveCount > 0"
                                    x-text="troveCount"
                                    class="ml-auto bg-red-600 text-white text-xs px-2 py-0.5 rounded-full"
                                    style="display:none"></span>

                            </a>

                            @auth

                            <!-- Logout -->
                            <a href="{{ route('logout') }}"
                                onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                                class="flex items-center gap-3 px-4 py-3 hover:bg-white/10 rounded-b-xl">

                                <svg class="w-4 h-4 text-[#F9A01B]" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M17 7l5 5-5 5M22 12H8" />
                                </svg>

                                <span class="text-white text-sm">Step Out</span>

                            </a>

                            <form id="logout-form"
                                action="{{ route('logout') }}"
                                method="POST"
                                class="hidden">
                                @csrf
                            </form>

                            @else

                            <!-- Login -->
                            <a href="{{ route('login') }}"
                                class="flex items-center gap-3 px-4 py-3 hover:bg-white/10 rounded-b-xl">

                                <svg class="w-4 h-4 text-[#F9A01B]" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M11 7L16 12L11 17" />
                                </svg>

                                <span class="text-white text-sm">Step In</span>

                            </a>

                            @endauth

                        </div>
                    </div>
                </div>

                <!-- Mobile Button -->
                <div class="md:hidden">

                    <button
                        @click="mobileMenuOpen = true"
                        class="w-10 h-10 flex items-center justify-center
                        rounded-full bg-[#F9A01B] border-2 border-white shadow-md">

                        <svg class="w-5 h-5 text-[#477EAA]" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M4 6h16M4 12h16M4 18h16" />
                        </svg>

                    </button>

                </div>

            </div>
        </div>

        <!-- Mobile Overlay -->
        <div x-show="mobileMenuOpen"
            @click="mobileMenuOpen = false"
            class="fixed inset-0 bg-black/50 z-40 md:hidden"
            style="display:none">
        </div>

        <!-- Mobile Drawer -->
        <div
            x-show="mobileMenuOpen"

            x-transition:enter="transition ease-out duration-300 transform"
            x-transition:enter-start="-translate-x-full"
            x-transition:enter-end="translate-x-0"

            x-transition:leave="transition ease-in duration-200 transform"
            x-transition:leave-start="translate-x-0"
            x-transition:leave-end="-translate-x-full"

            class="fixed top-0 left-0 w-[80%] max-w-[300px] h-full
    bg-gradient-to-b from-[#F29D1D] via-[#A36D1D] to-[#223C51]
    z-50 md:hidden shadow-2xl flex flex-col"

            style="display:none">

            <!-- Drawer Header -->
            <div class="p-4 flex justify-between items-center border-b border-white/10">

                <img src="https://uhariworld.com/public/logo/logo.png"
                    alt="Logo"
                    class="h-12 w-auto">

                <button @click="mobileMenuOpen = false" class="text-white">

                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M6 18L18 6M6 6l12 12" />
                    </svg>

                </button>

            </div>

            <!-- Mobile Links -->
            <div class="flex-1 py-6 px-4 space-y-2">

                <a href="#" class="flex items-center gap-4 px-4 py-3 text-white hover:bg-white/10 rounded-xl">
                    <span>Cross the Threshold</span>
                </a>

                <a href="#" class="flex items-center gap-4 px-4 py-3 text-white hover:bg-white/10 rounded-xl">
                    <span>Home</span>
                </a>

                <a href="#"
                    class="flex justify-between items-center px-4 py-3 text-white hover:bg-white/10 rounded-xl">

                    <span>Trove</span>

                    <span x-show="troveCount > 0"
                        x-text="troveCount"
                        class="bg-red-600 text-white text-xs px-2 py-1 rounded-full"
                        style="display:none"></span>

                </a>

                @auth

                <a href="{{ route('logout') }}"
                    onclick="event.preventDefault(); document.getElementById('mobile-logout').submit();"
                    class="flex items-center gap-4 px-4 py-3 text-white hover:bg-white/10 rounded-xl">

                    <span>Step Out</span>

                </a>

                <form id="mobile-logout"
                    action="{{ route('logout') }}"
                    method="POST"
                    class="hidden">
                    @csrf
                </form>

                @else

                <a href="{{ route('login') }}"
                    class="flex items-center gap-4 px-4 py-3 text-white hover:bg-white/10 rounded-xl">

                    <span>Step In</span>

                </a>

                @endauth

            </div>

            <!-- Footer -->
            <div class="p-4 border-t border-white/10 text-center">
                <p class="text-white/40 text-xs">
                    Uhari World © {{ date('Y') }}
                </p>
            </div>

        </div>

    </nav>
</header>