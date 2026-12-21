<?php

namespace App\Http\Middleware;

use App\Services\SettingsService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function __construct(
        protected SettingsService $settings,
    ) {}

    public function handle(Request $request, Closure $next): Response
    {
        $defaultLocale = $this->settings->get(
            'app.default_locale',
            config('app.locale', 'ar')
        );

        if (! in_array($defaultLocale, ['ar', 'en'], true)) {
            $defaultLocale = 'ar';
        }

        $locale = session('locale', $defaultLocale);

        if (! in_array($locale, ['ar', 'en'], true)) {
            $locale = $defaultLocale;
        }

        app()->setLocale($locale);

        return $next($request);
    }
}
