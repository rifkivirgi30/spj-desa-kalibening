<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#123c2b">
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}?v=20261125-2">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}?v=20261125-2">
    <title>Login - Sistem Pengelolaan Dokumen Surat Pertanggungjawaban Kegiatan Desa Kalibening</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['"Plus Jakarta Sans"', 'Inter', 'sans-serif'] }
                }
            }
        }
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/visual-refresh.css') }}?v=20261213">
    <style>
        :root { color-scheme: light; min-height: 100%; background: #0d2f25; }
        * { box-sizing: border-box; }
        html, body { min-height: 100%; background: #0d2f25 !important; }
        body { margin: 0; font-family: 'Plus Jakarta Sans', 'Inter', sans-serif; }
        .login-scene {
            min-height: 100svh;
            display: grid;
            place-items: center;
            overflow-x: hidden;
            overflow-y: auto;
            padding: clamp(1rem, 4vw, 3rem);
            background:
                radial-gradient(ellipse at 12% 8%, rgba(102, 180, 137, .32), transparent 32rem),
                radial-gradient(ellipse at 90% 82%, rgba(24, 119, 86, .42), transparent 34rem),
                linear-gradient(135deg, #0d2f25 0%, #123d2c 46%, #102b28 100%) !important;
            position: relative;
            isolation: isolate;
        }
        .login-scene::before,
        .login-scene::after {
            content: "";
            position: absolute;
            z-index: -1;
            pointer-events: none;
        }
        .login-scene::before {
            width: 76vw;
            height: 43vh;
            min-height: 18rem;
            left: -8vw;
            bottom: -13vh;
            background: linear-gradient(155deg, rgba(64, 137, 99, .72), rgba(15, 76, 57, .92));
            clip-path: polygon(0 45%, 12% 32%, 21% 42%, 34% 14%, 47% 39%, 60% 21%, 72% 43%, 86% 18%, 100% 37%, 100% 100%, 0 100%);
            opacity: .76;
        }
        .login-scene::after {
            width: 77vw;
            height: 35vh;
            min-height: 14rem;
            right: -13vw;
            bottom: -15vh;
            background: linear-gradient(145deg, rgba(22, 103, 72, .78), rgba(7, 52, 43, .96));
            clip-path: polygon(0 48%, 13% 27%, 27% 42%, 40% 18%, 53% 36%, 68% 13%, 81% 40%, 92% 22%, 100% 31%, 100% 100%, 0 100%);
        }
        .login-shell {
            width: min(100%, 1100px);
            min-height: 620px;
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(390px, .84fr);
            overflow: hidden;
            border: 1px solid rgba(255,255,255,.55);
            border-radius: 30px;
            background: rgba(255,255,255,.94);
            box-shadow: 0 32px 90px rgba(3, 22, 17, .34);
            backdrop-filter: blur(18px);
        }
        .login-brand {
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            overflow: hidden;
            padding: clamp(2rem, 5vw, 4.5rem);
            color: white;
            background:
                radial-gradient(ellipse at 75% 13%, rgba(113, 185, 144, .4), transparent 24rem),
                linear-gradient(145deg, rgba(13, 57, 40, .97), rgba(15, 91, 62, .94));
        }
        .login-brand::before,
        .login-brand::after {
            content: "";
            position: absolute;
            pointer-events: none;
            border-radius: 50%;
        }
        .login-brand::before {
            width: 28rem;
            height: 28rem;
            right: -12rem;
            top: 10rem;
            border: 1px solid rgba(255,255,255,.14);
            box-shadow: 0 0 0 2.2rem rgba(255,255,255,.025), 0 0 0 4.4rem rgba(255,255,255,.02);
        }
        .login-brand::after {
            width: 21rem;
            height: 12rem;
            right: 0;
            bottom: 0;
            border-radius: 100% 0 0 0;
            background: linear-gradient(145deg, rgba(93, 166, 120, .44), rgba(17, 88, 61, .04));
        }
        .brand-content, .brand-footer { position: relative; z-index: 1; }
        .brand-mark {
            display: inline-grid;
            width: 58px;
            height: 58px;
            place-items: center;
            border: 1px solid rgba(255,255,255,.28);
            border-radius: 18px;
            background: rgba(255,255,255,.12);
            box-shadow: 0 12px 28px rgba(0,0,0,.12);
        }
        .brand-overline {
            margin-top: clamp(3rem, 9vh, 6rem);
            color: #bce8ce;
            font-size: .9rem;
            font-weight: 800;
            letter-spacing: .16em;
            text-transform: uppercase;
        }
        .brand-title {
            max-width: 570px;
            margin: .9rem 0 0;
            font-size: clamp(2rem, 3.5vw, 3.15rem);
            font-weight: 800;
            line-height: 1.15;
            letter-spacing: -.045em;
        }
        .brand-location {
            margin-top: 1.1rem;
            color: rgba(255,255,255,.82);
            font-size: 1.1rem;
            line-height: 1.7;
        }
        .brand-footer { color: rgba(255,255,255,.7); font-size: .9rem; }
        .login-form-side {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: clamp(1.5rem, 4vw, 3.5rem);
            background: linear-gradient(160deg, #fff 0%, #f8fbf9 100%);
        }
        .login-form-wrap { width: min(100%, 390px); }
        .form-kicker {
            display: inline-flex;
            align-items: center;
            gap: .55rem;
            color: #126143;
            font-size: .85rem;
            font-weight: 800;
            letter-spacing: .08em;
            text-transform: uppercase;
        }
        .form-kicker::before { content: ""; width: 8px; height: 8px; border-radius: 50%; background: #1d9b67; }
        .form-title { margin: .65rem 0 0; color: #16231d; font-size: 2rem; font-weight: 800; letter-spacing: -.04em; }
        .form-intro { margin: .5rem 0 2rem; color: #607166; font-size: 1rem; line-height: 1.65; }
        .login-field { margin-top: 1.2rem; }
        .login-field label { display: block; margin-bottom: .55rem; color: #26392f; font-size: .95rem; font-weight: 700; }
        .login-input {
            display: block;
            width: 100%;
            min-height: 3.45rem;
            padding: .8rem 1rem;
            border: 1px solid #cfddd4;
            border-radius: 13px;
            outline: none;
            background: white;
            color: #17211c;
            font: inherit;
            font-size: 1rem;
            transition: border-color .18s ease, box-shadow .18s ease;
        }
        .login-input::placeholder { color: #91a198; }
        .login-input:focus { border-color: #16845a; box-shadow: 0 0 0 4px rgba(22,132,90,.12); }
        .login-input.has-error { border-color: #e27b7b; background: #fffafa; }
        .login-input-wrap { position: relative; }
        .login-input-wrap .login-input { padding-right: 3.25rem; }
        .password-toggle {
            position: absolute;
            inset: 0 .25rem 0 auto;
            display: grid;
            width: 2.75rem;
            place-items: center;
            border: 0;
            border-radius: 10px;
            background: transparent;
            color: #687b70;
            cursor: pointer;
        }
        .password-toggle:focus-visible { outline: 3px solid rgba(22,132,90,.35); }
        .login-options { display: flex; align-items: center; justify-content: space-between; gap: 1rem; margin-top: 1.15rem; }
        .remember-label { display: inline-flex; align-items: center; gap: .55rem; color: #506258; font-size: .9rem; cursor: pointer; }
        .remember-label input { width: 1.1rem; height: 1.1rem; accent-color: #126143; }
        .forgot-link { color: #126143; font-size: .9rem; font-weight: 700; text-decoration: none; }
        .forgot-link:hover { text-decoration: underline; }
        .login-submit {
            display: flex;
            width: 100%;
            min-height: 3.5rem;
            align-items: center;
            justify-content: center;
            margin-top: 1.7rem;
            border: 0;
            border-radius: 13px;
            background: linear-gradient(105deg, #124b34, #087852);
            box-shadow: 0 10px 22px rgba(18,75,52,.2);
            color: white;
            font: inherit;
            font-size: 1rem;
            font-weight: 800;
            cursor: pointer;
            transition: transform .18s ease, box-shadow .18s ease, filter .18s ease;
        }
        .login-submit:hover { transform: translateY(-1px); box-shadow: 0 14px 26px rgba(18,75,52,.25); filter: brightness(1.05); }
        .login-submit:focus-visible { outline: 3px solid rgba(22,132,90,.4); outline-offset: 3px; }
        .login-alert { margin-bottom: 1rem; padding: .85rem 1rem; border: 1px solid #b8e3ca; border-radius: 12px; background: #effaf3; color: #14532d; font-size: .9rem; font-weight: 600; }
        .field-error { margin: .4rem 0 0; color: #b42332; font-size: .85rem; font-weight: 600; }
        .login-help { margin: 1.35rem 0 0; color: #718178; font-size: .88rem; line-height: 1.55; text-align: center; }
        @media (max-width: 760px) {
            html, body { width: 100%; height: 100%; min-height: 0; overflow: hidden; }
            .login-scene { width: 100%; height: 100vh; height: 100svh; min-height: 0; padding: 1.1rem; overflow: hidden; background-color: #0d2f25 !important; }
            .login-scene::before { width: 145vw; height: 60vh; left: -55vw; bottom: -12vh; opacity: .9; }
            .login-scene::after { width: 145vw; height: 48vh; right: -60vw; bottom: -12vh; }
            .login-shell { width: min(100%, 480px); height: auto; max-height: calc(100svh - 2.2rem); min-height: 0; grid-template-columns: 1fr; grid-template-rows: auto auto; border: 1px solid rgba(255,255,255,.72); border-radius: 22px; }
            .login-brand { min-height: 0; padding: .9rem 1.1rem; }
            .brand-content { display: grid; grid-template-columns: 42px minmax(0, 1fr); grid-template-rows: auto auto; align-items: center; column-gap: .75rem; }
            .brand-mark { grid-column: 1; grid-row: 1 / span 2; width: 42px; height: 42px; border-radius: 13px; }
            .brand-mark svg { width: 23px; height: 23px; }
            .brand-overline { grid-column: 2; grid-row: 1; align-self: end; margin: 0; font-size: .68rem; letter-spacing: .12em; }
            .brand-title { grid-column: 2; grid-row: 2; align-self: start; max-width: 440px; margin: .15rem 0 0; font-size: clamp(1.05rem, 4.6vw, 1.35rem); line-height: 1.2; letter-spacing: -.025em; }
            .brand-location { display: none; }
            .brand-footer { display: none; }
            .login-form-side { min-height: 0; padding: 1.15rem 1.2rem 1.25rem; }
            .login-form-wrap { width: min(100%, 390px); }
            .form-kicker { font-size: .72rem; }
            .form-title { margin-top: .35rem; font-size: 1.55rem; }
            .form-intro { margin: .25rem 0 .85rem; font-size: .9rem; line-height: 1.45; }
            .login-field { margin-top: .8rem; }
            .login-field label { margin-bottom: .35rem; font-size: .88rem; }
            .login-input { min-height: 3rem; padding: .65rem .85rem; border-radius: 11px; font-size: .95rem; }
            .login-options { margin-top: .8rem; }
            .remember-label, .forgot-link { font-size: .82rem; }
            .login-submit { min-height: 3.05rem; margin-top: 1.1rem; border-radius: 11px; font-size: .95rem; }
            .login-help { margin-top: .9rem; font-size: .8rem; }
        }
        @media (max-width: 380px) {
            .login-scene { padding: .75rem; }
            .login-shell { border-radius: 18px; }
            .login-brand { padding: .75rem .9rem; }
            .brand-content { grid-template-columns: 36px minmax(0, 1fr); column-gap: .6rem; }
            .brand-mark { width: 36px; height: 36px; border-radius: 11px; }
            .brand-title { font-size: 1.02rem; }
            .brand-overline { font-size: .62rem; }
            .login-form-side { padding: .9rem .95rem 1rem; }
            .login-options { gap: .5rem; }
        }
        @media (max-width: 760px) and (max-height: 650px) {
            .login-scene { padding-block: .55rem; }
            .login-brand { padding-block: .65rem; }
            .login-form-side { padding-block: .65rem; }
            .form-intro { margin-bottom: .45rem; }
            .login-field { margin-top: .55rem; }
            .login-input { min-height: 2.75rem; }
            .login-options { margin-top: .55rem; }
            .login-submit { min-height: 2.8rem; margin-top: .75rem; }
            .login-help { margin-top: .55rem; }
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { scroll-behavior: auto !important; transition-duration: .01ms !important; animation-duration: .01ms !important; }
        }
    </style>
</head>
<body>
    <main class="login-scene">
        <section class="login-shell" aria-label="Login Sistem Pengelolaan Dokumen SPJ">
            <div class="login-brand">
                <div class="brand-content">
                    <div class="brand-mark" aria-hidden="true">
                        <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M7 3.75h7l4 4v12.5H7a2 2 0 0 1-2-2v-12a2 2 0 0 1 2-2Z"/><path d="M14 3.75v4h4M9 12h6M9 15.5h6"/>
                        </svg>
                    </div>
                    <p class="brand-overline">Pemerintah Desa Kalibening</p>
                    <h1 class="brand-title">Sistem Pengelolaan Dokumen Surat Pertanggungjawaban Kegiatan</h1>
                    <p class="brand-location">Desa Kalibening</p>
                </div>
                <p class="brand-footer">&copy; {{ date('Y') }} Pemerintah Desa Kalibening</p>
            </div>

            <div class="login-form-side">
                <div class="login-form-wrap">
                    <p class="form-kicker">Panel Administrasi</p>
                    <h2 class="form-title">Selamat datang</h2>
                    <p class="form-intro">Masuk menggunakan akun yang telah terdaftar.</p>

                    @if (session('status'))
                        <div class="login-alert" role="status">{{ session('status') }}</div>
                    @endif

                    <form action="{{ route('login.store') }}" method="POST">
                        @csrf
                        <div class="login-field">
                            <label for="username">Username</label>
                            <input type="text" name="username" id="username" value="{{ old('username') }}" required autofocus autocomplete="username"
                                class="login-input @error('username') has-error @enderror" placeholder="Masukkan username" @error('username') aria-describedby="username-error" @enderror>
                            @error('username')
                                <p class="field-error" id="username-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="login-field">
                            <label for="password">Kata Sandi</label>
                            <div class="login-input-wrap">
                                <input type="password" name="password" id="password" required autocomplete="current-password"
                                    class="login-input @error('password') has-error @enderror" placeholder="Masukkan kata sandi" @error('password') aria-describedby="password-error" @enderror>
                                <button type="button" id="toggle-password" class="password-toggle" aria-label="Tampilkan kata sandi" aria-pressed="false" aria-controls="password">
                                    <svg id="password-eye-show" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.25 12s3.5-6.25 9.75-6.25S21.75 12 21.75 12s-3.5 6.25-9.75 6.25S2.25 12 2.25 12Z"/><circle cx="12" cy="12" r="2.75" stroke-width="1.8"/>
                                    </svg>
                                    <svg id="password-eye-hide" xmlns="http://www.w3.org/2000/svg" class="hidden h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m3 3 18 18M10.6 10.7a2 2 0 0 0 2.7 2.7M9.9 5.9A10.9 10.9 0 0 1 12 5.75c6.25 0 9.75 6.25 9.75 6.25s-3.5 6.25-9.75 6.25a10 10 0 0 1-3.1-.5"/>
                                    </svg>
                                </button>
                            </div>
                            @error('password')
                                <p class="field-error" id="password-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="login-options">
                            <label class="remember-label">
                                <input type="checkbox" name="remember" value="1">
                                <span>Ingat saya</span>
                            </label>
                            <a href="{{ route('password.request') }}" class="forgot-link">Lupa kata sandi?</a>
                        </div>

                        <button type="submit" class="login-submit">Masuk ke Panel Administrasi</button>
                    </form>
                    <p class="login-help">Belum memiliki akun? Hubungi pengelola akun.</p>
                </div>
            </div>
        </section>
    </main>
    <script>
        (() => {
            const password = document.getElementById('password');
            const toggle = document.getElementById('toggle-password');
            const showIcon = document.getElementById('password-eye-show');
            const hideIcon = document.getElementById('password-eye-hide');
            if (!password || !toggle || !showIcon || !hideIcon) return;

            toggle.addEventListener('click', () => {
                const isVisible = password.type === 'text';
                password.type = isVisible ? 'password' : 'text';
                toggle.setAttribute('aria-pressed', String(!isVisible));
                toggle.setAttribute('aria-label', isVisible ? 'Tampilkan kata sandi' : 'Sembunyikan kata sandi');
                showIcon.classList.toggle('hidden', !isVisible);
                hideIcon.classList.toggle('hidden', isVisible);
            });
        })();
    </script>
</body>
</html>
