<?php

use App\Enums\ApiErrorCode;
use App\Exceptions\ClientApiException;
use App\Http\Responses\ApiErrorResponse;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Exceptions\ThrottleRequestsException;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'admin' => \App\Http\Middleware\AdminMiddleware::class,
        ]);

        // Trust reverse proxy / load balancer IPs so request()->ip() and
        // secure-cookie detection stay correct. Empty value trusts nothing.
        $trustedProxies = array_filter(array_map(
            fn (string $ip): string => trim($ip),
            explode(',', (string) env('TRUSTED_PROXIES', ''))
        ));

        if ($trustedProxies !== []) {
            $middleware->trustProxies(at: $trustedProxies);
        }

        $middleware->appendToGroup('web', [
            \App\Http\Middleware\SetLocale::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Client API consumers always receive the canonical JSON envelope,
        // never Laravel's default error pages or bare {message} payloads.
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request): bool => $request->is('api/*') || $request->expectsJson()
        );

        $exceptions->render(function (ClientApiException $exception, Request $request): ?\Illuminate\Http\JsonResponse {
            if (! $request->is('api/*')) {
                return null;
            }

            return ApiErrorResponse::make($exception->httpCode, $exception->errorCode, $exception->getMessage());
        });

        $exceptions->render(function (AuthenticationException $exception, Request $request): ?\Illuminate\Http\JsonResponse {
            if (! $request->is('api/*')) {
                return null;
            }

            return ApiErrorResponse::make(401, ApiErrorCode::AUTH_REQUIRED, 'Authentication required.');
        });

        $exceptions->render(function (ThrottleRequestsException $exception, Request $request): ?\Illuminate\Http\JsonResponse {
            if (! $request->is('api/*')) {
                return null;
            }

            return ApiErrorResponse::make(429, ApiErrorCode::RATE_LIMITED, 'Too many requests.');
        });

        $exceptions->render(function (NotFoundHttpException $exception, Request $request): ?\Illuminate\Http\JsonResponse {
            if (! $request->is('api/*')) {
                return null;
            }

            return ApiErrorResponse::make(404, ApiErrorCode::NOT_FOUND, 'Resource not found.');
        });
    })->create();
