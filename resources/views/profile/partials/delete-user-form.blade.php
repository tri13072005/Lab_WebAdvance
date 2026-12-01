<section>
    <p class="mb-4 text-sm text-on-surface-500">
        {{ __('Deleting your account is permanent. Enter your password to confirm. All personal API tokens will also be revoked.') }}
    </p>

    <x-danger-button type="button" x-on:click="$dispatch('open-modal', 'confirm-user-deletion')">
        {{ __('Delete account') }}
    </x-danger-button>

    <x-dialog-modal name="confirm-user-deletion" maxWidth="xl" :show="$errors->userDeletion->isNotEmpty()">
        <x-slot:title>{{ __('Confirm account deletion') }}</x-slot:title>
        <x-slot:content>
            <p>{{ __('This action cannot be undone. Enter your password to permanently delete your account.') }}</p>
            <form id="delete-user-form" method="POST" action="{{ route('profile.destroy') }}" class="mt-5">
                @csrf
                @method('delete')
                <x-text-input name="password" type="password" :label="__('Password')" autocomplete="current-password" required />
                @error('password', 'userDeletion') <p class="mt-1 text-sm text-red-600" role="alert">{{ $message }}</p> @enderror
            </form>
        </x-slot:content>
        <x-slot:footer>
            <x-secondary-button type="button" x-on:click="$dispatch('close-modal', 'confirm-user-deletion')">
                {{ __('Cancel') }}
            </x-secondary-button>
            <x-danger-button type="submit" form="delete-user-form">
                {{ __('Delete account') }}
            </x-danger-button>
        </x-slot:footer>
    </x-dialog-modal>
</section>
