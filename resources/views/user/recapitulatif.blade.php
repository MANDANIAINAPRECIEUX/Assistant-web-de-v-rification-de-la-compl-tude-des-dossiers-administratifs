<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Récapitulatif de dossier — {{ $demarche->titre }} · DossierClair</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght,SOFT,WONK@9..144,300..600,0..100,0..1&family=Geist:wght@300..700&display=swap" rel="stylesheet">
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>
<body style="background-color: var(--background); color: var(--foreground); min-height: 100vh;">
    <main class="recap-public-main">
        <article class="recap-sheet">
            <header class="recap-sheet-header">
                <div>
                    <x-logo size="24" />
                    <p style="margin: 0.5rem 0 0 0; font-size: 14px; color: var(--muted-foreground);">Récapitulatif de dossier</p>
                </div>
                <p style="margin: 0; font-size: 14px; color: var(--muted-foreground);">
                    @php
                        $mois = ['janvier','février','mars','avril','mai','juin','juillet','août','septembre','octobre','novembre','décembre'];
                        $d = $verification->created_at ?? now();
                        $dateFr = $d->day . ' ' . $mois[$d->month - 1] . ' ' . $d->year;
                    @endphp
                    Établi le {{ $dateFr }}
                </p>
            </header>

            <h1 class="recap-demarche-title">{{ $demarche->titre }}</h1>
            <p style="margin: 0.5rem 0 0 0; color: var(--muted-foreground);">{{ $demarche->bureau }}</p>

            {{-- Bannière verdict --}}
            <div class="recap-verdict-box {{ $completeness['complete'] ? 'is-complete' : 'is-incomplete' }}">
                <p class="recap-verdict-heading {{ $completeness['complete'] ? 'text-success-dc' : 'text-warning-dc' }}">
                    {{ $completeness['complete'] ? 'Dossier complet' : 'Dossier incomplet' }}
                </p>
                <p style="margin: 0.25rem 0 0 0; font-size: 15px; color: var(--foreground);">
                    @if($completeness['complete'])
                        Toutes les pièces demandées sont prêtes et contrôlées.
                    @else
                        {{ $completeness['conformes'] }} {{ $completeness['conformes'] > 1 ? 'pièces conformes' : 'pièce conforme' }} sur {{ $completeness['total'] }}.
                        Il reste {{ $completeness['manquantes']->count() }} {{ $completeness['manquantes']->count() > 1 ? 'pièces' : 'pièce' }} à fournir
                        et {{ $completeness['a_verifier']->count() }} à vérifier.
                    @endif
                </p>
                <div class="recap-progress-track">
                    <div class="recap-progress-fill {{ $completeness['complete'] ? 'is-complete' : 'is-incomplete' }}" style="width: {{ $completeness['percent'] }}%;"></div>
                </div>
            </div>

            {{-- Votre situation --}}
            <section style="margin-top: 2.5rem;">
                <h2 class="recap-section-title">Votre situation</h2>
                <dl class="recap-dl">
                    @foreach($questions as $q)
                        @php
                            $val = $answers[$q->id] ?? null;
                            $optLabel = $q->options->firstWhere('valeur', (string) $val)?->libelle ?? $val;
                        @endphp
                        <div class="recap-dl-row">
                            <dt class="recap-dt">{{ $q->libelle }}</dt>
                            <dd class="recap-dd">{{ $optLabel }}</dd>
                        </div>
                    @endforeach
                </dl>
            </section>

            {{-- Pièces du dossier --}}
            <section style="margin-top: 2.5rem;">
                <h2 class="recap-section-title">Pièces du dossier</h2>
                <ul class="recap-pieces-list">
                    @foreach($piecesDetails as $item)
                        @php
                            $p = $item['piece'];
                            $s = $item['status'];
                        @endphp
                        <li class="recap-piece-row">
                            <div style="display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 0.5rem;">
                                <span style="font-weight: 500;">
                                    {{ $p->titre }}
                                    @if($p->facultative)
                                        <span style="margin-left: 0.5rem; font-size: 12px; font-weight: 400; color: var(--muted-foreground);">(facultatif)</span>
                                    @endif
                                </span>

                                @if($s === 'conforme')
                                    <span class="status-chip is-conforme">
                                        <x-lucide name="check-circle-2" size="14" />
                                        <span>Conforme</span>
                                    </span>
                                @elseif($s === 'a-verifier')
                                    <span class="status-chip is-a-verifier">
                                        <x-lucide name="circle-alert" size="14" />
                                        <span>À vérifier</span>
                                    </span>
                                @else
                                    <span class="status-chip is-manquante">
                                        <x-lucide name="circle-dashed" size="14" />
                                        <span>Manquante</span>
                                    </span>
                                @endif
                            </div>
                        </li>
                    @endforeach
                </ul>
            </section>

            {{-- Reste à préparer avant le dépôt --}}
            @if($todo->count() > 0)
                <section class="recap-todo-section">
                    <h2 style="margin: 0; font-family: 'Fraunces', Georgia, serif; font-size: 24px;">Reste à préparer avant le dépôt</h2>
                    <ul style="margin: 0.75rem 0 0 0; padding: 0; list-style: none; display: flex; flex-direction: column; gap: 0.5rem; font-size: 15px;">
                        @foreach($todo as $item)
                            @php
                                $p = $item['piece'];
                                $s = $item['status'];
                                $detail = collect($piecesDetails)->firstWhere('piece.id', $p->id);
                                $missing = $detail['missingChecks'] ?? [];
                                $allChecks = $p->controles->pluck('libelle')->all();
                                $detailText = $s === 'a-verifier'
                                    ? (count($missing) > 0 ? implode(' · ', $missing) : 'à vérifier')
                                    : (count($allChecks) > 0 ? 'pièce à réunir (' . implode(' · ', $allChecks) . ')' : 'pièce à réunir');
                            @endphp
                            <li style="display: flex; align-items: flex-start; gap: 0.625rem;">
                                @if($s === 'manquante')
                                    <span style="color: var(--danger); margin-top: 2px; flex-shrink: 0;">
                                        <x-lucide name="circle-dashed" size="16" />
                                    </span>
                                @else
                                    <span style="color: var(--warning); margin-top: 2px; flex-shrink: 0;">
                                        <x-lucide name="circle-alert" size="16" />
                                    </span>
                                @endif
                                <span>
                                    <strong style="font-weight: 500;">{{ $p->titre }}</strong> — {{ $detailText }}
                                </span>
                            </li>
                        @endforeach
                    </ul>
                </section>
            @endif

            {{-- Pied de la feuille : seule la source est présente --}}
            @if($demarche->source_label)
                <footer class="recap-sheet-footer">
                    <p style="margin: 0;">
                        Source :
                        @if($demarche->source_url)
                            <a href="{{ $demarche->source_url }}" target="_blank" rel="noreferrer" style="color: inherit; text-decoration: underline; text-underline-offset: 4px;">
                                {{ $demarche->source_label }}
                            </a>
                        @else
                            {{ $demarche->source_label }}
                        @endif
                    </p>
                </footer>
            @endif
        </article>
    </main>

    <style>
    .recap-public-main {
        max-width: 880px;
        margin: 0 auto;
        padding: 2.5rem 1rem 4rem 1rem;
    }
    @media (min-width: 768px) {
        .recap-public-main { padding: 3.5rem 2rem 5rem 2rem; }
    }
    .recap-sheet {
        border-radius: 2rem;
        border: 1px solid var(--border);
        background-color: var(--card);
        padding: 1.5rem;
        box-shadow: var(--shadow-panel);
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
    .recap-verdict-box.is-complete { border-color: rgba(33, 145, 78, 0.3); background-color: var(--success-soft); }
    .recap-verdict-box.is-incomplete { border-color: rgba(214, 129, 12, 0.3); background-color: var(--warning-soft); }
    .recap-verdict-heading { margin: 0; font-size: 18px; font-weight: 600; }
    .text-success-dc { color: var(--success); }
    .text-warning-dc { color: var(--warning); }
    .recap-progress-track { margin-top: 1rem; height: 8px; overflow: hidden; border-radius: 9999px; background-color: var(--card); }
    .recap-progress-fill { height: 100%; border-radius: 9999px; }
    .recap-progress-fill.is-complete { background-color: var(--success); }
    .recap-progress-fill.is-incomplete { background-color: var(--warning); }
    .recap-section-title { margin: 0; font-family: 'Fraunces', Georgia, serif; font-size: 26px; color: var(--foreground); }
    .recap-dl { margin: 1rem 0 0 0; border-radius: 1rem; border: 1px solid var(--border); overflow: hidden; }
    .recap-dl-row { display: flex; flex-direction: column; gap: 0.25rem; padding: 0.75rem 1rem; border-bottom: 1px solid var(--border); }
    .recap-dl-row:last-child { border-bottom: none; }
    @media (min-width: 576px) { .recap-dl-row { flex-direction: row; justify-content: space-between; gap: 1.5rem; } }
    .recap-dt { font-size: 14px; font-weight: 400; color: var(--muted-foreground); margin: 0; }
    .recap-dd { font-size: 14px; font-weight: 500; color: var(--foreground); margin: 0; }
    @media (min-width: 576px) { .recap-dd { text-align: right; } }
    .recap-pieces-list { margin: 1rem 0 0 0; padding: 0; list-style: none; border-radius: 1rem; border: 1px solid var(--border); overflow: hidden; }
    .recap-piece-row { padding: 0.875rem 1rem; border-bottom: 1px solid var(--border); }
    .recap-piece-row:last-child { border-bottom: none; }
    .status-chip { display: inline-flex; flex-shrink: 0; align-items: center; gap: 0.25rem; border-radius: 9999px; border: 1px solid transparent; padding: 0.125rem 0.625rem; font-size: 12px; font-weight: 500; }
    .status-chip.is-manquante { border-color: rgba(219, 66, 60, 0.25); background-color: var(--danger-soft); color: var(--danger); }
    .status-chip.is-a-verifier { border-color: rgba(214, 129, 12, 0.3); background-color: var(--warning-soft); color: var(--warning); }
    .status-chip.is-conforme { border-color: rgba(33, 145, 78, 0.3); background-color: var(--success-soft); color: var(--success); }
    .recap-todo-section { margin-top: 2.5rem; border-radius: 1rem; background-color: var(--note); padding: 1.5rem; }
    .recap-sheet-footer { margin-top: 2.5rem; border-top: 1px solid var(--border); padding-top: 1.25rem; font-size: 13px; line-height: 1.6; color: var(--muted-foreground); }
    @media print {
        .recap-public-main { max-width: none !important; padding: 0 !important; }
        .recap-sheet { border: none !important; border-radius: 0 !important; padding: 0 !important; box-shadow: none !important; }
    }
    </style>
</body>
</html>
