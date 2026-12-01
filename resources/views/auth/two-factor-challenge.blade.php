<x-user-layout :title="__('Two-factor authentication')">
    <section class="mx-auto w-full max-w-xl py-8" x-data="{ recovery: false }">
        <x-panel :header="__('Two-factor authentication')">
            <p class="mb-5 text-sm text-on-surface-600" x-show="! recovery">
                {{ __('Enter the authentication code from your authenticator app to continue.') }}
            </p>
            <p class="mb-5 text-sm text-on-surface-600" x-cloak x-show="recovery">
                {{ __('Enter one of your recovery codes to continue.') }}
            </p>

            <form method="POST" action="{{ route('two-factor.login') }}" class="space-y-5">
                @csrf

                <div x-show="! recovery">
                    <x-text-input name="code" type="text" :label="__('Authentication code')" inputmode="numeric" autocomplete="one-time-code" autofocus x-ref="code" x-bind:disabled="recovery" />
                    @error('code') <p class="mt-1 text-sm text-red-600" role="alert">{{ $message }}</p> @enderror
                </div>
                <div x-cloak x-show="recovery">
                    <x-text-input name="recovery_code" type="text" :label="__('Recovery code')" autocomplete="one-time-code" x-ref="recoveryCode" x-bind:disabled="! recovery" />
                    @error('recovery_code') <p class="mt-1 text-sm text-red-600" role="alert">{{ $message }}</p> @enderror
                </div>

                <div class="flex flex-wrap items-center justify-between gap-4">
                    <button
                        type="button"
                        class="text-sm text-primary-700 underline"
                        x-on:click="recovery = ! recovery; $nextTick(() => recovery ? $refs.recoveryCode?.focus() : $refs.code?.focus())"
                    >
                        <span x-show="! recovery">{{ __('Use a recovery code') }}</span>
                        <span x-cloak x-show="recovery">{{ __('Use an authentication code') }}</span>
                    </button>
                    <x-button type="submit">{{ __('Log in') }}</x-button>
                </div>
            </form>
        </x-panel>
    </section>
</x-user-layout>
