<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Support\Str;
use App\Models\User;
use Laravel\Socialite\Facades\Socialite;

class AuthController extends Controller
{
    // ──────────────────────────────────────────
    // Connexion
    // ──────────────────────────────────────────

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ], [
            'email.required'    => 'L\'adresse e-mail est obligatoire.',
            'email.email'       => 'Veuillez saisir une adresse e-mail valide.',
            'password.required' => 'Le mot de passe est obligatoire.',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            $target = Auth::user()->role === 'admin'
                ? route('admin.dashboard')
                : redirect()->intended('/')->getTargetUrl();

            if ($request->expectsJson()) {
                return response()->json(['redirect' => $target]);
            }

            return redirect($target);
        }

        $errorMessage = 'Les identifiants fournis ne correspondent pas à nos enregistrements.';
        if ($request->expectsJson()) {
            return response()->json([
                'message' => $errorMessage,
                'errors'  => ['email' => [$errorMessage]],
            ], 422);
        }

        return back()->withErrors([
            'email' => $errorMessage,
        ])->onlyInput('email');
    }

    // ──────────────────────────────────────────
    // Inscription
    // ──────────────────────────────────────────

    public function showRegister()
    {
        return view('auth.login', ['initialView' => 'signup']);
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email|max:255',
            'password' => 'required|min:8',
        ], [
            'name.required'     => 'Le nom complet est obligatoire.',
            'email.required'    => 'L\'adresse e-mail est obligatoire.',
            'email.email'       => 'Veuillez saisir une adresse e-mail valide.',
            'email.unique'      => 'Cette adresse e-mail est déjà utilisée.',
            'password.required' => 'Le mot de passe est obligatoire.',
            'password.min'      => 'Le mot de passe doit comporter au moins 8 caractères.',
        ]);

        $user = User::create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role'     => 'usager',
        ]);

        Auth::login($user);

        return redirect('/');
    }

    // ──────────────────────────────────────────
    // Déconnexion
    // ──────────────────────────────────────────

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }

    // ──────────────────────────────────────────
    // Mot de passe oublié
    // ──────────────────────────────────────────

    public function showForgotPassword()
    {
        return view('auth.login', ['initialView' => 'forgot']);
    }

    public function sendResetLinkEmail(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ], [
            'email.required' => 'L\'adresse e-mail est obligatoire.',
            'email.email'    => 'Veuillez saisir une adresse e-mail valide.',
        ]);

        // Envoi du lien si l'utilisateur existe
        Password::sendResetLink($request->only('email'));

        // Message neutre conformément aux spécifications de sécurité et au cahier des charges
        return back()->with('status', 'Si un compte est associé à cette adresse e-mail, un lien de réinitialisation vous a été envoyé.');
    }

    // ──────────────────────────────────────────
    // Réinitialisation du mot de passe
    // ──────────────────────────────────────────

    public function showResetPassword($token, Request $request)
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => $request->email,
        ]);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'token'                => 'required',
            'email'                => 'required|email',
            'password'             => 'required|min:8|confirmed',
        ], [
            'email.required'       => 'L\'adresse e-mail est obligatoire.',
            'email.email'          => 'Veuillez saisir une adresse e-mail valide.',
            'password.required'    => 'Le mot de passe est obligatoire.',
            'password.min'         => 'Le mot de passe doit comporter au moins 8 caractères.',
            'password.confirmed'   => 'La confirmation du mot de passe ne correspond pas.',
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password) {
                $user->forceFill([
                    'password'       => Hash::make($password),
                    'remember_token' => Str::random(60),
                ])->save();

                event(new PasswordReset($user));
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return redirect()->route('login')->with('status', 'Votre mot de passe a été réinitialisé avec succès. Vous pouvez maintenant vous connecter.');
        }

        return back()->withErrors(['email' => __($status)]);
    }

    // ──────────────────────────────────────────
    // Google OAuth (Socialite)
    // ──────────────────────────────────────────

    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->stateless()->user();

            $user = User::where('email', $googleUser->getEmail())->first();

            if (!$user) {
                $user = User::create([
                    'name'      => $googleUser->getName() ?: 'Utilisateur',
                    'email'     => $googleUser->getEmail(),
                    'google_id' => $googleUser->getId(),
                    'password'  => Hash::make(Str::random(32)),
                    'role'      => 'usager',
                ]);
            } else {
                if (!$user->google_id) {
                    $user->update(['google_id' => $googleUser->getId()]);
                }
            }

            Auth::login($user);

            if ($user->role === 'admin') {
                return redirect()->route('admin.dashboard');
            }

            return redirect('/');

        } catch (\Exception $e) {
            return redirect()->route('login')->withErrors([
                'email' => 'Erreur lors de la connexion avec Google. Veuillez réessayer.',
            ]);
        }
    }
}
