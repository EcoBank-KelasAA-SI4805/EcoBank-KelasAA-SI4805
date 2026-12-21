<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Daftar akun nasabah baru EcoBank — Sistem Bank Sampah Digital untuk mulai menabung sampah dan mengumpulkan poin reward.">
    <meta name="theme-color" content="#4f9d8f">
    <title>Daftar Nasabah Baru · EcoBank</title>
    <link rel="preload" href="{{ asset('fonts/dm-sans-latin.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="{{ asset('fonts/manrope-latin.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="{{ asset('css/fonts.css') }}?v={{ filemtime(public_path('css/fonts.css')) }}">
    <style>
        :root {
            --teal: #2f7a6e;
            --teal-dark: #235f56;
            --teal-hero: #1f7a72;
            --bg-mint: #dff4f3;
            --yellow: #fde068;
            --yellow-hover: #fbd341;
            --ink: #1e2246;
            --ink-body: #334155;
            --muted: #475569;
            --line: #d6e4e4;
            --danger: #be123c;
        }

        * { box-sizing: border-box; }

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
            max-width: 1020px;
            background: var(--teal-hero);
            border-radius: 28px;
            padding: 12px;
            display: grid;
            grid-template-columns: 36% 64%;
            box-shadow: 0 28px 60px rgba(21, 130, 123, 0.18), 0 8px 20px rgba(30, 34, 70, 0.06);
            overflow: hidden;
        }

        .auth-aside {
            position: relative;
            padding: 32px 26px 28px;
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
            background: rgba(255, 255, 255, 0.08);
            top: -70px;
            right: -60px;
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

        .aside-copy h2 {
            font-family: 'Manrope', sans-serif;
            font-weight: 800;
            font-size: 25px;
            line-height: 1.24;
            letter-spacing: -0.5px;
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
            padding: 18px;
        }

        .aside-card strong {
            display: block;
            font-family: 'Manrope', sans-serif;
            font-size: 14px;
            margin-bottom: 6px;
        }

        .aside-card p {
            margin: 0 0 14px;
            font-size: 12.5px;
            line-height: 1.5;
            color: rgba(255, 255, 255, 0.92);
        }

        .aside-pill {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 38px;
            background: var(--yellow);
            color: var(--ink);
            font-weight: 700;
            font-size: 12.5px;
            padding: 7px 15px;
            border-radius: 999px;
            text-decoration: none;
        }

        .aside-pill:hover {
            background: var(--yellow-hover);
        }

        .auth-main {
            background: #ffffff;
            border-radius: 20px;
            padding: 34px 38px;
        }

        .auth-header h1 {
            font-family: 'Manrope', sans-serif;
            font-weight: 800;
            font-size: 24px;
            letter-spacing: -0.5px;
            color: var(--ink);
            margin: 0 0 6px;
        }

        .auth-header p {
            margin: 0 0 20px;
            font-size: 13.5px;
            color: var(--muted);
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
        }

        .field-group {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .field-group.full {
            grid-column: 1 / -1;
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

        .input-control {
            width: 100%;
            min-height: 44px;
            padding: 0 14px;
            border: 1.5px solid var(--line);
            border-radius: 12px;
            font-family: inherit;
            font-size: 14px;
            color: var(--ink);
            background: #fbfdfd;
            outline: none;
        }

        .input-control:focus {
            border-color: var(--teal);
            background: #ffffff;
        }

        .input-control[aria-invalid="true"] {
            border-color: var(--danger);
        }

        .field-error {
            color: var(--danger);
            font-size: 12px;
            font-weight: 600;
        }

        .btn-submit {
            margin-top: 18px;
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
            gap: 8px;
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

        @media (max-height: 700px) and (min-width: 821px) {
            body { padding: 12px; }
            .auth-aside { padding: 22px 22px; }
            .auth-main { padding: 22px 28px; }
            .form-grid { gap: 10px; }
            .auth-header p { margin-bottom: 12px; }
            .btn-submit { margin-top: 12px; }
            .auth-footer { margin-top: 12px; padding-top: 10px; }
        }

        @media (max-width: 820px) {
            body { padding: 12px; align-items: flex-start; }
            .auth-shell { grid-template-columns: 1fr; max-width: 520px; padding: 8px; border-radius: 22px; }
            .auth-aside { padding: 14px 16px 12px; }
            .aside-copy { margin: 8px 0 0; }
            .aside-copy h2 { font-size: 20px; margin-bottom: 0; }
            .aside-copy p,
            .aside-card { display: none; }
            .auth-main { padding: 20px 18px; border-radius: 16px; }
            .form-grid { grid-template-columns: 1fr; }
            .input-control { font-size: 16px; }
        }

        /* HP dengan tinggi layar terbatas: hero ringkas seperti halaman login */
        @media (max-width: 820px) and (max-height: 760px) {
            body { padding: 8px; }
            .auth-shell { padding: 6px; border-radius: 20px; }
            .auth-aside { padding: 12px 14px 10px; }
            .aside-badge { display: none; }
            .aside-copy { margin: 6px 0 0; }
            .aside-copy h2 { font-size: 18px; line-height: 1.25; }
            .auth-main { padding: 16px 16px 18px; }
            .auth-header h1 { font-size: 20px; }
        }

        @media (max-height: 500px) and (orientation: landscape) {
            body { padding: 8px; align-items: flex-start; }
            .aside-copy,
            .aside-card { display: none; }
            .auth-aside { padding: 10px 14px; }
            .auth-main { padding: 14px 16px; }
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
            <h2>Bergabung Bersama Nasabah EcoBank.</h2>
            <p>Mulai pilah sampah rumah tangga Anda, setor ke drop point terdekat, dan kumpulkan saldo serta poin reward menarik.</p>
        </div>

        <div class="aside-card">
            <strong>Sudah punya akun?</strong>
            <p>Langsung masuk untuk melihat saldo tabungan dan riwayat setoran Anda.</p>
            <a class="aside-pill" href="{{ route('login') }}">Masuk Sekarang</a>
        </div>
    </aside>

    <main class="auth-main">
        <div class="auth-header">
            <h1>Pendaftaran Nasabah Baru</h1>
            <p>Lengkapi data diri Anda untuk membuat rekening bank sampah.</p>
        </div>

        <form method="POST" action="{{ route('register.post') }}">
            @csrf

            <div class="form-grid">
                <div class="field-group full">
                    <label class="field-label" for="regName">Nama Lengkap Sesuai KTP <span class="req" aria-hidden="true">*</span></label>
                    <input class="input-control" id="regName" type="text" name="name" value="{{ old('name') }}" placeholder="Contoh: Rahmat Hidayat" autocomplete="name" @error('name') aria-invalid="true" aria-describedby="err-name" @enderror required>
                    @error('name')<small class="field-error" id="err-name" role="alert">{{ $message }}</small>@enderror
                </div>

                <div class="field-group full">
                    <label class="field-label" for="regEmail">Alamat Email <span class="req" aria-hidden="true">*</span></label>
                    <input class="input-control" id="regEmail" type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" autocomplete="email" @error('email') aria-invalid="true" aria-describedby="err-email" @enderror required>
                    @error('email')<small class="field-error" id="err-email" role="alert">{{ $message }}</small>@enderror
                </div>

                <div class="field-group">
                    <label class="field-label" for="regNik">NIK (16 Digit)</label>
                    <input class="input-control" id="regNik" type="text" name="nik" value="{{ old('nik') }}" placeholder="3201xxxxxxxxxxxx" maxlength="16" inputmode="numeric" pattern="[0-9]{16}" @error('nik') aria-invalid="true" aria-describedby="err-nik" @enderror>
                    @error('nik')<small class="field-error" id="err-nik" role="alert">{{ $message }}</small>@enderror
                </div>

                <div class="field-group">
                    <label class="field-label" for="regHp">Nomor HP (WhatsApp)</label>
                    <input class="input-control" id="regHp" type="tel" name="no_hp" value="{{ old('no_hp') }}" placeholder="08xxxxxxxxxx" inputmode="tel" autocomplete="tel" pattern="08[0-9]{8,12}" @error('no_hp') aria-invalid="true" aria-describedby="err-no_hp" @enderror>
                    @error('no_hp')<small class="field-error" id="err-no_hp" role="alert">{{ $message }}</small>@enderror
                </div>

                <div class="field-group">
                    <label class="field-label" for="regRw">RW Domisili</label>
                    <input class="input-control" id="regRw" type="text" name="rw" value="{{ old('rw') }}" placeholder="Contoh: 05" inputmode="numeric" maxlength="3" @error('rw') aria-invalid="true" aria-describedby="err-rw" @enderror>
                    @error('rw')<small class="field-error" id="err-rw" role="alert">{{ $message }}</small>@enderror
                </div>

                <div class="field-group">
                    <label class="field-label" for="regAlamat">Alamat Domisili</label>
                    <input class="input-control" id="regAlamat" type="text" name="alamat" value="{{ old('alamat') }}" placeholder="Jl. Mawar No. 12, RT 01 / RW 05" autocomplete="street-address" @error('alamat') aria-invalid="true" aria-describedby="err-alamat" @enderror>
                    @error('alamat')<small class="field-error" id="err-alamat" role="alert">{{ $message }}</small>@enderror
                </div>

                <div class="field-group">
                    <label class="field-label" for="regPassword">Kata Sandi <span class="req" aria-hidden="true">*</span></label>
                    <input class="input-control" id="regPassword" type="password" name="password" placeholder="Minimal 6 karakter" autocomplete="new-password" @error('password') aria-invalid="true" aria-describedby="err-password" @enderror required>
                    @error('password')<small class="field-error" id="err-password" role="alert">{{ $message }}</small>@enderror
                </div>

                <div class="field-group">
                    <label class="field-label" for="regPasswordConfirm">Ulangi Kata Sandi <span class="req" aria-hidden="true">*</span></label>
                    <input class="input-control" id="regPasswordConfirm" type="password" name="password_confirmation" placeholder="Ulangi kata sandi" autocomplete="new-password" required>
                </div>
            </div>

            <button class="btn-submit" type="submit">
                <span>Daftar Akun Baru</span>
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
            </button>
        </form>

        <div class="auth-footer">
            <div class="auth-footer-row">
                <span>Sudah memiliki akun?</span>
                <a href="{{ route('login') }}">Masuk di sini</a>
            </div>
            <a href="{{ route('pengumuman.public') }}">Lihat Info Publik &amp; Jadwal →</a>
        </div>
    </main>
</div>

</body>
</html>
