@extends('layouts.admin')

@section('page_title', 'Tableau de bord')
@section('page_subtitle', 'Vue synthétique des démarches et du nombre de vérifications')

@section('header_actions')
<div class="dc-live-clock d-inline-flex align-items-center gap-2" id="dc-dashboard-clock" title="Date et heure actuelles en direct">
    <x-lucide name="calendar" size="14" class="dc-clock-icon" />
    <span id="live-date" class="dc-clock-date">Chargement…</span>
    <span class="dc-clock-dot">·</span>
    <x-lucide name="clock" size="14" class="dc-clock-icon" />
    <span id="live-time" class="dc-clock-time">--:--:--</span>
</div>
@endsection

@section('content')

<div class="row g-3 g-md-4 mb-4">

    {{-- Démarches actives --}}
    <div class="col-12 col-sm-6 col-lg-3">
        <div class="dc-kpi-card">
            <div class="d-flex align-items-center justify-content-between">
                <span class="dc-kpi-label">Démarches actives</span>
                <span class="dc-kpi-icon-box">
                    <x-lucide name="file-stack" size="16" />
                </span>
            </div>
            <p class="dc-kpi-val">{{ $activeDemarchesCount }}</p>
            <p class="dc-kpi-sub">Disponibles dans l'assistant</p>
        </div>
    </div>

    {{-- Pièces & contrôles --}}
    <div class="col-12 col-sm-6 col-lg-3">
        <div class="dc-kpi-card">
            <div class="d-flex align-items-center justify-content-between">
                <span class="dc-kpi-label">Pièces & contrôles</span>
                <span class="dc-kpi-icon-box">
                    <x-lucide name="clipboard-check" size="16" />
                </span>
            </div>
            <p class="dc-kpi-val">{{ $totalPieces }}</p>
            <p class="dc-kpi-sub">{{ $totalChecks }} points de contrôle</p>
        </div>
    </div>

    {{-- Questions de situation --}}
    <div class="col-12 col-sm-6 col-lg-3">
        <div class="dc-kpi-card">
            <div class="d-flex align-items-center justify-content-between">
                <span class="dc-kpi-label">Questions de situation</span>
                <span class="dc-kpi-icon-box">
                    <x-lucide name="help-circle" size="16" />
                </span>
            </div>
            <p class="dc-kpi-val">{{ $totalQuestions }}</p>
            <p class="dc-kpi-sub">Règles de personnalisation</p>
        </div>
    </div>

    {{-- Vérifications réalisées --}}
    <div class="col-12 col-sm-6 col-lg-3">
        <div class="dc-kpi-card">
            <div class="d-flex align-items-center justify-content-between">
                <span class="dc-kpi-label">Vérifications réalisées</span>
                <span class="dc-kpi-icon-box">
                    <x-lucide name="bar-chart-3" size="16" />
                </span>
            </div>
            <p class="dc-kpi-val">{{ $totalVerifications }}</p>
            <p class="dc-kpi-sub">
                @if($demarchesWithVerif > 0)
                    {{ $demarchesWithVerif }} démarche{{ $demarchesWithVerif > 1 ? 's' : '' }} vérifiée{{ $demarchesWithVerif > 1 ? 's' : '' }}
                @else
                    Compteur anonyme par démarche
                @endif
            </p>
        </div>
    </div>

</div>

