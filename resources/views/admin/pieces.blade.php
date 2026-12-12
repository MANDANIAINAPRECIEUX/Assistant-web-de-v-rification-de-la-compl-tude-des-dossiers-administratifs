@extends('layouts.admin')

@section('page_title', 'Pièces & contrôles')
@section('page_subtitle', 'Définissez les pièces justificatives et leurs points de contrôle')

@push('styles')
<style>
/* ── Buttons — calqués sur demarches.blade.php ── */
.btn-dc-soft {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    height: 38px;
    padding: 0 18px;
    border-radius: 9999px;
    border: 1px solid var(--border);
    background: var(--card);
    color: var(--foreground);
    font-size: 13.5px;
    font-weight: 500;
    cursor: pointer;
    text-decoration: none;
    transition: background-color 0.15s ease, border-color 0.15s ease;
}
.btn-dc-soft:hover {
    background: var(--muted);
    color: var(--foreground);
}

.btn-dc-ink {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    height: 38px;
    padding: 0 18px;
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

/* ── Icon buttons — identique à demarches.blade.php ── */
.btn-dc-ghost {
    display: grid;
    place-items: center;
    width: 36px;
    height: 36px;
    border-radius: 8px;
    border: none;
    background: transparent;
    color: var(--muted-foreground);
    cursor: pointer;
    padding: 0;
    transition: background-color 0.15s ease, color 0.15s ease;
    flex-shrink: 0;
}
.btn-dc-ghost:hover {
    background: var(--muted);
    color: var(--foreground);
}
.btn-dc-ghost.danger {
    color: var(--danger);
}
.btn-dc-ghost.danger:hover {
    background: var(--danger-soft);
    color: var(--danger);
}

/* ── Recherche ── */
.dc-search-wrap {
    position: relative;
    width: 260px;
}
.dc-search-icon {
    position: absolute;
    left: 12px;
    top: 50%;
    transform: translateY(-50%);
    color: var(--muted-foreground);
    pointer-events: none;
}
.dc-search {
    width: 100%;
    height: 40px;
    border-radius: 10px;
    border: 1px solid var(--border);
    background: var(--card);
    padding: 0 12px 0 36px;
    font-size: 14px;
    color: var(--foreground);
    outline: none;
    transition: border-color 0.15s ease, box-shadow 0.15s ease;
}
.dc-search:focus {
    border-color: var(--foreground);
    box-shadow: 0 0 0 1px var(--foreground);
}

/* ── Sélecteur Démarche instantané avec FLÈCHE visible ── */
.dc-select-demarche {
    height: 40px;
    border-radius: 10px;
    border: 1px solid var(--border);
    background-color: var(--card);
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%235E5A53' stroke-width='2.2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 12px center;
    background-size: 16px 16px;
    padding: 0 38px 0 14px;
    font-size: 14px;
    font-weight: 500;
    color: var(--foreground);
    outline: none;
    cursor: pointer;
    appearance: none;
    -webkit-appearance: none;
    transition: border-color 0.15s ease, box-shadow 0.15s ease;
}
.dc-select-demarche:hover {
    border-color: var(--muted-foreground);
}
.dc-select-demarche:focus {
    border-color: var(--foreground);
    box-shadow: 0 0 0 1px var(--foreground);
}

/* ── Table card ── */
.dc-table-card {
    overflow: hidden;
    border-radius: 24px;
    border: 1px solid var(--border);
    background: var(--card);
    box-shadow: var(--shadow-card);
}
.dc-table {
    margin: 0;
    border-collapse: collapse;
    width: 100%;
    text-align: left;
    font-size: 14px;
}
.dc-table thead tr {
    border-bottom: 1px solid var(--border);
    background: rgba(248, 243, 230, .4);
    font-size: 11.5px;
    text-transform: uppercase;
    letter-spacing: .06em;
    color: var(--muted-foreground);
    font-weight: 600;
}
.dc-table tbody tr {
    border-bottom: 1px solid var(--border);
    transition: background .12s;
}
.dc-table tbody tr:last-child {
    border-bottom: none;
}
.dc-table tbody tr:hover {
    background: rgba(248, 243, 230, .25);
}

/* ── Badges ── */
.chip-cat {
    border-radius: 9999px;
    background: var(--muted);
    padding: 4px 11px;
    font-size: 12.5px;
    font-weight: 500;
    color: var(--foreground);
    display: inline-block;
}
.chip-facultative {
    border-radius: 9999px;
    border: 1px solid var(--border);
    padding: 3px 11px;
    font-size: 12.5px;
    color: var(--muted-foreground);
    display: inline-block;
}
.chip-obligatoire {
    border-radius: 9999px;
    border: 1px solid rgba(39, 174, 96, .3);
    background: rgba(39, 174, 96, .1);
    color: #1a7a3b;
    padding: 3px 11px;
    font-size: 12.5px;
    font-weight: 500;
    display: inline-block;
}
.chip-bubble {
    border-radius: 9999px;
    padding: 2px 9px;
    font-size: 11.5px;
    font-weight: 500;
    display: inline-flex;
    align-items: center;
    gap: 4px;
    background: var(--muted);
    color: var(--foreground);
    margin-top: 4px;
}

/* ══════════════════════════════════════════════════════
   Modal styling — PLUS GRAND, TRÈS LISIBLE, SANS DÉFILEMENT
   ══════════════════════════════════════════════════════ */
.modal-dialog {
    max-width: 560px;
    margin: 1.5rem auto;
}
.modal-content {
    border-radius: 22px;
    border: 1px solid var(--border);
    box-shadow: var(--shadow-panel);
    background: var(--card);
    overflow: hidden;
}
.modal-header {
    border-bottom: 1px solid var(--border);
    padding: 18px 24px 14px;
    flex-shrink: 0;
}
.modal-title.font-display {
    font-family: var(--font-display);
    font-size: 24px;
    font-weight: 360;
    font-optical-sizing: auto;
    font-variation-settings: "SOFT" 100, "WONK" 0;
    letter-spacing: -0.03em;
    margin: 0;
}
.modal-body {
    padding: 20px 24px;
    display: flex;
    flex-direction: column;
    gap: 14px;
}
.modal-footer {
    border-top: 1px solid var(--border);
    padding: 14px 24px;
    flex-shrink: 0;
}
.modal .form-label {
    font-size: 13.5px;
    font-weight: 500;
    color: var(--foreground);
    margin-bottom: 6px;
    display: block;
}
.modal .form-control,
.modal .form-select {
    height: 42px;
    padding: 8px 14px;
    border-radius: 10px;
    border: 1px solid var(--border);
    background: var(--background);
    font-size: 14px;
    color: var(--foreground);
    transition: border-color 0.15s ease, box-shadow 0.15s ease;
}
.modal textarea.form-control {
    height: 68px;
    min-height: 68px;
    max-height: 72px;
    resize: none;
    font-size: 13.5px;
    line-height: 1.4;
}
.modal .form-control:focus,
.modal .form-select:focus {
    border-color: var(--foreground);
    box-shadow: 0 0 0 1px var(--foreground);
    outline: none;
    background: var(--background);
}

/* Switch row compact & confortable */
.dc-switch-compact {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    border-radius: 12px;
    border: 1px solid var(--border);
    background: var(--muted);
    padding: 10px 16px;
}
</style>
@endpush

@section('content')
    @if ($demarches->isEmpty())
        <div style="border-radius:24px;border:1px solid var(--border);background:var(--card);padding:32px;text-align:center;">
            <p style="font-size:14px;color:var(--muted-foreground);margin:0;">
                Créez d'abord une démarche pour gérer ses pièces.
            </p>
        </div>
    @else
        {{-- ── Top bar : Sélecteur instantané avec flèche + Recherche + Bouton Ajouter ── --}}
        <div class="d-flex flex-wrap align-items-end justify-content-between gap-3 mb-4">
            <div class="d-flex flex-wrap align-items-end gap-3">

                {{-- Sélecteur de démarche (SWITCH INSTANTANÉ avec flèche de déroulement) --}}
                <div style="width:250px;">
                    <label class="d-block text-uppercase mb-1" style="font-size:11.5px;font-weight:600;letter-spacing:.06em;color:var(--muted-foreground);">
                        Démarche
                    </label>
                    <select id="demarche-select" class="form-select dc-select-demarche">
                        @foreach ($demarches as $d)
                            <option value="{{ $d->id }}" @selected($d->id == $selectedId)>{{ $d->titre }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Recherche dynamique instantanée --}}
                <div class="dc-search-wrap">
                    <span class="dc-search-icon">
                        <x-lucide name="search" size="15" />
                    </span>
                    <input id="dc-piece-search" type="text" placeholder="Rechercher une pièce…"
                           class="dc-search" autocomplete="off">
                </div>
            </div>

            {{-- Bouton Ajouter une pièce --}}
            <button type="button" class="btn-dc-ink" data-bs-toggle="modal" data-bs-target="#createPieceModal">
                <x-lucide name="plus" size="16" />
                Ajouter une pièce
            </button>
        </div>

        {{-- ── Table card ── --}}
        <div class="dc-table-card">
            <div style="overflow-x:auto;">
                <table class="dc-table align-middle" style="min-width:680px;">
                    <thead>
                        <tr>
                            <th style="padding:15px 20px;">Pièce</th>
                            <th style="padding:15px 16px;">Catégorie</th>
                            <th style="padding:15px 16px;">Points de contrôle</th>
                            <th style="padding:15px 16px;">Exigence</th>
                            <th style="padding:15px 20px;text-align:right;">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="dc-pieces-tbody">
                        @foreach ($allPieces as $p)
                            @php $firstRule = $p->regles->first(); @endphp
                            <tr class="dc-piece-row"
                                data-demarche-id="{{ $p->demarche_id }}"
                                data-title="{{ mb_strtolower($p->titre) }}"
                                data-cat="{{ mb_strtolower($p->categorie->nom ?? '') }}"
                                data-checks="{{ mb_strtolower($p->controles->pluck('libelle')->implode(' ')) }}"
                                style="{{ $p->demarche_id == $selectedId ? '' : 'display:none;' }}">

                                {{-- Pièce --}}
                                <td style="padding:15px 20px;">
                                    <p style="font-weight:500;font-size:14.5px;margin:0;">{{ $p->titre }}</p>
                                    @if ($p->description)
                                        <p style="font-size:12.5px;color:var(--muted-foreground);margin:3px 0 0;">{{ $p->description }}</p>
                                    @endif
                                    @if ($p->regles->isNotEmpty())
                                        <span class="chip-bubble">
                                            Conditionnelle
                                        </span>
                                    @endif
                                </td>

                                {{-- Catégorie --}}
                                <td style="padding:15px 16px;">
                                    <span class="chip-cat">{{ $p->categorie->nom ?? 'Autre' }}</span>
                                </td>

                                {{-- Points de contrôle --}}
                                <td style="padding:15px 16px;">
                                    <ul class="list-unstyled mb-0" style="font-size:12.5px;color:var(--muted-foreground);display:flex;flex-direction:column;gap:3px;">
                                        @foreach ($p->controles as $c)
                                            <li>• {{ $c->libelle }}</li>
                                        @endforeach
                                    </ul>
                                </td>

                                {{-- Exigence --}}
                                <td style="padding:15px 16px;">
                                    @if ($p->facultative)
                                        <span class="chip-facultative">Facultative</span>
                                    @else
                                        <span class="chip-obligatoire">Obligatoire</span>
                                    @endif
                                </td>

                                {{-- Actions : comme dans démarches (btn-dc-ghost + x-lucide) --}}
                                <td style="padding:15px 20px;text-align:right;">
                                    <div class="d-inline-flex align-items-center gap-1">
                                        {{-- Modifier (Pencil) --}}
                                        <button type="button" class="btn-dc-ghost"
                                                title="Modifier {{ $p->titre }}"
                                                data-id="{{ $p->id }}"
                                                data-demarche-id="{{ $p->demarche_id }}"
                                                data-titre="{{ $p->titre }}"
                                                data-categorie="{{ $p->categorie->nom ?? '' }}"
                                                data-description="{{ $p->description ?? '' }}"
                                                data-controles="{{ $p->controles->pluck('libelle')->implode("\n") }}"
                                                data-facultative="{{ $p->facultative ? '1' : '0' }}"
                                                data-rule-q="{{ $firstRule?->question_source_id ?? 'always' }}"
                                                data-rule-val="{{ $firstRule?->valeur ?? '' }}"
                                                onclick="openEditPiece(this)">
                                            <x-lucide name="pencil" size="15" />
                                        </button>
                                        {{-- Supprimer (Trash2) --}}
                                        <form method="POST" action="{{ route('admin.pieces.destroy', $p) }}"
                                              class="d-inline dc-delete-form"
                                              data-confirm-title="Supprimer « {{ $p->titre }} » ?">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-dc-ghost danger" title="Supprimer {{ $p->titre }}">
                                                <x-lucide name="trash-2" size="15" />
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach

                        {{-- Ligne vide pour démarche sans pièces --}}
                        <tr id="dc-empty-demarche-row" style="display:none;">
                            <td colspan="5" style="padding:32px 20px;text-align:center;font-size:14px;color:var(--muted-foreground);">
                                Aucune pièce trouvée pour cette démarche.
                            </td>
                        </tr>

                        {{-- Ligne aucun résultat pour la recherche --}}
                        <tr id="dc-no-results-row" style="display:none;">
                            <td colspan="5" style="padding:32px 20px;text-align:center;font-size:14px;color:var(--muted-foreground);">
                                Aucun résultat pour cette recherche.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <datalist id="dc-categories-list">
            @foreach ($categories as $cat)
                <option value="{{ $cat->nom }}"></option>
            @endforeach
        </datalist>

        {{-- ── MODAL ÉDITION UNIQUE (calibré grand, lisible, sans défilement) ── --}}
        <div class="modal fade" id="editPieceModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title font-display">Modifier la pièce</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                    </div>
                    <form id="editPieceForm" method="POST" action="">
                        @csrf
                        @method('PUT')
                        <div class="modal-body">
                            <div class="row g-3">
                                <div class="col-7">
                                    <label class="form-label" for="ep-titre">Titre *</label>
                                    <input id="ep-titre" type="text" name="titre" class="form-control" required>
                                </div>
                                <div class="col-5">
                                    <label class="form-label" for="ep-cat">Catégorie *</label>
                                    <input id="ep-cat" type="text" name="categorie_nom" list="dc-categories-list" class="form-control" required>
                                </div>
                            </div>
                            <div>
                                <label class="form-label" for="ep-desc">Précision (optionnel)</label>
                                <input id="ep-desc" type="text" name="description" class="form-control" placeholder="Ex. Délivré par votre fokontany">
                            </div>
                            <div>
                                <label class="form-label" for="ep-checks">Points de contrôle (un par ligne) *</label>
                                <textarea id="ep-checks" name="controles_text" class="form-control" required></textarea>
                            </div>
                            <div class="row g-3 dc-cond-group" id="edit-cond-group" data-initial-val="">
                                <div class="col-6">
                                    <label class="form-label">Condition d'affichage</label>
                                    <select id="edit-condition-q" name="condition_question_id" class="form-select dc-cond-q">
                                        <option value="always">Toujours demandée</option>
                                    </select>
                                </div>
                                <div class="col-6 dc-cond-val-wrap d-none">
                                    <label class="form-label">Réponse attendue</label>
                                    <select id="edit-condition-val" name="condition_valeur" class="form-select dc-cond-val"></select>
                                </div>
                            </div>
                            <div class="dc-switch-compact">
                                <div>
                                    <p style="font-size:13.5px;font-weight:500;margin:0;">Pièce facultative</p>
                                    <p style="font-size:11.5px;color:var(--muted-foreground);margin:0;">Ne bloque pas la complétude du dossier</p>
                                </div>
                                <div class="form-check form-switch mb-0">
                                    <input class="form-check-input" type="checkbox" role="switch"
                                           name="facultative" value="1" id="ep-facultative"
                                           style="width:38px;height:20px;cursor:pointer;">
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer d-flex justify-content-end gap-2">
                            <button type="button" class="btn-dc-soft" data-bs-dismiss="modal">Annuler</button>
                            <button type="submit" class="btn-dc-ink">Enregistrer</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- ── MODAL CRÉATION (calibré grand, lisible, sans défilement) ── --}}
        <div class="modal fade" id="createPieceModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title font-display">Nouvelle pièce</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                    </div>
                    <form method="POST" action="{{ route('admin.pieces.store') }}">
                        @csrf
                        <input type="hidden" id="create-demarche-id" name="demarche_id" value="{{ $selectedId }}">
                        <div class="modal-body">
                            <div class="row g-3">
                                <div class="col-7">
                                    <label class="form-label" for="cp-titre">Titre *</label>
                                    <input id="cp-titre" type="text" name="titre" class="form-control"
                                           required placeholder="Ex. Certificat de résidence">
                                </div>
                                <div class="col-5">
                                    <label class="form-label" for="cp-cat">Catégorie *</label>
                                    <input id="cp-cat" type="text" name="categorie_nom"
                                           list="dc-categories-list" class="form-control"
                                           required value="Identité" placeholder="Identité…">
                                </div>
                            </div>
                            <div>
                                <label class="form-label" for="cp-desc">Précision (optionnel)</label>
                                <input id="cp-desc" type="text" name="description" class="form-control"
                                       placeholder="Ex. Délivré par votre fokontany">
                            </div>
                            <div>
                                <label class="form-label" for="cp-checks">Points de contrôle (un par ligne) *</label>
                                <textarea id="cp-checks" name="controles_text" class="form-control"
                                          required>Document original ou copie certifiée
