<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $supportedLocales = config('localization.supported', ['ar', 'en']);
        $defaultLocale = config('localization.default', 'ar');

        // Authenticated user preference
        $userLocale = $request->user(config('auth.defaults.guard'))?->locale;

        // Web session preference
        $sessionLocale = null;

        if ($request->hasSession()) {
            $sessionLocale = $request->session()->get('locale');
        }

        // API Accept-Language header
        $headerLocale = null;

        if ($request->is('api/*')) {
            foreach ($request->getLanguages() as $language) {
                $language = strtolower(
                    substr($language, 0, 2)
                );

                if (in_array($language, $supportedLocales, true)) {
                    $headerLocale = $language;
                    break;
                }
            }
        }

        $locale = $userLocale
            ?? $sessionLocale
            ?? $headerLocale
            ?? $defaultLocale;

        if (! in_array($locale, $supportedLocales, true)) {
            $locale = $defaultLocale;
        }

        App::setLocale($locale);

        return $next($request);
    }
}
