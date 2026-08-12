<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name') }} - @yield('title', 'Aplikasi Penggajian')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }
        html { font-size: 14px; }
        @media (min-width: 768px) { html { font-size: 15px; } }
        @media (min-width: 1200px) { html { font-size: 16px; } }
        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            display: flex; align-items: center; justify-content: center;
            background: linear-gradient(135deg, #0f0f2e 0%, #1a1a2e 50%, #0f0f2e 100%);
            padding: 1rem;
            position: relative; overflow-x: hidden;
        }
        body::before {
            content: ''; position: fixed; inset: 0;
            background:
                radial-gradient(ellipse at 20% 50%, rgba(79,70,229,0.12) 0%, transparent 60%),
                radial-gradient(ellipse at 80% 20%, rgba(6,182,212,0.08) 0%, transparent 50%),
                radial-gradient(ellipse at 50% 80%, rgba(139,92,246,0.06) 0%, transparent 50%);
            pointer-events: none;
        }
        .auth-wrap {
            width: 100%; max-width: 440px; position: relative; z-index: 1;
            margin: auto;
        }
        @media (max-width: 575.98px) {
            .auth-wrap { max-width: 100%; padding: 0; }
            body { padding: 0.75rem; }
        }
        @media (min-width: 1600px) { .auth-wrap { max-width: 480px; } }
        .auth-card {
            background: rgba(255,255,255,0.04);
            backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 20px; padding: 2.5rem;
            box-shadow: 0 25px 80px rgba(0,0,0,0.4);
        }
        @media (max-width: 575.98px) {
            .auth-card { padding: 1.75rem 1.5rem; border-radius: 16px; }
        }
        @media (min-width: 768px) { .auth-card { padding: 3rem; } }
        .auth-logo {
            font-size: 1.5rem; font-weight: 900; text-align: center; margin-bottom: 0.5rem;
            background: linear-gradient(135deg, #4f46e5, #06b6d4);
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
        }
        @media (max-width: 575.98px) { .auth-logo { font-size: 1.3rem; } }
        .auth-title {
            text-align: center; color: #fff; font-weight: 700;
            font-size: 1.3rem; margin-bottom: 0.25rem;
        }
        .auth-subtitle {
            text-align: center; color: rgba(255,255,255,0.4);
            font-size: 0.88rem; margin-bottom: 2rem;
        }
        .auth-card .form-label { color: rgba(255,255,255,0.7); font-weight: 500; }
        .auth-card .form-control {
            background: rgba(255,255,255,0.06);
            border: 1px solid rgba(255,255,255,0.1);
            color: #fff; min-height: 48px; border-radius: 12px;
            font-size: 0.9rem;
        }
        .auth-card .form-control:focus {
            background: rgba(255,255,255,0.08);
            border-color: #4f46e5; box-shadow: 0 0 0 3px rgba(79,70,229,0.15);
        }
        .auth-card .form-control::placeholder { color: rgba(255,255,255,0.25); }
        .auth-card .input-group-text {
            background: rgba(255,255,255,0.06);
            border: 1px solid rgba(255,255,255,0.1);
            color: rgba(255,255,255,0.4); border-radius: 12px 0 0 12px;
        }
        .auth-card .btn-primary {
            min-height: 48px; border-radius: 12px; font-weight: 600;
            background: linear-gradient(135deg, #4f46e5, #6366f1);
            border: none; font-size: 0.95rem;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .auth-card .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(79,70,229,0.4);
        }
        .auth-link { color: rgba(255,255,255,0.5); font-size: 0.88rem; text-decoration: none; transition: color 0.2s; }
        .auth-link:hover { color: #a5b4fc; }
        .auth-divider {
            display: flex; align-items: center; gap: 1rem; margin: 1.5rem 0;
            color: rgba(255,255,255,0.2); font-size: 0.8rem;
        }
        .auth-divider::before, .auth-divider::after {
            content: ''; flex: 1; height: 1px; background: rgba(255,255,255,0.08);
        }
        .invalid-feedback { color: #fca5a5; font-size: 0.8rem; }
        .auth-card .alert {
            border-radius: 12px; border: none; font-size: 0.85rem;
        }
        .auth-card .alert-danger { background: rgba(239,68,68,0.12); color: #fca5a5; }
        .auth-card .alert-success { background: rgba(16,185,129,0.12); color: #6ee7b7; }
    </style>
</head>
<body>
    <div class="auth-wrap">
        <div class="auth-card">
            <div class="auth-logo"><i class="bi bi-cash-stack me-2"></i>PayrollPro</div>
            <h1 class="auth-title">@yield('auth-title', 'Selamat Datang')</h1>
            <p class="auth-subtitle">@yield('auth-subtitle', 'Sistem Penggajian Karyawan Modern')</p>
            @yield('content')
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
