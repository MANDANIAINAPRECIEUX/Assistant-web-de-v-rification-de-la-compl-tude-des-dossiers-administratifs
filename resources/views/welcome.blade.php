@extends('layouts.app')

@section('title', 'DossierClair — Vérifiez que votre dossier administratif est complet')

@push('styles')
<style>
    .dc-container {
        max-width: 1180px;
        margin-left: auto;
        margin-right: auto;
    }

    /* 1. HERO */
    .hero-section-v2 {
        position: relative;
        padding: 8rem 1rem 0;
    }
    @media (min-width: 768px) {
        .hero-section-v2 {
            padding: 10rem 2rem 0;
        }
    }
    .hero-h1 {
        font-family: var(--font-display);
        font-size: 44px;
        line-height: 1.02;
        font-weight: 360;
        font-optical-sizing: auto;
        font-variation-settings: "SOFT" 100, "WONK" 0;
        letter-spacing: -0.03em;
    }
    @media (min-width: 768px) {
        .hero-h1 {
            font-size: 64px;
        }
    }
    .hero-subtitle {
        margin: 1.5rem auto 0;
        max-width: 34rem;
        font-size: 1.125rem;
        line-height: 1.625;
        color: var(--muted-foreground);
    }
    @media (min-width: 768px) {
        .hero-subtitle {
            font-size: 1.25rem;
        }
    }
    .hero-cta-wrap {
        margin-top: 2rem;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 1rem;
    }
    .hero-sky-panel {
        position: relative;
        margin-top: 3.5rem;
        overflow: hidden;
        border-radius: var(--radius-panel);
        padding: 2rem 1rem;
        box-shadow: var(--shadow-panel);
    }
    @media (min-width: 768px) {
        .hero-sky-panel {
            margin-top: 4rem;
            padding: 3rem 2.5rem;
        }
    }
    /* ── NOUVEAU HERO SHOWCASE : Éventail de cartes glissant dans la chemise ── */
    .hero-stage-container {
        height: 370px;
    }
    @media (min-width: 640px) {
        .hero-stage-container {
            height: 400px;
        }
    }
    @media (min-width: 768px) {
        .hero-stage-container {
            height: 420px;
        }
    }

    /* Chemise du dossier - rabat arrière */
    .hero-folder-back {
        position: absolute;
        bottom: 0.75rem;
        left: 50%;
        transform: translateX(-50%);
        height: 156px;
        width: min(92%, 460px);
        border-radius: 26px;
        border: 1px solid rgba(229, 225, 215, 0.8);
        background-color: var(--note);
        box-shadow: var(--shadow-card);
    }
    @media (min-width: 768px) {
        .hero-folder-back {
            height: 172px;
        }
    }
    .hero-folder-tab {
        position: absolute;
        top: -1.5rem;
        left: 1.75rem; /* left-7 */
        display: flex;
        height: 1.75rem;
        align-items: center;
        border-top-left-radius: 1rem;
        border-top-right-radius: 1rem;
        border: 1px solid rgba(229, 225, 215, 0.8);
        border-bottom: none;
        background-color: var(--note);
        padding-left: 1rem;
        padding-right: 1rem;
        font-size: 0.75rem;
        font-weight: 500;
        color: var(--muted-foreground);
    }

    /* Chemise du dossier - poche avant */
    .hero-folder-front {
        pointer-events: none;
        position: absolute;
        bottom: 0.75rem;
        left: 50%;
        z-index: 30;
        transform: translateX(-50%);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        height: 126px;
        width: min(92%, 460px);
        border-radius: 24px;
        border: 1px solid var(--border);
        background-color: rgba(255, 254, 251, 0.95);
        padding: 1.25rem;
        box-shadow: var(--shadow-float);
        backdrop-filter: blur(8px);
    }
    @media (min-width: 768px) {
        .hero-folder-front {
            height: 138px;
            padding: 1.5rem;
        }
    }
    .hero-folder-notch {
        height: 6px;
        width: 56px;
        align-self: center;
        border-radius: 9999px;
        background-color: rgba(229, 225, 215, 0.8);
    }

    /* Cartes individuelles de pièces */
    .hero-fanned-card {
        top: 1rem;
        left: 50%;
        width: 156px;
        border-radius: 1rem;
        border: 1px solid var(--border);
        background-color: var(--card);
        padding: 0.75rem;
        box-shadow: var(--shadow-float);
        will-change: transform;
        transition: border-color 0.3s ease;
    }
    @media (min-width: 640px) {
        .hero-fanned-card {
            width: 196px;
        }
    }
    @media (min-width: 768px) {
        .hero-fanned-card {
            top: 1.25rem;
            width: 208px;
            padding: 1rem;
        }
    }
    .hero-fanned-card.is-conformed {
        border-color: rgba(33, 145, 78, 0.4);
    }
    .hero-card-title {
        margin-top: 0.625rem;
        font-size: 13px;
        line-height: 1.3;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    @media (min-width: 768px) {
        .hero-card-title {
            font-size: 14px;
        }
    }
    .hero-card-check {
        margin-top: 0.375rem;
        font-size: 11px;
        line-height: 1.3;
    }
    .hero-status-badge {
        transition: background-color 0.3s ease, color 0.3s ease;
    }
    .hero-status-badge.is-checking {
        background-color: var(--note);
        color: var(--muted-foreground);
    }
    .hero-status-badge.is-conformed {
        background-color: var(--success-soft);
        color: var(--success);
    }

    /* Carte de progression (anneau) */
    .hero-progress-card {
        z-index: 40;
        margin-top: 0.5rem;
        width: 100%;
        max-width: 460px;
        border-radius: 1.5rem;
        border: 1px solid rgba(229, 225, 215, 0.8);
        background-color: rgba(255, 254, 251, 0.95);
        padding: 1rem 1.25rem;
        box-shadow: var(--shadow-float);
        backdrop-filter: blur(8px);
    }
    @media (min-width: 640px) {
        .hero-progress-card {
            padding: 1rem 1.5rem;
        }
    }
        background-color: var(--muted);
        font-size: 11px;
        flex-shrink: 0;
    }
    .hero-question-box {
        margin-top: 1.5rem;
        border-radius: 1rem;
        border: 1px solid var(--border);
        background-color: rgba(255, 253, 243, 0.9);
        padding: 1rem;
    }
    @media (min-width: 768px) {
        .hero-question-box {
            padding: 1.25rem;
        }
    }
    .hero-choice-pill {
        border-radius: 9999px;
        border: 1px solid var(--border);
        background-color: var(--card);
        color: var(--muted-foreground);
        padding: 0.375rem 0.75rem;
        font-size: 0.75rem;
        font-weight: 500;
    }
    @media (min-width: 640px) {
        .hero-choice-pill {
            font-size: 0.875rem;
        }
    }
    .hero-choice-pill.is-selected {
        border-color: var(--sky);
        background-color: rgba(74, 152, 224, 0.1);
        color: var(--foreground);
    }
    .hero-docs-list {
        margin: 0.75rem 0 0;
        padding: 0 1rem;
        list-style: none;
        border-radius: 1rem;
        border: 1px solid var(--border);
        background-color: rgba(255, 253, 243, 0.9);
    }
    .hero-docs-list > li + li {
        border-top: 1px solid var(--border);
    }
    .hero-docs-list > li {
        display: flex;
        align-items: flex-start;
        gap: 0.75rem;
        padding: 0.875rem 0;
    }

    /* 2. DEMARCHES STRIP */
    .demarches-strip-section {
        scroll-margin-top: 5rem;
        padding: 6rem 1rem;
    }
    @media (min-width: 768px) {
        .demarches-strip-section {
            padding: 7rem 2rem;
        }
    }
    .demarches-strip-list {
        margin: 2rem 0 0;
        padding: 0;
        list-style: none;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: center;
        column-gap: 3rem;
        row-gap: 1.5rem;
        color: rgba(105, 102, 92, 0.8);
    }
    .demarche-strip-link {
        display: inline-flex;
        align-items: center;
        gap: 0.625rem;
        font-size: 1.5rem;
        color: rgba(105, 102, 92, 0.8);
        text-decoration: none;
        transition: color 0.2s ease;
    }
    @media (min-width: 768px) {
        .demarche-strip-link {
            font-size: 28px;
        }
    }
    .demarche-strip-link:hover {
        color: var(--foreground);
    }
    .demarche-strip-arrow {
        width: 20px;
        height: 20px;
        transform: translateX(-4px);
        opacity: 0;
        transition: all 0.2s ease;
    }
    .demarche-strip-link:hover .demarche-strip-arrow {
        transform: translateX(0);
        opacity: 1;
    }

    /* 3 & 5. SECTIONS 2-COL (DocumentsSection & ProjectSection) */
    .landing-section-2col {
        padding: 5rem 1rem;
    }
    @media (min-width: 768px) {
        .landing-section-2col {
            padding: 7rem 2rem;
        }
    }
    .grid-2col-dc {
        display: grid;
        align-items: center;
        gap: 3rem;
    }
    @media (min-width: 768px) {
        .grid-2col-dc {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 4rem;
        }
    }
    .section-h2 {
        font-family: var(--font-display);
        font-size: 38px;
        line-height: 1.05;
        font-weight: 360;
        font-optical-sizing: auto;
        font-variation-settings: "SOFT" 100, "WONK" 0;
        letter-spacing: -0.03em;
    }
    @media (min-width: 768px) {
        .section-h2 {
            font-size: 50px;
        }
    }
    .section-lead {
        margin-top: 1.5rem;
        max-width: 30rem;
        font-size: 1.125rem;
        line-height: 1.625;
        color: var(--muted-foreground);
    }
    @media (min-width: 768px) {
        .section-lead {
            font-size: 1.25rem;
        }
    }
    .note-box-dc {
        margin-top: 2rem;
        display: flex;
        max-width: 27rem;
        gap: 0.75rem;
        border-radius: 1rem;
        background-color: var(--note);
        padding: 1rem;
        font-size: 15px;
        line-height: 1.625;
        color: rgba(20, 17, 13, 0.85);
    }

    /* DocumentsSection right panel */
    .docs-panel {
        position: relative;
        overflow: hidden;
        border-radius: var(--radius-panel);
        padding: 2rem 1.25rem 2.5rem;
        box-shadow: var(--shadow-panel);
    }
    @media (min-width: 768px) {
        .docs-panel {
            padding: 2rem 2.75rem 2.5rem;
        }
    }
    .docs-question-card {
        border-radius: 1.5rem;
        background-color: rgba(255, 255, 255, 0.95);
        padding: 1.25rem;
        box-shadow: var(--shadow-float);
    }
    .docs-option-pill {
        border-radius: 0.75rem;
        border: 2px solid transparent;
        background-color: var(--muted);
        padding: 0.375rem 0.75rem;
        font-size: 13px;
        font-weight: 500;
        transition: all 0.5s ease;
    }
    .docs-option-pill.is-selected {
        border-color: var(--foreground);
        background-color: var(--card);
        box-shadow: var(--shadow-card);
    }
    .docs-timeline {
        position: relative;
        margin: 1rem 0 0;
        padding-left: 2rem;
        list-style: none;
    }
    .docs-timeline > li + li {
        margin-top: 0.5rem; /* space-y-2 */
    }
    .docs-timeline-line {
        position: absolute;
        top: 1.5rem;
        bottom: 1.5rem;
        left: 11px;
        width: 1px;
        background-color: rgba(255, 253, 243, 0.8);
    }
    .docs-timeline-dot {
        position: absolute;
        left: -2rem; /* -left-8 */
        top: 50%;
        width: 14px;
        height: 14px;
        transform: translateY(-50%);
        border-radius: 9999px;
        border: 3px solid var(--sky);
        background-color: var(--on-dark);
    }
    .docs-timeline-dot.is-highlight {
        border-color: var(--highlight-ring);
    }
    .docs-card-item {
        border-radius: 0.75rem;
        background-color: var(--card);
        padding: 0.625rem 0.875rem;
        box-shadow: var(--shadow-card);
    }
    .docs-card-item.is-highlight {
        box-shadow: 0 0 0 2px var(--highlight-ring), var(--shadow-card);
    }

    /* 4. PRIVACY SECTION */
    .privacy-section-outer {
        padding: 2.5rem 1rem;
    }
    @media (min-width: 768px) {
        .privacy-section-outer {
            padding: 2.5rem 2rem;
        }
    }
    .privacy-panel {
        display: grid;
        align-items: center;
        gap: 2.5rem;
        overflow: hidden;
        border-radius: var(--radius-panel);
        background-image: var(--gradient-navy);
        padding: 4rem 1.5rem;
        color: var(--on-dark);
        box-shadow: var(--shadow-panel);
    }
    @media (min-width: 768px) {
        .privacy-panel {
            grid-template-columns: 1.1fr 1fr;
            padding: 6rem 4rem;
        }
    }
    .privacy-h2 {
        font-family: var(--font-display);
        font-size: 38px;
        line-height: 1.05;
        font-weight: 360;
        font-optical-sizing: auto;
        font-variation-settings: "SOFT" 100, "WONK" 0;
        letter-spacing: -0.03em;
        color: var(--on-dark);
    }
    @media (min-width: 768px) {
        .privacy-h2 {
            font-size: 46px;
        }
    }
    .privacy-list {
        margin: 2rem 0 0;
        padding: 0;
        list-style: none;
        display: flex;
        flex-direction: column;
        gap: 1.25rem; /* space-y-5 */
    }

    /* 5. PROJECT SECTION */
    .project-panel {
        position: relative;
        overflow: hidden;
        border-radius: var(--radius-panel);
        padding: 2rem 1rem 3rem;
        box-shadow: var(--shadow-panel);
    }
    @media (min-width: 768px) {
        .project-panel {
            padding: 2rem 2.75rem 3rem;
        }
    }
    .project-card {
        position: relative;
        border-radius: 1.5rem;
        background-color: rgba(255, 255, 255, 0.95);
        padding: 1.25rem;
        box-shadow: var(--shadow-float);
        backdrop-filter: blur(8px);
    }
    .recap-tab-btn {
        border: none;
        background: transparent;
        border-bottom: 2px solid transparent;
        margin-bottom: -1px;
        padding: 0 0 0.5rem 0;
        font-size: 13px;
        color: var(--muted-foreground);
        cursor: pointer;
        transition: color 0.15s ease, border-color 0.15s ease;
    }
    .recap-tab-btn:hover {
        color: var(--foreground);
    }
    .recap-tab-btn.is-active {
        border-bottom-color: var(--foreground);
        color: var(--foreground);
    }

    /* 6. TESTIMONIAL SECTION */
    .testimonial-section-v2 {
        padding: 6rem 1rem;
    }
    @media (min-width: 768px) {
        .testimonial-section-v2 {
            padding: 8rem 2rem;
        }
    }
    .quote-v2 {
        font-family: var(--font-display);
        font-size: 28px;
        line-height: 1.2;
        font-weight: 360;
        font-optical-sizing: auto;
        font-variation-settings: "SOFT" 100, "WONK" 0;
        letter-spacing: -0.03em;
    }
    @media (min-width: 768px) {
        .quote-v2 {
            font-size: 44px;
        }
    }
    .quote-word {
        transition: opacity 0.5s ease, filter 0.5s ease;
    }
    .big-steps-number {
        font-family: var(--font-display);
        font-size: 72px;
        line-height: 1;
        font-weight: 360;
        font-optical-sizing: auto;
        font-variation-settings: "SOFT" 100, "WONK" 0;
        letter-spacing: -0.03em;
    }
    @media (min-width: 768px) {
        .big-steps-number {
            font-size: 88px;
        }
    }

    /* 7. FAQ SECTION */
    .faq-grid-dc {
        display: grid;
        gap: 2.5rem;
    }
    @media (min-width: 768px) {
        .faq-grid-dc {
            grid-template-columns: 1fr 1.15fr;
            gap: 4rem;
        }
    }
    .faq-sticky-h2 {
        font-family: var(--font-display);
        font-size: 38px;
        line-height: 1.05;
        font-weight: 360;
        font-optical-sizing: auto;
        font-variation-settings: "SOFT" 100, "WONK" 0;
        letter-spacing: -0.03em;
    }
    @media (min-width: 768px) {
        .faq-sticky-h2 {
            position: sticky;
            top: 7rem;
            font-size: 50px;
        }
    }
    .faq-item-dc {
        border-bottom: 1px solid var(--border);
    }
    .faq-trigger-dc {
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1.5rem;
        padding: 1.25rem 0;
        background: transparent;
        border: none;
        text-align: left;
        font-size: 17px;
        font-weight: 500;
        color: var(--foreground);
        cursor: pointer;
        transition: opacity 0.15s ease;
    }
    @media (min-width: 768px) {
        .faq-trigger-dc {
            font-size: 1.125rem;
        }
    }
    .faq-trigger-dc:hover {
        opacity: 0.75;
    }
    .faq-plus-icon {
        width: 20px;
        height: 20px;
        flex-shrink: 0;
        color: var(--muted-foreground);
        transition: transform 0.3s ease;
    }
    .faq-trigger-dc[aria-expanded="true"] .faq-plus-icon {
        transform: rotate(45deg);
    }
    .faq-content-dc {
        overflow: hidden;
        max-height: 0;
        transition: max-height 0.3s ease, opacity 0.3s ease;
        opacity: 0;
    }
    .faq-content-dc.is-open {
        max-height: 320px;
        opacity: 1;
    }

    /* 8. FINAL CTA */
    .final-cta-section {
        scroll-margin-top: 5rem;
        padding: 4rem 1rem;
    }
    @media (min-width: 768px) {
        .final-cta-section {
            padding: 6rem 2rem;
        }
    }
    .final-cta-panel {
        position: relative;
        display: flex;
        min-height: 520px;
        align-items: center;
        overflow: hidden;
        border-radius: var(--radius-panel);
        box-shadow: var(--shadow-panel);
    }
    @media (min-width: 768px) {
        .final-cta-panel {
            min-height: 580px;
        }
    }
    .final-cta-overlay {
        position: absolute;
        inset: 0;
        background: rgba(10, 24, 59, 0.5);
    }
    @media (min-width: 768px) {
        .final-cta-overlay {
            background: linear-gradient(to right, rgba(10, 24, 59, 0.8), rgba(10, 24, 59, 0.35), transparent);
        }
    }
    .final-cta-content {
        position: relative;
        max-width: 36rem; /* max-w-xl */
        padding: 4rem 1.75rem;
        color: var(--on-dark);
    }
    @media (min-width: 768px) {
        .final-cta-content {
            padding: 4rem 4rem;
        }
    }
    .final-cta-h2 {
        font-family: var(--font-display);
        font-size: 40px;
        line-height: 1.04;
        font-weight: 360;
        font-optical-sizing: auto;
        font-variation-settings: "SOFT" 100, "WONK" 0;
        letter-spacing: -0.03em;
        color: var(--on-dark);
    }
    @media (min-width: 768px) {
        .final-cta-h2 {
            font-size: 56px;
        }
    }
