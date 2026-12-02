<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PasswordResetLinkController extends Controller
{
    /**
     * Display the forgot password view.
     */
    public function create(): View
    {
        return view('auth.forgot-password');
    }

    /**
     * Verify the email and show the reset password form directly.
     * No password reset email or token is sent.
     */
    public function store(Request $request): View
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
        ], [
            'email.required' => 'Please enter your email address.',
            'email.email' => 'Please enter a valid email address.',
        ]);

        $user = User::where('email', $validated['email'])->first();

        if (! $user) {
            return view('auth.forgot-password', [
                'email' => $validated['email'],
                'emailError' => 'No account found with this email address.',
            ]);
        }

        return view('auth.reset-password', [
            'email' => $user->email,
            'verified' => true,
        ]);
    }
}
