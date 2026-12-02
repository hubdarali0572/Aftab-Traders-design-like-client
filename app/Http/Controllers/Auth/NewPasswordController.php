<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class NewPasswordController extends Controller
{
    /**
     * Display the password reset view.
     */
    public function create(Request $request): View
    {
        return view('auth.reset-password', ['request' => $request]);
    }

    /**
     * Handle an incoming new password request.
     *
     * Supports both:
     * - Direct verified-email flow (no token/email sent) used by forgot password.
     * - Legacy token-based reset links for backward compatibility.
     */
    public function store(Request $request): RedirectResponse|View
    {
        // Direct forgot-password flow: user verified email and is setting a new password.
        if (! $request->filled('token')) {
            $validated = $request->validate([
                'email' => ['required', 'email'],
                'password' => ['required', 'confirmed', Rules\Password::defaults()],
            ], [
                'email.required' => 'Please enter your email address.',
                'email.email' => 'Please enter a valid email address.',
                'password.required' => 'Please enter a new password.',
                'password.confirmed' => 'The password confirmation does not match.',
            ]);

            $user = User::where('email', $validated['email'])->first();

            if (! $user) {
                return view('auth.forgot-password', [
                    'email' => $validated['email'],
                    'emailError' => 'No account found with this email address.',
                ]);
            }

            $user->forceFill([
                'password' => Hash::make($validated['password']),
                'remember_token' => Str::random(60),
            ])->save();

            if (method_exists($user, 'setDisplayPassword')) {
                $user->setDisplayPassword($validated['password']);
                $user->save();
            }

            event(new PasswordReset($user));

            return redirect()->route('login')->with('status', 'Your password has been reset successfully. Please log in.');
        }

        // Legacy token-based flow.
        $request->validate([
            'token' => ['required'],
            'email' => ['required', 'email'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user) use ($request) {
                $user->forceFill([
                    'password' => Hash::make($request->password),
                    'remember_token' => Str::random(60),
                ])->save();

                event(new PasswordReset($user));
            }
        );

        return $status == Password::PASSWORD_RESET
                    ? redirect()->route('login')->with('status', __($status))
                    : back()->withInput($request->only('email'))
                        ->withErrors(['email' => __($status)]);
    }
}
