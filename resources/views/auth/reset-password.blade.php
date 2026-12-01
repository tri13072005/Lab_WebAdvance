<x-user-layout :title="__('Reset password')">
    <section class="mx-auto w-full max-w-xl py-8">
        <x-panel :header="__('Reset password')" :sub-header="__('Choose a new password for your account.')">
            <form method="POST" action="{{ route('password.update') }}" class="space-y-5">
                @csrf
                <input type="hidden" name="token" value="{{ request()->route('token') }}">

                <div>
                    <x-text-input name="email" type="email" :label="__('Email')" :value="old('email', request('email'))" required autofocus autocomplete="username" />
                    @error('email') <p class="mt-1 text-sm text-red-600" role="alert">{{ $message }}</p> @enderror
                </div>

                <div>
                    <x-text-input name="password" type="password" :label="__('New password')" required autocomplete="new-password" />
                    @error('password') <p class="mt-1 text-sm text-red-600" role="alert">{{ $message }}</p> @enderror
                </div>

                <div>
                    <x-text-input name="password_confirmation" type="password" :label="__('Confirm new password')" required autocomplete="new-password" />
                    @error('password_confirmation') <p class="mt-1 text-sm text-red-600" role="alert">{{ $message }}</p> @enderror
                </div>

                <div class="flex justify-end">
                    <x-button type="submit">{{ __('Reset password') }}</x-button>
                </div>
            </form>
        </x-panel>
    </section>
</x-user-layout>