Lisible et à jour</textarea>
                            </div>
                            <div class="row g-3 dc-cond-group" id="create-cond-group" data-initial-val="">
                                <div class="col-6">
                                    <label class="form-label">Condition d'affichage</label>
                                    <select id="create-condition-q" name="condition_question_id" class="form-select dc-cond-q">
                                        <option value="always">Toujours demandée</option>
                                    </select>
                                </div>
                                <div class="col-6 dc-cond-val-wrap d-none">
                                    <label class="form-label">Réponse attendue</label>
                                    <select name="condition_valeur" class="form-select dc-cond-val"></select>
                                </div>
                            </div>
                            <div class="dc-switch-compact">
                                <div>
                                    <p style="font-size:13.5px;font-weight:500;margin:0;">Pièce facultative</p>
                                    <p style="font-size:11.5px;color:var(--muted-foreground);margin:0;">Ne bloque pas la complétude du dossier</p>
                                </div>
                                <div class="form-check form-switch mb-0">
                                    <input class="form-check-input" type="checkbox" role="switch"
                                           name="facultative" value="1" id="fac-new"
                                           style="width:38px;height:20px;cursor:pointer;">
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer d-flex justify-content-end gap-2">
                            <button type="button" class="btn-dc-soft" data-bs-dismiss="modal">Annuler</button>
                            <button type="submit" class="btn-dc-ink">Ajouter</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif
