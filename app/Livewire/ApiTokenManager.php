<?php

namespace App\Livewire;

use App\Models\User;
use Illuminate\Validation\Rule;
use Laravel\Sanctum\PersonalAccessToken;
use Livewire\Component;

class ApiTokenManager extends Component
{
    private const PERMISSIONS = [
        'categories:read',
        'categories:create',
        'categories:update',
        'categories:delete',
        'products:read',
        'products:create',
        'products:update',
        'products:delete',
    ];

    /** @var array{name: string, permissions: array<int, string>} */
    public array $createApiTokenForm = [
        'name' => '',
        'permissions' => ['categories:read', 'products:read'],
    ];

    public ?string $plainTextToken = null;

    public ?int $managingTokenId = null;

    /** @var array{permissions: array<int, string>} */
    public array $updateApiTokenForm = [
        'permissions' => [],
    ];

    public ?int $apiTokenIdBeingDeleted = null;

    public function mount(): void
    {
        $this->createApiTokenForm['permissions'] = ['categories:read', 'products:read'];
    }

    public function createApiToken(): void
    {
        $validated = $this->validate([
            'createApiTokenForm.name' => ['required', 'string', 'max:255'],
            'createApiTokenForm.permissions' => ['array'],
            'createApiTokenForm.permissions.*' => ['string', Rule::in(self::PERMISSIONS)],
        ], [], [
            'createApiTokenForm.name' => __('token name'),
        ]);

        $abilities = $this->validPermissions($validated['createApiTokenForm']['permissions'] ?? []);
        $token = $this->authenticatedUser()->createToken($validated['createApiTokenForm']['name'], $abilities);

        // Sanctum's current bearer-token format is "id|secret"; keep the whole
        // plaintext value so the copied credential can be used as a Bearer token.
        $this->plainTextToken = $token->plainTextToken;
        $this->createApiTokenForm = [
            'name' => '',
            'permissions' => ['categories:read', 'products:read'],
        ];

        $this->dispatch('open-modal', name: 'displaying-token');
        $this->dispatch('showing-token-modal');
        $this->dispatch('created');
    }

    public function manageApiTokenPermissions(int $tokenId): void
    {
        $token = $this->ownedToken($tokenId);

        $this->managingTokenId = $token->getKey();
        $this->updateApiTokenForm['permissions'] = $this->validPermissions($token->abilities ?? []);
        $this->resetValidation('updateApiTokenForm.permissions');

        $this->dispatch('open-modal', name: 'managing-api-token-permissions');
    }

    public function updateApiToken(): void
    {
        if ($this->managingTokenId === null) {
            abort(404);
        }

        $validated = $this->validate([
            'updateApiTokenForm.permissions' => ['array'],
            'updateApiTokenForm.permissions.*' => ['string', Rule::in(self::PERMISSIONS)],
        ]);

        $token = $this->ownedToken($this->managingTokenId);
        $token->forceFill([
            'abilities' => $this->validPermissions($validated['updateApiTokenForm']['permissions'] ?? []),
        ])->save();

        $this->managingTokenId = null;
        $this->dispatch('close-modal', name: 'managing-api-token-permissions');
        $this->dispatch('updated');
    }

    public function confirmApiTokenDeletion(int $tokenId): void
    {
        $token = $this->ownedToken($tokenId);
        $this->apiTokenIdBeingDeleted = $token->getKey();

        $this->dispatch('open-modal', name: 'confirming-api-token-deletion');
    }

    public function closeTokenModal(): void
    {
        $this->plainTextToken = null;
        $this->dispatch('close-modal', name: 'displaying-token');
    }

    public function deleteApiToken(): void
    {
        if ($this->apiTokenIdBeingDeleted === null) {
            abort(404);
        }

        $this->ownedToken($this->apiTokenIdBeingDeleted)->delete();
        $this->apiTokenIdBeingDeleted = null;

        if ($this->managingTokenId !== null && ! $this->authenticatedUser()->tokens()->whereKey($this->managingTokenId)->exists()) {
            $this->managingTokenId = null;
        }

        $this->dispatch('close-modal', name: 'confirming-api-token-deletion');
        $this->dispatch('deleted');
    }

    public function render()
    {
        $user = $this->authenticatedUser();

        return view('livewire.api-token-manager', [
            'permissions' => self::PERMISSIONS,
            'tokens' => $user->tokens()->latest('id')->get(),
        ]);
    }

    /** @param  array<int, mixed>  $permissions
     * @return array<int, string>
     */
    private function validPermissions(array $permissions): array
    {
        $permissions = array_filter($permissions, 'is_string');

        return array_values(array_unique(array_intersect(self::PERMISSIONS, $permissions)));
    }

    private function ownedToken(int $tokenId): PersonalAccessToken
    {
        return $this->authenticatedUser()->tokens()->whereKey($tokenId)->firstOrFail();
    }

    private function authenticatedUser(): User
    {
        $user = auth()->user();

        abort_unless($user instanceof User, 403);

        return $user;
    }
}
