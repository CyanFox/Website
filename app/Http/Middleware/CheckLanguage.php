<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\App;

class CheckLanguage
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        $language = $request->cookie('language');

        if ($language) {
            App::setLocale($language);

            return $next($request);
        }
        App::setLocale(config('app.locale'));
        $response = $next($request);

        if ($response instanceof Response) {
            $response->withCookie(cookie()->forever('language', config('app.locale')));
        }

        return $response;

    }
}
