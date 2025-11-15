<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Auth\Events\Verified;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class VerifyEmailController extends Controller
{
    /**
     * Mark the authenticated user's email address as verified.
     */
    public function __invoke(EmailVerificationRequest $request): RedirectResponse
    {
        // Jika sudah diverifikasi sebelumnya
        if ($request->user()->hasVerifiedEmail()) {
            return $this->redirectByRole();
        }

        // Tandai sebagai terverifikasi
        if ($request->user()->markEmailAsVerified()) {
            event(new Verified($request->user()));
        }

        // Redirect sesuai role
        return $this->redirectByRole();
    }

    /**
     * Tentukan redirect berdasarkan role user.
     */
    private function redirectByRole(): RedirectResponse
    {
        $user = Auth::user();

        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard')->with('verified', true);
        }

        return redirect()->route('user.dashboard')->with('verified', true);
    }
}
