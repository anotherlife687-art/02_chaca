<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class Role
{
    public function handle(Request $request, Closure $next, $role): Response
    {
        if (!Auth::check()) {
            return redirect('/login');
        }

        // 🔥 ROLE TIDAK SESUAI
        if ($request->user()->role !== $role) {

            // LOGOUT PAKSA
            Auth::logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect('/login')
                ->with('error', 'Role akun Anda berubah. Silakan login ulang.');
        }

        return $next($request);
    }
}