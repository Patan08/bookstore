<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        // 🔐 Proses login
        $request->authenticate();
        $request->session()->regenerate();

        $user = Auth::user();

        // 🚫 Cegah login jika belum verifikasi email
        if (!$user->hasVerifiedEmail()) {
            Auth::logout();

            return redirect()->route('verification.notice')
                ->with('message', 'Please verify your email before logging in.');
        }

        // 🧭 Redirect berdasarkan role
        if ($user->role === 'admin') {
            return redirect()->intended('/admin/dashboard');
        }

        // Default user
        return redirect()->intended('/user/dashboard');
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // 🚪 Setelah logout, arahkan ke login
        return redirect()->route('login');
    }
}
