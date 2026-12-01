<section class="space-y-4" x-data="{ showRecoveryCodes: false }">
    @if (! $user->hasEnabledTwoFactorAuthentication())
        @if ($user->two_factor_secret)
            <div class="space-y-4">
                <p class="text-sm text-on-surface-600">
                    {{ __('Scan this QR code with an authenticator app, then enter the generated code to finish enabling two-factor authentication.') }}
                </p>

                <div class="inline-block bg-white p-4" aria-label="{{ __('Two-factor setup QR code') }}">
                    {!! $user->twoFactorQrCodeSvg() !!}
                </div>

                <p class="break-all text-sm text-on-surface-600">
                    <span class="font-semibold">{{ __('Setup key') }}:</span>
                    <code>{{ decrypt($user->two_factor_secret) }}</code>
                </p>

                <form method="POST" action="{{ route('two-factor.confirm') }}" class="space-y-4">
                    @csrf
                    <div>
                        <x-text-input name="code" type="text" :label="__('Authentication code')" inputmode="numeric" autocomplete="one-time-code" required />
                        @error('code') <p class="mt-1 text-sm text-red-600" role="alert">{{ $message }}</p> @enderror
                    </div>
                    <x-button type="submit">{{ __('Confirm and enable') }}</x-button>
                </form>
            </div>
        @else
            <p class="text-sm text-on-surface-600">{{ __('Two-factor authentication is currently disabled.') }}</p>
            <form method="POST" action="{{ route('two-factor.enable') }}">
                @csrf
                <x-button type="submit">{{ __('Enable two-factor authentication') }}</x-button>
            </form>
        @endif
    @else
        <p class="text-sm text-on-surface-600">{{ __('Two-factor authentication is enabled for your account.') }}</p>
        @if (session('status') === 'two-factor-authentication-confirmed')
            <p class="text-sm text-primary-700" role="status">{{ __('Two-factor authentication is now active.') }}</p>
        @endif

        <div>
            <button type="button" class="text-sm text-primary-700 underline" x-on:click="showRecoveryCodes = ! showRecoveryCodes">
                <span x-show="! showRecoveryCodes">{{ __('Show recovery codes') }}</span>
                <span x-cloak x-show="showRecoveryCodes">{{ __('Hide recovery codes') }}</span>
            </button>
            <div x-cloak x-show="showRecoveryCodes" class="mt-3 space-y-3">
                <p class="text-sm text-on-surface-500">{{ __('Store these codes somewhere safe. Each code can be used once if you lose access to your authenticator.') }}</p>
                <ul class="space-y-1 rounded-md bg-background p-4 font-mono text-sm text-on-surface-600">
                    @foreach ($user->recoveryCodes() as $code)
                        <li>{{ $code }}</li>
                    @endforeach
                </ul>
                <form method="POST" action="{{ route('two-factor.recovery-codes') }}">
                    @csrf
                    <x-secondary-button type="submit">{{ __('Regenerate recovery codes') }}</x-secondary-button>
                </form>
            </div>
        </div>

        <form method="POST" action="{{ route('two-factor.disable') }}">
            @csrf
            @method('delete')
            <x-danger-button type="submit">{{ __('Disable two-factor authentication') }}</x-danger-button>
        </form>
    @endif
</section>