</style>
@endpush

@section('content')

{{-- ═══════════════════════════════════════════════════════
     1. HERO
═══════════════════════════════════════════════════════ --}}
<section id="top" class="hero-section-v2">
    <div class="dc-container">
        <div class="reveal mx-auto text-center" style="max-width: 48rem;">
            <h1 class="hero-h1 mb-0">
                Préparez votre dossier, étape par étape
            </h1>
            <p class="hero-subtitle mb-0">
                Choisissez une démarche, indiquez votre situation et obtenez une liste claire des pièces
                à réunir.
            </p>
            <div class="hero-cta-wrap">
                <a href="{{ route('verification') }}" class="btn-pill btn-ink text-decoration-none">
                    <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M14.536 21.686a.5.5 0 0 0 .937-.024l6.5-19a.496.496 0 0 0-.635-.635l-19 6.5a.5.5 0 0 0-.024.937l7.93 3.18a2 2 0 0 1 1.112 1.11z"/>
                        <path d="m21.854 2.147-10.94 10.939"/>
                    </svg>
                    <span>Vérifier mon dossier</span>
                </a>
            </div>
        </div>

        {{-- ═══════════════════════════════════════════════════════
             HERO SHOWCASE : Éventail de pièces glissant dans la chemise
             au défilement et suivant la souris
             ═══════════════════════════════════════════════════════ --}}
        <div id="hero-showcase-panel"
             class="hero-sky-panel position-relative overflow-hidden"
             style="box-shadow: var(--shadow-panel);"
             aria-label="Animation de pièces qui se rangent une à une dans une chemise en papier">
            <img src="{{ asset('images/sky-blue.jpg') }}" alt="" class="pointer-events-none position-absolute top-0 start-0 w-100 h-100 object-fit-cover" loading="lazy">

            <div class="position-relative mx-auto d-flex flex-column align-items-center" style="max-width: 960px;">
                {{-- Scène : Éventail de pièces glissant dans la chemise --}}
                <div class="hero-stage-container position-relative w-100">
                    {{-- Rabat arrière de la chemise (Back flap) --}}
                    <div aria-hidden="true" class="hero-folder-back">
                        <div class="hero-folder-tab">
                            Passeport · mineur
                        </div>
                    </div>

                    {{-- 5 Cartes de pièces en éventail --}}
                    @php
                        $heroPieces = [
                            [
                                'id' => 'acte',
                                'title' => 'Copie intégrale d\'acte de naissance',
                                'category' => 'État civil',
                                'check' => 'Datée de moins de 6 mois',
                            ],
                            [
                                'id' => 'residence',
                                'title' => 'Certificat de résidence',
                                'category' => 'Domicile',
                                'check' => 'Daté de moins de 3 mois',
                            ],
                            [
                                'id' => 'photos',
                                'title' => '3 photos d\'identité',
                                'category' => 'Identité',
                                'check' => 'Récentes et identiques',
                            ],
                            [
                                'id' => 'autorisationParentale',
                                'title' => 'Autorisation parentale légalisée',
                                'category' => 'Mineur',
                                'check' => 'Signée par les deux parents',
                            ],
                            [
                                'id' => 'cinParents',
                                'title' => 'Photocopies certifiées des CIN des parents',
                                'category' => 'Mineur',
                                'check' => 'Certifiées conformes',
                            ],
                        ];
                    @endphp

                    @foreach($heroPieces as $idx => $p)
                        <article id="hero-card-{{ $idx }}"
                                 class="hero-fanned-card position-absolute"
                                 data-card-index="{{ $idx }}">
                            <div class="d-flex align-items-center justify-content-between gap-2">
                                <span class="text-truncate fw-medium text-muted-custom" style="font-size: 11px;">
                                    {{ $p['category'] }}
                                </span>
                                <span class="hero-card-badge hero-status-badge d-inline-flex align-items-center gap-1 rounded-pill fw-medium flex-shrink-0"
                                      style="font-size: 11px; padding: 2px 8px;">
                                    <span class="badge-icon">
                                        <svg viewBox="0 0 24 24" width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                            <circle cx="12" cy="12" r="10"/>
                                            <circle cx="12" cy="12" r="3" fill="currentColor"/>
                                        </svg>
                                    </span>
                                    <span class="badge-label">À vérifier</span>
                                </span>
                            </div>
                            <p class="hero-card-title fw-semibold text-foreground mb-0">
                                {{ $p['title'] }}
                            </p>
                            <p class="hero-card-check d-flex align-items-center gap-1 text-muted-custom mb-0">
                                <svg viewBox="0 0 24 24" width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="flex-shrink-0" style="opacity: 0.7;">
                                    <path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/>
                                    <path d="M14 2v4a2 2 0 0 0 2 2h4"/>
                                </svg>
                                <span class="text-truncate">{{ $p['check'] }}</span>
                            </p>
                        </article>
                    @endforeach

                    {{-- Poche avant de la chemise (Front pocket) --}}
                    <div aria-hidden="true" class="hero-folder-front">
                        <div class="hero-folder-notch"></div>
                        <div class="d-flex align-items-end justify-content-between gap-3">
                            <div>
                                <p class="fw-medium text-muted-custom mb-0" style="font-size: 12px;">Chemise du dossier</p>
                                <p class="font-display fw-semibold text-foreground mb-0" style="font-size: 24px; line-height: 1.15;">
                                    Passeport
                                </p>
                            </div>
                            <span id="hero-folder-counter" class="rounded-pill fw-medium" style="font-size: 12px; padding: 4px 12px; background-color: var(--note); color: var(--muted-foreground); transition: all 0.3s ease;">
                                0 / 5 pièces
                            </span>
                        </div>
                    </div>
                </div>

                {{-- Carte anneau de progression (Progress ring card) --}}
                <div class="hero-progress-card position-relative d-flex align-items-center gap-4">
                    <div class="position-relative flex-shrink-0" style="width: 76px; height: 76px;">
                        <svg id="hero-progress-svg" width="76" height="76" viewBox="0 0 76 76" style="transform: rotate(-90deg);" aria-hidden="true">
                            <circle cx="38" cy="38" r="33.5" fill="none" stroke="var(--muted)" stroke-width="9"></circle>
                            <circle id="hero-progress-circle" cx="38" cy="38" r="33.5" fill="none" stroke="var(--foreground)" stroke-width="9" stroke-linecap="round"
                                    stroke-dasharray="210.486" stroke-dashoffset="210.486"
                                    style="transition: stroke-dashoffset 0.5s ease-out, stroke 0.3s ease;"></circle>
                        </svg>
                        <span id="hero-progress-text" class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center text-center font-display fw-semibold text-foreground m-0 p-0" style="font-size: 16px; line-height: 1;">
                            0 %
                        </span>
                    </div>
                    <div class="min-w-0 flex-grow-1">
                        <p class="fw-medium text-muted-custom mb-0" style="font-size: 12px;">Avancement du dossier</p>
                        <p id="hero-progress-count" class="font-display fw-semibold text-foreground mb-0" style="font-size: 24px; line-height: 1.2;">
                            0 / 5 pièces
                        </p>
                        <p id="hero-progress-desc" class="text-muted-custom mb-0" style="font-size: 12px; margin-top: 2px;">
                            Faites défiler la page pour ranger les pièces une à une.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <p class="text-center text-muted-custom mt-3 mb-0" style="font-size: 12px;">
            Exemple illustratif. Les listes sont indicatives : le guichet peut demander d'autres pièces.
        </p>
    </div>
