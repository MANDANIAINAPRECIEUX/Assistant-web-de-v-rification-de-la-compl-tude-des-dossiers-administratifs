@extends('layouts.app')

@section('title', 'Mes vérifications — DossierClair')

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>
@include('partials.dc-sweetalert')
<style>
.histo-main {
    max-width: 880px;
    margin: 0 auto;
    padding: 7rem 1rem 6rem;
}
@media (min-width: 768px) {
    .histo-main {
        padding: 8rem 2rem 6rem;
    }
}

.histo-header {
    display: flex;
    flex-wrap: wrap;
    align-items: flex-end;
    justify-content: space-between;
    gap: 1rem;
}

.histo-title {
    font-size: 40px;
    line-height: 1.05;
    margin: 0;
}
@media (min-width: 768px) {
    .histo-title {
        font-size: 52px;
    }
}

.histo-empty {
    margin-top: 2rem;
    border-radius: 2rem;
    border: 1px solid var(--border);
    background-color: var(--card);
    padding: 2rem;
    text-align: center;
    box-shadow: var(--shadow-panel);
}

.histo-empty-title {
    font-size: 26px;
    margin: 0;
}

.histo-empty-desc {
    margin: 0.75rem auto 0;
    max-width: 28rem;
    font-size: 15px;
    line-height: 1.625;
    color: var(--muted-foreground);
}

