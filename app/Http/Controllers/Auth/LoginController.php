<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $remember = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            $user = Auth::user();

            if (($user->status ?? 'active') !== 'active') {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return back()->withErrors([
                    'email' => 'Akun Anda belum aktif atau masih menunggu persetujuan admin maupun petugas.',
                ])->onlyInput('email');
            }

            $request->session()->regenerate();

            $user->forceFill([
                'last_login' => now(),
            ])->save();

            $roleName = strtolower((string) ($user->role?->role ?? ''));

            return match ($roleName) {
                'admin', 'petugas' => redirect()->intended(route('admin.dashboard')),
                'anggota'          => redirect()->intended(route('anggota.dashboard')),
                default            => redirect()->intended(route('login')),
            };
        }

        return back()->withErrors([
            'email' => 'Email atau kata sandi tidak sesuai.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}