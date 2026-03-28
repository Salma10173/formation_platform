<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class SetLanguage
{
    public function handle(Request $request, Closure $next)
    {
        if (session()->get('lang') === 'ar') {
            app()->setLocale('ar');
        } else {
            app()->setLocale('fr');
        }

        return $next($request);
    }
}