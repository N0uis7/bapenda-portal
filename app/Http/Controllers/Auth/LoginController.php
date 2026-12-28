<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Inertia\Response;
use Symfony\Component\HttpFoundation\Response as HttpResponse;

class LoginController extends Controller
{
    public function showLoginForm(): Response
    {
        return Inertia::render('Auth/Login');
    }

    public function login(Request $request): HttpResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $user = Auth::user();
            if (! $user->is_active) {
                Auth::logout();
                return back()->withErrors([
                    'email' => 'Akun Anda sedang dinonaktifkan oleh Administrator.',
                ])->onlyInput('email');
            }

            $request->session()->regenerate();
            ActivityLogger::log('login', 'Autentikasi', "Pengguna {$user->name} ({$user->role}) masuk ke sistem.", $user->id);

            return Inertia::location(redirect()->intended(route('admin.dashboard'))->getTargetUrl());
        }

        return back()->withErrors([
            'email' => 'Email atau kata sandi yang dimasukkan tidak sesuai.',
        ])->onlyInput('email');
    }

    public function logout(Request $request): HttpResponse
    {
        $user = Auth::user();
        if ($user) {
            ActivityLogger::log('logout', 'Autentikasi', "Pengguna {$user->name} keluar dari sistem.", $user->id);
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Inertia::location(route('home'));
    }
}
