@extends('layouts.app')

@section('title', 'Politique de confidentialité — DossierClair')

@section('content')
<div class="mx-auto px-3 px-md-4" style="max-width: 780px; padding-top: 7rem; padding-bottom: 5rem;">
    <a href="{{ route('login') }}" class="d-inline-flex align-items-center gap-2 text-decoration-none text-muted-custom" style="font-size: 14px; transition: color 0.15s ease;">
        <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="m12 19-7-7 7-7"/><path d="M19 12H5"/>
        </svg>
        <span>Retour à la connexion</span>
    </a>

    <h1 class="font-display mt-4 mb-0" style="font-size: clamp(36px, 4vw, 46px); line-height: 1.08;">
        Politique de confidentialité
    </h1>
    <p class="mt-3 text-muted-custom mb-0" style="font-size: 14px;">Dernière mise à jour : novembre 2026</p>

    <div class="mt-5 d-flex flex-column gap-4" style="font-size: 15px; line-height: 1.7; color: rgba(20, 17, 13, 0.9);">
        <section>
            <h2 class="font-display text-foreground mb-2" style="font-size: 24px;">1. Vos documents restent chez vous</h2>
            <p class="mb-0">
                DossierClair ne vous demande jamais de téléverser de pièces d'identité ni de justificatifs.
                Vous cochez simplement l'état de préparation de votre dossier : aucun fichier ou scan n'est
                envoyé ni conservé sur nos serveurs.
            </p>
        </section>

        <section>
            <h2 class="font-display text-foreground mb-2" style="font-size: 24px;">2. Données enregistrées dans votre compte</h2>
            <p class="mb-0">
                Lorsque vous créez un compte ou effectuez une vérification, vos informations de profil
                (nom, adresse e-mail) et vos vérifications (démarche choisie, réponses de situation, cases
                cochées et jeton de partage) sont enregistrées de manière sécurisée dans notre base de données
                PostgreSQL afin que vous puissiez retrouver votre historique et vos récapitulatifs à tout moment.
            </p>
        </section>

        <section>
            <h2 class="font-display text-foreground mb-2" style="font-size: 24px;">3. Accès et partage de vos récapitulatifs</h2>
            <p class="mb-0">
                Vos vérifications ne sont visibles que par vous depuis votre espace personnel. Si vous choisissez
                de partager le lien unique d'un récapitulatif, toute personne disposant de ce lien peut le
                consulter en lecture seule. Vous pouvez supprimer vos vérifications à tout moment depuis votre
                historique.
            </p>
        </section>

        <section>
            <h2 class="font-display text-foreground mb-2" style="font-size: 24px;">4. Polices web et authentification Google</h2>
            <p class="mb-0">
                Les polices d'affichage (Fraunces et Geist) sont chargées depuis Google Fonts. Si vous utilisez
                la connexion via Google, seules les informations nécessaires à l'identification de votre compte
                (nom, adresse e-mail, identifiant Google) sont récupérées. Le site n'intègre aucun traceur publicitaire.
            </p>
        </section>

        <section>
            <h2 class="font-display text-foreground mb-2" style="font-size: 24px;">5. Liens utiles</h2>
            <p class="mb-0">
                Consultez également nos
                <a href="{{ route('terms') }}" class="text-foreground text-decoration-underline" style="text-underline-offset: 4px;">
                    Conditions d'utilisation
                </a>
                pour connaître le cadre d'usage de l'assistant.
            </p>
        </section>
    </div>
</div>
@endsection
