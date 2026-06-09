<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureCompany
{
    public function handle(Request $request, Closure $next)
    {
        if (! $request->user()?->isCompany()) {
            abort(403, 'Acceso restringido a empresas.');
        }

        return $next($request);
    }
}
