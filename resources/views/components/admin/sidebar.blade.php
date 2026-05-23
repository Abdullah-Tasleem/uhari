<aside class="w-64 bg-[#223C51] text-white min-h-screen flex flex-col">

    {{-- Logo --}}
    <div class="relative flex items-center justify-between lg:justify-center px-4 py-6 border-b border-gray-700">
        <a href="https://uhariworld.com/threshold" class="flex items-center cursor-pointer">
            <img src="https://uhariworld.com/public/logo/logo.png" alt="Uhari Logo"
                class="h-12 w-auto object-contain transition-all duration-300">
        </a>
        <button class="lg:hidden text-gray-400 cursor-pointer hover:text-white" @click="sidebarOpen = false">
            <i class="fa-solid fa-xmark text-2xl"></i>
        </button>
    </div>

    {{-- Navigation --}}
    <nav class="mt-6 mb-6 space-y-1 px-2">

        {{-- Dashboard --}}
        <a href="/"
            class="flex items-center gap-3 px-4 py-3 rounded-lg transition
           {{ request()->routeIs('dashboard')
               ? 'bg-[#2F506B]/60 text-white'
               : 'text-gray-300 hover:bg-[#2F506B]/60 hover:text-white' }}">
            <i class="fa-solid fa-house"></i>
            <span>Dashboard</span>
        </a>

        {{-- Blogs Dropdown --}}
        <div x-data="{ open: {{ request()->routeIs('admin.blogs*') || request()->routeIs('admin.categories*') || request()->routeIs('admin.tags*') ? 'true' : 'false' }} }">

            {{-- Parent Button --}}
            <button @click="open = !open"
                class="w-full flex items-center justify-between px-4 py-3 rounded-lg transition
                {{ request()->routeIs('admin.blogs*') ||
                request()->routeIs('admin.categories*') ||
                request()->routeIs('admin.tags*')
                ? 'bg-[#2F506B]/60 text-white'
                : 'text-gray-300 hover:bg-[#2F506B]/60 hover:text-white' }}">

                <div class="flex items-center gap-3">
                    <i class="fa-solid fa-blog"></i>
                    <span>Blogs</span>
                </div>

                <i class="fa-solid fa-chevron-down text-sm transition-transform" :class="{ 'rotate-180': open }"></i>
            </button>

            {{-- Dropdown Items --}}
            <div x-show="open" x-transition class="mt-2 ml-4 space-y-1">

                {{-- All Blogs --}}
                <a href="{{ route('admin.blogs.index') }}"
                    class="flex items-center gap-3 px-4 py-2 rounded-lg transition
            {{ request()->routeIs('admin.blogs*')
                ? 'bg-[#2F506B]/60 text-white'
                : 'text-gray-300 hover:bg-[#2F506B]/60 hover:text-white' }}">

                    <i class="fa-solid fa-newspaper"></i>
                    <span>All Blogs</span>
                </a>

                {{-- Categories --}}
                <a href="{{ route('admin.categories.index') }}"
                    class="flex items-center gap-3 px-4 py-2 rounded-lg transition
                  {{ request()->routeIs('admin.categories*')
                ? 'bg-[#2F506B]/60 text-white'
                : 'text-gray-300 hover:bg-[#2F506B]/60 hover:text-white' }}">

                    <i class="fa-solid fa-tags"></i>
                    <span>Categories</span>
                </a>

                {{-- Tags --}}
                <a href="{{ route('admin.tags.index') }}"
                    class="flex items-center gap-3 px-4 py-2 rounded-lg transition
            {{ request()->routeIs('admin.tags*')
                ? 'bg-[#2F506B]/60 text-white'
                : 'text-gray-300 hover:bg-[#2F506B]/60 hover:text-white' }}">

                    <i class="fa-solid fa-tag"></i>
                    <span>Tags</span>
                </a>

            </div>
        </div>

    </nav>

</aside>
