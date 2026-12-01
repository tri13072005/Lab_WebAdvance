<x-user-layout :title="__('Log in')">
    <section class="mx-auto w-full max-w-xl py-8">
        <x-panel :header="__('Log in')" :sub-header="__('Welcome back. Sign in to your CoffeeShop account.')">
            @if (session('status'))
                <p class="mb-4 rounded-md bg-primary-50 px-4 py-3 text-sm text-on-surface-600" role="status">
                    {{ __('Your password has been reset. You can now sign in with your new password.') }}
                </p>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf

                <div>
                    <x-text-input name="email" type="email" :label="__('Email')" :value="old('email')" required autofocus autocomplete="username" />
                    @error('email') <p class="mt-1 text-sm text-red-600" role="alert">{{ $message }}</p> @enderror
                </div>

                <div>
                    <x-text-input name="password" type="password" :label="__('Password')" required autocomplete="current-password" />
                    @error('password') <p class="mt-1 text-sm text-red-600" role="alert">{{ $message }}</p> @enderror
                </div>

                <div class="flex flex-wrap items-center justify-between gap-4">
                    <x-checkbox name="remember" value="1" :label="__('Remember me')" />
                    <a class="text-sm text-primary-700 underline" href="{{ route('password.request') }}">{{ __('Forgot your password?') }}</a>
                </div>

                <div class="flex flex-wrap items-center justify-between gap-4">
                    <p class="text-sm text-on-surface-500">
                        {{ __('New to CoffeeShop?') }}
                        <a class="text-primary-700 underline" href="{{ route('register') }}">{{ __('Create an account') }}</a>
                    </p>
                    <x-button type="submit">{{ __('Log in') }}</x-button>
                </div>
            </form>
        </x-panel>
    </section>
</x-user-layout>
