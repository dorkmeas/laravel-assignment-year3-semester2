<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public const ALLOWED = ['km', 'en'];

    public function handle(Request $request, Closure $next): Response
    {
        $locale = session('locale');

        if ($request->user() && $request->user()->preferred_language) {
            $locale = $request->user()->preferred_language;
        }

        if (! in_array($locale, self::ALLOWED, true)) {
            $locale = config('app.locale', 'km');
        }

        app()->setLocale($locale);

        return $next($request);
    }
}
