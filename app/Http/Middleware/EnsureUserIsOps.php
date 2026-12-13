<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsOps
{
    /**
     * Only allow operations staff (role 2+) through.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user() || ! $request->user()->isOps()) {
            abort(403, 'Only operations staff can perform this action.');
        }

        return $next($request);
    }
}
