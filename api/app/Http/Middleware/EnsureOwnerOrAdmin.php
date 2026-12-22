<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureOwnerOrAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        abort_unless(in_array($request->user()?->role, ['owner', 'admin'], true), 403, 'Esta operación está reservada al titular de la cuenta.');

        return $next($request);
    }
}
