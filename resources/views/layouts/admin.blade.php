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
    @stack('styles')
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
                <a href="{{ route('rewards.public') }}" class="{{ request()->routeIs('rewards.public*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                    <span>Katalog Reward</span>
                </a>
                <a href="{{ route('metode-penarikan.public') }}" class="{{ request()->routeIs('metode-penarikan.public') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="14" x="2" y="5" rx="2"/><line x1="2" x2="22" y1="10" y2="10"/></svg>
                    <span>Metode Penarikan</span>
                </a>
                <a href="{{ route('penarikan-saldo.public') }}" class="{{ request()->routeIs('penarikan-saldo.public*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3v12"/><path d="m8 11 4 4 4-4"/><path d="M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-2"/></svg>
                    <span>Penarikan Saldo</span>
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
                <a href="{{ route('admin.pengepul.index') }}" class="{{ request()->routeIs('admin.pengepul.*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="8" r="4"/><path d="M2 21v-2a7 7 0 0 1 14 0v2M19 8v6m-3-3h6"/></svg>
                    <span>Data Pengepul</span>
                </a>
                <a href="{{ route('admin.kendaraan.index') }}" class="{{ request()->routeIs('admin.kendaraan.*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 7h12v11H3zM15 11h4l3 3v4h-7z"/><circle cx="7.5" cy="18" r="2"/><circle cx="18.5" cy="18" r="2"/></svg>
                    <span>Kendaraan</span>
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
            </nav>

            <div class="nav-section-title">TRANSAKSI</div>
            <nav class="side-nav">
                <a href="{{ route('admin.setoran.index') }}" class="{{ request()->routeIs('admin.setoran.*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3v12"/><path d="m16 11-4 4-4-4"/><path d="M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-2"/></svg>
                    <span>Setoran Sampah</span>
                </a>
                <a href="{{ route('admin.stok.index') }}" class="{{ request()->routeIs('admin.stok.*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 8.35V20a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V8.35A2 2 0 0 1 3.26 6.5l8-3.2a2 2 0 0 1 1.48 0l8 3.2A2 2 0 0 1 22 8.35Z"/><path d="M6 18h12"/><path d="M6 14h12"/><rect width="12" height="12" x="6" y="10"/></svg>
                    <span>Stok Gudang</span>
                </a>
                <a href="{{ route('admin.penjualan.index') }}" class="{{ request()->routeIs('admin.penjualan.*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 21V9"/><path d="m8 13 4-4 4 4"/><path d="M4 5V3a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v2"/></svg>
                    <span>Penjualan ke Pengepul</span>
                </a>
            </nav>

            <div class="nav-section-title">REWARD & PENARIKAN</div>
            <nav class="side-nav">
                <a href="{{ route('admin.rewards.index') }}" class="{{ request()->routeIs('admin.rewards.*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                    <span>Katalog Reward</span>
                </a>
                <a href="{{ route('admin.penukaran.index') }}" class="{{ request()->routeIs('admin.penukaran.*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 12v10H4V12"/><path d="M2 7h20v5H2z"/><path d="M12 22V7"/><path d="M12 7H7.5a2.5 2.5 0 0 1 0-5C11 2 12 7 12 7z"/><path d="M12 7h4.5a2.5 2.5 0 0 0 0-5C13 2 12 7 12 7z"/></svg>
                    <span>Penukaran Reward</span>
                </a>
                <a href="{{ route('admin.metode-penarikan.index') }}" class="{{ request()->routeIs('admin.metode-penarikan.*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="14" x="2" y="5" rx="2"/><line x1="2" x2="22" y1="10" y2="10"/></svg>
                    <span>Metode Penarikan</span>
                </a>
                <a href="{{ route('admin.penarikan-saldo.index') }}" class="{{ request()->routeIs('admin.penarikan-saldo.*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3v12"/><path d="m8 11 4 4 4-4"/><path d="M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-2"/></svg>
                    <span>Penarikan Saldo</span>
                </a>
            </nav>

            <div class="nav-section-title">OPERASIONAL</div>
            <nav class="side-nav">
                    @if($isAdmin)
                    <a href="{{ route('admin.pengangkutan.index') }}" class="{{ request()->routeIs('admin.pengangkutan.*') ? 'active' : '' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 6h11v12H3z"/>
                            <path d="M14 10h4l3 4v4h-7z"/>
                            <circle cx="7.5" cy="18" r="2"/>
                            <circle cx="17.5" cy="18" r="2"/>
                        </svg>
                        <span>Pengangkutan</span>
                    </a>
                @endif
                <a href="{{ route('admin.pengeluaran.index') }}" class="{{ request()->routeIs('admin.pengeluaran.*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="12" x="2" y="6" rx="2"/><circle cx="12" cy="12" r="2"/><path d="M6 12h.01M18 12h.01"/></svg>
                    <span>Pengeluaran Kas</span>
                </a>
                <a href="{{ route('admin.pengumuman.index') }}" class="{{ request()->routeIs('admin.pengumuman.*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m3 11 18-5v12L3 13v-2z"/><path d="M11.6 16.8a3 3 0 1 1-5.8-1.6"/></svg>
                    <span>Pengumuman</span>
                </a>
            </nav>

            <div class="nav-section-title">SISTEM & INFORMASI</div>
            <nav class="side-nav">
                <a href="{{ route('pengumuman.public') }}" class="{{ request()->routeIs('pengumuman.*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"/><path d="M2 12h20"/></svg>
                    <span>Papan Info Publik</span>
                </a>
            </nav>
        @endif

        <div class="sidebar-bottom">
            <div class="help-card">
                <div class="help-icon">✦</div>
                <strong>EcoBank Terpadu</strong>
                @if($isNasabah)
                    <p>Akses informasi resmi dan jadwal operasional bank sampah.</p>
                    <a href="{{ route('pengumuman.public') }}">Papan Info Publik</a>
                @else
                    <p>Seluruh modul bank sampah terhubung dalam satu sistem.</p>
                    <a href="{{ route('pengumuman.public') }}">Buka Papan Pengumuman</a>
                @endif
            </div>
            <div class="profile-mini">
                <div class="avatar">{{ Auth::check() ? strtoupper(substr(Auth::user()->name, 0, 2)) : 'EB' }}</div>
                <div style="flex: 1; min-width: 0;">
                    <strong style="overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                        {{ Auth::check() ? Auth::user()->name : 'Tamu (Warga)' }}
                    </strong>
                    @php
                        $role = Auth::check() ? Auth::user()->role : 'Tamu';
                        $roleClass = match(strtolower($role)) {
                            'admin' => 'role-admin',
                            'petugas' => 'role-petugas',
                            'nasabah' => 'role-nasabah',
                            default => 'role-guest'
                        };
                    @endphp
                    <span class="role-badge {{ $roleClass }}" style="padding: 2px 7px; font-size: 9.5px; margin-top: 3px;">
                        {{ ucfirst($role) }}
                    </span>
                </div>
                @if(Auth::check())
                    <a href="{{ route('logout') }}" title="Keluar / Logout" class="action-btn delete" style="padding: 4px 8px; font-size: 11px;">Keluar</a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-primary btn-sm" style="padding: 4px 10px; font-size: 11px;">Masuk</a>
                @endif
            </div>
        </div>
    </aside>

    <main class="main-area">
        <header class="topbar">
            <button class="mobile-menu" id="mobileMenu" aria-label="Buka menu navigasi">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
            </button>
            <div class="breadcrumb">
                <span>EcoBank</span>
                <span>/</span>
                <strong>@yield('breadcrumb', $isNasabah ? 'Papan Info Publik' : 'Dashboard')</strong>
            </div>
            <div class="top-actions">
                <a href="{{ route('pengumuman.public') }}" class="icon-button" title="Papan Pengumuman Publik">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m3 11 18-5v12L3 13v-2z"/><path d="M11.6 16.8a3 3 0 1 1-5.8-1.6"/></svg>
                </a>
                @if(Auth::check())
                    <div class="top-user" style="cursor: pointer;" onclick="if(confirm('Apakah Anda ingin keluar (logout)?')) { window.location.href='{{ route('logout') }}'; }" title="Klik untuk keluar akun">
                        <div class="avatar small">{{ strtoupper(substr(Auth::user()->name, 0, 2)) }}</div>
                        <span>{{ Auth::user()->name }}</span>
                        <span class="role-badge {{ $roleClass }}" style="font-size: 9px; padding: 2px 6px;">{{ Auth::user()->role }}</span>
                        <b style="color: #ef4444; margin-left: 4px; font-size: 11px;">Keluar ↗</b>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline btn-sm">Masuk</a>
                    <a href="{{ route('register') }}" class="btn btn-primary btn-sm">Daftar Nasabah</a>
                @endif
            </div>
        </header>

        <section class="page-content">
            @if(session('success'))
                <div class="flash-container">
                    <div class="flash-msg success">
                        <span>✓ {{ session('success') }}</span>
                        <button type="button" class="close-flash" onclick="this.parentElement.parentElement.remove()">✕</button>
                    </div>
                </div>
            @endif
            @if(session('error'))
                <div class="flash-container">
                    <div class="flash-msg error">
                        <span>⚠ {{ session('error') }}</span>
                        <button type="button" class="close-flash" onclick="this.parentElement.parentElement.remove()">✕</button>
                    </div>
                </div>
            @endif

            @yield('content')
        </section>

        <footer class="footer">© {{ date('Y') }} EcoBank · Sistem Informasi Pengelolaan Bank Sampah Terpadu</footer>
    </main>
</div>
<div class="toast" id="toast" role="status"></div>
<script src="{{ asset('js/ecobank.js') }}?v={{ filemtime(public_path('js/ecobank.js')) }}"></script>
@stack('scripts')
</body>
</html>
