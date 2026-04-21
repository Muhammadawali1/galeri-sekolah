<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class IsAdmin
{
    public function handle(Request $request, Closure $next)
    {
        // Jika tidak login → tolak
        if (!Auth::check()) {
            return redirect('/user/home');
        }

        $role = Auth::user()->role;

        // super_admin dan admin boleh lewat
        if ($role === 'super_admin' || $role === 'admin') {
            return $next($request);
        }

        // Selain itu diarahkan ke halaman user
        return redirect('/user/home');
    }
}
