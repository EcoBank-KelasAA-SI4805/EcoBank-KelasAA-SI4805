<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Masuk ke akun EcoBank — Sistem Bank Sampah Digital untuk memantau setoran sampah, saldo nasabah, jadwal pengumpulan, dan reward.">
    <meta name="theme-color" content="#4f9d8f">
    <title>Masuk · EcoBank</title>
    <link rel="preload" href="{{ asset('fonts/dm-sans-latin.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="{{ asset('fonts/manrope-latin.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="{{ asset('css/fonts.css') }}?v={{ filemtime(public_path('css/fonts.css')) }}">
    <style>
        :root {
            --teal: #2f7a6e;
            --teal-dark: #235f56;
            --teal-hero: #1f7a72;
            --teal-soft: #e3f4f1;
            --bg-mint: #dff4f3;
            --yellow: #fde068;
            --yellow-hover: #fbd341;
            --ink: #1e2246;
            --ink-body: #334155;
            --muted: #475569;
            --line: #d6e4e4;
            --danger: #be123c;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: radial-gradient(circle at 12% 18%, #eefbfa 0%, var(--bg-mint) 52%, #cfeef0 100%);
            font-family: 'DM Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            color: var(--ink-body);
            padding: 20px;
            -webkit-font-smoothing: antialiased;
            overflow-x: hidden;
        }

        a:focus-visible,
        button:focus-visible,
        input:focus-visible {
            outline: 2px solid #2f7a6e;
            outline-offset: 2px;
        }

        .auth-shell {
            width: 100%;
            max-width: 980px;
            min-height: 580px;
            background: var(--teal-hero);
            border-radius: 28px;
            padding: 12px;
            display: grid;
            grid-template-columns: 42% 58%;
            box-shadow: 0 28px 60px rgba(21, 130, 123, 0.18), 0 8px 20px rgba(30, 34, 70, 0.06);
            overflow: hidden;
        }

        .auth-aside {
            position: relative;
            padding: 32px 28px 28px;
            color: #ffffff;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            overflow: hidden;
        }

        .auth-aside::before {
            content: '';
            position: absolute;
            width: 240px;
            height: 240px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.07);
            top: -80px;
            right: -70px;
            pointer-events: none;
        }

        .auth-aside::after {
            content: '';
            position: absolute;
            width: 180px;
            height: 180px;
            border-radius: 50%;
            background: rgba(253, 224, 104, 0.14);
            bottom: -60px;
            left: -50px;
            pointer-events: none;
        }

        .aside-brand {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            color: #ffffff;
            font-family: 'Manrope', sans-serif;
            font-weight: 800;
            font-size: 22px;
            letter-spacing: -0.6px;
            position: relative;
            z-index: 1;
            min-height: 44px;
        }

        .aside-brand-mark {
            width: 38px;
            height: 38px;
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.18);
            border: 1px solid rgba(255, 255, 255, 0.28);
            display: flex;
            align-items: flex-end;
            justify-content: center;
            gap: 3.5px;
            padding: 9px;
            flex-shrink: 0;
        }

        .aside-brand-mark span {
            width: 5px;
            border-radius: 4px;
            background: #ffffff;
        }

        .aside-brand-mark span:nth-child(1) { height: 11px; }
        .aside-brand-mark span:nth-child(2) { height: 19px; background: var(--yellow); }
        .aside-brand-mark span:nth-child(3) { height: 14px; }

        .aside-copy {
            position: relative;
            z-index: 1;
            margin: 22px 0;
        }

        .aside-badge {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 6px 12px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.16);
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 0.2px;
            margin-bottom: 14px;
        }

        .aside-badge i {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: var(--yellow);
            display: inline-block;
        }

        .aside-copy h2 {
            font-family: 'Manrope', sans-serif;
            font-weight: 800;
            font-size: 26px;
            line-height: 1.22;
            letter-spacing: -0.6px;
            margin: 0 0 10px;
        }

        .aside-copy p {
            margin: 0;
            font-size: 13.5px;
            line-height: 1.6;
            color: rgba(255, 255, 255, 0.92);
        }

        .aside-card {
            position: relative;
            z-index: 1;
            background: rgba(255, 255, 255, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.22);
            border-radius: 18px;
            padding: 16px 18px;
        }

        .aside-stats {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin-bottom: 12px;
        }

        .aside-stat {
            background: rgba(255, 255, 255, 0.14);
            border-radius: 12px;
            padding: 10px 12px;
        }

        .aside-stat strong {
            display: block;
            font-family: 'Manrope', sans-serif;
            font-size: 16px;
            font-weight: 800;
            color: #ffffff;
        }

        .aside-stat span {
            font-size: 12px;
            color: rgba(255, 255, 255, 0.92);
        }

        .aside-card-foot {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            font-size: 12.5px;
            color: #ffffff;
        }

        .aside-pill {
            background: var(--yellow);
            color: var(--ink);
            font-weight: 700;
            font-size: 12.5px;
            min-height: 36px;
            padding: 6px 14px;
            border-radius: 999px;
            text-decoration: none;
            white-space: nowrap;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .aside-pill:hover {
            background: var(--yellow-hover);
        }

        .auth-main {
            background: #ffffff;
            border-radius: 20px;
            padding: 36px 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .auth-header h1 {
            font-family: 'Manrope', sans-serif;
            font-weight: 800;
            font-size: 25px;
            letter-spacing: -0.6px;
            color: var(--ink);
            margin: 0 0 6px;
        }

        .auth-header p {
            margin: 0 0 20px;
            font-size: 13.5px;
            color: var(--muted);
        }

        .alert-success {
            background: #e2f6f4;
            color: #115e59;
            border: 1px solid #99f6e4;
            padding: 12px 14px;
            border-radius: 12px;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .demo-box {
            background: #f1f8f7;
            border: 1px solid #c7e3df;
            border-radius: 14px;
            padding: 12px 14px;
            margin-bottom: 18px;
        }

        .demo-title {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 12px;
            font-weight: 700;
            color: var(--teal-dark);
            margin-bottom: 10px;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }

        .demo-pills {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 8px;
        }

        .demo-pill {
            border: 1px solid #b5dad5;
            background: #ffffff;
            color: var(--ink);
            min-height: 44px;
            padding: 8px 10px;
            border-radius: 10px;
            font-size: 12.5px;
            font-weight: 600;
            cursor: pointer;
            font-family: inherit;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-align: center;
        }

        .demo-pill:hover {
            background: var(--teal);
            border-color: var(--teal);
            color: #ffffff;
        }

        .form-stack {
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .field-group {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .field-label {
            font-size: 13px;
            font-weight: 600;
            color: var(--ink);
        }

        .req {
            display: inline;
            color: var(--danger);
            font-weight: 700;
        }

        .input-wrap {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-wrap::after {
            content: '';
            position: absolute;
            inset: -3px;
            border-radius: 15px;
            border: 2px solid var(--teal);
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.16s ease;
        }

        .input-wrap:focus-within::after {
            opacity: 0.35;
        }

        .input-icon {
            position: absolute;
            left: 14px;
            color: var(--muted);
            pointer-events: none;
            display: inline-flex;
        }

        .input-control {
            width: 100%;
            min-height: 46px;
            padding: 0 48px 0 42px;
            border: 1.5px solid var(--line);
            border-radius: 13px;
            font-family: inherit;
            font-size: 14px;
            color: var(--ink);
            background: #fbfdfd;
            outline: none;
        }

        .input-control::placeholder {
            color: #64748b;
        }

        .input-control:focus {
            border-color: var(--teal);
            background: #ffffff;
        }

        .input-control[aria-invalid="true"] {
            border-color: var(--danger);
        }

        .toggle-pw {
            position: absolute;
            right: 2px;
            border: 0;
            background: transparent;
            color: var(--muted);
            min-width: 44px;
            min-height: 44px;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }

        .toggle-pw:hover {
            color: var(--teal-dark);
            background: var(--teal-soft);
        }

        .field-error {
            color: var(--danger);
            font-size: 12px;
            font-weight: 600;
        }

        .form-meta {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 8px;
            font-size: 13px;
            color: var(--ink-body);
        }

        .remember-label {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            min-height: 44px;
            cursor: pointer;
            user-select: none;
        }

        .remember-label input {
            accent-color: var(--teal);
            width: 18px;
            height: 18px;
            cursor: pointer;
        }

        .forgot-link {
            color: var(--teal);
            font-weight: 600;
            text-decoration: none;
            min-height: 44px;
            display: inline-flex;
            align-items: center;
        }

        .forgot-link:hover {
            color: var(--teal-dark);
            text-decoration: underline;
        }

        .btn-submit {
            margin-top: 2px;
            width: 100%;
            min-height: 48px;
            padding: 10px 18px;
            border: 0;
            border-radius: 999px;
            background: var(--teal);
            color: #ffffff;
            font-family: 'Manrope', sans-serif;
            font-size: 15px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            cursor: pointer;
            box-shadow: 0 8px 20px rgba(47, 122, 110, 0.28);
        }

        .btn-submit:hover {
            background: var(--teal-dark);
        }

        .auth-footer {
            text-align: center;
            margin-top: 18px;
            padding-top: 14px;
            border-top: 1px solid var(--line);
            font-size: 13px;
            color: var(--muted);
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 4px;
        }

        .auth-footer-row {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: center;
            gap: 4px 6px;
        }

        .auth-footer a {
            color: var(--teal);
            font-weight: 700;
            text-decoration: none;
            white-space: nowrap;
            min-height: 44px;
            display: inline-flex;
            align-items: center;
            padding: 0 4px;
        }

        .auth-footer a:hover {
            color: var(--teal-dark);
            text-decoration: underline;
        }

        .mobile-info-link {
            display: none;
        }

        @media (max-height: 700px) and (min-width: 821px) {
            body { padding: 12px; }
            .auth-shell { min-height: auto; }
            .auth-aside { padding: 22px 24px; }
            .aside-copy { margin: 12px 0; }
            .aside-copy h2 { font-size: 22px; }
            .auth-main { padding: 24px 32px; }
            .auth-header h1 { font-size: 22px; }
            .auth-header p { margin-bottom: 14px; }
            .form-stack { gap: 10px; }
            .demo-box { padding: 10px 12px; margin-bottom: 12px; }
            .auth-footer { margin-top: 12px; padding-top: 10px; }
        }

        @media (max-width: 820px) {
            body {
                padding: 12px;
                align-items: flex-start;
            }
            .auth-shell {
                grid-template-columns: 1fr;
                max-width: 480px;
                min-height: auto;
                padding: 8px;
                border-radius: 22px;
            }
            .auth-aside {
                padding: 14px 16px 12px;
            }
            .aside-badge {
                margin-bottom: 8px;
                padding: 4px 10px;
            }
            .aside-copy {
                margin: 8px 0 0;
            }
            .aside-copy h2 {
                font-size: 20px;
                margin-bottom: 0;
            }
            .aside-copy p,
            .aside-card {
                display: none;
            }
            .auth-main {
                padding: 20px 18px;
                border-radius: 16px;
            }
            .auth-header h1 {
                font-size: 21px;
            }
            .auth-header p {
                margin-bottom: 14px;
                font-size: 13px;
            }
            .input-control {
                font-size: 16px;
            }
            .mobile-info-link {
                display: inline-flex;
            }
        }

        /* HP dengan tinggi layar terbatas (mis. iPhone Safari ±640px setelah toolbar):
           rapatkan hero & header supaya tombol "Masuk" terlihat tanpa scroll. */
        @media (max-width: 820px) and (max-height: 760px) {
            body { padding: 8px; }
            .auth-shell { padding: 6px; border-radius: 20px; }
            .auth-aside { padding: 12px 14px 10px; }
            .aside-badge { display: none; }
            .aside-copy { margin: 6px 0 0; }
            .aside-copy h2 { font-size: 18px; line-height: 1.25; }
            .auth-main { padding: 16px 16px 18px; }
            .auth-header h1 { font-size: 20px; margin-bottom: 0; }
            .auth-header p { display: none; }
            .auth-header { margin-bottom: 12px; }
            .demo-box { padding: 10px 12px; margin-bottom: 12px; }
            .form-stack { gap: 10px; }
        }

        @media (max-height: 500px) and (orientation: landscape) {
            body { padding: 8px; align-items: flex-start; }
            .aside-copy,
            .aside-card {
                display: none;
            }
            .auth-aside {
                padding: 10px 14px;
            }
            .auth-main {
                padding: 14px 16px;
            }
            .demo-pills { grid-template-columns: repeat(4, minmax(0, 1fr)); }
        }
    </style>
</head>
<body>

<div class="auth-shell">
    <aside class="auth-aside">
        <a class="aside-brand" href="{{ url('/') }}">
            <span class="aside-brand-mark" aria-hidden="true"><span></span><span></span><span></span></span>
            <span>ecobank</span>
        </a>

        <div class="aside-copy">
            <div class="aside-badge">
                <i aria-hidden="true"></i>
                <span>Sistem Bank Sampah Digital</span>
            </div>
            <h2>Ubah Sampah Jadi Tabungan Bernilai.</h2>
            <p>Pantau setoran sampah, saldo nasabah, jadwal pengumpulan, dan penukaran reward dalam satu dashboard terpadu.</p>
        </div>

        <div class="aside-card">
            <div class="aside-stats">
                <div class="aside-stat">
                    <strong>100% Digital</strong>
                    <span>Pencatatan real-time</span>
                </div>
                <div class="aside-stat">
                    <strong>Transparan</strong>
                    <span>Saldo &amp; poin akurat</span>
                </div>
            </div>
            <div class="aside-card-foot">
                <span>Cek info &amp; jadwal warga?</span>
                <a class="aside-pill" href="{{ route('pengumuman.public') }}">Info Publik</a>
            </div>
        </div>
    </aside>

    <main class="auth-main">
        <div class="auth-header">
            <h1>Selamat Datang Kembali</h1>
            <p>Masuk ke akun EcoBank Anda untuk melanjutkan aktivitas.</p>
        </div>

        @if(session('success'))
            <div class="alert-success" role="status">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if(app()->environment('local', 'staging'))
            <div class="demo-box">
                <div class="demo-title">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>
                    <span>Akses Cepat Uji Coba Akun</span>
                </div>
                <div class="demo-pills">
                    <button type="button" class="demo-pill" onclick="fillLogin('hasbi@ecobank.test')">Admin (Hasbi)</button>
                    <button type="button" class="demo-pill" onclick="fillLogin('renaldi@ecobank.test')">Admin (Renaldi)</button>
                    <button type="button" class="demo-pill" onclick="fillLogin('dhafin@ecobank.test')">Petugas (Dhafin)</button>
                    <button type="button" class="demo-pill" onclick="fillLogin('andi@email.test')">Nasabah (Andi)</button>
                </div>
            </div>
        @endif

        <form method="POST" action="{{ route('login.post') }}">
            @csrf

            <div class="form-stack">
                <div class="field-group">
                    <label class="field-label" for="emailInput">Alamat Email <span class="req" aria-hidden="true">*</span></label>
                    <div class="input-wrap">
                        <span class="input-icon" aria-hidden="true">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
                        </span>
                        <input
                            class="input-control"
                            type="email"
                            id="emailInput"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="nama@email.com"
                            autocomplete="email"
                            @error('email') aria-invalid="true" aria-describedby="err-email" @enderror
                            required
                            autofocus
                        >
                    </div>
                    @error('email')
                        <small class="field-error" id="err-email" role="alert">{{ $message }}</small>
                    @enderror
                </div>

                <div class="field-group">
                    <label class="field-label" for="passwordInput">Kata Sandi <span class="req" aria-hidden="true">*</span></label>
                    <div class="input-wrap">
                        <span class="input-icon" aria-hidden="true">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="11" x="3" y="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                        </span>
                        <input
                            class="input-control"
                            type="password"
                            id="passwordInput"
                            name="password"
                            placeholder="Masukkan kata sandi"
                            autocomplete="current-password"
                            @error('password') aria-invalid="true" aria-describedby="err-password" @enderror
                            required
                        >
                        <button type="button" class="toggle-pw" id="togglePw" aria-label="Tampilkan atau sembunyikan kata sandi" aria-pressed="false">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                        </button>
                    </div>
                    @error('password')
                        <small class="field-error" id="err-password" role="alert">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-meta">
                    <label class="remember-label">
                        <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}>
                        <span>Ingat saya</span>
                    </label>
                    @if(Route::has('password.request'))
                        <a class="forgot-link" href="{{ route('password.request') }}">Lupa kata sandi?</a>
                    @endif
                </div>

                <button class="btn-submit" type="submit">
                    <span>Masuk ke EcoBank</span>
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                </button>
            </div>
        </form>

        <div class="auth-footer">
            <div class="auth-footer-row">
                <span>Belum punya akun nasabah?</span>
                <a href="{{ route('register') }}">Daftar sekarang</a>
            </div>
            <a class="mobile-info-link" href="{{ route('pengumuman.public') }}">Lihat Info Publik &amp; Jadwal →</a>
        </div>
    </main>
</div>

<script>
@if(app()->environment('local', 'staging'))
function fillLogin(email) {
    document.getElementById('emailInput').value = email;
    document.getElementById('passwordInput').value = 'password';
}
@endif

document.getElementById('togglePw').addEventListener('click', function () {
    const input = document.getElementById('passwordInput');
    const isHidden = input.type === 'password';
    input.type = isHidden ? 'text' : 'password';
    this.setAttribute('aria-pressed', isHidden ? 'true' : 'false');
});
</script>

</body>
</html>