</section>

{{-- ═══════════════════════════════════════════════════════
     2. DEMARCHES STRIP (lues en base PostgreSQL)
═══════════════════════════════════════════════════════ --}}
<section id="demarches" class="demarches-strip-section">
    <div class="reveal dc-container text-center">
        <p class="text-muted-custom mb-0" style="font-size: 15px;">
            Démarches actuellement disponibles à Madagascar — d'autres à venir
        </p>

        <ul class="demarches-strip-list">
            @foreach ($demarches as $i => $demarche)
                <li>
                    <a href="{{ route('verification', ['d' => $demarche->slug, 'e' => 2]) }}"
                       class="demarche-strip-link {{ $i % 2 ? 'font-display' : 'fw-semibold' }}"
                       style="{{ $i % 2 ? '' : 'letter-spacing: -0.025em;' }}">
                        <x-demarche-icon :name="$demarche->icone" size="24" stroke-width="2.2" />
                        <span>{{ $demarche->titre }}</span>
                        <svg class="demarche-strip-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M5 12h14"/><path d="m12 5 7 7-7 7"/>
                        </svg>
                    </a>
                </li>
            @endforeach
        </ul>
    </div>
</section>

{{-- ═══════════════════════════════════════════════════════
     3. DOCUMENTS SECTION (#fonctionnalites)
═══════════════════════════════════════════════════════ --}}
<section id="fonctionnalites" class="landing-section-2col">
    <div class="dc-container grid-2col-dc">
        <div class="reveal">
            <h2 class="section-h2 mb-0">
                Les pièces qui correspondent à votre situation
            </h2>
            <p class="section-lead mb-0">
                Première demande ou renouvellement, majeur ou mineur, avec ou sans garant : répondez à quelques
                questions et la liste des pièces s'adapte à votre cas
            </p>
            <div class="note-box-dc">
                <svg class="flex-shrink-0" style="margin-top: 0.125rem; color: var(--sky);" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <line x1="3" x2="21" y1="22" y2="22"/>
                    <line x1="6" x2="6" y1="18" y2="11"/>
                    <line x1="10" x2="10" y1="18" y2="11"/>
                    <line x1="14" x2="14" y1="18" y2="11"/>
                    <line x1="18" x2="18" y1="18" y2="11"/>
                    <polygon points="12 2 20 7 4 7"/>
                </svg>
                <span>
                    Chaque liste reprend les pièces publiées par l'administration malgache, avec les délais de
                    validité à respecter
                </span>
            </div>
        </div>

        <div id="docs-demo-panel" class="docs-panel">
            <img src="{{ asset('images/sky-blue.jpg') }}" alt="" class="position-absolute top-0 start-0 w-100 h-100 object-fit-cover" loading="lazy">

            <div class="position-relative">
                {{-- Carte question --}}
                <div data-docs-step="1" class="step-in docs-question-card">
                    <div class="d-flex mb-3" style="gap: 0.375rem;">
                        <span class="rounded-circle" style="width: 10px; height: 10px; background: var(--danger);"></span>
                        <span class="rounded-circle" style="width: 10px; height: 10px; background: var(--warning);"></span>
                        <span class="rounded-circle" style="width: 10px; height: 10px; background: var(--success);"></span>
                    </div>
                    <p class="text-muted-custom mb-0" style="font-size: 13px;">Passeport · question 2</p>
                    <p class="fw-medium mb-0" style="margin-top: 0.25rem; font-size: 15px;">Quel âge a la personne qui demande le passeport ?</p>
                    <div class="d-flex flex-wrap" style="margin-top: 0.75rem; gap: 0.5rem;">
                        <span class="docs-option-pill">21 ans ou plus</span>
                        <span id="docs-selected-option" class="docs-option-pill">18 à 20 ans</span>
                        <span class="docs-option-pill">Moins de 18 ans</span>
                    </div>
                    <p id="docs-status-text" class="mb-0 text-muted-custom" style="margin-top: 1rem; font-size: 13px;">
                        <span class="shimmer-text">En attente de votre réponse…</span>
                    </p>
                </div>

                {{-- Timeline des pièces --}}
                <ol class="docs-timeline">
                    <span class="docs-timeline-line" aria-hidden="true"></span>

                    <li data-docs-step="3" class="step-in position-relative">
                        <span class="docs-timeline-dot" aria-hidden="true"></span>
                        <div class="docs-card-item">
                            <div class="d-flex align-items-center text-muted-custom" style="gap: 0.5rem; font-size: 12px;">
                                <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/><path d="M14 2v4a2 2 0 0 0 2 2h4"/></svg>
                                <span>État civil</span>
                            </div>
                            <p class="fw-semibold mb-0" style="margin-top: 0.25rem; font-size: 14px;">Copie intégrale d'acte de naissance</p>
                            <p class="mb-0" style="margin-top: 0.125rem; font-size: 13px; color: rgba(20, 17, 13, 0.8);">Datée de moins de 6 mois</p>
                        </div>
                    </li>

                    <li data-docs-step="4" class="step-in position-relative">
                        <span class="docs-timeline-dot" aria-hidden="true"></span>
                        <div class="docs-card-item">
                            <div class="d-flex align-items-center text-muted-custom" style="gap: 0.5rem; font-size: 12px;">
                                <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/><path d="M14 2v4a2 2 0 0 0 2 2h4"/></svg>
                                <span>Domicile</span>
                            </div>
                            <p class="fw-semibold mb-0" style="margin-top: 0.25rem; font-size: 14px;">Certificat de résidence</p>
                            <p class="mb-0" style="margin-top: 0.125rem; font-size: 13px; color: rgba(20, 17, 13, 0.8);">Délivré par votre fokontany · moins de 3 mois</p>
                        </div>
                    </li>

                    <li data-docs-step="5" class="step-in position-relative">
                        <span class="docs-timeline-dot is-highlight" aria-hidden="true"></span>
                        <div class="docs-card-item is-highlight">
                            <div class="d-flex align-items-center text-muted-custom" style="gap: 0.5rem; font-size: 12px;">
                                <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/><path d="M14 2v4a2 2 0 0 0 2 2h4"/></svg>
                                <span>Mineur</span>
                            </div>
                            <p class="fw-semibold mb-0" style="margin-top: 0.25rem; font-size: 14px;">Autorisation parentale légalisée</p>
                            <p class="mb-0" style="margin-top: 0.125rem; font-size: 13px; color: rgba(20, 17, 13, 0.8);">
                                Signée par les deux parents ·
                                <mark class="rounded px-1 text-foreground" style="background-color: var(--highlight);">ajoutée : moins de 21 ans</mark>
                            </p>
                        </div>
                    </li>

                    <li data-docs-step="6" class="step-in position-relative">
                        <span class="docs-timeline-dot" aria-hidden="true"></span>
                        <div class="docs-card-item">
                            <div class="d-flex align-items-center text-muted-custom" style="gap: 0.5rem; font-size: 12px;">
                                <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/><path d="M14 2v4a2 2 0 0 0 2 2h4"/></svg>
                                <span>Mineur</span>
                            </div>
                            <p class="fw-semibold mb-0" style="margin-top: 0.25rem; font-size: 14px;">Photocopies certifiées des CIN des parents</p>
                            <div class="d-flex flex-wrap align-items-center" style="margin-top: 0.125rem; gap: 0.5rem; font-size: 13px; color: rgba(20, 17, 13, 0.8);">
                                <span>Pour les deux parents ou le tuteur</span>
                                <span class="rounded-pill border fw-medium" style="padding: 2px 8px; font-size: 11px; border-color: rgba(163, 98, 22, 0.3) !important; background-color: var(--warning-soft); color: var(--warning);">Ajoutée</span>
                            </div>
                        </div>
                    </li>

                    <li data-docs-step="7" class="step-in position-relative">
                        <span class="docs-timeline-dot" aria-hidden="true"></span>
                        <div class="docs-card-item">
                            <div class="d-flex align-items-center text-muted-custom" style="gap: 0.5rem; font-size: 12px;">
                                <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/><path d="M14 2v4a2 2 0 0 0 2 2h4"/></svg>
                                <span>Situation</span>
                            </div>
                            <p class="fw-semibold mb-0" style="margin-top: 0.25rem; font-size: 14px;">Certificat de position militaire</p>
                            <div class="d-flex flex-wrap align-items-center" style="margin-top: 0.125rem; gap: 0.5rem; font-size: 13px; color: rgba(20, 17, 13, 0.8);">
                                <span>Demandé de 18 à 50 ans</span>
                                <span class="rounded-pill border fw-medium" style="padding: 2px 8px; font-size: 11px; border-color: rgba(163, 98, 22, 0.3) !important; background-color: var(--warning-soft); color: var(--warning);">Ajoutée</span>
                            </div>
                        </div>
                    </li>
                </ol>
            </div>
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════════════════════
     4. PRIVACY SECTION (#confidentialite — bleu marine)
═══════════════════════════════════════════════════════ --}}
<section id="confidentialite" class="privacy-section-outer">
    <div data-header-theme="dark" class="dc-container privacy-panel">
        <div class="reveal">
            <div class="position-relative mx-auto w-100" style="max-width: 460px; aspect-ratio: 1 / 1;">
                <svg viewBox="0 0 200 200" class="position-absolute top-0 start-0 w-100 h-100" aria-hidden="true">
                    @foreach ([2.1, 1.65, 1.25] as $i => $s)
                        @php
                            $x1 = 100 - 60 * $s;
                            $x2 = 100 + 60 * $s;
                            $yTop = 100 - 20 * $s;
                            $yCtrl = 100 - 75 * $s;
                            $yBot = 100 + 50 * $s;
                            $opacity = 0.08 + $i * 0.06;
                        @endphp
                        <path d="M {{ $x1 }} {{ $yTop }} Q 100 {{ $yCtrl }} {{ $x2 }} {{ $yTop }} L {{ $x2 }} {{ $yBot }} L {{ $x1 }} {{ $yBot }} Z"
                              fill="none" stroke="var(--on-dark)" stroke-opacity="{{ $opacity }}" stroke-width="0.6" stroke-linejoin="round" />
                    @endforeach
                </svg>

                <div class="glow-pulse position-absolute top-50 start-50 translate-middle rounded-circle"
                     style="width: 14rem; height: 14rem; background-color: rgba(247, 232, 160, 0.25); filter: blur(48px);"></div>

                <div class="position-absolute start-50 translate-middle-x d-flex align-items-center justify-content-center"
                     style="top: 38%; height: 34%; width: 40%; border-radius: 45% 45% 1rem 1rem; background-color: var(--on-dark); box-shadow: 0 0 80px 10px var(--highlight); color: var(--navy); --logo-check: var(--on-dark);">
                    <x-logo-mark size="56" />
                </div>

                <div class="position-absolute"
                     style="left: 12%; right: 12%; top: 62%; height: 24%; border-bottom-left-radius: 40%; border-bottom-right-radius: 40%; background: linear-gradient(to bottom, rgba(255, 253, 243, 0.1), transparent);"></div>

                @for ($i = 0; $i < 14; $i++)
                    <span class="float-dot position-absolute rounded-circle"
                          style="width: 4px; height: 4px; background-color: var(--on-dark); left: {{ 18 + (($i * 37) % 64) }}%; top: {{ 62 + (($i * 13) % 22) }}%; animation-delay: {{ ($i % 7) * 0.5 }}s;"></span>
                @endfor
            </div>
        </div>

        <div class="reveal" style="transition-delay: 150ms;">
            <h2 class="privacy-h2 mb-0">
                Vos documents restent chez vous
            </h2>
            <p class="mb-0" style="margin-top: 1.5rem; font-size: 1.125rem; line-height: 1.625; color: rgba(255, 253, 243, 0.85);">
                DossierClair vous aide à contrôler votre dossier sans jamais recevoir vos papiers
            </p>

            <ul class="privacy-list">
                <li class="d-flex align-items-start" style="gap: 1rem; font-size: 15px; line-height: 1.625;">
                    <span class="d-grid flex-shrink-0 rounded-3" style="width: 36px; height: 36px; place-items: center; background: rgba(255, 253, 243, 0.1);">
                        <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/><path d="M14 2v4a2 2 0 0 0 2 2h4"/><path d="m14.5 12.5-5 5"/><path d="m9.5 12.5 5 5"/></svg>
                    </span>
                    <span>Aucun document à envoyer : vous cochez simplement les pièces que vous avez</span>
                </li>
                <li class="d-flex align-items-start" style="gap: 1rem; font-size: 15px; line-height: 1.625;">
                    <span class="d-grid flex-shrink-0 rounded-3" style="width: 36px; height: 36px; place-items: center; background: rgba(255, 253, 243, 0.1);">
                        <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><polyline points="16 11 18 13 22 9"/></svg>
                    </span>
                    <span>Un compte avec votre e-mail suffit : il sert à retrouver l'historique de vos vérifications</span>
                </li>
                <li class="d-flex align-items-start" style="gap: 1rem; font-size: 15px; line-height: 1.625;">
                    <span class="d-grid flex-shrink-0 rounded-3" style="width: 36px; height: 36px; place-items: center; background: rgba(255, 253, 243, 0.1);">
                        <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="14" x="2" y="3" rx="2"/><line x1="8" x2="16" y1="21" y2="21"/><line x1="12" x2="12" y1="17" y2="21"/></svg>
                    </span>
                    <span>Vos réponses ne sont visibles que par vous, dans votre compte et dans le lien que vous gardez</span>
                </li>
                <li class="d-flex align-items-start" style="gap: 1rem; font-size: 15px; line-height: 1.625;">
                    <span class="d-grid flex-shrink-0 rounded-3" style="width: 36px; height: 36px; place-items: center; background: rgba(255, 253, 243, 0.1);">
                        <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 17H7A5 5 0 0 1 7 7h2"/><path d="M15 7h2a5 5 0 1 1 0 10h-2"/><line x1="8" x2="16" y1="12" y2="12"/></svg>
                    </span>
                    <span>Le lien du récapitulatif contient vos réponses : partagez-le seulement avec des personnes de confiance</span>
                </li>
            </ul>

            <p class="mb-0" style="margin-top: 2.5rem; font-size: 15px;">DossierClair ne stocke aucune pièce</p>
            <a href="#faq" class="text-decoration-underline" style="font-size: 15px; color: inherit; text-underline-offset: 4px;">
                Lire les questions sur la confidentialité
            </a>
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════════════════════
     5. PROJECT SECTION (Récapitulatif à imprimer ou partager)
