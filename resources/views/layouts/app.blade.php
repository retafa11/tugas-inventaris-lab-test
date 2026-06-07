<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Inventaris Lab RPL' }}</title>
    <style>
        :root { --ink:#172033; --muted:#65758b; --line:#d9e1ec; --brand:#0f766e; --brand-2:#f59e0b; --bg:#f6f8fb; --danger:#b91c1c; }
        * { box-sizing:border-box; }
        body { margin:0; font-family:Arial, Helvetica, sans-serif; color:var(--ink); background:var(--bg); }
        a { color:inherit; text-decoration:none; }
        .shell { min-height:100vh; }
        .topbar { position:sticky; top:0; z-index:5; background:#fff; border-bottom:1px solid var(--line); }
        .topbar-inner { max-width:1180px; margin:auto; padding:14px 20px; display:flex; align-items:center; justify-content:space-between; gap:16px; }
        .brand-block { display:grid; gap:3px; }
        .brand { font-weight:800; color:var(--brand); }
        .nav { display:flex; align-items:center; gap:8px; flex-wrap:wrap; }
        .nav a, .nav button, .btn { border:1px solid var(--line); background:#fff; color:var(--ink); border-radius:8px; padding:10px 14px; font-weight:700; cursor:pointer; display:inline-flex; align-items:center; justify-content:center; min-height:40px; }
        .nav a.active, .btn.primary { background:var(--brand); color:#fff; border-color:var(--brand); }
        .user-name { color:var(--muted); font-size:13px; font-weight:700; white-space:nowrap; }
        .user-name strong { color:var(--ink); }
        .btn.warning { background:var(--brand-2); color:#172033; border-color:var(--brand-2); }
        .btn.danger { background:var(--danger); color:#fff; border-color:var(--danger); }
        .btn.ghost { background:transparent; }
        .container { max-width:1180px; margin:0 auto; padding:28px 20px; }
        .page-head { display:flex; justify-content:space-between; align-items:flex-start; gap:16px; margin-bottom:20px; }
        h1 { margin:0 0 6px; font-size:clamp(24px, 4vw, 34px); }
        h2 { margin:0 0 14px; font-size:20px; }
        p { margin:0; color:var(--muted); line-height:1.55; }
        .grid { display:grid; gap:16px; }
        .stats { grid-template-columns:repeat(3, minmax(0, 1fr)); }
        .card { background:#fff; border:1px solid var(--line); border-radius:8px; padding:18px; }
        .stat-number { font-size:34px; font-weight:800; margin-top:8px; }
        .toolbar { display:flex; gap:10px; flex-wrap:wrap; align-items:end; margin-bottom:16px; }
        .field { display:grid; gap:7px; flex:1; min-width:180px; }
        label { font-size:13px; font-weight:800; color:#334155; }
        input, select { width:100%; min-height:42px; border:1px solid var(--line); border-radius:8px; padding:10px 12px; background:#fff; color:var(--ink); }
        .table-wrap { overflow:auto; border:1px solid var(--line); border-radius:8px; background:#fff; }
        table { width:100%; border-collapse:collapse; min-width:760px; }
        th, td { padding:12px 14px; border-bottom:1px solid var(--line); text-align:left; vertical-align:top; }
        th { background:#eef4f8; font-size:13px; color:#334155; }
        tr:last-child td { border-bottom:0; }
        .actions { display:flex; gap:8px; flex-wrap:wrap; }
        .badge { display:inline-flex; border-radius:999px; padding:4px 10px; font-size:12px; font-weight:800; background:#e0f2fe; color:#075985; }
        .badge.good { background:#dcfce7; color:#166534; }
        .badge.bad { background:#fee2e2; color:#991b1b; }
        .badge.fix { background:#fef3c7; color:#92400e; }
        .alert { margin-bottom:16px; padding:12px 14px; border-radius:8px; border:1px solid var(--line); background:#fff; }
        .alert.success { border-color:#86efac; background:#f0fdf4; color:#166534; }
        .alert.error { border-color:#fecaca; background:#fef2f2; color:#991b1b; }
        .form-grid { display:grid; grid-template-columns:repeat(2, minmax(0, 1fr)); gap:16px; }
        .auth { min-height:100vh; display:grid; place-items:center; padding:20px; background:#eaf2f1; }
        .auth-card { width:min(450px, 100%); background:#fff; border:1px solid var(--line); border-radius:8px; padding:26px; }
        .auth-card form, .form-card form { display:grid; gap:14px; }
        .pagination { margin-top:16px; }
        .print-only { display:none; }
        @media (max-width:760px) { .stats, .form-grid { grid-template-columns:1fr; } .page-head, .topbar-inner { flex-direction:column; align-items:stretch; } .nav a, .nav button, .btn { width:100%; } }
        @media print { .topbar, .no-print, .btn { display:none !important; } body { background:#fff; } .container { max-width:none; padding:0; } .card, .table-wrap { border:0; padding:0; } .print-only { display:block; } }
    </style>
</head>
<body>
@auth
    <div class="shell">
        <header class="topbar">
            <div class="topbar-inner">
                <div class="brand-block">
                    <a class="brand" href="{{ route('dashboard') }}">Inventaris Lab RPL</a>
                    <span class="user-name">Petugas: <strong>{{ auth()->user()->name }}</strong></span>
                </div>
                <nav class="nav">
                    <a class="{{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">Dashboard</a>
                    <a class="{{ request()->routeIs('barang.*') ? 'active' : '' }}" href="{{ route('barang.index') }}">Barang</a>
                    <a class="{{ request()->routeIs('laporan.*') ? 'active' : '' }}" href="{{ route('laporan.barang') }}">Laporan</a>
                    <form method="post" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit">Logout</button>
                    </form>
                </nav>
            </div>
        </header>
        <main class="container">
            @include('partials.flash')
            @yield('content')
        </main>
    </div>
@else
    @yield('content')
@endauth
</body>
</html>
