@extends('layouts.admin')

@section('page_title', "Tester l'assistant")
@section('page_subtitle', 'Simulez le comportement de vos démarches, questions et pièces sans impacter les usagers')

@push('styles')
<style>
.btn-dc-outline {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    height: 36px;
    padding: 0 14px;
    border-radius: 8px;
    border: 1px solid var(--border);
    background: var(--card);
    color: var(--foreground);
    font-size: 13.5px;
    font-weight: 500;
    cursor: pointer;
    text-decoration: none;
    transition: background-color 0.15s ease, border-color 0.15s ease;
    white-space: nowrap;
}
.btn-dc-outline:hover {
    background: var(--muted);
    color: var(--foreground);
}

.btn-dc-ghost-sm {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    height: 32px;
    padding: 0 10px;
    border-radius: 8px;
    border: none;
    background: transparent;
    color: var(--muted-foreground);
    font-size: 13px;
    font-weight: 500;
    cursor: pointer;
    text-decoration: none;
    transition: background-color 0.15s ease, color 0.15s ease;
    white-space: nowrap;
}
.btn-dc-ghost-sm:hover {
    background: var(--muted);
    color: var(--foreground);
}

.btn-dc-ink {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    height: 36px;
    padding: 0 16px;
    border-radius: 9999px;
    border: none;
    background: var(--foreground);
    color: var(--primary-foreground);
    font-size: 13.5px;
    font-weight: 500;
    cursor: pointer;
    text-decoration: none;
    transition: opacity 0.15s ease;
}
.btn-dc-ink:hover {
    opacity: 0.88;
    color: var(--primary-foreground);
}

/* ── Sections card ── */
.dc-card-section {
    border-radius: 16px;
    border: 1px solid var(--border);
    background: var(--card);
    padding: 20px;
    box-shadow: var(--shadow-card);
}

/* ── Démarche pills ── */
.dc-dem-btn {
    border-radius: 12px;
    border: 1px solid var(--border);
    background: rgba(248, 243, 230, 0.5);
    padding: 8px 14px;
    text-align: left;
    font-size: 14px;
    cursor: pointer;
    transition: all 0.15s ease;
    color: var(--foreground);
}
.dc-dem-btn:hover {
    background: var(--muted);
}
.dc-dem-btn.active {
    border-color: var(--navy);
    background: var(--navy);
    color: var(--on-dark);
    box-shadow: var(--shadow-card);
}
.dc-dem-btn-title {
    display: block;
    font-weight: 500;
    font-size: 14px;
}
.dc-dem-btn-meta {
    display: block;
    font-size: 11px;
    margin-top: 2px;
    color: var(--muted-foreground);
}
.dc-dem-btn.active .dc-dem-btn-meta {
    color: var(--on-dark-muted);
}

/* ── 2-col layout ── */
.dc-tester-grid {
    display: grid;
    gap: 24px;
    align-items: start;
}
@media (min-width: 992px) {
    .dc-tester-grid {
        grid-template-columns: 1fr 340px;
    }
}

/* ── Option buttons ── */
.dc-opt-choice {
    border-radius: 8px;
    border: 1px solid var(--border);
    background: var(--card);
    padding: 6px 14px;
    font-size: 13.5px;
    font-weight: 500;
    color: var(--foreground);
    cursor: pointer;
    transition: background-color 0.12s ease, border-color 0.12s ease, transform 0.08s ease;
}
.dc-opt-choice:hover {
    background: var(--muted);
}
.dc-opt-choice.selected {
    border-color: var(--foreground);
    background: var(--foreground);
    color: var(--background);
}
.dc-opt-choice:active {
    transform: scale(0.98);
}

/* ── Status tones ── */
.tone-success { color: oklch(0.58 0.14 152); }
.tone-warning { color: oklch(0.68 0.15 65); }
.tone-danger  { color: oklch(0.6 0.19 27); }

