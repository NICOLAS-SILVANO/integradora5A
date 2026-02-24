<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * The path to the "home" route for your application.
     *
     * @var string
     */
    public const HOME = '/inicio';

    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Inicialización de servicios de la aplicación
     */
    public function boot(): void
    {
        // Forzar HTTPS cuando se usa ngrok en desarrollo local
        if (config('app.env') === 'local' && request()->header('X-Forwarded-Proto') === 'https') {
            URL::forceScheme('https');
        }

        $this->configureRateLimiting();
    }

    /**
     * Configura los limitadores de tasa (rate limiting)
     * Para prevenir abuso y ataques de fuerza bruta
     */
    protected function configureRateLimiting(): void
    {
        // Limitar requests generales en rutas web (60/minuto por defecto)
        RateLimiter::for('web', function (Request $request) {
            return Limit::perMinute(env('THROTTLE_WEB_LIMIT', 60))
                ->by($request->user()?->id ?: $request->ip())
                ->response(function (Request $request, array $headers) {
                    return response('Demasiadas solicitudes. Por favor, intenta más tarde.', 429, $headers);
                });
        });

        // Limitar requests de API (60/minuto por defecto)
        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(env('THROTTLE_API_LIMIT', 60))
                ->by($request->user()?->id ?: $request->ip());
        });

        // Limitar intentos de login/registro (5 intentos/minuto)
        RateLimiter::for('auth', function (Request $request) {
            return Limit::perMinutes(
                env('LOGIN_THROTTLE_DECAY_MINUTES', 1),
                env('LOGIN_THROTTLE_MAX_ATTEMPTS', 5)
            )->by($request->ip())
                ->response(function (Request $request, array $headers) {
                    return response('Demasiados intentos. Por favor, espera un momento.', 429, $headers);
                });
        });
    }
}
