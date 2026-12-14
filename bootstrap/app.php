<?php

use App\Http\Middleware\AuthenticateCustomerToken;
use App\Http\Middleware\EnsurePropertyScope;
use App\Http\Middleware\HandleSeoRedirects;
use App\Support\ModuleAutoloader;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Exceptions\ThrottleRequestsException;
use Illuminate\Http\Request;
use Illuminate\Session\TokenMismatchException;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

ModuleAutoloader::register();

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->prepend(HandleSeoRedirects::class);
        $middleware->alias([
            'property.scope' => EnsurePropertyScope::class,
            'auth.customer' => AuthenticateCustomerToken::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request, \Throwable $e): bool => $request->is('api/*') || $request->expectsJson(),
        );

        $exceptions->render(function (\Throwable $e, Request $request) {
            if ($request->is('api/*') || $request->expectsJson()) {
                return null;
            }
            if ($e instanceof ValidationException || $e instanceof AuthenticationException) {
                return null;
            }
            if ($e instanceof TokenMismatchException && view()->exists('errors.419')) {
                return response()->view('errors.419', ['exception' => $e], 419);
            }
            if ($e instanceof ModelNotFoundException && view()->exists('errors.404')) {
                return response()->view('errors.404', ['exception' => $e], 404);
            }
            if ($e instanceof AuthorizationException && view()->exists('errors.403')) {
                return response()->view('errors.403', ['exception' => $e], 403);
            }
            if ($e instanceof ThrottleRequestsException && view()->exists('errors.429')) {
                return response()->view('errors.429', ['exception' => $e], 429, $e->getHeaders());
            }
            if ($e instanceof HttpExceptionInterface) {
                $status = $e->getStatusCode();
                $view = match (true) {
                    view()->exists("errors.{$status}") => "errors.{$status}",
                    $status >= 500 && view()->exists('errors.500') => 'errors.500',
                    view()->exists('errors.404') => 'errors.404',
                    default => null,
                };

                if ($view !== null) {
                    return response()->view($view, ['exception' => $e], $status, $e->getHeaders());
                }
            }
            if (! config('app.debug') && view()->exists('errors.500')) {
                return response()->view('errors.500', ['exception' => $e], 500);
            }

            return null;
        });
    })->create();