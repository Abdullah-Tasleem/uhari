{{-- resources/views/components/admin/topbar.blade.php --}}

<header class="flex items-center justify-between bg-white shadow px-4 py-4 sticky top-0 z-30 w-full">

    {{-- Page Title (injected via $header slot) --}}
    <div class="text-gray-500 text-sm">
        {{-- {{ $pageTitle ?? 'Admin Panel' }} --}}
    </div>

    {{-- Right: User Avatar --}}
    <div class="flex items-center gap-3" x-data="{ open: false }" @click.outside="open = false">
        <button @click="open = !open"
            class="flex items-center gap-2 focus:outline-none">
            <div class="w-9 h-9 rounded-full bg-[#1e2d40] flex items-center justify-center text-white text-sm font-medium">
                {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
            </div>
        </button>

        {{-- Dropdown --}}
        <div x-show="open" x-transition
             class="absolute right-4 top-14 mt-1 w-48 bg-white rounded-lg shadow-lg border border-gray-200 py-1 z-50">
            <div class="px-4 py-2 border-b border-gray-100">
                <p class="text-sm font-medium text-gray-900">{{ auth()->user()->name }}</p>
                <p class="text-xs text-gray-500">{{ auth()->user()->email }}</p>
            </div>
            <a href="{{ route('profile.edit') }}"
               class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
                Profile
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                    class="flex w-full items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                    Log Out
                </button>
            </form>
        </div>
    </div>

</header>