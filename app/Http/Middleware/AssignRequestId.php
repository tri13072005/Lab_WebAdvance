<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

final class AssignRequestId
{
    private const HEADER = 'X-Request-ID';

    public function handle(Request $request, Closure $next): Response
    {
        $requestId = $this->requestIdFrom($request) ?? (string) Str::uuid();

        $request->attributes->set('request_id', $requestId);
        Log::shareContext(['request_id' => $requestId]);

        try {
            /** @var Response $response */
            $response = $next($request);
            $response->headers->set(self::HEADER, $requestId);

            return $response;
        } finally {
            // Long-lived workers must not carry one request's ID into another.
            // The exception handler can still read the ID from request attributes.
            Log::withoutContext(['request_id']);
        }
    }

    private function requestIdFrom(Request $request): ?string
    {
        $candidate = $request->header(self::HEADER);

        if (! is_string($candidate)) {
            return null;
        }

        $candidate = trim($candidate);

        // Keep the value safe for response headers and log lines. This ID is for
        // correlation only and is never used as an authorization credential.
        return preg_match('/\A[a-zA-Z0-9][a-zA-Z0-9._-]{0,127}\z/D', $candidate)
            ? $candidate
            : null;
    }
}
