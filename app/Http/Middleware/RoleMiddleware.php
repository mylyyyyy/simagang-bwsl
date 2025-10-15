<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        // DEBUGGING POINT 7: Cek apakah middleware ini diakses dan apa role user
        // dd('DEBUG 7: RoleMiddleware accessed', 'Auth check: ' . (Auth::check() ? 'true' : 'false'), 'User Role: ' . (Auth::user() ? Auth::user()->role : 'Guest'), 'Required Roles: ', $roles);

        if (!Auth::check()) {
            // DEBUGGING POINT 8: User tidak terautentikasi di RoleMiddleware
            // dd('DEBUG 8: User not authenticated in RoleMiddleware, redirecting to login');
            return redirect('/login');
        }

        $user = Auth::user();

        if (!in_array($user->role, $roles)) {
            // DEBUGGING POINT 9: Role tidak cocok dengan yang diminta rute
            // dd('DEBUG 9: Role mismatch!', 'User Role: ' . $user->role, 'Required Roles: ', $roles, 'Redirecting to appropriate home');

            if ($user->role === 'admin') {
                return redirect()->route('dashboard.home')->with('error', 'Akses ditolak. Anda tidak memiliki izin untuk halaman ini.');
            } elseif ($user->role === 'staff') {
                return redirect()->route('staff.home')->with('error', 'Akses ditolak. Anda tidak memiliki izin untuk halaman ini.');
            } elseif ($user->role === 'pendaftar' || $user->role === 'pemagang') {
                return redirect()->route('pemagang.home')->with('error', 'Akses ditolak. Anda tidak memiliki izin untuk halaman ini.');
            }
            Auth::logout();
            return redirect('/login')->with('error', 'Akses ditolak. Role tidak valid.');
        }

        return $next($request);
    }
}