<div class="row g-4" id="evolution-section">

    {{-- Area chart (lg:col-span-2) --}}
    <div class="col-12 col-lg-8">
        <section class="dc-dashboard-panel">
            <div class="d-flex flex-wrap align-items-start justify-content-between gap-3 mb-4">
                <div>
                    <h2 class="font-display" style="font-size:22px;line-height:1.2;margin:0;">Évolution des vérifications</h2>
                    <p style="margin:2px 0 0;font-size:14px;color:var(--muted-foreground);">
                        Nombre de vérifications par jour sur les <span id="chart-period-label">7</span> derniers jours
                        (<span id="chart-period-total">{{ collect($dailySeries)->sum('count') }}</span> au total)
                    </p>
                </div>
                <div class="dc-pill-toggle" role="group" aria-label="Période du graphique">
                    <button type="button" class="dc-pill-toggle-btn active" data-days="7">7 jours</button>
                    <button type="button" class="dc-pill-toggle-btn" data-days="30">30 jours</button>
                </div>
            </div>

            {{-- Interactive area chart with tooltip --}}
            <div style="height:280px;width:100%;position:relative;" id="chart-wrap">
                <canvas id="admin-chart" style="width:100%;height:100%;display:block;"></canvas>
                <div id="chart-tooltip" class="dc-chart-tooltip" style="display:none;">
                    <div id="chart-tt-date" style="font-weight:500;margin-bottom:2px;color:var(--foreground);"></div>
                    <div style="color:var(--navy);font-weight:500;">Vérifications : <span id="chart-tt-val" class="tabnum">0</span></div>
                </div>
            </div>
        </section>
    </div>

    {{-- Répartition --}}
    <div class="col-12 col-lg-4">
        <section class="dc-dashboard-panel">
            <div class="d-flex align-items-center justify-content-between">
                <h2 class="font-display" style="font-size:22px;line-height:1.2;margin:0;">Répartition</h2>
                <a href="{{ route('admin.demarches') }}" class="dc-link-gerer">
                    Gérer
                </a>
            </div>
            <p style="margin:2px 0 20px;font-size:14px;color:var(--muted-foreground);">
                Volume par démarche sans détail individuel
            </p>

            <ul class="list-unstyled mb-0" style="display:flex;flex-direction:column;gap:16px;">
                @php $maxVerif = max(1, $breakdownData->max('verifications')); @endphp
                @foreach($breakdownData as $item)
                    <li style="display:flex;flex-direction:column;gap:6px;">
                        <div class="d-flex align-items-center justify-content-between gap-2" style="font-size:14px;">
                            <span style="font-weight:500;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">{{ $item['name'] }}</span>
                            <span class="tabnum" style="color:var(--muted-foreground);flex-shrink:0;">{{ $item['verifications'] }}</span>
                        </div>
                        <div class="dc-progress-track">
                            <div class="dc-progress-bar" style="width:{{ $item['verifications'] === 0 ? 0 : max(6, round($item['verifications'] / $maxVerif * 100)) }}%;"></div>
                        </div>
                        <p style="font-size:12px;color:var(--muted-foreground);margin:0;">
                            {{ $item['pieces'] }} pièce{{ $item['pieces'] != 1 ? 's' : '' }} · {{ $item['questions'] }} question{{ $item['questions'] != 1 ? 's' : '' }}
                        </p>
                    </li>
                @endforeach
            </ul>
        </section>
    </div>

</div>

@endsection

@push('styles')
<style>
/* ── Dynamic live clock widget in top-right header ── */
.dc-live-clock {
    padding: 7px 16px;
    border-radius: 9999px;
    border: 1px solid var(--border);
    background: var(--card);
    box-shadow: 0 1px 3px rgba(0,0,0,.04);
    font-size: 13px;
    color: var(--foreground);
    line-height: 1;
    white-space: nowrap;
}
.dc-clock-icon {
    color: var(--muted-foreground);
    flex-shrink: 0;
}
.dc-clock-date {
    font-weight: 500;
}
.dc-clock-dot {
    color: var(--muted-foreground);
    opacity: 0.5;
}
.dc-clock-time {
    font-variant-numeric: tabular-nums;
    font-family: monospace;
    font-weight: 600;
    color: var(--foreground);
    letter-spacing: 0.02em;
}

.dc-kpi-card {
    display: block !important;
    width: 100%;
    border-radius: 1rem;
    border: 1px solid var(--border);
    background: var(--card);
    padding: 1.25rem;
    box-shadow: var(--shadow-card);
    text-align: left;
    color: inherit;
    cursor: default;    text-decoration: none;
    position: relative;
    user-select: none;
    transition: transform 0.15s ease, box-shadow 0.15s ease;
}
.dc-kpi-card:hover {
    transform: translateY(-2px);
    box-shadow: var(--shadow-panel);
    color: inherit;
    text-decoration: none;
}
.dc-kpi-card * {
    pointer-events: none;
}

.dc-kpi-label {
    font-size: 0.875rem;
    color: var(--muted-foreground);
}
.dc-kpi-icon-box {
    display: grid;
    place-items: center;
    width: 2.25rem; /* size-9 = 36px */
    height: 2.25rem;
    border-radius: 0.75rem;
    background: var(--muted);
    color: var(--foreground);
    flex-shrink: 0;
}
.dc-kpi-val {
    margin-top: 0.75rem;
    margin-bottom: 0;
    font-family: var(--font-display);
    font-size: 34px;
    line-height: 1; /* leading-none */
    font-weight: 360;
    font-optical-sizing: auto;
    font-variation-settings: "SOFT" 100, "WONK" 0;
    letter-spacing: -0.03em;
}
.dc-kpi-sub {
    margin-top: 0.5rem;
    margin-bottom: 0;
    font-size: 13px;
    color: var(--muted-foreground);
}

