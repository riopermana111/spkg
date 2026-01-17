<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        // Jika belum login → langsung ke login
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $userRole = Auth::user()->role;

        // Jika role tidak cocok → paksa redirect sesuai role user
        if ($userRole !== $role) {
            return redirect()->route($userRole . '.dashboard');
        }

        return $next($request);
    }
}
