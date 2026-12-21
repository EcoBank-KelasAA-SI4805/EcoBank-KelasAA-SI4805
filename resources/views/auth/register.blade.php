<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Nasabah Baru · EcoBank</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --teal: #1ca098;
            --teal-dark: #15827b;
            --bg-mint: #dff4f3;
            --yellow: #fde068;
            --yellow-hover: #fbd341;
            --ink: #1e2246;
            --ink-body: #4a5568;
            --muted: #8a94a6;
            --line: #e6efef;
            --danger: #e11d48;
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
            padding: 24px;
            -webkit-font-smoothing: antialiased;
        }

        .auth-shell {
            width: 100%;
            max-width: 1020px;
            background: var(--teal);
            border-radius: 30px;
            padding: 12px;
            display: grid;
            grid-template-columns: 36% 64%;
            box-shadow: 0 28px 60px rgba(21, 130, 123, 0.18), 0 8px 20px rgba(30, 34, 70, 0.06);
            overflow: hidden;
        }

        .auth-aside {
            position: relative;
            padding: 36px 28px 32px;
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
        }

        .aside-brand-mark {
            width: 40px;
            height: 40px;
            border-radius: 13px;
            background: rgba(255, 255, 255, 0.18);
            border: 1px solid rgba(255, 255, 255, 0.28);
            display: flex;
            align-items: flex-end;
            justify-content: center;
            gap: 3.5px;
            padding: 9px;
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
            margin: 24px 0;
        }

        .aside-copy h2 {
            font-family: 'Manrope', sans-serif;
            font-weight: 800;
            font-size: 25px;
            line-height: 1.24;
            letter-spacing: -0.5px;
            margin: 0 0 12px;
        }

        .aside-copy p {
            margin: 0;
            font-size: 13.5px;
            line-height: 1.6;
            color: rgba(255, 255, 255, 0.85);
        }

        .aside-card {
            position: relative;
            z-index: 1;
            background: rgba(255, 255, 255, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.22);
            border-radius: 20px;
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
            font-size: 12px;
            line-height: 1.5;
            color: rgba(255, 255, 255, 0.85);
        }

        .aside-pill {
            display: inline-block;
            background: var(--yellow);
            color: var(--ink);
            font-weight: 700;
            font-size: 12px;
            padding: 7px 14px;
            border-radius: 999px;
            text-decoration: none;
        }

        .auth-main {
            background: #ffffff;
            border-radius: 22px;
            padding: 36px 40px;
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
            margin: 0 0 22px;
            font-size: 13px;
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
            font-size: 12px;
            font-weight: 600;
            color: var(--ink);
        }

        .field-label b { color: var(--danger); }

        .input-control {
            width: 100%;
            height: 43px;
            padding: 0 14px;
            border: 1.5px solid var(--line);
            border-radius: 12px;
            font-family: inherit;
            font-size: 13px;
            color: var(--ink);
            background: #fbfdfd;
            outline: none;
            transition: border-color 0.18s ease, box-shadow 0.18s ease, background 0.18s ease;
        }

        .input-control:focus {
            border-color: var(--teal);
            background: #ffffff;
            box-shadow: 0 0 0 4px rgba(28, 160, 152, 0.13);
        }

        .field-error {
            color: var(--danger);
            font-size: 11px;
        }

        .btn-submit {
            margin-top: 20px;
            width: 100%;
            height: 46px;
            border: 0;
            border-radius: 999px;
            background: var(--teal);
            color: #ffffff;
            font-family: 'Manrope', sans-serif;
            font-size: 14px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            cursor: pointer;
            box-shadow: 0 10px 22px rgba(28, 160, 152, 0.28);
            transition: background 0.18s ease, transform 0.18s ease;
        }

        .btn-submit:hover {
            background: var(--teal-dark);
            transform: translateY(-1px);
        }

        .auth-footer {
            text-align: center;
            margin-top: 20px;
            padding-top: 16px;
            border-top: 1px solid var(--line);
            font-size: 13px;
            color: var(--muted);
        }

        .auth-footer a {
            color: var(--teal);
            font-weight: 700;
            text-decoration: none;
        }

        @media (max-width: 820px) {
            body { padding: 14px; }
            .auth-shell { grid-template-columns: 1fr; max-width: 520px; padding: 10px; }
            .auth-aside { padding: 24px 20px; }
            .aside-card { display: none; }
            .auth-main { padding: 26px 20px; }
            .form-grid { grid-template-columns: 1fr; }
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

        @if(request('from') === 'info-publik')
            <div style="background:#e2f6f4;color:#116a64;border:1px solid #bceae5;padding:12px 14px;border-radius:12px;font-size:12.5px;font-weight:600;margin-bottom:18px;display:flex;align-items:center;gap:8px;">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
                <span>Silakan daftar akun nasabah terlebih dahulu untuk mengakses Info Publik &amp; jadwal EcoBank.</span>
            </div>
        @endif

        <form method="POST" action="{{ route('register.post') }}">
            @csrf

            <div class="form-grid">
                <div class="field-group full">
                    <label class="field-label">Nama Lengkap Sesuai KTP <b>*</b></label>
                    <input class="input-control" type="text" name="name" value="{{ old('name') }}" placeholder="Contoh: Rahmat Hidayat" required>
                    @error('name')<small class="field-error">{{ $message }}</small>@enderror
                </div>

                <div class="field-group full">
                    <label class="field-label">Alamat Email <b>*</b></label>
                    <input class="input-control" type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" required>
                    @error('email')<small class="field-error">{{ $message }}</small>@enderror
                </div>

                <div class="field-group">
                    <label class="field-label">NIK (16 Digit)</label>
                    <input class="input-control" type="text" name="nik" value="{{ old('nik') }}" placeholder="3201xxxxxxxxxxxx" maxlength="16" inputmode="numeric">
                    @error('nik')<small class="field-error">{{ $message }}</small>@enderror
                </div>

                <div class="field-group">
                    <label class="field-label">Nomor HP (WhatsApp)</label>
                    <input class="input-control" type="text" name="no_hp" value="{{ old('no_hp') }}" placeholder="08xxxxxxxxxx">
                    @error('no_hp')<small class="field-error">{{ $message }}</small>@enderror
                </div>

                <div class="field-group">
                    <label class="field-label">RW Domisili</label>
                    <input class="input-control" type="text" name="rw" value="{{ old('rw') }}" placeholder="Contoh: 05">
                    @error('rw')<small class="field-error">{{ $message }}</small>@enderror
                </div>

                <div class="field-group">
                    <label class="field-label">Alamat Domisili</label>
                    <input class="input-control" type="text" name="alamat" value="{{ old('alamat') }}" placeholder="Jl. Mawar No. 12, RT 01 / RW 05">
                    @error('alamat')<small class="field-error">{{ $message }}</small>@enderror
                </div>

                <div class="field-group">
                    <label class="field-label">Kata Sandi <b>*</b></label>
                    <input class="input-control" type="password" name="password" placeholder="Minimal 6 karakter" required>
                    @error('password')<small class="field-error">{{ $message }}</small>@enderror
                </div>

                <div class="field-group">
                    <label class="field-label">Ulangi Kata Sandi <b>*</b></label>
                    <input class="input-control" type="password" name="password_confirmation" placeholder="Ulangi kata sandi" required>
                </div>
            </div>

            <button class="btn-submit" type="submit">
                <span>Daftar Akun Baru</span>
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
            </button>
        </form>

        <div class="auth-footer">
            Sudah memiliki akun? <a href="{{ route('login') }}">Masuk di sini</a>
        </div>
    </main>
</div>

</body>
</html>