═══════════════════════════════════════════════════════ --}}
<section class="landing-section-2col">
    <div class="dc-container grid-2col-dc">
        <div class="reveal">
            <h2 class="section-h2 mb-0">
                Un récapitulatif à imprimer ou à partager
            </h2>
            <p class="section-lead mb-0">
                Votre situation, l'état de chaque pièce et la liste de ce qu'il reste à faire, sur une seule page à
                emporter au guichet
            </p>
            <div class="note-box-dc">
                <svg class="flex-shrink-0" style="margin-top: 0.125rem; color: var(--sky);" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/>
                    <path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                </svg>
                <span>
                    Envoyez le lien à un proche : il voit le même récapitulatif et peut vous aider à le compléter.
                </span>
            </div>
        </div>

        <div class="reveal" style="transition-delay: 120ms;">
            <div class="project-panel">
                <img src="{{ asset('images/meadow.jpg') }}" alt="" class="position-absolute top-0 start-0 w-100 h-100 object-fit-cover" loading="lazy">

                <div class="project-card">
                    <div class="d-flex align-items-center justify-content-between">
                        <x-logo size="20" />
                        <span class="text-muted-custom" style="font-size: 12px;">Récapitulatif de dossier</span>
                    </div>

                    <p class="font-display mb-0" style="margin-top: 1rem; font-size: 28px; line-height: 1;">Passeport</p>

                    <div style="margin-top: 0.75rem; border-radius: 0.75rem; border: 1px solid rgba(163, 98, 22, 0.3); background-color: var(--warning-soft); padding: 0.5rem 0.75rem;">
                        <p class="fw-semibold mb-0" style="font-size: 13px; color: var(--warning);">Dossier incomplet</p>
                        <div class="rounded-pill overflow-hidden" style="margin-top: 0.375rem; height: 6px; background-color: var(--card);">
                            <div class="h-100 rounded-pill" style="width: 56%; background-color: var(--warning);"></div>
                        </div>
                    </div>

                    {{-- Onglets interactifs --}}
                    <div class="d-flex border-bottom" style="margin-top: 1rem; gap: 1.5rem; font-size: 13px;" role="tablist">
                        <button type="button" role="tab" aria-selected="true" class="recap-tab-btn is-active" data-recap-tab="recap">
                            Pièces <span class="ms-1" style="opacity: 0.7;">9</span>
                        </button>
                        <button type="button" role="tab" aria-selected="false" class="recap-tab-btn" data-recap-tab="afaire">
                            À faire <span class="ms-1" style="opacity: 0.7;">4</span>
                        </button>
                        <button type="button" role="tab" aria-selected="false" class="recap-tab-btn" data-recap-tab="partager">
                            Partager
                        </button>
                    </div>

                    <div style="height: 272px; overflow: hidden; padding-top: 1rem;">
                        {{-- Tab 1: Pièces --}}
                        <ul id="recap-panel-recap" class="list-unstyled mb-0 d-flex flex-column" style="gap: 0.375rem;">
                            @foreach ([
                                ['3 photos d\'identité', 'ok'],
                                ['Photocopie certifiée de la CIN', 'ok'],
                                ['Ancien passeport et pages 2 et 3', 'ok'],
                                ['Justificatif de profession', 'ok'],
                                ['Vignette acquittée au Trésor public', 'ok'],
                                ['Copie intégrale d\'acte de naissance', 'warn'],
                                ['Certificat de résidence', 'missing'],
                                ['Justificatif du motif du voyage', 'missing'],
                                ['Certificat de position militaire', 'missing'],
                            ] as [$label, $status])
                                <li class="d-flex align-items-center rounded-3" style="gap: 0.625rem; padding: 0.25rem; font-size: 13px;">
                                    @if ($status === 'ok')
                                        <svg style="color: var(--success);" viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/></svg>
                                    @elseif ($status === 'warn')
                                        <svg style="color: var(--warning);" viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" x2="12" y1="8" y2="12"/><line x1="12" x2="12.01" y1="16" y2="16"/></svg>
                                    @else
                                        <svg style="color: var(--danger);" viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.1 2.182a10 10 0 0 1 3.8 0"/><path d="M13.9 21.818a10 10 0 0 1-3.8 0"/><path d="M17.609 3.721a10 10 0 0 1 2.69 2.7"/><path d="M2.182 13.9a10 10 0 0 1 0-3.8"/><path d="M20.279 17.609a10 10 0 0 1-2.7 2.69"/><path d="M21.818 10.1a10 10 0 0 1 0 3.8"/><path d="M3.721 6.391a10 10 0 0 1 2.7-2.69"/><path d="M6.391 20.279a10 10 0 0 1-2.69-2.7"/></svg>
                                    @endif
                                    <span class="flex-grow-1">{{ $label }}</span>
                                </li>
                            @endforeach
                        </ul>

                        {{-- Tab 2: À faire --}}
                        <ol id="recap-panel-afaire" class="list-unstyled mb-0 d-none flex-column" style="gap: 0.75rem;">
                            @foreach ([
                                ['Vérifier : Copie intégrale d\'acte de naissance', 'Datée de moins de 6 mois · Délivrée par la mairie'],
                                ['Obtenir : Certificat de résidence', 'Daté de moins de 3 mois · Délivré par votre fokontany'],
                                ['Obtenir : Justificatif du motif du voyage', 'Indique l\'objet du voyage'],
                                ['Obtenir : Certificat de position militaire', 'À votre nom'],
                            ] as $idx => [$title, $detail])
                                <li class="d-flex align-items-start" style="gap: 0.625rem;">
                                    <span class="d-grid rounded-circle fw-semibold flex-shrink-0" style="width: 20px; height: 20px; place-items: center; background: var(--muted); font-size: 11px;">{{ $idx + 1 }}</span>
                                    <span style="font-size: 13px; line-height: 1.375;">
                                        <span class="fw-medium d-block">{{ $title }}</span>
                                        <span class="text-muted-custom d-block" style="font-size: 12px;">{{ $detail }}</span>
                                    </span>
                                </li>
                            @endforeach
                        </ol>

                        {{-- Tab 3: Partager --}}
                        <div id="recap-panel-partager" class="d-none flex-column" style="gap: 0.5rem;">
                            <div class="d-flex align-items-center rounded-3 border" style="gap: 0.75rem; padding: 0.625rem 0.75rem; background-color: var(--background);">
                                <span class="d-grid rounded-3 flex-shrink-0" style="width: 32px; height: 32px; place-items: center; background: var(--muted);">
                                    <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect width="12" height="8" x="6" y="14"/></svg>
                                </span>
                                <span>
                                    <span class="d-block fw-medium" style="font-size: 13px;">Imprimer ou enregistrer en PDF</span>
                                    <span class="d-block text-muted-custom" style="font-size: 12px;">Une page claire à emporter au guichet</span>
                                </span>
                            </div>
                            <div class="d-flex align-items-center rounded-3 border" style="gap: 0.75rem; padding: 0.625rem 0.75rem; background-color: var(--background);">
                                <span class="d-grid rounded-3 flex-shrink-0" style="width: 32px; height: 32px; place-items: center; background: var(--muted);">
                                    <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><line x1="8.59" x2="15.42" y1="13.51" y2="17.49"/><line x1="15.41" x2="8.59" y1="6.51" y2="10.49"/></svg>
                                </span>
                                <span>
                                    <span class="d-block fw-medium" style="font-size: 13px;">Partager</span>
                                    <span class="d-block text-muted-custom" style="font-size: 12px;">Par WhatsApp, Messenger, e-mail…</span>
                                </span>
                            </div>
                            <div class="d-flex align-items-center rounded-3 border" style="gap: 0.75rem; padding: 0.625rem 0.75rem; background-color: var(--background);">
                                <span class="d-grid rounded-3 flex-shrink-0" style="width: 32px; height: 32px; place-items: center; background: var(--muted);">
                                    <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 17H7A5 5 0 0 1 7 7h2"/><path d="M15 7h2a5 5 0 1 1 0 10h-2"/><line x1="8" x2="16" y1="12" y2="12"/></svg>
                                </span>
                                <span>
                                    <span class="d-block fw-medium" style="font-size: 13px;">Copier le lien</span>
                                    <span class="d-block text-muted-custom" style="font-size: 12px;">Le lien ouvre ce récapitulatif tel quel</span>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <p class="d-flex align-items-center justify-content-center gap-2 text-center text-muted-custom mb-0" style="margin-top: 1.25rem; font-size: 15px;">
                <svg style="color: var(--sky);" viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 22h14a2 2 0 0 0 2-2V7l-5-5H6a2 2 0 0 0-2 2v4"/><path d="M14 2v4a2 2 0 0 0 2 2h4"/><path d="m3 15 2 2 4-4"/></svg>
                <span>Le récapitulatif suit vos réponses et vos cases cochées</span>
            </p>
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════════════════════
     6. TESTIMONIAL / TEAM QUOTE & 4 ÉTAPES
