<div class="space-y-8">
    <x-panel
        :header="__('Create API Token')"
        :sub-header="__('API tokens allow third-party services to authenticate with this application on your behalf.')"
    >
        <form wire:submit="createApiToken" class="space-y-6">
            <div>
                <x-text-input
                    name="createApiTokenForm.name"
                    :label="__('Token Name')"
                    wire:model="createApiTokenForm.name"
                    autocomplete="off"
                    required
                />
                @error('createApiTokenForm.name')
                    <p class="mt-1 text-sm text-red-600" role="alert">{{ $message }}</p>
                @enderror
            </div>

            <fieldset>
                <legend class="text-sm font-medium text-on-surface-600">{{ __('Permissions') }}</legend>
                <div class="mt-3 grid grid-cols-1 gap-3 sm:grid-cols-2">
                    @foreach ($permissions as $permission)
                        <x-checkbox
                            :name="'create-permission-'.$loop->index"
                            :checked="in_array($permission, $createApiTokenForm['permissions'], true)"
                            :label="__(ucfirst(str_replace(':', ' ', $permission)))"
                            wire:model="createApiTokenForm.permissions"
                            :value="$permission"
                        />
                    @endforeach
                </div>
                @error('createApiTokenForm.permissions')
                    <p class="mt-1 text-sm text-red-600" role="alert">{{ $message }}</p>
                @enderror
                @error('createApiTokenForm.permissions.*')
                    <p class="mt-1 text-sm text-red-600" role="alert">{{ $message }}</p>
                @enderror
            </fieldset>

            <div class="flex items-center justify-end gap-4">
                <x-action-message on="created">{{ __('Created.') }}</x-action-message>
                <x-button type="submit">{{ __('Create API Token') }}</x-button>
            </div>
        </form>
    </x-panel>

    @if ($tokens->isNotEmpty())
        <x-panel
            :header="__('Manage API Tokens')"
            :sub-header="__('Delete any token you no longer need, or update its permissions.')"
        >
            <ul class="divide-y divide-on-surface-200">
                @foreach ($tokens as $token)
                    <li wire:key="api-token-{{ $token->id }}" class="flex flex-col gap-3 py-4 sm:flex-row sm:items-center sm:justify-between">
                        <div class="min-w-0 break-all text-sm font-medium text-on-surface-600">
                            {{ $token->name }}
                            <span class="mt-1 block text-xs font-normal text-on-surface-500">
                                {{ __('Permissions:') }} {{ implode(', ', $token->abilities ?? []) }}
                            </span>
                            @if ($token->last_used_at)
                                <span class="mt-1 block text-xs font-normal text-on-surface-500">
                                    {{ __('Last used') }} {{ $token->last_used_at->diffForHumans() }}
                                </span>
                            @else
                                <span class="mt-1 block text-xs font-normal text-on-surface-500">{{ __('Not used yet') }}</span>
                            @endif
                        </div>

                        <div class="flex shrink-0 items-center gap-4">
                            <button type="button" class="text-sm text-primary-700 underline" wire:click="manageApiTokenPermissions({{ $token->id }})">
                                {{ __('Permissions') }}
                            </button>
                            <button type="button" class="text-sm text-red-700 underline" wire:click="confirmApiTokenDeletion({{ $token->id }})">
                                {{ __('Delete') }}
                            </button>
                        </div>
                    </li>
                @endforeach
            </ul>
        </x-panel>
    @endif

    <div class="space-y-1" aria-live="polite">
        <x-action-message on="updated">{{ __('Token permissions saved.') }}</x-action-message>
        <x-action-message on="deleted">{{ __('API token deleted.') }}</x-action-message>
    </div>

    <x-dialog-modal name="displaying-token" maxWidth="xl">
        <x-slot:title>{{ __('API Token') }}</x-slot:title>
        <x-slot:content>
            <p>{{ __('Copy this token now. For your security, it will not be shown again.') }}</p>
            <x-text-input
                x-ref="plaintextToken"
                type="text"
                :value="$plainTextToken"
                readonly
                class="mt-4 w-full break-all font-mono text-sm"
                autocomplete="off"
                autocorrect="off"
                autocapitalize="off"
                spellcheck="false"
                x-on:showing-token-modal.window="$nextTick(() => $refs.plaintextToken?.select())"
            />
        </x-slot:content>
        <x-slot:footer>
            <x-secondary-button type="button" wire:click="closeTokenModal">
                {{ __('Close') }}
            </x-secondary-button>
        </x-slot:footer>
    </x-dialog-modal>

    <x-dialog-modal name="managing-api-token-permissions">
        <x-slot:title>{{ __('API Token Permissions') }}</x-slot:title>
        <x-slot:content>
            <fieldset>
                <legend class="sr-only">{{ __('Select token permissions') }}</legend>
                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                    @foreach ($permissions as $permission)
                        <x-checkbox
                            :name="'update-permission-'.$loop->index"
                            :checked="in_array($permission, $updateApiTokenForm['permissions'], true)"
                            :label="__(ucfirst(str_replace(':', ' ', $permission)))"
                            wire:model="updateApiTokenForm.permissions"
                            :value="$permission"
                        />
                    @endforeach
                </div>
                @error('updateApiTokenForm.permissions.*')
                    <p class="mt-1 text-sm text-red-600" role="alert">{{ $message }}</p>
                @enderror
            </fieldset>
        </x-slot:content>
        <x-slot:footer>
            <x-secondary-button type="button" x-on:click="$dispatch('close-modal', { name: 'managing-api-token-permissions' })">
                {{ __('Cancel') }}
            </x-secondary-button>
            <x-button type="button" wire:click="updateApiToken" wire:loading.attr="disabled">
                {{ __('Save') }}
            </x-button>
        </x-slot:footer>
    </x-dialog-modal>

    <x-confirmation-modal name="confirming-api-token-deletion">
        <x-slot:title>{{ __('Delete API Token') }}</x-slot:title>
        <x-slot:content>{{ __('Are you sure you want to delete this API token? Any application using it will lose access.') }}</x-slot:content>
        <x-slot:footer>
            <x-secondary-button type="button" x-on:click="$dispatch('close-modal', { name: 'confirming-api-token-deletion' })">
                {{ __('Cancel') }}
            </x-secondary-button>
            <x-danger-button type="button" wire:click="deleteApiToken" wire:loading.attr="disabled">
                {{ __('Delete Token') }}
            </x-danger-button>
        </x-slot:footer>
    </x-confirmation-modal>
</div>
