@extends('layouts.app')

@section('title', "Conditions d'utilisation — DossierClair")

@section('content')
<div class="mx-auto px-3 px-md-4" style="max-width: 780px; padding-top: 7rem; padding-bottom: 5rem;">
    <a href="{{ route('login') }}" class="d-inline-flex align-items-center gap-2 text-decoration-none text-muted-custom" style="font-size: 14px; transition: color 0.15s ease;">
        <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="m12 19-7-7 7-7"/><path d="M19 12H5"/>
        </svg>
        <span>Retour à la connexion</span>
    </a>

    <h1 class="font-display mt-4 mb-0" style="font-size: clamp(36px, 4vw, 46px); line-height: 1.08;">
        Conditions d'utilisation
    </h1>
    <p class="mt-3 text-muted-custom mb-0" style="font-size: 14px;">Dernière mise à jour : novembre 2026</p>

    <div class="mt-5 d-flex flex-column gap-4" style="font-size: 15px; line-height: 1.7; color: rgba(20, 17, 13, 0.9);">
        <section>
            <h2 class="font-display text-foreground mb-2" style="font-size: 24px;">1. Objet du service</h2>
            <p class="mb-0">
                DossierClair est un outil d'aide à la préparation de dossiers administratifs à Madagascar
                (passeport, carte d'identité nationale, dossier de location et démarches associées). Il vous
                permet de cocher les pièces réunies et d'obtenir un récapitulatif avant de vous présenter au guichet.
            </p>
        </section>

        <section>
            <h2 class="font-display text-foreground mb-2" style="font-size: 24px;">2. Caractère indicatif</h2>
            <p class="mb-0">
                Les listes de pièces et points de contrôle sont fournis à titre indicatif, sur la base des
                sources officielles publiques. L'administration, le fokontany ou le bailleur reste seul
                décisionnaire et peut demander des justificatifs complémentaires selon votre situation.
            </p>
        </section>

        <section>
            <h2 class="font-display text-foreground mb-2" style="font-size: 24px;">3. Absence de dépôt de documents</h2>
            <p class="mb-0">
                DossierClair ne reçoit, ne stocke et ne transmet aucun document officiel, scan ou photographie
                de vos pièces d'identité. Vous cochez uniquement l'état de préparation de votre dossier.
            </p>
        </section>

        <section>
            <h2 class="font-display text-foreground mb-2" style="font-size: 24px;">4. Compte et accès</h2>
            <p class="mb-0">
                L'accès à l'assistant de vérification et à votre historique personnel nécessite un compte
                DossierClair (créé par adresse e-mail ou via Google). Vos identifiants sont strictement
                personnels et confidentiels.
            </p>
        </section>

        <section>
            <h2 class="font-display text-foreground mb-2" style="font-size: 24px;">5. Responsabilité</h2>
            <p class="mb-0">
                Nous veillons à la clarté et à l'exactitude des informations présentées, sans pouvoir garantir
                l'acceptation finale d'un dossier par un organisme tiers. Pour toute question liée à vos données,
                consultez notre
                <a href="{{ route('privacy') }}" class="text-foreground text-decoration-underline" style="text-underline-offset: 4px;">
                    Politique de confidentialité
                </a>.
            </p>
        </section>
    </div>
</div>
@endsection