@endsection

@push('scripts')
@php
    $allDemarchesQuestions = $demarches->mapWithKeys(function ($d) {
        return [$d->id => $d->questions->map(function ($q) {
            return [
                'id' => $q->id,
                'libelle' => $q->libelle,
                'options' => $q->options->map(fn ($o) => ['valeur' => $o->valeur, 'libelle' => $o->libelle])->values()
            ];
        })->values()];
    });
@endphp
<script>
var ALL_DEMARCHES_QUESTIONS = {{ Illuminate\Support\Js::from($allDemarchesQuestions) }};

/* ── SWITCH DÉMARCHE INSTANTANÉ (comme le 7j/30j du Dashboard) ── */
(function () {
    const demarcheSelect = document.getElementById('demarche-select');
    const searchInput = document.getElementById('dc-piece-search');
    const tbody = document.getElementById('dc-pieces-tbody');
    const emptyRow = document.getElementById('dc-empty-demarche-row');
    const noResultsRow = document.getElementById('dc-no-results-row');
    const createDemarcheInput = document.getElementById('create-demarche-id');
    const createCondQSelect = document.getElementById('create-condition-q');
    if (!demarcheSelect || !tbody) return;

    const rows = Array.from(tbody.querySelectorAll('.dc-piece-row'));

    // Met à jour les options de questions dans le modal de création
    function updateCreateModalQuestions(demarcheId) {
        if (!createCondQSelect) return;
        createCondQSelect.innerHTML = '<option value="always">Toujours demandée</option>';
        const questions = ALL_DEMARCHES_QUESTIONS[demarcheId] || [];
        questions.forEach(q => {
            const opt = document.createElement('option');
            opt.value = q.id;
            opt.textContent = 'Si : ' + q.libelle;
            createCondQSelect.appendChild(opt);
        });
        const group = document.getElementById('create-cond-group');
        if (group) {
            const valWrap = group.querySelector('.dc-cond-val-wrap');
            const valSelect = group.querySelector('.dc-cond-val');
            if (valWrap) valWrap.classList.add('d-none');
            if (valSelect) valSelect.innerHTML = '';
        }
    }

    // Filtre instantané des pièces
    function render() {
        const activeId = demarcheSelect.value;
        const q = searchInput ? searchInput.value.trim().toLowerCase() : '';
        let demarcheRowsCount = 0;
        let visibleCount = 0;

        rows.forEach(row => {
            const belongs = row.dataset.demarcheId === activeId;
            if (belongs) {
                demarcheRowsCount++;
                const match = !q
                    || row.dataset.title.includes(q)
                    || row.dataset.cat.includes(q)
                    || row.dataset.checks.includes(q);
                row.style.display = match ? '' : 'none';
                if (match) visibleCount++;
            } else {
                row.style.display = 'none';
            }
        });

        if (emptyRow) {
            emptyRow.style.display = (demarcheRowsCount === 0) ? '' : 'none';
        }
        if (noResultsRow) {
            noResultsRow.style.display = (demarcheRowsCount > 0 && visibleCount === 0) ? '' : 'none';
        }
        if (createDemarcheInput) {
            createDemarcheInput.value = activeId;
        }
        updateCreateModalQuestions(activeId);
    }

    // Déclencheur au changement de démarche : 0ms, instantané !
    demarcheSelect.addEventListener('change', () => {
        render();
        const url = new URL(window.location);
        url.searchParams.set('demarche_id', demarcheSelect.value);
        window.history.replaceState({}, '', url);
    });

    if (searchInput) {
        searchInput.addEventListener('input', render);
    }

    render();
})();

