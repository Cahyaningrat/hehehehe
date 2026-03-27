<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Projects')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:opsz,wght@9..40,300;9..40,400;9..40,500;9..40,600&display=swap" rel="stylesheet">

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('img/logo.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('img/logo.png') }}">

    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --accent:         #2DD4BF;
            --accent-dark:    #14B8A6;
            --sidebar-bg:     #ffffff;
            --page-bg:        #F3F4F6;
            --card-bg:        #ffffff;
            --text-1:         #111827;
            --text-2:         #6B7280;
            --text-3:         #9CA3AF;
            --border:         #E5E7EB;
            --sidebar-w:      240px;
            --r:              10px;
        }

        html, body { height: 100%; }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--page-bg);
            color: var(--text-1);
            display: flex;
            min-height: 100vh;
        }

        /* ════════════════════════════════
           SIDEBAR
        ════════════════════════════════ */
        .sidebar {
            width: var(--sidebar-w);
            background: var(--sidebar-bg);
            border-right: 1px solid var(--border);
            display: flex;
            flex-direction: column;
            position: fixed;
            inset: 0 auto 0 0;
            z-index: 50;
        }

        /* Logo */
        .sb-logo {
            display: flex;
            align-items: center;
            gap: 9px;
            padding: 17px 16px;
            font-size: 15px;
            font-weight: 600;
            letter-spacing: -.2px;
            border-bottom: 1px solid var(--border);
            flex-shrink: 0;
        }

        .sb-logo-icon {
            width: 32px; height: 32px;
            border-radius: 6px;
            display: flex; align-items: center; justify-content: center;
            overflow: hidden;
            flex-shrink: 0;
        }
        .sb-logo-icon img {
            width: 26px; height: 26px;
            object-fit: contain;
        }

        /* Nav */
        .sb-nav {
            flex: 1;
            padding: 8px 0;
            overflow-y: auto;
        }
        .sb-nav::-webkit-scrollbar { width: 0; }

        .sb-link {
            display: flex;
            align-items: center;
            gap: 9px;
            padding: 8px 16px;
            font-size: 13.5px;
            font-weight: 400;
            color: var(--text-2);
            text-decoration: none;
            transition: background .12s, color .12s;
            cursor: pointer;
            user-select: none;
            white-space: nowrap;
        }
        .sb-link svg { width: 16px; height: 16px; flex-shrink: 0; }
        .sb-link:hover  { background: #F9FAFB; color: var(--text-1); }
        .sb-link.active { background: #F3F4F6; color: var(--text-1); font-weight: 500; }

        .sb-chevron {
            margin-left: auto;
            width: 14px; height: 14px;
            flex-shrink: 0;
            transition: transform .2s;
        }
        .sb-chevron.open { transform: rotate(180deg); }

        .sb-sub .sb-link {
            padding-left: 42px;
            font-size: 13px;
        }

        .sb-divider {
            height: 1px;
            background: var(--border);
            margin: 6px 0;
        }

        /* Footer */
        .sb-footer {
            border-top: 1px solid var(--border);
            padding: 12px 14px;
            flex-shrink: 0;
        }

        .sb-user {
            display: flex;
            align-items: center;
            gap: 9px;
        }

        .sb-avatar {
            width: 30px; height: 30px;
            border-radius: 50%;
            overflow: hidden;
            flex-shrink: 0;
        }
        .sb-avatar img { width: 100%; height: 100%; object-fit: cover; }

        .sb-uname  { font-size: 12.5px; font-weight: 500; line-height: 1.3; }
        .sb-uemail { font-size: 10.5px; color: var(--text-3); line-height: 1.3; }

        /* ════════════════════════════════
           MAIN
        ════════════════════════════════ */
        .main {
            margin-left: var(--sidebar-w);
            flex: 1;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* Page header row */
        .pg-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            padding: 26px 28px 0;
            gap: 12px;
            flex-wrap: wrap;
        }

        .pg-title    { font-size: 21px; font-weight: 600; letter-spacing: -.3px; }
        .pg-subtitle { font-size: 12.5px; color: var(--text-3); margin-top: 3px; }

        /* Toolbar */
        .toolbar {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        /* Project Selector */
        .project-selector {
            display: flex;
            align-items: center;
            gap: 10px;
            background: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 5px 10px;
        }
        .project-selector label {
            font-size: 12px;
            color: var(--text-2);
        }
        .project-selector select {
            border: none;
            background: transparent;
            font-family: 'DM Sans', sans-serif;
            font-size: 13px;
            color: var(--text-1);
            padding: 5px 24px 5px 8px;
            cursor: pointer;
            outline: none;
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%236B7280' stroke-width='2'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 8px center;
        }
        .clear-filter-btn {
            padding: 4px 10px;
            background: #F3F4F6;
            border: 1px solid var(--border);
            border-radius: 6px;
            font-size: 11px;
            cursor: pointer;
            transition: all 0.15s;
        }
        .clear-filter-btn:hover {
            background: #E5E7EB;
            border-color: #9CA3AF;
        }

        .search-wrap {
            display: flex; align-items: center; gap: 7px;
            background: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 7px 12px;
            width: 220px;
            transition: border-color .15s;
        }
        .search-wrap:focus-within { border-color: var(--accent); }
        .search-wrap svg { width: 14px; height: 14px; color: var(--text-3); flex-shrink: 0; }
        .search-wrap input {
            border: none; outline: none;
            font-family: 'DM Sans', sans-serif;
            font-size: 13px;
            color: var(--text-1);
            background: transparent;
            width: 100%;
        }
        .search-wrap input::placeholder { color: var(--text-3); }

        .btn-new {
            display: inline-flex; align-items: center; gap: 5px;
            background: var(--accent);
            color: #fff;
            border: none;
            border-radius: 8px;
            padding: 8px 14px;
            font-family: 'DM Sans', sans-serif;
            font-size: 13.5px;
            font-weight: 500;
            cursor: pointer;
            text-decoration: none;
            white-space: nowrap;
            transition: background .15s;
        }
        .btn-new:hover { background: var(--accent-dark); }
        .btn-new svg { width: 15px; height: 15px; }

        /* Filter Info Bar */
        .filter-info {
            margin: 0 28px 16px 28px;
            padding: 10px 16px;
            background: #F3F4F6;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
        }
        .filter-info span {
            font-size: 13px;
            color: var(--text-2);
        }
        .filter-info strong {
            color: var(--text-1);
            margin-left: 5px;
        }
        .filter-info a {
            font-size: 12px;
            color: #6366F1;
            text-decoration: none;
            padding: 4px 8px;
            border-radius: 6px;
            transition: background 0.2s;
        }
        .filter-info a:hover {
            background: #EEF0FF;
        }

        /* ════════════════════════════════
           TABS
        ════════════════════════════════ */
        .tabs-bar {
            padding: 18px 28px 0;
        }

        .tabs {
            display: flex;
            border-bottom: 1.5px solid var(--border);
            gap: 4px;
            flex-wrap: wrap;
        }

        .tab {
            padding: 7px 14px 10px;
            font-family: 'DM Sans', sans-serif;
            font-size: 13.5px;
            font-weight: 400;
            color: var(--text-2);
            background: none; border: none;
            border-bottom: 2px solid transparent;
            margin-bottom: -1.5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: color .12s;
        }
        .tab:hover  { color: var(--text-1); }
        .tab.active { color: var(--text-1); font-weight: 600; border-bottom-color: var(--text-1); }

        /* ════════════════════════════════
           CONTENT AREA
        ════════════════════════════════ */
        .pg-body { padding: 20px 28px 32px; }

        /* ════════════════════════════════
           PROJECT GRID
        ════════════════════════════════ */
        .cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(275px, 1fr));
            gap: 14px;
        }

        /* ════════════════════════════════
           PROJECT CARD
        ════════════════════════════════ */
        .card {
            background: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: var(--r);
            padding: 18px 18px 16px;
            transition: box-shadow .18s, transform .18s;
            cursor: pointer;
        }
        .card:hover {
            box-shadow: 0 4px 18px rgba(0,0,0,.07);
            transform: translateY(-1px);
        }

        .card-top {
            display: flex; align-items: flex-start;
            justify-content: space-between; gap: 10px;
        }

        .card-id { display: flex; align-items: flex-start; gap: 11px; flex: 1; min-width: 0; }

        .card-icon {
            width: 34px; height: 34px; border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            font-size: 14px; font-weight: 700;
            flex-shrink: 0;
        }
        .ic-blue   { background: #DBEAFE; color: #1D4ED8; }
        .ic-teal   { background: #CCFBF1; color: #0F766E; }
        .ic-yellow { background: #FEF3C7; color: #92400E; }
        .ic-purple { background: #EDE9FE; color: #6D28D9; }
        .ic-pink   { background: #FCE7F3; color: #9D174D; }

        .card-meta-title {
            font-size: 14px; font-weight: 600;
            white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
        }
        .card-meta-desc { font-size: 12px; color: var(--text-3); margin-top: 2px; }

        /* kebab menu */
        .card-menu-btn {
            background: none; border: none;
            cursor: pointer; color: var(--text-3);
            padding: 2px 4px; border-radius: 4px;
            flex-shrink: 0; line-height: 0;
            position: relative;
        }
        .card-menu-btn:hover { background: #F3F4F6; color: var(--text-1); }

        .card-dropdown {
            position: absolute; right: 0; top: calc(100% + 4px);
            background: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: 8px;
            box-shadow: 0 6px 20px rgba(0,0,0,.1);
            min-width: 140px; z-index: 200;
            display: none; overflow: hidden;
        }
        .card-dropdown.open { display: block; }

        .card-dropdown a,
        .card-dropdown button {
            display: flex; align-items: center; gap: 7px;
            padding: 8px 13px;
            font-family: 'DM Sans', sans-serif;
            font-size: 12.5px;
            color: var(--text-2);
            text-decoration: none;
            background: none; border: none;
            width: 100%; cursor: pointer;
            transition: background .1s;
        }
        .card-dropdown a:hover,
        .card-dropdown button:hover { background: #F9FAFB; color: var(--text-1); }
        .card-dropdown .dd-danger { color: #EF4444; }
        .card-dropdown .dd-danger:hover { background: #FEF2F2; color: #DC2626; }

        /* Progress */
        .card-progress { margin: 14px 0 0; }
        .prog-row {
            display: flex; justify-content: space-between; align-items: center;
            margin-bottom: 7px;
        }
        .prog-label { font-size: 12px; color: var(--text-2); }
        .prog-pct   { font-size: 12.5px; font-weight: 600; }

        .prog-track {
            height: 5px; background: #F3F4F6; border-radius: 99px; overflow: hidden;
        }
        .prog-fill { height: 100%; border-radius: 99px; }
        .pf-blue   { background: #3B82F6; }
        .pf-teal   { background: #2DD4BF; }
        .pf-yellow { background: #F59E0B; }
        .pf-purple { background: #8B5CF6; }
        .pf-pink   { background: #EC4899; }

        /* Card footer */
        .card-foot {
            display: flex; align-items: center;
            justify-content: space-between;
            margin-top: 13px;
        }
        .card-tasks { font-size: 12px; color: var(--text-2); }
        .card-right { display: flex; align-items: center; gap: 9px; }

        .card-due {
            display: flex; align-items: center; gap: 4px;
            font-size: 11.5px; color: var(--text-3);
        }
        .card-due svg { width: 12px; height: 12px; }

        .avatars { display: flex; align-items: center; }
        .av {
            width: 20px; height: 20px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 8px; font-weight: 700;
            border: 1.5px solid var(--card-bg);
            margin-left: -5px; text-transform: uppercase;
        }
        .av:first-child { margin-left: 0; }
        .av-blue   { background: #3B82F6; color: #fff; }
        .av-purple { background: #8B5CF6; color: #fff; }
        .av-pink   { background: #EC4899; color: #fff; }
        .av-green  { background: #10B981; color: #fff; }
        .av-amber  { background: #F59E0B; color: #fff; }
        .av-indigo { background: #6366F1; color: #fff; }
        .av-gray   { background: #E5E7EB; color: var(--text-2); }

        /* ════════════════════════════════
           EMPTY STATE
        ════════════════════════════════ */
        .empty-box {
            background: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: var(--r);
            padding: 60px 40px;
            text-align: center;
        }
        .empty-box p { font-size: 14px; color: var(--text-3); margin-bottom: 18px; }
        .btn-outline {
            display: inline-flex; align-items: center; gap: 6px;
            background: var(--card-bg);
            color: var(--text-1);
            border: 1.5px solid var(--border);
            border-radius: 8px; padding: 8px 18px;
            font-family: 'DM Sans', sans-serif;
            font-size: 13.5px; font-weight: 500;
            cursor: pointer; transition: border-color .15s;
        }
        .btn-outline:hover { border-color: var(--text-2); }

        /* ════════════════════════════════
           FLASH
        ════════════════════════════════ */
        .flash {
            margin: 14px 28px 0;
            padding: 9px 14px;
            border-radius: 7px;
            font-size: 13px;
        }
        .flash-ok  { background: #D1FAE5; color: #065F46; border: 1px solid #6EE7B7; }
        .flash-err { background: #FEE2E2; color: #991B1B; border: 1px solid #FCA5A5; }
    </style>

    @stack('styles')
</head>
<body>

    @include('components.sidebar')

    <div class="main">

        @if(session('success'))
            <div class="flash flash-ok">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="flash flash-err">{{ session('error') }}</div>
        @endif

        {{-- Filter Info Bar (if project selected) --}}
        @if(session('selected_project_id'))
            @php
                $selectedProject = $globalProjects->firstWhere('id', session('selected_project_id'));
            @endphp
        @endif

        @yield('content')
    </div>

    {{-- Global JS --}}
    <script>
    /* ── Dropdown cards ─────────────────────────── */
    document.addEventListener('click', function (e) {
        var btn = e.target.closest('.card-menu-btn');
        if (btn) {
            e.stopPropagation();
            var dd = btn.querySelector('.card-dropdown');
            var open = dd.classList.contains('open');
            document.querySelectorAll('.card-dropdown.open')
                    .forEach(function(d){ d.classList.remove('open'); });
            if (!open) dd.classList.add('open');
            return;
        }
        document.querySelectorAll('.card-dropdown.open')
                .forEach(function(d){ d.classList.remove('open'); });
    });

    /* ── Card click → navigate ──────────────────── */
    document.addEventListener('click', function (e) {
        var card = e.target.closest('.card[data-href]');
        if (!card) return;
        if (e.target.closest('.card-menu-btn') || e.target.closest('.card-dropdown') || e.target.closest('form')) return;
        window.location.href = card.dataset.href;
    });

    /* ── Delete confirm ─────────────────────────── */
    document.addEventListener('submit', function (e) {
        var form = e.target.closest('.del-form');
        if (!form) return;
        var card = form.closest('.card');
        var name = card ? card.querySelector('.card-meta-title').textContent.trim() : 'project ini';
        if (!confirm('Hapus project "' + name + '"?')) e.preventDefault();
    });

    /* ── Sidebar accordion ──────────────────────── */
    function toggleAcc(id) {
        var sub = document.getElementById(id);
        var chv = document.getElementById('chv-' + id);
        var open = sub.style.display === 'block';
        sub.style.display = open ? 'none' : 'block';
        if (chv) chv.classList.toggle('open', !open);
    }

    /* ── Search filter ──────────────────────────── */
    function filterCards(val) {
        var q = val.toLowerCase();
        document.querySelectorAll('.cards-grid .card').forEach(function (card) {
            var t = card.querySelector('.card-meta-title').textContent.toLowerCase();
            var d = card.querySelector('.card-meta-desc');
            var dd = d ? d.textContent.toLowerCase() : '';
            card.style.display = (t.includes(q) || dd.includes(q)) ? '' : 'none';
        });
    }

    /* ── Project selector handler ───────────────── */
    document.addEventListener('DOMContentLoaded', function() {
        const projectSelect = document.getElementById('global-project-filter');
        if (projectSelect) {
            projectSelect.addEventListener('change', function() {
                const projectId = this.value;
                let url = new URL(window.location.href);

                if (projectId) {
                    url.searchParams.set('project_id', projectId);
                } else {
                    url.searchParams.delete('project_id');
                }

                window.location.href = url.toString();
            });
        }
    });
    </script>

    @stack('scripts')
</body>
</html>