<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="Passeport, carte d'identité, location à Madagascar : choisissez votre démarche, cochez vos pièces et obtenez un récapitulatif à imprimer ou partager.">

    <title>@yield('title', 'DossierClair — Vérifiez que votre dossier administratif est complet')</title>

    {{-- Google Fonts préchargées directement dans le head --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght,SOFT,WONK@9..144,300..600,0..100,0..1&family=Geist:wght@300..700&family=Google+Sans:wght@500&display=swap" rel="stylesheet">

    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    @livewireStyles

    <style>
        .site-header {
            --header-fade: var(--background);
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1040;
            transition: color 0.4s ease;
        }

        .site-header[data-dark="true"] {
            --header-fade: rgba(10, 24, 59, 0.88);
            color: var(--on-dark);
            --logo-check: var(--navy-deep);
        }

        .site-header-inner {
            max-width: 1180px;
            margin: 0 auto;
            height: 62px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 1.25rem;
        }

        @media (min-width: 768px) {
            .site-header-inner {
                padding: 0 2rem;
            }
        }

        .nav-link-dc {
            font-size: 15px;
            text-decoration: none;
            color: inherit;
            opacity: 0.75;
            transition: opacity 0.2s ease;
        }

        .nav-link-dc:hover {
            opacity: 1;
            color: inherit;
        }

        .site-header[data-dark="true"] .nav-link-dc {
            opacity: 0.85;
        }

        .site-header[data-dark="true"] .nav-link-dc:hover {
            opacity: 1;
        }

        .mobile-nav-panel {
            margin: 0 1rem;
            border-radius: 1.5rem;
            border: 1px solid var(--border);
            background: var(--card);
            padding: 1.25rem;
            box-shadow: var(--shadow-card);
        }

        .footer-link-dc {
            font-size: 15px;
            color: inherit;
            text-decoration: none;
            transition: opacity 0.2s ease;
            display: inline-block;
        }

        .footer-link-dc:hover {
            opacity: 0.6;
            color: inherit;
        }

        .btn-header-soft {
            background-color: var(--card);
            border: 1px solid var(--border);
            color: var(--foreground);
            gap: 0.45rem;
            text-decoration: none;
            white-space: nowrap;
            transition: background-color 0.15s ease, border-color 0.15s ease;
        }
        .btn-header-soft:hover {
            background-color: var(--muted);
            color: var(--foreground);
        }
        .site-header[data-dark="true"] .btn-header-soft {
            background-color: rgba(255, 255, 255, 0.12);
            border-color: rgba(255, 255, 255, 0.24);
            color: var(--on-dark);
        }
        .site-header[data-dark="true"] .btn-header-soft:hover {
            background-color: rgba(255, 255, 255, 0.2);
            color: var(--on-dark);
        }

        .btn-header-logout {
            background-color: var(--primary);
            border: none;
            color: var(--primary-foreground);
            gap: 0.45rem;
            box-shadow: var(--shadow-button);
            white-space: nowrap;
            cursor: pointer;
            transition: opacity 0.15s ease, transform 0.15s ease;
        }
        .btn-header-logout:hover {
            opacity: 0.9;
            color: var(--primary-foreground);
        }
        .site-header[data-dark="true"] .btn-header-logout {
            background-color: var(--on-dark);
            color: var(--navy-deep);
        }
        .site-header[data-dark="true"] .btn-header-logout:hover {
            opacity: 0.92;
            color: var(--navy-deep);
        }
    </style>
    <script type="speculationrules">
    {
        "prerender": [
            {
                "where": {
                    "href_matches": [
                        "/",
                        "{{ route('verification', [], false) }}"
                        @auth
                        , "{{ route('historique', [], false) }}"
                        @endauth
                    ]
                },
                "eagerness": "eager"
            },
            {
                "where": {
                    "href_matches": ["{{ route('verification', [], false) }}?*"]
                },
                "eagerness": "moderate"
            }
        ]
    }
    </script>
    @stack('styles')
</head>
<body class="min-vh-100 d-flex flex-column" style="overflow-x: clip;">
    {{-- En-tête fixe avec fondu progressif --}}
    <header id="site-header" class="site-header print-hidden">
        <div class="site-header-inner">
            <a href="{{ url('/') }}" class="text-decoration-none text-reset" aria-label="DossierClair, accueil">
                <x-logo size="24" />
            </a>

            @if(request()->is('verification*') || request()->is('recapitulatif*') || request()->is('historique*'))
                {{-- En-tête simplifié dans Vérifier mon dossier, Historique et Récapitulatif : Logo à gauche, Mes vérifications + Se déconnecter à droite --}}
                <div class="d-flex align-items-center" style="gap: 0.75rem;">
                    @auth
                        <a href="{{ route('historique') }}" class="btn-pill-sm btn-header-soft">
                            <x-lucide name="clipboard-list" size="15" />
                            <span>Mes vérifications</span>
                        </a>
                        <form method="POST" action="{{ route('logout') }}" class="d-inline m-0">
                            @csrf
                            <button type="submit" class="btn-pill-sm btn-header-logout">
                                <x-lucide name="log-out" size="15" />
                                <span>Se déconnecter</span>
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="btn-pill-sm btn-ink">
                            Se connecter
                        </a>
                    @endauth
                </div>
            @else
                <nav class="d-none d-md-flex align-items-center" style="gap: 2rem;" aria-label="Navigation principale">
                    <a href="{{ url('/#fonctionnalites') }}" class="nav-link-dc">Fonctionnalités</a>
                    <a href="{{ url('/#demarches') }}" class="nav-link-dc">Démarches</a>
                    <a href="{{ url('/#confidentialite') }}" class="nav-link-dc">Confidentialité</a>
                    <a href="{{ url('/#faq') }}" class="nav-link-dc">Questions</a>
                </nav>

                <div class="d-none d-md-flex align-items-center" style="gap: 0.75rem;">
                    @auth
                        <a href="{{ route('historique') }}" class="btn-pill-sm btn-header-soft">
                            <x-lucide name="clipboard-list" size="15" />
                            <span>Mes vérifications</span>
                        </a>
                        @if (auth()->user()->role === 'admin')
                            <a href="{{ route('admin.dashboard') }}" class="btn-pill-sm btn-soft-custom" style="border-radius: 9999px;">
                                Administration
                            </a>
                        @endif
                        <form method="POST" action="{{ route('logout') }}" class="d-inline m-0">
                            @csrf
                            <button type="submit" class="btn-pill-sm btn-header-logout">
                                <x-lucide name="log-out" size="15" />
                                <span>Se déconnecter</span>
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" id="header-login-btn" class="btn-pill-sm btn-ink">
                            <svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/>
                                <polyline points="10 17 15 12 10 7"/>
                                <line x1="15" y1="12" x2="3" y2="12"/>
                            </svg>
                            <span>Se connecter</span>
                        </a>
                    @endauth
                </div>

                <button id="mobile-menu-toggle" class="d-md-none border-0 bg-transparent text-reset p-1" aria-label="Menu" aria-expanded="false">
                    <svg id="menu-icon-bars" viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="4" y1="12" x2="20" y2="12"/>
                        <line x1="4" y1="6" x2="20" y2="6"/>
                        <line x1="4" y1="18" x2="20" y2="18"/>
                    </svg>
                    <svg id="menu-icon-close" class="d-none" viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="18" y1="6" x2="6" y2="18"/>
                        <line x1="6" y1="6" x2="18" y2="18"/>
                    </svg>
                </button>
            @endif
        </div>

        @if(!View::hasSection('simple_header') && !request()->routeIs('verification*') && !request()->is('historique*') && !request()->is('recapitulatif*'))
        {{-- Menu mobile --}}
        <div id="mobile-menu" class="d-none pb-3">
            <div class="mobile-nav-panel">
                <nav class="d-flex flex-column gap-2 mb-3">
                    <a href="{{ url('/#fonctionnalites') }}" class="text-decoration-none text-foreground py-2 px-2 rounded-2">Fonctionnalités</a>
                    <a href="{{ url('/#demarches') }}" class="text-decoration-none text-foreground py-2 px-2 rounded-2">Démarches</a>
                    <a href="{{ url('/#confidentialite') }}" class="text-decoration-none text-foreground py-2 px-2 rounded-2">Confidentialité</a>
                    <a href="{{ url('/#faq') }}" class="text-decoration-none text-foreground py-2 px-2 rounded-2">Questions</a>
                </nav>
                <div class="d-flex flex-column gap-2">
                    @auth
                        <a href="{{ route('historique') }}" class="btn-pill-sm btn-header-soft w-100 text-center">
                            <x-lucide name="clipboard-list" size="15" />
                            <span>Mes vérifications</span>
                        </a>
                        @if (auth()->user()->role === 'admin')
                            <a href="{{ route('admin.dashboard') }}" class="btn-pill-sm btn-soft-custom w-100 text-center" style="border-radius: 9999px;">Administration</a>
                        @endif
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn-pill-sm btn-header-logout w-100">
                                <x-lucide name="log-out" size="15" />
                                <span>Se déconnecter</span>
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="btn-pill-sm btn-ink w-100 text-center">Se connecter</a>
                    @endauth
                </div>
            </div>
        </div>
        @endif
    </header>

    {{-- Contenu principal --}}
    <main class="flex-grow-1">
        @yield('content')
    </main>

    {{-- Pied de page conditionnel selon la page --}}
    @if(request()->is('verification*') || request()->is('recapitulatif*') || request()->is('historique*'))
        {{-- Footer minimal dans Vérifier mon dossier, Historique et Récapitulatif : juste la ligne + copyright --}}
        <footer class="mt-auto print-hidden">
            <div class="mx-auto px-3 px-md-4" style="max-width: 1180px; padding-left: 1.25rem; padding-right: 1.25rem;">
                <div class="border-top d-flex flex-column flex-md-row justify-content-center justify-content-md-between align-items-md-center text-muted-custom" style="padding: 1.5rem 0; gap: 1rem; font-size: 14px;">
                    <p class="mb-0">© 2026 DossierClair. Tous droits réservés.</p>
                    <p class="mb-0">Listes indicatives : le guichet peut demander d'autres pièces.</p>
                </div>
            </div>
        </footer>
    @else
        {{-- Pied de page complet en 3 colonnes --}}
        <footer class="position-relative overflow-hidden mt-auto" style="padding-top: 5rem;">
            <div class="mx-auto px-3 px-md-4" style="max-width: 1180px; padding-left: 1.25rem; padding-right: 1.25rem;">
                <div style="display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 2.5rem;" class="dc-footer-grid">
                    <div>
                        <p class="fw-medium text-muted-custom mb-0" style="font-size: 15px;">DossierClair</p>
                        <ul class="list-unstyled mb-0 d-flex flex-column" style="margin-top: 1.25rem; gap: 0.75rem;">
                            <li><a href="{{ route('verification') }}" class="footer-link-dc">Vérifier mon dossier</a></li>
                            <li><a href="{{ url('/#fonctionnalites') }}" class="footer-link-dc">Fonctionnalités</a></li>
                            <li><a href="{{ url('/#confidentialite') }}" class="footer-link-dc">Confidentialité</a></li>
                            <li><a href="{{ url('/#faq') }}" class="footer-link-dc">Questions fréquentes</a></li>
                        </ul>
                    </div>
                    <div>
                        <p class="fw-medium text-muted-custom mb-0" style="font-size: 15px;">Démarches</p>
                        <ul class="list-unstyled mb-0 d-flex flex-column" style="margin-top: 1.25rem; gap: 0.75rem;">
                            <li><a href="{{ route('verification', ['d' => 'passeport', 'e' => 2]) }}" class="footer-link-dc">Passeport</a></li>
                            <li><a href="{{ route('verification', ['d' => 'cin', 'e' => 2]) }}" class="footer-link-dc">Carte d'identité nationale</a></li>
                            <li><a href="{{ route('verification', ['d' => 'location', 'e' => 2]) }}" class="footer-link-dc">Dossier de location</a></li>
                        </ul>
                    </div>
                    <div>
                        <p class="fw-medium text-muted-custom mb-0" style="font-size: 15px;">Sources officielles</p>
                        <ul class="list-unstyled mb-0 d-flex flex-column" style="margin-top: 1.25rem; gap: 0.75rem;">
                            <li><a href="https://www.pn.gov.mg/passport/liste-piece" target="_blank" rel="noreferrer" class="footer-link-dc">Police nationale · passeport</a></li>
                            <li><a href="https://torolalana.gov.mg/fr/services/obtenir-sa-carte-nationale-d-identite/" target="_blank" rel="noreferrer" class="footer-link-dc">Torolalana · carte d'identité</a></li>
                        </ul>
                    </div>
                </div>

                <div class="border-top d-flex flex-column flex-md-row justify-content-center justify-content-md-between align-items-md-center text-muted-custom" style="margin-top: 3.5rem; min-height: 7rem; padding: 2rem 0; gap: 1rem; font-size: 14px;">
                    <p class="mb-0">© 2026 DossierClair. Tous droits réservés.</p>
                    <p class="mb-0">Listes indicatives : le guichet peut demander d'autres pièces.</p>
                </div>
            </div>
        </footer>
    @endif
    <style>
        @media (min-width: 768px) {
            .dc-footer-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr)) !important;
            }
        }
    </style>

    @livewireScripts
    <script>
        // Détecteur de bascule claire / sombre sur le scroll pour le header
        document.addEventListener('DOMContentLoaded', () => {
            const header = document.getElementById('site-header');
            const loginBtn = document.getElementById('header-login-btn');
            const probe = 34;

            const updateHeaderTheme = () => {
                let isDark = false;
                document.querySelectorAll('[data-header-theme="dark"]').forEach((el) => {
                    const r = el.getBoundingClientRect();
                    if (r.top <= probe && r.bottom >= probe) {
                        isDark = true;
                    }
                });

                if (isDark) {
                    header.setAttribute('data-dark', 'true');
                    if (loginBtn) {
                        loginBtn.classList.remove('btn-ink');
                        loginBtn.classList.add('btn-light-custom');
                    }
                } else {
                    header.removeAttribute('data-dark');
                    if (loginBtn) {
                        loginBtn.classList.remove('btn-light-custom');
                        loginBtn.classList.add('btn-ink');
                    }
                }
            };

            window.addEventListener('scroll', updateHeaderTheme, { passive: true });
            window.addEventListener('resize', updateHeaderTheme);
            updateHeaderTheme();

            const toggleBtn = document.getElementById('mobile-menu-toggle');
            const mobileMenu = document.getElementById('mobile-menu');
            const iconBars = document.getElementById('menu-icon-bars');
            const iconClose = document.getElementById('menu-icon-close');

            const updateHeaderThemeWithMenu = () => {
                const isOpen = mobileMenu && !mobileMenu.classList.contains('d-none');
                if (isOpen) {
                    header.removeAttribute('data-dark');
                    if (loginBtn) {
                        loginBtn.classList.remove('btn-light-custom');
                        loginBtn.classList.add('btn-ink');
                    }
                    return;
                }
                updateHeaderTheme();
            };

            window.removeEventListener('scroll', updateHeaderTheme);
            window.removeEventListener('resize', updateHeaderTheme);
            window.addEventListener('scroll', updateHeaderThemeWithMenu, { passive: true });
            window.addEventListener('resize', updateHeaderThemeWithMenu);
            updateHeaderThemeWithMenu();

            if (toggleBtn && mobileMenu) {
                toggleBtn.addEventListener('click', () => {
                    const isOpen = !mobileMenu.classList.contains('d-none');
                    if (isOpen) {
                        mobileMenu.classList.add('d-none');
                        iconBars.classList.remove('d-none');
                        iconClose.classList.add('d-none');
                        toggleBtn.setAttribute('aria-expanded', 'false');
                    } else {
                        mobileMenu.classList.remove('d-none');
                        iconBars.classList.add('d-none');
                        iconClose.classList.remove('d-none');
                        toggleBtn.setAttribute('aria-expanded', 'true');
                    }
                    updateHeaderThemeWithMenu();
                });

                mobileMenu.querySelectorAll('a').forEach((link) => {
                    link.addEventListener('click', () => {
                        mobileMenu.classList.add('d-none');
                        iconBars.classList.remove('d-none');
                        iconClose.classList.add('d-none');
                        toggleBtn.setAttribute('aria-expanded', 'false');
                        updateHeaderThemeWithMenu();
                    });
                });
            }

            // Scroll reveal animation observer
            const reveals = document.querySelectorAll('.reveal');
            if ('IntersectionObserver' in window) {
                const revealObserver = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('is-visible');
                            revealObserver.unobserve(entry.target);
                        }
                    });
                }, { threshold: 0.1 });

                reveals.forEach(r => revealObserver.observe(r));
            } else {
                reveals.forEach(r => r.classList.add('is-visible'));
            }
        });
    </script>
    @stack('scripts')
</body>
</html>
