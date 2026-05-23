<x-guest-layout>
    <x-slot name="title">
        Create your account
    </x-slot>
    <form method="POST" action="{{ route('register') }}"
        x-data="{
        first_name: '',
        last_name: '',
        email: '',
        password: '',
        password_confirmation: '',

        get canSubmit() {
            return this.first_name &&
                   this.last_name &&
                   this.email &&
                   this.password &&
                   this.password_confirmation &&
                   this.password === this.password_confirmation;
        }
        }">
        @csrf

        <!--First Name -->
        <div>
            <x-input-label for="first_name" :value="__('First Name')" />
            <x-text-input id="first_name" x-model="first_name" class="block mt-1 w-full" type="text" name="first_name" :value="old('first_name')" required autofocus autocomplete="first_name" placeholder="Enter your first name" />
            <x-input-error :messages="$errors->get('first_name')" class="mt-2" />
        </div>
        <!--Last Name -->
        <div>
            <x-input-label for="last_name" :value="__('Last Name')" />
            <x-text-input id="last_name" x-model="last_name" class="block mt-1 w-full" type="text" name="last_name" :value="old('last_name')" required autofocus autocomplete="last_name" placeholder="Enter your last name" />
            <x-input-error :messages="$errors->get('last_name')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div class="mt-4">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" x-model="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" placeholder="Enter your email" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <div class="relative" x-data="{ show: false }">
                <x-text-input id="password" class="block mt-1 w-full pr-10"
                    x-bind:type="show ? 'text' : 'password'"
                    name="password"
                    x-model="password"
                    required autocomplete="new-password" placeholder="Enter your password" />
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

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />

            <div class="relative" x-data="{ show: false }">
                <x-text-input id="password_confirmation" class="block mt-1 w-full pr-10"
                    x-bind:type="show ? 'text' : 'password'"
                    x-model="password_confirmation"
                    name="password_confirmation" required autocomplete="new-password" placeholder="Confirm your password" />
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

            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex flex-col items-center justify-between mt-6">
            <button
                type="submit"
                :disabled="!canSubmit"
                class="text-white bg-[#f9a01b] border border-white/30 rounded-lg px-12 py-2 transition-colors duration-300"
                :class="canSubmit
        ? 'opacity-100 cursor-pointer'
        : 'opacity-50 cursor-not-allowed'">
                Register
            </button>
            <a href="/login" class="text-sm text-[#fc9803] hover:text-[#fc9803] transition mt-4">
                Already registered?
            </a>
        </div>

        <!-- <div class="flex items-center justify-end mt-4">
            <a class="underline text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-gray-800" href="{{ route('login') }}">
                {{ __('Already registered?') }}
            </a>

            <x-primary-button class="ms-4">
                {{ __('Register') }}
            </x-primary-button>
        </div> -->
    </form>
</x-guest-layout>