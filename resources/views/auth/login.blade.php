@extends('layouts.auth')

@section('title', 'Connexion — DossierClair')

@php
    $initView = $initialView ?? (request()->routeIs('register') ? 'signup' : (request()->routeIs('password.request') ? 'forgot' : 'signin'));
@endphp

@section('content')
<div class="auth-page-grid">

    {{-- ═══════════════════════════════════════════════════════
         PANNEAU GAUCHE — Éditorial navy (desktop uniquement)
         Exactement : hidden flex-col justify-between bg-gradient-navy p-12 text-on-dark lg:flex xl:p-16
    ═══════════════════════════════════════════════════════ --}}
    <aside class="auth-editorial-panel">

        {{-- Logo — tout en HAUT --}}
        <a href="{{ url('/') }}" class="auth-editorial-logo" aria-label="DossierClair, accueil">
            <x-logo size="24" />
        </a>

        {{-- Contenu éditorial — au MILIEU (flex-1 implicite via justify-between) --}}
        <div class="auth-editorial-center">
            <div>
                <h2 class="auth-editorial-headline">
                    Préparez vos dossiers sans rien oublier.
                </h2>
                <p class="auth-editorial-lead">
                    Vérifiez chaque justificatif avant votre passage au guichet et retrouvez vos dossiers
                    en un seul endroit.
                </p>
            </div>

            <ul class="auth-highlights-ul">
                <li class="auth-highlight-li">
                    <span class="auth-highlight-badge">
                        {{-- FileCheck2 --}}
                        <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M4 22h14a2 2 0 0 0 2-2V7l-5-5H6a2 2 0 0 0-2 2v4"/>
                            <path d="M14 2v4a2 2 0 0 0 2 2h4"/>
                            <path d="m3 15 2 2 4-4"/>
                        </svg>
                    </span>
                    <div>
                        <p class="auth-highlight-title">Listes adaptées à votre situation</p>
                        <p class="auth-highlight-detail">Passeport, carte d'identité et dossier de location vérifiés point par point.</p>
                    </div>
                </li>
                <li class="auth-highlight-li">
                    <span class="auth-highlight-badge">
                        {{-- ShieldCheck --}}
                        <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/>
                            <path d="m9 12 2 2 4-4"/>
                        </svg>
                    </span>
                    <div>
                        <p class="auth-highlight-title">Aucun document envoyé</p>
                        <p class="auth-highlight-detail">Vos papiers restent chez vous : vous cochez simplement votre avancement.</p>
                    </div>
                </li>
                <li class="auth-highlight-li">
                    <span class="auth-highlight-badge">
                        {{-- Lock --}}
                        <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect width="18" height="11" x="3" y="11" rx="2" ry="2"/>
                            <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                        </svg>
                    </span>
                    <div>
                        <p class="auth-highlight-title">Historique personnel protégé</p>
                        <p class="auth-highlight-detail">Retrouvez vos récapitulatifs prêts à imprimer ou à reprendre plus tard.</p>
                    </div>
                </li>
            </ul>
        </div>

        {{-- Copyright — tout en BAS --}}
        <p class="auth-editorial-copy">
            © 2026 DossierClair · Assistant de vérification de dossiers à Madagascar
        </p>

    </aside>

    {{-- ═══════════════════════════════════════════════════════
         PANNEAU DROIT — Formulaire
         Exactement : flex flex-col justify-between px-5 py-6 sm:px-10 lg:py-10
    ═══════════════════════════════════════════════════════ --}}
    <main class="auth-right-main">

        {{-- Barre supérieure : lien retour + logo mobile --}}
        <div class="auth-top-bar">
            <a href="{{ url('/') }}" class="auth-back-link" aria-label="Retour à l'accueil">
                {{-- ArrowLeft size-4 --}}
                <svg class="auth-back-icon" viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="m12 19-7-7 7-7"/>
                    <path d="M19 12H5"/>
                </svg>
                <span>Retour à l'accueil</span>
            </a>
            {{-- Logo mobile uniquement (lg:hidden) --}}
            <a href="{{ url('/') }}" class="auth-mobile-logo" aria-label="DossierClair">
                <x-logo size="20" />
            </a>
        </div>

        {{-- Zone carte : centrée verticalement (flex-1 avec items-center) --}}
        <div class="auth-card-outer">

            {{-- ─────────────────────────────────────
                 VUE FORGOT PASSWORD
            ───────────────────────────────────── --}}
            <div class="auth-card-inner w-100" id="view-forgot" style="{{ $initView === 'forgot' ? '' : 'display:none' }}">

                <button type="button" class="auth-back-link" onclick="switchAuthView('signin')" aria-label="Retour à la connexion">
                    <svg class="auth-back-icon" viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m12 19-7-7 7-7"/>
                        <path d="M19 12H5"/>
                    </svg>
                    <span>Retour à la connexion</span>
                </button>

                {{-- État succès après envoi --}}
                @if(session('status'))
                <div class="mt-5" id="forgot-success">
                    <span class="auth-success-icon-wrap">
                        <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                            <path d="m9 11 3 3L22 4"/>
                        </svg>
                    </span>
                    <h1 class="auth-form-title mt-4">Vérifiez votre boîte mail</h1>
                    <p class="auth-form-sub mt-2">
                        Si un compte est associé à cette adresse, un lien de réinitialisation vient d'y être envoyé.
                    </p>
                    <div class="d-flex flex-column gap-2 mt-4">
                        <a href="{{ route('login') }}" class="auth-submit-btn text-decoration-none d-inline-flex align-items-center justify-content-center">
                            Revenir à la connexion
                        </a>
                    </div>
                </div>
                @else
                <div class="mt-5">
                    <h1 class="auth-form-title">Mot de passe oublié</h1>
                    <p class="auth-form-sub mt-2">
                        Indiquez l'adresse e-mail de votre compte. Nous vous enverrons un lien pour définir un nouveau mot de passe.
                    </p>
                </div>

                <form method="POST" action="{{ route('password.email') }}" class="mt-5" novalidate>
                    @csrf

                    @if($errors->any())
                    <div class="auth-alert-error mb-3" role="alert">
                        {{ $errors->first() }}
                    </div>
                    @endif

                    <div class="mb-4">
                        <label for="forgot-email" class="auth-field-label">Adresse e-mail</label>
                        <input id="forgot-email" type="email" name="email" class="auth-input {{ $errors->has('email') ? 'is-invalid-dc' : '' }}"
                               placeholder="nom@exemple.mg" value="{{ old('email') }}" required autocomplete="email">
                    </div>

                    <button type="submit" class="auth-submit-btn">
                        Envoyer le lien de réinitialisation
                    </button>
                </form>
                @endif

            </div>

            {{-- ─────────────────────────────────────
                 VUE SIGN-IN + SIGN-UP (tabs)
            ───────────────────────────────────── --}}
            <div class="auth-card-inner w-100" id="view-auth" style="{{ $initView === 'forgot' ? 'display:none' : '' }}">

                {{-- ── VUE SIGN-IN ── --}}
                <div id="view-signin" style="{{ $initView === 'signup' ? 'display:none' : '' }}">
                    <div>
                        <h1 class="auth-form-title">Bon retour parmi nous</h1>
                        <p class="auth-form-sub mt-1">
                            Connectez-vous pour retrouver l'historique de vos vérifications.
                        </p>
                    </div>

                    {{-- Bouton Google --}}
                    <div class="mt-5">
                        <a href="{{ route('auth.google') }}" class="google-signin-btn" role="button">
                            <svg width="18" height="18" viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg">
                                <path fill="#EA4335" d="M24 9.5c3.14 0 5.95 1.08 8.17 2.86L38.4 6.1A23.75 23.75 0 0 0 24 .5C14.73.5 6.8 5.97 2.98 13.86l7.26 5.64C12.1 13.52 17.57 9.5 24 9.5z"/>
                                <path fill="#4285F4" d="M46.5 24.5c0-1.56-.14-3.07-.4-4.5H24v8.52h12.68C35.92 32.65 33.4 35.5 29.6 37.3l7.07 5.49C41.08 38.78 46.5 32.26 46.5 24.5z"/>
                                <path fill="#FBBC05" d="M10.24 28.5A14.56 14.56 0 0 1 9.5 24c0-1.57.27-3.09.74-4.5L2.98 13.86A23.76 23.76 0 0 0 .5 24c0 3.74.9 7.27 2.48 10.38l7.26-5.88z"/>
                                <path fill="#34A853" d="M24 47.5c6.47 0 11.9-2.14 15.87-5.81l-7.07-5.49C30.8 37.9 27.57 38.5 24 38.5c-6.4 0-11.84-3.99-13.76-9.5l-7.26 5.88C6.8 42.03 14.73 47.5 24 47.5z"/>
                                <path fill="none" d="M.5.5h47v47H.5z"/>
                            </svg>
                            <span>Se connecter avec Google</span>
                        </a>
                    </div>

                    {{-- Divider --}}
                    <div class="auth-divider">
                        <span class="auth-divider-line"></span>
                        <span class="auth-divider-text">ou par e-mail</span>
                        <span class="auth-divider-line"></span>
                    </div>

                    {{-- Formulaire connexion --}}
                    <form id="signin-form" method="POST" action="{{ route('login.post') }}" class="d-flex flex-column gap-3" novalidate>
                        @csrf

                        <div id="signin-error-box" class="auth-alert-error {{ $errors->any() ? '' : 'd-none' }}" role="alert">
                            {{ $errors->first() }}
                        </div>

                        <div>
                            <label for="signin-email" class="auth-field-label">Adresse e-mail</label>
                            <input id="signin-email" type="email" name="email" class="auth-input {{ $errors->has('email') ? 'is-invalid-dc' : '' }}"
                                   placeholder="nom@exemple.mg" value="{{ old('email') }}" required autocomplete="email">
                        </div>

                        <div>
                            <div class="d-flex align-items-baseline justify-content-between mb-1">
                                <label for="signin-password" class="auth-field-label mb-0">Mot de passe</label>
                                <button type="button" class="auth-forgot-link" onclick="switchAuthView('forgot')">
                                    Mot de passe oublié ?
                                </button>
                            </div>
                            <div class="auth-password-wrap">
                                <input id="signin-password" type="password" name="password" class="auth-input {{ $errors->has('password') ? 'is-invalid-dc' : '' }}"
                                       placeholder="••••••••" required autocomplete="current-password">
                                <button type="button" class="auth-password-toggle"
                                        onclick="togglePass('signin-password', this)"
                                        aria-label="Afficher le mot de passe">
                                    <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0z"/>
                                        <circle cx="12" cy="12" r="3"/>
                                    </svg>
                                </button>
                            </div>
                        </div>

                        @if(session('remember') !== null)
                        <div class="d-flex align-items-center gap-2">
                            <input type="checkbox" name="remember" id="remember" class="form-check-input m-0" {{ old('remember') ? 'checked' : '' }}>
                            <label for="remember" class="auth-field-label mb-0" style="font-size: 13px;">Se souvenir de moi</label>
                        </div>
                        @endif

                        <button id="signin-submit-btn" type="submit" class="auth-submit-btn mt-1">
                            Se connecter
                        </button>
                    </form>
                    <script>
                    (function () {
                        const form = document.getElementById('signin-form');
                        if (!form) return;
                        form.addEventListener('submit', async (e) => {
                            e.preventDefault();
                            const btn = document.getElementById('signin-submit-btn');
                            const errBox = document.getElementById('signin-error-box');
                            if (errBox) {
                                errBox.classList.add('d-none');
                                errBox.textContent = '';
                            }
                            const originalText = btn ? btn.textContent : '';
                            if (btn) {
                                btn.disabled = true;
                                btn.textContent = 'Connexion…';
                            }
                            try {
                                const res = await fetch(form.action, {
                                    method: 'POST',
                                    body: new FormData(form),
                                    credentials: 'same-origin',
                                    headers: {
                                        'Accept': 'application/json',
                                        'X-Requested-With': 'XMLHttpRequest'
                                    }
                                });
                                const data = await res.json().catch(() => null);
                                if (res.ok && data && data.redirect) {
                                    window.location.replace(data.redirect);
                                    return;
                                }
                                let msg = (data && data.message) ? data.message : 'Identifiants invalides.';
                                if (data && data.errors) {
                                    const firstKey = Object.keys(data.errors)[0];
                                    if (firstKey && data.errors[firstKey][0]) {
                                        msg = data.errors[firstKey][0];
                                    }
                                }
                                if (errBox) {
                                    errBox.textContent = msg;
                                    errBox.classList.remove('d-none');
                                }
                            } catch (err) {
                                form.submit();
                                return;
                            }
                            if (btn) {
                                btn.disabled = false;
                                btn.textContent = originalText;
                            }
                        });
                    })();
                    </script>

                    <p class="auth-switch-prompt">
                        Vous n'avez pas encore de compte ?
                        <a href="{{ route('register') }}" onclick="event.preventDefault(); switchAuthView('signup');">Créer un compte</a>
                    </p>

                    <p class="auth-disclaimer">
                        En continuant, vous acceptez nos
                        <a href="{{ url('/conditions-utilisation') }}">Conditions d'utilisation</a>
                        et notre
                        <a href="{{ url('/politique-confidentialite') }}">Politique de confidentialité</a>.
                    </p>
                </div>

                {{-- ── VUE SIGN-UP ── --}}
                <div id="view-signup" style="{{ $initView === 'signup' ? '' : 'display:none' }}">
                    <div>
                        <h1 class="auth-form-title">Créez votre compte</h1>
                        <p class="auth-form-sub mt-1">
                            Enregistrez vos vérifications et reprenez vos dossiers à tout moment.
                        </p>
                    </div>

                    {{-- Bouton Google --}}
                    <div class="mt-5">
                        <a href="{{ route('auth.google') }}" class="google-signin-btn" role="button">
                            <svg width="18" height="18" viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg">
                                <path fill="#EA4335" d="M24 9.5c3.14 0 5.95 1.08 8.17 2.86L38.4 6.1A23.75 23.75 0 0 0 24 .5C14.73.5 6.8 5.97 2.98 13.86l7.26 5.64C12.1 13.52 17.57 9.5 24 9.5z"/>
                                <path fill="#4285F4" d="M46.5 24.5c0-1.56-.14-3.07-.4-4.5H24v8.52h12.68C35.92 32.65 33.4 35.5 29.6 37.3l7.07 5.49C41.08 38.78 46.5 32.26 46.5 24.5z"/>
                                <path fill="#FBBC05" d="M10.24 28.5A14.56 14.56 0 0 1 9.5 24c0-1.57.27-3.09.74-4.5L2.98 13.86A23.76 23.76 0 0 0 .5 24c0 3.74.9 7.27 2.48 10.38l7.26-5.88z"/>
                                <path fill="#34A853" d="M24 47.5c6.47 0 11.9-2.14 15.87-5.81l-7.07-5.49C30.8 37.9 27.57 38.5 24 38.5c-6.4 0-11.84-3.99-13.76-9.5l-7.26 5.88C6.8 42.03 14.73 47.5 24 47.5z"/>
                                <path fill="none" d="M.5.5h47v47H.5z"/>
                            </svg>
                            <span>S'inscrire avec Google</span>
                        </a>
                    </div>

                    {{-- Divider --}}
                    <div class="auth-divider">
                        <span class="auth-divider-line"></span>
                        <span class="auth-divider-text">ou par e-mail</span>
                        <span class="auth-divider-line"></span>
                    </div>

                    {{-- Formulaire inscription — PAS de password_confirmation, PAS de checkbox terms --}}
                    <form method="POST" action="{{ route('register.post') }}" class="d-flex flex-column gap-3" novalidate>
                        @csrf

                        @if($errors->any())
                        <div class="auth-alert-error" role="alert">
                            {{ $errors->first() }}
                        </div>
                        @endif

                        <div>
                            <label for="signup-name" class="auth-field-label">Nom complet</label>
                            <input id="signup-name" type="text" name="name" class="auth-input {{ $errors->has('name') ? 'is-invalid-dc' : '' }}"
                                   placeholder="Ex. Nomena Rakoto" value="{{ old('name') }}" required autocomplete="name" autofocus>
                        </div>

                        <div>
                            <label for="signup-email" class="auth-field-label">Adresse e-mail</label>
                            <input id="signup-email" type="email" name="email" class="auth-input {{ $errors->has('email') ? 'is-invalid-dc' : '' }}"
                                   placeholder="nom@exemple.mg" value="{{ old('email') }}" required autocomplete="email">
                        </div>

                        <div>
                            <label for="signup-password" class="auth-field-label">Mot de passe</label>
                            <div class="auth-password-wrap">
                                <input id="signup-password" type="password" name="password" class="auth-input {{ $errors->has('password') ? 'is-invalid-dc' : '' }}"
                                       placeholder="8 caractères minimum" required autocomplete="new-password">
                                <button type="button" class="auth-password-toggle"
                                        onclick="togglePass('signup-password', this)"
                                        aria-label="Afficher le mot de passe">
                                    <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0z"/>
                                        <circle cx="12" cy="12" r="3"/>
                                    </svg>
                                </button>
                            </div>
                        </div>

                        {{-- PAS de password_confirmation ici (proto n'en a pas) --}}
                        {{-- PAS de checkbox terms ici (proto n'en a pas) --}}

                        <button type="submit" class="auth-submit-btn mt-1">
                            Créer mon compte
                        </button>
                    </form>

                    <p class="auth-switch-prompt">
                        Vous avez déjà un compte ?
                        <a href="{{ route('login') }}" onclick="event.preventDefault(); switchAuthView('signin');">Se connecter</a>
                    </p>

                    {{-- Disclaimer uniquement en bas --}}
                    <p class="auth-disclaimer">
                        En continuant, vous acceptez nos
                        <a href="{{ url('/conditions-utilisation') }}">Conditions d'utilisation</a>
                        et notre
                        <a href="{{ url('/politique-confidentialite') }}">Politique de confidentialité</a>.
                    </p>
                </div>

            </div>
            {{-- /view-auth --}}

        </div>
        {{-- /auth-card-outer --}}

        {{-- Copyright mobile (lg:hidden) --}}
        <div class="auth-mobile-copy">
            © 2026 DossierClair
        </div>

    </main>

</div>
@endsection
