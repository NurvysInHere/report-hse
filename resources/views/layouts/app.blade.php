<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'REPORT HSE') · Telkom Akses</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-telkom-akses.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary:#D12427; --primary-dark:#A81A1D; --primary-soft:#FDECEC;
            --navy:#3F3E3E; --ink:#3F4650; --muted:#7A828C; --border:#E7E9EC;
            --canvas:#F5F5F6; --white:#fff; --danger:#C0272B; --gray:#676463;
            --shadow:0 12px 34px rgba(27,45,67,.055);
        }
        *{box-sizing:border-box}
        html{min-height:100%;background:var(--canvas)}
        body{margin:0;background:var(--canvas);color:var(--ink);font-family:"DM Sans",Inter,Arial,sans-serif;font-size:14px;line-height:1.65}
        a{color:var(--primary);text-decoration:none}
        .app-shell{min-height:100vh}
        .sidebar{position:fixed;inset:0 auto 0 0;width:250px;padding:24px 18px;background:#fff;border-right:1px solid var(--border);border-top:4px solid var(--primary);color:var(--ink);display:flex;flex-direction:column;z-index:20}
                .brand{display:block;padding:4px 8px 22px;margin-bottom:6px;border-bottom:1px solid var(--border);text-decoration:none}
        .brand img{display:block;width:100%;max-width:190px;height:auto}
        .brand small{display:block;margin-top:10px;color:var(--muted);font-size:10px;font-weight:700;letter-spacing:.14em}
        .nav-caption{padding:10px 12px 8px;color:#9AA1A9;font-size:10px;font-weight:800;letter-spacing:.14em;text-transform:uppercase}
        .nav{display:flex;flex-direction:column;gap:6px}
        .nav a{display:flex;align-items:center;gap:12px;padding:11px 13px;border-radius:10px;color:#5A626C;font-weight:600;transition:.18s ease}
        .nav a:hover,.nav a.active{background:var(--primary-soft);color:var(--primary-dark)}
        .nav a.active{box-shadow:inset 3px 0 var(--primary)}
        .nav-icon{width:20px;text-align:center;color:#A0A7AF;font-size:16px}
        .nav a:hover .nav-icon,.nav a.active .nav-icon{color:var(--primary)}
        .sidebar-bottom{margin-top:auto;padding:18px 10px 0;border-top:1px solid var(--border)}
        .sidebar-user{font-size:12px;color:var(--navy);font-weight:700;line-height:1.5;overflow-wrap:anywhere}
        .sidebar-user span{display:block;font-weight:500;color:var(--muted);font-size:11px}
        .logout-form{margin-top:14px}
        .logout-form button{width:100%;text-align:left;padding:9px 12px;border:1px solid var(--border);border-radius:9px;background:#fff;color:#5A626C;font:inherit;font-weight:600;cursor:pointer}
        .logout-form button:hover{background:var(--primary-soft);border-color:#F2C4C5;color:var(--primary-dark)}
        .main-area{min-height:100vh;margin-left:250px}
        .topbar{height:76px;padding:0 38px;background:rgba(255,255,255,.88);border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;gap:18px;backdrop-filter:blur(12px)}
        .topbar-label{font-size:12px;color:var(--muted)}
        .topbar-label strong{display:block;color:var(--navy);font-size:15px;font-weight:800}
        .topbar-user{display:flex;align-items:center;gap:10px;color:var(--ink);font-size:12px;font-weight:700}
        .avatar{width:34px;height:34px;display:grid;place-items:center;border-radius:50%;background:var(--primary-soft);color:var(--primary);font-weight:800}
        .container{width:min(100% - 76px,1480px);margin:34px auto 56px}
        .card,.dashboard-card,.stat-card,.history-card{background:var(--white);border:1px solid var(--border);border-radius:16px;box-shadow:var(--shadow)}
        .card{padding:28px;margin-bottom:20px}
        .hero{border-top:0;border-left:4px solid var(--primary)}
        h1,h2,h3{color:var(--navy);letter-spacing:-.025em}
        h1{font-size:27px;line-height:1.25;margin:0 0 9px;font-weight:800}
        h2{font-size:19px;font-weight:750;margin-top:0}
        p{color:var(--muted)}
        label{display:block;margin-bottom:7px;color:#34445a;font-weight:700;font-size:13px}
        .field{margin-bottom:21px}
        input,select,textarea{width:100%;padding:12px 14px;border:1px solid #dce3ea;border-radius:10px;background:#fff;color:var(--ink);font:inherit;transition:border-color .15s,box-shadow .15s}
        input:focus,select:focus,textarea:focus{outline:0;border-color:#E58588;box-shadow:0 0 0 3px rgba(209,36,39,.12)}
        textarea{min-height:125px;resize:vertical}
        input[type=radio],input[type=checkbox]{width:auto;accent-color:var(--primary)}
        .choice{display:flex;align-items:center;gap:11px;padding:13px 15px;border:1px solid var(--border);border-radius:11px;background:#fff;margin-bottom:9px;cursor:pointer;font-weight:600}
        .choice:hover{border-color:#EBA9AB;background:#FFF8F8}
        .btn{display:inline-flex;justify-content:center;align-items:center;gap:8px;border:1px solid transparent;border-radius:10px;padding:11px 17px;background:var(--primary);color:#fff;font:inherit;font-weight:700;text-decoration:none;cursor:pointer;transition:.18s ease}
        .btn:hover{background:var(--primary-dark);transform:translateY(-1px)}
        .btn.secondary{background:#F1F1F2;color:#4A4F57;border-color:#E3E4E6}
        .btn.secondary:hover{background:#E6E6E8}
        .btn.danger{background:#fff0f0;color:#a83e48;border-color:#f5d8da}
        .actions{display:flex;justify-content:space-between;gap:12px;margin-top:25px}
        .progress{height:7px;background:#e9eff1;border-radius:30px;overflow:hidden;margin:22px 0}
        .progress-fill{height:100%;background:linear-gradient(90deg,#A81A1D,#E4484B);transition:width .2s}
        .step-indicator,.hint,.muted{color:var(--muted);font-size:12px}
        .error{color:#b4232c;font-size:12px;margin-top:5px}
        .alert{padding:13px 16px;border-radius:11px;margin-bottom:18px;border:1px solid transparent}
        .alert.success{background:#eaf7f1;color:#176b4a;border-color:#d2ecdf}
        .alert.error-box{background:#fff0f0;color:#a43c45;border-color:#f4d7d9}
        .table-wrap{overflow-x:auto}
        table{width:100%;border-collapse:collapse;min-width:850px}
        th,td{text-align:left;padding:12px;border-bottom:1px solid var(--border);vertical-align:top}
        th{background:#F4F4F5;font-size:12px;color:#536174}
        td{max-width:260px;overflow-wrap:anywhere}
        .filters{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:14px}
        .pagination{margin-top:20px}
        .pagination nav{display:flex;justify-content:space-between}
        .history-table-wrap{border:1px solid var(--border);border-radius:12px;overflow:auto;background:#fff}
        .history-table th{background:#F4F4F5;color:#46586a}
        .history-table tbody tr:hover{background:#FFF7F7}
        .history-table td{color:#465365}
        .history-action-buttons .btn{white-space:nowrap}
        .dashboard-card,.stat-card,.history-card{padding:23px;margin-bottom:20px}
        .dashboard-heading p,.history-heading p{margin:0}
        .dashboard-subtitle{font-size:17px}
        .stat-value{color:var(--navy)}
        .progress-track{background:#e8eef0}
        .progress-fill{background:var(--primary)}
        .dashboard-table th{background:#F4F4F5}
        .dashboard-table td{max-width:none}
        .history-filter-grid select,.dashboard-filter-inline select,.dashboard-filter-grid select{border-color:#dce3ea;border-radius:10px}
        .history-alert{border-radius:10px}
        .container > .card:first-child,.container > section:first-child{margin-top:0}
        @media(max-width:900px){
            .sidebar{width:210px}.main-area{margin-left:210px}.topbar{padding:0 24px}
            .container{width:min(100% - 40px,1480px);margin-top:25px}
        }
        @media(max-width:680px){
            .sidebar{position:relative;width:100%;height:auto;padding:13px 14px}
            .brand{padding:0 5px 12px}
            .nav-caption,.sidebar-bottom{display:none}
            .nav{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:6px}
            .nav a{justify-content:center;padding:9px 6px;font-size:11px;gap:5px;flex-direction:column;text-align:center}
            .nav-icon{font-size:15px}
            .main-area{margin-left:0}
            .topbar{height:58px;padding:0 18px}
            .topbar-label strong{font-size:13px}
            .topbar-user{font-size:11px}
            .container{width:calc(100% - 28px);margin:19px auto 35px}
            .card,.dashboard-card,.stat-card,.history-card{padding:17px;border-radius:13px}
            h1{font-size:22px}
            .filters{grid-template-columns:1fr}
            .actions{flex-wrap:wrap}
        }
    </style>
    @stack('styles')
</head>
<body>
    @auth
    <div class="app-shell">
        <aside class="sidebar">
            <a class="brand" href="{{ route('reports.dashboard') }}">
                <img src="{{ asset('images/logo-telkom-akses.png') }}" alt="Telkom Akses by Telkom Indonesia">
                <small>REPORT HSE</small>
            </a>
            <div class="nav-caption">Menu Utama</div>
            <nav class="nav">
                <a href="{{ route('reports.dashboard') }}" class="{{ request()->routeIs('reports.dashboard') ? 'active' : '' }}"><span class="nav-icon">▦</span>Dashboard</a>
                <a href="{{ route('reports.create') }}" class="{{ request()->routeIs('reports.create') ? 'active' : '' }}"><span class="nav-icon">＋</span>Buat Laporan</a>
                <a href="{{ route('reports.history') }}" class="{{ request()->routeIs('reports.history') ? 'active' : '' }}"><span class="nav-icon">▤</span>Riwayat Laporan</a>
                @if (auth()->user()->role === 'staff_executive')
                    <a href="{{ route('staff-accounts.index') }}" class="{{ request()->routeIs('staff-accounts.*') ? 'active' : '' }}"><span class="nav-icon">♙</span>Manajemen Staff</a>
                @endif
            </nav>
            <div class="sidebar-bottom">
                <div class="sidebar-user">{{ auth()->user()->name }}<span>NIP: {{ auth()->user()->nip }} · {{ str_replace('_', ' ', auth()->user()->role) }}</span></div>
                <form class="logout-form" method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit">↗ &nbsp; Keluar dari akun</button>
                </form>
            </div>
        </aside>
        <div class="main-area">
            <header class="topbar">
                <div class="topbar-label"><strong>@yield('page-heading', 'HSE Workspace')</strong>Portal pelaporan kegiatan HSE</div>
                <div class="topbar-user"><span class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>{{ auth()->user()->name }}</div>
            </header>
            <main class="container">
                @if (session('success'))<div class="alert success">{{ session('success') }}</div>@endif
                @if ($errors->any())
                    <div class="alert error-box"><strong>Periksa kembali formulir Anda.</strong><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
                @endif
                @yield('content')
            </main>
        </div>
    </div>
    @else
        <main class="container">
            @if (session('success'))<div class="alert success">{{ session('success') }}</div>@endif
            @if ($errors->any())
                <div class="alert error-box"><strong>Periksa kembali formulir Anda.</strong><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
            @endif
            @yield('content')
        </main>
    @endauth
    @stack('scripts')
</body>
</html>
