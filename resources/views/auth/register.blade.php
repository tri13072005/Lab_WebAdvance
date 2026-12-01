<x-user-layout :title="__('Create account')">
    <section class="mx-auto w-full max-w-xl py-8">
        <x-panel :header="__('Create account')" :sub-header="__('Join CoffeeShop to manage your profile and orders.')">
            <form method="POST" action="{{ route('register') }}" class="space-y-5">
                @csrf

                <div>
                    <x-text-input name="name" :label="__('Name')" :value="old('name')" required autofocus autocomplete="name" />
                    @error('name') <p class="mt-1 text-sm text-red-600" role="alert">{{ $message }}</p> @enderror
                </div>

                <div>
                    <x-text-input name="email" type="email" :label="__('Email')" :value="old('email')" required autocomplete="username" />
                    @error('email') <p class="mt-1 text-sm text-red-600" role="alert">{{ $message }}</p> @enderror
                </div>

                <div>
                    <x-text-input name="password" type="password" :label="__('Password')" required autocomplete="new-password" />
                    @error('password') <p class="mt-1 text-sm text-red-600" role="alert">{{ $message }}</p> @enderror
                </div>

                <div>
                    <x-text-input name="password_confirmation" type="password" :label="__('Confirm password')" required autocomplete="new-password" />
                    @error('password_confirmation') <p class="mt-1 text-sm text-red-600" role="alert">{{ $message }}</p> @enderror
                </div>

                <div class="flex flex-wrap items-center justify-between gap-4">
                    <p class="text-sm text-on-surface-500">
                        {{ __('Already registered?') }}
                        <a class="text-primary-700 underline" href="{{ route('login') }}">{{ __('Log in') }}</a>
                    </p>
                    <x-button type="submit">{{ __('Register') }}</x-button>
                </div>
            </form>
        </x-panel>
    </section>
</x-user-layout>
