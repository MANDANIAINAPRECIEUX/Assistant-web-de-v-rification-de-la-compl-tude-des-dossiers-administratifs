<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="Administration — DossierClair">

    <title>@yield('page_title', 'Administration') — DossierClair</title>

    {{-- Anti-flash cookie reading for exact sidebar state --}}
    <script>
        (function() {
            try {
                const match = document.cookie.match(new RegExp('(^| )sidebar_state=([^;]+)'));
                const state = match ? match[2] : null;
                if ((state === 'false' || localStorage.getItem('dc-admin-sidebar-collapsed') === 'true') && window.innerWidth >= 768) {
                    document.documentElement.classList.add('sidebar-collapsed');
                }
            } catch(e){}
        })();
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght,SOFT,WONK@9..144,300..600,0..100,0..1&family=Geist:wght@300..700&display=swap" rel="stylesheet">

    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    @livewireStyles

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>
    @include('partials.dc-sweetalert')

    <style>
    :root {
        --sidebar-w: 16rem;         /* 256px = 16rem */
        --sidebar-w-icon: 4rem;      /* 64px = 4rem */
        --sidebar-w-mobile: 18rem;   /* 288px */
        --sidebar-bg: #FCFBF6;
        --sidebar-fg: #17130E;
        --sidebar-border-col: #E5E1D7;
        --sidebar-primary-bg: #191610;
        --sidebar-primary-fg: #FFFDF3;
        --sidebar-accent-bg: #F0ECE0;
        --sidebar-accent-fg: #17130E;
        --sidebar-muted: #5E5A53;
    }

    /* Outer wrapper */
    .sb-shell {
        display: flex;
        min-height: 100svh;
        width: 100%;
        overflow-x: clip;
        background: var(--background);
    }

    /* Mobile backdrop */
    .sb-backdrop {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(23, 19, 14, 0.4);
        z-index: 1040;
        backdrop-filter: blur(2px);
    }
    .sb-backdrop.sb-open {
        display: block;
    }

    /* The sidebar container */
    .sb-sidebar {
        position: fixed;
        inset-block: 0;
        left: 0;
        z-index: 1045;
        display: flex;
        flex-direction: column;
        width: var(--sidebar-w);
        background: var(--sidebar-bg);
        border-right: 1px solid var(--sidebar-border-col);
        transition: width 200ms ease, transform 200ms ease;
        overflow: hidden;
    }

    /* Desktop Collapsed state */
    @media (min-width: 768px) {
        html.sidebar-collapsed .sb-sidebar {
            width: var(--sidebar-w-icon);
        }
    }

    /* Mobile offcanvas state */
    @media (max-width: 767.98px) {
        .sb-sidebar {
            width: var(--sidebar-w-mobile);
            transform: translateX(-100%);
        }
        .sb-sidebar.sb-open {
            transform: translateX(0);
        }
    }

    /* ── Header ── */
    .sb-header {
        height: 4rem;
        border-bottom: 1px solid var(--sidebar-border-col);
        padding: 0 0.75rem;
        display: flex;
        align-items: center;
        flex-shrink: 0;
    }
    @media (min-width: 768px) {
        html.sidebar-collapsed .sb-header {
            padding: 0;
            justify-content: center;
        }
    }

    .sb-logo-btn {
        display: flex;
        align-items: center;
        gap: 0.625rem;
        width: 100%;
        text-align: left;
        text-decoration: none;
        color: var(--sidebar-fg);
        background: transparent;
        border: none;
        padding: 0;
        cursor: default;
        overflow: hidden;
        transition: opacity 0.15s ease;
    }
    .sb-logo-btn:hover {
        opacity: 0.8;
        color: var(--sidebar-fg);
    }
    @media (min-width: 768px) {
        html.sidebar-collapsed .sb-logo-btn {
            display: grid;
            place-items: center;
            width: 2.5rem; /* size-10 */
            height: 2.5rem;
            border-radius: 0.75rem;
            margin: auto;
        }
        html.sidebar-collapsed .sb-logo-btn:hover {
            background: var(--sidebar-accent-bg);
            opacity: 1;
        }
        html.sidebar-collapsed .sb-logo-expanded {
            display: none !important;
        }
        html.sidebar-collapsed .sb-logo-collapsed {
            display: grid !important;
            place-items: center;
        }
    }
    .sb-logo-collapsed {
        display: none;
    }

    /* ── Content (scrollable) ── */
    .sb-content {
        flex: 1;
        overflow-y: auto;
        overflow-x: hidden;
        padding: 0.75rem 0.5rem;
        display: flex;
        flex-direction: column;
        scrollbar-width: thin;
    }
    @media (min-width: 768px) {
        html.sidebar-collapsed .sb-content {
            padding: 1rem 0;
            align-items: center;
            overflow: hidden;
        }
    }

    /* ── Nav Groups ── */
    .sb-group {
        width: 100%;
        padding: 0.25rem;
    }
    .sb-group + .sb-group {
        margin-top: 0.75rem; /* space-y-3 */
    }
    @media (min-width: 768px) {
        html.sidebar-collapsed .sb-group {
            padding: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        html.sidebar-collapsed .sb-group-divider {
            display: block !important;
        }
    }

    .sb-group-divider {
        display: none;
        width: 1.5rem;
        height: 1px;
        background: var(--sidebar-border-col);
        margin: 0 auto 0.5rem;
    }

    .sb-group-label {
        padding: 0 0.5rem;
        height: 2rem;
        display: flex;
        align-items: center;
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.05em; /* tracking-wider */
        color: rgba(94, 90, 83, 0.8);
        margin-bottom: 0.25rem;
        user-select: none;
        white-space: nowrap;
    }
    @media (min-width: 768px) {
        html.sidebar-collapsed .sb-group-label {
            display: none !important;
        }
    }

    .sb-menu {
        list-style: none;
        padding: 0;
        margin: 0;
        display: flex;
        flex-direction: column;
        gap: 0.25rem;
        width: 100%;
    }
    @media (min-width: 768px) {
        html.sidebar-collapsed .sb-menu {
            align-items: center;
            gap: 0.375rem;
        }
    }

    .sb-menu-item {
        position: relative;
        width: 100%;
    }
    @media (min-width: 768px) {
        html.sidebar-collapsed .sb-menu-item {
            display: flex;
            justify-content: center;
        }
    }

    .sb-menu-btn {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        width: 100%;
        height: 2.25rem;
        padding: 0 0.625rem;
        border-radius: 0.5rem;
        font-size: 0.875rem;
        font-weight: 500;
        color: var(--sidebar-fg);
        text-decoration: none;
        border: none;
        background: transparent;
        cursor: pointer;
        white-space: nowrap;
        transition: background-color 0.15s ease, color 0.15s ease;
        position: relative;
    }
    .sb-menu-btn:hover {
        background: var(--sidebar-accent-bg);
        color: var(--sidebar-accent-fg);
    }
    .sb-menu-btn.active {
        background: var(--sidebar-primary-bg);
        color: var(--sidebar-primary-fg) !important;
    }
    .sb-menu-btn.active:hover {
        background: var(--sidebar-primary-bg);
    }

    .sb-menu-icon {
        width: 1rem;
        height: 1rem;
        flex-shrink: 0;
    }

    .sb-menu-badge {
        margin-left: auto;
        font-size: 0.75rem;
        font-weight: 500;
        font-variant-numeric: tabular-nums;
        color: var(--sidebar-muted);
        padding: 0 0.25rem;
        pointer-events: none;
        flex-shrink: 0;
    }
    .sb-menu-btn.active .sb-menu-badge {
        color: rgba(255, 253, 243, 0.85) !important;
    }

    @media (min-width: 768px) {
        html.sidebar-collapsed .sb-menu-btn {
            width: 2.5rem !important; /* size-10 */
            height: 2.5rem !important;
            padding: 0 !important;
            justify-content: center;
            border-radius: 0.75rem;
        }
        html.sidebar-collapsed .sb-menu-btn .sb-menu-icon {
            width: 1.125rem; /* size-[18px] */
            height: 1.125rem;
        }
        html.sidebar-collapsed .sb-menu-text,
        html.sidebar-collapsed .sb-menu-badge {
            display: none !important;
        }
    }

    .sb-status-box {
        margin-top: auto;
        padding: 1rem 0.25rem 0;
    }
    @media (min-width: 768px) {
        html.sidebar-collapsed .sb-status-box {
            display: none !important;
        }
    }

    .sb-status-card {
        border-radius: 0.75rem;
        border: 1px solid var(--sidebar-border-col);
        background: rgba(240, 236, 224, 0.55);
        padding: 0.875rem;
    }

    .sb-status-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.5rem;
    }

    .sb-status-title {
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.05em; /* tracking-wider */
        color: var(--sidebar-muted);
    }

    .sb-status-pill {
        display: inline-flex;
        align-items: center;
        gap: 0.375rem;
        font-size: 11px;
        font-weight: 500;
        color: var(--success);
    }
    .sb-status-dot {
        width: 0.375rem; /* size-1.5 */
        height: 0.375rem;
        border-radius: 9999px;
        background: var(--success);
    }

    .sb-status-grid {
        margin-top: 0.75rem;
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 0.5rem;
    }

    .sb-status-item {
        border-radius: 0.5rem;
        background: var(--card);
        padding: 0.5rem 0.625rem;
    }
    .sb-status-item-label {
        font-size: 11px;
        color: var(--sidebar-muted);
    }
    .sb-status-item-val {
        margin-top: 0.125rem;
        font-family: var(--font-display);
        font-size: 1.125rem;
        line-height: 1;
        color: var(--foreground);
    }

    /* ── Separator ── */
    .sb-separator {
        height: 1px;
        background: var(--sidebar-border-col);
        margin: 0 0.5rem;
    }
    @media (min-width: 768px) {
        html.sidebar-collapsed .sb-separator {
            width: 2rem;
            margin: 0 auto;
        }
    }

    /* ── Footer ── */
    .sb-footer {
        padding: 0.75rem;
        flex-shrink: 0;
        transition: padding 200ms ease;
    }
    @media (min-width: 768px) {
        html.sidebar-collapsed .sb-footer {
            padding: 0.75rem 0;
            display: flex;
            align-items: center;
            justify-content: center;
        }
    }

    .sb-admin-box {
        display: flex;
        align-items: center;
        gap: 0.625rem;
        border-radius: 0.5rem;
        padding: 0.25rem 0.375rem;
        transition: all 200ms ease;
    }
    @media (min-width: 768px) {
        html.sidebar-collapsed .sb-admin-box {
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            padding: 0;
            width: 100%;
        }
        html.sidebar-collapsed .sb-admin-details {
            display: none !important;
        }
    }

    .sb-admin-badge {
        display: grid;
        place-items: center;
        width: 2rem; /* size-8 */
        height: 2rem;
        border-radius: 0.5rem;
        background: var(--sidebar-primary-bg);
        color: var(--sidebar-primary-fg);
        flex-shrink: 0;
        transition: width 200ms ease, height 200ms ease, border-radius 200ms ease, background-color 200ms ease, box-shadow 200ms ease, color 200ms ease;
    }
    @media (min-width: 768px) {
        html.sidebar-collapsed .sb-admin-badge {
            width: 2.25rem; /* size-9 */
            height: 2.25rem;
            border-radius: 0.75rem;
            background: var(--sidebar-accent-bg);
            color: var(--sidebar-fg);
            box-shadow: 0 0 0 1px var(--sidebar-border-col); /* ring-1 ring-sidebar-border */
        }
    }

    .sb-admin-details {
        min-width: 0;
        flex: 1;
        overflow: hidden;
        transition: opacity 150ms ease;
    }
    .sb-admin-name {
        font-size: 0.75rem;
        font-weight: 600;
        color: var(--sidebar-fg);
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        margin: 0;
    }
    .sb-admin-sub {
        font-size: 11px;
        color: var(--sidebar-muted);
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        margin: 0;
    }

    .sb-logout-wrap {
        display: flex;
        align-items: center;
        margin-left: auto;
        flex-shrink: 0;
        transition: margin 200ms ease;
    }
    @media (min-width: 768px) {
        html.sidebar-collapsed .sb-logout-wrap {
            margin-left: 0;
        }
    }

    .sb-logout-btn {
        width: 2rem; /* size-8 */
        height: 2rem;
        display: grid;
        place-items: center;
        border-radius: 0.5rem;
        border: none;
        background: transparent;
        color: var(--sidebar-muted);
        cursor: pointer;
        padding: 0;
        transition: width 200ms ease, height 200ms ease, border-radius 200ms ease, background-color 150ms ease, color 150ms ease;
    }
    .sb-logout-btn:hover {
        background: var(--sidebar-accent-bg);
        color: var(--sidebar-fg);
    }
    @media (min-width: 768px) {
        html.sidebar-collapsed .sb-logout-btn {
            width: 2.25rem; /* size-9 */
            height: 2.25rem;
            border-radius: 0.75rem;
            color: var(--sidebar-fg);
        }
        html.sidebar-collapsed .sb-logout-btn:hover {
            background: var(--sidebar-accent-bg);
            color: var(--sidebar-fg);
        }
    }

    /* ── Main content (SidebarInset) ── */
    .sb-inset {
        flex: 1;
        min-width: 0;
        background: var(--background);
        margin-left: var(--sidebar-w);
        transition: margin-left 200ms ease;
    }
    @media (min-width: 768px) {
        html.sidebar-collapsed .sb-inset {
            margin-left: var(--sidebar-w-icon);
        }
    }
    @media (max-width: 767.98px) {
        .sb-inset {
            margin-left: 0 !important;
        }
    }

    .sb-container {
        max-width: 1200px;
        margin: 0 auto;
        width: 100%;
        padding: 1.5rem 1rem;
    }
    @media (min-width: 768px) {
        .sb-container {
            padding: 2rem;
        }
    }

    /* Sidebar trigger toggle button */
    .sb-trigger-btn {
        width: 1.75rem;
        height: 1.75rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 0.375rem;
        border: none;
        background: transparent;
        color: var(--foreground);
        cursor: pointer;
        transition: background-color 0.15s ease;
        flex-shrink: 0;
    }
    .sb-trigger-btn:hover {
        background: var(--muted);
    }
    </style>

    <meta name="pjax-styles-start" content="1">
    @stack('styles')
    <meta name="pjax-styles-end" content="1">
