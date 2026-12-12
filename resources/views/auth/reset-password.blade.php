@extends('layouts.auth')

@section('title', 'Nouveau mot de passe — DossierClair')

@section('content')
<div class="auth-page-grid">

    {{-- Panneau gauche éditorial bleu marine (Desktop) --}}
    <aside class="auth-editorial-panel">
        <a href="{{ url('/') }}" class="auth-editorial-logo" aria-label="DossierClair, accueil">
            <x-logo size="24" />
        </a>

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

        <p class="auth-editorial-copy">
            © 2026 DossierClair · Assistant de vérification de dossiers à Madagascar
        </p>
    </aside>

    {{-- Panneau droit formulaire --}}
    <main class="auth-right-main">
        <div class="auth-top-bar">
            <a href="{{ route('login') }}" class="auth-back-link" aria-label="Retour à la connexion">
                <svg class="auth-back-icon" viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="m12 19-7-7 7-7"/>
                    <path d="M19 12H5"/>
                </svg>
                <span>Retour à la connexion</span>
            </a>
            <a href="{{ url('/') }}" class="auth-mobile-logo" aria-label="DossierClair">
                <x-logo size="20" />
            </a>
        </div>

        <div class="auth-card-outer" style="padding-top: 3.5rem;">
            <div class="auth-card-inner w-100">
                <div>
                    <h1 class="auth-form-title">Nouveau mot de passe</h1>
                    <p class="auth-form-sub mt-2">
                        Choisissez un nouveau mot de passe sécurisé pour votre compte (au moins 8 caractères).
                    </p>
                </div>

                @if ($errors->any())
                    <div class="auth-alert-error mt-4" role="alert">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('password.update') }}" class="d-flex flex-column gap-3 mt-5" novalidate>
                    @csrf
                    <input type="hidden" name="token" value="{{ $token }}">

                    <div>
                        <label for="reset-email" class="auth-field-label">Adresse e-mail</label>
                        <input id="reset-email" type="email" name="email" class="auth-input"
                               value="{{ old('email', $email) }}" required readonly style="background-color: var(--muted);">
                    </div>

                    <div>
                        <label for="reset-password" class="auth-field-label">Nouveau mot de passe</label>
                        <div class="auth-password-wrap">
                            <input id="reset-password" type="password" name="password" class="auth-input {{ $errors->has('password') ? 'is-invalid-dc' : '' }}"
                                   placeholder="8 caractères minimum" required autofocus autocomplete="new-password">
                            <button type="button" class="auth-password-toggle" onclick="togglePass('reset-password', this)" aria-label="Afficher le mot de passe">
                                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0z"/>
                                    <circle cx="12" cy="12" r="3"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div>
                        <label for="reset-password-confirmation" class="auth-field-label">Confirmer le nouveau mot de passe</label>
                        <div class="auth-password-wrap">
                            <input id="reset-password-confirmation" type="password" name="password_confirmation" class="auth-input"
                                   placeholder="Confirmez le nouveau mot de passe" required autocomplete="new-password">
                            <button type="button" class="auth-password-toggle" onclick="togglePass('reset-password-confirmation', this)" aria-label="Afficher le mot de passe">
                                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0z"/>
                                    <circle cx="12" cy="12" r="3"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="auth-submit-btn mt-1">
                        Réinitialiser mon mot de passe
                    </button>
                </form>
            </div>
        </div>

        <div class="auth-mobile-copy">
            © 2026 DossierClair
        </div>
    </main>
</div>
@endsection
