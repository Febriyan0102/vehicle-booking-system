<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — VehicleFleet</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap">

    <style>
        :root {
            --sb-w: 260px;
            --primary: #1e3a5f;
            --primary-l: #2d5a9e;
            --accent: #f0a500;
            --sb-bg: #0f2340;
            --sb-text: #94b3cc;
            --sb-hover: rgba(255,255,255,.07);
            --sb-active: #2d5a9e;
        }
        *, *::before, *::after { box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: #f0f4f8; min-height: 100vh; margin: 0; }

        /* ── Sidebar ── */
        #sidebar {
            width: var(--sb-w); background: var(--sb-bg);
            position: fixed; top: 0; left: 0; height: 100vh;
            overflow-y: auto; overflow-x: hidden;
            transition: width .25s ease, transform .25s ease;
            z-index: 1040; display: flex; flex-direction: column;
        }
        #sidebar::-webkit-scrollbar { width: 4px; }
        #sidebar::-webkit-scrollbar-thumb { background: rgba(255,255,255,.1); border-radius: 4px; }

        .sb-brand { padding: 1.25rem 1rem; border-bottom: 1px solid rgba(255,255,255,.08); flex-shrink: 0; }
        .sb-brand .logo-box { width:40px;height:40px;background:var(--accent);border-radius:.6rem;display:grid;place-items:center;flex-shrink:0; }
        .sb-brand .app-name { color:#fff;font-weight:700;font-size:.95rem;line-height:1.2; }
        .sb-brand .app-sub  { color:var(--accent);font-size:.7rem; }

        .sb-section { color:rgba(255,255,255,.3);font-size:.62rem;font-weight:700;letter-spacing:.1em;text-transform:uppercase; padding:.75rem 1.1rem .25rem; white-space:nowrap;overflow:hidden; }

        #sidebar .nav-link {
            color: var(--sb-text); padding: .55rem 1rem;
            display: flex; align-items: center; gap: .6rem;
            border-radius: .4rem; margin: .1rem .6rem;
            font-size: .84rem; font-weight: 500;
            transition: background .15s, color .15s;
            white-space: nowrap; overflow: hidden;
        }
        #sidebar .nav-link .bi { font-size: 1rem; width: 1.1rem; text-align: center; flex-shrink: 0; }
        #sidebar .nav-link .link-text { overflow: hidden; text-overflow: ellipsis; }
        #sidebar .nav-link:hover  { background: var(--sb-hover); color: #fff; }
        #sidebar .nav-link.active { background: var(--sb-active); color: #fff; }

        .sb-user { padding: .85rem 1rem; border-top: 1px solid rgba(255,255,255,.08); margin-top: auto; flex-shrink: 0; }
        .sb-user .avatar { width:36px;height:36px;background:var(--primary-l);border-radius:50%;display:grid;place-items:center;flex-shrink:0; }

        /* ── Topbar ── */
        #topbar {
            height: 58px; margin-left: var(--sb-w);
            background: #fff; border-bottom: 1px solid #e2e8f0;
            position: sticky; top: 0; z-index: 1030;
            display: flex; align-items: center;
            padding: 0 1.5rem; gap: 1rem;
            transition: margin-left .25s;
        }

        /* ── Main ── */
        #main-content {
            margin-left: var(--sb-w); padding: 1.5rem;
            transition: margin-left .25s;
            min-height: calc(100vh - 58px);
        }

        /* ── Cards ── */
        .card { border: none; border-radius: .75rem; box-shadow: 0 1px 6px rgba(0,0,0,.06); }
        .card-header { background: #fff; border-bottom: 1px solid #f0f4f8; font-weight: 600; border-radius: .75rem .75rem 0 0 !important; }

        .stat-card { border-radius: .75rem; padding: 1.25rem 1.25rem 1rem; position: relative; overflow: hidden; color: #fff; }
        .stat-card .sc-icon { font-size: 2.8rem; opacity: .18; position: absolute; right: .8rem; top: 50%; transform: translateY(-50%); pointer-events: none; }
        .stat-card.sc-blue    { background: linear-gradient(135deg, #1e3a5f, #2d5a9e); }
        .stat-card.sc-green   { background: linear-gradient(135deg, #166534, #16a34a); }
        .stat-card.sc-orange  { background: linear-gradient(135deg, #b45309, #f0a500); }
        .stat-card.sc-red     { background: linear-gradient(135deg, #991b1b, #dc2626); }
        .stat-card.sc-purple  { background: linear-gradient(135deg, #5b21b6, #7c3aed); }
        .stat-card.sc-teal    { background: linear-gradient(135deg, #0f766e, #0d9488); }

        /* ── Table ── */
        .table-wrapper { overflow-x: auto; -webkit-overflow-scrolling: touch; }
        .table > :not(caption) > * > * { padding: .65rem .75rem; vertical-align: middle; }
        .table thead th { background:#f8fafc;color:#475569;font-size:.75rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;border-bottom:2px solid #e2e8f0;white-space:nowrap; }
        .table tbody tr:hover { background: #f8fafc; }

        /* ── Forms ── */
        .form-control:focus, .form-select:focus { box-shadow: 0 0 0 .2rem rgba(45,90,158,.2); border-color: var(--primary-l); }
        .form-label { font-weight: 600; font-size: .85rem; margin-bottom: .35rem; }

        /* ── Badges ── */
        .badge { font-size: .69rem; font-weight: 600; padding: .3em .6em; }

        /* ── Responsive ── */
        #sidebar-overlay { display:none;position:fixed;inset:0;background:rgba(0,0,0,.45);z-index:1039; }
        #sidebar-overlay.show { display: block; }

        @media (max-width: 991.98px) {
            #sidebar { transform: translateX(-100%); width: var(--sb-w) !important; }
            #sidebar.open { transform: translateX(0); }
            #topbar, #main-content { margin-left: 0 !important; }
        }

        /* ── Misc ── */
        .page-title { font-size: 1.1rem; font-weight: 700; color: #1e293b; }
        .breadcrumb { font-size: .78rem; }
        .section-divider { font-size: .75rem; font-weight: 700; text-transform: uppercase; letter-spacing: .06em; color: #94a3b8; border-bottom: 1px solid #e2e8f0; padding-bottom: .4rem; margin-bottom: .75rem; }
        .alert { font-size: .875rem; }
        ::-webkit-scrollbar { width:5px;height:5px; }
        ::-webkit-scrollbar-track { background:#f1f5f9; }
        ::-webkit-scrollbar-thumb { background:#cbd5e1;border-radius:99px; }
        .collapsed-label { display: none; }

        /* Sidebar collapsed (desktop) */
        #sidebar.collapsed { width: 64px; }
        #sidebar.collapsed .link-text,
        #sidebar.collapsed .sb-section,
        #sidebar.collapsed .sb-brand .app-name,
        #sidebar.collapsed .sb-brand .app-sub,
        #sidebar.collapsed .sb-user-info { display: none; }
        #sidebar.collapsed .sb-brand { justify-content: center; padding: 1rem .5rem; }
        #sidebar.collapsed .nav-link { justify-content: center; margin: .1rem .3rem; }
        #sidebar.collapsed .sb-user { justify-content: center; }
    </style>
    @stack('styles')
</head>
<body>

<div id="sidebar-overlay" onclick="closeSidebar()"></div>

{{-- ── SIDEBAR ── --}}
<aside id="sidebar">
    <div class="sb-brand d-flex align-items-center gap-2">
        <div class="logo-box"><i class="bi bi-truck fs-5 text-dark"></i></div>
        <div>
            <div class="app-name">VehicleFleet</div>
            <div class="app-sub">Nickel Mining Co.</div>
        </div>
    </div>

    <nav class="py-2 flex-grow-1">
        <span class="sb-section">Utama</span>
        <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2"></i><span class="link-text">Dashboard</span>
        </a>

        <span class="sb-section">Pemesanan</span>
        <a href="{{ route('bookings.index') }}" class="nav-link {{ request()->routeIs('bookings.index') ? 'active' : '' }}">
            <i class="bi bi-calendar2-check"></i><span class="link-text">Daftar Booking</span>
        </a>
        @if(auth()->user()->isAdmin())
        <a href="{{ route('bookings.create') }}" class="nav-link {{ request()->routeIs('bookings.create') ? 'active' : '' }}">
            <i class="bi bi-plus-circle"></i><span class="link-text">Buat Booking</span>
        </a>
        @endif

        @if(auth()->user()->isAdmin())
        <span class="sb-section">Master Data</span>
        <a href="{{ route('vehicles.index') }}" class="nav-link {{ request()->routeIs('vehicles.*') ? 'active' : '' }}">
            <i class="bi bi-car-front"></i><span class="link-text">Kendaraan</span>
        </a>
        <a href="{{ route('drivers.index') }}" class="nav-link {{ request()->routeIs('drivers.*') ? 'active' : '' }}">
            <i class="bi bi-person-badge"></i><span class="link-text">Driver</span>
        </a>
        <a href="{{ route('users.index') }}" class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
            <i class="bi bi-people"></i><span class="link-text">Pengguna</span>
        </a>
        @endif

        <span class="sb-section">Laporan</span>
        <a href="{{ route('reports.index') }}" class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}">
            <i class="bi bi-file-earmark-bar-graph"></i><span class="link-text">Laporan</span>
        </a>
        @if(auth()->user()->isAdmin())
        <a href="{{ route('activity-logs.index') }}" class="nav-link {{ request()->routeIs('activity-logs.*') ? 'active' : '' }}">
            <i class="bi bi-journal-text"></i><span class="link-text">Log Aktivitas</span>
        </a>
        @endif
    </nav>

    <div class="sb-user d-flex align-items-center gap-2">
        <div class="avatar"><i class="bi bi-person-fill text-white" style="font-size:.9rem"></i></div>
        <div class="flex-grow-1 sb-user-info" style="min-width:0">
            <div class="text-white fw-semibold text-truncate" style="font-size:.8rem">{{ auth()->user()->name }}</div>
            <div class="text-truncate" style="font-size:.7rem;color:var(--sb-text)">
                {{ ucfirst(auth()->user()->role) }}
                @if(auth()->user()->approver_level) · L{{ auth()->user()->approver_level }} @endif
            </div>
        </div>
        <form action="{{ route('logout') }}" method="POST" class="d-inline">
            @csrf
            <button type="submit" class="btn p-0 border-0" style="color:var(--sb-text)" title="Logout">
                <i class="bi bi-box-arrow-right fs-5"></i>
            </button>
        </form>
    </div>
</aside>

{{-- ── TOPBAR ── --}}
<header id="topbar">
    <button class="btn btn-sm btn-light border-0" id="toggleBtn" onclick="toggleSidebar()" aria-label="Menu">
        <i class="bi bi-list fs-5"></i>
    </button>
    <div class="flex-grow-1">
        <span class="page-title d-none d-sm-inline">@yield('page-title', 'Dashboard')</span>
    </div>

    @php
        $pending = \App\Models\Booking::whereIn('status', ['waiting_approval_1','waiting_approval_2'])->count();
    @endphp
    @if($pending > 0 && auth()->user()->isApprover())
    <a href="{{ route('bookings.index') }}" class="btn btn-sm btn-warning position-relative" title="{{ $pending }} booking menunggu approval">
        <i class="bi bi-bell-fill"></i>
        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size:.6rem">{{ $pending }}</span>
    </a>
    @endif

    <div class="d-flex align-items-center gap-2 ms-1">
        <div class="rounded-circle d-grid text-white fw-bold"
             style="width:34px;height:34px;display:grid;place-items:center;background:var(--primary);font-size:.78rem;flex-shrink:0">
            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
        </div>
        <div class="d-none d-md-block" style="line-height:1.2">
            <div style="font-size:.8rem;font-weight:600;color:#1e293b">{{ auth()->user()->name }}</div>
            <div style="font-size:.7rem;color:#94a3b8">{{ ucfirst(auth()->user()->role) }}</div>
        </div>
    </div>
</header>

{{-- ── MAIN ── --}}
<main id="main-content">
    @foreach(['success','error','warning','info'] as $type)
        @if(session($type))
        <div class="alert alert-{{ $type === 'error' ? 'danger' : $type }} alert-dismissible fade show d-flex gap-2 align-items-start mb-3" role="alert">
            <i class="bi bi-{{ $type === 'success' ? 'check-circle-fill' : ($type === 'error' ? 'exclamation-triangle-fill' : 'info-circle-fill') }} flex-shrink-0 mt-1"></i>
            <div>{{ session($type) }}</div>
            <button type="button" class="btn-close ms-auto p-1" data-bs-dismiss="alert"></button>
        </div>
        @endif
    @endforeach

    @yield('content')
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>

<script>
    const isMobile = () => window.innerWidth < 992;
    const sidebar  = document.getElementById('sidebar');
    const overlay  = document.getElementById('sidebar-overlay');
    const topbar   = document.getElementById('topbar');
    const main     = document.getElementById('main-content');
    const sbW      = getComputedStyle(document.documentElement).getPropertyValue('--sb-w').trim();

    function toggleSidebar() {
        if (isMobile()) {
            sidebar.classList.toggle('open');
            overlay.classList.toggle('show');
        } else {
            sidebar.classList.toggle('collapsed');
            const w = sidebar.classList.contains('collapsed') ? '64px' : sbW;
            topbar.style.marginLeft = w;
            main.style.marginLeft   = w;
        }
    }
    function closeSidebar() {
        sidebar.classList.remove('open');
        overlay.classList.remove('show');
    }
    window.addEventListener('resize', () => {
        if (!isMobile()) {
            sidebar.classList.remove('open');
            overlay.classList.remove('show');
        }
    });
</script>
@stack('scripts')
</body>
</html>