.histo-list {
    margin: 2rem 0 0;
    padding: 0;
    list-style: none;
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.dossier-card {
    border-radius: 1rem;
    border: 1px solid var(--border);
    background-color: var(--card);
    padding: 1.25rem;
    box-shadow: var(--shadow-card);
    transition: box-shadow 0.2s ease;
}
.dossier-card:hover {
    box-shadow: var(--shadow-panel);
}
@media (min-width: 768px) {
    .dossier-card {
        padding: 1.5rem;
    }
}

.dossier-card-top {
    display: flex;
    flex-wrap: wrap;
    align-items: flex-start;
    justify-content: space-between;
    gap: 1rem;
}

.dossier-card-left {
    min-width: 0;
}

.dossier-meta {
    margin: 0;
    font-size: 13px;
    text-transform: uppercase;
    letter-spacing: 0.025em;
    color: var(--muted-foreground);
}

.dossier-title {
    margin: 0.25rem 0 0;
    font-size: 26px;
    line-height: 1.25;
}

.dossier-bureau {
    margin: 0.25rem 0 0;
    font-size: 14px;
    color: var(--muted-foreground);
}

.dossier-status {
    border-radius: 0.75rem;
    border: 1px solid;
    padding: 0.5rem 0.75rem;
    text-align: center;
    font-size: 14px;
}
.dossier-status.is-complete {
    border-color: color-mix(in srgb, var(--success) 30%, transparent);
    background-color: var(--success-soft);
    color: var(--success);
}
.dossier-status.is-incomplete {
    border-color: color-mix(in srgb, var(--warning) 30%, transparent);
    background-color: var(--warning-soft);
    color: var(--warning);
}
.dossier-status-label {
    display: block;
    font-weight: 600;
}
.dossier-status-sub {
    font-size: 13px;
    color: color-mix(in srgb, var(--foreground) 80%, transparent);
}

.dossier-actions {
    margin-top: 1.25rem;
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 0.625rem;
}

.histo-toast {
    position: fixed;
    bottom: 1.5rem;
    left: 50%;
    transform: translateX(-50%) translateY(4rem);
    background-color: var(--foreground);
    color: var(--background);
    padding: 0.6rem 1.2rem;
    border-radius: 9999px;
    font-size: 14px;
    font-weight: 500;
    box-shadow: var(--shadow-float);
    opacity: 0;
    transition: opacity 0.2s ease, transform 0.2s ease;
    pointer-events: none;
    white-space: nowrap;
    z-index: 9999;
}
.histo-toast.show {
    opacity: 1;
    transform: translateX(-50%) translateY(0);
}
</style>
@endpush

@section('content')
<main class="histo-main">
    <div class="histo-header">
        <h1 class="font-display histo-title">Mes vérifications</h1>
        <a href="{{ route('verification') }}" class="btn-pill-sm btn-ink">
            Nouvelle vérification
        </a>
    </div>

    <div id="histo-empty" class="histo-empty {{ $verifications->isEmpty() ? '' : 'd-none' }}">
        <h2 class="font-display histo-empty-title">Aucune vérification pour l'instant</h2>
        <p class="histo-empty-desc">
            Choisissez une démarche, répondez aux questions sur votre situation et cochez vos pièces : le récapitulatif
            sera gardé ici.
        </p>
        <a href="{{ route('verification') }}" class="btn-pill btn-ink" style="margin-top: 1.75rem;">
            Vérifier mon dossier
        </a>
    </div>

    @if($verifications->isNotEmpty())
        <ul id="histo-list" class="histo-list">
            @foreach($verifications as $verif)
                <li class="dossier-card" id="card-{{ $verif->id }}">
                    <div class="dossier-card-top">
                        <div class="dossier-card-left">
                            <p class="dossier-meta">
                                {{ $verif->created_at ? $verif->created_at->locale('fr')->translatedFormat('j F Y') : '' }}@if($verif->demandeur) · {{ $verif->demandeur }}@endif
                            </p>
                            <h2 class="font-display dossier-title">
                                {{ $verif->demarche?->titre ?? 'Démarche indisponible' }}
                            </h2>
                            @if($verif->demarche?->bureau)
                                <p class="dossier-bureau">{{ $verif->demarche->bureau }}</p>
                            @endif
                        </div>

                        <div class="dossier-status {{ $verif->complet ? 'is-complete' : 'is-incomplete' }}">
                            <span class="dossier-status-label">
                                {{ $verif->complet ? 'Dossier complet' : 'Dossier incomplet' }}
                            </span>
                            <span class="dossier-status-sub">
                                {{ $verif->pieces_conformes }} / {{ $verif->pieces_total }} pièces conformes
                            </span>
                        </div>
                    </div>

                    <div class="dossier-actions">
                        @if($verif->token)
                            <a href="{{ route('verification', ['token' => $verif->token, 'e' => 4]) }}" class="btn-pill-sm btn-ink">
                                <x-lucide name="file-text" size="16" />
                                <span>Ouvrir le récapitulatif</span>
                            </a>
                        @endif
                        <button type="button" class="btn-pill-sm btn-ghost-custom" onclick="deleteVerif({{ $verif->id }}, {{ Illuminate\Support\Js::from($verif->demarche?->titre ?? 'cette vérification') }})">
                            <x-lucide name="trash-2" size="16" />
                            <span>Supprimer</span>
                        </button>
                    </div>
                </li>
            @endforeach
        </ul>
    @endif
</main>

<script>
const HISTO_CSRF = document.querySelector('meta[name="csrf-token"]')?.content ?? '';

function deleteVerif(id, titre) {
    const label = titre ? `« ${titre} »` : 'cette vérification';
    DcSwal.confirmDelete({
        title: 'Supprimer cette vérification ?',
        text: `Le dossier ${label} sera retiré de votre liste « Mes vérifications ».`,
        confirmText: 'Supprimer',
        cancelText: 'Annuler'
    }).then((res) => {
        if (!res.isConfirmed) return;

        const card = document.getElementById(`card-${id}`);
        const list = document.getElementById('histo-list');
        const empty = document.getElementById('histo-empty');

        if (card) {
            card.remove();
        }
        if (list && list.querySelectorAll('.dossier-card').length === 0) {
            list.remove();
            if (empty) empty.classList.remove('d-none');
        }
        DcSwal.toast('success', 'Vérification supprimée');

        fetch(`/historique/${id}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': HISTO_CSRF,
                'Accept': 'application/json',
            },
            keepalive: true,
        }).catch(() => {});
    });
}
</script>
@endsection
