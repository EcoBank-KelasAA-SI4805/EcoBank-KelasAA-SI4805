<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="@yield('meta_description', 'EcoBank — Sistem Informasi Pengelolaan Bank Sampah Digital Terpadu.')">
    <meta name="theme-color" content="#4f9d8f">
    <title>@yield('title', 'Sistem Bank Sampah Digital') · EcoBank</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --eco-teal: #1ca098;
            --eco-teal-dark: #15827b;
            --eco-teal-soft: #e2f6f4;
            --eco-ink: #1e2246;
            --eco-yellow: #fde068;
        }
        body { background-color: #f4fafa; font-family: 'DM Sans', system-ui, -apple-system, "Segoe UI", Roboto, sans-serif; color: #4a5568; }
        .navbar-brand { font-weight: 800; color: var(--eco-teal) !important; letter-spacing: -0.5px; }
        .sidebar { min-height: calc(100vh - 56px); background: var(--eco-teal); border-right: none; }
        .sidebar .nav-link { color: rgba(255,255,255,0.86); border-radius: 999px; margin-bottom: 4px; font-weight: 600; font-size: 13px; padding: 9px 14px; }
        .sidebar .nav-link:hover { background-color: rgba(255,255,255,0.14); color: #ffffff; }
        .sidebar .nav-link.active { background-color: #ffffff; color: var(--eco-ink); font-weight: 700; }
        .sidebar .sidebar-heading { font-size: 12px; font-weight: 800; letter-spacing: 0.8px; color: rgba(255,255,255,0.65); text-transform: uppercase; padding: 12px 14px 4px; }
        .content-wrapper { padding: 28px; }

        /* Unified EcoBank Pill Buttons for Bootstrap views */
        .btn {
            border-radius: 999px !important;
            font-weight: 700;
            font-size: 12.5px;
            padding: 8px 16px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            transition: all 0.16s ease;
        }
        .btn-sm {
            padding: 6px 13px;
            font-size: 12px;
        }
        .btn-primary, .btn-success {
            background-color: var(--eco-teal) !important;
            border-color: var(--eco-teal) !important;
            color: #ffffff !important;
            box-shadow: 0 4px 12px rgba(28, 160, 152, 0.24);
        }
        .btn-primary:hover, .btn-success:hover {
            background-color: var(--eco-teal-dark) !important;
            border-color: var(--eco-teal-dark) !important;
            transform: translateY(-1px);
        }
        .btn-outline-primary, .btn-outline-success, .btn-outline-info {
            background-color: #eef9f8 !important;
            border-color: #cdebe8 !important;
            color: var(--eco-teal-dark) !important;
        }
        .btn-outline-primary:hover, .btn-outline-success:hover, .btn-outline-info:hover {
            background-color: #daf3f0 !important;
            border-color: var(--eco-teal) !important;
            color: #0f6862 !important;
            transform: translateY(-1px);
        }
        .btn-outline-secondary {
            background-color: #ffffff !important;
            border-color: #d5e6e6 !important;
            color: var(--eco-ink) !important;
        }
        .btn-outline-secondary:hover {
            background-color: var(--eco-teal-soft) !important;
            border-color: var(--eco-teal) !important;
            color: var(--eco-teal-dark) !important;
            transform: translateY(-1px);
        }
        .btn-warning {
            background-color: #fef8e2 !important;
            border-color: #f7e29c !important;
            color: #9c6b10 !important;
        }
        .btn-warning:hover {
            background-color: #fdf0c4 !important;
            border-color: #eab93b !important;
            color: #7c5208 !important;
            transform: translateY(-1px);
        }
        .btn-danger {
            background-color: #e11d48 !important;
            border-color: #e11d48 !important;
            color: #ffffff !important;
        }
        .btn-outline-danger {
            background-color: #fff1f3 !important;
            border-color: #fbcad3 !important;
            color: #d92d50 !important;
        }
        .btn-outline-danger:hover {
            background-color: #ffe2e7 !important;
            border-color: #f43f5e !important;
            color: #b81d3c !important;
            transform: translateY(-1px);
        }
    </style>
</head>
<body>
@php
    $isNasabah = Auth::check() && Auth::user()->isNasabah();
    $isAdmin = Auth::check() && Auth::user()->isAdmin();
    $brandUrl = $isNasabah ? route('pengumuman.public') : route('admin.dashboard');
@endphp
<nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom shadow-sm py-2">
    <div class="container-fluid px-4">
        <a class="navbar-brand d-flex align-items-center" href="{{ $brandUrl }}">
            <i class="bi bi-recycle me-2 fs-4 text-success"></i>
            <span>eco<span class="fw-light text-dark">bank</span></span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
            <div class="d-flex align-items-center gap-3">
                <a href="{{ route('pengumuman.public') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-megaphone me-1"></i>Papan Pengumuman
                </a>
                @if(Auth::check())
                    <span class="badge bg-light text-dark border px-3 py-2">
                        <i class="bi bi-person-circle me-1 text-success"></i>{{ Auth::user()->name }} ({{ Auth::user()->role }})
                    </span>
                    <form method="POST" action="{{ route('logout') }}" class="d-inline m-0">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-danger">
                            <i class="bi bi-box-arrow-right me-1"></i>Keluar
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-sm btn-success">
                        <i class="bi bi-box-arrow-in-right me-1"></i>Masuk
                    </a>
                @endif
            </div>
        </div>
    </div>
</nav>

<div class="container-fluid">
    <div class="row">
        <div class="col-md-2 p-0 sidebar">
            <nav class="nav flex-column p-3">
                @if($isNasabah)
                    <div class="sidebar-heading">MENU NASABAH</div>
                    <a class="nav-link {{ request()->routeIs('pengumuman.*') ? 'active' : '' }}"
                       href="{{ route('pengumuman.public') }}">
                        <i class="bi bi-megaphone-fill me-2"></i>Papan Info Publik
                    </a>
                @else
                    <div class="sidebar-heading">MENU UTAMA</div>
                    <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
                       href="{{ route('admin.dashboard') }}">
                        <i class="bi bi-grid-fill me-2"></i>Dashboard
                    </a>

                    <div class="sidebar-heading mt-2">DATA MASTER</div>
                    <a class="nav-link {{ request()->routeIs('admin.nasabah.*') ? 'active' : '' }}"
                       href="{{ route('admin.nasabah.index') }}">
                        <i class="bi bi-people-fill me-2"></i>Data Nasabah
                    </a>
                    <a class="nav-link {{ request()->routeIs('admin.drop-points.*') ? 'active' : '' }}"
                       href="{{ route('admin.drop-points.index') }}">
                        <i class="bi bi-geo-alt-fill me-2"></i>Drop Points
                    </a>
                    @if(Auth::user()?->isAdmin())
                    <a class="nav-link {{ request()->routeIs('admin.promo.*') ? 'active' : '' }}"
                       href="{{ route('admin.promo.index') }}">
                        <i class="bi bi-percent me-2"></i>Promo
                    </a>
                    @endif
                    <a class="nav-link {{ request()->routeIs('jenis-residu.*') ? 'active' : '' }}"
                       href="{{ route('jenis-residu.index') }}">
                        <i class="bi bi-list-ul me-2"></i>Jenis Residu
                    </a>
                    <a class="nav-link {{ request()->routeIs('admin.wilayah.*') ? 'active' : '' }}"
                       href="{{ route('admin.wilayah.index') }}">
                        <i class="bi bi-map-fill me-2"></i>Wilayah/RW
                    </a>
                    <a class="nav-link {{ request()->routeIs('admin.jadwal.*') ? 'active' : '' }}"
                       href="{{ route('admin.jadwal.index') }}">
                        <i class="bi bi-calendar-event-fill me-2"></i>Jadwal Pengumpulan
                    </a>

                    <div class="sidebar-heading mt-2">OPERASIONAL</div>
                    <a class="nav-link {{ request()->routeIs('residu.*') ? 'active' : '' }}"
                       href="{{ route('residu.index') }}">
                        <i class="bi bi-trash-fill me-2"></i>Residu
                    </a>
                    <a class="nav-link {{ request()->routeIs('kegiatan.*') ? 'active' : '' }}"
                       href="{{ route('kegiatan.index') }}">
                        <i class="bi bi-person-check-fill me-2"></i>Kegiatan Penyuluhan
                    </a>
                    <a class="nav-link {{ request()->routeIs('admin.pengeluaran.*') ? 'active' : '' }}"
                       href="{{ route('admin.pengeluaran.index') }}">
                        <i class="bi bi-cash-stack me-2"></i>Pengeluaran
                    </a>
                    <a class="nav-link {{ request()->routeIs('admin.pengumuman.*') ? 'active' : '' }}"
                       href="{{ route('admin.pengumuman.index') }}">
                        <i class="bi bi-megaphone-fill me-2"></i>Pengumuman
                    </a>
                @endif
            </nav>
        </div>

        <div class="col-md-10 content-wrapper">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
