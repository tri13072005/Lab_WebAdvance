<form method="POST" action="{{ route('user-profile-information.update') }}" class="space-y-5">
    @csrf
    @method('put')

    <div>
        <x-text-input name="name" :label="__('Name')" :value="old('name', $user->name)" required autocomplete="name" />
        @error('name', 'updateProfileInformation') <p class="mt-1 text-sm text-red-600" role="alert">{{ $message }}</p> @enderror
    </div>

    <div>
        <x-text-input name="email" type="email" :label="__('Email')" :value="old('email', $user->email)" required autocomplete="username" />
        @error('email', 'updateProfileInformation') <p class="mt-1 text-sm text-red-600" role="alert">{{ $message }}</p> @enderror
    </div>

    <div class="flex flex-wrap items-center gap-4">
        <x-button type="submit">{{ __('Save') }}</x-button>
        @if (session('status') === 'profile-information-updated')
            <span class="text-sm text-on-surface-500" role="status">{{ __('Saved.') }}</span>
        @endif
    </div>
</form>