.chip-status-conforme {
    border-radius: 9999px;
    border: 1px solid oklch(0.58 0.14 152 / 0.3);
    background: oklch(0.95 0.05 152);
    color: oklch(0.58 0.14 152);
    padding: 2px 10px;
    font-size: 12px;
    font-weight: 500;
    display: inline-flex;
    align-items: center;
    gap: 5px;
    flex-shrink: 0;
}
.chip-status-averifier {
    border-radius: 9999px;
    border: 1px solid oklch(0.68 0.15 65 / 0.3);
    background: oklch(0.96 0.05 80);
    color: oklch(0.68 0.15 65);
    padding: 2px 10px;
    font-size: 12px;
    font-weight: 500;
    display: inline-flex;
    align-items: center;
    gap: 5px;
    flex-shrink: 0;
}
.chip-status-manquante {
    border-radius: 9999px;
    border: 1px solid oklch(0.6 0.19 27 / 0.25);
    background: oklch(0.96 0.03 27);
    color: oklch(0.6 0.19 27);
    padding: 2px 10px;
    font-size: 12px;
    font-weight: 500;
    display: inline-flex;
    align-items: center;
    gap: 5px;
    flex-shrink: 0;
}

/* ── Sticky sidebar ── */
.dc-tester-sidebar {
    border-radius: 16px;
    border: 1px solid var(--border);
    background: var(--card);
    padding: 20px;
    box-shadow: var(--shadow-card);
}
@media (min-width: 992px) {
    .dc-tester-sidebar {
        position: sticky;
        top: 24px;
    }
}
</style>
@endpush

@section('content')

@if($demarches->isEmpty())
    <div class="dc-card-section text-center" style="padding:32px;">
        <p style="font-size:14px;color:var(--muted-foreground);margin:0;">
            Aucune démarche disponible à tester. Créez d'abord une démarche dans le référentiel.
        </p>
        <a href="{{ route('admin.demarches') }}" class="btn-dc-ink mt-3">
            Aller aux démarches
        </a>
    </div>
@else

