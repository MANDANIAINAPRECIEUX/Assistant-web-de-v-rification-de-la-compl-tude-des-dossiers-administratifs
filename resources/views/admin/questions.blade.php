@extends('layouts.admin')

@section('page_title', 'Questions de situation')
@section('page_subtitle', 'Paramétrez les questions qui adaptent la liste de pièces')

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

/* ── Question cards — rounded-3xl border bg-card p-5 shadow-card ── */
.dc-question-card {
    border-radius: 24px;
    border: 1px solid var(--border);
    background: var(--card);
    padding: 22px;
    box-shadow: var(--shadow-card);
    transition: box-shadow 0.2s ease;
}
.dc-question-card:hover {
    box-shadow: 0 4px 14px rgba(0,0,0,.08);
}

/* Option badge: rounded-full border bg-muted/50 px-3 py-1 text-xs font-medium */
.dc-opt-badge {
    border-radius: 9999px;
    border: 1px solid var(--border);
    background: rgba(248, 243, 230, .5);
    padding: 5px 14px;
    font-size: 12.5px;
    font-weight: 500;
    display: inline-block;
    color: var(--foreground);
}

.chip-cond {
    border-radius: 9999px;
    padding: 3px 10px;
    font-size: 11.5px;
    font-weight: 500;
    display: inline-flex;
    align-items: center;
    gap: 5px;
    background: var(--muted);
    color: var(--foreground);
    margin-top: 8px;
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
    height: 84px;
    min-height: 84px;
    max-height: 90px;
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
</style>
@endpush

@section('content')
    @if ($demarches->isEmpty())
        <div style="border-radius:24px;border:1px solid var(--border);background:var(--card);padding:32px;text-align:center;">
            <p style="font-size:14px;color:var(--muted-foreground);margin:0;">
                Créez d'abord une démarche pour gérer ses questions.
            </p>
        </div>
    @else
        {{-- ── Top bar : Sélecteur instantané avec flèche + Bouton Nouvelle question ── --}}
        <div class="d-flex flex-wrap align-items-end justify-content-between gap-4 mb-4">
            <div style="width:260px;">
                <label class="d-block text-uppercase mb-1" style="font-size:11.5px;font-weight:600;letter-spacing:.06em;color:var(--muted-foreground);">
                    Démarche
                </label>
                <select id="demarche-select" class="form-select dc-select-demarche">
                    @foreach ($demarches as $d)
                        <option value="{{ $d->id }}" @selected($d->id == $selectedId)>{{ $d->titre }}</option>
                    @endforeach
                </select>
            </div>

            <button type="button" class="btn-dc-ink" data-bs-toggle="modal" data-bs-target="#createQuestionModal">
                <x-lucide name="plus" size="16" />
                Nouvelle question
            </button>
        </div>

        {{-- ── Questions list (space-y-3) ── --}}
        <div id="dc-questions-container" style="display:flex;flex-direction:column;gap:14px;">
            @foreach ($allQuestions as $index => $q)
                @php
                    $firstRule = $q->regles->first();
                    $ruleValLabel = null;
                    if ($firstRule && $firstRule->questionSource) {
                        $ruleValLabel = $firstRule->questionSource->options->firstWhere('valeur', $firstRule->valeur)?->libelle ?? $firstRule->valeur;
                    }
                @endphp
                <article class="dc-question-card"
                         data-demarche-id="{{ $q->demarche_id }}"
                         style="{{ $q->demarche_id == $selectedId ? '' : 'display:none;' }}">
                    <div class="d-flex flex-wrap align-items-start justify-content-between gap-3">
                        <div>
                            <p class="text-uppercase mb-1" style="font-size:12px;letter-spacing:.05em;color:var(--muted-foreground);font-weight:600;">
                                Question
                            </p>
                            <h3 class="font-display mt-1 mb-0" style="font-size:22px;line-height:1.35;">{{ $q->libelle }}</h3>
                            @if ($q->aide)
                                <p class="mt-1 mb-0" style="font-size:14px;color:var(--muted-foreground);">{{ $q->aide }}</p>
                            @endif
                            @if ($firstRule && $firstRule->questionSource)
                                <span class="chip-cond">
                                    Affichée si « {{ $firstRule->questionSource->libelle }} » {{ $firstRule->operateur === 'different' ? '≠' : '=' }} « {{ $ruleValLabel }} »
                                </span>
                            @endif
                        </div>

                        {{-- Actions : comme dans démarches (btn-dc-ghost + x-lucide) --}}
                        <div class="d-flex align-items-center gap-1">
                            {{-- Modifier (Pencil) --}}
                            <button type="button" class="btn-dc-ghost"
                                    title="Modifier {{ $q->libelle }}"
                                    data-id="{{ $q->id }}"
                                    data-demarche-id="{{ $q->demarche_id }}"
                                    data-libelle="{{ $q->libelle }}"
                                    data-aide="{{ $q->aide ?? '' }}"
                                    data-options="{{ $q->options->pluck('libelle')->implode("\n") }}"
                                    data-rule-q="{{ $firstRule?->question_source_id ?? 'always' }}"
                                    data-rule-val="{{ $firstRule?->valeur ?? '' }}"
                                    onclick="openEditQuestion(this)">
                                <x-lucide name="pencil" size="15" />
                            </button>
                            {{-- Supprimer (Trash2) --}}
                            <form method="POST" action="{{ route('admin.questions.destroy', $q) }}"
                                  class="d-inline dc-delete-form"
                                  data-confirm-title="Supprimer cette question ?">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-dc-ghost danger" title="Supprimer {{ $q->libelle }}">
                                    <x-lucide name="trash-2" size="15" />
                                </button>
                            </form>
                        </div>
                    </div>

                    {{-- Options list badges --}}
                    @if ($q->options->isNotEmpty())
                        <div class="d-flex flex-wrap gap-2 mt-4">
                            @foreach ($q->options as $opt)
                                <span class="dc-opt-badge">{{ $opt->libelle }}</span>
                            @endforeach
                        </div>
                    @endif
                </article>
            @endforeach

            {{-- Message si aucune question pour la démarche sélectionnée --}}
            <div id="dc-empty-demarche-msg" class="dc-question-card text-center" style="display:none;padding:36px;">
                <p style="font-size:14.5px;color:var(--muted-foreground);margin:0;">
                    Aucune question de situation pour cette démarche.
                </p>
            </div>
        </div>

        {{-- ── MODAL ÉDITION UNIQUE (calibré grand, lisible, sans défilement) ── --}}
        <div class="modal fade" id="editQuestionModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title font-display">Modifier la question</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                    </div>
                    <form id="editQuestionForm" method="POST" action="">
                        @csrf
                        @method('PUT')
                        <div class="modal-body">
                            <div>
                                <label class="form-label" for="eq-lib">Intitulé de la question *</label>
                                <input id="eq-lib" type="text" name="libelle" class="form-control" required>
                            </div>
                            <div>
                                <label class="form-label" for="eq-aide">Texte d'aide (optionnel)</label>
                                <input id="eq-aide" type="text" name="aide" class="form-control" placeholder="Ex. Permet d'adapter les justificatifs demandés.">
                            </div>
                            <div>
                                <label class="form-label" for="eq-opts">Choix de réponse (un par ligne, min. 2) *</label>
                                <textarea id="eq-opts" name="options_text" class="form-control" required></textarea>
                            </div>
                            <div class="row g-3 dc-cond-group" id="edit-cond-group">
                                <div class="col-6">
                                    <label class="form-label" for="edit-condition-q">Condition d'affichage</label>
                                    <select id="edit-condition-q" name="condition_question_id" class="form-select dc-cond-q">
                                        <option value="always">Toujours affichée</option>
                                    </select>
                                </div>
                                <div class="col-6 dc-cond-val-wrap d-none">
                                    <label class="form-label" for="edit-condition-val">Réponse attendue</label>
                                    <select id="edit-condition-val" name="condition_valeur" class="form-select dc-cond-val"></select>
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

        {{-- ── MODAL CRÉATION UNIQUE (calibré grand, lisible, sans défilement) ── --}}
        <div class="modal fade" id="createQuestionModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title font-display">Nouvelle question</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                    </div>
                    <form method="POST" action="{{ route('admin.questions.store') }}">
                        @csrf
                        <input type="hidden" id="create-demarche-id" name="demarche_id" value="{{ $selectedId }}">
                        <div class="modal-body">
                            <div>
                                <label class="form-label" for="cq-lib">Intitulé de la question *</label>
                                <input id="cq-lib" type="text" name="libelle" class="form-control" required placeholder="Ex. Êtes-vous étudiant ou salarié ?">
                            </div>
                            <div>
                                <label class="form-label" for="cq-aide">Texte d'aide (optionnel)</label>
                                <input id="cq-aide" type="text" name="aide" class="form-control" placeholder="Ex. Permet d'adapter les justificatifs demandés.">
                            </div>
                            <div>
                                <label class="form-label" for="cq-opts">Choix de réponse (un par ligne, min. 2) *</label>
                                <textarea id="cq-opts" name="options_text" class="form-control" required>Oui
Non</textarea>
                            </div>
                            <div class="row g-3 dc-cond-group" id="create-cond-group">
                                <div class="col-6">
                                    <label class="form-label" for="create-condition-q">Condition d'affichage</label>
                                    <select id="create-condition-q" name="condition_question_id" class="form-select dc-cond-q">
                                        <option value="always">Toujours affichée</option>
                                    </select>
                                </div>
                                <div class="col-6 dc-cond-val-wrap d-none">
                                    <label class="form-label" for="create-condition-val">Réponse attendue</label>
                                    <select id="create-condition-val" name="condition_valeur" class="form-select dc-cond-val"></select>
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
    const container = document.getElementById('dc-questions-container');
    const emptyMsg = document.getElementById('dc-empty-demarche-msg');
    const createDemarcheInput = document.getElementById('create-demarche-id');
    const createCondQSelect = document.getElementById('create-condition-q');
    if (!demarcheSelect || !container) return;

    const cards = Array.from(container.querySelectorAll('.dc-question-card[data-demarche-id]'));

    function updateCreateModalQuestions(demarcheId) {
        if (!createCondQSelect) return;
        createCondQSelect.innerHTML = '<option value="always">Toujours affichée</option>';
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

    function render() {
        const activeId = demarcheSelect.value;
        let visibleCount = 0;

        cards.forEach(card => {
            const belongs = card.dataset.demarcheId === activeId;
            card.style.display = belongs ? '' : 'none';
            if (belongs) visibleCount++;
        });

        if (emptyMsg) {
            emptyMsg.style.display = (visibleCount === 0) ? '' : 'none';
        }
        if (createDemarcheInput) {
            createDemarcheInput.value = activeId;
        }
        updateCreateModalQuestions(activeId);
    }

    demarcheSelect.addEventListener('change', () => {
        render();
        const url = new URL(window.location);
        url.searchParams.set('demarche_id', demarcheSelect.value);
        window.history.replaceState({}, '', url);
    });

    render();
})();

