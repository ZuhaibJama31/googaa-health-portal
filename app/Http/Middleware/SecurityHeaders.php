<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/**
 * Adds security headers to every web response.
 * Registered in bootstrap/app.php → withMiddleware → web(append:...)
 */
class SecurityHeaders
{
    public function handle(Request $request, Closure $next): mixed
    {
        $response = $next($request);

        // Only add headers to actual HTTP responses
        if (!method_exists($response, 'header')) {
            return $response;
        }

        $response->header('X-Content-Type-Options',    'nosniff');
        $response->header('X-Frame-Options',           'SAMEORIGIN');
        $response->header('X-XSS-Protection',          '1; mode=block');
        $response->header('Referrer-Policy',           'strict-origin-when-cross-origin');
        $response->header('Permissions-Policy',        'geolocation=(), microphone=(), camera=()');

        // Strict Transport Security (HTTPS only — enable in production)
        if (app()->isProduction()) {
            $response->header('Strict-Transport-Security', 'max-age=31536000; includeSubDomains; preload');
        }

        // Content Security Policy — tighten in production
        $csp = implode('; ', [
            "default-src 'self'",
            "script-src 'self' 'unsafe-inline'",          // tighten: use nonces in production
            "style-src 'self' 'unsafe-inline' https://fonts.googleapis.com",
            "font-src 'self' https://fonts.gstatic.com",
            "img-src 'self' data:",
            "connect-src 'self'",
            "frame-ancestors 'none'",
        ]);
        $response->header('Content-Security-Policy', $csp);

        return $response;
    }
}