<div style="display:flex;flex-direction:column;gap:24px;" id="tester-root">

    <section class="dc-card-section">
        <p class="text-uppercase fw-semibold mb-0" style="font-size:12px;letter-spacing:.06em;color:var(--muted-foreground);">
            1. Choisir une démarche à tester
        </p>
        <div class="d-flex flex-wrap gap-2 mt-3" id="demarches-buttons-container">
            @foreach($demarches as $d)
                <button type="button"
                        class="dc-dem-btn {{ $d->id === $demarche->id ? 'active' : '' }}"
                        data-id="{{ $d->id }}"
                        onclick="switchDemarche('{{ $d->id }}')">
                    <span class="dc-dem-btn-title">{{ $d->titre }}</span>
                    <span class="dc-dem-btn-meta">
                        {{ $d->questions->count() }} question{{ $d->questions->count() > 1 ? 's' : '' }} · {{ $d->pieces->count() }} pièce{{ $d->pieces->count() > 1 ? 's' : '' }}
                    </span>
                </button>
            @endforeach
        </div>
    </section>

    <div class="dc-tester-grid">

        {{-- Colonne gauche --}}
        <div style="display:flex;flex-direction:column;gap:24px;">

            <section class="dc-card-section">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                    <div>
                        <h2 class="font-display mb-0" style="font-size:20px;line-height:1.25;">2. Simuler les réponses de situation</h2>
                        <p class="mb-0 mt-1" style="font-size:12px;color:var(--muted-foreground);">
                            Vérifiez que les questions conditionnelles et les pièces s'adaptent comme prévu.
                        </p>
                    </div>
                    <a href="{{ route('admin.questions', ['demarche_id' => $demarche->id]) }}"
                       id="link-edit-questions"
                       class="btn-dc-ghost-sm">
                        <x-lucide name="sliders-horizontal" size="14" />
                        Éditer les questions
                    </a>
                </div>

                <div id="questions-list-container" class="mt-4" style="display:flex;flex-direction:column;gap:16px;">
                    {{-- Dynamiquement rendu instantanément en JS --}}
                </div>
            </section>

            <section class="dc-card-section">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                    <div>
                        <h2 class="font-display mb-0" style="font-size:20px;line-height:1.25;" id="pieces-header-title">
                            3. Pièces générées (0/0)
                        </h2>
                        <p class="mb-0 mt-1" style="font-size:12px;color:var(--muted-foreground);">
                            Cochez les pièces et leurs points de contrôle pour tester le calcul de complétude.
                        </p>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <button type="button" id="btn-check-all" class="btn-dc-outline" style="height:32px;font-size:12.5px;">
                            <x-lucide name="check-circle-2" size="14" />
                            Tout cocher
                        </button>
                        <a href="{{ route('admin.pieces', ['demarche_id' => $demarche->id]) }}"
                           id="link-edit-pieces"
                           class="btn-dc-ghost-sm">
                            <x-lucide name="sliders-horizontal" size="14" />
                            Éditer les pièces
                        </a>
                    </div>
                </div>

                {{-- Liste des pièces générées --}}
                <div id="pieces-list-container" class="mt-4" style="display:flex;flex-direction:column;gap:12px;">
                    {{-- Dynamiquement rendu instantanément en JS --}}
                </div>

                {{-- Pièces masquées --}}
                <div id="hidden-pieces-container" style="display:none;margin-top:20px;border-radius:12px;border:1px dashed var(--border);background:rgba(248,243,230,.4);padding:16px;">
                    <p class="d-flex align-items-center gap-2 text-uppercase fw-semibold mb-2" style="font-size:12px;letter-spacing:.06em;color:var(--muted-foreground);">
                        <x-lucide name="eye-off" size="14" />
                        <span id="hidden-pieces-count-title">Masquées par les règles actuelles (0)</span>
                    </p>
                    <ul id="hidden-pieces-list" class="d-flex flex-wrap gap-2 mb-0 ps-0 list-unstyled"></ul>
                </div>
            </section>

        </div>

        <aside class="dc-tester-sidebar">
            <p class="text-uppercase fw-semibold mb-0" style="font-size:12px;letter-spacing:.06em;color:var(--muted-foreground);">
                Résultat de la simulation
            </p>

            <div class="d-flex align-items-center gap-3 mt-4">
                <div class="position-relative flex-shrink-0" style="width:84px;height:84px;">
                    <svg width="84" height="84" viewBox="0 0 84 84" style="transform:rotate(-90deg);" aria-hidden="true">
                        <circle cx="42" cy="42" r="37.5" fill="none" stroke="var(--muted)" stroke-width="9"/>
                        <circle cx="42" cy="42" r="37.5"
                                fill="none"
                                stroke="var(--foreground)"
                                stroke-width="9"
                                stroke-linecap="round"
                                stroke-dasharray="235.62"
                                stroke-dashoffset="235.62"
                                id="progress-ring-circle"
                                style="transition:stroke-dashoffset .4s ease-out, stroke .4s ease-out;"/>
                    </svg>
                    <span class="position-absolute top-0 start-0 w-100 h-100 d-grid font-display"
                          style="place-items:center;font-size:20px;" id="ring-percent-text">0%</span>
                </div>
                <div>
                    <p class="font-display mb-0" style="font-size:20px;line-height:1.2;" id="ring-complete-title">
                        Dossier incomplet
                    </p>
                    <p class="mb-0 mt-1" style="font-size:12px;color:var(--muted-foreground);" id="ring-conformes-sub">
                        0 / 0 pièces obligatoires conformes
                    </p>
                </div>
            </div>

            <div class="row g-2 text-center mt-4">
                <div class="col-4">
                    <div style="border-radius:12px;background:var(--muted);padding:8px 4px;">
                        <p class="font-display mb-0 tone-success" style="font-size:20px;" id="metric-conforme">0</p>
                        <p class="mb-0 text-muted-foreground" style="font-size:11px;">Conforme</p>
                    </div>
                </div>
                <div class="col-4">
                    <div style="border-radius:12px;background:var(--muted);padding:8px 4px;">
                        <p class="font-display mb-0 tone-warning" style="font-size:20px;" id="metric-averifier">0</p>
                        <p class="mb-0 text-muted-foreground" style="font-size:11px;">À vérifier</p>
                    </div>
                </div>
                <div class="col-4">
                    <div style="border-radius:12px;background:var(--muted);padding:8px 4px;">
                        <p class="font-display mb-0 tone-danger" style="font-size:20px;" id="metric-manquante">0</p>
                        <p class="mb-0 text-muted-foreground" style="font-size:11px;">Manquante</p>
                    </div>
                </div>
            </div>

            <dl class="mt-4 mb-0 pt-3" style="font-size:12.5px;border-top:1px solid var(--border);display:flex;flex-direction:column;gap:9px;">
                <div class="d-flex justify-content-between align-items-center gap-2">
                    <dt class="fw-normal" style="color:var(--muted-foreground);">Situation complétée</dt>
                    <dd class="mb-0 fw-medium" id="detail-situation-complete" style="color:oklch(0.68 0.15 65);">Incomplète</dd>
                </div>
                <div class="d-flex justify-content-between align-items-center gap-2">
                    <dt class="fw-normal" style="color:var(--muted-foreground);">Questions affichées</dt>
                    <dd class="mb-0 fw-medium" style="font-variant-numeric:tabular-nums;" id="detail-questions-count">0 / 0</dd>
                </div>
                <div class="d-flex justify-content-between align-items-center gap-2">
                    <dt class="fw-normal" style="color:var(--muted-foreground);">Pièces déclenchées</dt>
                    <dd class="mb-0 fw-medium" style="font-variant-numeric:tabular-nums;" id="detail-pieces-count">0 / 0</dd>
                </div>
            </dl>

            {{-- Bouton "Réinitialiser le test" placé en bas du résultat de simulation --}}
            <button type="button" id="btn-reset-test" class="btn-dc-outline w-100 justify-content-center mt-4" style="height:38px;">
                <x-lucide name="rotate-ccw" size="14" />
                Réinitialiser le test
            </button>
        </aside>

    </div>

