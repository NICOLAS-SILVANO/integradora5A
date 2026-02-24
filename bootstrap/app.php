<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

/**
 * Configuración principal de la aplicación Laravel
 * Define routing, middleware y manejo de excepciones
 */
return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->encryptCookies(except: []);

        // Aplicar headers de seguridad a todas las respuestas
        $middleware->append(\App\Http\Middleware\SecurityHeaders::class);

        // Prevenir caché del navegador en rutas web (excepto assets)
        $middleware->web(append: [
            \App\Http\Middleware\PreventBackHistory::class,
        ]);

        // Activar rate limiting para rutas API (60 peticiones por minuto)
        // Esto previene abuso sin requerir autenticación
        $middleware->throttleApi();

        // Registrar alias de middleware personalizados
        $middleware->alias([
            'prevent.back' => \App\Http\Middleware\PreventBackHistory::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Registrar todas las excepciones con contexto completo en los logs
        $exceptions->report(function (Throwable $e) {
            // Integración opcional con Sentry para monitoreo de errores
            if (app()->bound('sentry')) {
                app('sentry')->captureException($e);
            }

            Log::error('Exception captured', [
                'exception' => get_class($e),
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'url' => request()->fullUrl(),
                'user_id' => auth()->id(),
                'ip' => request()->ip(),
            ]);
        });

        // Manejo personalizado de errores 404 (página no encontrada)
        $exceptions->renderable(function (NotFoundHttpException $e, Request $request) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Recurso no encontrado',
                    'error' => 'NOT_FOUND',
                ], 404);
            }

            return response()->view('errors.404', [], 404);
        });

        // Manejo de otros errores HTTP (500, 403, etc.)
        $exceptions->renderable(function (HttpException $e, Request $request) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => $e->getMessage() ?: 'Error del servidor',
                    'error' => 'HTTP_ERROR',
                ], $e->getStatusCode());
            }
        });

        // En producción: mostrar página de error genérica sin detalles técnicos
        $exceptions->renderable(function (Throwable $e, Request $request) {
            if (app()->environment('production') && ! $request->expectsJson()) {
                return response()->view('errors.500', [], 500);
            }
        });
    })->create();
