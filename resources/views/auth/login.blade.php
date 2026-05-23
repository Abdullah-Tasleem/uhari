<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />
    <x-slot name="title">
        Login to your account
    </x-slot>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="Enter your email" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" class="block text-white font-medium my-2" />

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

        <!-- Remember Me -->
        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded dark:bg-gray-900 border-gray-300 dark:border-gray-700 text-indigo-600 shadow-sm focus:ring-indigo-500 dark:focus:ring-indigo-600 dark:focus:ring-offset-gray-800" name="remember">
                <span class="ms-2 space-x-2 text-gray-200 dark:text-gray-400">{{ __('Remember me') }}</span>
            </label>
        </div>

        <div class="flex flex-col items-center justify-between space-y-3">
            <button class="text-white cursor-pointer bg-[#f9a01b] border border-white/30 rounded-lg px-12 py-2 transition-colors duration-300 mt-6">
                Log in
            </button>
            <a href="/forgot-password" class="text-sm text-[#fc9803] hover:text-[#fc9803] transition">
                Forgot password?
            </a>
            <p class="text-gray-200 text-sm">
                Don't have an account?
                <a href="/register" class="text-[#fc9803] hover:text-[#fc9803] transition underline underline-offset-2">
                    Register
                </a>
            </p>
            <!-- Email Verification Resend Link - Only visible when email is not verified -->
            <div x-show="emailNotVerified" class="text-gray-200 text-sm mt-2 text-center" style="display: none;">
                <p class="mb-2">Didn't receive verification email?</p>
                <button type="button" @click="resendVerificationEmail()" class="text-[#fc9803] hover:text-[#fc9803] transition underline underline-offset-2 disabled:text-gray-400 cursor-pointer disabled:no-underline disabled:cursor-not-allowed" :disabled="resending">
                    <span x-show="!resending">Resend Verification Email</span>
                    <span x-show="resending" style="display: none;">Sending...</span>
                </button>
            </div>
        </div>

        <!-- <div class="flex items-center justify-end mt-4">
            @if (Route::has('password.request'))
            <a class="underline text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-gray-800" href="{{ route('password.request') }}">
                {{ __('Forgot your password?') }}
            </a>
            @endif

            <x-primary-button class="ms-3">
                {{ __('Log in') }}
            </x-primary-button>
        </div> -->
    </form>
</x-guest-layout>