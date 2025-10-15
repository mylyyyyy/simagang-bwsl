<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use App\Models\Pendaftaran;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6',
        ]);

        if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
            $user = Auth::user();

            // DEBUGGING POINT 1: Cek apakah user berhasil login dan apa rolenya
            // Jika ini TIDAK muncul, berarti Auth::attempt() gagal (cek kredensial atau hashing password)
            // Jika muncul, perhatikan nilai $user->role
            // dd('DEBUG 1: User logged in!', 'Auth check: ' . (Auth::check() ? 'true' : 'false'), 'User Role: ' . $user->role, 'User Email: ' . $user->email);


            if ($user->role === 'admin') {
                return redirect()->route('dashboard.home');
            } elseif ($user->role === 'staff') {
                return redirect()->route('staff.home');
            } elseif ($user->role === 'pendaftar') {
                // DEBUGGING POINT 2: Cek apakah pengarahan ini tercapai untuk pendaftar
                // dd('DEBUG 2: Redirecting pendaftar to form', 'User Role: ' . $user->role);
                return redirect()->route('pemagang.pendaftaran.form');
            } elseif ($user->role === 'pemagang') {
                // DEBUGGING POINT 3: Cek apakah pengarahan ini tercapai untuk pemagang
                // dd('DEBUG 3: Redirecting pemagang to home', 'User Role: ' . $user->role);
                return redirect()->route('pemagang.home');
            }
            // Fallback jika ada role lain yang tidak terdefinisi
            return redirect()->route('home');
        }

        // Jika login gagal, kembalikan ke halaman login dengan error
        throw ValidationException::withMessages([
            'email' => ['The provided credentials do not match our records.'],
        ]);
    }

    public function logout()
    {
        Auth::logout();
        return redirect()->route('login');
    }
}