<x-user-layout :title="__('Verify email')">
    <section class="mx-auto w-full max-w-2xl py-8">
        <x-panel :header="__('Verify your email address')">
            <p class="text-on-surface-600">
                {{ __('Thanks for signing up. Before getting started, please verify your email address using the link we just sent. If you did not receive the email, we can send another.') }}
            </p>

            @if (session('status') === 'verification-link-sent')
                <p class="mt-4 text-sm text-on-surface-600" role="status">
                    {{ __('A new verification link has been sent to the email address in your profile.') }}
                </p>
            @endif

            <div class="mt-6 flex flex-wrap items-center gap-3">
                <form method="POST" action="{{ route('verification.send') }}">
                    @csrf
                    <x-button type="submit">{{ __('Resend verification email') }}</x-button>
                </form>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-secondary-button type="submit">{{ __('Log out') }}</x-secondary-button>
                </form>
            </div>
        </x-panel>
    </section>
</x-user-layout>
