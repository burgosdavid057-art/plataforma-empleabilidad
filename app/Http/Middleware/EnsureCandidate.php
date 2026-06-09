<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureCandidate
{
    public function handle(Request $request, Closure $next)
    {
        if (! $request->user()?->isCandidate()) {
            abort(403, 'Acceso restringido a candidatos.');
        }

        return $next($request);
    }
}
