<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;

class AuthController extends Controller
{
    // --- Login ---
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
            'role' => ['required', 'string', 'in:super_admin,admin,lawyer,client'],
        ]);

        $attemptCredentials = ['email' => $credentials['email'], 'password' => $credentials['password']];

        if (Auth::attempt($attemptCredentials, $request->boolean('remember'))) {
            $user = Auth::user();

            // 🛡️ ROLE VALIDATION: Verify if the user matches the selected role
            if ($user->role !== $credentials['role']) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return back()->withErrors([
                    'role' => 'Invalid role selection for this account.',
                ])->onlyInput('email');
            }

            $request->session()->regenerate();
            return redirect()->intended(route('dashboard', ['locale' => app()->getLocale()]));
        }

        return back()->withErrors([
            'email' => __('auth.failed'),
        ])->onlyInput('email');
    }

    // --- Register ---
    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request, \App\Services\Registration\TenantAdminOnboardingService $onboardingService)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role' => ['nullable', 'string', 'in:admin,lawyer,client'],
            // Firm Info (Step 2)
            'firm_name' => ['nullable', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:255'],
            // Bar Verification (Step 3)
            'bar_number' => ['nullable', 'string', 'max:100'],
        ]);

        // Default role to admin for registration if not provided (Owner flow)
        $role = $request->get('role', 'admin');

        if ($role === 'admin') {
            $user = $onboardingService->onboard($validated);
        } else {
            // Standard registration logic for lawyers/clients
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => $role,
                'tenant_id' => $request->get('tenant_id', 1), // Default or from request
                'is_firm_owner' => false,
            ]);
            Auth::login($user);
        }

        return redirect(route('dashboard', ['locale' => app()->getLocale()]));
    }

    // --- Forgot Password ---
    public function showForgotPassword()
    {
        return view('auth.forgot-password');
    }

    public function forgotPassword(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        // Simplified for demo: just show success message
        return back()->with('status', 'Le lien de réinitialisation a été envoyé à votre adresse email.');
    }

    // --- Reset Password ---
    public function showResetPassword(Request $request, $token)
    {
        return view('auth.reset-password', ['request' => $request, 'token' => $token]);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        // Simplified for demo: find user and update password
        $user = User::where('email', $request->email)->first();
        if ($user) {
            $user->update([
                'password' => Hash::make($request->password),
            ]);
            return redirect(route('login', ['locale' => app()->getLocale()]))->with('status', 'Votre mot de passe a été réinitialisé.');
        }

        return back()->withErrors(['email' => 'Utilisateur non trouvé.']);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}
