<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk · EcoBank</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --teal: #1ca098;
            --teal-dark: #15827b;
            --teal-soft: #e3f6f5;
            --bg-mint: #dff4f3;
            --yellow: #fde068;
            --yellow-hover: #fbd341;
            --ink: #1e2246;
            --ink-body: #4a5568;
            --muted: #8a94a6;
            --line: #e6efef;
            --danger: #e11d48;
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
            padding: 24px;
            -webkit-font-smoothing: antialiased;
        }

        .auth-shell {
            width: 100%;
            max-width: 980px;
            min-height: 600px;
            background: var(--teal);
            border-radius: 30px;
            padding: 12px;
            display: grid;
            grid-template-columns: 42% 58%;
            box-shadow: 0 28px 60px rgba(21, 130, 123, 0.18), 0 8px 20px rgba(30, 34, 70, 0.06);
            overflow: hidden;
        }

        /* Left Teal Panel */
        .auth-aside {
            position: relative;
            padding: 36px 32px 32px;
            color: #ffffff;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            overflow: hidden;
        }

        .auth-aside::before {
            content: '';
            position: absolute;
            width: 260px;
            height: 260px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.07);
            top: -80px;
            right: -70px;
            pointer-events: none;
        }

        .auth-aside::after {
            content: '';
            position: absolute;
            width: 200px;
            height: 200px;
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
            backdrop-filter: blur(6px);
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
            margin: 28px 0;
        }

        .aside-badge {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 6px 12px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.16);
            font-size: 11.5px;
            font-weight: 600;
            letter-spacing: 0.2px;
            margin-bottom: 16px;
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
            font-size: 28px;
            line-height: 1.22;
            letter-spacing: -0.6px;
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
            padding: 18px 20px;
            backdrop-filter: blur(8px);
        }

        .aside-stats {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            margin-bottom: 14px;
        }

        .aside-stat {
            background: rgba(255, 255, 255, 0.12);
            border-radius: 14px;
            padding: 11px 12px;
        }

        .aside-stat strong {
            display: block;
            font-family: 'Manrope', sans-serif;
            font-size: 17px;
            font-weight: 800;
            color: #ffffff;
        }

        .aside-stat span {
            font-size: 11px;
            color: rgba(255, 255, 255, 0.82);
        }

        .aside-card-foot {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            font-size: 12px;
            color: rgba(255, 255, 255, 0.9);
        }

        .aside-pill {
            background: var(--yellow);
            color: var(--ink);
            font-weight: 700;
            font-size: 11.5px;
            padding: 6px 13px;
            border-radius: 999px;
            text-decoration: none;
            white-space: nowrap;
            transition: background 0.18s ease, transform 0.18s ease;
        }

        .aside-pill:hover {
            background: var(--yellow-hover);
            transform: translateY(-1px);
        }

        /* Right White Panel */
        .auth-main {
            background: #ffffff;
            border-radius: 22px;
            padding: 40px 44px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .auth-header h1 {
            font-family: 'Manrope', sans-serif;
            font-weight: 800;
            font-size: 26px;
            letter-spacing: -0.6px;
            color: var(--ink);
            margin: 0 0 6px;
        }

        .auth-header p {
            margin: 0 0 24px;
            font-size: 13.5px;
            color: var(--muted);
        }

        .alert-success {
            background: #e2f6f4;
            color: #116a64;
            border: 1px solid #bceae5;
            padding: 12px 14px;
            border-radius: 12px;
            font-size: 12.5px;
            font-weight: 600;
            margin-bottom: 18px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .demo-box {
            background: #f5fbfb;
            border: 1px solid #d9efef;
            border-radius: 14px;
            padding: 13px 15px;
            margin-bottom: 22px;
        }

        .demo-title {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 11.5px;
            font-weight: 700;
            color: var(--teal-dark);
            margin-bottom: 9px;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }

        .demo-pills {
            display: flex;
            flex-wrap: wrap;
            gap: 7px;
        }

        .demo-pill {
            border: 1px solid #cbe6e4;
            background: #ffffff;
            color: var(--ink);
            padding: 6px 11px;
            border-radius: 999px;
            font-size: 11.5px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.16s ease;
            font-family: inherit;
        }

        .demo-pill:hover {
            background: var(--teal);
            border-color: var(--teal);
            color: #ffffff;
        }

        .form-stack {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .field-group {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .field-label {
            font-size: 12.5px;
            font-weight: 600;
            color: var(--ink);
        }

        .input-wrap {
            position: relative;
            display: flex;
            align-items: center;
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
            height: 46px;
            padding: 0 42px 0 42px;
            border: 1.5px solid var(--line);
            border-radius: 13px;
            font-family: inherit;
            font-size: 13.5px;
            color: var(--ink);
            background: #fbfdfd;
            outline: none;
            transition: border-color 0.18s ease, box-shadow 0.18s ease, background 0.18s ease;
        }

        .input-control::placeholder {
            color: #a0aec0;
        }

        .input-control:focus {
            border-color: var(--teal);
            background: #ffffff;
            box-shadow: 0 0 0 4px rgba(28, 160, 152, 0.13);
        }

        .toggle-pw {
            position: absolute;
            right: 10px;
            border: 0;
            background: transparent;
            color: var(--muted);
            width: 32px;
            height: 32px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: color 0.15s ease, background 0.15s ease;
        }

        .toggle-pw:hover {
            color: var(--teal);
            background: var(--teal-soft);
        }

        .field-error {
            color: var(--danger);
            font-size: 11.5px;
            font-weight: 500;
        }

        .form-meta {
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 12.5px;
            color: var(--ink-body);
            margin-top: 2px;
        }

        .remember-label {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            user-select: none;
        }

        .remember-label input {
            accent-color: var(--teal);
            width: 15px;
            height: 15px;
            cursor: pointer;
        }

        .forgot-link {
            color: var(--teal);
            font-weight: 600;
            text-decoration: none;
        }

        .forgot-link:hover {
            color: var(--teal-dark);
            text-decoration: underline;
        }

        .btn-submit {
            margin-top: 6px;
            width: 100%;
            height: 48px;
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
            gap: 9px;
            cursor: pointer;
            box-shadow: 0 10px 22px rgba(28, 160, 152, 0.28);
            transition: background 0.18s ease, transform 0.18s ease, box-shadow 0.18s ease;
        }

        .btn-submit:hover {
            background: var(--teal-dark);
            transform: translateY(-1px);
            box-shadow: 0 14px 26px rgba(28, 160, 152, 0.34);
        }

        .btn-submit:active {
            transform: translateY(0);
        }

        .auth-footer {
            text-align: center;
            margin-top: 24px;
            padding-top: 20px;
            border-top: 1px solid var(--line);
            font-size: 13px;
            color: var(--muted);
        }

        .auth-footer a {
            color: var(--teal);
            font-weight: 700;
            text-decoration: none;
        }

        .auth-footer a:hover {
            color: var(--teal-dark);
            text-decoration: underline;
        }

        @media (max-width: 820px) {
            body {
                padding: 14px;
            }
            .auth-shell {
                grid-template-columns: 1fr;
                max-width: 480px;
                min-height: auto;
                padding: 10px;
                border-radius: 24px;
            }
            .auth-aside {
                padding: 24px 22px;
            }
            .aside-copy {
                margin: 18px 0 0;
            }
            .aside-copy h2 {
                font-size: 22px;
            }
            .aside-card {
                display: none;
            }
            .auth-main {
                padding: 28px 22px;
                border-radius: 18px;
            }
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
                    <span>Saldo & poin akurat</span>
                </div>
            </div>
            <div class="aside-card-foot">
                <span>Cek info & jadwal warga?</span>
                <a class="aside-pill" href="{{ route('register', ['from' => 'info-publik']) }}">Info Publik</a>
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

        <form method="POST" action="{{ route('login.post') }}">
            @csrf

            <div class="form-stack">
                <div class="field-group">
                    <label class="field-label" for="emailInput">Alamat Email</label>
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
                            required
                            autofocus
                        >
                    </div>
                    @error('email')
                        <small class="field-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="field-group">
                    <label class="field-label" for="passwordInput">Kata Sandi</label>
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
                            required
                        >
                        <button type="button" class="toggle-pw" id="togglePw" aria-label="Tampilkan atau sembunyikan kata sandi">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                        </button>
                    </div>
                    @error('password')
                        <small class="field-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-meta">
                    <label class="remember-label">
                        <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}>
                        <span>Ingat saya</span>
                    </label>
                    <a class="forgot-link" href="#" onclick="alert('Untuk keperluan praktikum, gunakan password default: password'); return false;">Lupa kata sandi?</a>
                </div>

                <button class="btn-submit" type="submit">
                    <span>Masuk ke EcoBank</span>
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                </button>
            </div>
        </form>

        <div class="auth-footer">
            Belum punya akun nasabah?
            <a href="{{ route('register') }}">Daftar sekarang</a>
        </div>
    </main>
</div>

<script>
function fillLogin(email) {
    document.getElementById('emailInput').value = email;
    document.getElementById('passwordInput').value = 'password';
}

document.getElementById('togglePw').addEventListener('click', function () {
    const input = document.getElementById('passwordInput');
    input.type = input.type === 'password' ? 'text' : 'password';
});
</script>

</body>
</html>
