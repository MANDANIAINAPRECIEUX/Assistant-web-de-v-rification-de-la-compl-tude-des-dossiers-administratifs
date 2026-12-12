@extends('layouts.admin')

@section('page_title', 'Démarches')
@section('page_subtitle', "Créez, modifiez ou supprimez les démarches disponibles dans l'assistant")

@push('styles')
<style>

/* Header */
.dc-dem-title {
    font-family: var(--font-display);
    font-size: 28px;
    font-weight: 360;
    font-optical-sizing: auto;
    font-variation-settings: "SOFT" 100, "WONK" 0;
    letter-spacing: -0.03em;
    margin: 0;
    color: var(--foreground);
}

/* Buttons — variant="soft" (rounded pill, border) */
.btn-dc-soft {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    height: 36px;
    padding: 0 16px;
    border-radius: 9999px;
    border: 1px solid var(--border);
    background: var(--card);
    color: var(--foreground);
    font-size: 13px;
    font-weight: 500;
    cursor: pointer;
    text-decoration: none;
    transition: background-color 0.15s ease, border-color 0.15s ease;
}
.btn-dc-soft:hover {
    background: var(--muted);
    color: var(--foreground);
}

/* Buttons — variant="ink" (rounded pill, dark fill) */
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
    font-size: 13px;
    font-weight: 500;
    cursor: pointer;
    text-decoration: none;
    transition: opacity 0.15s ease;
}
.btn-dc-ink:hover {
    opacity: 0.88;
    color: var(--primary-foreground);
}

/* Buttons — variant="ghost" icon (36×36) */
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

/* Demarche article card — rounded-3xl = 24px, shadow-card */
.dc-dem-card {
    display: flex;
    flex-direction: column;
    border-radius: 24px;
    border: 1px solid var(--border);
    background: var(--card);
    padding: 20px;
    box-shadow: var(--shadow-card);
    height: 100%;
    transition: box-shadow 0.2s ease;
}

/* Card title */
.dc-dem-card-title {
    font-family: var(--font-display);
    font-size: 24px;
    font-weight: 360;
    font-optical-sizing: auto;
    font-variation-settings: "SOFT" 100, "WONK" 0;
    letter-spacing: -0.03em;
    line-height: 1.2;
    margin: 16px 0 0;
    color: var(--foreground);
}

/* Icon box — size-11 (44px), rounded-2xl (16px) */
.dc-dem-icon {
    display: grid;
    place-items: center;
    width: 44px;
    height: 44px;
    border-radius: 16px;
    background: var(--muted);
    flex-shrink: 0;
}

/* Badge pills (questions, pièces count) */
.dc-dem-badge {
    display: inline-block;
    border-radius: 9999px;
    background: var(--muted);
    padding: 4px 10px;
    font-size: 12px;
    font-weight: 500;
    color: var(--foreground);
}