/* ── MODAL ÉDITION UNIQUE : OUVERTURE DYNAMIQUE ── */
function openEditPiece(btn) {
    const id = btn.dataset.id;
    const demarcheId = btn.dataset.demarcheId;
    const titre = btn.dataset.titre;
    const categorie = btn.dataset.categorie;
    const description = btn.dataset.description;
    const controles = btn.dataset.controles;
    const facultative = btn.dataset.facultative === '1';
    const ruleQ = btn.dataset.ruleQ;
    const ruleVal = btn.dataset.ruleVal;

    const form = document.getElementById('editPieceForm');
    form.action = '/admin/pieces/' + id;

    document.getElementById('ep-titre').value = titre;
    document.getElementById('ep-cat').value = categorie;
    document.getElementById('ep-desc').value = description;
    document.getElementById('ep-checks').value = controles;
    document.getElementById('ep-facultative').checked = facultative;

    // Remplir les questions de la démarche correspondante
    const qSelect = document.getElementById('edit-condition-q');
    qSelect.innerHTML = '<option value="always">Toujours demandée</option>';
    const questions = ALL_DEMARCHES_QUESTIONS[demarcheId] || [];
    questions.forEach(q => {
        const opt = document.createElement('option');
        opt.value = q.id;
        opt.textContent = 'Si : ' + q.libelle;
        if (String(q.id) === String(ruleQ)) opt.selected = true;
        qSelect.appendChild(opt);
    });

    // Synchroniser la réponse conditionnelle
    const valWrap = document.querySelector('#edit-cond-group .dc-cond-val-wrap');
    const valSelect = document.getElementById('edit-condition-val');
    valSelect.innerHTML = '';

    if (ruleQ && ruleQ !== 'always') {
        valWrap.classList.remove('d-none');
        const foundQ = questions.find(q => String(q.id) === String(ruleQ));
        if (foundQ) {
            foundQ.options.forEach(opt => {
                const el = document.createElement('option');
                el.value = opt.valeur;
                el.textContent = opt.libelle;
                if (opt.valeur === ruleVal) el.selected = true;
                valSelect.appendChild(el);
            });
        }
    } else {
        valWrap.classList.add('d-none');
    }

    const modal = new bootstrap.Modal(document.getElementById('editPieceModal'));
    modal.show();
}