/* ── Panel cards (p-6 = 24px) ── */
.dc-dashboard-panel {
    border-radius: 1rem;
    border: 1px solid var(--border);
    background: var(--card);
    padding: 1.5rem;
    box-shadow: var(--shadow-card);
    height: 100%;
}

.dc-pill-toggle {
    display: inline-flex;
    align-items: center;
    border-radius: 0.5rem;
    border: 1px solid var(--border);
    background: rgba(248, 243, 230, 0.6);
    padding: 2px;
    font-size: 0.75rem;
    font-weight: 500;
}
.dc-pill-toggle-btn {
    border: none;
    background: transparent;
    padding: 0.25rem 0.625rem;
    border-radius: 0.375rem;
    color: var(--muted-foreground);
    cursor: pointer;
    transition: color 0.15s ease, background-color 0.15s ease;
}
.dc-pill-toggle-btn:hover {
    color: var(--foreground);
}
.dc-pill-toggle-btn.active {
    background: var(--card);
    color: var(--foreground);
    box-shadow: 0 1px 2px rgba(23, 19, 14, 0.05);
}

/* ── Progress track ── */
.dc-progress-track {
    height: 0.5rem;
    width: 100%;
    overflow: hidden;
    border-radius: 9999px;
    background: var(--muted);
}
.dc-progress-bar {
    height: 100%;
    border-radius: 9999px;
    background: var(--navy);
    transition: width 0.35s ease;
}

/* ── Lien Gérer ── */
.dc-link-gerer {
    font-size: 0.75rem;
    font-weight: 500;
    color: var(--muted-foreground);
    text-decoration: underline;
    text-underline-offset: 4px;
    transition: color 0.15s ease;
}
.dc-link-gerer:hover {
    color: var(--foreground);
}

/* ── Tooltip ── */
.dc-chart-tooltip {
    position: absolute;
    pointer-events: none;
    background: var(--card);
    border: 1px solid var(--border);
    border-radius: 0.75rem;
    padding: 8px 12px;
    font-size: 13px;
    box-shadow: var(--shadow-card);
    z-index: 10;
    white-space: nowrap;
}
</style>
@endpush