═══════════════════════════════════════════════════════ --}}
<section class="testimonial-section-v2">
    <div class="mx-auto text-center" style="max-width: 900px;">
        @php
            $quoteWords = explode(' ', "« Un dossier refusé pour une pièce oubliée, c'est un nouveau trajet, une nouvelle file d'attente et des jours perdus. DossierClair vous aide à arriver au guichet avec tout ce qu'il faut. »");
        @endphp
        <blockquote id="scroll-reveal-quote" class="quote-v2 mb-0">
            @foreach ($quoteWords as $word)
                <span class="quote-word" style="opacity: 0.18; filter: blur(1.5px);">{{ $word }} </span>
            @endforeach
        </blockquote>

        <div class="reveal d-flex align-items-center justify-content-center gap-3" style="margin-top: 2rem;">
            <x-logo-mark size="36" />
            <div class="text-start">
                <p class="fw-semibold mb-0" style="font-size: 15px;">L'équipe DossierClair</p>
                <p class="text-muted-custom mb-0" style="font-size: 15px;">Pourquoi nous avons créé l'assistant</p>
            </div>
        </div>

        <div class="mx-auto" style="margin-top: 4rem; margin-bottom: 4rem; height: 1px; max-width: 560px; background-color: var(--border);"></div>

        <div class="reveal">
            <p class="big-steps-number mb-0">
                <span id="steps-countup">4</span> étapes
            </p>
            <p class="mx-auto mb-0 text-muted-custom" style="margin-top: 1rem; max-width: 24rem; font-size: 1.125rem; line-height: 1.625;">
                pour savoir si votre dossier est complet
            </p>
            <p class="mb-0 text-muted-custom" style="margin-top: 2rem; font-size: 14px;">
                Démarche · Situation · Pièces · Récapitulatif
            </p>
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════════════════════
     7. FAQ ACCORDÉON (#faq)
═══════════════════════════════════════════════════════ --}}
<section id="faq" class="landing-section-2col" style="scroll-margin-top: 6rem;">
    <div class="dc-container faq-grid-dc">
        <div class="reveal">
            <h2 class="faq-sticky-h2 mb-0">
                Vos questions sur DossierClair
            </h2>
        </div>

        <div class="reveal border-top" style="transition-delay: 100ms;">
            @php
                $faqs = [
                    ['Quelles démarches DossierClair connaît-il ?', "Les démarches actuellement disponibles à Madagascar sont le passeport (nouvelle demande, renouvellement ou passeport perdu), la carte d'identité nationale (première demande ou duplicata) et le dossier de location. De nouvelles démarches pourront être ajoutées au fil du temps."],
                    ["D'où viennent les listes de pièces ?", "Pour le passeport, de la liste publiée par la Police nationale. Pour la carte d'identité, du portail Torolalana. Pour la location, il n'existe pas de liste officielle : DossierClair reprend les pièces que demandent le plus souvent les propriétaires et les agences. La source est rappelée en bas de chaque récapitulatif."],
                    ['Comment fonctionne la vérification ?', "Vous choisissez votre démarche, vous répondez à quelques questions sur votre situation, puis vous cochez chaque pièce que vous avez et ses points de contrôle, comme la date ou la certification. Une pièce devient conforme quand tous ses points sont cochés, et le dossier est complet quand toutes les pièces obligatoires sont conformes."],
                    ['Est-ce que DossierClair dépose le dossier à ma place ?', "Non. DossierClair vous aide à préparer un dossier complet. C'est vous qui le déposez au guichet, avec les originaux."],
                    ['Le résultat est-il garanti ?', "C'est l'objectif : arriver au guichet avec toutes les pièces demandées. DossierClair ne remplace pas le service concerné, dont les exigences peuvent évoluer. Les listes sont indicatives."],
                    ['Dois-je envoyer mes documents ?', "Non. Vous ne déposez aucun fichier : vous cochez seulement les pièces que vous avez. Vos documents restent chez vous."],
                    ['Comment imprimer ou partager mon récapitulatif ?', "Sur la page du récapitulatif, choisissez « Imprimer ou enregistrer en PDF » ou « Partager ». Le lien contient vos réponses : la personne qui l'ouvre voit le même récapitulatif."],
                    ['Faut-il créer un compte ?', "Oui. Un compte est nécessaire pour vérifier un dossier et retrouver son historique. Vous pouvez créer un compte avec votre adresse e-mail ou vous connecter avec Google."],
                    ['Qui voit mes vérifications ?', "Vous seul. Chaque vérification enregistrée est liée à votre compte et n'est lisible que par vous. Le seul autre moyen d'y accéder est le lien du récapitulatif, si vous le donnez à quelqu'un."],
                    ['Est-ce que ça marche sur téléphone ?', "Oui. DossierClair fonctionne dans le navigateur de votre téléphone, de votre tablette ou de votre ordinateur, sans rien installer."],
                ];
            @endphp

            @foreach ($faqs as $idx => [$question, $answer])
                <div class="faq-item-dc">
                    <button type="button" class="faq-trigger-dc" aria-expanded="false" aria-controls="faq-ans-{{ $idx }}">
                        <span>{{ $question }}</span>
                        <svg class="faq-plus-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M5 12h14"/><path d="M12 5v14"/>
                        </svg>
                    </button>
                    <div id="faq-ans-{{ $idx }}" class="faq-content-dc">
                        <p class="mb-0 text-muted-custom" style="max-width: 36rem; padding-bottom: 1.5rem; font-size: 16px; line-height: 1.625;">
                            {{ $answer }}
                        </p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════════════════════
     8. FINAL CTA (#commencer)
═══════════════════════════════════════════════════════ --}}
<section id="commencer" class="final-cta-section">
    <div class="reveal dc-container">
        <div data-header-theme="dark" class="final-cta-panel">
            <img src="{{ asset('images/cta-illustration.jpg') }}"
                 alt="Une femme détendue à son bureau pendant que ses documents se rangent dans un dossier lumineux"
                 class="position-absolute top-0 start-0 w-100 h-100 object-fit-cover"
                 style="object-position: 70% center;"
                 loading="lazy">
            <div class="final-cta-overlay"></div>

            <div class="final-cta-content">
                <h2 class="final-cta-h2 mb-0">
                    Commencez par votre premier dossier
                </h2>
                <p class="mb-0" style="margin-top: 1.5rem; font-size: 1.125rem; line-height: 1.625;">
                    Choisissez votre démarche, répondez à quelques questions et voyez tout de suite ce qui manque
                </p>
                <div class="d-flex flex-wrap align-items-center" style="margin-top: 2rem; gap: 1.5rem;">
                    <a href="{{ route('verification') }}" class="btn-pill btn-light-custom text-decoration-none">
                        <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M14.536 21.686a.5.5 0 0 0 .937-.024l6.5-19a.496.496 0 0 0-.635-.635l-19 6.5a.5.5 0 0 0-.024.937l7.93 3.18a2 2 0 0 1 1.112 1.11z"/>
                            <path d="m21.854 2.147-10.94 10.939"/>
                        </svg>
                        <span>Vérifier mon dossier</span>
                    </a>
                    <a href="#fonctionnalites" class="text-decoration-underline" style="font-size: 17px; color: inherit; text-underline-offset: 4px;">
                        Voir comment ça marche
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    // 1. Animation Interactive du Hero Showcase (Éventail de pièces glissant dans la chemise)
    const showcasePanel = document.getElementById('hero-showcase-panel');
    if (showcasePanel) {
        const FAN_DESKTOP = [
            { x: -300, y: 32, rot: -11, depth: 0.7 },
            { x: -150, y: 6, rot: -5.5, depth: 0.9 },
            { x: 0, y: -8, rot: 0, depth: 1.1 },
            { x: 150, y: 6, rot: 5.5, depth: 0.9 },
            { x: 300, y: 32, rot: 11, depth: 0.7 },
        ];
        const FAN_MOBILE = [
            { x: -94, y: 18, rot: -7, depth: 0 },
            { x: 0, y: -4, rot: 0, depth: 0 },
            { x: 94, y: 18, rot: 7, depth: 0 },
        ];

        let mouse = { x: 0, y: 0 };
        let reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        let isMobile = window.innerWidth < 768;

        window.matchMedia('(prefers-reduced-motion: reduce)').addEventListener('change', (e) => {
            reducedMotion = e.matches;
            updateHeroShowcase();
        });

        window.addEventListener('resize', () => {
            isMobile = window.innerWidth < 768;
            updateHeroShowcase();
        });

        function clamp01(v) {
            return Math.max(0, Math.min(1, v));
        }

        function easeOutCubic(t) {
            return 1 - Math.pow(1 - t, 3);
        }

        const cards = [0, 1, 2, 3, 4].map(i => document.getElementById('hero-card-' + i)).filter(Boolean);
        const folderCounter = document.getElementById('hero-folder-counter');
        const progressCircle = document.getElementById('hero-progress-circle');
        const progressText = document.getElementById('hero-progress-text');
        const progressCount = document.getElementById('hero-progress-count');
        const progressDesc = document.getElementById('hero-progress-desc');

        const circumference = 2 * Math.PI * 33.5; // ~210.486

        function updateHeroShowcase() {
            if (!showcasePanel) return;

            // Déterminer le scroll progress basé sur la visibilité du hero (déclenchement à 50% de visibilité dans l'écran)
            let scrollProgress = 0;
            if (reducedMotion) {
                scrollProgress = 1;
            } else {
                const rect = showcasePanel.getBoundingClientRect();
                const windowHeight = window.innerHeight;
                
                // Le hero commence son animation dès que 50% de sa hauteur est visible dans le viewport
                // startTrigger: quand le haut du hero atteint (windowHeight - panelHeight * 0.5)
                // endTrigger: quand l'utilisateur a défilé davantage pour ranger toutes les pièces
                const panelHeight = showcasePanel.offsetHeight;
                const heroTop = rect.top + window.scrollY;
                const startScroll = Math.max(0, heroTop - windowHeight + panelHeight * 0.5);
                const endScroll = startScroll + Math.max(380, panelHeight * 0.65);

                const raw = (window.scrollY - startScroll) / (endScroll - startScroll);
                scrollProgress = clamp01(raw);
            }

            const activeCardsCount = isMobile ? 3 : 5;
            const layout = isMobile ? FAN_MOBILE : FAN_DESKTOP;
            let doneCount = 0;

            cards.forEach((card, index) => {
                if (index >= activeCardsCount) {
                    card.style.display = 'none';
                    return;
                }
                card.style.display = 'block';

                const slice = 1 / Math.max(1, activeCardsCount);
                const start = index * slice * 0.78;
                const end = Math.min(1, start + slice * 1.15);
                const t = reducedMotion ? 1 : easeOutCubic(clamp01((scrollProgress - start) / Math.max(0.01, end - start)));
                const conformed = t >= 0.72;

                if (conformed) doneCount++;

                const slot = layout[index] || { x: 0, y: 0, rot: 0, depth: 0 };
                const parallaxScale = 1 - t;
                const mx = isMobile || reducedMotion ? 0 : mouse.x * 14 * slot.depth * parallaxScale;
                const my = isMobile || reducedMotion ? 0 : mouse.y * 9 * slot.depth * parallaxScale;

                const fanX = slot.x;
                const fanY = slot.y;
                const targetX = (index - (activeCardsCount - 1) / 2) * (isMobile ? 12 : 16);
                const targetY = isMobile ? 172 : 196;
                const targetRot = (index - (activeCardsCount - 1) / 2) * 1.4;

                const x = fanX + (targetX - fanX) * t + mx;
                const y = fanY + (targetY - fanY) * t + my;
                const rot = slot.rot + (targetRot - slot.rot) * t;
                const scale = 1 - t * 0.08;

                card.style.transform = `translate(-50%, 0) translate3d(${x.toFixed(1)}px, ${y.toFixed(1)}px, 0) rotate(${rot.toFixed(2)}deg) scale(${scale.toFixed(3)})`;
                card.style.zIndex = 10 + index;

                // Mise à jour de l'état conforme
                const badge = card.querySelector('.hero-status-badge');
                const badgeIcon = card.querySelector('.badge-icon');
                const badgeLabel = card.querySelector('.badge-label');

                if (conformed) {
                    card.classList.add('is-conformed');
                    if (badge) {
                        badge.classList.remove('is-checking');
                        badge.classList.add('is-conformed');
                    }
                    if (badgeIcon) {
                        badgeIcon.innerHTML = `<svg viewBox="0 0 24 24" width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>`;
                    }
                    if (badgeLabel) badgeLabel.textContent = 'Conforme';
                } else {
                    card.classList.remove('is-conformed');
                    if (badge) {
                        badge.classList.remove('is-conformed');
                        badge.classList.add('is-checking');
                    }
                    if (badgeIcon) {
                        badgeIcon.innerHTML = `<svg viewBox="0 0 24 24" width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="3" fill="currentColor"/></svg>`;
                    }
                    if (badgeLabel) badgeLabel.textContent = 'À vérifier';
                }
            });

            // Mise à jour de la chemise & du compteur
            const percent = activeCardsCount > 0 ? Math.round((doneCount / activeCardsCount) * 100) : 0;
            if (folderCounter) {
                folderCounter.textContent = `${doneCount} / ${activeCardsCount} pièces`;
                if (doneCount === activeCardsCount && activeCardsCount > 0) {
                    folderCounter.style.backgroundColor = 'var(--success-soft)';
                    folderCounter.style.color = 'var(--success)';
                } else {
                    folderCounter.style.backgroundColor = 'var(--note)';
                    folderCounter.style.color = 'var(--muted-foreground)';
                }
            }

            // Anneau de progression
            if (progressCircle) {
                const offset = circumference - (circumference * percent) / 100;
                progressCircle.style.strokeDashoffset = offset;
                progressCircle.style.stroke = percent === 100 ? 'var(--success)' : 'var(--foreground)';
            }
            if (progressText) {
                progressText.textContent = `${percent} %`;
            }
            if (progressCount) {
                progressCount.textContent = `${doneCount} / ${activeCardsCount} pièces`;
            }
            if (progressDesc) {
                progressDesc.textContent = (doneCount === activeCardsCount && activeCardsCount > 0)
                    ? 'Toutes les pièces de cet exemple sont passées en « Conforme ».'
                    : 'Faites défiler la page pour ranger les pièces une à une.';
            }
        }

        // Parallaxe souris (Desktop uniquement)
        showcasePanel.addEventListener('pointermove', (e) => {
            if (isMobile || reducedMotion || e.pointerType !== 'mouse') return;
            const rect = showcasePanel.getBoundingClientRect();
            const nx = ((e.clientX - rect.left) / rect.width - 0.5) * 2;
            const ny = ((e.clientY - rect.top) / rect.height - 0.5) * 2;
            mouse.x = nx;
            mouse.y = ny;
            requestAnimationFrame(updateHeroShowcase);
        });

        showcasePanel.addEventListener('pointerleave', () => {
            if (!isMobile) {
                mouse.x = 0;
                mouse.y = 0;
                requestAnimationFrame(updateHeroShowcase);
            }
        });

        // Défilement
        let scrollRaf = 0;
        const onScroll = () => {
            cancelAnimationFrame(scrollRaf);
            scrollRaf = requestAnimationFrame(updateHeroShowcase);
        };
        window.addEventListener('scroll', onScroll, { passive: true });

        // Initialisation immédiate
        updateHeroShowcase();
    }

    // 2. Séquence animée DocumentsSection ([200, 900, 1100, 1250, 1400, 1550, 1700] ms)
    const docsPanel = document.getElementById('docs-demo-panel');
    if (docsPanel) {
        const triggerDocs = () => {
            const delays = [200, 900, 1100, 1250, 1400, 1550, 1700];
            delays.forEach((ms, idx) => {
                const stepNum = idx + 1;
                setTimeout(() => {
                    docsPanel.querySelectorAll(`[data-docs-step="${stepNum}"]`).forEach(el => {
                        el.setAttribute('data-on', 'true');
                    });
                    if (stepNum === 2) {
                        const opt = document.getElementById('docs-selected-option');
                        const status = document.getElementById('docs-status-text');
                        if (opt) opt.classList.add('is-selected');
                        if (status) status.textContent = 'Liste mise à jour : 3 pièces ajoutées';
                    }
                }, ms);
            });
        };
        if ('IntersectionObserver' in window) {
            const obs = new IntersectionObserver((entries) => {
                if (entries[0].isIntersecting) {
                    triggerDocs();
                    obs.disconnect();
                }
            }, { threshold: 0.25 });
            obs.observe(docsPanel);
        } else {
            triggerDocs();
        }
    }

    // 3. Onglets ProjectSection (Pièces / À faire / Partager)
    document.querySelectorAll('[data-recap-tab]').forEach(btn => {
        btn.addEventListener('click', () => {
            const target = btn.getAttribute('data-recap-tab');
            document.querySelectorAll('[data-recap-tab]').forEach(b => {
                const active = b.getAttribute('data-recap-tab') === target;
                b.classList.toggle('is-active', active);
                b.setAttribute('aria-selected', active ? 'true' : 'false');
            });
            ['recap', 'afaire', 'partager'].forEach(key => {
                const panel = document.getElementById('recap-panel-' + key);
                if (!panel) return;
                if (key === target) {
                    panel.classList.remove('d-none');
                    panel.classList.add('d-flex');
                } else {
                    panel.classList.add('d-none');
                    panel.classList.remove('d-flex');
                }
            });
        });
    });

    // 4. Citation révélée mot par mot au défilement (ScrollRevealQuote)
    const quoteEl = document.getElementById('scroll-reveal-quote');
    if (quoteEl) {
        const words = quoteEl.querySelectorAll('.quote-word');
        const updateQuote = () => {
            const r = quoteEl.getBoundingClientRect();
            const vh = window.innerHeight;
            const p = Math.max(0, Math.min(1, (vh * 0.85 - r.top) / (r.height + vh * 0.35)));
            words.forEach((span, i) => {
                const on = p * words.length > i;
                span.style.opacity = on ? '1' : '0.18';
                span.style.filter = on ? 'none' : 'blur(1.5px)';
            });
        };
        window.addEventListener('scroll', updateQuote, { passive: true });
        updateQuote();
    }

    // 5. Compteur animé "4 étapes"
    const countEl = document.getElementById('steps-countup');
    if (countEl && 'IntersectionObserver' in window) {
        const obs = new IntersectionObserver((entries) => {
            if (!entries[0].isIntersecting) return;
            obs.disconnect();
            const start = performance.now();
            const tick = (t) => {
                const k = Math.min(1, (t - start) / 1400);
                countEl.textContent = String(Math.round(4 * (1 - Math.pow(1 - k, 3))));
                if (k < 1) requestAnimationFrame(tick);
            };
            requestAnimationFrame(tick);
        }, { threshold: 0.6 });
        obs.observe(countEl);
    }

    // 6. Accordéon FAQ (un seul ouvert à la fois)
    const faqTriggers = document.querySelectorAll('.faq-trigger-dc');
    faqTriggers.forEach(trigger => {
        trigger.addEventListener('click', () => {
            const targetId = trigger.getAttribute('aria-controls');
            const content = document.getElementById(targetId);
            const isOpen = trigger.getAttribute('aria-expanded') === 'true';

            faqTriggers.forEach(other => {
                other.setAttribute('aria-expanded', 'false');
                const otherContent = document.getElementById(other.getAttribute('aria-controls'));
                if (otherContent) otherContent.classList.remove('is-open');
            });

            if (!isOpen && content) {
                trigger.setAttribute('aria-expanded', 'true');
                content.classList.add('is-open');
            }
        });
    });
});
</script>
@endpush