/* ── Synchronisation des réponses conditionnelles (Select condition_question_id) ── */
document.querySelectorAll('.dc-cond-group').forEach(group => {
    const qSelect   = group.querySelector('.dc-cond-q');
    const valWrap   = group.querySelector('.dc-cond-val-wrap');
    const valSelect = group.querySelector('.dc-cond-val');
    if (!qSelect) return;

    qSelect.addEventListener('change', () => {
        const qId = qSelect.value;
        if (qId === 'always') {
            if (valWrap) valWrap.classList.add('d-none');
            if (valSelect) valSelect.innerHTML = '';
            return;
        }

        let options = [];
        Object.values(ALL_DEMARCHES_QUESTIONS).forEach(questionsList => {
            const found = questionsList.find(q => String(q.id) === String(qId));
            if (found) options = found.options;
        });

        if (valWrap) valWrap.classList.remove('d-none');
        if (valSelect) {
            valSelect.innerHTML = '';
            options.forEach(opt => {
                const el = document.createElement('option');
                el.value = opt.valeur;
                el.textContent = opt.libelle;
                valSelect.appendChild(el);
            });
        }
    });
});

/* ── SweetAlert2 pour confirmation de suppression ── */
document.querySelectorAll('.dc-delete-form').forEach(form => {
    form.addEventListener('submit', e => {
        e.preventDefault();
        DcSwal.confirmDelete({
            title: form.dataset.confirmTitle || 'Supprimer cette pièce ?',
            text: 'Cette pièce et ses points de contrôle seront retirés de la démarche.'
        }).then(res => {
            if (res.isConfirmed) {
                if (window.pjaxSubmitForm) window.pjaxSubmitForm(form);
                else form.submit();
            }
        });
    });
});
</script>
@endpush
