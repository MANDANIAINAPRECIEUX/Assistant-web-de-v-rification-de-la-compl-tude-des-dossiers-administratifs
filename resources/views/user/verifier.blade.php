@extends('layouts.app')

@section('title', 'Vérifier mon dossier — DossierClair')

@section('content')
<div class="min-vh-100 overflow-x-clip" style="background-color: var(--background);">

    <main class="mx-auto max-w-[1180px] px-4 pb-24 pt-28 md:px-8 md:pt-32" style="max-width: 1180px; margin-left: auto; margin-right: auto; padding-left: 1rem; padding-right: 1rem; padding-bottom: 6rem; padding-top: 7rem;">
        
        {{-- Barre supérieure avec Stepper et bouton Annuler visible à tout moment (étapes 1 à 3) --}}
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-2 print-hidden" style="display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 0.75rem; margin-bottom: 0.5rem;">
            <div class="d-none d-md-block" style="width: 165px;"></div>
            {{-- Stepper officiel (Stepper current={step}) --}}
            <ol id="assistant-stepper" class="d-flex flex-wrap items-center justify-center gap-2 mb-0 p-0 list-unstyled print:hidden" aria-label="Étapes" style="display: flex; flex-wrap: wrap; align-items: center; justify-content: center; gap: 0.5rem; list-style: none; margin: 0 auto;">
            <li class="stepper-item d-flex items-center gap-2 rounded-full px-3.5 py-1.5 is-current" data-step="1" style="display: flex; align-items: center; gap: 0.5rem; border-radius: 9999px; padding: 0.375rem 0.875rem; font-size: 0.875rem; transition: all 0.2s ease;">
                <span class="stepper-num d-grid place-items-center rounded-full" style="width: 20px; height: 20px; border-radius: 9999px; font-size: 11px; display: grid; place-items: center;">1</span>
                <span>Démarche</span>
            </li>
            <li class="stepper-item d-flex items-center gap-2 rounded-full px-3.5 py-1.5" data-step="2" style="display: flex; align-items: center; gap: 0.5rem; border-radius: 9999px; padding: 0.375rem 0.875rem; font-size: 0.875rem; transition: all 0.2s ease;">
                <span class="stepper-num d-grid place-items-center rounded-full" style="width: 20px; height: 20px; border-radius: 9999px; font-size: 11px; display: grid; place-items: center;">2</span>
                <span>Votre situation</span>
            </li>
            <li class="stepper-item d-flex items-center gap-2 rounded-full px-3.5 py-1.5" data-step="3" style="display: flex; align-items: center; gap: 0.5rem; border-radius: 9999px; padding: 0.375rem 0.875rem; font-size: 0.875rem; transition: all 0.2s ease;">
                <span class="stepper-num d-grid place-items-center rounded-full" style="width: 20px; height: 20px; border-radius: 9999px; font-size: 11px; display: grid; place-items: center;">3</span>
                <span>Vos pièces</span>
            </li>
            <li class="stepper-item d-flex items-center gap-2 rounded-full px-3.5 py-1.5" data-step="4" style="display: flex; align-items: center; gap: 0.5rem; border-radius: 9999px; padding: 0.375rem 0.875rem; font-size: 0.875rem; transition: all 0.2s ease;">
                <span class="stepper-num d-grid place-items-center rounded-full" style="width: 20px; height: 20px; border-radius: 9999px; font-size: 11px; display: grid; place-items: center;">4</span>
                <span>Récapitulatif</span>
            </li>
        </ol>
            <a href="{{ url('/') }}" id="btn-cancel-verif" class="btn-pill-sm btn-cancel-verif" title="Annuler la vérification et revenir à l'accueil">
                <svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="18" y1="6" x2="6" y2="18"/>
                    <line x1="6" y1="6" x2="18" y2="18"/>
                </svg>
                <span>Annuler la vérification</span>
            </a>
        </div>

        <div id="step-header-block" class="mx-auto text-center" style="margin-top: 2.5rem; max-width: 42rem; margin-left: auto; margin-right: auto; text-align: center;">
            <p id="step-eyebrow" class="text-sm text-muted-foreground mb-0" style="font-size: 0.875rem; color: var(--muted-foreground);">Étape 1</p>
            <h1 id="step-title" class="step-title-main font-display text-foreground mb-0">
                Quelle démarche préparez-vous ?
            </h1>
            <p id="step-desc" class="mx-auto mt-4 max-w-xl text-lg leading-relaxed text-muted-foreground mb-0" style="margin-top: 1rem; max-width: 36rem; margin-left: auto; margin-right: auto; font-size: 1.125rem; line-height: 1.625; color: var(--muted-foreground);">
                Choisissez parmi les démarches actuellement disponibles à Madagascar
            </p>
        </div>

        {{-- ──────────────────────────────────────────
             ÉTAPE 1 : CHOIX DE LA DÉMARCHE (DemarchePicker)
             Reproduction STRICTE de : className="grid gap-5 md:grid-cols-3"
             ────────────────────────────────────────── --}}
        <div id="view-step-1" style="display: block; margin-top: 3rem;">
            <div class="demarche-picker-grid">
                @php
                    $bgImages = [
                        asset('images/sky-blue.jpg'),
                        asset('images/sky-golden.jpg'),
                        asset('images/meadow.jpg'),
                    ];
                @endphp
                @foreach($demarches as $idx => $d)
                    @php
                        $bg = $bgImages[$idx % count($bgImages)];
                    @endphp
                    <button
                        type="button"
                        onclick="pickDemarche('{{ $d->id }}')"
                        class="picker-button-group group relative block h-full w-full overflow-hidden text-left"
                    >
                        {{-- Image absolue en fond : inset-0 size-full object-cover transition-transform duration-700 group-hover:scale-105 --}}
                        <img
                            src="{{ $bg }}"
                            alt=""
                            class="picker-image-bg"
                        />
                        {{-- Boîte intérieure : relative flex h-full min-h-[300px] flex-col rounded-3xl bg-card/95 p-6 shadow-float --}}
                        <div class="picker-inner-card">
                            {{-- Icône : grid size-11 place-items-center rounded-2xl bg-muted --}}
                            <span class="picker-icon-box">
                                @if($d->icone === 'passport')
                                    <x-lucide name="book-user" size="20" />
                                @elseif($d->icone === 'id-card')
                                    <x-lucide name="id-card" size="20" />
                                @elseif($d->icone === 'home')
                                    <x-lucide name="home" size="20" />
                                @else
                                    <x-lucide name="file-text" size="20" />
                                @endif
                            </span>

                            <h3 class="picker-card-title">
                                {{ $d->titre }}
                            </h3>

                            <p class="picker-card-desc">
                                {{ $d->description_courte }}
                            </p>

                            <p class="picker-card-office">
                                {{ $d->bureau }}
                            </p>

                            {{-- Bouton Choisir : mt-4 inline-flex w-fit items-center gap-2 rounded-full bg-primary px-4 py-2 text-sm font-medium text-primary-foreground shadow-button transition-transform group-hover:translate-x-1 --}}
                            <span class="picker-choose-pill">
                                <span>Choisir</span>
                                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <line x1="5" y1="12" x2="19" y2="12"/>
                                    <polyline points="12 5 19 12 12 19"/>
                                </svg>
                            </span>
                        </div>
                    </button>
                @endforeach
            </div>
        </div>

        {{-- ──────────────────────────────────────────
             ÉTAPE 2 : QUESTIONS DE SITUATION (SituationStep)
             Reproduction STRICTE de : grid items-start gap-8 lg:grid-cols-[1fr_420px]
             ────────────────────────────────────────── --}}
        <div id="view-step-2" style="display: none; margin-top: 3rem;">
            <div class="situation-grid-container">
                
                {{-- Colonne gauche : Questions (space-y-4) --}}
                <div class="situation-questions-column">
                    <div id="questions-container" style="display: flex; flex-direction: column; gap: 1rem;">
                        {{-- Rendu dynamique des questions selon la démarche et les réponses --}}
                    </div>

                    {{-- Boutons d'action : flex flex-wrap items-center justify-between gap-3 pt-2 --}}
                    <div class="d-flex flex-wrap items-center justify-between gap-3 pt-2" style="display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 0.75rem; padding-top: 0.5rem;">
                        <button type="button" class="btn-dc-soft" onclick="goToStep(1)">
                            <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="19" y1="12" x2="5" y2="12"/>
                                <polyline points="12 19 5 12 12 5"/>
                            </svg>
                            <span>Changer de démarche</span>
                        </button>
                        <button type="button" id="btn-next-pieces" class="btn-dc-ink" onclick="goToStep(3)" disabled>
                            <span>Contrôler mes pièces</span>
                            <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="5" y1="12" x2="19" y2="12"/>
                                <polyline points="12 5 19 12 12 19"/>
                            </svg>
                        </button>
                    </div>
                    <p id="situation-hint" class="text-right text-sm text-muted-foreground mb-0" style="text-align: right; font-size: 0.875rem; color: var(--muted-foreground);">
                        Répondez à toutes les questions pour continuer.
                    </p>
                </div>

                {{-- Colonne droite : Panneau latéral "Pièces demandées" bleu marine (sticky top: 6rem) --}}
                <aside class="situation-pieces-sidebar" data-header-theme="dark" aria-live="polite">
                    <div style="display: flex; align-items: baseline; justify-content: space-between; color: var(--on-dark);">
                        <h2 style="font-family: 'Fraunces', Georgia, serif; font-size: 26px; line-height: 1.15; font-weight: 500; margin-bottom: 0; color: var(--on-dark);">
                            Pièces demandées
                        </h2>
                        <span id="pieces-count-badge" style="font-family: monospace; font-size: 0.875rem; color: var(--on-dark-muted);">0</span>
                    </div>
                    <p style="margin-top: 0.25rem; font-size: 0.875rem; color: var(--on-dark-muted); margin-bottom: 0;">
                        La liste s'adapte à chaque réponse
                    </p>

                    <ul id="pieces-required-list" style="margin-top: 1.25rem; display: flex; flex-direction: column; gap: 0.5rem; list-style: none; padding: 0; margin-bottom: 0; max-height: 520px; overflow-y: auto; padding-right: 4px;">
                        {{-- Rendu dynamique des pièces requises --}}
                    </ul>
                </aside>

            </div>
        </div>

        {{-- ──────────────────────────────────────────
             ÉTAPE 3 : PIÈCES ET POINTS DE CONTRÔLE (ChecklistStep)
             Reproduction STRICTE de : grid items-start gap-8 pb-28 lg:grid-cols-[1fr_380px] lg:pb-0
             ────────────────────────────────────────── --}}
        <div id="view-step-3" style="display: none; margin-top: 3rem;">
            <div class="checklist-grid-container">
                {{-- Colonne gauche : Note d'aide + Groupes de pièces + Retour --}}
                <div class="checklist-left-col">
                    <p class="checklist-note-banner">
                        Cochez chaque pièce que vous avez, puis contrôlez les points demandés. Une pièce est
                        <strong style="font-weight: 600;">conforme</strong> quand tous ses contrôles sont cochés.
                    </p>

                    <div id="checklist-groups-container" class="checklist-groups-container">
                        {{-- Groupes de pièces injectés dynamiquement par JS --}}
                    </div>

                    <div>
                        <button type="button" onclick="goToStep(2)" class="btn-dc-soft">
                            <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="19" y1="12" x2="5" y2="12"/>
                                <polyline points="12 19 5 12 12 5"/>
                            </svg>
                            <span>Modifier ma situation</span>
                        </button>
                    </div>
                </div>

                {{-- Colonne droite (Desktop) : Panneau doré sticky avec ProgressRing & Reste à faire --}}
                <aside class="checklist-aside-panel print-hidden">
                    <img src="{{ asset('images/sky-golden.jpg') }}" alt="" class="checklist-aside-bg" />
                    <div class="checklist-aside-card" aria-live="polite">
                        <div class="checklist-ring-header">
                            <div class="progress-ring-box" style="width: 112px; height: 112px;">
                                <svg id="desktop-progress-svg" width="112" height="112" viewBox="0 0 112 112" style="transform: rotate(-90deg);" aria-hidden="true">
                                    <circle cx="56" cy="56" r="51.5" fill="none" stroke="var(--muted)" stroke-width="9" />
                                    <circle id="desktop-progress-arc" cx="56" cy="56" r="51.5" fill="none" stroke="var(--foreground)" stroke-width="9" stroke-linecap="round"
                                        stroke-dasharray="323.584" stroke-dashoffset="323.584"
                                        style="transition: stroke-dashoffset 0.7s ease-out, stroke 0.7s ease-out;" />
                                </svg>
                                <span id="desktop-progress-percent" class="progress-ring-percent-lg">0%</span>
                            </div>
                            <div style="min-width: 0;">
                                <p id="desktop-verdict-title" class="checklist-verdict-title">Dossier incomplet</p>
                                <p id="desktop-verdict-sub" class="checklist-verdict-sub">0 sur 0 pièces conformes</p>
                            </div>
                        </div>

                        <div class="checklist-stats-grid">
                            <div class="checklist-stat-box">
                                <p id="stat-conforme" class="checklist-stat-num text-success-dc">0</p>
                                <p class="checklist-stat-label">Conforme</p>
                            </div>
                            <div class="checklist-stat-box">
                                <p id="stat-averifier" class="checklist-stat-num text-warning-dc">0</p>
                                <p class="checklist-stat-label">À vérifier</p>
                            </div>
                            <div class="checklist-stat-box">
                                <p id="stat-manquante" class="checklist-stat-num text-danger-dc">0</p>
                                <p class="checklist-stat-label">Manquante</p>
                            </div>
                        </div>

                        <div id="checklist-complete-banner" class="checklist-complete-banner" style="display: none;">
                            <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-top: 2px; flex-shrink: 0;">
                                <path d="M5.8 11.3 2 22l10.7-3.79"/>
                                <path d="M4 3h.01"/><path d="M22 8h.01"/><path d="M15 2h.01"/><path d="M22 20h.01"/>
                                <path d="m22 2-2.24.75a2.9 2.9 0 0 0-1.96 3.12v0c.1.86-.57 1.63-1.45 1.63h-.38c-.86 0-1.6.6-1.76 1.44L14 10"/>
                                <path d="m22 13-.82-.33c-.86-.34-1.82.2-1.98 1.11v0c-.11.7-.72 1.22-1.43 1.22H17"/>
                                <path d="m11 2 .33.82c.34.86-.2 1.82-1.11 1.98v0C9.52 4.9 9 5.52 9 6.23V7"/>
                                <path d="M11 13c1.93 1.93 2.83 4.17 2 5-.83.83-3.07-.07-5-2-1.93-1.93-2.83-4.17-2-5 .83-.83 3.07.07 5 2Z"/>
                            </svg>
                            <span>Toutes les pièces demandées sont prêtes et contrôlées.</span>
                        </div>

                        <div id="checklist-todo-box" class="checklist-todo-box">
                            <p class="checklist-todo-title">Reste à faire</p>
                            <ul id="checklist-todo-list" class="checklist-todo-list"></ul>
                        </div>

                        <button type="button" onclick="goToRecap()" class="btn-dc-ink" style="margin-top: 1.5rem; width: 100%; justify-content: center; padding: 0 1.5rem; white-space: nowrap;">
                            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink: 0;">
                                <path d="M10.5 22H18a2 2 0 0 0 2-2V8a2.4 2.4 0 0 0-.706-1.706l-3.588-3.588A2.4 2.4 0 0 0 14 2H6a2 2 0 0 0-2 2v7.5"/>
                                <path d="M14 2v5a1 1 0 0 0 1 1h5"/>
                                <path d="m3 18 2 2 4-4"/>
                            </svg>
                            <span>Générer le récapitulatif</span>
                        </button>
                    </div>
                </aside>
            </div>

            {{-- Barre fixe mobile (fixed inset-x-3 bottom-3 z-40 ... lg:hidden) --}}
            <div id="checklist-mobile-bar" class="checklist-mobile-bar print-hidden">
                <div class="progress-ring-box" style="width: 48px; height: 48px; flex-shrink: 0;">
                    <svg id="mobile-progress-svg" width="48" height="48" viewBox="0 0 48 48" style="transform: rotate(-90deg);" aria-hidden="true">
                        <circle cx="24" cy="24" r="19.5" fill="none" stroke="var(--muted)" stroke-width="5" />
                        <circle id="mobile-progress-arc" cx="24" cy="24" r="19.5" fill="none" stroke="var(--foreground)" stroke-width="5" stroke-linecap="round"
                            stroke-dasharray="122.522" stroke-dashoffset="122.522"
                            style="transition: stroke-dashoffset 0.7s ease-out, stroke 0.7s ease-out;" />
                    </svg>
                    <span id="mobile-progress-percent" class="progress-ring-percent-sm">0%</span>
                </div>
                <p style="min-width: 0; flex: 1; font-size: 14px; line-height: 1.25; margin: 0;">
                    <span id="mobile-verdict-title" style="display: block; font-weight: 500; color: var(--foreground);">Dossier incomplet</span>
                    <span id="mobile-verdict-sub" style="color: var(--muted-foreground);">0/0 conformes</span>
                </p>
                <button type="button" onclick="goToRecap()" class="btn-pill-sm btn-ink" style="flex-shrink: 0;">
                    Récapitulatif
                </button>
            </div>
        </div>

        {{-- ──────────────────────────────────────────
             ÉTAPE 4 : RÉCAPITULATIF INSTANTANÉ (sans rechargement)
             ────────────────────────────────────────── --}}
        <div id="view-step-4" class="recap-wrap-step4" style="display: none;">
            <div class="recap-actions print-hidden">
                <button type="button" onclick="window.print()" class="btn-recap-ink">
                    <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink: 0;">
                        <polyline points="6 9 6 2 18 2 18 9"/>
                        <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/>
                        <rect width="12" height="8" x="6" y="14"/>
                    </svg>
                    <span>Imprimer ou enregistrer en PDF</span>
                </button>

                <button type="button" id="btn-share-step4" onclick="shareStep4()" class="btn-recap-soft">
                    <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink: 0;">
                        <circle cx="18" cy="5" r="3"/>
                        <circle cx="6" cy="12" r="3"/>
                        <circle cx="18" cy="19" r="3"/>
                        <line x1="8.59" x2="15.42" y1="13.51" y2="17.49"/>
                        <line x1="15.41" x2="8.59" y1="6.51" y2="10.49"/>
                    </svg>
                    <span id="btn-share-step4-label">Partager</span>
                </button>
            </div>

            <p id="recap4-save-notice" class="recap-save-notice print-hidden" style="display: none;"></p>

            <article class="recap-sheet">
                <header class="recap-sheet-header">
                    <div>
                        <x-logo size="24" />
                        <p style="margin: 0.5rem 0 0 0; font-size: 14px; color: var(--muted-foreground);">Récapitulatif de dossier</p>
                    </div>
                    <p id="recap4-date" style="margin: 0; font-size: 14px; color: var(--muted-foreground);"></p>
                </header>

                <h1 id="recap4-title" class="recap-demarche-title"></h1>
                <p id="recap4-office" style="margin: 0.5rem 0 0 0; color: var(--muted-foreground);"></p>

                <div id="recap4-verdict-box" class="recap-verdict-box">
                    <p id="recap4-verdict-heading" class="recap-verdict-heading"></p>
                    <p id="recap4-verdict-sub" style="margin: 0.25rem 0 0 0; font-size: 15px; color: var(--foreground);"></p>
                    <div class="recap-progress-track">
                        <div id="recap4-progress-fill" class="recap-progress-fill" style="width: 0%;"></div>
                    </div>
                </div>

                <section style="margin-top: 2.5rem;">
                    <h2 class="recap-section-title">Votre situation</h2>
                    <dl id="recap4-situation-dl" class="recap-dl"></dl>
                </section>

                <section style="margin-top: 2.5rem;">
                    <h2 class="recap-section-title">Pièces du dossier</h2>
                    <ul id="recap4-pieces-list" class="recap-pieces-list"></ul>
                </section>

                <section id="recap4-todo-section" class="recap-todo-section" style="display: none;">
                    <h2 style="margin: 0; font-family: 'Fraunces', Georgia, serif; font-size: 24px;">Reste à préparer avant le dépôt</h2>
                    <ul id="recap4-todo-list" style="margin: 0.75rem 0 0 0; padding: 0; list-style: none; display: flex; flex-direction: column; gap: 0.5rem; font-size: 15px;"></ul>
                </section>

                <footer id="recap4-footer" class="recap-sheet-footer" style="display: none;"></footer>
            </article>

            <div class="recap-bottom-nav print-hidden">
                <button type="button" onclick="goToStep(3)" class="btn-recap-soft">
                    <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/>
                    </svg>
                    <span>Modifier mes pièces</span>
                </button>
                <button type="button" onclick="resetAndPickNew()" class="btn-recap-soft">
                    <span>Vérifier un autre dossier</span>
                </button>
            </div>
        </div>

    </main>
</div>

@push('styles')
<style>
/* ── Bouton Annuler la vérification ── */
.btn-cancel-verif {
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    border-radius: 9999px;
    border: 1px solid var(--border);
    background-color: var(--card);
    color: var(--muted-foreground);
    font-size: 13px;
    font-weight: 500;
    padding: 0 0.9rem;
    height: 34px;
    text-decoration: none;
    white-space: nowrap;
    transition: color 0.15s ease, border-color 0.15s ease, background-color 0.15s ease;
}
.btn-cancel-verif:hover {
    color: var(--danger);
    border-color: rgba(219, 66, 60, 0.35);
    background-color: var(--danger-soft);
}

/* ── Stepper Styling exact ── */
.stepper-item {
    background-color: transparent;
    color: var(--muted-foreground);
    border: 1px solid transparent;
}
.stepper-item.is-done {
    background-color: var(--card);
    color: var(--foreground);
    border-color: var(--border);
    box-shadow: var(--shadow-card);
}
.stepper-item.is-current {
    background-color: var(--primary) !important;
    color: var(--primary-foreground) !important;
    box-shadow: var(--shadow-button);
}
.stepper-item .stepper-num {
    background-color: var(--muted);
    color: var(--muted-foreground);
}
.stepper-item.is-current .stepper-num {
    background-color: #ffffff !important;
    color: #000000 !important;
}
/* When done, the stepper-num becomes the check icon (injected by JS, no background) */
.stepper-item.is-done .stepper-num {
    background-color: transparent !important;
    color: var(--success) !important;
}

.step-title-main, #step-title {
    margin-top: 0.5rem;
    font-size: 40px;
    line-height: 1.04;
    letter-spacing: -0.02em;
}
@media (min-width: 768px) {
    .step-title-main, #step-title {
        font-size: 56px !important;
        line-height: 1.04;
    }
}

.demarche-picker-grid {
    display: grid;
    gap: 1.25rem;
    grid-template-columns: 1fr;
    align-items: stretch;
}
@media (min-width: 768px) {
    .demarche-picker-grid {
        grid-template-columns: repeat(3, minmax(0, 1fr));
    }
}

.picker-button-group {
    position: relative;
    display: block;
    height: 100%;
    width: 100%;
    overflow: hidden;
    border-radius: var(--radius-panel);
    padding: 1.25rem;
    text-align: left;
    box-shadow: var(--shadow-panel);
    background-color: transparent;
    border: none;
    cursor: pointer;
    text-decoration: none;
    transition: transform 0.5s ease;
    box-sizing: border-box;
}
.picker-button-group:hover {
    transform: translateY(-6px);
}
.picker-button-group:focus-visible {
    outline: none;
    box-shadow: 0 0 0 2px var(--ring);
}

/* img: absolute inset-0 size-full object-cover transition-transform duration-700 group-hover:scale-105 */
.picker-image-bg {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.7s ease;
    pointer-events: none;
}
.picker-button-group:hover .picker-image-bg {
    transform: scale(1.05);
}

.picker-inner-card {
    position: relative;
    display: flex;
    height: 100%;
    min-height: 300px;
    flex-direction: column;
    border-radius: 1.5rem;
    background-color: rgba(255, 254, 251, 0.95);
    padding: 1.5rem;
    box-shadow: var(--shadow-float);
    backdrop-filter: blur(8px);
    box-sizing: border-box;
}

.picker-icon-box {
    display: grid;
    width: 44px; /* size-11 = 44px */
    height: 44px;
    place-items: center;
    border-radius: 1rem;
    background-color: var(--muted);
    color: var(--foreground);
    flex-shrink: 0;
}

.picker-card-title {
    margin-top: 1.25rem;
    margin-bottom: 0;
    font-family: var(--font-display);
    font-size: 30px;
    line-height: 1.05;
    font-weight: 500;
    color: var(--foreground);
}

.picker-card-desc {
    margin-top: 0.5rem;
    margin-bottom: 0;
    font-size: 15px;
    line-height: 1.625;
    color: var(--muted-foreground);
}

.picker-card-office {
    margin-top: auto;
    padding-top: 1.5rem;
    margin-bottom: 0;
    font-size: 13px;
    color: var(--muted-foreground);
}

.picker-choose-pill {
    margin-top: 1rem;
    display: inline-flex;
    width: fit-content;
    align-items: center;
    gap: 0.5rem;
    border-radius: 9999px;
    background-color: var(--primary);
    padding: 0.5rem 1rem;
    font-size: 0.875rem;
    font-weight: 500;
    color: var(--primary-foreground) !important;
    box-shadow: var(--shadow-button);
    transition: transform 0.2s ease;
}
.picker-button-group:hover .picker-choose-pill {
    transform: translateX(4px);
}

.situation-grid-container {
    display: grid;
    align-items: start;
    gap: 2rem;
    grid-template-columns: 1fr;
}
@media (min-width: 992px) {
    .situation-grid-container {
        grid-template-columns: 1fr 420px;
    }
}

.situation-questions-column {
    display: flex;
    flex-direction: column;
    gap: 1rem; /* space-y-4 = 16px */
}

.situation-card-fieldset {
    border-radius: 1.5rem;
    border: 1px solid var(--border);
    background-color: var(--card);
    padding: 1.25rem;
    box-shadow: var(--shadow-card);
    margin: 0;
    animation: fadeInSlideUp 0.5s ease forwards;
}
@media (min-width: 768px) {
    .situation-card-fieldset {
        padding: 1.5rem;
    }
}

.situation-options-wrapper {
    margin-top: 1rem;
    display: grid;
    gap: 0.625rem;
    grid-template-columns: 1fr;
}
@media (min-width: 640px) {
    .situation-options-wrapper {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

.situation-radio-option {
    border-radius: 1rem;
    border: 2px solid transparent;
    padding: 0.75rem 1rem;
    text-align: left;
    font-size: 15px;
    font-weight: 500;
    transition: all 0.2s ease;
    background-color: var(--muted);
    color: var(--foreground);
    cursor: pointer;
}
.situation-radio-option:hover {
    background-color: rgba(23, 19, 14, 0.08);
}
.situation-radio-option.is-selected {
    border-color: var(--foreground);
    background-color: var(--card);
    box-shadow: var(--shadow-card);
}

.situation-pieces-sidebar {
    border-radius: var(--radius-panel);
    background-image: var(--gradient-navy);
    padding: 1.25rem;
    box-shadow: var(--shadow-panel);
    color: var(--on-dark);
}
.situation-pieces-sidebar h2 {
    font-family: 'Fraunces', Georgia, serif !important;
    font-size: 26px !important;
    line-height: 1.15 !important;
    font-weight: 500 !important;
    color: var(--on-dark) !important;
    margin-bottom: 0;
}
@media (min-width: 768px) {
    .situation-pieces-sidebar {
        padding: 1.75rem;
    }
}
@media (min-width: 992px) {
    .situation-pieces-sidebar {
        position: sticky;
        top: 6rem;
    }
}

.situation-piece-card-item {
    display: flex;
    align-items: flex-start;
    gap: 0.75rem;
    border-radius: 0.75rem;
    background-color: var(--card);
    padding: 0.625rem 0.875rem;
    box-shadow: var(--shadow-card);
    color: var(--foreground);
    animation: fadeInSlideUp 0.5s ease forwards;
}

/* Buttons Situation : Button variant soft / ink size pill */
.btn-dc-soft {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    height: 48px;
    padding: 0 1.5rem;
    border-radius: 9999px;
    border: none;
    background-color: var(--muted);
    color: var(--foreground);
    font-size: 15px;
    font-weight: 500;
    cursor: pointer;
    text-decoration: none;
    transition: background-color 0.15s ease;
}
.btn-dc-soft:hover {
    background-color: rgba(23, 19, 14, 0.08);
}

.btn-dc-ink {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    height: 48px;
    padding: 0 1.75rem;
    border-radius: 9999px;
    border: none;
    background-color: var(--primary);
    color: var(--primary-foreground) !important;
    font-size: 15px;
    font-weight: 500;
    box-shadow: var(--shadow-button);
    cursor: pointer;
    text-decoration: none;
    transition: opacity 0.15s ease;
}
.btn-dc-ink:hover:not(:disabled) {
    opacity: 0.9;
}
.btn-dc-ink:disabled {
    opacity: 0.5;
    cursor: not-allowed;
}

.checklist-grid-container {
    display: grid;
    align-items: start;
    gap: 2rem;
    padding-bottom: 7rem;
    grid-template-columns: 1fr;
}
@media (min-width: 992px) {
    .checklist-grid-container {
        grid-template-columns: 1fr 380px;
        padding-bottom: 0;
    }
}
.checklist-left-col {
    display: flex;
    flex-direction: column;
    gap: 2rem;
}
.checklist-note-banner {
    border-radius: 1rem;
    background-color: var(--note);
    padding: 1rem;
    font-size: 15px;
    line-height: 1.6;
    color: var(--foreground);
    margin: 0;
}
.checklist-groups-container {
    display: flex;
    flex-direction: column;
    gap: 2rem;
}
.checklist-cat-title {
    margin: 0 0 0.75rem 0;
    font-size: 13px;
    font-weight: 500;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    color: var(--muted-foreground);
}
.checklist-cat-list {
    display: flex;
    flex-direction: column;
    gap: 0.75rem;
}

.piece-card {
    border-radius: 1rem;
    border: 1px solid var(--border);
    background-color: var(--card);
    padding: 1rem;
    box-shadow: var(--shadow-card);
    transition: border-color 0.2s ease;
}
@media (min-width: 768px) {
    .piece-card {
        padding: 1.25rem;
    }
}
.piece-card.is-conforme {
    border-color: rgba(33, 145, 78, 0.35);
}
.piece-card-header {
    display: flex;
    align-items: flex-start;
    gap: 0.75rem;
}
.piece-checkbox-main {
    -webkit-appearance: none;
    appearance: none;
    width: 24px;
    height: 24px;
    margin-top: 2px;
    border-radius: 9999px;
    border: 1.5px solid var(--primary);
    background-color: transparent;
    cursor: pointer;
    flex-shrink: 0;
    display: grid;
    place-items: center;
    transition: background-color 0.15s ease, border-color 0.15s ease;
}
.piece-checkbox-main:checked {
    background-color: var(--primary);
    border-color: var(--primary);
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23FFFDF3' stroke-width='3' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='20 6 9 17 4 12'/%3E%3C/svg%3E");
    background-size: 14px 14px;
    background-position: center;
    background-repeat: no-repeat;
}
.piece-card-label {
    min-width: 0;
    flex: 1;
    cursor: pointer;
}
.piece-card-title {
    display: block;
    font-size: 15px;
    font-weight: 500;
    line-height: 1.35;
    color: var(--foreground);
}
.piece-card-desc {
    display: block;
    margin-top: 2px;
    font-size: 13px;
    line-height: 1.55;
    color: var(--muted-foreground);
}

.status-chip {
    display: inline-flex;
    flex-shrink: 0;
    align-items: center;
    gap: 0.25rem;
    border-radius: 9999px;
    border: 1px solid transparent;
    padding: 0.125rem 0.625rem;
    font-size: 12px;
    font-weight: 500;
    line-height: 1.4;
}
.status-chip.is-manquante {
    border-color: rgba(219, 66, 60, 0.25);
    background-color: var(--danger-soft);
    color: var(--danger);
}
.status-chip.is-a-verifier {
    border-color: rgba(214, 129, 12, 0.3);
    background-color: var(--warning-soft);
    color: var(--warning);
}
.status-chip.is-conforme {
    border-color: rgba(33, 145, 78, 0.3);
    background-color: var(--success-soft);
    color: var(--success);
}
.status-chip-desktop {
    display: none;
}
.status-chip-mobile {
    display: inline-flex;
    margin-left: 2.25rem;
    margin-top: 0.5rem;
}
@media (min-width: 576px) {
    .status-chip-desktop {
        display: inline-flex;
    }
    .status-chip-mobile {
        display: none;
    }
}

.piece-controls-box {
    margin-left: 2.25rem;
    margin-top: 0.75rem;
    border-radius: 0.75rem;
    background-color: rgba(248, 243, 230, 0.7);
    padding: 0.875rem;
    animation: fadeInSlideUp 0.25s ease forwards;
}
.piece-controls-heading {
    margin: 0;
    font-size: 13px;
    font-weight: 500;
    color: var(--muted-foreground);
}
.piece-controls-list {
    margin: 0.5rem 0 0 0;
    padding: 0;
    list-style: none;
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}
.piece-control-item {
    display: flex;
    align-items: center;
    gap: 0.625rem;
}
.piece-control-checkbox {
    -webkit-appearance: none;
    appearance: none;
    width: 18px;
    height: 18px;
    border-radius: 9999px;
    border: 1.5px solid var(--primary);
    background-color: transparent;
    cursor: pointer;
    flex-shrink: 0;
    transition: background-color 0.15s ease, border-color 0.15s ease;
}
.piece-control-checkbox:checked {
    background-color: var(--primary);
    border-color: var(--primary);
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23FFFDF3' stroke-width='3' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='20 6 9 17 4 12'/%3E%3C/svg%3E");
    background-size: 11px 11px;
    background-position: center;
    background-repeat: no-repeat;
}
.piece-control-label {
    font-size: 14px;
    cursor: pointer;
    color: var(--foreground);
}

/* Aside doré sticky desktop */
.checklist-aside-panel {
    position: relative;
    display: none;
    overflow: hidden;
    border-radius: var(--radius-panel);
    padding: 1rem;
    box-shadow: var(--shadow-panel);
}
@media (min-width: 992px) {
    .checklist-aside-panel {
        position: sticky;
        top: 6rem;
        display: block;
    }
}
.checklist-aside-bg {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
}
.checklist-aside-card {
    position: relative;
    border-radius: 1.5rem;
    background-color: var(--card);
    padding: 1.5rem;
    box-shadow: var(--shadow-float);
}
.checklist-ring-header {
    display: flex;
    align-items: center;
    gap: 1.25rem;
}
.progress-ring-box {
    position: relative;
    flex-shrink: 0;
}
.progress-ring-percent-lg {
    position: absolute;
    inset: 0;
    display: grid;
    place-items: center;
    font-family: 'Fraunces', Georgia, serif;
    font-size: 28px;
    line-height: 1;
    color: var(--foreground);
}
.progress-ring-percent-sm {
    position: absolute;
    inset: 0;
    display: grid;
    place-items: center;
    font-size: 11px;
    font-weight: 600;
    color: var(--foreground);
}
.checklist-verdict-title {
    margin: 0;
    font-family: 'Fraunces', Georgia, serif;
    font-size: 24px;
    line-height: 1.15;
    color: var(--foreground);
}
.checklist-verdict-sub {
    margin: 0.25rem 0 0 0;
    font-size: 14px;
    color: var(--muted-foreground);
}
.checklist-stats-grid {
    margin-top: 1.25rem;
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 0.5rem;
    text-align: center;
}
.checklist-stat-box {
    border-radius: 0.75rem;
    background-color: var(--muted);
    padding: 0.625rem 0.5rem;
}
.checklist-stat-num {
    margin: 0;
    font-family: 'Fraunces', Georgia, serif;
    font-size: 24px;
    line-height: 1.1;
}
.checklist-stat-label {
    margin: 2px 0 0 0;
    font-size: 11px;
    color: var(--muted-foreground);
}
.text-success-dc { color: var(--success); }
.text-warning-dc { color: var(--warning); }
.text-danger-dc  { color: var(--danger); }

.checklist-complete-banner {
    margin-top: 1.25rem;
    display: flex;
    align-items: flex-start;
    gap: 0.5rem;
    border-radius: 0.75rem;
    background-color: var(--success-soft);
    padding: 0.75rem;
    font-size: 14px;
    color: var(--success);
}
.checklist-todo-box {
    margin-top: 1.25rem;
}
.checklist-todo-title {
    margin: 0;
    font-size: 14px;
    font-weight: 500;
    color: var(--foreground);
}
.checklist-todo-list {
    margin: 0.5rem 0 0 0;
    padding: 0;
    list-style: none;
    display: flex;
    flex-direction: column;
    gap: 0.375rem;
}
.checklist-todo-item {
    display: flex;
    align-items: flex-start;
    gap: 0.5rem;
    font-size: 13px;
    line-height: 1.35;
    color: var(--foreground);
}

/* Barre fixe mobile */
.checklist-mobile-bar {
    position: fixed;
    left: 0.75rem;
    right: 0.75rem;
    bottom: 0.75rem;
    z-index: 40;
    display: flex;
    align-items: center;
    gap: 0.75rem;
    border-radius: 1rem;
    border: 1px solid var(--border);
    background-color: var(--card);
    padding: 0.75rem;
    box-shadow: var(--shadow-float);
}
@media (min-width: 992px) {
    .checklist-mobile-bar {
        display: none;
    }
}

/* ═══════════════════════════════════════════════════════
   ÉTAPE 4 : RÉCAPITULATIF INSTANTANÉ
═══════════════════════════════════════════════════════ */
.recap-wrap-step4 {
    max-width: 880px;
    margin: 0 auto;
}
.recap-actions {
    margin-top: 2.5rem;
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: center;
    gap: 0.75rem;
}
.btn-recap-ink {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    height: 48px;
    padding: 0 1.5rem;
    border-radius: 9999px;
    border: none;
    background-color: var(--primary);
    color: var(--primary-foreground);
    font-size: 15px;
    font-weight: 500;
    box-shadow: var(--shadow-button);
    cursor: pointer;
    white-space: nowrap;
}
.btn-recap-ink:hover { opacity: 0.9; }
.btn-recap-soft {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    height: 48px;
    padding: 0 1.5rem;
    border-radius: 9999px;
    border: 1px solid var(--border);
    background-color: var(--card);
    color: var(--foreground);
    font-size: 15px;
    font-weight: 500;
    cursor: pointer;
    white-space: nowrap;
}
.btn-recap-soft:hover { background-color: var(--muted); }
.recap-save-notice {
    margin: 0.75rem 0 0 0;
    text-align: center;
    font-size: 14px;
    color: var(--muted-foreground);
}
.recap-sheet {
    margin-top: 2rem;
    border-radius: 2rem;
    border: 1px solid var(--border);
    background-color: var(--card);
    padding: 1.5rem;
    box-shadow: var(--shadow-panel);
    animation: fadeInSlideUp 0.4s ease forwards;
}
@media (min-width: 768px) {
    .recap-sheet { padding: 3rem; }
}
.recap-sheet-header {
    display: flex;
    flex-wrap: wrap;
    align-items: flex-start;
    justify-content: space-between;
    gap: 1rem;
    border-bottom: 1px solid var(--border);
    padding-bottom: 1.5rem;
}
.recap-demarche-title {
    margin: 2rem 0 0 0;
    font-family: 'Fraunces', Georgia, serif;
    font-size: 40px;
    line-height: 1.04;
    letter-spacing: -0.02em;
    color: var(--foreground);
}
@media (min-width: 768px) {
    .recap-demarche-title { font-size: 52px; }
}
.recap-verdict-box {
    margin-top: 1.5rem;
    border-radius: 1rem;
    border: 1px solid transparent;
    padding: 1.25rem;
}
.recap-verdict-box.is-complete {
    border-color: rgba(33, 145, 78, 0.3);
    background-color: var(--success-soft);
}
.recap-verdict-box.is-incomplete {
    border-color: rgba(214, 129, 12, 0.3);
    background-color: var(--warning-soft);
}
.recap-verdict-heading { margin: 0; font-size: 18px; font-weight: 600; }
.recap-progress-track {
    margin-top: 1rem;
    height: 8px;
    overflow: hidden;
    border-radius: 9999px;
    background-color: var(--card);
}
.recap-progress-fill { height: 100%; border-radius: 9999px; }
.recap-progress-fill.is-complete { background-color: var(--success); }
.recap-progress-fill.is-incomplete { background-color: var(--warning); }
.recap-section-title {
    margin: 0;
    font-family: 'Fraunces', Georgia, serif;
    font-size: 26px;
    color: var(--foreground);
}
.recap-dl {
    margin: 1rem 0 0 0;
    border-radius: 1rem;
    border: 1px solid var(--border);
    overflow: hidden;
}
.recap-dl-row {
    display: flex;
    flex-direction: column;
    gap: 0.25rem;
    padding: 0.75rem 1rem;
    border-bottom: 1px solid var(--border);
}
.recap-dl-row:last-child { border-bottom: none; }
@media (min-width: 576px) {
    .recap-dl-row { flex-direction: row; justify-content: space-between; gap: 1.5rem; }
}
.recap-dt { font-size: 14px; font-weight: 400; color: var(--muted-foreground); margin: 0; }
.recap-dd { font-size: 14px; font-weight: 500; color: var(--foreground); margin: 0; }
@media (min-width: 576px) { .recap-dd { text-align: right; } }
.recap-pieces-list {
    margin: 1rem 0 0 0;
    padding: 0;
    list-style: none;
    border-radius: 1rem;
    border: 1px solid var(--border);
    overflow: hidden;
}
.recap-piece-row {
    padding: 0.875rem 1rem;
    border-bottom: 1px solid var(--border);
}
.recap-piece-row:last-child { border-bottom: none; }
.recap-todo-section {
    margin-top: 2.5rem;
    border-radius: 1rem;
    background-color: var(--note);
    padding: 1.5rem;
}
.recap-sheet-footer {
    margin-top: 2.5rem;
    border-top: 1px solid var(--border);
    padding-top: 1.25rem;
    font-size: 13px;
    line-height: 1.6;
    color: var(--muted-foreground);
}
.recap-bottom-nav {
    margin-top: 2rem;
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 1rem;
}

@media print {
    .print-hidden, #site-header, footer:not(.recap-sheet-footer), #step-header-block {
        display: none !important;
    }
    main {
        max-width: none !important;
        padding: 0 !important;
    }
    .recap-wrap-step4 {
        max-width: none !important;
    }
    .recap-sheet {
        margin-top: 0 !important;
        border: none !important;
        border-radius: 0 !important;
        padding: 0 !important;
        box-shadow: none !important;
        animation: none !important;
    }
}

@keyframes fadeInSlideUp {
    from {
        opacity: 0;
        transform: translateY(8px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
</style>
@endpush

@push('scripts')
<script>
(() => {
    // ──────────────────────────────────────────
    // DONNÉES COMPLÈTES DES DÉMARCHES SÉRIALISÉES
    // ──────────────────────────────────────────
    const DEMARCHES = @json($demarchesFullData);
    const INITIAL_VERIF = @json($initialVerification ?? null);

    // État de navigation
    let currentStep = 1;
    let selectedDemarcheId = null;
    let answers = {};
    let checked = new Set();
    let editingToken = null;

    // Titres des étapes
    const HEADINGS = {
        1: {
            eyebrow: "Étape 1",
            title: "Quelle démarche préparez-vous ?",
            desc: "Choisissez parmi les démarches actuellement disponibles à Madagascar"
        },
        2: {
            eyebrow: "",
            title: "Parlez-nous de votre situation",
            desc: "Les pièces demandées changent selon votre cas. Répondez, la liste se met à jour"
        },
        3: {
            eyebrow: "",
            title: "Cochez et contrôlez vos pièces",
            desc: "DossierClair calcule au fur et à mesure si votre dossier est complet"
        }
    };

    // ──────────────────────────────────────────
    // MOTEUR DE RÈGLES DE VISIBILITÉ
    // ──────────────────────────────────────────
    function matchesRules(item, currentAnswers) {
        const rules = item.rules;
        if (!rules || rules.length === 0) return true;

        // Grouper par `group` (OU entre groupes, ET dans un même groupe)
        const groups = new Map();
        for (const r of rules) {
            const g = r.group || 1;
            if (!groups.has(g)) groups.set(g, []);
            groups.get(g).push(r);
        }

        for (const groupRules of groups.values()) {
            const allMatch = groupRules.every(r => {
                const val = currentAnswers[r.questionId];
                if (r.operator === 'different') {
                    return val !== undefined && val !== r.value;
                }
                return val === r.value;
            });
            if (allMatch) return true;
        }
        return false;
    }

    function visibleQuestions(demarche, currentAnswers) {
        return demarche.questions.filter(q => matchesRules(q, currentAnswers));
    }

    function getRequiredPieces(demarche, currentAnswers) {
        return demarche.pieces.filter(p => matchesRules(p, currentAnswers));
    }

    function isSituationComplete(demarche, currentAnswers) {
        const questions = visibleQuestions(demarche, currentAnswers);
        if (questions.length === 0) return true;
        return questions.every(q => Boolean(currentAnswers[q.id]));
    }

    // Nettoyer les réponses des questions devenues invisibles
    function cleanAnswers(demarche, currentAnswers) {
        const cleaned = { ...currentAnswers };
        let changed = true;
        while (changed) {
            changed = false;
            const visible = visibleQuestions(demarche, cleaned);
            for (const k of Object.keys(cleaned)) {
                if (!visible.some(q => q.id === k)) {
                    delete cleaned[k];
                    changed = true;
                }
            }
        }
        return cleaned;
    }

    // ──────────────────────────────────────────
    // CALCUL DE COMPLÉTUDE & STATUTS (Checklist)
    // ──────────────────────────────────────────
    function checkKey(pieceId, index) {
        return `${pieceId}.${index}`;
    }

    function pieceStatus(piece, checkedSet) {
        if (!checkedSet.has(piece.id)) return 'manquante';
        const checks = piece.checks || [];
        const allChecked = checks.every((_, i) => checkedSet.has(checkKey(piece.id, i)));
        return allChecked ? 'conforme' : 'a-verifier';
    }

    function computeCompleteness(pieces, checkedSet) {
        const required = pieces.filter(p => !p.optional);
        const aVerifier = [];
        const manquantes = [];
        let conformes = 0;

        for (const p of required) {
            const s = pieceStatus(p, checkedSet);
            if (s === 'conforme') conformes++;
            else if (s === 'a-verifier') aVerifier.push(p);
            else manquantes.push(p);
        }

        const total = required.length;
        return {
            total,
            conformes,
            aVerifier,
            manquantes,
            percent: total === 0 ? 0 : Math.round((conformes / total) * 100),
            complete: total > 0 && conformes === total
        };
    }

    let currentShareUrl = null;

    // ──────────────────────────────────────────
    // GESTION DES ÉTAPES ET DU STEPPER
    // ──────────────────────────────────────────
    window.goToStep = function(step) {
        currentStep = step;
        const demarche = DEMARCHES.find(d => d.id === selectedDemarcheId);

        // Mise à jour de l'URL query param (d, e) sans rechargement
        const url = new URL(window.location);
        url.searchParams.set('e', step);
        if (selectedDemarcheId) url.searchParams.set('d', selectedDemarcheId);
        else url.searchParams.delete('d');
        window.history.pushState({}, '', url);

        // Affichage des vues
        document.getElementById('view-step-1').style.display = step === 1 ? 'block' : 'none';
        document.getElementById('view-step-2').style.display = step === 2 ? 'block' : 'none';
        const view3 = document.getElementById('view-step-3');
        if (view3) view3.style.display = step === 3 ? 'block' : 'none';
        const view4 = document.getElementById('view-step-4');
        if (view4) view4.style.display = step === 4 ? 'block' : 'none';

        // Masquer le titre d'étape et le bouton Annuler sur l'étape 4 (Récapitulatif)
        const headerBlock = document.getElementById('step-header-block');
        if (headerBlock) headerBlock.style.display = step === 4 ? 'none' : 'block';
        const cancelBtn = document.getElementById('btn-cancel-verif');
        if (cancelBtn) cancelBtn.style.display = step === 4 ? 'none' : 'inline-flex';

        // Mise à jour du header de page
        const head = HEADINGS[step] || HEADINGS[1];
        const eyebrowEl = document.getElementById('step-eyebrow');
        const titleEl = document.getElementById('step-title');
        const descEl = document.getElementById('step-desc');

        if (eyebrowEl) eyebrowEl.textContent = step === 1 ? head.eyebrow : (demarche ? demarche.title : "");
        if (titleEl) titleEl.textContent = head.title;
        if (descEl) descEl.textContent = head.desc;

        // Mise à jour du stepper visuel
        const CHECK_SVG = `<svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" style="color: var(--success); flex-shrink: 0;"><circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/></svg>`;
        document.querySelectorAll('#assistant-stepper .stepper-item').forEach(item => {
            const s = parseInt(item.dataset.step, 10);
            const numSpan = item.querySelector('.stepper-num');
            item.classList.remove('is-current', 'is-done');
            if (s === step) {
                item.classList.add('is-current');
                if (numSpan) numSpan.innerHTML = s;
            } else if (s < step) {
                item.classList.add('is-done');
                if (numSpan) numSpan.innerHTML = CHECK_SVG;
            } else {
                if (numSpan) numSpan.innerHTML = s;
            }
        });

        if (step === 2 && demarche) {
            renderSituationStep(demarche);
        } else if (step === 3 && demarche) {
            renderChecklistStep(demarche);
        } else if (step === 4 && demarche) {
            renderRecapStep(demarche);
        }

        window.scrollTo({ top: 0, behavior: 'smooth' });
    };

    window.resetAndPickNew = function() {
        selectedDemarcheId = null;
        answers = {};
        checked = new Set();
        editingToken = null;
        currentShareUrl = null;
        const qc = document.getElementById('questions-container');
        const pl = document.getElementById('pieces-required-list');
        if (qc) qc.innerHTML = '';
        if (pl) pl.innerHTML = '';
        goToStep(1);
    };

    function renderRecapStep(demarche) {
        const pieces = getRequiredPieces(demarche, answers);
        const c = computeCompleteness(pieces, checked);
        const questions = visibleQuestions(demarche, answers);

        const dateEl = document.getElementById('recap4-date');
        if (dateEl) {
            dateEl.textContent = 'Établi le ' + new Date().toLocaleDateString('fr-FR', { day: 'numeric', month: 'long', year: 'numeric' });
        }
        const titleEl = document.getElementById('recap4-title');
        if (titleEl) titleEl.textContent = demarche.title;
        const officeEl = document.getElementById('recap4-office');
        if (officeEl) officeEl.textContent = demarche.office;

        // Bannière verdict
        const vBox = document.getElementById('recap4-verdict-box');
        const vHead = document.getElementById('recap4-verdict-heading');
        const vSub = document.getElementById('recap4-verdict-sub');
        const pFill = document.getElementById('recap4-progress-fill');

        if (vBox) {
            vBox.classList.remove('is-complete', 'is-incomplete');
            vBox.classList.add(c.complete ? 'is-complete' : 'is-incomplete');
        }
        if (vHead) {
            vHead.className = `recap-verdict-heading ${c.complete ? 'text-success-dc' : 'text-warning-dc'}`;
            vHead.textContent = c.complete ? 'Dossier complet' : 'Dossier incomplet';
        }
        if (vSub) {
            if (c.complete) {
                vSub.textContent = 'Toutes les pièces demandées sont prêtes et contrôlées.';
            } else {
                vSub.textContent = `${c.conformes} ${c.conformes > 1 ? 'pièces conformes' : 'pièce conforme'} sur ${c.total}. Il reste ${c.manquantes.length} ${c.manquantes.length > 1 ? 'pièces' : 'pièce'} à fournir et ${c.aVerifier.length} à vérifier.`;
            }
        }
        if (pFill) {
            pFill.classList.remove('is-complete', 'is-incomplete');
            pFill.classList.add(c.complete ? 'is-complete' : 'is-incomplete');
            pFill.style.width = `${c.percent}%`;
        }

        // Votre situation
        const dl = document.getElementById('recap4-situation-dl');
        if (dl) {
            dl.innerHTML = '';
            questions.forEach(q => {
                const opt = q.options.find(o => o.value === answers[q.id]);
                const row = document.createElement('div');
                row.className = 'recap-dl-row';
                row.innerHTML = `
                    <dt class="recap-dt">${q.label}</dt>
                    <dd class="recap-dd">${opt ? opt.label : (answers[q.id] || '')}</dd>
                `;
                dl.appendChild(row);
            });
        }

        // Pièces du dossier (sans "À vérifier : ..." sous chaque pièce)
        const pList = document.getElementById('recap4-pieces-list');
        if (pList) {
            pList.innerHTML = '';
            pieces.forEach(p => {
                const s = pieceStatus(p, checked);
                const li = document.createElement('li');
                li.className = 'recap-piece-row';
                li.innerHTML = `
                    <div style="display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 0.5rem;">
                        <span style="font-weight: 500;">
                            ${p.title}
                            ${p.optional ? '<span style="margin-left: 0.5rem; font-size: 12px; font-weight: 400; color: var(--muted-foreground);">(facultatif)</span>' : ''}
                        </span>
                        ${createStatusChipHtml(s, '')}
                    </div>
                `;
                pList.appendChild(li);
            });
        }

        // Reste à préparer avant le dépôt (avec les vrais points de contrôle manquants !)
        const todoSec = document.getElementById('recap4-todo-section');
        const todoList = document.getElementById('recap4-todo-list');
        const todo = [
            ...c.manquantes.map(p => ({ p, s: 'manquante' })),
            ...c.aVerifier.map(p => ({ p, s: 'a-verifier' }))
        ];

        if (todoSec && todoList) {
            if (todo.length === 0) {
                todoSec.style.display = 'none';
            } else {
                todoSec.style.display = 'block';
                todoList.innerHTML = '';
                todo.forEach(({ p, s }) => {
                    const m = STATUS_META[s];
                    const checks = p.checks || [];
                    const missingChecks = checks.filter((_, i) => !checked.has(checkKey(p.id, i)));
                    let detailText = 'pièce à réunir';
                    if (s === 'a-verifier') {
                        detailText = missingChecks.length > 0 ? missingChecks.join(' · ') : 'à vérifier';
                    } else if (checks.length > 0) {
                        detailText = `pièce à réunir (${checks.join(' · ')})`;
                    }

                    const li = document.createElement('li');
                    li.style.cssText = 'display: flex; align-items: flex-start; gap: 0.625rem;';
                    li.innerHTML = `
                        <span class="${m.toneClass}" style="margin-top: 2px; flex-shrink: 0; display: inline-flex;">${m.iconSvg}</span>
                        <span><strong style="font-weight: 500;">${p.title}</strong> — ${detailText}</span>
                    `;
                    todoList.appendChild(li);
                });
            }
        }

        // Pied de feuille (seule la source)
        const footerEl = document.getElementById('recap4-footer');
        if (footerEl) {
            if (demarche.sourceLabel) {
                footerEl.style.display = 'block';
                footerEl.innerHTML = demarche.sourceUrl
                    ? `<p style="margin:0;">Source : <a href="${demarche.sourceUrl}" target="_blank" rel="noreferrer" style="color:inherit;text-decoration:underline;text-underline-offset:4px;">${demarche.sourceLabel}</a></p>`
                    : `<p style="margin:0;">Source : ${demarche.sourceLabel}</p>`;
            } else {
                footerEl.style.display = 'none';
            }
        }
    }

    window.shareStep4 = async function() {
        const demarche = DEMARCHES.find(d => d.id === selectedDemarcheId);
        const url = currentShareUrl || window.location.href;
        const title = demarche ? `Dossier ${demarche.title}` : 'Récapitulatif DossierClair';
        const labelEl = document.getElementById('btn-share-step4-label');

        if (navigator.share) {
            try {
                await navigator.share({ title, url });
                return;
            } catch {}
        }

        try {
            await navigator.clipboard.writeText(url);
            if (labelEl) {
                labelEl.textContent = 'Lien copié !';
                setTimeout(() => { labelEl.textContent = 'Partager'; }, 2200);
            }
        } catch {
            window.prompt('Copiez le lien de partage :', url);
        }
    };

    let saveInFlightPromise = Promise.resolve();

    window.goToRecap = function() {
        const demarche = DEMARCHES.find(d => d.id === selectedDemarcheId);
        if (!demarche) return;

        // 1. Affichage instantané (0ms) de l'étape 4
        goToStep(4);

        // 2. Sauvegarde / dédoublonnage asynchrone en arrière-plan (sérialisée pour éviter tout doublon)
        const pieces = getRequiredPieces(demarche, answers);
        const checkedPieceIds = [];
        const checkedControleIds = [];

        pieces.forEach(p => {
            if (checked.has(p.id)) {
                checkedPieceIds.push(parseInt(p.id, 10));
                const cIds = p.controleIds || [];
                cIds.forEach((cid, idx) => {
                    if (checked.has(checkKey(p.id, idx))) {
                        checkedControleIds.push(parseInt(cid, 10));
                    }
                });
            }
        });

        const noticeEl = document.getElementById('recap4-save-notice');
        if (noticeEl) noticeEl.style.display = 'none';

        const snapshotAnswers = { ...answers };
        const demarcheIdInt = parseInt(demarche.id, 10);

        saveInFlightPromise = saveInFlightPromise
            .catch(() => {})
            .then(() => fetch('{{ route("verification.save") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    demarche_id: demarcheIdInt,
                    answers: snapshotAnswers,
                    checked_piece_ids: checkedPieceIds,
                    checked_controle_ids: checkedControleIds,
                    editing_token: editingToken
                })
            }))
            .then(resp => resp.ok ? resp.json() : Promise.reject())
            .then(data => {
                if (data.token) {
                    editingToken = data.token;
                    currentShareUrl = `${window.location.origin}/recapitulatif/${data.token}`;
                }
                if (noticeEl) {
                    const msg = data.status === 'duplicate'
                        ? 'Cette vérification est déjà enregistrée.'
                        : 'Vérification enregistrée.';
                    noticeEl.innerHTML = `${msg} <a href="{{ route('historique') }}" style="color: inherit; text-decoration: underline; text-underline-offset: 4px; margin-left: 4px;">Voir mes vérifications</a>`;
                    noticeEl.style.display = 'block';
                }
            })
            .catch(err => console.error('Erreur sauvegarde:', err));
    };

    window.pickDemarche = function(demarcheId) {
        selectedDemarcheId = String(demarcheId);
        answers = {};
        checked = new Set();
        const qc = document.getElementById('questions-container');
        const pl = document.getElementById('pieces-required-list');
        if (qc) qc.innerHTML = '';
        if (pl) pl.innerHTML = '';
        goToStep(2);
    };

    // ──────────────────────────────────────────
    // RENDU DE L'ÉTAPE 2 (Situation)
    // ──────────────────────────────────────────
    function renderSituationStep(demarche) {
        const questionsContainer = document.getElementById('questions-container');
        const piecesRequiredList = document.getElementById('pieces-required-list');
        const piecesCountBadge = document.getElementById('pieces-count-badge');
        const btnNext = document.getElementById('btn-next-pieces');
        const hintEl = document.getElementById('situation-hint');

        if (!questionsContainer || !piecesRequiredList) return;

        const questions = visibleQuestions(demarche, answers);
        const pieces = getRequiredPieces(demarche, answers);
        const ready = isSituationComplete(demarche, answers);

        // 1. Rendu incrémental des questions (aucun clignotement / rafraîchissement visuel)
        const existingCards = new Map();
        questionsContainer.querySelectorAll('fieldset[data-qid]').forEach(el => {
            existingCards.set(el.dataset.qid, el);
        });

        const visibleQIds = new Set(questions.map(q => q.id));
        existingCards.forEach((el, qid) => {
            if (!visibleQIds.has(qid)) el.remove();
        });

        questions.forEach((q, idx) => {
            let card = questionsContainer.querySelector(`fieldset[data-qid="${CSS.escape(q.id)}"]`);
            if (!card) {
                card = document.createElement('fieldset');
                card.className = 'situation-card-fieldset';
                card.dataset.qid = q.id;
                card.innerHTML = `
                    <legend class="visually-hidden">${q.label}</legend>
                    <p class="question-num-label text-sm text-muted-foreground mb-0" style="font-size: 13px; color: var(--muted-foreground);">Question ${idx + 1}</p>
                    <p class="mt-1 text-lg font-medium leading-snug text-foreground mb-0" style="font-size: 18px; line-height: 1.35; margin-top: 0.25rem;">${q.label}</p>
                    ${q.help ? `<p class="mt-1 text-sm text-muted-foreground mb-0" style="margin-top: 0.25rem; font-size: 14px; color: var(--muted-foreground);">${q.help}</p>` : ''}
                `;

                const optGrid = document.createElement('div');
                optGrid.className = 'situation-options-wrapper';
                optGrid.setAttribute('role', 'radiogroup');
                optGrid.setAttribute('aria-label', q.label);

                q.options.forEach(opt => {
                    const btn = document.createElement('button');
                    btn.type = 'button';
                    btn.role = 'radio';
                    btn.dataset.value = opt.value;
                    btn.className = 'situation-radio-option';
                    btn.textContent = opt.label;
                    btn.onclick = () => {
                        answers[q.id] = opt.value;
                        answers = cleanAnswers(demarche, answers);
                        renderSituationStep(demarche);
                    };
                    optGrid.appendChild(btn);
                });

                card.appendChild(optGrid);
            }

            // Mettre à jour le numéro de question et l'état sélectionné en place
            const numLbl = card.querySelector('.question-num-label');
            if (numLbl) numLbl.textContent = `Question ${idx + 1}`;
            card.querySelectorAll('.situation-radio-option').forEach(btn => {
                const isSelected = answers[q.id] === btn.dataset.value;
                btn.setAttribute('aria-checked', isSelected ? 'true' : 'false');
                btn.classList.toggle('is-selected', isSelected);
            });

            // Maintenir l'ordre exact dans le DOM sans réinitialiser les éléments existants
            const currentAtIndex = questionsContainer.children[idx];
            if (currentAtIndex !== card) {
                questionsContainer.insertBefore(card, currentAtIndex || null);
            }
        });

        // 2. Rendu incrémental de la liste latérale "Pièces demandées"
        if (piecesCountBadge) piecesCountBadge.textContent = pieces.length;

        const existingPieces = new Map();
        piecesRequiredList.querySelectorAll('li[data-pid]').forEach(el => {
            existingPieces.set(el.dataset.pid, el);
        });
        const visiblePIds = new Set(pieces.map(p => p.id));
        existingPieces.forEach((el, pid) => {
            if (!visiblePIds.has(pid)) el.remove();
        });

        pieces.forEach((p, idx) => {
            let li = piecesRequiredList.querySelector(`li[data-pid="${CSS.escape(p.id)}"]`);
            if (!li) {
                li = document.createElement('li');
                li.className = 'situation-piece-card-item';
                li.dataset.pid = p.id;
                li.innerHTML = `
                    <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mt-0.5 size-4 shrink-0 text-muted-foreground" style="margin-top: 3px; flex-shrink: 0; color: var(--muted-foreground);">
                        <path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/>
                        <path d="M14 2v4a2 2 0 0 0 2 2h4"/>
                    </svg>
                    <span class="min-w-0 flex-1" style="min-width: 0; flex: 1;">
                        <span class="block text-sm font-medium text-foreground" style="display: block; font-size: 14px; font-weight: 500; line-height: 1.3;">${p.title}</span>
                        <span class="block text-xs text-muted-foreground" style="display: block; font-size: 12px; color: var(--muted-foreground); margin-top: 2px;">
                            ${p.category}${p.optional ? ' · facultatif' : ''}
                        </span>
                    </span>
                `;
            }
            const currentAtIndex = piecesRequiredList.children[idx];
            if (currentAtIndex !== li) {
                piecesRequiredList.insertBefore(li, currentAtIndex || null);
            }
        });

        // 3. Bouton continuer
        if (btnNext) {
            btnNext.disabled = !ready;
        }
        if (hintEl) {
            hintEl.style.display = ready ? 'none' : 'block';
        }
    }

    // ──────────────────────────────────────────
    // RENDU DE L'ÉTAPE 3 (Pièces et points de contrôle)
    // ──────────────────────────────────────────
    const STATUS_META = {
        manquante: {
            label: 'Manquante',
            chipClass: 'is-manquante',
            toneClass: 'text-danger-dc',
            iconSvg: `<svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0;"><path d="M10.1 2.182a10 10 0 0 1 3.8 0"/><path d="M13.9 21.818a10 10 0 0 1-3.8 0"/><path d="M17.609 3.721a10 10 0 0 1 2.67 2.67"/><path d="M2.182 13.9a10 10 0 0 1 0-3.8"/><path d="M20.279 17.609a10 10 0 0 1-2.67 2.67"/><path d="M21.818 10.1a10 10 0 0 1 0 3.8"/><path d="M3.721 6.391a10 10 0 0 1 2.67-2.67"/><path d="M6.391 20.279a10 10 0 0 1-2.67-2.67"/></svg>`
        },
        'a-verifier': {
            label: 'À vérifier',
            chipClass: 'is-a-verifier',
            toneClass: 'text-warning-dc',
            iconSvg: `<svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0;"><circle cx="12" cy="12" r="10"/><line x1="12" x2="12" y1="8" y2="12"/><line x1="12" x2="12.01" y1="16" y2="16"/></svg>`
        },
        conforme: {
            label: 'Conforme',
            chipClass: 'is-conforme',
            toneClass: 'text-success-dc',
            iconSvg: `<svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0;"><circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/></svg>`
        }
    };

    function createStatusChipHtml(status, extraClass) {
        const m = STATUS_META[status];
        return `<span class="status-chip ${m.chipClass} ${extraClass}">${m.iconSvg}<span>${m.label}</span></span>`;
    }

    function refreshPieceCard(article, piece, demarche) {
        const status = pieceStatus(piece, checked);
        const have = checked.has(piece.id);
        const checks = piece.checks || [];

        article.classList.toggle('is-conforme', status === 'conforme');

        // Mettre à jour les deux badges (desktop & mobile)
        const chipsContainerDesktop = article.querySelector('.piece-chip-slot-desktop');
        const chipsContainerMobile = article.querySelector('.piece-chip-slot-mobile');
        if (chipsContainerDesktop) chipsContainerDesktop.innerHTML = createStatusChipHtml(status, 'status-chip-desktop');
        if (chipsContainerMobile) chipsContainerMobile.innerHTML = createStatusChipHtml(status, 'status-chip-mobile');

        // Mettre à jour la boîte des contrôles
        let controlsBox = article.querySelector('.piece-controls-box');
        if (have && checks.length > 0) {
            if (!controlsBox) {
                controlsBox = document.createElement('div');
                controlsBox.className = 'piece-controls-box';
                const heading = document.createElement('p');
                heading.className = 'piece-controls-heading';
                heading.textContent = 'Contrôlez la pièce';
                const ul = document.createElement('ul');
                ul.className = 'piece-controls-list';

                checks.forEach((cText, i) => {
                    const key = checkKey(piece.id, i);
                    const id = `check-${key}`;
                    const li = document.createElement('li');
                    li.className = 'piece-control-item';

                    const cb = document.createElement('input');
                    cb.type = 'checkbox';
                    cb.id = id;
                    cb.className = 'piece-control-checkbox';
                    cb.checked = checked.has(key);
                    cb.addEventListener('change', (e) => {
                        if (e.target.checked) {
                            checked.add(key);
                        } else {
                            checked.delete(key);
                        }
                        refreshPieceCard(article, piece, demarche);
                        updateChecklistSummary(demarche);
                    });

                    const lbl = document.createElement('label');
                    lbl.htmlFor = id;
                    lbl.className = 'piece-control-label';
                    lbl.textContent = cText;

                    li.appendChild(cb);
                    li.appendChild(lbl);
                    ul.appendChild(li);
                });

                controlsBox.appendChild(heading);
                controlsBox.appendChild(ul);
                article.appendChild(controlsBox);
            } else {
                checks.forEach((_, i) => {
                    const key = checkKey(piece.id, i);
                    const cb = controlsBox.querySelector(`#check-${CSS.escape(key)}`);
                    if (cb) cb.checked = checked.has(key);
                });
            }
        } else if (controlsBox) {
            controlsBox.remove();
        }
    }

    function buildPieceCard(piece, demarche) {
        const status = pieceStatus(piece, checked);
        const have = checked.has(piece.id);
        const inputId = `piece-${piece.id}`;

        const article = document.createElement('article');
        article.className = `piece-card ${status === 'conforme' ? 'is-conforme' : ''}`;

        const header = document.createElement('div');
        header.className = 'piece-card-header';

        const cb = document.createElement('input');
        cb.type = 'checkbox';
        cb.id = inputId;
        cb.className = 'piece-checkbox-main';
        cb.checked = have;
        cb.setAttribute('aria-label', `J'ai la pièce : ${piece.title}`);
        cb.addEventListener('change', (e) => {
            const isChecked = e.target.checked;
            if (isChecked) {
                checked.add(piece.id);
            } else {
                checked.delete(piece.id);
                // Décocher une pièce décoche tous ses contrôles
                (piece.checks || []).forEach((_, i) => {
                    checked.delete(checkKey(piece.id, i));
                });
            }
            refreshPieceCard(article, piece, demarche);
            updateChecklistSummary(demarche);
        });

        const label = document.createElement('label');
        label.htmlFor = inputId;
        label.className = 'piece-card-label';
        label.innerHTML = `
            <span class="piece-card-title">${piece.title}</span>
            ${piece.description ? `<span class="piece-card-desc">${piece.description}</span>` : ''}
        `;

        const desktopSlot = document.createElement('span');
        desktopSlot.className = 'piece-chip-slot-desktop';
        desktopSlot.innerHTML = createStatusChipHtml(status, 'status-chip-desktop');

        header.appendChild(cb);
        header.appendChild(label);
        header.appendChild(desktopSlot);

        const mobileSlot = document.createElement('div');
        mobileSlot.className = 'piece-chip-slot-mobile';
        mobileSlot.innerHTML = createStatusChipHtml(status, 'status-chip-mobile');

        article.appendChild(header);
        article.appendChild(mobileSlot);

        if (have) {
            refreshPieceCard(article, piece, demarche);
        }

        return article;
    }

    function renderChecklistStep(demarche) {
        const container = document.getElementById('checklist-groups-container');
        if (!container) return;

        const pieces = getRequiredPieces(demarche, answers);
        const groups = new Map();
        for (const p of pieces.filter(x => !x.optional)) {
            if (!groups.has(p.category)) groups.set(p.category, []);
            groups.get(p.category).push(p);
        }
        const optional = pieces.filter(p => p.optional);

        container.innerHTML = '';

        for (const [cat, list] of groups.entries()) {
            const sec = document.createElement('section');
            const h3 = document.createElement('h3');
            h3.className = 'checklist-cat-title';
            h3.textContent = cat;
            const div = document.createElement('div');
            div.className = 'checklist-cat-list';
            list.forEach(p => div.appendChild(buildPieceCard(p, demarche)));
            sec.appendChild(h3);
            sec.appendChild(div);
            container.appendChild(sec);
        }

        if (optional.length > 0) {
            const sec = document.createElement('section');
            const h3 = document.createElement('h3');
            h3.className = 'checklist-cat-title';
            h3.textContent = 'Facultatif, selon le guichet';
            const div = document.createElement('div');
            div.className = 'checklist-cat-list';
            optional.forEach(p => div.appendChild(buildPieceCard(p, demarche)));
            sec.appendChild(h3);
            sec.appendChild(div);
            container.appendChild(sec);
        }

        updateChecklistSummary(demarche);
    }

    function updateChecklistSummary(demarche) {
        const pieces = getRequiredPieces(demarche, answers);
        const c = computeCompleteness(pieces, checked);

        // Anneau Desktop (r = 51.5 => circonférence = 323.584)
        const desktopArc = document.getElementById('desktop-progress-arc');
        const desktopPct = document.getElementById('desktop-progress-percent');
        if (desktopArc) {
            const circLg = 2 * Math.PI * 51.5;
            desktopArc.style.strokeDashoffset = circLg - (circLg * c.percent) / 100;
            desktopArc.style.stroke = c.percent === 100 ? 'var(--success)' : 'var(--foreground)';
        }
        if (desktopPct) desktopPct.textContent = `${c.percent}%`;

        // Anneau Mobile (r = 19.5 => circonférence = 122.522)
        const mobileArc = document.getElementById('mobile-progress-arc');
        const mobilePct = document.getElementById('mobile-progress-percent');
        if (mobileArc) {
            const circSm = 2 * Math.PI * 19.5;
            mobileArc.style.strokeDashoffset = circSm - (circSm * c.percent) / 100;
            mobileArc.style.stroke = c.percent === 100 ? 'var(--success)' : 'var(--foreground)';
        }
        if (mobilePct) mobilePct.textContent = `${c.percent}%`;

        // Titres & compteurs
        const dTitle = document.getElementById('desktop-verdict-title');
        const dSub = document.getElementById('desktop-verdict-sub');
        const mTitle = document.getElementById('mobile-verdict-title');
        const mSub = document.getElementById('mobile-verdict-sub');

        const verdictText = c.complete ? 'Dossier complet' : 'Dossier incomplet';
        if (dTitle) dTitle.textContent = verdictText;
        if (dSub) dSub.textContent = `${c.conformes} sur ${c.total} pièces conformes`;
        if (mTitle) mTitle.textContent = verdictText;
        if (mSub) mSub.textContent = `${c.conformes}/${c.total} conformes`;

        const sConf = document.getElementById('stat-conforme');
        const sAver = document.getElementById('stat-averifier');
        const sManq = document.getElementById('stat-manquante');
        if (sConf) sConf.textContent = c.conformes;
        if (sAver) sAver.textContent = c.aVerifier.length;
        if (sManq) sManq.textContent = c.manquantes.length;

        // Panneau "Reste à faire" vs bannière complète
        const completeBanner = document.getElementById('checklist-complete-banner');
        const todoBox = document.getElementById('checklist-todo-box');
        const todoList = document.getElementById('checklist-todo-list');

        if (c.complete) {
            if (completeBanner) completeBanner.style.display = 'flex';
            if (todoBox) todoBox.style.display = 'none';
        } else {
            if (completeBanner) completeBanner.style.display = 'none';
            if (todoBox) todoBox.style.display = 'block';
            if (todoList) {
                const todo = [
                    ...c.manquantes.map(p => ({ p, s: 'manquante' })),
                    ...c.aVerifier.map(p => ({ p, s: 'a-verifier' }))
                ];
                todoList.innerHTML = '';
                todo.slice(0, 5).forEach(({ p, s }) => {
                    const m = STATUS_META[s];
                    const li = document.createElement('li');
                    li.className = 'checklist-todo-item';
                    li.innerHTML = `<span class="${m.toneClass}" style="margin-top:2px;display:inline-flex;">${m.iconSvg}</span><span>${p.title}</span>`;
                    todoList.appendChild(li);
                });
                if (todo.length > 5) {
                    const liMore = document.createElement('li');
                    liMore.style.cssText = 'padding-left: 1.375rem; font-size: 13px; color: var(--muted-foreground);';
                    liMore.textContent = `et ${todo.length - 5} autres`;
                    todoList.appendChild(liMore);
                }
            }
        }
    }

    // Initialisation au chargement selon l'URL (?d=...&e=...&token=...)
    const params = new URLSearchParams(window.location.search);
    const initialDemarcheParam = params.get('d');
    const initialStep = parseInt(params.get('e'), 10) || 1;
    const matchedDemarche = initialDemarcheParam
        ? DEMARCHES.find(d => d.id === initialDemarcheParam || d.slug === initialDemarcheParam)
        : null;

    if (INITIAL_VERIF && DEMARCHES.some(d => d.id === INITIAL_VERIF.demarcheId)) {
        selectedDemarcheId = INITIAL_VERIF.demarcheId;
        editingToken = INITIAL_VERIF.token;
        currentShareUrl = `${window.location.origin}/recapitulatif/${INITIAL_VERIF.token}`;
        answers = { ...(INITIAL_VERIF.answers || {}) };
        const dem = DEMARCHES.find(d => d.id === selectedDemarcheId);
        const pieceSet = new Set(INITIAL_VERIF.checkedPieceIds || []);
        const controleSet = new Set(INITIAL_VERIF.checkedControleIds || []);
        if (dem) {
            dem.pieces.forEach(p => {
                if (pieceSet.has(p.id)) {
                    checked.add(p.id);
                    (p.controleIds || []).forEach((cid, idx) => {
                        if (controleSet.has(cid)) {
                            checked.add(checkKey(p.id, idx));
                        }
                    });
                }
            });
        }
        goToStep(initialStep >= 2 ? initialStep : 3);
    } else if (matchedDemarche) {
        selectedDemarcheId = matchedDemarche.id;
        goToStep(initialStep >= 2 ? initialStep : 2);
    } else {
        goToStep(1);
    }
})();
</script>
@endpush
@endsection
