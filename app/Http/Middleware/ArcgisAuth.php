<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class ArcgisAuth
{
    public function handle(Request $request, Closure $next)
    {
        if (!session('arcgis_authenticated') || !session('arcgis_token')) {
            return redirect()->route('login');
        }

        return $next($request);
    }
}