</head>
<body>
<div class="sb-shell">
    <div id="sb-backdrop" class="sb-backdrop"></div>

    @php
        $counts = $sidebarCounts ?? [
            'demarches'     => \App\Models\Demarche::count(),
            'pieces'        => \App\Models\Piece::count(),
            'checks'        => \App\Models\Controle::count(),
            'questions'     => \App\Models\Question::count(),
            'verifications' => \App\Models\Verification::count(),
        ];
    @endphp

    <aside id="sb-sidebar" class="sb-sidebar" aria-label="Menu d'administration">

        {{-- SidebarHeader --}}
        <div class="sb-header">
            <a href="{{ route('admin.dashboard') }}" class="sb-logo-btn" title="Tableau de bord DossierClair">
                <div class="sb-logo-expanded" style="display:flex;flex-direction:column;align-items:flex-start;">
                    <x-logo size="24" />
                    <span style="margin-top:2px;font-size:10px;font-weight:500;text-transform:uppercase;letter-spacing:0.14em;color:var(--muted-foreground);line-height:1;">
                        Console d'administration
                    </span>
                </div>
                <div class="sb-logo-collapsed">
                    <x-logo-mark size="24" />
                </div>
            </a>
        </div>

        {{-- SidebarContent --}}
        <div class="sb-content">
            <div style="width:100%;">

                {{-- Groupe 1: Vue d'ensemble --}}
                <div class="sb-group">
                    <div class="sb-group-label">Vue d'ensemble</div>
                    <ul class="sb-menu">
                        <li class="sb-menu-item">
                            <a href="{{ route('admin.dashboard') }}"
                               class="sb-menu-btn {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
                               title="Tableau de bord">
                                <x-lucide name="layout-dashboard" class="sb-menu-icon" />
                                <span class="sb-menu-text">Tableau de bord</span>
                            </a>
                        </li>
                    </ul>
                </div>

                {{-- Groupe 2: Référentiel --}}
                <div class="sb-group">
                    <div class="sb-group-divider"></div>
                    <div class="sb-group-label">Référentiel</div>
                    <ul class="sb-menu">
                        <li class="sb-menu-item">
                            <a href="{{ route('admin.demarches') }}"
                               class="sb-menu-btn {{ request()->routeIs('admin.demarches*') ? 'active' : '' }}"
                               title="Démarches ({{ $counts['demarches'] }})">
                                <x-lucide name="file-stack" class="sb-menu-icon" />
                                <span class="sb-menu-text">Démarches</span>
                                <span class="sb-menu-badge">{{ $counts['demarches'] }}</span>
                            </a>
                        </li>
                        <li class="sb-menu-item">
                            <a href="{{ route('admin.pieces') }}"
                               class="sb-menu-btn {{ request()->routeIs('admin.pieces*') ? 'active' : '' }}"
                               title="Pièces & contrôles ({{ $counts['pieces'] }})">
                                <x-lucide name="clipboard-list" class="sb-menu-icon" />
                                <span class="sb-menu-text">Pièces & contrôles</span>
                                <span class="sb-menu-badge">{{ $counts['pieces'] }}</span>
                            </a>
                        </li>
                        <li class="sb-menu-item">
                            <a href="{{ route('admin.questions') }}"
                               class="sb-menu-btn {{ request()->routeIs('admin.questions*') ? 'active' : '' }}"
                               title="Questions ({{ $counts['questions'] }})">
                                <x-lucide name="help-circle" class="sb-menu-icon" />
                                <span class="sb-menu-text">Questions</span>
                                <span class="sb-menu-badge">{{ $counts['questions'] }}</span>
                            </a>
                        </li>
                    </ul>
                </div>

                {{-- Groupe 3: Contrôle qualité --}}
                <div class="sb-group">
                    <div class="sb-group-divider"></div>
                    <div class="sb-group-label">Contrôle qualité</div>
                    <ul class="sb-menu">
                        <li class="sb-menu-item">
                            <a href="{{ route('admin.tester') }}"
                               class="sb-menu-btn {{ request()->routeIs('admin.tester*') ? 'active' : '' }}"
                               title="Tester l'assistant">
                                <x-lucide name="flask-conical" class="sb-menu-icon" />
                                <span class="sb-menu-text">Tester l'assistant</span>
                                <span class="sb-menu-badge">Bac à sable</span>
                            </a>
                        </li>
                    </ul>
                </div>

            </div>

            <div class="sb-status-box">
                <div class="sb-status-card">
                    <div class="sb-status-head">
                        <span class="sb-status-title">État du référentiel</span>
                        <span class="sb-status-pill">
                            <span class="sb-status-dot"></span>
                            Actif
                        </span>
                    </div>
                    <div class="sb-status-grid">
                        <div class="sb-status-item">
                            <div class="sb-status-item-label">Contrôles</div>
                            <div class="sb-status-item-val">{{ $counts['checks'] }}</div>
                        </div>
                        <div class="sb-status-item">
                            <div class="sb-status-item-label">Vérifications</div>
                            <div class="sb-status-item-val">{{ $counts['verifications'] }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- SidebarSeparator --}}
        <div class="sb-separator"></div>

        {{-- SidebarFooter --}}
        <div class="sb-footer">
            <div class="sb-admin-box" title="Espace administrateur DossierClair">
                <span class="sb-admin-badge" title="Espace administrateur">
                    <x-lucide name="shield-check" size="16" />
                </span>
                <div class="sb-admin-details">
                    <p class="sb-admin-name">Administrateur</p>
                    <p class="sb-admin-sub">Gestion du référentiel</p>
                </div>
                <div class="sb-logout-wrap">
                    <form method="POST" action="{{ route('logout') }}" class="m-0 p-0 d-inline">
                        @csrf
                        <button type="submit" class="sb-logout-btn" title="Déconnexion" aria-label="Déconnexion">
                            <x-lucide name="log-out" size="16" />
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </aside>

    {{-- ══════════════════════════════════════════════════════════
         MAIN CONTENT AREA (SidebarInset)
         ══════════════════════════════════════════════════════════ --}}
    <main class="sb-inset">
        <div class="sb-container">

            {{-- Header with exact SidebarTrigger --}}
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4" style="margin-bottom:2rem!important;">
                <div class="d-flex align-items-start gap-3 min-w-0">
                    <button id="sb-trigger" type="button" class="sb-trigger-btn mt-1" aria-label="Basculer la barre latérale" title="Basculer la barre latérale">
                        <x-lucide name="panel-left" size="16" />
                    </button>
                    <div class="min-w-0 flex-grow-1">
                        <h1 class="font-display" style="font-size:32px;line-height:1.08;letter-spacing:-0.03em;margin:0;">
                            @yield('page_title', 'Administration')
                        </h1>
                        <p style="margin:0.25rem 0 0;font-size:0.875rem;color:var(--muted-foreground);">
                            @yield('page_subtitle', '')
                        </p>
                    </div>
                </div>
                @hasSection('header_actions')
                    <div class="d-flex align-items-center gap-2">
                        @yield('header_actions')
                    </div>
                @endif
            </div>

            <div class="dc-anim-in">
                @yield('content')
            </div>
        </div>
        <div id="pjax-flash"
             hidden
             data-success="{{ session('success') }}"
             data-error="{{ session('error') }}"
             data-validation-error="{{ $errors->first() }}"></div>
    </main>
</div>

@livewireScripts

<script>
document.addEventListener('DOMContentLoaded', () => {
    const trigger = document.getElementById('sb-trigger');
    const sidebar = document.getElementById('sb-sidebar');
    const backdrop = document.getElementById('sb-backdrop');

    function toggleSidebar() {
        if (window.innerWidth < 768) {
            sidebar.classList.toggle('sb-open');
            backdrop.classList.toggle('sb-open');
        } else {
            const isCollapsed = document.documentElement.classList.toggle('sidebar-collapsed');
            try {
                localStorage.setItem('dc-admin-sidebar-collapsed', isCollapsed ? 'true' : 'false');
                document.cookie = 'sidebar_state=' + (!isCollapsed) + '; path=/; max-age=' + (60*60*24*7);
            } catch(e){}
        }
    }

    if (trigger) trigger.addEventListener('click', toggleSidebar);
    if (backdrop) {
        backdrop.addEventListener('click', () => {
            sidebar.classList.remove('sb-open');
            backdrop.classList.remove('sb-open');
        });
    }

    // Keyboard shortcut (Ctrl+B / Cmd+B like reference)
    window.addEventListener('keydown', (e) => {
        if (e.key === 'b' && (e.metaKey || e.ctrlKey)) {
            e.preventDefault();
            toggleSidebar();
        }
    });

    // SweetAlert2 toasts & alerts (DossierClair theme)
    @if (session('success'))
        DcSwal.toast('success', @json(session('success')));
    @endif
    @if (session('error'))
        DcSwal.alert({ icon: 'error', title: 'Action impossible', text: @json(session('error')) });
    @endif
    @if ($errors->any())
        DcSwal.alert({ icon: 'warning', title: 'Validation requise', text: @json($errors->first()) });
    @endif
    // Navigation PJAX instantanée + préchargement en arrière-plan pour le sidebar admin
    const pjaxCache = new Map();
    const pjaxInFlight = new Map();
    let pjaxNavId = 0;

    function normalizeAdminUrl(href) {
        const u = new URL(href, window.location.origin);
        return u.pathname + u.search;
    }

    function fetchAdminPage(urlKey) {
        if (pjaxCache.has(urlKey)) {
            return Promise.resolve(pjaxCache.get(urlKey));
        }
        if (pjaxInFlight.has(urlKey)) {
            return pjaxInFlight.get(urlKey);
        }
        const p = fetch(urlKey, {
            credentials: 'same-origin',
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(res => {
            if (!res.ok || res.redirected) throw new Error('fallback');
            return res.text();
        })
        .then(html => {
            pjaxCache.set(urlKey, html);
            pjaxInFlight.delete(urlKey);
            return html;
        })
        .catch(err => {
            pjaxInFlight.delete(urlKey);
            throw err;
        });
        pjaxInFlight.set(urlKey, p);
        return p;
    }

    function updateSidebarActive(urlKey) {
        const targetPath = new URL(urlKey, window.location.origin).pathname;
        document.querySelectorAll('.sb-menu-btn').forEach(btn => {
            const btnPath = new URL(btn.getAttribute('href'), window.location.origin).pathname;
            const isMatch = targetPath === btnPath || (btnPath !== '/admin/dashboard' && targetPath.startsWith(btnPath));
            btn.classList.toggle('active', isMatch);
        });
    }

    function swapHeadStyles(doc) {
        const startMarker = document.querySelector('meta[name="pjax-styles-start"]');
        const endMarker = document.querySelector('meta[name="pjax-styles-end"]');
        if (!startMarker || !endMarker) return;

        let node = startMarker.nextSibling;
        while (node && node !== endMarker) {
            const next = node.nextSibling;
            node.parentNode.removeChild(node);
            node = next;
        }

        const newStart = doc.querySelector('meta[name="pjax-styles-start"]');
        const newEnd = doc.querySelector('meta[name="pjax-styles-end"]');
        if (newStart && newEnd) {
            let n = newStart.nextSibling;
            while (n && n !== newEnd) {
                endMarker.parentNode.insertBefore(document.importNode(n, true), endMarker);
                n = n.nextSibling;
            }
        }
    }

    function executePjaxScripts(doc) {
        const oldContainer = document.getElementById('pjax-scripts');
        const newContainer = doc.getElementById('pjax-scripts');
        if (!oldContainer || !newContainer) return;

        oldContainer.innerHTML = '';
        const scripts = Array.from(newContainer.querySelectorAll('script'));
        scripts.forEach(oldScript => {
            const s = document.createElement('script');
            Array.from(oldScript.attributes).forEach(attr => s.setAttribute(attr.name, attr.value));
            if (!oldScript.src) {
                s.textContent = oldScript.textContent;
            }
            oldContainer.appendChild(s);
        });
    }

    function showPjaxFlash(doc, skipSuccessToast = false) {
        const flash = doc.getElementById('pjax-flash');
        if (!flash || typeof DcSwal === 'undefined') return;
        const success = flash.dataset.success;
        const error = flash.dataset.error;
        const validationError = flash.dataset.validationError;
        if (error) {
            DcSwal.alert({ icon: 'error', title: 'Action impossible', text: error });
        } else if (validationError) {
            DcSwal.alert({ icon: 'warning', title: 'Validation requise', text: validationError });
        } else if (success && !skipSuccessToast) {
            DcSwal.toast('success', success);
        }
    }

    function showOptimisticToast(form) {
        if (typeof DcSwal === 'undefined') return false;
        const action = form.action || '';
        const methodInput = form.querySelector('input[name="_method"]');
        const method = methodInput ? methodInput.value.toUpperCase() : 'POST';

        let msg = null;
        if (form.classList.contains('dc-delete-form')) {
            if (action.includes('/demarches/')) msg = 'Démarche supprimée.';
            else if (action.includes('/pieces/')) msg = 'Pièce supprimée.';
            else if (action.includes('/questions/')) msg = 'Question supprimée.';
        } else if (method === 'PUT') {
            if (form.id === 'form-edit') msg = 'Démarche mise à jour.';
            else if (form.id === 'editPieceForm') msg = 'Pièce mise à jour.';
            else if (form.id === 'editQuestionForm') msg = 'Question mise à jour.';
        } else if (method === 'POST') {
            if (action.includes('/demarches')) msg = 'Démarche ajoutée.';
            else if (action.includes('/pieces')) msg = 'Pièce ajoutée.';
            else if (action.includes('/questions')) msg = 'Question ajoutée.';
        }

        if (msg) {
            DcSwal.toast('success', msg);
            return true;
        }
        return false;
    }

    function applyPjaxDocument(doc, urlKey, historyMode) {
        const newInset = doc.querySelector('main.sb-inset');
        const curInset = document.querySelector('main.sb-inset');
        if (!newInset || !curInset) return false;

        const newBadges = doc.querySelectorAll('.sb-menu-badge');
        const curBadges = document.querySelectorAll('.sb-menu-badge');
        newBadges.forEach((nb, i) => {
            if (curBadges[i]) curBadges[i].textContent = nb.textContent;
        });
        const newStatusGrid = doc.querySelector('.sb-status-grid');
        const curStatusGrid = document.querySelector('.sb-status-grid');
        if (newStatusGrid && curStatusGrid) curStatusGrid.innerHTML = newStatusGrid.innerHTML;

        document.title = doc.title;
        swapHeadStyles(doc);
        curInset.innerHTML = newInset.innerHTML;
        executePjaxScripts(doc);

        const newTrigger = document.getElementById('sb-trigger');
        if (newTrigger) newTrigger.addEventListener('click', toggleSidebar);

        if (historyMode === 'push') {
            history.pushState({ pjaxUrl: urlKey }, '', urlKey);
        } else if (historyMode === 'replace') {
            history.replaceState({ pjaxUrl: urlKey }, '', urlKey);
        }
        return true;
    }

    async function pjaxNavigate(href, pushState = true) {
        const urlKey = normalizeAdminUrl(href);
        const navId = ++pjaxNavId;

        updateSidebarActive(urlKey);
        if (window.innerWidth < 768) {
            sidebar?.classList.remove('sb-open');
            backdrop?.classList.remove('sb-open');
        }

        try {
            const html = await fetchAdminPage(urlKey);
            if (navId !== pjaxNavId) return;

            const doc = new DOMParser().parseFromString(html, 'text/html');
            if (!applyPjaxDocument(doc, urlKey, pushState ? 'push' : 'none')) {
                window.location.href = href;
                return;
            }
            window.scrollTo({ top: 0, behavior: 'instant' });
        } catch (e) {
            window.location.href = href;
        }
    }

    let pjaxBusy = false;

    function cleanupOpenModals(form) {
        const modalEl = form.closest('.modal');
        if (modalEl) {
            if (window.bootstrap) {
                const inst = bootstrap.Modal.getInstance(modalEl);
                if (inst) inst.hide();
            }
            modalEl.classList.remove('show');
            modalEl.style.display = 'none';
            modalEl.setAttribute('aria-hidden', 'true');
        }
        document.querySelectorAll('.modal-backdrop').forEach(el => el.remove());
        document.body.classList.remove('modal-open');
        document.body.style.removeProperty('overflow');
        document.body.style.removeProperty('padding-right');
    }

    function applyOptimisticUi(form) {
        if (form.classList.contains('dc-delete-form')) {
            const target = form.closest('.demarche-item, .dc-piece-row, .dc-question-card');
            if (target) target.style.display = 'none';
            return;
        }

        const methodInput = form.querySelector('input[name="_method"]');
        const method = methodInput ? methodInput.value.toUpperCase() : 'POST';

        if (method === 'PUT') {
            const actionId = form.action.split('/').pop();
            if (form.id === 'form-edit') {
                const editBtn = document.querySelector(`[data-edit="${actionId}"]`);
                const card = editBtn?.closest('.demarche-item');
                if (card) {
                    const titre = form.querySelector('[name="titre"]')?.value?.trim();
                    const desc = form.querySelector('[name="description_courte"]')?.value?.trim();
                    const titleEl = card.querySelector('.dc-dem-card-title');
                    if (titleEl && titre) titleEl.textContent = titre;
                    const descEl = titleEl?.nextElementSibling;
                    if (descEl && desc) descEl.textContent = desc;
                }
            } else if (form.id === 'editPieceForm') {
                const editBtn = document.querySelector(`.dc-piece-row button[data-id="${actionId}"]`);
                const row = editBtn?.closest('.dc-piece-row');
                if (row) {
                    const titre = form.querySelector('[name="titre"]')?.value?.trim();
                    const cat = form.querySelector('[name="categorie_nom"]')?.value?.trim();
                    const titleEl = row.querySelector('td:first-child p');
                    if (titleEl && titre) titleEl.textContent = titre;
                    const catEl = row.querySelector('.chip-cat');
                    if (catEl && cat) catEl.textContent = cat;
                }
            } else if (form.id === 'editQuestionForm') {
                const editBtn = document.querySelector(`.dc-question-card button[data-id="${actionId}"]`);
                const card = editBtn?.closest('.dc-question-card');
                if (card) {
                    const libelle = form.querySelector('[name="libelle"]')?.value?.trim();
                    const titleEl = card.querySelector('h3');
                    if (titleEl && libelle) titleEl.textContent = libelle;
                }
            }
            return;
        }

        if (method === 'POST') {
            const titre = form.querySelector('[name="titre"]')?.value?.trim();
            const libelle = form.querySelector('[name="libelle"]')?.value?.trim();

            const demGrid = document.getElementById('dc-demarches-grid');
            if (demGrid && titre) {
                const col = document.createElement('div');
                col.className = 'col-12 col-md-6 col-xl-4 demarche-item';
                col.innerHTML = `<article class="dc-dem-card" style="opacity:0.75;"><h3 class="dc-dem-card-title">${titre.replace(/</g, '&lt;')}</h3><p style="font-size:13px;color:var(--muted-foreground);margin:8px 0 0;">Enregistrement…</p></article>`;
                demGrid.appendChild(col);
                return;
            }

            const piecesTbody = document.getElementById('dc-pieces-tbody');
            if (piecesTbody && titre) {
                const tr = document.createElement('tr');
                tr.className = 'dc-piece-row';
                tr.style.opacity = '0.75';
                tr.innerHTML = `<td colspan="5" style="padding:15px 20px;font-weight:500;">${titre.replace(/</g, '&lt;')} <span style="font-size:12px;color:var(--muted-foreground);margin-left:8px;">Enregistrement…</span></td>`;
                piecesTbody.appendChild(tr);
                const emptyRow = document.getElementById('dc-empty-demarche-row');
                if (emptyRow) emptyRow.style.display = 'none';
                return;
            }

            const qContainer = document.getElementById('dc-questions-container');
            if (qContainer && libelle) {
                const art = document.createElement('article');
                art.className = 'dc-question-card';
                art.style.opacity = '0.75';
                art.innerHTML = `<h3 class="font-display mb-0" style="font-size:22px;">${libelle.replace(/</g, '&lt;')}</h3><p style="font-size:13px;color:var(--muted-foreground);margin:6px 0 0;">Enregistrement…</p>`;
                qContainer.appendChild(art);
                const emptyMsg = document.getElementById('dc-empty-demarche-msg');
                if (emptyMsg) emptyMsg.style.display = 'none';
            }
        }
    }

    window.pjaxSubmitForm = async function (form) {
        const submitBtn = form.querySelector('button[type="submit"], input[type="submit"]');
        if (submitBtn) submitBtn.disabled = true;

        pjaxBusy = true;
        cleanupOpenModals(form);
        applyOptimisticUi(form);
        const showedOptimisticToast = showOptimisticToast(form);
        pjaxCache.clear();

        try {
            const res = await fetch(form.action, {
                method: 'POST',
                body: new FormData(form),
                credentials: 'same-origin',
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            });
            if (!res.ok) throw new Error('fallback');

            const finalUrl = res.url ? normalizeAdminUrl(res.url) : normalizeAdminUrl(window.location.href);
            const html = await res.text();
            const doc = new DOMParser().parseFromString(html, 'text/html');

            if (!applyPjaxDocument(doc, finalUrl, 'replace')) {
                window.location.href = res.url || window.location.href;
                return;
            }

            updateSidebarActive(finalUrl);
            pjaxCache.set(finalUrl, html);
            showPjaxFlash(doc, showedOptimisticToast);
        } catch (e) {
            form.submit();
        } finally {
            pjaxBusy = false;
            if (submitBtn) submitBtn.disabled = false;
        }
    };

    // Intercepter les clics sur le sidebar et le logo admin
    document.querySelectorAll('.sb-menu-btn, .sb-logo-btn').forEach(btn => {
        const href = btn.getAttribute('href');
        if (!href || href === '#') return;

        btn.addEventListener('click', (e) => {
            if (e.metaKey || e.ctrlKey || e.shiftKey || e.altKey || e.button !== 0) return;
            e.preventDefault();
            const urlKey = normalizeAdminUrl(href);
            if (urlKey === normalizeAdminUrl(window.location.href)) return;
            pjaxNavigate(href, true);
        });

        btn.addEventListener('pointerenter', () => {
            if (pjaxBusy) return;
            fetchAdminPage(normalizeAdminUrl(href)).catch(() => {});
        }, { passive: true });
    });

    // Support bouton Précédent / Suivant du navigateur
    window.addEventListener('popstate', () => {
        pjaxNavigate(window.location.href, false);
    });

    pjaxCache.set(normalizeAdminUrl(window.location.href), document.documentElement.outerHTML);

    // Intercepter les formulaires CRUD (ajout / modification) dans main.sb-inset pour mise à jour instantanée
    document.addEventListener('submit', (e) => {
        const form = e.target;
        if (!(form instanceof HTMLFormElement)) return;
        pjaxCache.clear();
        if (
            form.method.toUpperCase() === 'POST'
            && form.closest('main.sb-inset')
            && !form.classList.contains('dc-delete-form')
            && !form.hasAttribute('data-no-pjax')
        ) {
            e.preventDefault();
            window.pjaxSubmitForm(form);
        }
    });
});
</script>

<div id="pjax-scripts">@stack('scripts')</div>
</body>
</html>
