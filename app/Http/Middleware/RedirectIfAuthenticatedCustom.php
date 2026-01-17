<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class RedirectIfAuthenticatedCustom
{
    public function handle($request, Closure $next)
    {
        if (!Auth::check()) {
            return redirect('/login');
        }

        $user = Auth::user();

        switch ($user->role) {
            case 'siswa':
                return redirect('/siswa/dashboard');
            case 'guru':
                return redirect('/guru/dashboard');
            case 'admin':
                return redirect('/admin/dashboard');
        }

        return redirect('/login');
    }
}
