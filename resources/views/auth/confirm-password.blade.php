<x-user-layout :title="__('Confirm password')">
    <section class="mx-auto w-full max-w-xl py-8">
        <x-panel :header="__('Confirm password')" :sub-header="__('This is a secure area. Please confirm your password before continuing.')">
            <form method="POST" action="{{ route('password.confirm') }}" class="space-y-5">
                @csrf
                <div>
                    <x-text-input name="password" type="password" :label="__('Password')" required autofocus autocomplete="current-password" />
                    @error('password') <p class="mt-1 text-sm text-red-600" role="alert">{{ $message }}</p> @enderror
                </div>
                <div class="flex justify-end">
                    <x-button type="submit">{{ __('Confirm') }}</x-button>
                </div>
            </form>
        </x-panel>
    </section>
</x-user-layout>
