<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Sistema') — {{ config('app.name') }}</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        /* ── Base ── */
        html, body { height: 100%; }
        body {
            background-color: #f4f3ef;
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            font-size: .875rem;
        }

        /* ── Sidebar ── */
        .sidebar {
            position: fixed;
            top: 0; left: 0;
            width: 260px;
            height: 100vh;
            background-color: #1c1c2e;
            background-image:
                linear-gradient(rgba(20,20,40,.85), rgba(20,20,40,.92)),
                url('https://images.unsplash.com/photo-1506905925346-21bda4d32df4?w=600&q=60');
            background-size: cover;
            background-position: center;
            display: flex;
            flex-direction: column;
            z-index: 1030;
            overflow-y: auto;
        }
        .sidebar-brand {
            padding: 1.25rem 1.5rem 1rem;
            border-bottom: 1px solid rgba(255,255,255,.12);
        }
        .sidebar-brand a {
            color: #fff;
            text-decoration: none;
            font-size: 1rem;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            display: flex;
            align-items: center;
            gap: .6rem;
        }
        .sidebar-brand .brand-icon {
            width: 34px; height: 34px;
            background: rgba(255,255,255,.15);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 1rem;
        }
        .sidebar-user {
            padding: 1rem 1.5rem .75rem;
            display: flex;
            align-items: center;
            gap: .75rem;
            border-bottom: 1px solid rgba(255,255,255,.1);
        }
        .sidebar-user .avatar {
            width: 40px; height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg,#f093fb,#f5576c);
            display: flex; align-items: center; justify-content: center;
            font-size: 1rem;
            color: #fff;
            font-weight: 700;
            flex-shrink: 0;
        }
        .sidebar-user .user-info small { color: rgba(255,255,255,.5); font-size: .72rem; }
        .sidebar-user .user-name { color: #fff; font-size: .82rem; font-weight: 600; line-height: 1.2; }
        .sidebar-nav { padding: .75rem 0; flex: 1; }
        .sidebar-nav .nav-label {
            padding: .6rem 1.5rem .3rem;
            color: rgba(255,255,255,.4);
            font-size: .65rem;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
        }
        .sidebar-nav .nav-link {
            display: flex;
            align-items: center;
            gap: .75rem;
            padding: .6rem 1.5rem;
            color: rgba(255,255,255,.65);
            font-size: .8rem;
            font-weight: 500;
            text-decoration: none;
            letter-spacing: .3px;
            transition: all .2s;
            border-left: 3px solid transparent;
            margin: .05rem 0;
        }
        .sidebar-nav .nav-link:hover {
            color: #fff;
            background: rgba(255,255,255,.07);
            border-left-color: rgba(255,255,255,.3);
        }
        .sidebar-nav .nav-link.active {
            color: #fff;
            background: rgba(255,255,255,.12);
            border-left-color: #e91e63;
        }
        .sidebar-nav .nav-link .nav-icon {
            width: 32px; height: 32px;
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            font-size: .9rem;
            background: rgba(255,255,255,.1);
            flex-shrink: 0;
            transition: background .2s;
        }
        .sidebar-nav .nav-link.active .nav-icon { background: #e91e63; }
        .sidebar-nav .nav-link:hover .nav-icon  { background: rgba(255,255,255,.15); }
        .sidebar-footer {
            padding: 1rem 1.5rem;
            border-top: 1px solid rgba(255,255,255,.1);
        }
        .sidebar-footer .upgrade-btn {
            display: flex; align-items: center; gap: .6rem;
            color: rgba(255,255,255,.65);
            text-decoration: none;
            font-size: .78rem;
            font-weight: 500;
            padding: .5rem .75rem;
            border-radius: .5rem;
            background: rgba(255,255,255,.07);
            transition: all .2s;
        }
        .sidebar-footer .upgrade-btn:hover { background: rgba(255,255,255,.13); color: #fff; }

        /* ── Topbar ── */
        .topbar {
            position: fixed;
            top: 0; left: 260px; right: 0;
            height: 56px;
            background: rgba(255,255,255,.97);
            backdrop-filter: blur(6px);
            border-bottom: 1px solid rgba(0,0,0,.08);
            display: flex;
            align-items: center;
            padding: 0 1.5rem;
            z-index: 1020;
            gap: 1rem;
        }
        .topbar-title {
            font-size: .95rem;
            font-weight: 600;
            color: #333;
            flex: 1;
        }
        .topbar-title .breadcrumb { margin: 0; font-size: .78rem; }
        .topbar-title .breadcrumb-item.active { color: #888; }
        .topbar-actions { display: flex; align-items: center; gap: .5rem; }
        .topbar-actions .nav-link {
            color: #555;
            font-size: .82rem;
            padding: .25rem .6rem;
            border-radius: .375rem;
            transition: background .15s;
        }
        .topbar-actions .nav-link:hover { background: #f0f0f0; color: #222; }
        .topbar-sep { width: 1px; height: 20px; background: #ddd; }

        /* ── Main content ── */
        .main-content {
            margin-left: 260px;
            margin-top: 56px;
            padding: 1.75rem 1.75rem 3rem;
            min-height: calc(100vh - 56px);
        }

        /* ── Cards ── */
        .card {
            border: none;
            border-radius: .75rem;
            box-shadow: 0 1px 4px rgba(0,0,0,.08), 0 2px 12px rgba(0,0,0,.05);
        }
        .card-header {
            background: transparent;
            border-bottom: 1px solid rgba(0,0,0,.06);
            padding: 1rem 1.25rem .75rem;
            font-size: .82rem;
            font-weight: 700;
            color: #555;
            text-transform: uppercase;
            letter-spacing: .7px;
        }
        .stat-card {
            padding: 1.1rem 1.25rem .9rem;
            position: relative;
        }
        .stat-card .stat-label {
            font-size: .72rem;
            color: #999;
            text-transform: uppercase;
            letter-spacing: .7px;
            font-weight: 600;
        }
        .stat-card .stat-value {
            font-size: 1.7rem;
            font-weight: 700;
            color: #333;
            line-height: 1.2;
        }
        .stat-card .stat-icon {
            position: absolute;
            top: 1rem; right: 1.25rem;
            width: 52px; height: 52px;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.4rem;
        }
        .stat-card .stat-footer {
            margin-top: .6rem;
            padding-top: .6rem;
            border-top: 1px solid rgba(0,0,0,.05);
            font-size: .72rem;
            color: #aaa;
        }
        .stat-card .stat-footer a { color: inherit; text-decoration: none; }
        .stat-card .stat-footer a:hover { color: #555; }

        /* ── Table ── */
        .table th {
            font-size: .72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .7px;
            color: #999;
            border-top: none;
            padding: .75rem 1rem;
        }
        .table td { padding: .75rem 1rem; vertical-align: middle; }
        .table tbody tr:hover { background: #fafafa; }

        /* ── Alerts ── */
        .alert { border: none; border-radius: .6rem; font-size: .83rem; }

        /* ── Form controls ── */
        .form-control, .form-select {
            border-radius: .5rem;
            border-color: #e0e0e0;
            font-size: .83rem;
        }
        .form-control:focus, .form-select:focus {
            border-color: #e91e63;
            box-shadow: 0 0 0 .2rem rgba(233,30,99,.15);
        }
        .btn { border-radius: .5rem; font-size: .82rem; font-weight: 500; }
        .btn-primary { background-color: #e91e63; border-color: #e91e63; }
        .btn-primary:hover { background-color: #c2185b; border-color: #c2185b; }
        .form-label { font-weight: 600; font-size: .8rem; color: #555; }

        /* ── Responsive sidebar toggle ── */
        @media (max-width: 767.98px) {
            .sidebar { transform: translateX(-260px); transition: transform .3s; }
            .sidebar.show { transform: translateX(0); }
            .topbar { left: 0; }
            .main-content { margin-left: 0; }
        }
    </style>
    @stack('styles')
</head>
<body>

@auth
{{-- ═══ SIDEBAR ═══ --}}
<aside class="sidebar" id="sidebar">
    <div class="sidebar-brand">
        <a href="{{ route('dashboard') }}">
            <span class="brand-icon"><i class="bi bi-bank"></i></span>
            {{ config('app.name') }}
        </a>
    </div>

    <div class="sidebar-user">
        <div class="avatar">{{ strtoupper(substr(Auth::user()->name,0,1)) }}</div>
        <div class="user-info">
            <div class="user-name">{{ Auth::user()->name }}</div>
            <small>Online</small>
        </div>
    </div>

    <nav class="sidebar-nav">
        <div class="nav-label">Principal</div>
        <a href="{{ route('dashboard') }}"
           class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <span class="nav-icon"><i class="bi bi-speedometer2"></i></span>
            Dashboard
        </a>

        <div class="nav-label mt-2">Cadastros</div>
        <a href="{{ route('clientes.index') }}"
           class="nav-link {{ request()->routeIs('clientes.*') ? 'active' : '' }}">
            <span class="nav-icon"><i class="bi bi-people"></i></span>
            Clientes
        </a>
        <a href="{{ route('dre-clientes.index') }}"
           class="nav-link {{ request()->routeIs('dre-clientes.*') ? 'active' : '' }}">
            <span class="nav-icon"><i class="bi bi-file-earmark-bar-graph"></i></span>
            DRE Clientes
        </a>
        <a href="{{ route('cnaes.index') }}"
           class="nav-link {{ request()->routeIs('cnaes.*') ? 'active' : '' }}">
            <span class="nav-icon"><i class="bi bi-building-gear"></i></span>
            CNAEs
        </a>
        <a href="{{ route('regimes.index') }}"
           class="nav-link {{ request()->routeIs('regimes.*') ? 'active' : '' }}">
            <span class="nav-icon"><i class="bi bi-receipt-cutoff"></i></span>
            Regimes
        </a>

        <div class="nav-label mt-2">Tributação</div>
        <a href="{{ route('simples-nacional.index') }}"
           class="nav-link {{ request()->routeIs('simples-nacional.*') ? 'active' : '' }}">
            <span class="nav-icon"><i class="bi bi-calculator"></i></span>
            Simples Nacional
        </a>
    </nav>

    <div class="sidebar-footer">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="upgrade-btn w-100 border-0 bg-transparent text-start">
                <i class="bi bi-box-arrow-left fs-5"></i>
                Sair do Sistema
            </button>
        </form>
    </div>
</aside>

{{-- ═══ TOPBAR ═══ --}}
<header class="topbar">
    <button class="btn btn-sm btn-outline-secondary d-md-none me-2 p-1 lh-1"
            onclick="document.getElementById('sidebar').classList.toggle('show')">
        <i class="bi bi-list fs-5"></i>
    </button>

    <div class="topbar-title">
        <span>@yield('title', 'Dashboard')</span>
        <nav aria-label="breadcrumb" class="d-none d-sm-block">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" class="text-decoration-none text-muted">Home</a></li>
                <li class="breadcrumb-item active">@yield('title', 'Dashboard')</li>
            </ol>
        </nav>
    </div>

    <div class="topbar-actions">
        <a href="{{ route('dashboard') }}" class="nav-link" title="Dashboard">
            <i class="bi bi-house"></i>
        </a>
        <div class="topbar-sep"></div>
        <span class="nav-link">
            <i class="bi bi-person-circle me-1"></i>
            <span class="d-none d-sm-inline">{{ Auth::user()->name }}</span>
        </span>
        <div class="topbar-sep"></div>
        <form method="POST" action="{{ route('logout') }}" class="d-inline">
            @csrf
            <button type="submit" class="nav-link border-0 bg-transparent text-danger" title="Sair">
                <i class="bi bi-box-arrow-right me-1"></i>
                <span class="d-none d-sm-inline">Sair</span>
            </button>
        </form>
    </div>
</header>
@endauth

{{-- ═══ MAIN CONTENT ═══ --}}
<div class="{{ auth()->check() ? 'main-content' : 'container py-5' }}">

    @if(session('sucesso'))
    <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2 mb-4" role="alert">
        <i class="bi bi-check-circle-fill text-success fs-5"></i>
        <span>{{ session('sucesso') }}</span>
        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
    </div>
    @endif

    @if(session('erro'))
    <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2 mb-4" role="alert">
        <i class="bi bi-exclamation-triangle-fill text-danger fs-5"></i>
        <span>{{ session('erro') }}</span>
        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
    </div>
    @endif

    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
