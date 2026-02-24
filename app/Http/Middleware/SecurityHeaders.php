<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Middleware de Seguridad HTTP
 *
 * Agrega headers de seguridad a todas las respuestas para proteger
 * contra ataques comunes (clickjacking, XSS, MIME sniffing, etc.)
 */
class SecurityHeaders
{
    /**
     * Procesa la petición y agrega headers de seguridad a la respuesta
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Headers básicos de seguridad para todos los navegadores
        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');

        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('X-XSS-Protection', '1; mode=block');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');

        // Restringir permisos del navegador (cámara, micrófono, geolocalización)
        $response->headers->set('Permissions-Policy', 'geolocation=(), microphone=(), camera=()');

        // Content Security Policy (CSP) - solo en producción para no afectar desarrollo
        if (app()->environment('production')) {
            $response->headers->set('Content-Security-Policy',
                "default-src 'self'; ".
                "script-src 'self' 'unsafe-inline' 'unsafe-eval' https://cdn.jsdelivr.net; ".
                "style-src 'self' 'unsafe-inline' https://fonts.googleapis.com; ".
                "font-src 'self' https://fonts.gstatic.com; ".
                "img-src 'self' data: https:; ".
                "connect-src 'self'"
            );
        }

        // HSTS: fuerza HTTPS en producción (solo si ya está usando HTTPS)
        if (app()->environment('production') && $request->secure()) {
            $response->headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
        }

        return $response;
    }
}
