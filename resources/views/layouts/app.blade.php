<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') · SIM Karyawan Galangan</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --navy-900: #07253a;
            --navy-800: #0b3d5c;
            --navy-700: #11537c;
            --accent: #0284c7;
            --bg-page: #f1f5f9;
            --border-subtle: #e2e8f0;
            --text-main: #0f172a;
            --text-muted: #64748b;
        }

        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            background-color: var(--bg-page);
            color: var(--text-main);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .mono {
            font-family: 'JetBrains Mono', monospace;
            font-size: 0.84em;
        }

        /* Navbar */
        .navbar-maritime {
            background: linear-gradient(135deg, var(--navy-900) 0%, var(--navy-800) 100%);
            box-shadow: 0 4px 16px rgba(7, 37, 58, 0.14);
            padding-top: 0.75rem;
            padding-bottom: 0.75rem;
        }
        .navbar-brand {
            letter-spacing: -0.02em;
            font-size: 1.1rem;
        }
        .brand-icon {
            width: 34px;
            height: 34px;
            border-radius: 9px;
            background: rgba(255, 255, 255, 0.14);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #38bdf8;
        }
        .navbar-maritime .nav-link {
            color: rgba(255, 255, 255, 0.78);
            font-weight: 500;
            font-size: 0.9rem;
            padding: 0.45rem 0.85rem;
            border-radius: 8px;
            transition: all 0.18s ease;
            margin: 0 2px;
        }
        .navbar-maritime .nav-link:hover {
            color: #fff;
            background: rgba(255, 255, 255, 0.08);
        }
        .navbar-maritime .nav-link.active {
            color: #fff;
            background: rgba(255, 255, 255, 0.16);
            font-weight: 600;
        }

        /* Cards */
        .card {
            border: 1px solid var(--border-subtle);
            border-radius: 14px;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.03);
            background: #ffffff;
        }
        .stat-card {
            transition: transform 0.18s ease, box-shadow 0.18s ease;
        }
        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(15, 23, 42, 0.06);
        }
        .stat-icon {
            width: 44px;
            height: 44px;
            border-radius: 11px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            flex-shrink: 0;
        }

        /* Tables */
        .table {
            margin-bottom: 0;
        }
        .table thead th {
            background-color: #f8fafc;
            color: var(--text-muted);
            font-size: 0.74rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            padding: 0.85rem 1rem;
            border-bottom: 1px solid var(--border-subtle);
            white-space: nowrap;
        }
        .table tbody td {
            padding: 0.85rem 1rem;
            border-color: #f1f5f9;
            font-size: 0.92rem;
            vertical-align: middle;
        }
        .table-hover tbody tr:hover {
            background-color: #f8fafc;
        }

        /* Buttons & Forms */
        .btn {
            border-radius: 9px;
            font-weight: 500;
            font-size: 0.9rem;
            padding: 0.48rem 0.95rem;
            transition: all 0.15s ease;
        }
        .btn-sm {
            padding: 0.32rem 0.65rem;
            font-size: 0.82rem;
            border-radius: 7px;
        }
        .btn-primary {
            background-color: var(--navy-800);
            border-color: var(--navy-800);
        }
        .btn-primary:hover, .btn-primary:focus {
            background-color: var(--navy-900);
            border-color: var(--navy-900);
            box-shadow: 0 4px 12px rgba(11, 61, 92, 0.22);
        }
        .btn-outline-primary {
            color: var(--navy-800);
            border-color: #cbd5e1;
        }
        .btn-outline-primary:hover {
            background-color: var(--navy-800);
            border-color: var(--navy-800);
            color: #fff;
        }
        .form-control, .form-select {
            border-radius: 9px;
            border-color: #cbd5e1;
            padding: 0.52rem 0.85rem;
            font-size: 0.92rem;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.14);
        }
        .form-label {
            font-weight: 600;
            font-size: 0.84rem;
            color: #334155;
            margin-bottom: 0.35rem;
        }

        /* Avatar & Soft Badges */
        .avatar-initials {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: #e0f2fe;
            color: var(--navy-800);
            font-weight: 700;
            font-size: 0.82rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .badge-soft-success { background: #dcfce7; color: #166534; font-weight: 600; }
        .badge-soft-primary { background: #e0f2fe; color: #075985; font-weight: 600; }
        .badge-soft-warning { background: #fef3c7; color: #92400e; font-weight: 600; }
        .badge-soft-danger  { background: #fee2e2; color: #991b1b; font-weight: 600; }
        .badge-soft-secondary { background: #f1f5f9; color: #475569; font-weight: 600; }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark navbar-maritime sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="{{ route('dashboard') }}">
            <span class="brand-icon"><i class="bi bi-compass-fill"></i></span>
            <span>SIM Karyawan</span>
        </a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav me-auto ms-lg-3">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                        <i class="bi bi-grid-1x2 me-1"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('karyawan.*') ? 'active' : '' }}" href="{{ route('karyawan.index') }}">
                        <i class="bi bi-people me-1"></i> Karyawan
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('departemen.*') ? 'active' : '' }}" href="{{ route('departemen.index') }}">
                        <i class="bi bi-diagram-3 me-1"></i> Departemen
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('jabatan.*') ? 'active' : '' }}" href="{{ route('jabatan.index') }}">
                        <i class="bi bi-briefcase me-1"></i> Jabatan
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('sertifikasi.*') ? 'active' : '' }}" href="{{ route('sertifikasi.index') }}">
                        <i class="bi bi-patch-check me-1"></i> Sertifikasi
                    </a>
                </li>
            </ul>
            <div class="d-flex align-items-center gap-3 mt-3 mt-lg-0">
                <div class="d-flex align-items-center gap-2 text-white">
                    <div class="rounded-circle bg-white bg-opacity-10 d-flex align-items-center justify-content-center" style="width:32px;height:32px;">
                        <i class="bi bi-person-fill text-info"></i>
                    </div>
                    <div class="lh-1">
                        <div class="fw-semibold" style="font-size:0.85rem;">{{ auth()->user()->name }}</div>
                        <small class="text-info text-uppercase fw-semibold" style="font-size:0.68rem;letter-spacing:0.05em;">
                            {{ auth()->user()->role }}
                        </small>
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}" class="m-0">
                    @csrf
                    <button class="btn btn-sm text-white border border-white border-opacity-25" style="background:rgba(255,255,255,0.08)">
                        <i class="bi bi-box-arrow-right me-1"></i> Keluar
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>

<main class="container py-4 flex-grow-1">
    @if (session('success'))
        <div class="alert alert-success border-0 shadow-sm rounded-3 d-flex align-items-center alert-dismissible fade show">
            <i class="bi bi-check-circle-fill me-2 fs-5"></i>
            <div>{{ session('success') }}</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger border-0 shadow-sm rounded-3 d-flex align-items-center alert-dismissible fade show">
            <i class="bi bi-exclamation-octagon-fill me-2 fs-5"></i>
            <div>{{ session('error') }}</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @yield('content')
</main>

<footer class="py-3 text-center text-muted border-top bg-white mt-auto" style="font-size:0.82rem;">
    <div class="container">
        PT Galangan Kapal · Sistem Informasi Manajemen SDM & Sertifikasi Kompetensi
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>