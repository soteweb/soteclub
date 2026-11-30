<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SecurityAndCloudflareHeaders
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // 1. Restauración y normalización de IP real detrás de Cloudflare
        if ($cfConnectingIp = $request->header('CF-Connecting-IP')) {
            $request->server->set('REMOTE_ADDR', $cfConnectingIp);
        }

        /** @var Response $response */
        $response = $next($request);

        // 2. Cabeceras HTTP de Seguridad (OWASP & Cloudflare Origin Hardening)
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');
        $response->headers->set('X-XSS-Protection', '1; mode=block');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->headers->set('Permissions-Policy', 'camera=(self), microphone=(), geolocation=()');

        // HSTS solo si la conexión es HTTPS o viene cifrada vía Cloudflare
        if ($request->isSecure() || $request->header('X-Forwarded-Proto') === 'https') {
            $response->headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains; preload');
        }

        // Content Security Policy compatible con Cloudflare Turnstile, Google Fonts y Alpine
        $csp = "default-src 'self'; "
            ."script-src 'self' 'unsafe-inline' 'unsafe-eval' https://challenges.cloudflare.com https://cdn.tailwindcss.com https://cdn.jsdelivr.net; "
            ."style-src 'self' 'unsafe-inline' https://fonts.googleapis.com https://cdn.tailwindcss.com https://cdn.jsdelivr.net; "
            ."font-src 'self' data: https://fonts.gstatic.com; "
            ."img-src 'self' data: https: https://api.qrserver.com; "
            ."connect-src 'self' https://challenges.cloudflare.com; "
            ."frame-src 'self' https://challenges.cloudflare.com;";

        $response->headers->set('Content-Security-Policy', $csp);

        // 3. Control Estricto de Caché en Edge (Cloudflare CDN) para datos privados y dinámicos
        if (auth()->check() || $request->is('caja*', 'socios*', 'porteria*', 'accesos*', 'reservas*', 'cuotas*', 'dashboard*', 'mi-carnet*', 'mis-*')) {
            $response->headers->set('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0, private');
            $response->headers->set('Pragma', 'no-cache');
            $response->headers->set('Expires', 'Sat, 01 Jan 2000 00:00:00 GMT');
        }

        return $response;
    }
}
