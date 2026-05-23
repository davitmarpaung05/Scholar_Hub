<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if (!$request->user() || $request->user()->role !== $role) {
            if ($request->user()) {
                if ($request->user()->isAdmin()) {
                    return redirect('/admin/dashboard');
                }
                return redirect('/mahasiswa/dashboard');
            }
            return redirect('/login');
        }

        return $next($request);
    }
}
