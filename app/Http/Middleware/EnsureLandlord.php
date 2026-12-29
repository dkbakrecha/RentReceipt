<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureLandlord
{
    public function handle(Request $request, Closure $next): Response
    {
        abort_unless(! $request->user()?->isSuperAdmin(), 403, 'Super admins cannot access landlord operations.');

        return $next($request);
    }
}
