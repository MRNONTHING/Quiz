<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class Setlocale
{
    public function handle(Request $request, Closure $next): Response
    {

        $locale = session('locale', 'fa');

        if (in_array($locale, ['fa', 'en', 'de'])) {
            app()->setLocale($locale);
        }
        return $next($request);
    }
}
