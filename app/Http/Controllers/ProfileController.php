<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Models\User;

class ProfileController extends Controller
{
    public function edit()
    {
        $user = Auth::user();
        return view('profile.edit', compact('user'));
    }

    public function update(ProfileUpdateRequest $request)
    {
        $user = $request->user();
        $validated = $request->validated();

        // Assign fields satu per satu
        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->phone = $validated['phone'] ?? $user->phone;
        $user->address = $validated['address'] ?? $user->address;

        if (!empty($validated['password'])) {
            $user->password = $validated['password']; // otomatis hash karena cast 'hashed'
        }

        // ===== DEBUG LOG =====
        Log::info('Profile update attempt', [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'phone' => $user->phone,
            'address' => $user->address,
            'password_set' => !empty($validated['password']),
        ]);
        // =====================

        $user->save(); // Hanya save, tidak delete

        return back()->with('status','Profile berhasil diperbarui.');
    }

    public function destroy()
    {
        $user = Auth::user();
        Auth::logout();

        $user->delete(); // ✅ instance Eloquent, delete aman

        session()->invalidate();
        session()->regenerateToken();

        return redirect('/')->with('status','Akun berhasil dihapus.');
    }
}
