<x-guest-layout>
    <x-slot name="title">
        Enter your email to reset password
    </x-slot>
    <div class="mb-4 text-gray-200 text-sm leading-relaxed">
        {{ __('Forgot your password? No problem. Just enter your email below and we will send you a reset link.') }}
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus placeholder="Enter your email" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- <div class="flex items-center justify-end mt-4">
            <x-primary-button>
                {{ __('Email Password Reset Link') }}
            </x-primary-button>
        </div> -->
        <div class="flex flex-col items-center justify-between mt-6 space-y-3">
            <button class="text-white cursor-pointer bg-[#f9a01b] border border-white/30 rounded-lg px-12 py-2 transition-colors duration-300">
                Send Password Reset Link
            </button>
            <!-- Back to Login -->
            <p class="text-gray-200 text-sm">
                Remember your password?
                <a href="/login" class="text-[#fc9803] hover:text-[#fc9803] transition underline underline-offset-2">
                    Log in
                </a>
            </p>
        </div>
    </form>
</x-guest-layout>