/* Search wrapper */
.dc-search-wrap {
    position: relative;
    max-width: 360px;
}
.dc-search-icon {
    position: absolute;
    left: 12px;
    top: 50%;
    transform: translateY(-50%);
    color: var(--muted-foreground);
    pointer-events: none;
    font-size: 14px;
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
.dc-search::placeholder { color: var(--muted-foreground); }
.dc-search:focus {
    border-color: var(--foreground);
    box-shadow: 0 0 0 1px var(--foreground);
}

/* Modal styling — confortablement dimensionné, très lisible, sans défilement */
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
    max-height: calc(100vh - 2.5rem);
    display: flex;
    flex-direction: column;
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
    overflow-y: hidden;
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
.modal .form-control::placeholder { color: var(--muted-foreground); }
</style>
@endpush

@section('content')

{{-- ── Header ── --}}
<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <h2 class="dc-dem-title">Gestion des démarches</h2>
        <p style="font-size:14px;color:var(--muted-foreground);margin:4px 0 0;">
            Chaque démarche ajoutée ou modifiée apparaît immédiatement sur l'accueil et l'assistant.
        </p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        {{-- Nouvelle démarche (variant="ink") --}}
        <button type="button" class="btn-dc-ink" data-bs-toggle="modal" data-bs-target="#modal-create">
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="M12 5v14"/></svg>
            Nouvelle démarche
        </button>
    </div>
</div>

{{-- ── Recherche dynamique instantanée ── --}}
<div class="dc-search-wrap mb-4">
    <svg class="dc-search-icon" xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
    <input type="text" id="dem-search-input" class="dc-search" placeholder="Rechercher une démarche…" autocomplete="off">
</div>

{{-- Message aucun résultat de recherche --}}
<div id="dem-empty-search" class="dc-dem-card mb-4" style="display:none;padding:32px;text-align:center;">
    <p style="font-size:14px;color:var(--muted-foreground);margin:0;">
        Aucune démarche ne correspond à votre recherche.
    </p>
</div>

@if($demarches->isEmpty())
    <div class="dc-dem-card" style="padding:32px;text-align:center;">
        <p style="font-size:14px;color:var(--muted-foreground);margin:0;">
            Aucune démarche pour l'instant. Créez-en une !
        </p>
    </div>
@else
<div class="row g-3 g-md-4" id="demarches-grid">
    @foreach($demarches as $d)
    <div class="col-12 col-md-6 col-lg-4 demarche-item"
         data-title="{{ strtolower($d->titre) }}"
         data-desc="{{ strtolower($d->description_courte) }}"
         data-office="{{ strtolower($d->bureau) }}">
        <article class="dc-dem-card">

            {{-- Top row: icon + actions --}}
            <div class="d-flex align-items-start justify-content-between gap-3">
                {{-- Icon box: size-11 (44px), rounded-2xl (16px), bg-muted --}}
                <span class="dc-dem-icon">
                    <x-demarche-icon :name="$d->icone" size="20" />
                </span>
                <div class="d-flex align-items-center gap-1">
                    {{-- Edit button (Pencil) --}}
                    <button type="button" class="btn-dc-ghost"
                            title="Modifier {{ $d->titre }}"
                            data-edit="{{ $d->id }}"
                            data-titre="{{ $d->titre }}"
                            data-description="{{ $d->description_courte }}"
                            data-bureau="{{ $d->bureau }}"
                            data-icone="{{ $d->icone }}"
                            data-source-label="{{ $d->source_label }}"
                            data-source-url="{{ $d->source_url }}"
                            onclick="openEdit(this)">
                        <x-lucide name="pencil" size="15" />
                    </button>
                    {{-- Delete button (Trash2) --}}
                    <form method="POST" action="{{ route('admin.demarches.destroy', $d) }}"
                          class="d-inline dc-delete-form"
                          data-confirm-title="Supprimer « {{ $d->titre }} » ?">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn-dc-ghost danger" title="Supprimer {{ $d->titre }}">
                            <x-lucide name="trash-2" size="15" />
                        </button>
                    </form>
                </div>
            </div>

            <h3 class="dc-dem-card-title">{{ $d->titre }}</h3>
            {{-- Short description: text-sm text-muted mt-1.5 --}}
            <p style="font-size:14px;color:var(--muted-foreground);margin:6px 0 0;">{{ $d->description_courte }}</p>
            {{-- Office: text-xs text-muted mt-3 --}}
            <p style="font-size:12px;color:var(--muted-foreground);margin:12px 0 0;">{{ $d->bureau }}</p>

            {{-- mt-auto badges (questions + pièces) --}}
            <div class="d-flex flex-wrap gap-2 mt-auto pt-4">
                <span class="dc-dem-badge">
                    {{ $d->questions_count }} question{{ $d->questions_count != 1 ? 's' : '' }}
                </span>
                <span class="dc-dem-badge">
                    {{ $d->pieces_count }} pièce{{ $d->pieces_count != 1 ? 's' : '' }}
                </span>
            </div>
        </article>
    </div>
    @endforeach
</div>
@endif

{{-- ══ Modal Créer ══ --}}
<div class="modal fade" id="modal-create" tabindex="-1" aria-labelledby="modal-create-title" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title font-display" id="modal-create-title">Nouvelle démarche</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
            <form method="POST" action="{{ route('admin.demarches.store') }}">
                @csrf
                <input type="hidden" name="actif" value="1">
                <div class="modal-body">
                    <div>
                        <label class="form-label" for="c-titre">Titre de la démarche *</label>
                        <input id="c-titre" name="titre" class="form-control" required placeholder="Ex. Permis de conduire biométrique" value="{{ old('titre') }}">
                    </div>
                    <div>
                        <label class="form-label" for="c-desc">Description courte *</label>
                        <textarea id="c-desc" name="description_courte" class="form-control" required rows="2" placeholder="Ex. Première demande, conversion ou duplicata">{{ old('description_courte') }}</textarea>
                    </div>
                    <div class="row g-2">
                        <div class="col-7">
                            <label class="form-label" for="c-bureau">Organisme / Guichet *</label>
                            <input id="c-bureau" name="bureau" class="form-control" required placeholder="Ex. CIM Ambohidahy" value="{{ old('bureau') }}">
                        </div>
                        <div class="col-5">
                            <label class="form-label" for="c-icone">Icône</label>
                            <select id="c-icone" name="icone" class="form-select">
                                @foreach([
                                    'passport'       => 'Passeport / Voyage',
                                    'id-card'        => "Carte d'identité",
                                    'home'           => 'Logement / Location',
                                    'file-text'      => 'Document administratif',
                                    'briefcase'      => 'Entreprise / Emploi',
                                    'graduation-cap' => 'Études / Scolarité',
                                ] as $val => $lbl)
                                    <option value="{{ $val }}" {{ old('icone', 'file-text') === $val ? 'selected' : '' }}>{{ $lbl }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="form-label" for="c-src">Source officielle (libellé)</label>
                        <input id="c-src" name="source_label" class="form-control" placeholder="Ex. Ministère des Transports, liste officielle" value="{{ old('source_label') }}">
                    </div>
                    <div>
                        <label class="form-label" for="c-url">Lien de la source (optionnel)</label>
                        <input id="c-url" name="source_url" type="url" class="form-control" placeholder="https://…" value="{{ old('source_url') }}">
                    </div>
                </div>
                <div class="modal-footer d-flex justify-content-end gap-2">
                    <button type="button" class="btn-dc-soft" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn-dc-ink">Créer la démarche</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- ══ Modal Modifier ══ --}}
<div class="modal fade" id="modal-edit" tabindex="-1" aria-labelledby="modal-edit-title" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title font-display" id="modal-edit-title">Modifier la démarche</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
            <form id="form-edit" method="POST" action="">
                @csrf @method('PUT')
                <input type="hidden" name="actif" value="1">
                <div class="modal-body">
                    <div>
                        <label class="form-label" for="e-titre">Titre de la démarche *</label>
                        <input id="e-titre" name="titre" class="form-control" required>
                    </div>
                    <div>
                        <label class="form-label" for="e-desc">Description courte *</label>
                        <textarea id="e-desc" name="description_courte" class="form-control" required rows="2"></textarea>
                    </div>
                    <div class="row g-2">
                        <div class="col-7">
                            <label class="form-label" for="e-bureau">Organisme / Guichet *</label>
                            <input id="e-bureau" name="bureau" class="form-control" required>
                        </div>
                        <div class="col-5">
                            <label class="form-label" for="e-icone">Icône</label>
                            <select id="e-icone" name="icone" class="form-select">
                                @foreach([
                                    'passport'       => 'Passeport / Voyage',
                                    'id-card'        => "Carte d'identité",
                                    'home'           => 'Logement / Location',
                                    'file-text'      => 'Document administratif',
                                    'briefcase'      => 'Entreprise / Emploi',
                                    'graduation-cap' => 'Études / Scolarité',
                                ] as $val => $lbl)
                                    <option value="{{ $val }}">{{ $lbl }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="form-label" for="e-src">Source officielle (libellé)</label>
                        <input id="e-src" name="source_label" class="form-control">
                    </div>
                    <div>
                        <label class="form-label" for="e-url">Lien de la source (optionnel)</label>
                        <input id="e-url" name="source_url" type="url" class="form-control" placeholder="https://…">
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

@endsection

@push('scripts')
<script>
// Recherche dynamique instantanée
var searchInput = document.getElementById('dem-search-input');
var demItems = document.querySelectorAll('.demarche-item');
var emptyMsg = document.getElementById('dem-empty-search');

if (searchInput) {
    searchInput.addEventListener('input', (e) => {
        const query = e.target.value.toLowerCase().trim();
        let matchCount = 0;

        demItems.forEach(item => {
            const title = item.dataset.title || '';
            const desc = item.dataset.desc || '';
            const office = item.dataset.office || '';

            if (!query || title.includes(query) || desc.includes(query) || office.includes(query)) {
                item.style.display = '';
                matchCount++;
            } else {
                item.style.display = 'none';
            }
        });

        if (emptyMsg) {
            emptyMsg.style.display = (matchCount === 0 && demItems.length > 0) ? 'block' : 'none';
        }
    });
}

function openEdit(btn) {
    const id = btn.dataset.edit;
    document.getElementById('form-edit').action = '/admin/demarches/' + id;
    document.getElementById('e-titre').value        = btn.dataset.titre;
    document.getElementById('e-desc').value         = btn.dataset.description;
    document.getElementById('e-bureau').value       = btn.dataset.bureau;
    document.getElementById('e-icone').value        = btn.dataset.icone;
    document.getElementById('e-src').value          = btn.dataset.sourceLabel;
    document.getElementById('e-url').value          = btn.dataset.sourceUrl || '';
    new bootstrap.Modal(document.getElementById('modal-edit')).show();
}

document.querySelectorAll('.dc-delete-form').forEach(form => {
    form.addEventListener('submit', (e) => {
        e.preventDefault();
        DcSwal.confirmDelete({
            title: form.dataset.confirmTitle || 'Supprimer cette démarche ?',
            text: 'Cette action est irréversible et supprimera les questions et pièces associées.'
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