@push('scripts')
<script>
(function() {
    const series7  = @json($dailySeries);
    const series30 = @json($dailySeries30);

    let currentDays = 7;
    let currentData = series7;
    let hoverIdx = -1;

    const canvas = document.getElementById('admin-chart');
    const tooltip = document.getElementById('chart-tooltip');
    const ttDate = document.getElementById('chart-tt-date');
    const ttVal = document.getElementById('chart-tt-val');
    if (!canvas) return;
    const ctx = canvas.getContext('2d');
    const pad = { top: 12, right: 24, bottom: 28, left: 24 };

    function resize() {
        const wrap = document.getElementById('chart-wrap');
        canvas.width  = wrap.offsetWidth * window.devicePixelRatio;
        canvas.height = wrap.offsetHeight * window.devicePixelRatio;
        canvas.style.width  = wrap.offsetWidth  + 'px';
        canvas.style.height = wrap.offsetHeight + 'px';
        ctx.setTransform(window.devicePixelRatio, 0, 0, window.devicePixelRatio, 0, 0);
        draw();
    }

    function draw() {
        const w = canvas.offsetWidth, h = canvas.offsetHeight;
        ctx.clearRect(0, 0, w, h);

        if (!currentData || currentData.length === 0) return;

        const counts = currentData.map(d => d.count);
        const totalProjectVerifs = {{ (int) $totalVerifications }};
        const rawMax = Math.max(0, ...counts, totalProjectVerifs);

        // Détermination dynamique propre des paliers de l'axe Y :
        // Si max <= 4, on affiche exactement 0, 1, 2, 3 et 4
        // Au-delà, graduations proportionnelles propres (0, 10, 20, 30, 40 ou 0, 5, 10, 15, 20...)
        let tickStep = 1;
        let tickCount = 4;
        let maxVal = 4;

        if (rawMax <= 4) {
            maxVal = 4;
            tickStep = 1;
            tickCount = 4;
        } else {
            // Choix du pas adapté pour avoir environ 4-5 graduations propres
            const roughStep = rawMax / 4;
            const magnitude = Math.pow(10, Math.floor(Math.log10(roughStep)));
            const normalized = roughStep / magnitude;
            let niceNorm = 1;
            if (normalized > 1 && normalized <= 2) niceNorm = 2;
            else if (normalized > 2 && normalized <= 2.5) niceNorm = 2.5;
            else if (normalized > 2.5 && normalized <= 5) niceNorm = 5;
            else if (normalized > 5) niceNorm = 10;
            
            tickStep = Math.max(1, Math.round(niceNorm * magnitude));
            tickCount = Math.ceil(rawMax / tickStep);
            maxVal = tickCount * tickStep;
        }

        // Calcul dynamique de la largeur requise pour les chiffres à gauche
        ctx.font = '12px Geist, system-ui, sans-serif';
        const maxTextW = ctx.measureText(String(maxVal)).width;
        pad.left = Math.max(30, Math.round(maxTextW + 18));

        const aw = w - pad.left - pad.right;
        const ah = h - pad.top - pad.bottom;

        const navy = getComputedStyle(document.documentElement).getPropertyValue('--navy').trim() || '#1C3C6B';
        const border = getComputedStyle(document.documentElement).getPropertyValue('--border').trim() || '#E5E1D7';
        const cardBg = getComputedStyle(document.documentElement).getPropertyValue('--card').trim() || '#FFFEFB';
        const muted = getComputedStyle(document.documentElement).getPropertyValue('--muted-foreground').trim() || '#5E5A53';

        const xOf = i => pad.left + (currentData.length > 1 ? (i / (currentData.length - 1)) * aw : aw / 2);
        const yOf = v => pad.top + (1 - v / maxVal) * ah;

        // Lignes horizontales de repère et labels Y
        ctx.strokeStyle = border; ctx.lineWidth = 1;
        for (let i = 0; i <= tickCount; i++) {
            const v = i * tickStep;
            const y = yOf(v);
            ctx.beginPath();
            ctx.moveTo(pad.left, y);
            ctx.lineTo(pad.left + aw, y);
            ctx.setLineDash([3,3]);
            ctx.stroke();

            // Label Y aligné à droite
            ctx.fillStyle = muted;
            ctx.textAlign = 'right';
            ctx.fillText(String(v), pad.left - 8, y + 4);
        }
        ctx.setLineDash([]);

        // Curve tracing function
        function traceCurve() {
            ctx.moveTo(xOf(0), yOf(counts[0]));
            for (let i = 0; i < currentData.length - 1; i++) {
                const x0 = xOf(i), y0 = yOf(counts[i]);
                const x1 = xOf(i + 1), y1 = yOf(counts[i + 1]);
                const cx = (x0 + x1) / 2;
                ctx.bezierCurveTo(cx, y0, cx, y1, x1, y1);
            }
        }

        // Gradient fill sous la courbe (exactement comme dans Recharts: linearGradient id="verificationsCurveFill")
        const minY = Math.min(...counts.map(v => yOf(v)));
        const baseY = pad.top + ah;
        const gradTop = Math.min(minY, baseY - 60);
        const grad = ctx.createLinearGradient(0, gradTop, 0, baseY);
        grad.addColorStop(0.05, 'rgba(28, 60, 107, 0.38)');
        grad.addColorStop(0.50, 'rgba(28, 60, 107, 0.18)');
        grad.addColorStop(0.95, 'rgba(28, 60, 107, 0.04)');
        ctx.beginPath();
        traceCurve();
        ctx.lineTo(xOf(currentData.length - 1), baseY);
        ctx.lineTo(xOf(0), baseY);
        ctx.closePath();
        ctx.fillStyle = grad;
        ctx.fill();

        // Stroke line (strokeWidth 2.5)
        ctx.beginPath();
        traceCurve();
        ctx.strokeStyle = navy; ctx.lineWidth = 2.5; ctx.lineJoin = 'round'; ctx.stroke();

        // Dots (period === 7 -> r: 4, fill: var(--card), stroke: var(--navy), strokeWidth: 2)
        if (currentDays === 7) {
            currentData.forEach((d, i) => {
                if (i === hoverIdx) return;
                ctx.beginPath();
                ctx.arc(xOf(i), yOf(counts[i]), 4, 0, Math.PI * 2);
                ctx.fillStyle = cardBg; ctx.fill();
                ctx.strokeStyle = navy; ctx.lineWidth = 2; ctx.stroke();
            });
        }

        // Active hover state (activeDot: r: 6, fill: var(--navy), stroke: var(--card), strokeWidth: 2)
        if (hoverIdx >= 0 && hoverIdx < currentData.length) {
            const hx = xOf(hoverIdx), hy = yOf(counts[hoverIdx]);
            ctx.save();
            ctx.strokeStyle = border; ctx.lineWidth = 1;
            ctx.beginPath(); ctx.moveTo(hx, pad.top); ctx.lineTo(hx, pad.top + ah); ctx.stroke();
            ctx.restore();

            ctx.beginPath();
            ctx.arc(hx, hy, 6, 0, Math.PI * 2);
            ctx.fillStyle = navy; ctx.fill();
            ctx.strokeStyle = cardBg; ctx.lineWidth = 2; ctx.stroke();
        }

        // X-axis ticks (fontSize: 12, fill: var(--muted-foreground))
        ctx.fillStyle = muted; ctx.font = '12px Geist, system-ui, sans-serif'; ctx.textAlign = 'center';
        const interval = currentDays === 30 ? 4 : 0;
        currentData.forEach((d, i) => {
            if (interval > 0 && i % (interval + 1) !== 0 && i !== currentData.length - 1) return;
            ctx.fillText(d.label, xOf(i), h - 6);
        });
    }

    canvas.addEventListener('mousemove', (e) => {
        if (!currentData || currentData.length === 0) return;
        const rect = canvas.getBoundingClientRect();
        const mx = e.clientX - rect.left;
        const aw = rect.width - pad.left - pad.right;
        const ratio = Math.max(0, Math.min(1, (mx - pad.left) / (aw || 1)));
        const idx = Math.round(ratio * (currentData.length - 1));
        if (idx !== hoverIdx) {
            hoverIdx = idx;
            draw();
        }
        const item = currentData[idx];
        if (item && tooltip) {
            ttDate.textContent = item.fullDate || item.label;
            ttVal.textContent = item.count;
            tooltip.style.display = 'block';
            const xPos = pad.left + (currentData.length > 1 ? (idx / (currentData.length - 1)) * aw : aw / 2);
            const ttW = tooltip.offsetWidth || 140;
            const left = xPos + 14 + ttW > rect.width ? xPos - ttW - 14 : xPos + 14;
            tooltip.style.left = Math.max(8, left) + 'px';
            tooltip.style.top = '16px';
        }
    });

    canvas.addEventListener('mouseleave', () => {
        hoverIdx = -1;
        if (tooltip) tooltip.style.display = 'none';
        draw();
    });

    document.querySelectorAll('.dc-pill-toggle-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('.dc-pill-toggle-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            currentDays = parseInt(btn.dataset.days, 10);
            currentData = currentDays === 7 ? series7 : series30;
            hoverIdx = -1;
            if (tooltip) tooltip.style.display = 'none';
            document.getElementById('chart-period-label').textContent = currentDays;
            const total = currentData.reduce((s, d) => s + d.count, 0);
            document.getElementById('chart-period-total').textContent = total;
            resize();
        });
    });

    window.addEventListener('resize', resize);
    resize();
})();

/* ── Live dynamic clock updater ── */
(function() {
    function updateClock() {
        const now = new Date();
        const dateOptions = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
        let dateStr = now.toLocaleDateString('fr-FR', dateOptions);
        if (dateStr) {
            dateStr = dateStr.charAt(0).toUpperCase() + dateStr.slice(1);
        }
        const hours = String(now.getHours()).padStart(2, '0');
        const minutes = String(now.getMinutes()).padStart(2, '0');
        const seconds = String(now.getSeconds()).padStart(2, '0');

        const dateEl = document.getElementById('live-date');
        const timeEl = document.getElementById('live-time');
        if (dateEl) dateEl.textContent = dateStr;
        if (timeEl) timeEl.textContent = `${hours}:${minutes}:${seconds}`;
    }
    updateClock();
    setInterval(updateClock, 1000);
})();
</script>
@endpush
