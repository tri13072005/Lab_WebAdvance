<form method="POST" action="{{ route('user-password.update') }}" class="space-y-5">
    @csrf
    @method('put')

    <div>
        <x-text-input name="current_password" type="password" :label="__('Current password')" required autocomplete="current-password" />
        @error('current_password', 'updatePassword') <p class="mt-1 text-sm text-red-600" role="alert">{{ $message }}</p> @enderror
    </div>

    <div>
        <x-text-input name="password" type="password" :label="__('New password')" required autocomplete="new-password" />
        @error('password', 'updatePassword') <p class="mt-1 text-sm text-red-600" role="alert">{{ $message }}</p> @enderror
    </div>

    <div>
        <x-text-input name="password_confirmation" type="password" :label="__('Confirm new password')" required autocomplete="new-password" />
        @error('password_confirmation', 'updatePassword') <p class="mt-1 text-sm text-red-600" role="alert">{{ $message }}</p> @enderror
    </div>

    <div class="flex flex-wrap items-center gap-4">
        <x-button type="submit">{{ __('Save password') }}</x-button>
        @if (session('status') === 'password-updated')
            <span class="text-sm text-on-surface-500" role="status">{{ __('Password updated.') }}</span>
        @endif
    </div>
</form>
