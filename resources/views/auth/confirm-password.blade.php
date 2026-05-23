<x-guest-layout>
    <x-slot name="title">
        Confirm Password
    </x-slot>
    <div class="mb-4 text-sm text-white dark:text-gray-400">
        {{ __('This is a secure area of the application. Please confirm your password before continuing.') }}
    </div>

    <form method="POST" action="{{ route('password.confirm') }}">
        @csrf

        <!-- Password -->
        <div>
            <x-input-label for="password" :value="__('Password')" />

            <!-- <x-text-input id="password" class="block mt-1 w-full"
                type="password"
                name="password"
                required autocomplete="current-password" placeholder="Enter your password" /> -->
            <div class="relative" x-data="{ show: false }">
                <x-text-input id="password"
                    x-bind:type="show ? 'text' : 'password'"
                    placeholder="Enter your password"
                    name="password"
                    required autocomplete="current-password"
                    class="pr-10" />
                <button type="button" @click="show = !show" class="absolute inset-y-0 right-3 flex items-center text-gray-300 hover:text-white">
                    <svg x-show="!show" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5
                             c4.478 0 8.268 2.943 9.542 7
                             -1.274 4.057-5.064 7-9.542 7
                             -4.477 0-8.268-2.943-9.542-7z"></path>
                    </svg>
                    <svg x-show="show" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="display: none;">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19
                             c-4.478 0-8.268-2.943-9.542-7
                             a9.956 9.956 0 012.042-3.368"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6.223 6.223A9.956 9.956 0 0112 5
                             c4.478 0 8.268 2.943 9.542 7
                             a9.97 9.97 0 01-4.293 5.568"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3l18 18"></path>
                    </svg>
                </button>
            </div>

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- <div class="flex justify-end mt-4">
            <x-primary-button>
                {{ __('Confirm') }}
            </x-primary-button>
        </div> -->
        <div class="flex flex-col items-center justify-between mt-6 space-y-3">
            <button type="submit" :disabled="!canSubmit" class="text-white cursor-pointer bg-[#f9a01b] border border-white/30 rounded-lg px-12 py-2 transition-colors duration-300 opacity-50 cursor-not-allowed" :class="{ 'opacity-50 cursor-not-allowed': !canSubmit }" disabled="disabled">
                Confirm
            </button>
        </div>
    </form>
</x-guest-layout>