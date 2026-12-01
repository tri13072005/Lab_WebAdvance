<?php

namespace App\Providers;

use Illuminate\Support\Facades\Gate;
use Laravel\Telescope\IncomingEntry;
use Laravel\Telescope\Telescope;
use Laravel\Telescope\TelescopeApplicationServiceProvider;

final class TelescopeServiceProvider extends TelescopeApplicationServiceProvider
{
    public function boot(): void
    {
        parent::boot();

        Telescope::filter(function (IncomingEntry $entry): bool {
            if (! $this->app->environment('local')) {
                return false;
            }

            // Telescope attaches the authenticated user's name/email to entries
            // and an Auth tag. Keep those out of this local diagnostics store.
            unset($entry->content['user']);
            $entry->tags = array_values(array_filter(
                $entry->tags,
                static fn (string $tag): bool => ! str_starts_with($tag, 'Auth:'),
            ));

            // Gate decisions are the one default watcher; omit its arguments
            // and response messages because they may contain model or user data.
            if ($entry->isGate()) {
                $entry->content['arguments'] = [];
                $entry->content['message'] = null;
            }

            return true;
        });

        $this->hideSensitiveRequestDetails();
    }

    protected function gate(): void
    {
        Gate::define('viewTelescope', fn (mixed $user = null): bool => $this->app->environment('local'));
    }

    private function hideSensitiveRequestDetails(): void
    {
        Telescope::hideRequestParameters([
            '_token',
            'password',
            'password_confirmation',
            'current_password',
            'token',
            'access_token',
            'refresh_token',
            'api_key',
            'client_secret',
            'card_number',
            'cvv',
            'cvc',
            'email',
            'phone',
            'address',
        ]);

        Telescope::hideRequestHeaders([
            'authorization',
            'proxy-authorization',
            'cookie',
            'set-cookie',
            'x-api-key',
            'x-csrf-token',
            'x-xsrf-token',
        ]);
    }
}
