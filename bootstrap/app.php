<?php

use App\Http\Middleware\AssignRequestId;
use App\Http\Middleware\SetLocale;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Symfony\Component\HttpFoundation\Response;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->prepend(AssignRequestId::class);
        $middleware->web(append: [SetLocale::class]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(fn ($request, $exception) => $request->is('api/*') || $request->expectsJson());
        $exceptions->context(function (): array {
            $id = app()->bound('request') ? app('request')->attributes->get('request_id') : null;

            return is_string($id) ? ['request_id' => $id] : [];
        });
        $exceptions->respond(function (Response $response): Response {
            $id = app()->bound('request') ? app('request')->attributes->get('request_id') : null;
            if (is_string($id)) {
                $response->headers->set('X-Request-ID', $id);
            }

            return $response;
        });
    })->create();