/* ── MODAL ÉDITION UNIQUE : OUVERTURE DYNAMIQUE ── */
function openEditQuestion(btn) {
    const id = btn.dataset.id;
    const demarcheId = btn.dataset.demarcheId;
    const libelle = btn.dataset.libelle;
    const aide = btn.dataset.aide;
    const options = btn.dataset.options;
    const ruleQ = btn.dataset.ruleQ;
    const ruleVal = btn.dataset.ruleVal;

    const form = document.getElementById('editQuestionForm');
    form.action = '/admin/questions/' + id;

    document.getElementById('eq-lib').value = libelle;
    document.getElementById('eq-aide').value = aide;
    document.getElementById('eq-opts').value = options;

    const qSelect = document.getElementById('edit-condition-q');
    qSelect.innerHTML = '<option value="always">Toujours affichée</option>';
    const questions = (ALL_DEMARCHES_QUESTIONS[demarcheId] || []).filter(q => String(q.id) !== String(id));
    questions.forEach(q => {
        const opt = document.createElement('option');
        opt.value = q.id;
        opt.textContent = 'Si : ' + q.libelle;
        if (String(q.id) === String(ruleQ)) opt.selected = true;
        qSelect.appendChild(opt);
    });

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

    const modal = new bootstrap.Modal(document.getElementById('editQuestionModal'));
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
    form.addEventListener('submit', (e) => {
        e.preventDefault();
        DcSwal.confirmDelete({
            title: form.dataset.confirmTitle || 'Supprimer cette question ?',
            text: 'Les règles conditionnelles liées à cette question seront également supprimées.'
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
