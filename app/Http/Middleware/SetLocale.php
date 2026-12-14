<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $locale = session('locale', config('app.locale', 'ar'));

        if (in_array($locale, ['ar', 'en'], true)) {
            app()->setLocale($locale);
        }

        $response = $next($request);

        if ($request->is('login')) {
            error_log('SESSION_DIAGNOSTIC ' . json_encode([
                'method' => $request->method(),
                'has_session' => $request->hasSession(),
                'session_started' => session()->isStarted(),
                'session_driver' => config('session.driver'),
                'session_cookie' => config('session.cookie'),
                'session_secure' => config('session.secure'),
                'session_same_site' => config('session.same_site'),
                'session_path_writable' => is_writable(
                    config('session.files')
                ),
            ], JSON_UNESCAPED_SLASHES));
        }

        return $response;
    }
}
