<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SessionCookieDiagnostic
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if ($request->is('login')) {
            $cookies = $response->headers->getCookies();

            error_log('FINAL_SESSION_COOKIE_DIAGNOSTIC ' . json_encode([
                'method' => $request->method(),
                'cookie_count' => count($cookies),
                'cookies' => array_map(fn ($cookie) => [
                    'name' => $cookie->getName(),
                    'secure' => $cookie->isSecure(),
                    'path' => $cookie->getPath(),
                    'domain' => $cookie->getDomain(),
                ], $cookies),
            ], JSON_UNESCAPED_SLASHES));
        }

        return $response;
    }
}
