<x-user-layout :title="__('Profile')">
    <section class="mx-auto max-w-5xl space-y-6 py-8">
        @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
            <x-panel>
                <div class="flex items-start gap-3 text-on-surface-600">
                    <x-icon icon="info" />
                    <div>
                        <p>{{ __('Your email address is not verified.') }}</p>
                        <form id="send-verification" method="POST" action="{{ route('verification.send') }}" class="mt-2">
                            @csrf
                            <button type="submit" class="text-sm text-primary-700 underline">{{ __('Send another verification link') }}</button>
                        </form>
                        @if (session('status') === 'verification-link-sent')
                            <p class="mt-2 text-sm" role="status">{{ __('A new verification link has been sent.') }}</p>
                        @endif
                    </div>
                </div>
            </x-panel>
        @endif

        <x-panel :header="__('Profile information')" :sub-header="__('Update your account name and email address.')">
            @include('profile.partials.update-profile-information-form', ['user' => $user])
        </x-panel>

        <x-panel :header="__('Update password')" :sub-header="__('Use a long, unique password to keep your account secure.')">
            @include('profile.partials.update-password-form')
        </x-panel>

        <x-panel :header="__('Two-factor authentication')" :sub-header="__('Add a second verification step when signing in.')">
            @include('profile.partials.two-factor-authentication', ['user' => $user])
        </x-panel>

        <x-panel :header="__('Delete account')" :sub-header="__('Permanently remove your account and revoke its API tokens.')">
            @include('profile.partials.delete-user-form')
        </x-panel>
    </section>
</x-user-layout>
