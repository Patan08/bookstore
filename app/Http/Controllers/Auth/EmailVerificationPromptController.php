<?php

namespace App\Http\Controllers\Auth;

   use Illuminate\Http\Request;
   use Illuminate\Http\RedirectResponse;
   use Illuminate\View\View;

   class EmailVerificationPromptController
   {
       public function __invoke(Request $request): RedirectResponse|View
       {
           if ($request->user()->hasVerifiedEmail()) {
               // Redirect berdasarkan role
               if ($request->user()->is_admin) {
                   return redirect()->intended(route('admin.dashboard', absolute: false));
               }
               return redirect()->intended(route('user.dashboard', absolute: false));
           }
           return view('auth.verify-email');
       }
   }
   