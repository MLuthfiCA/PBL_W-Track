<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Masuk - W-Track</title>

    <!-- Favicon Tab Browser -->
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo-wtrack.jpeg') }}">

    <!-- Google Fonts: Roboto -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        :root {
            --primary: #3949AB;
            --primary-dark: #2C387E;
            --primary-light: #E8EAF6;
            --bg-app: #F5F7FA;
            --text-main: #202535;
            --text-secondary: #5F6A7D;
            --border-subtle: #E5E7EB;
            --success-bg: #E8F7EE;
            --success: #2E9E5B;
            --danger-bg: #FDECEC;
            --danger: #E53935;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Roboto', -apple-system, BlinkMacSystemFont, sans-serif;
            background: var(--bg-app);
            color: var(--text-main);
            min-height: 100vh;
            display: flex;
        }

        .login-layout {
            display: flex;
            width: 100%;
            min-height: 100vh;
        }

        /* ── PANEL KIRI (BRANDING & LOGO) ─────────────────── */
        .login-brand-panel {
            flex: 1;
            background: linear-gradient(145deg, #2C387E 0%, #3949AB 60%, #4F5BD5 100%);
            color: #FFFFFF;
            padding: 40px 48px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }

        .brand-top {
            display: flex;
            align-items: center;
            gap: 12px;
            z-index: 2;
        }

        .brand-logo-box {
            width: 44px;
            height: 44px;
            border-radius: 10px;
            background: transparent;
            border: 1.5px solid rgba(255, 255, 255, 0.3);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            overflow: hidden;
        }

        .brand-logo-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .brand-logo-fallback {
            font-size: 20px;
            font-weight: 700;
            color: #FFFFFF;
        }

        .brand-title {
            font-size: 22px;
            font-weight: 700;
            letter-spacing: -0.3px;
            color: #FFFFFF;
        }

        .brand-center {
            max-width: 440px;
            margin: auto 0;
            z-index: 2;
        }

        .brand-illustration {
            width: 84px;
            height: 84px;
            border-radius: 20px;
            background: transparent;
            border: 1.5px solid rgba(255, 255, 255, 0.3);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 24px;
            padding: 0;
            overflow: hidden;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.16);
        }

        .brand-illustration img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .brand-center h1 {
            font-size: 28px;
            font-weight: 700;
            line-height: 1.3;
            margin-bottom: 12px;
        }

        .brand-center p {
            font-size: 14.5px;
            color: rgba(255, 255, 255, 0.85);
            line-height: 1.6;
        }

        .brand-footer {
            font-size: 12.5px;
            color: rgba(255, 255, 255, 0.7);
            z-index: 2;
        }

        /* ── PANEL KANAN (FORM LOGIN) ─────────────────────── */
        .login-form-panel {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 32px 24px;
            background: var(--bg-app);
        }

        .login-card {
            width: 100%;
            max-width: 410px;
            background: #FFFFFF;
            border: 1px solid var(--border-subtle);
            border-radius: 14px;
            padding: 36px 32px;
            box-shadow: 0 8px 24px rgba(32, 37, 53, 0.06);
        }

        .login-card h2 {
            font-size: 22px;
            font-weight: 700;
            color: var(--text-main);
            margin-bottom: 6px;
        }

        .login-subtitle {
            font-size: 13.5px;
            color: var(--text-secondary);
            margin-bottom: 22px;
        }

        .alert-box {
            padding: 11px 14px;
            border-radius: 8px;
            font-size: 13px;
            margin-bottom: 18px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .alert-success {
            background: var(--success-bg);
            color: #1B6E3E;
            border: 1px solid #BBF7D0;
        }

        .alert-danger {
            background: var(--danger-bg);
            color: #B3261E;
            border: 1px solid #FECACA;
        }

        .form-group {
            margin-bottom: 16px;
        }

        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: var(--text-main);
            margin-bottom: 6px;
        }

        .form-input {
            width: 100%;
            height: 42px;
            padding: 0 14px;
            border: 1px solid var(--border-subtle);
            border-radius: 8px;
            font-size: 14px;
            font-family: inherit;
            color: var(--text-main);
            background: #FFFFFF;
            outline: none;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }

        .form-input:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(57, 73, 171, 0.12);
        }

        .form-options {
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 13px;
            margin-bottom: 22px;
        }

        .remember-label {
            display: flex;
            align-items: center;
            gap: 7px;
            color: var(--text-secondary);
            cursor: pointer;
        }

        .forgot-link {
            color: var(--primary);
            text-decoration: none;
            font-weight: 500;
        }

        .forgot-link:hover {
            text-decoration: underline;
        }

        .btn-login {
            width: 100%;
            height: 42px;
            background: var(--primary);
            color: #FFFFFF;
            border: none;
            border-radius: 8px;
            font-size: 14.5px;
            font-weight: 600;
            font-family: inherit;
            cursor: pointer;
            transition: background 0.15s ease;
        }

        .btn-login:hover {
            background: var(--primary-dark);
        }

        @media (max-width: 900px) {
            .login-brand-panel {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="login-layout">
        <!-- PANEL KIRI -->
        <div class="login-brand-panel">
            <div class="brand-top">
                <div class="brand-logo-box">
                    <img src="{{ asset('images/logo-wtrack.jpeg') }}"
                         alt="Logo W-Track"
                         onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                    <span class="brand-logo-fallback" style="display:none;">W</span>
                </div>
                <span class="brand-title">W-Track</span>
            </div>

            <div class="brand-center">
                <div class="brand-illustration">
                    <img src="{{ asset('images/logo-wtrack.jpeg') }}"
                         alt="W-Track Workshop Monitoring"
                         onerror="this.style.display='none'; this.nextElementSibling.style.display='inline-flex';">
                    <i data-lucide="warehouse" style="display:none; width:38px; height:38px; color:#FFFFFF;"></i>
                </div>
                <h1>Sistem Monitoring Equipment Workshop</h1>
                <p>
                    Pantau pergerakan equipment keluar dan masuk workshop secara akurat, terstruktur, dan terintegrasi dengan identifikasi RFID.
                </p>
            </div>

            <div class="brand-footer">
                © {{ date('Y') }} W-Track • Politeknik Negeri Batam
            </div>
        </div>

        <!-- PANEL KANAN -->
        <div class="login-form-panel">
            <div class="login-card">
                <h2>Masuk ke akun</h2>
                <p class="login-subtitle">Gunakan akun Anda untuk melanjutkan.</p>

                @if(session('success'))
                    <div class="alert-box alert-success">
                        <i data-lucide="check-circle-2" style="width:17px;height:17px;flex-shrink:0;"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert-box alert-danger">
                        <i data-lucide="alert-circle" style="width:17px;height:17px;flex-shrink:0;"></i>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert-box alert-danger">
                        <i data-lucide="alert-circle" style="width:17px;height:17px;flex-shrink:0;"></i>
                        <span>{{ $errors->first() }}</span>
                    </div>
                @endif

                <form method="POST" action="{{ route('login.post') }}">
                    @csrf
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email"
                               id="email"
                               name="email"
                               class="form-input"
                               value="{{ old('email') }}"
                               placeholder="nama@perusahaan.co.id"
                               required
                               autofocus>
                    </div>

                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password"
                               id="password"
                               name="password"
                               class="form-input"
                               placeholder="••••••••"
                               required>
                    </div>

                    <div class="form-options">
                        <label class="remember-label">
                            <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}>
                            <span>Ingat saya</span>
                        </label>
                        <a href="{{ route('password.request') }}" class="forgot-link">Lupa password?</a>
                    </div>

                    <button type="submit" class="btn-login">Masuk</button>
                </form>
            </div>
        </div>
    </div>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>
