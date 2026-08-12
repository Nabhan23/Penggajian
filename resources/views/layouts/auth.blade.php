<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name')) - PayrollPro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }
        html { font-size: 14px; scroll-behavior: smooth; }
        @media (min-width: 576px) { html { font-size: 15px; } }
        @media (min-width: 992px) { html { font-size: 15.5px; } }
        @media (min-width: 1200px) { html { font-size: 16px; } }

        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            display: flex; align-items: center; justify-content: center;
            overflow-x: hidden;
            position: relative;
            padding: 1rem;
            background: #0a0a1a;
            color: #fff;
        }

        /* ---- Animated Background ---- */
        .auth-bg {
            position: fixed; inset: 0; z-index: 0;
            background: linear-gradient(135deg, #0a0a1a 0%, #0f0f2e 40%, #0a0a1a 100%);
        }
        .auth-bg::before {
            content: ''; position: absolute; inset: 0;
            background:
                radial-gradient(ellipse at 20% 50%, rgba(79,70,229,0.12) 0%, transparent 50%),
                radial-gradient(ellipse at 80% 20%, rgba(6,182,212,0.08) 0%, transparent 50%),
                radial-gradient(ellipse at 50% 80%, rgba(139,92,246,0.06) 0%, transparent 50%);
        }
        .auth-shape {
            position: absolute; border-radius: 50%; filter: blur(80px); opacity: 0.2;
            animation: authFloat 10s ease-in-out infinite;
        }
        .auth-shape-1 { width: 400px; height: 400px; background: #4f46e5; top: -150px; left: -100px; }
        .auth-shape-2 { width: 300px; height: 300px; background: #06b6d4; bottom: -100px; right: -80px; animation-delay: 3s; }
        .auth-shape-3 { width: 200px; height: 200px; background: #8b5cf6; top: 50%; left: 60%; animation-delay: 5s; }
        @keyframes authFloat {
            0%, 100% { transform: translateY(0) scale(1); }
            50% { transform: translateY(-25px) scale(1.05); }
        }
        .auth-dots {
            position: absolute; inset: 0; z-index: 0;
            background-image: radial-gradient(rgba(255,255,255,0.03) 1px, transparent 1px);
            background-size: 30px 30px;
        }

        /* ---- Auth Wrapper ---- */
        .auth-wrap {
            position: relative; z-index: 1;
            width: 100%; max-width: 440px;
            margin: auto;
        }
        @media (max-width: 575.98px) {
            body { padding: 0.75rem; }
            .auth-wrap { max-width: 100%; }
        }
        @media (min-width: 1600px) { .auth-wrap { max-width: 480px; } }

        /* ---- Logo ---- */
        .auth-logo {
            text-align: center; margin-bottom: 1.5rem;
        }
        .auth-logo a {
            font-size: 1.5rem; font-weight: 900; text-decoration: none;
            background: linear-gradient(135deg, #4f46e5, #06b6d4);
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
            display: inline-flex; align-items: center; gap: 0.5rem;
        }
        .auth-logo-icon {
            width: 36px; height: 36px; border-radius: 10px;
            background: linear-gradient(135deg, #4f46e5, #06b6d4);
            display: flex; align-items: center; justify-content: center;
            font-size: 1rem; color: #fff; flex-shrink: 0;
            -webkit-text-fill-color: #fff;
            box-shadow: 0 4px 20px rgba(79,70,229,0.3);
        }
        @media (max-width: 575.98px) {
            .auth-logo { margin-bottom: 1rem; }
            .auth-logo a { font-size: 1.3rem; }
            .auth-logo-icon { width: 30px; height: 30px; font-size: 0.85rem; }
        }

        /* ---- Auth Title (compatible with guest.blade.php pattern) ---- */
        .auth-title {
            text-align: center; color: #fff; font-weight: 800;
            font-size: 1.3rem; margin-bottom: 0.25rem;
        }
        .auth-subtitle {
            text-align: center; color: rgba(255,255,255,0.4);
            font-size: 0.88rem; margin-bottom: 1.5rem;
        }

        /* ---- Card ---- */
        .auth-card {
            background: rgba(255,255,255,0.03);
            backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255,255,255,0.06);
            border-radius: 20px;
            padding: 2.5rem;
            position: relative;
            overflow: hidden;
            box-shadow: 0 25px 80px rgba(0,0,0,0.4);
            animation: cardSlideUp 0.6s ease-out;
        }
        .auth-card::before {
            content: ''; position: absolute; top: 0; left: 0; right: 0; height: 3px;
            background: linear-gradient(90deg, #4f46e5, #06b6d4, #8b5cf6);
        }
        @keyframes cardSlideUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @media (max-width: 575.98px) {
            .auth-card { padding: 1.75rem 1.25rem; border-radius: 16px; }
        }
        @media (min-width: 768px) {
            .auth-card { padding: 3rem; }
        }

        /* ---- Auth Header (existing pattern used by all auth views) ---- */
        .auth-header {
            text-align: center; margin-bottom: 1.5rem;
        }
        .auth-header-icon {
            width: 52px; height: 52px; border-radius: 14px;
            background: linear-gradient(135deg, rgba(79,70,229,0.15), rgba(6,182,212,0.15));
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 0.8rem; font-size: 1.3rem;
            color: #4f46e5;
            animation: iconPulse 3s ease-in-out infinite;
        }
        @keyframes iconPulse {
            0%, 100% { box-shadow: 0 0 0 0 rgba(79,70,229,0.2); }
            50% { box-shadow: 0 0 0 12px rgba(79,70,229,0); }
        }
        .auth-header h3 {
            font-size: 1.3rem; font-weight: 800; margin-bottom: 0.25rem;
        }
        .auth-header p {
            color: rgba(255,255,255,0.4); font-size: 0.85rem; margin: 0;
        }
        @media (max-width: 575.98px) {
            .auth-header { margin-bottom: 1rem; }
            .auth-header-icon { width: 44px; height: 44px; font-size: 1.1rem; border-radius: 12px; margin-bottom: 0.6rem; }
            .auth-header h3 { font-size: 1.1rem; }
            .auth-header p { font-size: 0.78rem; }
        }

        /* ---- Form Controls ---- */
        .auth-form label {
            font-size: 0.8rem; font-weight: 600; color: rgba(255,255,255,0.6);
            margin-bottom: 0.3rem;
        }
        .auth-form .form-control,
        .auth-form .form-select {
            background: rgba(255,255,255,0.06);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 12px;
            padding: 0.65rem 0.85rem;
            color: #fff;
            font-size: 0.9rem;
            min-height: 48px;
            transition: all 0.3s;
        }
        .auth-form .form-control:focus,
        .auth-form .form-select:focus {
            background: rgba(255,255,255,0.08);
            border-color: #4f46e5;
            box-shadow: 0 0 0 3px rgba(79,70,229,0.15);
            color: #fff;
        }
        .auth-form .form-control::placeholder {
            color: rgba(255,255,255,0.2);
        }
        .auth-form .form-select {
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%23666' d='M6 8L1 3h10z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 1rem center;
            padding-right: 2.5rem;
        }
        .auth-form .form-select option {
            background: #1a1a2e;
            color: #fff;
        }
        .auth-form .form-text {
            color: rgba(255,255,255,0.25);
            font-size: 0.78rem;
        }
        .auth-form .form-check-input {
            background-color: rgba(255,255,255,0.06);
            border-color: rgba(255,255,255,0.15);
            min-height: auto;
        }
        .auth-form .form-check-input:checked {
            background-color: #4f46e5;
            border-color: #4f46e5;
        }
        .auth-form .form-check-label {
            color: rgba(255,255,255,0.5);
            font-size: 0.9rem;
        }
        @media (max-width: 575.98px) {
            .auth-form .form-control,
            .auth-form .form-select {
                min-height: 44px;
                padding: 0.5rem 0.75rem;
                font-size: 0.85rem;
                border-radius: 10px;
            }
            .auth-form label { font-size: 0.75rem; }
        }

        /* ---- Input Icon Wrap ---- */
        .input-icon-wrap {
            position: relative;
        }
        .input-icon-wrap .form-control,
        .input-icon-wrap .form-select {
            padding-left: 2.6rem;
            padding-right: 2.6rem;
        }
        .input-icon-wrap > i {
            position: absolute; left: 0.85rem; top: 50%; transform: translateY(-50%);
            color: rgba(255,255,255,0.2); font-size: 0.85rem;
            transition: color 0.3s;
            pointer-events: none;
            z-index: 2;
        }
        .input-icon-wrap .form-control:focus ~ i,
        .input-icon-wrap .form-select:focus ~ i {
            color: #4f46e5;
        }
        .input-icon-toggle {
            position: absolute; right: 0.5rem; top: 50%; transform: translateY(-50%);
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 8px;
            color: rgba(255,255,255,0.3);
            cursor: pointer; font-size: 0.78rem;
            padding: 0.35rem 0.45rem;
            transition: all 0.3s;
            z-index: 2;
            line-height: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: auto;
        }
        .input-icon-toggle:hover {
            color: #4f46e5;
            background: rgba(79,70,229,0.1);
            border-color: rgba(79,70,229,0.3);
        }

        /* ---- Buttons ---- */
        .btn-auth {
            background: linear-gradient(135deg, #4f46e5, #06b6d4);
            border: none; color: #fff; font-weight: 700;
            padding: 0.65rem 1.2rem; border-radius: 12px;
            font-size: 0.95rem; width: 100%;
            min-height: 48px;
            position: relative; overflow: hidden;
            transition: transform 0.3s, box-shadow 0.3s;
        }
        .btn-auth:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 30px rgba(79,70,229,0.4);
            color: #fff;
        }
        .btn-auth:active { transform: translateY(0); }
        .btn-auth::after {
            content: ''; position: absolute; inset: 0;
            background: linear-gradient(135deg, rgba(255,255,255,0.1), transparent);
            opacity: 0; transition: opacity 0.3s;
        }
        .btn-auth:hover::after { opacity: 1; }
        @media (max-width: 575.98px) {
            .btn-auth { min-height: 44px; font-size: 0.88rem; border-radius: 10px; padding: 0.55rem 1rem; }
        }

        /* ---- Auth Links ---- */
        .auth-link {
            color: rgba(255,255,255,0.5); text-decoration: none;
            font-weight: 500; font-size: 0.9rem;
            transition: color 0.3s;
        }
        .auth-link:hover { color: #a5b4fc; }

        /* ---- Divider ---- */
        .auth-divider {
            display: flex; align-items: center; gap: 1rem;
            margin: 1.2rem 0;
        }
        .auth-divider::before, .auth-divider::after {
            content: ''; flex: 1; height: 1px;
            background: rgba(255,255,255,0.06);
        }
        .auth-divider span {
            color: rgba(255,255,255,0.25); font-size: 0.8rem;
        }

        /* ---- Footer ---- */
        .auth-footer {
            text-align: center;
            color: rgba(255,255,255,0.35);
            font-size: 0.85rem;
        }
        .auth-footer a {
            color: #4f46e5; text-decoration: none; font-weight: 600;
            transition: color 0.3s;
        }
        .auth-footer a:hover { color: #818cf8; }

        /* ---- Back Link ---- */
        .auth-back {
            text-align: center; margin-top: 1.2rem;
        }
        .auth-back a {
            color: rgba(255,255,255,0.3); text-decoration: none;
            font-size: 0.82rem; display: inline-flex; align-items: center; gap: 0.4rem;
            transition: color 0.3s;
        }
        .auth-back a:hover { color: rgba(255,255,255,0.7); }

        /* ---- Alerts ---- */
        .auth-alert {
            background: rgba(255,255,255,0.04);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 12px;
            padding: 0.8rem 1rem;
            font-size: 0.85rem;
            color: rgba(255,255,255,0.6);
            margin-bottom: 1rem;
        }
        .auth-alert-success {
            border-color: rgba(34,197,94,0.3);
            background: rgba(34,197,94,0.08);
            color: #86efac;
        }
        .auth-alert-danger {
            border-color: rgba(239,68,68,0.3);
            background: rgba(239,68,68,0.08);
            color: #fca5a5;
        }

        /* ---- Invalid Feedback ---- */
        .invalid-feedback { color: #fca5a5; font-size: 0.8rem; }

        /* ---- SweetAlert2 Dark Theme ---- */
        .swal-dark .swal2-popup {
            background: #1a1a2e;
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 20px;
            box-shadow: 0 25px 80px rgba(0,0,0,0.5);
        }
        .swal-dark .swal2-title { color: #fff; }
        .swal-dark .swal2-html-container { color: rgba(255,255,255,0.6); margin: 0.5em 0 0; }
        .swal-dark .swal2-icon { margin: 0 auto; }
        .swal-dark .swal2-icon .swal2-icon-content { font-size: 3rem; }
        .swal-dark .swal2-icon.swal2-success [class^=swal2-success-line] { background-color: #22c55e; }
        .swal-dark .swal2-icon.swal2-success .swal2-success-ring { border-color: rgba(34,197,94,0.3); }
        .swal-dark .swal2-icon.swal2-error .swal2-icon-content { color: #ef4444; }
        .swal-dark .swal2-icon.swal2-error [class^=swal2-x-line] { background-color: #ef4444; }
        .swal-dark .swal2-icon.swal2-error .swal2-error-ring { border-color: rgba(239,68,68,0.3); }
        .swal-dark .swal2-styled { border-radius: 10px; font-weight: 600; }
        .swal-dark .swal2-styled:focus { box-shadow: 0 0 0 3px rgba(79,70,229,0.3); }
    </style>
</head>
<body>
    <div class="auth-bg">
        <div class="auth-shape auth-shape-1"></div>
        <div class="auth-shape auth-shape-2"></div>
        <div class="auth-shape auth-shape-3"></div>
        <div class="auth-dots"></div>
    </div>

    <div class="auth-wrap">
        <div class="auth-logo">
            <a href="{{ url('/') }}">
                <span class="auth-logo-icon"><i class="fas fa-bolt"></i></span>
                PayrollPro
            </a>
        </div>

        <div class="auth-card">
            {{-- Support both guest.blade.php pattern and existing auth-header pattern --}}
            @hasSection('auth-title')
                <h1 class="auth-title">@yield('auth-title', 'Selamat Datang')</h1>
                <p class="auth-subtitle">@yield('auth-subtitle', 'Sistem Penggajian Karyawan Modern')</p>
            @endif
            @yield('content')
        </div>

        <div class="auth-back">
            <a href="{{ url('/') }}">
                <i class="fas fa-arrow-left"></i> Kembali ke beranda
            </a>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @yield('scripts')
</body>
</html>
