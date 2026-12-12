<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') · EcoBank</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700;1,9..40,400&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/ecobank.css') }}?v={{ filemtime(public_path('css/ecobank.css')) }}">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        .flash-container { margin-bottom: 20px; }
        .flash-msg {
            padding: 14px 18px;
            border-radius: var(--radius);
            font-size: 13px;
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: var(--shadow-sm);
        }
        .flash-msg.success { background: #dcfce7; color: #166534; border-left: 4px solid #16a34a; }
        .flash-msg.error { background: #fee2e2; color: #991b1b; border-left: 4px solid #dc2626; }
        .close-flash { background: none; border: none; font-size: 18px; cursor: pointer; opacity: 0.6; line-height: 1; }
        .close-flash:hover { opacity: 1; }
        .role-badge.role-guest { background: #f1f5f9; color: #475569; }
    </style>
</head>
<body>
@php
    $isNasabah = Auth::check() && Auth::user()->isNasabah();
    $isAdmin = Auth::check() && Auth::user()->isAdmin();
    $isPetugas = Auth::check() && Auth::user()->isPetugas();
    $brandUrl = $isNasabah ? route('pengumuman.public') : route('admin.dashboard');
@endphp
<div class="app-shell">
    <aside class="sidebar" id="sidebar">
        <a class="brand" href="{{ $brandUrl }}">
            <span class="brand-mark"><span></span><span></span><span></span></span>
            <span>eco<span class="brand-light">bank</span><small>Sistem Informasi Bank Sampah</small></span>
        </a>

        @if($isNasabah)
            <div class="side-label">MENU NASABAH</div>
            <nav class="side-nav">
                <a href="{{ route('pengumuman.public') }}" class="{{ request()->routeIs('pengumuman.*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"/><path d="M2 12h20"/></svg>
                    <span>Papan Info Publik</span>
                </a>
            </nav>
        @else
            <div class="side-label">MENU UTAMA</div>
            <nav class="side-nav">
                <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') || request()->path() === 'admin' ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="7" height="9" x="3" y="3" rx="1"/><rect width="7" height="5" x="14" y="3" rx="1"/><rect width="7" height="9" x="14" y="12" rx="1"/><rect width="7" height="5" x="3" y="16" rx="1"/></svg>
                    <span>Dashboard</span>
                </a>
            </nav>

            <div class="nav-section-title">DATA MASTER</div>
            <nav class="side-nav">
                <a href="{{ route('admin.nasabah.index') }}" class="{{ request()->routeIs('admin.nasabah.*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                    <span>Data Nasabah</span>
                </a>
                <a href="{{ route('admin.drop-points.index') }}" class="{{ request()->routeIs('admin.drop-points.*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"/><circle cx="12" cy="10" r="3"/></svg>
                    <span>Drop Points</span>
                </a>
                @if(auth()->user()?->isAdmin())
                <a href="{{ route('admin.jenis-sampah.index') }}" class="{{ request()->routeIs('admin.jenis-sampah.*') || request()->routeIs('admin.harga.edit') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12.586 2.586A2 2 0 0 0 11.172 2H4a2 2 0 0 0-2 2v7.172a2 2 0 0 0 .586 1.414l8.704 8.704a2.426 2.426 0 0 0 3.42 0l6.58-6.58a2.426 2.426 0 0 0 0-3.42z"/><circle cx="7.5" cy="7.5" r=".5" fill="currentColor"/></svg>
                    <span>Jenis Sampah</span>
                </a>
                @endif
                <a href="{{ route('admin.harga.index') }}" class="{{ request()->routeIs('admin.harga.index') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M16 8h-6a2 2 0 1 0 0 4h4a2 2 0 1 1 0 4H8"/><path d="M12 18V6"/></svg>
                    <span>Daftar Harga</span>
                </a>
                <a href="{{ route('admin.wilayah.index') }}" class="{{ request()->routeIs('admin.wilayah.*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="3 6 9 3 15 6 21 3 21 18 15 21 9 18 3 21"/><line x1="9" x2="9" y1="3" y2="18"/><line x1="15" x2="15" y1="6" y2="21"/></svg>
                    <span>Wilayah/RW</span>
                </a>
                <a href="{{ route('admin.jadwal.index') }}" class="{{ request()->routeIs('admin.jadwal.*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="4" rx="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/></svg>
                    <span>Jadwal Pengumpulan</span>
                </a>
                <a href="{{ route('jenis-residu.index') }}" class="{{ request()->routeIs('jenis-residu.*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 5 4 4-10 10H5v-4l10-10z"/><path d="m13 7 4 4"/></svg>
                    <span>Jenis Residu</span>
                </a>
            </nav>
