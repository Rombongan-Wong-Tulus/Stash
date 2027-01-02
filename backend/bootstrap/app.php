<?php

use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        apiPrefix: 'v1',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('v1/*') || $request->expectsJson()
        );

        // Semua error di /v1 memakai bentuk yang sama: { "message": "...", "errors": ... }
        $exceptions->render(function (Throwable $e, Request $request) {
            if (! $request->is('v1/*')) {
                return null;
            }

            return match (true) {
                $e instanceof ValidationException => response()->json([
                    'message' => 'Data tidak valid.',
                    'errors' => $e->errors(),
                ], 422),

                $e instanceof AuthenticationException => response()->json([
                    'message' => 'Belum login.',
                    'errors' => null,
                ], 401),

                $e instanceof AuthorizationException => response()->json([
                    'message' => 'Anda tidak punya akses ke data ini.',
                    'errors' => null,
                ], 403),

                $e instanceof ModelNotFoundException, $e instanceof NotFoundHttpException => response()->json([
                    'message' => 'Data tidak ditemukan.',
                    'errors' => null,
                ], 404),

                $e instanceof HttpException => response()->json([
                    'message' => $e->getMessage() ?: 'Terjadi kesalahan.',
                    'errors' => null,
                ], $e->getStatusCode()),

                default => null,
            };
        });
    })
    ->create();
