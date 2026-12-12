<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="Connectez-vous ou créez votre compte DossierClair pour retrouver vos vérifications de dossiers.">

    <title>@yield('title', 'Connexion — DossierClair')</title>

    {{-- Google Fonts préchargées directement dans le head --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght,SOFT,WONK@9..144,300..600,0..100,0..1&family=Geist:wght@300;400;500;600;700&family=Google+Sans:wght@500&display=swap" rel="stylesheet">

    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    @livewireStyles

    <style>
        .auth-page-grid {
            display: grid;
            min-height: 100vh;
            min-height: 100svh;
            background-color: var(--background);
            color: var(--foreground);
            grid-template-columns: 1fr;
        }

        @media (min-width: 1024px) {
            .auth-page-grid {
                grid-template-columns: 1.05fr 1fr;
            }
        }

        /* ── Panneau gauche éditorial bleu marine ── */
        .auth-editorial-panel {
            display: none;
            background-image: var(--gradient-navy);
            color: var(--on-dark);
            padding: 3rem;
            flex-direction: column;
            justify-content: flex-start;
            position: relative;
        }

        @media (min-width: 1024px) {
            .auth-editorial-panel {
                display: flex;
            }
        }

        @media (min-width: 1280px) {
            .auth-editorial-panel {
                padding: 3.5rem 4rem;
            }
        }

        .auth-editorial-logo {
            width: fit-content;
            text-decoration: none;
            color: var(--on-dark);
            --logo-check: var(--navy-deep);
            display: inline-block;
        }

        .auth-editorial-center {
            max-width: 28rem; /* max-w-md = 448px */
            margin-top: 3rem; /* Placé juste sous le logo, bien plus haut */
        }

        .auth-editorial-headline {
            font-family: var(--font-display);
            font-size: 42px;
            line-height: 1.06;
            font-weight: 360;
            font-variation-settings: "SOFT" 100, "WONK" 0;
            letter-spacing: -0.03em;
            color: var(--on-dark);
            margin: 0;
        }

        @media (min-width: 1280px) {
            .auth-editorial-headline {
                font-size: 48px;
            }
        }

        .auth-editorial-lead {
            margin-top: 1rem;
            font-size: 1rem;
            line-height: 1.625; /* leading-relaxed */
            color: var(--on-dark-muted);
            margin-bottom: 0;
        }

        .auth-highlights-ul {
            list-style: none;
            padding: 0;
            margin: 2rem 0 0 0; /* space-y-8 = 32px au-dessus de la liste */
        }

        .auth-highlights-ul > li + li {
            margin-top: 1.25rem; /* space-y-5 = 20px entre chaque item */
        }

        .auth-highlight-li {
            display: flex;
            align-items: flex-start;
            gap: 0.875rem;
        }

        .auth-highlight-badge {
            width: 36px; /* size-9 = 36px */
            height: 36px;
            border-radius: 0.75rem;
            background-color: rgba(255, 253, 243, 0.1);
            color: var(--on-dark);
            display: grid;
            place-items: center;
            flex-shrink: 0;
        }

        .auth-highlight-badge svg {
            width: 1rem; /* size-4 = 16px */
            height: 1rem;
            stroke: currentColor;
            stroke-width: 2;
            fill: none;
        }

        .auth-highlight-title {
            font-size: 15px;
            font-weight: 500;
            color: var(--on-dark);
            margin: 0;
            line-height: 1.3;
        }

        .auth-highlight-detail {
            margin-top: 0.125rem;
            font-size: 14px;
            line-height: 1.625;
            color: var(--on-dark-muted);
            margin-bottom: 0;
        }

        .auth-editorial-copy {
            font-size: 0.75rem;
            color: var(--on-dark-muted);
            margin: auto 0 0 0;
            padding-top: 2.5rem;
        }

        /* ── Panneau droit formulaire ── */
        .auth-right-main {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 1.5rem 1.25rem;
            min-height: 100vh;
            min-height: 100svh;
            box-sizing: border-box;
        }

        @media (min-width: 640px) {
            .auth-right-main {
                padding: 2.5rem;
            }
        }

        @media (min-width: 1024px) {
            .auth-right-main {
                padding-top: 2.5rem;
                padding-bottom: 2.5rem;
            }
        }

        .auth-top-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        /* Bouton Retour à l'accueil avec animation fluide */
        .auth-back-link {
            display: inline-flex;
            align-items: center;
            gap: 0.375rem;
            font-size: 0.875rem;
            color: var(--muted-foreground);
            text-decoration: none;
            border: none;
            background: transparent;
            padding: 0;
            cursor: pointer;
            transition: color 150ms cubic-bezier(0.4, 0, 0.2, 1);
        }

        .auth-back-link:hover {
            color: var(--foreground);
        }

        .auth-back-link svg {
            width: 1rem; /* size-4 = 16px */
            height: 1rem;
            flex-shrink: 0;
            transition: transform 150ms cubic-bezier(0.4, 0, 0.2, 1);
        }

        .auth-back-link:hover svg {
            transform: translateX(-3px);
        }

        /* Carte d'authentification */
        .auth-card-outer {
            margin-left: auto;
            margin-right: auto;
            display: flex;
            width: 100%;
            max-width: 420px;
            flex: 1;
            align-items: center;
            padding-top: 2rem;
            padding-bottom: 2rem;
        }

        .auth-card-inner {
            width: 100%;
            border-radius: 1.5rem;
            border: 1px solid var(--border);
            background-color: var(--card);
            padding: 1.5rem;
            box-shadow: var(--shadow-card);
        }

        @media (min-width: 640px) {
            .auth-card-inner {
                padding: 2rem;
            }
        }

        /* Onglets Se connecter / Créer un compte */
        .auth-mode-switch {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            border-radius: 0.75rem;
            background-color: var(--muted);
            padding: 0.25rem;
        }

        .auth-mode-tab {
            border-radius: 0.5rem;
            padding-top: 0.5rem;
            padding-bottom: 0.5rem;
            font-size: 0.875rem;
            font-weight: 500;
            border: none;
            background: transparent;
            cursor: pointer;
            text-align: center;
            color: var(--muted-foreground);
            transition: all 150ms cubic-bezier(0.4, 0, 0.2, 1);
            text-decoration: none;
            display: block;
        }

        .auth-mode-tab:hover {
            color: var(--foreground);
        }

        .auth-mode-tab.active {
            background-color: var(--card);
            color: var(--foreground);
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
        }

        .auth-form-title {
            font-family: var(--font-display);
            font-size: 30px;
            line-height: 1.1;
            font-weight: 360;
            font-variation-settings: "SOFT" 100, "WONK" 0;
            letter-spacing: -0.03em;
            color: var(--foreground);
            margin: 0;
        }

        .auth-form-sub {
            margin-top: 0.375rem;
            font-size: 0.875rem;
            color: var(--muted-foreground);
            margin-bottom: 0;
            line-height: 1.4;
        }

        .auth-divider {
            margin-top: 1.25rem;
            margin-bottom: 1.25rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .auth-divider-line {
            height: 1px;
            flex: 1;
            background-color: var(--border);
        }

        .auth-divider-text {
            font-size: 0.75rem;
            color: var(--muted-foreground);
            white-space: nowrap;
        }

        .auth-field-group {
            margin-bottom: 1rem; /* space-y-4 = 16px */
        }

        .auth-field-label {
            font-size: 0.875rem;
            font-weight: 500;
            color: var(--foreground);
            display: block;
            margin-bottom: 0.375rem; /* space-y-1.5 = 6px */
        }

        /* ── Input standard et désactivation de l'icône native de révélation du navigateur (Edge / Chrome / Safari) ── */
        .auth-input::-ms-reveal,
        .auth-input::-ms-clear {
            display: none;
            width: 0;
            height: 0;
        }

        .auth-input::-webkit-contacts-auto-fill-button,
        .auth-input::-webkit-credentials-auto-fill-button {
            visibility: hidden;
            display: none !important;
            pointer-events: none;
            position: absolute;
            right: 0;
        }

        .auth-input {
            height: 44px;
            width: 100%;
            border-radius: 0.75rem;
            border: 1px solid var(--border);
            background-color: var(--card);
            font-size: 0.875rem;
            color: var(--foreground);
            padding-left: 0.75rem;
            padding-right: 0.75rem;
            box-sizing: border-box;
            transition: border-color 150ms ease, box-shadow 150ms ease;
        }

        .auth-input:focus {
            outline: none;
            border-color: var(--foreground);
            box-shadow: 0 0 0 1px var(--foreground);
        }

        .auth-input::placeholder {
            color: var(--muted-foreground);
        }

        .auth-input.has-mail-icon {
            padding-left: 2.25rem;
        }

        .password-input-wrap {
            position: relative;
        }

        .password-toggle-btn {
            position: absolute;
            right: 0.75rem; /* right-3 = 12px */
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            color: var(--muted-foreground);
            cursor: pointer;
            padding: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: color 150ms ease;
        }

        .password-toggle-btn:hover {
            color: var(--foreground);
        }

        .auth-submit-btn {
            height: 48px; /* size="pill" = 48px */
            width: 100%;
            border-radius: 9999px;
            background-color: var(--primary);
            color: var(--primary-foreground) !important;
            font-size: 15px;
            font-weight: 500;
            box-shadow: var(--shadow-button);
            border: none;
            cursor: pointer;
            margin-top: 0.25rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            transition: all 150ms ease;
        }

        .auth-submit-btn:hover {
            background-color: #27231A;
            color: var(--primary-foreground) !important;
        }

        .auth-submit-btn:active {
            transform: scale(0.98);
        }

        .auth-disclaimer {
            margin-top: 1.25rem;
            text-align: center;
            font-size: 0.75rem;
            line-height: 1.625;
            color: var(--muted-foreground);
            margin-bottom: 0;
        }

        .auth-disclaimer a {
            font-weight: 500;
            color: var(--foreground);
            text-decoration: underline;
            text-underline-offset: 4px;
            transition: opacity 150ms ease;
        }

        .auth-disclaimer a:hover {
            opacity: 0.75;
        }

        /* ── Logo mobile ── */
        .auth-mobile-logo {
            display: inline-flex;
            text-decoration: none;
            color: var(--foreground);
        }

        @media (min-width: 1024px) {
            .auth-mobile-logo {
                display: none;
            }
        }

        /* ── Copyright mobile ── */
        .auth-mobile-copy {
            text-align: center;
            font-size: 0.75rem;
            color: var(--muted-foreground);
        }

        @media (min-width: 1024px) {
            .auth-mobile-copy {
                display: none;
            }
        }

        /* ── Lien "Mot de passe oublié ?" ── */
        .auth-forgot-link {
            font-size: 0.75rem;
            font-weight: 500;
            color: var(--muted-foreground);
            text-underline-offset: 4px;
            border: none;
            background: transparent;
            padding: 2px 0 0 0;
            cursor: pointer;
            text-decoration: none;
            transition: color 150ms ease;
        }

        .auth-forgot-link:hover {
            color: var(--foreground);
            text-decoration: underline;
        }

        /* ── Lien de bascule en bas du formulaire ("Vous n'avez pas encore de compte ?") ── */
        .auth-switch-prompt {
            margin-top: 1.25rem;
            text-align: center;
            font-size: 0.875rem;
            color: var(--muted-foreground);
            margin-bottom: 0;
        }

        .auth-switch-prompt a,
        .auth-switch-prompt button {
            font-weight: 500;
            color: var(--foreground);
            text-decoration: underline;
            text-underline-offset: 4px;
            background: transparent;
            border: none;
            padding: 0;
            cursor: pointer;
            transition: opacity 150ms ease;
        }

        .auth-switch-prompt a:hover,
        .auth-switch-prompt button:hover {
            opacity: 0.75;
        }

        /* ── Bouton Google ── */
        .google-signin-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.625rem;
            width: 100%;
            height: 44px;
            border-radius: 0.75rem;
            border: 1px solid #747775;
            background-color: var(--card);
            color: var(--foreground);
            font-family: 'Google Sans', 'Geist', sans-serif;
            font-size: 14px;
            font-weight: 500;
            text-decoration: none;
            cursor: pointer;
            transition: background-color 150ms ease, box-shadow 150ms ease;
            box-sizing: border-box;
        }

        .google-signin-btn:hover {
            background-color: var(--muted);
            box-shadow: 0 1px 3px rgba(0,0,0,0.08);
            color: var(--foreground);
        }

        .google-signin-btn svg {
            flex-shrink: 0;
        }

        /* ── Champ mot de passe avec toggle ── */
        .auth-password-wrap {
            position: relative;
        }

        .auth-password-wrap .auth-input {
            padding-right: 2.5rem;
        }

        .auth-password-toggle {
            position: absolute;
            right: 0.75rem; /* right-3 = 12px */
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            color: var(--muted-foreground);
            cursor: pointer;
            padding: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: color 150ms ease;
        }

        .auth-password-toggle:hover {
            color: var(--foreground);
        }

        /* ── Alerte erreur inline dans la carte ── */
        .auth-alert-error {
            border-radius: 0.75rem;
            background-color: var(--danger-soft, #fff1f2);
            padding: 0.5rem 0.75rem;
            font-size: 0.875rem;
            color: var(--danger, #e11d48);
            margin-bottom: 0;
        }

        /* ── Icône succès reset password ── */
        .auth-success-icon-wrap {
            display: grid;
            width: 44px; /* size-11 = 44px */
            height: 44px;
            place-items: center;
            border-radius: 1rem;
            background-color: var(--success-soft, #dcfce7);
            color: var(--success, #16a34a);
        }

        /* ── Input invalide ── */
        .auth-input.is-invalid-dc {
            border-color: var(--danger, #e11d48);
        }

        .auth-input.is-invalid-dc:focus {
            border-color: var(--danger, #e11d48);
            box-shadow: 0 0 0 1px var(--danger, #e11d48);
        }

        /* ── Icône mail dans le champ email (forgot) ── */
        .auth-input-mail-wrap {
            position: relative;
        }

        .auth-input-mail-wrap .auth-input {
            padding-left: 2.25rem;
        }

        .auth-input-mail-icon {
            position: absolute;
            left: 0.75rem; /* left-3 = 12px */
            top: 50%;
            transform: translateY(-50%);
            color: var(--muted-foreground);
            pointer-events: none;
        }
    </style>
    @stack('auth-styles')
</head>
<body>
    @yield('content')

    @livewireScripts
    <script>
        // Masquer/Afficher mot de passe
        function togglePass(id, btn) {
            const input = document.getElementById(id);
            if (!input) return;
            const isPassword = input.type === 'password';
            input.type = isPassword ? 'text' : 'password';
            btn.setAttribute('aria-label', isPassword ? 'Masquer le mot de passe' : 'Afficher le mot de passe');
            if (isPassword) {
                // EyeOff SVG
                btn.innerHTML = `<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.733 5.076a10.744 10.744 0 0 1 11.205 6.575 1 1 0 0 1 0 .698 10.747 10.747 0 0 1-5.076 5.867"/><path d="m14.084 14.158a3 3 0 0 1-4.242-4.242"/><path d="M17.479 17.499a10.75 10.75 0 0 1-15.417-5.151 1 1 0 0 1 0-.698 10.75 10.75 0 0 1 4.446-5.143"/><path d="m2 2 20 20"/></svg>`;
            } else {
                // Eye SVG
                btn.innerHTML = `<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0z"/><circle cx="12" cy="12" r="3"/></svg>`;
            }
        }

        // Bascule interactive client-side des vues (signin / signup / forgot)
        function switchAuthView(viewName) {
            const signinPanel  = document.getElementById('view-signin');
            const signupPanel  = document.getElementById('view-signup');
            const forgotPanel  = document.getElementById('view-forgot');
            const authTabsPanel = document.getElementById('view-auth');
            const tabSignin    = document.getElementById('tab-signin');
            const tabSignup    = document.getElementById('tab-signup');

            // Afficher/masquer les trois vues
            if (forgotPanel)   forgotPanel.style.display   = viewName === 'forgot'  ? 'block' : 'none';
            if (authTabsPanel) authTabsPanel.style.display = viewName !== 'forgot'  ? 'block' : 'none';
            if (signinPanel)   signinPanel.style.display   = viewName === 'signin'  ? 'block' : 'none';
            if (signupPanel)   signupPanel.style.display   = viewName === 'signup'  ? 'block' : 'none';

            // Mise à jour des tabs
            if (tabSignin) {
                tabSignin.classList.toggle('active', viewName === 'signin');
                tabSignin.setAttribute('aria-selected', viewName === 'signin' ? 'true' : 'false');
            }
            if (tabSignup) {
                tabSignup.classList.toggle('active', viewName === 'signup');
                tabSignup.setAttribute('aria-selected', viewName === 'signup' ? 'true' : 'false');
            }

            // Mise à jour de l'URL sans rechargement de page
            const targetUrl = viewName === 'signup'
                ? '{{ route("register") }}'
                : (viewName === 'forgot' ? '{{ route("password.request") }}' : '{{ route("login") }}');
            window.history.pushState({ view: viewName }, '', targetUrl);
        }

        window.addEventListener('popstate', function() {
            const path = window.location.pathname;
            if (path.includes('register')) switchAuthView('signup');
            else if (path.includes('forgot-password') || path.includes('password')) switchAuthView('forgot');
            else switchAuthView('signin');
        });
    </script>
</body>
</html>