</div>
@endif

@endsection

@push('scripts')
<script>
(function () {
    'use strict';

    const DEMARCHES = {{ Illuminate\Support\Js::from($demarchesFullData) }};

    let selectedId = String('{{ $demarche->id ?? "" }}');
    let answers = {};
    let checkedPieceIds = new Set();
    let checkedControleIds = new Set();
    let lastResult = null;

    // SVG Icons
    const ICONS = {
        checkCircle2: `<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/></svg>`,
        circleAlert: `<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" x2="12" y1="8" y2="12"/><line x1="12" x2="12.01" y1="16" y2="16"/></svg>`,
        circleDashed: `<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.1 2.182a10 10 0 0 1 3.8 0"/><path d="M13.9 21.818a10 10 0 0 1-3.8 0"/><path d="M17.609 3.721a10 10 0 0 1 2.67 2.67"/><path d="M2.182 13.9a10 10 0 0 1 0-3.8"/><path d="M20.279 17.609a10 10 0 0 1-2.67 2.67"/><path d="M21.818 10.1a10 10 0 0 1 0 3.8"/><path d="M3.721 6.391a10 10 0 0 1 2.67-2.67"/><path d="M6.391 20.279a10 10 0 0 1-2.67-2.67"/></svg>`
    };

    // Moteur de règles identique à l'assistant usager (0 ms, instantané)
    function matchesRules(item, currentAnswers) {
        const rules = item.rules;
        if (!rules || rules.length === 0) return true;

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
        return (demarche.questions || []).filter(q => matchesRules(q, currentAnswers));
    }

    function cleanAnswers(demarche, currentAnswers) {
        const cleaned = { ...currentAnswers };
        let changed = true;
        while (changed) {
            changed = false;
            const visible = visibleQuestions(demarche, cleaned);
            for (const k of Object.keys(cleaned)) {
                const q = visible.find(item => item.id === k);
                if (!q || !(q.options || []).some(o => String(o.valeur) === String(cleaned[k]))) {
                    delete cleaned[k];
                    changed = true;
                }
            }
        }
        return cleaned;
    }

    function isSituationComplete(demarche, currentAnswers) {
        const questions = visibleQuestions(demarche, currentAnswers);
        if (questions.length === 0) return true;
        return questions.every(q => Boolean(currentAnswers[q.id]));
    }

    function getRequiredPieces(demarche, currentAnswers) {
        return (demarche.pieces || []).filter(p => matchesRules(p, currentAnswers));
    }

    function pieceStatus(piece) {
        const pId = Number(piece.id);
        if (!checkedPieceIds.has(pId)) return 'manquante';
        const controles = piece.controles || [];
        const allChecked = controles.every(c => checkedControleIds.has(Number(c.id)));
        return allChecked ? 'conforme' : 'a-verifier';
    }

    function computeCompleteness(requiredPieces) {
        const mandatory = requiredPieces.filter(p => !p.facultative);
        let conformes = 0;
        let aVerifier = 0;
        let manquantes = 0;

        for (const p of mandatory) {
            const st = pieceStatus(p);
            if (st === 'conforme') conformes++;
            else if (st === 'a-verifier') aVerifier++;
            else manquantes++;
        }

        const total = mandatory.length;
        return {
            total,
            conformes,
            a_verifier: aVerifier,
            manquantes,
            percent: total === 0 ? 0 : Math.round((conformes / total) * 100),
            complete: total > 0 && conformes === total,
        };
    }

    function evaluateAndRender() {
        const demarche = DEMARCHES.find(d => d.id === selectedId) || DEMARCHES[0];
        if (!demarche) return;

        answers = cleanAnswers(demarche, answers);
        const visQuestions = visibleQuestions(demarche, answers);
        const reqPieces = getRequiredPieces(demarche, answers).map(p => ({
            ...p,
            status: pieceStatus(p),
        }));
        const reqIdSet = new Set(reqPieces.map(p => p.id));
        const hiddenPieces = (demarche.pieces || []).filter(p => !reqIdSet.has(p.id));
        const completeness = computeCompleteness(reqPieces);
        const situationComplete = isSituationComplete(demarche, answers);

        const data = {
            situation_complete: situationComplete,
            visible_questions: visQuestions,
            required_pieces: reqPieces,
            hidden_pieces: hiddenPieces,
            completeness,
        };
        lastResult = data;

        renderQuestions(visQuestions);
        renderPieces(demarche, reqPieces, hiddenPieces);
        renderSidebar(demarche, data);
    }

    // Gestion du changement de démarche
    window.switchDemarche = function(id) {
        selectedId = String(id);
        answers = {};
        checkedPieceIds = new Set();
        checkedControleIds = new Set();

        document.querySelectorAll('.dc-dem-btn').forEach(btn => {
            btn.classList.toggle('active', btn.dataset.id === selectedId);
        });

        const linkQ = document.getElementById('link-edit-questions');
        const linkP = document.getElementById('link-edit-pieces');
        if (linkQ) linkQ.href = '/admin/questions?demarche_id=' + id;
        if (linkP) linkP.href = '/admin/pieces?demarche_id=' + id;

        evaluateAndRender();
    };

    function renderQuestions(questions) {
        const container = document.getElementById('questions-list-container');
        if (!container) return;
        container.innerHTML = '';

        if (questions.length === 0) {
            container.innerHTML = `<p style="border-radius:12px;background:rgba(248,243,230,.6);padding:12px 16px;margin:0;font-size:14px;color:var(--muted-foreground);">Aucune question de situation configurée pour cette démarche.</p>`;
            return;
        }

        questions.forEach((q, idx) => {
            const qId = String(q.id);
            const card = document.createElement('div');
            card.style.cssText = 'border-radius:12px;border:1px solid var(--border);background:rgba(255,253,243,.6);padding:16px;';

            const header = document.createElement('div');
            header.className = 'd-flex flex-wrap align-items-center justify-content-between gap-2';

            const label = document.createElement('p');
            label.className = 'mb-0';
            label.style.cssText = 'font-size:14px;font-weight:500;';
            label.textContent = `${idx + 1}. ${q.libelle}`;
            header.appendChild(label);

            if (q.conditionnelle) {
                const badge = document.createElement('span');
                badge.style.cssText = 'border-radius:9999px;background:var(--muted);padding:2px 8px;font-size:11px;color:var(--muted-foreground);';
                badge.textContent = 'Conditionnelle';
                header.appendChild(badge);
            }
            card.appendChild(header);

            if (q.aide) {
                const aide = document.createElement('p');
                aide.className = 'mb-0 mt-1';
                aide.style.cssText = 'font-size:12px;color:var(--muted-foreground);';
                aide.textContent = q.aide;
                card.appendChild(aide);
            }

            const optRow = document.createElement('div');
            optRow.className = 'd-flex flex-wrap gap-2 mt-3';

            (q.options || []).forEach(opt => {
                const isSelected = answers[qId] === String(opt.valeur);
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'dc-opt-choice' + (isSelected ? ' selected' : '');
                btn.textContent = opt.libelle;
                btn.addEventListener('click', () => {
                    answers[qId] = String(opt.valeur);
                    evaluateAndRender();
                });
                optRow.appendChild(btn);
            });

            card.appendChild(optRow);
            container.appendChild(card);
        });
    }

    function renderPieces(meta, pieces, hiddenPieces) {
        const container = document.getElementById('pieces-list-container');
        const headerTitle = document.getElementById('pieces-header-title');
        const hiddenContainer = document.getElementById('hidden-pieces-container');
        const hiddenCountTitle = document.getElementById('hidden-pieces-count-title');
        const hiddenList = document.getElementById('hidden-pieces-list');
        if (!container) return;

        const totalPieces = meta ? meta.total_pieces : pieces.length;
        if (headerTitle) {
            headerTitle.textContent = `3. Pièces générées (${pieces.length}/${totalPieces})`;
        }

        container.innerHTML = '';

        if (pieces.length === 0) {
            container.innerHTML = `<p style="font-size:14px;color:var(--muted-foreground);margin:0;">Répondez aux questions ci-dessus pour afficher les pièces requises.</p>`;
        } else {
            pieces.forEach(p => {
                const pId = Number(p.id);
                const hasPiece = checkedPieceIds.has(pId);
                const status = p.status;

                const card = document.createElement('div');
                card.style.cssText = 'border-radius:12px;border:1px solid var(--border);background:rgba(255,253,243,.6);padding:16px;';

                const topRow = document.createElement('div');
                topRow.className = 'd-flex align-items-start justify-content-between gap-3';

                const leftLabel = document.createElement('label');
                leftLabel.className = 'd-flex align-items-start gap-3 flex-grow-1 mb-0';
                leftLabel.style.cursor = 'pointer';

                const chk = document.createElement('input');
                chk.type = 'checkbox';
                chk.className = 'form-check-input mt-1 flex-shrink-0';
                chk.checked = hasPiece;
                chk.addEventListener('change', (e) => {
                    if (e.target.checked) {
                        checkedPieceIds.add(pId);
                    } else {
                        checkedPieceIds.delete(pId);
                        (p.controles || []).forEach(c => checkedControleIds.delete(Number(c.id)));
                    }
                    evaluateAndRender();
                });
                leftLabel.appendChild(chk);

                const info = document.createElement('div');
                const title = document.createElement('p');
                title.className = 'mb-0';
                title.style.cssText = 'font-size:14px;font-weight:500;line-height:1.35;';
                title.textContent = p.titre;
                info.appendChild(title);

                const metaEl = document.createElement('p');
                metaEl.className = 'mb-0 mt-1';
                metaEl.style.cssText = 'font-size:12px;color:var(--muted-foreground);';
                const metaParts = [];
                if (p.categorie) metaParts.push(p.categorie);
                if (p.facultative) metaParts.push('Facultatif');
                if (p.has_condition) metaParts.push('Conditionnelle');
                metaEl.textContent = metaParts.join(' · ');
                info.appendChild(metaEl);

                leftLabel.appendChild(info);
                topRow.appendChild(leftLabel);

                const statusSpan = document.createElement('span');
                if (status === 'conforme') {
                    statusSpan.className = 'chip-status-conforme';
                    statusSpan.innerHTML = `${ICONS.checkCircle2} Conforme`;
                } else if (status === 'a-verifier') {
                    statusSpan.className = 'chip-status-averifier';
                    statusSpan.innerHTML = `${ICONS.circleAlert} À vérifier`;
                } else {
                    statusSpan.className = 'chip-status-manquante';
                    statusSpan.innerHTML = `${ICONS.circleDashed} Manquante`;
                }
                topRow.appendChild(statusSpan);
                card.appendChild(topRow);

                if (p.controles && p.controles.length > 0) {
                    const checksDiv = document.createElement('div');
                    checksDiv.style.cssText = 'margin-top:12px;border-top:1px solid var(--border);padding-top:10px;padding-left:28px;display:flex;flex-direction:column;gap:6px;';

                    p.controles.forEach(c => {
                        const cId = Number(c.id);
                        const isCtrlChecked = checkedControleIds.has(cId);

                        const ctrlLabel = document.createElement('label');
                        ctrlLabel.className = 'd-flex align-items-center gap-2 mb-0';
                        ctrlLabel.style.cssText = 'font-size:12px;cursor:pointer;color:rgba(23,19,14,.85);';

                        const ctrlChk = document.createElement('input');
                        ctrlChk.type = 'checkbox';
                        ctrlChk.className = 'form-check-input m-0 flex-shrink-0';
                        ctrlChk.checked = isCtrlChecked;
                        ctrlChk.addEventListener('change', (e) => {
                            if (e.target.checked) {
                                checkedPieceIds.add(pId);
                                checkedControleIds.add(cId);
                            } else {
                                checkedControleIds.delete(cId);
                            }
                            evaluateAndRender();
                        });

                        ctrlLabel.appendChild(ctrlChk);
                        const span = document.createElement('span');
                        span.textContent = c.libelle;
                        ctrlLabel.appendChild(span);
                        checksDiv.appendChild(ctrlLabel);
                    });

                    card.appendChild(checksDiv);
                }

                container.appendChild(card);
            });
        }

        if (hiddenPieces && hiddenPieces.length > 0) {
            if (hiddenCountTitle) hiddenCountTitle.textContent = `Masquées par les règles actuelles (${hiddenPieces.length})`;
            if (hiddenList) {
                hiddenList.innerHTML = '';
                hiddenPieces.forEach(hp => {
                    const li = document.createElement('li');
                    li.style.cssText = 'border-radius:8px;background:var(--card);padding:4px 10px;font-size:12px;color:var(--muted-foreground);border:1px solid var(--border);';
                    li.textContent = hp.titre;
                    hiddenList.appendChild(li);
                });
            }
            if (hiddenContainer) hiddenContainer.style.display = 'block';
        } else {
            if (hiddenContainer) hiddenContainer.style.display = 'none';
        }
    }

    function renderSidebar(meta, data) {
        const completeness = data.completeness || { total: 0, conformes: 0, a_verifier: 0, manquantes: 0, percent: 0, complete: false };
        const percent = completeness.percent;

        const circle = document.getElementById('progress-ring-circle');
        const text = document.getElementById('ring-percent-text');
        const title = document.getElementById('ring-complete-title');
        const sub = document.getElementById('ring-conformes-sub');

        if (circle) {
            const r = 37.5;
            const c = 2 * Math.PI * r;
            const offset = c - (c * percent) / 100;
            circle.style.strokeDashoffset = offset;
            circle.style.stroke = percent === 100 ? 'oklch(0.58 0.14 152)' : 'var(--foreground)';
        }
        if (text) text.textContent = `${percent}%`;
        if (title) title.textContent = completeness.complete ? 'Dossier complet' : 'Dossier incomplet';
        if (sub) sub.textContent = `${completeness.conformes} / ${completeness.total} pièces obligatoires conformes`;

        const mConforme = document.getElementById('metric-conforme');
        const mAverifier = document.getElementById('metric-averifier');
        const mManquante = document.getElementById('metric-manquante');
        if (mConforme) mConforme.textContent = completeness.conformes;
        if (mAverifier) mAverifier.textContent = completeness.a_verifier;
        if (mManquante) mManquante.textContent = completeness.manquantes;

        const detSit = document.getElementById('detail-situation-complete');
        const detQ = document.getElementById('detail-questions-count');
        const detP = document.getElementById('detail-pieces-count');

        if (detSit) {
            detSit.textContent = data.situation_complete ? 'Oui' : 'Incomplète';
            detSit.style.color = data.situation_complete ? 'oklch(0.58 0.14 152)' : 'oklch(0.68 0.15 65)';
        }
        const visCount = (data.visible_questions || []).length;
        const reqCount = (data.required_pieces || []).length;
        const totQ = meta ? meta.total_questions : visCount;
        const totP = meta ? meta.total_pieces : reqCount;
        if (detQ) detQ.textContent = `${visCount} / ${totQ}`;
        if (detP) detP.textContent = `${reqCount} / ${totP}`;
    }

    const btnCheckAll = document.getElementById('btn-check-all');
    if (btnCheckAll) {
        btnCheckAll.addEventListener('click', () => {
            const pieces = lastResult?.required_pieces || [];
            for (const p of pieces) {
                checkedPieceIds.add(Number(p.id));
                (p.controles || []).forEach(c => checkedControleIds.add(Number(c.id)));
            }
            evaluateAndRender();
        });
    }

    const btnReset = document.getElementById('btn-reset-test');
    if (btnReset) {
        btnReset.addEventListener('click', () => {
            answers = {};
            checkedPieceIds = new Set();
            checkedControleIds = new Set();
            evaluateAndRender();
        });
    }

    // Premier rendu via le moteur PHP officiel
    evaluateAndRender();
})();
</script>
@endpush
