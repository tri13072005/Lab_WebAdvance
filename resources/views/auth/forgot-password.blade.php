<x-user-layout :title="__('Forgot password')">
    <section class="mx-auto w-full max-w-xl py-8">
        <x-panel :header="__('Forgot your password?')" :sub-header="__('Enter the email address on your account and we will send you a password reset link.')">
            @if (session('status'))
                <p class="mb-4 rounded-md bg-primary-50 px-4 py-3 text-sm text-on-surface-600" role="status">
                    {{ __('If an account matches that email address, we have sent a password reset link.') }}
                </p>
            @endif

            <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
                @csrf
                <div>
                    <x-text-input name="email" type="email" :label="__('Email')" :value="old('email')" required autofocus autocomplete="username" />
                    @error('email') <p class="mt-1 text-sm text-red-600" role="alert">{{ $message }}</p> @enderror
                </div>
                <div class="flex items-center justify-between gap-4">
                    <a class="text-sm text-primary-700 underline" href="{{ route('login') }}">{{ __('Back to log in') }}</a>
                    <x-button type="submit">{{ __('Email password reset link') }}</x-button>
                </div>
            </form>
        </x-panel>
    </section>
</x-user-layout>
