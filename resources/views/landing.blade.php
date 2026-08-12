<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PayrollPro - Sistem Penggajian Karyawan Modern</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body { font-family: 'Inter', sans-serif; overflow-x: hidden; background: #0a0a1a; color: #fff; }
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #0a0a1a; }
        ::-webkit-scrollbar-thumb { background: linear-gradient(180deg, #4f46e5, #06b6d4); border-radius: 4px; }

        /* ==================== LOADING SCREEN ==================== */
        #loading-screen {
            position: fixed; inset: 0; z-index: 99999;
            background: #0a0a1a;
            display: flex; flex-direction: column; align-items: center; justify-content: center;
            transition: opacity 0.8s ease, visibility 0.8s ease;
        }
        #loading-screen.hidden { opacity: 0; visibility: hidden; pointer-events: none; }
        .loader-logo { font-size: 2.5rem; font-weight: 900; background: linear-gradient(135deg, #4f46e5, #06b6d4); -webkit-background-clip: text; -webkit-text-fill-color: transparent; margin-bottom: 2rem; animation: loaderPulse 1.5s ease-in-out infinite; }
        @keyframes loaderPulse { 0%, 100% { opacity: 1; transform: scale(1); } 50% { opacity: 0.7; transform: scale(1.05); } }
        .loader-spinner {
            width: 40px; height: 40px; border: 3px solid rgba(255,255,255,0.08);
            border-top-color: #4f46e5; border-radius: 50%;
            animation: spin 0.8s linear infinite; margin-bottom: 1.5rem;
        }
        @keyframes spin { to { transform: rotate(360deg); } }
        .loader-bar-wrap { width: 200px; height: 3px; background: rgba(255,255,255,0.08); border-radius: 2px; overflow: hidden; }
        .loader-bar-fill {
            height: 100%; width: 0; border-radius: 2px;
            background: linear-gradient(90deg, #4f46e5, #06b6d4);
            animation: loaderFill 1.5s ease-in-out forwards;
        }
        @keyframes loaderFill { 0% { width: 0; } 50% { width: 70%; } 100% { width: 100%; } }
        .loader-text { color: rgba(255,255,255,0.3); font-size: 0.8rem; margin-top: 1rem; }

        /* ==================== SKELETON LOADING ==================== */
        .skeleton-wrap { position: relative; overflow: hidden; }
        .skeleton-wrap::after {
            content: ''; position: absolute; inset: 0;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.04), transparent);
            animation: shimmer 1.5s infinite;
        }
        @keyframes shimmer { 0% { transform: translateX(-100%); } 100% { transform: translateX(100%); } }

        /* ==================== CURSOR GLOW ==================== */
        .cursor-glow {
            position: fixed; width: 350px; height: 350px; border-radius: 50%;
            background: radial-gradient(circle, rgba(79,70,229,0.07), transparent 70%);
            pointer-events: none; z-index: 9998;
            transform: translate(-50%, -50%);
            transition: left 0.15s ease-out, top 0.15s ease-out;
        }

        /* ==================== NAVBAR ==================== */
        .navbar-landing {
            position: fixed; top: 0; width: 100%; z-index: 1000;
            padding: 1rem 0; transition: all 0.4s; background: transparent;
        }
        .navbar-landing.scrolled {
            background: rgba(10, 10, 26, 0.95);
            backdrop-filter: blur(20px);
            box-shadow: 0 4px 30px rgba(79, 70, 229, 0.1);
            padding: 0.6rem 0;
        }
        .navbar-landing .nav-link {
            color: rgba(255,255,255,0.7); font-weight: 500; font-size: 0.9rem;
            transition: color 0.3s; padding: 0.5rem 1rem;
        }
        .navbar-landing .nav-link:hover { color: #4f46e5; }
        .nav-brand {
            font-size: 1.4rem; font-weight: 800; text-decoration: none;
            background: linear-gradient(135deg, #4f46e5, #06b6d4);
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
        }

        /* ==================== BUTTONS ==================== */
        .btn-glow {
            background: linear-gradient(135deg, #4f46e5, #06b6d4);
            border: none; color: #fff; font-weight: 600;
            padding: 0.7rem 2rem; border-radius: 50px;
            position: relative; overflow: hidden;
            transition: transform 0.3s, box-shadow 0.3s;
        }
        .btn-glow:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 40px rgba(79, 70, 229, 0.5);
            color: #fff;
        }
        .btn-glow-outline {
            background: transparent; border: 2px solid rgba(79, 70, 229, 0.5);
            color: #a5b4fc; font-weight: 600;
            padding: 0.7rem 2rem; border-radius: 50px;
            transition: all 0.3s; position: relative; overflow: hidden;
        }
        .btn-glow-outline:hover {
            background: rgba(79, 70, 229, 0.1); border-color: #4f46e5;
            color: #fff; transform: translateY(-3px);
        }
        .btn-pulse { animation: btnPulse 2s infinite; }
        @keyframes btnPulse {
            0%, 100% { box-shadow: 0 0 0 0 rgba(79,70,229,0.5); }
            50% { box-shadow: 0 0 0 14px rgba(79,70,229,0); }
        }

        /* ==================== HERO SECTION ==================== */
        .hero {
            min-height: 100vh; position: relative; display: flex; align-items: center;
            overflow: hidden;
            background: linear-gradient(135deg, #0a0a1a 0%, #0f0f2e 30%, #0a0a1a 100%);
        }
        #particles-js { position: absolute; inset: 0; z-index: 0; }
        .hero-gradient {
            position: absolute; inset: 0; z-index: 0;
            background: radial-gradient(ellipse at 30% 50%, rgba(79,70,229,0.15) 0%, transparent 60%),
                        radial-gradient(ellipse at 70% 20%, rgba(6,182,212,0.1) 0%, transparent 50%);
        }
        .floating-shape {
            position: absolute; border-radius: 50%; filter: blur(60px); opacity: 0.25;
            animation: floatShape 8s ease-in-out infinite;
        }
        .shape-1 { width: 400px; height: 400px; background: #4f46e5; top: -100px; left: -100px; }
        .shape-2 { width: 300px; height: 300px; background: #06b6d4; bottom: -50px; right: -50px; animation-delay: 2s; }
        .shape-3 { width: 200px; height: 200px; background: #8b5cf6; top: 40%; left: 45%; animation-delay: 4s; }
        @keyframes floatShape { 0%, 100% { transform: translateY(0) scale(1); } 50% { transform: translateY(-30px) scale(1.05); } }

        .hero-content { position: relative; z-index: 2; }
        .hero-badge {
            display: inline-flex; align-items: center; gap: 0.5rem;
            padding: 0.5rem 1.2rem; border-radius: 50px;
            background: rgba(79,70,229,0.12); border: 1px solid rgba(79,70,229,0.3);
            font-size: 0.85rem; color: #a5b4fc; margin-bottom: 1.5rem;
        }
        .badge-dot { width: 8px; height: 8px; border-radius: 50%; background: #4f46e5; animation: pulse 2s infinite; }
        @keyframes pulse { 0%, 100% { opacity: 1; box-shadow: 0 0 0 0 rgba(79,70,229,0.6); } 50% { opacity: 0.8; box-shadow: 0 0 0 8px rgba(79,70,229,0); } }

        .hero-title {
            font-size: clamp(2.5rem, 5vw, 4rem); font-weight: 900;
            line-height: 1.1; margin-bottom: 1.5rem;
        }
        .gradient-text {
            background: linear-gradient(135deg, #4f46e5, #06b6d4, #8b5cf6);
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
        }
        .typed-wrapper {
            font-size: clamp(1.4rem, 3vw, 2.2rem); font-weight: 700;
            min-height: 3rem; margin-bottom: 1.5rem;
        }
        .typed-cursor {
            display: inline-block; width: 3px; margin-left: 2px;
            background: #06b6d4; animation: blink 0.7s infinite;
        }
        @keyframes blink { 0%, 100% { opacity: 1; } 50% { opacity: 0; } }

        .hero-desc {
            font-size: 1.1rem; color: rgba(255,255,255,0.55);
            max-width: 500px; margin-bottom: 2rem; line-height: 1.7;
        }
        .hero-buttons { display: flex; gap: 1rem; flex-wrap: wrap; }

        /* Hero Mockup */
        .hero-mockup { position: relative; z-index: 2; animation: mockupFloat 6s ease-in-out infinite; }
        @keyframes mockupFloat { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-15px); } }
        .mockup-card {
            background: rgba(255,255,255,0.04); backdrop-filter: blur(20px);
            border: 1px solid rgba(255,255,255,0.08); border-radius: 16px;
            padding: 1.5rem; position: relative; overflow: hidden;
            box-shadow: 0 25px 80px rgba(0,0,0,0.5);
        }
        .mockup-card::before {
            content: ''; position: absolute; inset: -1px;
            background: linear-gradient(135deg, rgba(79,70,229,0.3), transparent, rgba(6,182,212,0.3));
            border-radius: 16px; z-index: -1;
        }
        .mockup-header {
            display: flex; align-items: center; gap: 0.5rem;
            margin-bottom: 1rem; padding-bottom: 1rem;
            border-bottom: 1px solid rgba(255,255,255,0.08);
        }
        .mockup-dot { width: 10px; height: 10px; border-radius: 50%; }
        .mockup-dot.r { background: #ef4444; }
        .mockup-dot.y { background: #eab308; }
        .mockup-dot.g { background: #22c55e; }
        .mockup-title { font-size: 0.8rem; color: rgba(255,255,255,0.4); margin-left: auto; }
        .mockup-row { display: flex; gap: 0.75rem; margin-bottom: 0.75rem; }
        .mockup-col {
            flex: 1; background: rgba(255,255,255,0.04);
            border-radius: 10px; padding: 0.8rem;
        }
        .mockup-col-label { font-size: 0.7rem; color: rgba(255,255,255,0.35); margin-bottom: 0.3rem; }
        .mockup-col-value { font-size: 1.1rem; font-weight: 700; }
        .mockup-col-bar { height: 4px; border-radius: 2px; margin-top: 0.5rem; background: rgba(255,255,255,0.08); overflow: hidden; }
        .mockup-col-bar span { display: block; height: 100%; border-radius: 2px; animation: barFill 3s ease-in-out infinite alternate; }
        @keyframes barFill { 0% { width: 30%; } 100% { width: 85%; } }

        /* ==================== STATS SECTION ==================== */
        .stats-section {
            padding: 5rem 0; position: relative;
            background: linear-gradient(180deg, transparent, rgba(79,70,229,0.05), transparent);
        }
        .stat-card { text-align: center; padding: 2rem 1rem; }
        .stat-icon {
            width: 64px; height: 64px; border-radius: 16px;
            background: linear-gradient(135deg, rgba(79,70,229,0.15), rgba(6,182,212,0.15));
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 1rem; font-size: 1.5rem; color: #4f46e5;
            transition: transform 0.3s;
        }
        .stat-card:hover .stat-icon { transform: scale(1.1); }
        .stat-number { font-size: 2.8rem; font-weight: 900; margin-bottom: 0.3rem; }
        .stat-label { color: rgba(255,255,255,0.45); font-size: 0.95rem; }

        /* ==================== ROLE SECTION ==================== */
        .roles-section { padding: 6rem 0; position: relative; }
        .role-card {
            background: rgba(255,255,255,0.025); backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.05); border-radius: 20px;
            padding: 2.5rem 2rem; height: 100%; text-align: center;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            position: relative; overflow: hidden;
        }
        .role-card::before {
            content: ''; position: absolute; inset: 0; opacity: 0;
            background: radial-gradient(circle at 50% 0%, var(--role-color, rgba(79,70,229,0.1)), transparent 70%);
            transition: opacity 0.4s;
        }
        .role-card:hover {
            transform: translateY(-10px) !important;
            border-color: var(--role-border, rgba(79,70,229,0.3));
            box-shadow: 0 20px 60px var(--role-shadow, rgba(79,70,229,0.15));
        }
        .role-card:hover::before { opacity: 1; }
        .role-icon {
            width: 80px; height: 80px; border-radius: 20px;
            display: flex; align-items: center; justify-content: center;
            font-size: 2rem; margin: 0 auto 1.5rem;
            transition: transform 0.4s, box-shadow 0.4s;
            position: relative; z-index: 1;
        }
        .role-card:hover .role-icon {
            transform: scale(1.15);
            box-shadow: 0 10px 30px var(--role-icon-shadow, rgba(79,70,229,0.3));
        }
        .role-card h4 { font-weight: 800; margin-bottom: 0.5rem; position: relative; z-index: 1; }
        .role-card .role-desc { color: rgba(255,255,255,0.45); font-size: 0.95rem; margin-bottom: 1.5rem; position: relative; z-index: 1; }
        .role-features { list-style: none; padding: 0; margin: 0 0 2rem; text-align: left; position: relative; z-index: 1; }
        .role-features li {
            padding: 0.4rem 0; color: rgba(255,255,255,0.55); font-size: 0.9rem;
            display: flex; align-items: center; gap: 0.5rem;
        }
        .role-features li i { color: var(--role-check, #22c55e); font-size: 0.8rem; flex-shrink: 0; }
        .role-admin { --role-color: rgba(79,70,229,0.1); --role-border: rgba(79,70,229,0.3); --role-shadow: rgba(79,70,229,0.15); --role-icon-shadow: rgba(79,70,229,0.3); --role-check: #4f46e5; }
        .role-admin .role-icon { background: rgba(79,70,229,0.12); color: #4f46e5; }
        .role-hrd { --role-color: rgba(6,182,212,0.1); --role-border: rgba(6,182,212,0.3); --role-shadow: rgba(6,182,212,0.15); --role-icon-shadow: rgba(6,182,212,0.3); --role-check: #06b6d4; }
        .role-hrd .role-icon { background: rgba(6,182,212,0.12); color: #06b6d4; }
        .role-employee { --role-color: rgba(139,92,246,0.1); --role-border: rgba(139,92,246,0.3); --role-shadow: rgba(139,92,246,0.15); --role-icon-shadow: rgba(139,92,246,0.3); --role-check: #8b5cf6; }
        .role-employee .role-icon { background: rgba(139,92,246,0.12); color: #8b5cf6; }

        /* ==================== FEATURES SECTION ==================== */
        .features-section { padding: 6rem 0; position: relative; }
        .section-title { font-size: clamp(2rem, 3vw, 2.8rem); font-weight: 800; margin-bottom: 1rem; text-align: center; }
        .section-subtitle {
            color: rgba(255,255,255,0.45); font-size: 1.1rem;
            text-align: center; max-width: 600px; margin: 0 auto 3rem;
        }
        .feature-card {
            background: rgba(255,255,255,0.025); backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.05); border-radius: 20px;
            padding: 2rem; height: 100%;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            position: relative; overflow: hidden;
            animation: cardFloat 6s ease-in-out infinite;
        }
        .feature-card:nth-child(2) { animation-delay: 1s; }
        .feature-card:nth-child(3) { animation-delay: 2s; }
        .feature-card:nth-child(4) { animation-delay: 0.5s; }
        .feature-card:nth-child(5) { animation-delay: 1.5s; }
        .feature-card:nth-child(6) { animation-delay: 2.5s; }
        @keyframes cardFloat { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-5px); } }
        .feature-card::before {
            content: ''; position: absolute; inset: 0; opacity: 0;
            background: radial-gradient(circle at 50% 0%, rgba(79,70,229,0.1), transparent 70%);
            transition: opacity 0.4s;
        }
        .feature-card:hover {
            transform: translateY(-10px) !important;
            border-color: rgba(79,70,229,0.3);
            box-shadow: 0 20px 60px rgba(79,70,229,0.15);
        }
        .feature-card:hover::before { opacity: 1; }
        .feature-icon {
            width: 70px; height: 70px; border-radius: 18px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.8rem; margin-bottom: 1.2rem;
            transition: transform 0.4s, box-shadow 0.4s;
            position: relative; z-index: 1;
        }
        .feature-card:hover .feature-icon {
            transform: scale(1.2);
            box-shadow: 0 10px 30px rgba(79,70,229,0.3);
        }
        .fi-1 { background: rgba(79,70,229,0.12); color: #4f46e5; }
        .fi-2 { background: rgba(6,182,212,0.12); color: #06b6d4; }
        .fi-3 { background: rgba(139,92,246,0.12); color: #8b5cf6; }
        .fi-4 { background: rgba(236,72,153,0.12); color: #ec4899; }
        .fi-5 { background: rgba(34,197,94,0.12); color: #22c55e; }
        .fi-6 { background: rgba(245,158,11,0.12); color: #f59e0b; }
        .feature-card h5 { font-weight: 700; margin-bottom: 0.7rem; position: relative; z-index: 1; }
        .feature-card p { color: rgba(255,255,255,0.45); font-size: 0.95rem; line-height: 1.6; position: relative; z-index: 1; margin: 0; }

        /* ==================== DASHBOARD PREVIEW ==================== */
        .dashboard-section { padding: 6rem 0; position: relative; overflow: hidden; }
        .dashboard-preview {
            background: rgba(255,255,255,0.025); backdrop-filter: blur(20px);
            border: 1px solid rgba(255,255,255,0.06); border-radius: 20px;
            padding: 1.5rem; box-shadow: 0 30px 100px rgba(0,0,0,0.4);
            animation: mockupFloat 6s ease-in-out infinite;
        }
        .dash-topbar {
            display: flex; align-items: center; gap: 0.5rem;
            padding-bottom: 1rem; margin-bottom: 1rem;
            border-bottom: 1px solid rgba(255,255,255,0.05);
        }
        .dash-topbar-title { margin-left: 1rem; font-weight: 600; font-size: 0.9rem; }
        .dash-topbar-right { margin-left: auto; display: flex; align-items: center; gap: 1rem; }
        .dash-search {
            background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.08);
            border-radius: 8px; padding: 0.4rem 0.8rem; color: rgba(255,255,255,0.5);
            font-size: 0.8rem; width: 180px;
        }
        .dash-avatar {
            width: 32px; height: 32px; border-radius: 50%;
            background: linear-gradient(135deg, #4f46e5, #06b6d4);
            display: flex; align-items: center; justify-content: center;
            font-size: 0.75rem; font-weight: 700;
        }
        .dash-widgets { display: grid; grid-template-columns: repeat(4, 1fr); gap: 1rem; margin-bottom: 1.5rem; }
        .dash-widget {
            background: rgba(255,255,255,0.03); border-radius: 12px;
            padding: 1rem; transition: all 0.3s;
        }
        .dash-widget:hover { background: rgba(255,255,255,0.06); }
        .dash-widget-icon {
            width: 36px; height: 36px; border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            font-size: 0.85rem; margin-bottom: 0.6rem;
        }
        .dash-widget-value { font-size: 1.3rem; font-weight: 800; transition: all 0.3s; }
        .dash-widget-label { font-size: 0.75rem; color: rgba(255,255,255,0.35); }
        .dash-widget-change { font-size: 0.7rem; margin-top: 0.3rem; }
        .dash-widget-change.up { color: #22c55e; }
        .dash-widget-change.down { color: #ef4444; }
        .dash-chart-area { display: grid; grid-template-columns: 2fr 1fr; gap: 1rem; }
        .dash-chart-box {
            background: rgba(255,255,255,0.03); border-radius: 12px;
            padding: 1rem; min-height: 200px;
        }
        .dash-chart-title { font-size: 0.85rem; font-weight: 600; margin-bottom: 1rem; }
        .dash-bar-chart { display: flex; align-items: flex-end; gap: 0.5rem; height: 140px; padding-top: 1rem; }
        .dash-bar {
            flex: 1; border-radius: 4px 4px 0 0; position: relative;
            transition: height 1.2s ease;
        }
        .dash-bar::after {
            content: attr(data-label); position: absolute; bottom: -20px;
            left: 50%; transform: translateX(-50%); font-size: 0.6rem;
            color: rgba(255,255,255,0.25); white-space: nowrap;
        }
        .dash-notification {
            background: rgba(255,255,255,0.03); border-radius: 10px;
            padding: 0.7rem; margin-bottom: 0.5rem; display: flex;
            align-items: center; gap: 0.7rem; font-size: 0.8rem;
            transition: all 0.5s; opacity: 0; transform: translateX(20px);
        }
        .dash-notification.active { opacity: 1; transform: translateX(0); }
        .dash-notif-icon {
            width: 32px; height: 32px; border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            font-size: 0.75rem; flex-shrink: 0;
        }

        /* ==================== TIMELINE ==================== */
        .timeline-section { padding: 6rem 0; position: relative; }
        .timeline-wrapper { position: relative; max-width: 800px; margin: 0 auto; }
        .timeline-line {
            position: absolute; left: 50%; top: 0; bottom: 0; width: 3px;
            background: rgba(255,255,255,0.06); transform: translateX(-50%); border-radius: 2px;
        }
        .timeline-line-fill {
            position: absolute; left: 50%; top: 0; width: 3px;
            background: linear-gradient(180deg, #4f46e5, #06b6d4);
            transform: translateX(-50%); border-radius: 2px;
            animation: timelineProgress 8s ease-in-out infinite;
        }
        @keyframes timelineProgress {
            0% { height: 0; }
            20% { height: 25%; }
            45% { height: 50%; }
            70% { height: 75%; }
            90%, 100% { height: 100%; }
        }
        .timeline-item { display: flex; align-items: center; margin-bottom: 3rem; position: relative; }
        .timeline-item:nth-child(odd) { flex-direction: row; }
        .timeline-item:nth-child(even) { flex-direction: row-reverse; }
        .timeline-content {
            width: calc(50% - 40px); background: rgba(255,255,255,0.03);
            backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.05);
            border-radius: 16px; padding: 1.5rem; transition: all 0.3s;
        }
        .timeline-content:hover {
            border-color: rgba(79,70,229,0.3);
            box-shadow: 0 10px 40px rgba(79,70,229,0.12);
        }
        .timeline-dot {
            width: 50px; height: 50px; border-radius: 50%;
            background: linear-gradient(135deg, #4f46e5, #06b6d4);
            display: flex; align-items: center; justify-content: center;
            font-size: 1.2rem; z-index: 2; flex-shrink: 0;
            animation: dotPulse 3s ease-in-out infinite;
            box-shadow: 0 0 20px rgba(79,70,229,0.4);
        }
        @keyframes dotPulse {
            0%, 100% { box-shadow: 0 0 20px rgba(79,70,229,0.4); transform: scale(1); }
            50% { box-shadow: 0 0 35px rgba(79,70,229,0.7); transform: scale(1.08); }
        }
        .timeline-step {
            font-size: 0.75rem; color: #4f46e5; font-weight: 600;
            text-transform: uppercase; letter-spacing: 1px; margin-bottom: 0.3rem;
        }
        .timeline-title { font-size: 1.1rem; font-weight: 700; margin-bottom: 0.4rem; }
        .timeline-desc { color: rgba(255,255,255,0.45); font-size: 0.9rem; margin: 0; }

        /* ==================== TESTIMONIALS ==================== */
        .testimonials-section { padding: 6rem 0; position: relative; }
        .testimonial-card {
            background: rgba(255,255,255,0.03); backdrop-filter: blur(20px);
            border: 1px solid rgba(255,255,255,0.06); border-radius: 20px;
            padding: 2rem; height: 100%; position: relative; overflow: hidden;
            transition: all 0.3s;
        }
        .testimonial-card::before {
            content: ''; position: absolute; inset: 0; opacity: 0;
            background: radial-gradient(circle at 50% 0%, rgba(79,70,229,0.08), transparent 70%);
            transition: opacity 0.3s;
        }
        .testimonial-card:hover::before { opacity: 1; }
        .testimonial-card:hover {
            border-color: rgba(79,70,229,0.25);
            box-shadow: 0 15px 50px rgba(79,70,229,0.1);
        }
        .testimonial-stars { color: #f59e0b; margin-bottom: 1rem; font-size: 0.9rem; }
        .testimonial-text {
            color: rgba(255,255,255,0.65); font-size: 0.95rem;
            line-height: 1.7; margin-bottom: 1.5rem; font-style: italic;
            position: relative; z-index: 1;
        }
        .testimonial-author { display: flex; align-items: center; gap: 0.8rem; position: relative; z-index: 1; }
        .testimonial-avatar {
            width: 44px; height: 44px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-weight: 700; font-size: 0.9rem;
        }
        .testimonial-name { font-weight: 600; font-size: 0.95rem; }
        .testimonial-role { color: rgba(255,255,255,0.35); font-size: 0.8rem; }

        /* ==================== LOGO CLIENTS MARQUEE ==================== */
        .clients-section { padding: 4rem 0; overflow: hidden; }
        .marquee-wrap { overflow: hidden; width: 100%; }
        .marquee-wrapper { display: flex; width: max-content; animation: marquee 30s linear infinite; }
        .marquee-wrapper:hover { animation-play-state: paused; }
        @keyframes marquee { 0% { transform: translateX(0); } 100% { transform: translateX(-50%); } }
        .marquee-item {
            padding: 0.8rem 2rem; margin: 0 0.75rem;
            background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.05);
            border-radius: 12px; font-weight: 600; color: rgba(255,255,255,0.35);
            white-space: nowrap; font-size: 1rem; transition: all 0.3s;
        }
        .marquee-item:hover { color: rgba(255,255,255,0.8); border-color: rgba(79,70,229,0.3); }

        /* ==================== PRICING ==================== */
        .pricing-section { padding: 6rem 0; position: relative; }
        .pricing-card {
            background: rgba(255,255,255,0.025); backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.05); border-radius: 20px;
            padding: 2.5rem 2rem; height: 100%;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            position: relative; overflow: hidden;
        }
        .pricing-card:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: 0 25px 60px rgba(79,70,229,0.15);
        }
        .pricing-card.popular {
            border-color: rgba(79,70,229,0.4);
            background: rgba(79,70,229,0.06);
            box-shadow: 0 20px 60px rgba(79,70,229,0.2);
        }
        .popular-badge {
            position: absolute; top: 1rem; right: 1rem;
            background: linear-gradient(135deg, #4f46e5, #06b6d4);
            color: #fff; padding: 0.35rem 0.9rem; border-radius: 20px;
            font-size: 0.7rem; font-weight: 700; text-transform: uppercase;
            animation: pulseBadge 2s infinite;
        }
        @keyframes pulseBadge {
            0%, 100% { box-shadow: 0 0 0 0 rgba(79,70,229,0.5); }
            50% { box-shadow: 0 0 0 10px rgba(79,70,229,0); }
        }
        .pricing-plan { font-size: 1.1rem; font-weight: 700; margin-bottom: 0.5rem; }
        .pricing-price { font-size: 2.8rem; font-weight: 900; margin-bottom: 0.3rem; }
        .pricing-price span { font-size: 1rem; font-weight: 400; color: rgba(255,255,255,0.35); }
        .pricing-period { color: rgba(255,255,255,0.35); font-size: 0.85rem; margin-bottom: 1.5rem; }
        .pricing-features { list-style: none; padding: 0; margin: 0 0 2rem; }
        .pricing-features li {
            padding: 0.5rem 0; color: rgba(255,255,255,0.55); font-size: 0.9rem;
            display: flex; align-items: center; gap: 0.5rem;
        }
        .pricing-features li i { color: #22c55e; font-size: 0.85rem; }
        .pricing-features li.disabled { color: rgba(255,255,255,0.2); }
        .pricing-features li.disabled i { color: rgba(255,255,255,0.1); }

        /* ==================== FAQ ==================== */
        .faq-section { padding: 6rem 0; }
        .faq-item {
            background: rgba(255,255,255,0.025); border: 1px solid rgba(255,255,255,0.05);
            border-radius: 14px; margin-bottom: 0.8rem; overflow: hidden;
            transition: all 0.3s;
        }
        .faq-item.active {
            border-color: rgba(79,70,229,0.3);
            box-shadow: 0 5px 20px rgba(79,70,229,0.1);
        }
        .faq-question {
            padding: 1.2rem 1.5rem; cursor: pointer; display: flex;
            align-items: center; justify-content: space-between;
            font-weight: 600; font-size: 1rem; color: #fff;
            transition: color 0.3s; user-select: none;
        }
        .faq-question:hover { color: #a5b4fc; }
        .faq-question i { transition: transform 0.4s; font-size: 0.85rem; color: #4f46e5; }
        .faq-item.active .faq-question i { transform: rotate(180deg); }
        .faq-answer {
            max-height: 0; overflow: hidden;
            transition: max-height 0.5s cubic-bezier(0.4, 0, 0.2, 1), padding 0.5s;
            padding: 0 1.5rem;
        }
        .faq-item.active .faq-answer { max-height: 300px; padding: 0 1.5rem 1.2rem; }
        .faq-answer p { color: rgba(255,255,255,0.45); line-height: 1.7; font-size: 0.95rem; margin: 0; }

        /* ==================== CTA SECTION ==================== */
        .cta-section { padding: 6rem 0; position: relative; overflow: hidden; }
        .cta-box {
            border: 1px solid rgba(255,255,255,0.06);
            border-radius: 30px; padding: 4rem 3rem; text-align: center;
            position: relative; overflow: hidden;
            background: linear-gradient(135deg, rgba(79,70,229,0.12), rgba(6,182,212,0.08), rgba(139,92,246,0.08));
            background-size: 300% 300%;
            animation: gradientBG 6s ease infinite;
        }
        @keyframes gradientBG {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        .cta-floating-circle {
            position: absolute; border-radius: 50%; opacity: 0.08;
            animation: floatShape 6s ease-in-out infinite;
        }
        .cta-circle-1 { width: 200px; height: 200px; background: #4f46e5; top: -50px; right: -50px; }
        .cta-circle-2 { width: 150px; height: 150px; background: #06b6d4; bottom: -30px; left: -30px; animation-delay: 2s; }
        .cta-circle-3 { width: 100px; height: 100px; background: #8b5cf6; top: 30%; left: 20%; animation-delay: 3s; }
        .cta-title {
            font-size: clamp(1.8rem, 3vw, 2.5rem); font-weight: 800;
            margin-bottom: 1rem; position: relative; z-index: 1;
        }
        .cta-desc {
            color: rgba(255,255,255,0.55); font-size: 1.1rem;
            margin-bottom: 2rem; position: relative; z-index: 1;
        }
        .cta-buttons { display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap; position: relative; z-index: 1; }

        /* ==================== FOOTER ==================== */
        .footer {
            padding: 4rem 0 2rem; border-top: 1px solid rgba(255,255,255,0.05);
            background: rgba(0,0,0,0.2);
        }
        .footer-brand {
            font-size: 1.4rem; font-weight: 800;
            background: linear-gradient(135deg, #4f46e5, #06b6d4);
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
            margin-bottom: 1rem;
        }
        .footer-desc { color: rgba(255,255,255,0.35); font-size: 0.9rem; max-width: 300px; line-height: 1.6; }
        .footer-title { font-weight: 700; margin-bottom: 1.2rem; font-size: 1rem; }
        .footer-links { list-style: none; padding: 0; }
        .footer-links li { margin-bottom: 0.6rem; }
        .footer-links a {
            color: rgba(255,255,255,0.35); text-decoration: none;
            font-size: 0.9rem; transition: all 0.3s; display: inline-block;
        }
        .footer-links a:hover { color: #4f46e5; transform: translateX(4px); }
        .footer-social { display: flex; gap: 0.8rem; margin-top: 1rem; }
        .footer-social a {
            width: 40px; height: 40px; border-radius: 10px;
            background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.06);
            display: flex; align-items: center; justify-content: center;
            color: rgba(255,255,255,0.35); text-decoration: none;
            transition: all 0.3s;
        }
        .footer-social a:hover {
            background: rgba(79,70,229,0.2); border-color: rgba(79,70,229,0.4);
            color: #4f46e5; transform: translateY(-3px);
        }
        .footer-bottom {
            margin-top: 3rem; padding-top: 1.5rem;
            border-top: 1px solid rgba(255,255,255,0.05);
            color: rgba(255,255,255,0.25); font-size: 0.85rem; text-align: center;
        }

        /* ==================== REVEAL ANIMATIONS ==================== */
        .reveal { opacity: 0; transform: translateY(30px); transition: all 0.8s cubic-bezier(0.16, 1, 0.3, 1); }
        .reveal.active { opacity: 1; transform: translateY(0); }
        .reveal-left { opacity: 0; transform: translateX(-30px); transition: all 0.8s cubic-bezier(0.16, 1, 0.3, 1); }
        .reveal-left.active { opacity: 1; transform: translateX(0); }
        .reveal-right { opacity: 0; transform: translateX(30px); transition: all 0.8s cubic-bezier(0.16, 1, 0.3, 1); }
        .reveal-right.active { opacity: 1; transform: translateX(0); }

        /* ==================== RESPONSIVE ==================== */

        /* --- SMALL MOBILE (up to 374px) --- */
        @media (max-width: 374px) {
            .hero-title { font-size: 1.8rem; }
            .typed-wrapper { font-size: 1.1rem; min-height: 2.2rem; }
            .hero-desc { font-size: 0.9rem; }
            .hero-buttons { flex-direction: column; }
            .hero-buttons .btn { width: 100%; text-align: center; }
            .hero-badge { font-size: 0.75rem; padding: 0.4rem 0.8rem; }
            .mockup-card { padding: 0.8rem; }
            .mockup-col { padding: 0.5rem; }
            .mockup-col-value { font-size: 0.9rem; }
            .mockup-col-label { font-size: 0.6rem; }
            .stat-number { font-size: 1.8rem; }
            .stat-label { font-size: 0.8rem; }
            .section-title { font-size: 1.5rem; }
            .section-subtitle { font-size: 0.9rem; }
            .role-card { padding: 1.5rem 1rem; }
            .role-icon { width: 60px; height: 60px; font-size: 1.5rem; }
            .feature-card { padding: 1.2rem; }
            .feature-icon { width: 50px; height: 50px; font-size: 1.3rem; border-radius: 14px; }
            .feature-card h5 { font-size: 0.95rem; }
            .feature-card p { font-size: 0.82rem; }
            .cta-box { padding: 2rem 1rem; border-radius: 16px; }
            .cta-title { font-size: 1.3rem; }
            .cta-desc { font-size: 0.9rem; }
            .cta-buttons { flex-direction: column; }
            .cta-buttons .btn { width: 100%; }
            .footer-brand { font-size: 1.1rem; }
            .footer-desc { font-size: 0.8rem; }
            .dash-widgets { grid-template-columns: 1fr 1fr; gap: 0.5rem; }
            .dash-widget { padding: 0.6rem; }
            .dash-widget-value { font-size: 1rem; }
            .dash-widget-label { font-size: 0.65rem; }
            .dash-widget-icon { width: 28px; height: 28px; font-size: 0.7rem; border-radius: 6px; margin-bottom: 0.3rem; }
            .dash-search { display: none; }
            .dash-topbar-title { font-size: 0.8rem; }
            .dash-chart-box { padding: 0.6rem; min-height: 140px; }
            .dash-bar { font-size: 0; }
            .dash-bar::after { display: none; }
            .dash-notification { font-size: 0.7rem; padding: 0.5rem; gap: 0.4rem; }
            .dash-notif-icon { width: 24px; height: 24px; font-size: 0.6rem; }
            .pricing-card { padding: 1.5rem 1rem; }
            .pricing-price { font-size: 2rem; }
            .faq-question { padding: 1rem; font-size: 0.9rem; }
        }

        /* --- MOBILE (375px - 575px) --- */
        @media (min-width: 375px) and (max-width: 575px) {
            .hero-title { font-size: 2rem; }
            .typed-wrapper { font-size: 1.2rem; min-height: 2.5rem; }
            .hero-buttons { gap: 0.7rem; }
            .mockup-card { padding: 1rem; }
            .stat-number { font-size: 2rem; }
            .cta-box { padding: 2.5rem 1.2rem; }
        }

        /* --- TABLET (576px - 768px) --- */
        @media (min-width: 576px) and (max-width: 768px) {
            .hero-title { font-size: 2.5rem; }
            .hero-desc { font-size: 1rem; }
            .stat-number { font-size: 2.2rem; }
            .section-title { font-size: 1.8rem; }
            .role-card { padding: 1.8rem 1.2rem; }
            .cta-box { padding: 3rem 2rem; }
        }

        /* --- ALL MOBILE/TABLET (up to 768px) --- */
        @media (max-width: 768px) {
            .hero { padding-top: 80px; min-height: auto; padding-bottom: 3rem; }
            .hero .row { flex-direction: column; text-align: center; }
            .hero-desc { margin-left: auto; margin-right: auto; max-width: 100%; }
            .hero-buttons { justify-content: center; }
            .hero-mockup { margin-top: 2rem; }
            .mockup-row { gap: 0.4rem; }
            .mockup-col { padding: 0.6rem; }
            .stats-section { padding: 3rem 0; }
            .stat-card { padding: 1.2rem 0.5rem; }
            .stat-icon { width: 48px; height: 48px; font-size: 1.1rem; border-radius: 12px; }
            .roles-section { padding: 4rem 0; }
            .role-card { padding: 1.8rem 1.2rem; }
            .role-icon { width: 65px; height: 65px; font-size: 1.6rem; border-radius: 16px; margin-bottom: 1rem; }
            .role-features li { font-size: 0.85rem; padding: 0.3rem 0; }
            .features-section { padding: 4rem 0; }
            .feature-card { padding: 1.5rem; animation: none; }
            .feature-icon { width: 55px; height: 55px; font-size: 1.4rem; border-radius: 14px; margin-bottom: 1rem; }
            .feature-card h5 { font-size: 1rem; }
            .feature-card p { font-size: 0.85rem; }
            .dashboard-section { padding: 4rem 0; }
            .dash-widgets { grid-template-columns: 1fr 1fr; gap: 0.6rem; }
            .dash-widget { padding: 0.7rem; }
            .dash-widget-value { font-size: 1.1rem; }
            .dash-widget-label { font-size: 0.7rem; }
            .dash-widget-icon { width: 30px; height: 30px; font-size: 0.75rem; border-radius: 6px; margin-bottom: 0.4rem; }
            .dash-widget-change { font-size: 0.6rem; }
            .dash-chart-area { grid-template-columns: 1fr; }
            .dash-chart-box { min-height: 160px; }
            .dash-search { display: none; }
            .dash-topbar-title { font-size: 0.8rem; margin-left: 0.5rem; }
            .timeline-section { padding: 4rem 0; }
            .timeline-line, .timeline-line-fill { display: none; }
            .timeline-item, .timeline-item:nth-child(even) { flex-direction: column; align-items: center; text-align: center; }
            .timeline-content { width: 100%; }
            .timeline-dot { margin-bottom: 1rem; width: 44px; height: 44px; font-size: 1rem; }
            .testimonials-section { padding: 4rem 0; }
            .clients-section { padding: 2rem 0; }
            .pricing-section { padding: 4rem 0; }
            .pricing-card { margin-bottom: 1rem; }
            .pricing-price { font-size: 2.2rem; }
            .pricing-features li { font-size: 0.85rem; }
            .faq-section { padding: 4rem 0; }
            .faq-question { padding: 1rem 1.2rem; font-size: 0.9rem; }
            .faq-answer p { font-size: 0.85rem; }
            .cta-section { padding: 4rem 0; }
            .cta-box { padding: 2.5rem 1.5rem; border-radius: 20px; }
            .cta-buttons { flex-direction: column; gap: 0.7rem; }
            .cta-buttons .btn { width: 100%; }
            .footer { padding: 3rem 0 1.5rem; }
            .footer-bottom { margin-top: 2rem; padding-top: 1rem; font-size: 0.8rem; }
            .navbar-landing .navbar-collapse {
                background: rgba(10,10,26,0.98);
                backdrop-filter: blur(20px);
                border-radius: 12px;
                padding: 1rem;
                margin-top: 0.5rem;
                border: 1px solid rgba(255,255,255,0.06);
            }
            .navbar-landing .nav-link { padding: 0.5rem 0.8rem; font-size: 0.85rem; }
            .navbar-landing .nav-item.ms-lg-3 { margin-left: 0 !important; margin-top: 0.5rem; }
            .navbar-landing .navbar-toggler { padding: 0.3rem 0.6rem; font-size: 0.9rem; }
        }

        /* --- LARGE MOBILE (576px and up) --- */
        @media (min-width: 576px) {
            .hero .row { text-align: left; }
            .hero-desc { margin-left: 0; }
        }

        /* --- LAPTOP (769px - 1024px) --- */
        @media (min-width: 769px) and (max-width: 1024px) {
            .hero-title { font-size: 2.8rem; }
            .typed-wrapper { font-size: 1.6rem; }
            .stat-number { font-size: 2.4rem; }
            .section-title { font-size: 2rem; }
            .role-card { padding: 2rem 1.5rem; }
            .feature-card { padding: 1.8rem; }
            .dash-widgets { grid-template-columns: repeat(4, 1fr); gap: 0.8rem; }
            .cta-box { padding: 3rem 2.5rem; }
            .footer { padding: 3rem 0 1.5rem; }
        }

        /* --- DESKTOP (1025px - 1366px) --- */
        @media (min-width: 1025px) and (max-width: 1366px) {
            .hero-title { font-size: 3.2rem; }
            .dash-widgets { gap: 1rem; }
        }

        /* --- FULL HD (1366px+) --- */
        @media (min-width: 1367px) {
            .container { max-width: 1200px; }
            .hero-title { font-size: 3.8rem; }
            .typed-wrapper { font-size: 2rem; }
            .stat-number { font-size: 3rem; }
            .dash-widget-value { font-size: 1.5rem; }
        }

        /* --- 2K/4K (1920px+) --- */
        @media (min-width: 1920px) {
            .container { max-width: 1400px; }
            .hero-title { font-size: 4.5rem; }
            .typed-wrapper { font-size: 2.5rem; min-height: 3.5rem; }
            .hero-desc { font-size: 1.2rem; }
            .section-title { font-size: 3rem; }
            .section-subtitle { font-size: 1.2rem; }
            .stat-number { font-size: 3.5rem; }
            .stat-label { font-size: 1.1rem; }
            .role-card { padding: 3rem 2rem; }
            .role-icon { width: 100px; height: 100px; font-size: 2.5rem; }
            .feature-card { padding: 2.5rem; }
            .feature-icon { width: 80px; height: 80px; font-size: 2rem; }
            .pricing-card { padding: 3rem 2rem; }
            .pricing-price { font-size: 3.2rem; }
            .cta-title { font-size: 3rem; }
            .cta-desc { font-size: 1.2rem; }
            .footer-desc { font-size: 1rem; }
            .footer-title { font-size: 1.1rem; }
            .footer-links a { font-size: 1rem; }
        }

        /* --- TOUCH DEVICE --- */
        @media (hover: none) and (pointer: coarse) {
            .btn-glow:hover, .btn-glow-outline:hover,
            .feature-card:hover, .role-card:hover,
            .pricing-card:hover, .testimonial-card:hover {
                transform: none;
            }
            .cursor-glow { display: none; }
        }

        /* --- REDUCED MOTION --- */
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
            }
            .reveal, .reveal-left, .reveal-right { opacity: 1; transform: none; }
        }
    </style>
</head>
<body>

<!-- Loading Screen -->
<div id="loading-screen">
    <div class="loader-logo">PayrollPro</div>
    <div class="loader-spinner"></div>
    <div class="loader-bar-wrap">
        <div class="loader-bar-fill"></div>
    </div>
    <div class="loader-text">Memuat pengalaman premium Anda...</div>
</div>

<!-- Cursor Glow -->
<div class="cursor-glow" id="cursorGlow"></div>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-landing" id="mainNav">
    <div class="container">
        <a class="nav-brand" href="#">PayrollPro</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu" style="border-color:rgba(255,255,255,0.2);">
            <i class="fas fa-bars" style="color:#fff;"></i>
        </button>
        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav ms-auto align-items-lg-center">
                <li class="nav-item"><a class="nav-link" href="#features">Fitur</a></li>
                <li class="nav-item"><a class="nav-link" href="#dashboard">Dashboard</a></li>
                <li class="nav-item"><a class="nav-link" href="#pricing">Harga</a></li>
                <li class="nav-item"><a class="nav-link" href="#faq">FAQ</a></li>
                <li class="nav-item ms-lg-3 d-flex gap-2">
                    <a href="{{ route('login') }}" class="btn btn-glow-outline btn-sm">Masuk</a>
                    <a href="{{ route('register') }}" class="btn btn-glow btn-sm">Daftar</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- ==================== HERO SECTION ==================== -->
<section class="hero" id="hero">
    <div id="particles-js"></div>
    <div class="hero-gradient"></div>
    <div class="floating-shape shape-1"></div>
    <div class="floating-shape shape-2"></div>
    <div class="floating-shape shape-3"></div>
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 hero-content">
                <div class="hero-badge" data-aos="fade-down">
                    <span class="badge-dot"></span>
                    Platform HR #1 di Indonesia
                </div>
                <h1 class="hero-title" data-aos="fade-up">
                    Sistem Penggajian<br>
                    <span class="gradient-text">Karyawan Modern</span>
                </h1>
                <div class="typed-wrapper" data-aos="fade-up" data-aos-delay="100">
                    <span id="typed-text"></span><span class="typed-cursor"></span>
                </div>
                <p class="hero-desc" data-aos="fade-up" data-aos-delay="200">
                    Kelola penggajian, absensi, dan data karyawan dalam satu platform terintegrasi yang cerdas dan aman.
                </p>
                <div class="hero-buttons" data-aos="fade-up" data-aos-delay="300">
                    <a href="{{ route('register') }}" class="btn btn-glow btn-lg">
                        <i class="fas fa-rocket me-2"></i>Mulai Sekarang
                    </a>
                    <a href="#dashboard" class="btn btn-glow-outline btn-lg">
                        <i class="fas fa-play me-2"></i>Lihat Demo
                    </a>
                </div>
            </div>
            <div class="col-lg-6 hero-mockup" data-aos="fade-left" data-aos-delay="300">
                <div class="mockup-card">
                    <div class="mockup-header">
                        <span class="mockup-dot r"></span>
                        <span class="mockup-dot y"></span>
                        <span class="mockup-dot g"></span>
                        <span class="mockup-title">PayrollPro Dashboard</span>
                    </div>
                    <div class="mockup-row">
                        <div class="mockup-col">
                            <div class="mockup-col-label">Total Karyawan</div>
                            <div class="mockup-col-value" style="color:#4f46e5;">248</div>
                            <div class="mockup-col-bar"><span style="width:75%;background:#4f46e5;"></span></div>
                        </div>
                        <div class="mockup-col">
                            <div class="mockup-col-label">Hadir Hari Ini</div>
                            <div class="mockup-col-value" style="color:#22c55e;">231</div>
                            <div class="mockup-col-bar"><span style="width:90%;background:#22c55e;"></span></div>
                        </div>
                    </div>
                    <div class="mockup-row">
                        <div class="mockup-col">
                            <div class="mockup-col-label">Gaji Bulan Ini</div>
                            <div class="mockup-col-value" style="color:#06b6d4;">Rp 2.4M</div>
                            <div class="mockup-col-bar"><span style="width:65%;background:#06b6d4;"></span></div>
                        </div>
                        <div class="mockup-col">
                            <div class="mockup-col-label">Cuti Pending</div>
                            <div class="mockup-col-value" style="color:#f59e0b;">12</div>
                            <div class="mockup-col-bar"><span style="width:30%;background:#f59e0b;"></span></div>
                        </div>
                    </div>
                    <div class="mockup-row">
                        <div class="mockup-col" style="flex:2;">
                            <div class="mockup-col-label">Grafik Penggajian</div>
                            <div style="display:flex;align-items:flex-end;gap:4px;height:50px;margin-top:0.5rem;">
                                <div style="flex:1;background:rgba(79,70,229,0.3);border-radius:3px 3px 0 0;height:60%;animation:barFill 2s ease infinite alternate;"></div>
                                <div style="flex:1;background:rgba(79,70,229,0.5);border-radius:3px 3px 0 0;height:80%;animation:barFill 2.5s ease infinite alternate;"></div>
                                <div style="flex:1;background:rgba(79,70,229,0.4);border-radius:3px 3px 0 0;height:45%;animation:barFill 3s ease infinite alternate;"></div>
                                <div style="flex:1;background:rgba(79,70,229,0.6);border-radius:3px 3px 0 0;height:90%;animation:barFill 2s ease infinite alternate;"></div>
                                <div style="flex:1;background:rgba(79,70,229,0.35);border-radius:3px 3px 0 0;height:55%;animation:barFill 2.8s ease infinite alternate;"></div>
                                <div style="flex:1;background:rgba(6,182,212,0.5);border-radius:3px 3px 0 0;height:70%;animation:barFill 2.2s ease infinite alternate;"></div>
                                <div style="flex:1;background:rgba(6,182,212,0.6);border-radius:3px 3px 0 0;height:95%;animation:barFill 3s ease infinite alternate;"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ==================== STATS SECTION ==================== -->
<section class="stats-section" id="stats">
    <div class="container">
        <div class="row g-4">
            <div class="col-6 col-lg-3" data-aos="fade-up">
                <div class="stat-card">
                    <div class="stat-icon"><i class="fas fa-building"></i></div>
                    <div class="stat-number"><span class="count-up" data-target="500">0</span>+</div>
                    <div class="stat-label">Perusahaan</div>
                </div>
            </div>
            <div class="col-6 col-lg-3" data-aos="fade-up" data-aos-delay="100">
                <div class="stat-card">
                    <div class="stat-icon"><i class="fas fa-users"></i></div>
                    <div class="stat-number"><span class="count-up" data-target="10000">0</span>+</div>
                    <div class="stat-label">Karyawan</div>
                </div>
            </div>
            <div class="col-6 col-lg-3" data-aos="fade-up" data-aos-delay="200">
                <div class="stat-card">
                    <div class="stat-icon"><i class="fas fa-file-invoice-dollar"></i></div>
                    <div class="stat-number"><span class="count-up" data-target="100000">0</span>+</div>
                    <div class="stat-label">Slip Gaji</div>
                </div>
            </div>
            <div class="col-6 col-lg-3" data-aos="fade-up" data-aos-delay="300">
                <div class="stat-card">
                    <div class="stat-icon"><i class="fas fa-check-circle"></i></div>
                    <div class="stat-number"><span class="count-up" data-target="99.9" data-decimals="1">0</span>%</div>
                    <div class="stat-label">Akurasi</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ==================== ROLE SECTION ==================== -->
<section class="roles-section" id="roles">
    <div class="container">
        <h2 class="section-title" data-aos="fade-up">Pilih <span class="gradient-text">Peran Anda</span></h2>
        <p class="section-subtitle" data-aos="fade-up" data-aos-delay="100">PayrollPro hadir untuk setiap peran dalam organisasi Anda.</p>
        <div class="row g-4 justify-content-center">
            <div class="col-lg-4" data-aos="fade-up" data-aos-delay="0">
                <div class="role-card role-admin">
                    <div class="role-icon"><i class="fas fa-user-shield"></i></div>
                    <h4>Administrator</h4>
                    <p class="role-desc">Kontrol penuh atas seluruh sistem, konfigurasi, dan manajemen pengguna.</p>
                    <ul class="role-features">
                        <li><i class="fas fa-check"></i> Manajemen departemen & jabatan</li>
                        <li><i class="fas fa-check"></i> Kelola semua data karyawan</li>
                        <li><i class="fas fa-check"></i> Pengaturan tunjangan & potongan</li>
                        <li><i class="fas fa-check"></i> Akses laporan lengkap</li>
                        <li><i class="fas fa-check"></i> Konfigurasi sistem global</li>
                    </ul>
                    <a href="{{ route('login') }}?role=admin" class="btn btn-glow-outline w-100">
                        <i class="fas fa-sign-in-alt me-2"></i>Masuk sebagai Admin
                    </a>
                </div>
            </div>
            <div class="col-lg-4" data-aos="fade-up" data-aos-delay="100">
                <div class="role-card role-hrd">
                    <div class="role-icon"><i class="fas fa-user-tie"></i></div>
                    <h4>HRD Manager</h4>
                    <p class="role-desc">Kelola operasional HR harian dari rekrutmen hingga penggajian.</p>
                    <ul class="role-features">
                        <li><i class="fas fa-check"></i> Kelola data & kehadiran karyawan</li>
                        <li><i class="fas fa-check"></i> Proses & generate penggajian</li>
                        <li><i class="fas fa-check"></i> Setujui / tolak pengajuan cuti</li>
                        <li><i class="fas fa-check"></i> Cetak slip gaji otomatis</li>
                        <li><i class="fas fa-check"></i> Laporan kehadiran & gaji</li>
                    </ul>
                    <a href="{{ route('login') }}?role=hrd" class="btn btn-glow-outline w-100" style="border-color:rgba(6,182,212,0.5);color:#06b6d4;">
                        <i class="fas fa-sign-in-alt me-2"></i>Masuk sebagai HRD
                    </a>
                </div>
            </div>
            <div class="col-lg-4" data-aos="fade-up" data-aos-delay="200">
                <div class="role-card role-employee">
                    <div class="role-icon"><i class="fas fa-user"></i></div>
                    <h4>Karyawan</h4>
                    <p class="role-desc">Akses mandiri untuk profil, kehadiran, cuti, dan slip gaji Anda.</p>
                    <ul class="role-features">
                        <li><i class="fas fa-check"></i> Lihat & update profil pribadi</li>
                        <li><i class="fas fa-check"></i> Check-in / check-out harian</li>
                        <li><i class="fas fa-check"></i> Ajukan pengajuan cuti</li>
                        <li><i class="fas fa-check"></i> Unduh slip gaji PDF</li>
                        <li><i class="fas fa-check"></i> Riwayat kehadiran & gaji</li>
                    </ul>
                    <a href="{{ route('register') }}?role=employee" class="btn btn-glow w-100" style="background:linear-gradient(135deg,#8b5cf6,#6d28d9);">
                        <i class="fas fa-user-plus me-2"></i>Daftar sebagai Karyawan
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ==================== FEATURES SECTION ==================== -->
<section class="features-section" id="features">
    <div class="container">
        <h2 class="section-title" data-aos="fade-up">Fitur <span class="gradient-text">Unggulan</span></h2>
        <p class="section-subtitle" data-aos="fade-up" data-aos-delay="100">Semua yang Anda butuhkan untuk mengelola HR dan penggajian dalam satu platform.</p>
        <div class="row g-3 g-lg-4">
            <div class="col-12 col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="0">
                <div class="feature-card">
                    <div class="feature-icon fi-1"><i class="fas fa-calculator"></i></div>
                    <h5>Penggajian Otomatis</h5>
                    <p>Hitung gaji karyawan otomatis dengan potongan PPh 21, BPJS, dan tunjangan sesuai peraturan terbaru.</p>
                </div>
            </div>
            <div class="col-12 col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="100">
                <div class="feature-card">
                    <div class="feature-icon fi-2"><i class="fas fa-users-cog"></i></div>
                    <h5>Data Karyawan</h5>
                    <p>Kelola data karyawan terpusat termasuk identitas, kontak, riwayat kerja, dan dokumen penting.</p>
                </div>
            </div>
            <div class="col-12 col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="200">
                <div class="feature-card">
                    <div class="feature-icon fi-3"><i class="fas fa-fingerprint"></i></div>
                    <h5>Absensi Online</h5>
                    <p>Sistem absensi digital dengan face recognition, GPS tracking, dan laporan kehadiran real-time.</p>
                </div>
            </div>
            <div class="col-12 col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="0">
                <div class="feature-card">
                    <div class="feature-icon fi-4"><i class="fas fa-file-pdf"></i></div>
                    <h5>Slip Gaji PDF</h5>
                    <p>Generate slip gaji otomatis dalam format PDF yang rapi dan profesional untuk setiap periode gajian.</p>
                </div>
            </div>
            <div class="col-12 col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="100">
                <div class="feature-card">
                    <div class="feature-icon fi-5"><i class="fas fa-chart-pie"></i></div>
                    <h5>Laporan Lengkap</h5>
                    <p>Dashboard analitik dengan laporan penggajian, kehadiran, dan HR dalam visualisasi grafik interaktif.</p>
                </div>
            </div>
            <div class="col-12 col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="200">
                <div class="feature-card">
                    <div class="feature-icon fi-6"><i class="fas fa-shield-alt"></i></div>
                    <h5>Keamanan Data</h5>
                    <p>Enkripsi data tingkat enterprise dengan backup otomatis dan akses berbasis role untuk keamanan optimal.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ==================== DASHBOARD PREVIEW ==================== -->
<section class="dashboard-section" id="dashboard">
    <div class="container">
        <h2 class="section-title" data-aos="fade-up">Dashboard <span class="gradient-text">Preview</span></h2>
        <p class="section-subtitle" data-aos="fade-up" data-aos-delay="100">Tampilan dashboard intuitif yang memudahkan pengelolaan seluruh aspek HRD.</p>
        <div class="dashboard-preview" data-aos="fade-up" data-aos-delay="200">
            <div class="dash-topbar">
                <span class="mockup-dot r"></span>
                <span class="mockup-dot y"></span>
                <span class="mockup-dot g"></span>
                <span class="dash-topbar-title">PayrollPro Dashboard</span>
                <div class="dash-topbar-right">
                    <div class="dash-search"><i class="fas fa-search me-2"></i>Cari menu...</div>
                    <i class="fas fa-bell" style="color:rgba(255,255,255,0.35);font-size:0.9rem;"></i>
                    <div class="dash-avatar">AD</div>
                </div>
            </div>
            <div class="dash-widgets">
                <div class="dash-widget">
                    <div class="dash-widget-icon" style="background:rgba(79,70,229,0.12);color:#4f46e5;"><i class="fas fa-users"></i></div>
                    <div class="dash-widget-value" id="dw-employee">248</div>
                    <div class="dash-widget-label">Total Karyawan</div>
                    <div class="dash-widget-change up"><i class="fas fa-arrow-up"></i> +12 bulan ini</div>
                </div>
                <div class="dash-widget">
                    <div class="dash-widget-icon" style="background:rgba(6,182,212,0.12);color:#06b6d4;"><i class="fas fa-money-bill-wave"></i></div>
                    <div class="dash-widget-value" id="dw-salary">Rp 2.4M</div>
                    <div class="dash-widget-label">Gaji Bulan Ini</div>
                    <div class="dash-widget-change up"><i class="fas fa-arrow-up"></i> +8% dari bulan lalu</div>
                </div>
                <div class="dash-widget">
                    <div class="dash-widget-icon" style="background:rgba(34,197,94,0.12);color:#22c55e;"><i class="fas fa-user-check"></i></div>
                    <div class="dash-widget-value" id="dw-attendance">231</div>
                    <div class="dash-widget-label">Hadir Hari Ini</div>
                    <div class="dash-widget-change up"><i class="fas fa-arrow-up"></i> 93% kehadiran</div>
                </div>
                <div class="dash-widget">
                    <div class="dash-widget-icon" style="background:rgba(245,158,11,0.12);color:#f59e0b;"><i class="fas fa-calendar-times"></i></div>
                    <div class="dash-widget-value" id="dw-leave">12</div>
                    <div class="dash-widget-label">Cuti Pending</div>
                    <div class="dash-widget-change down"><i class="fas fa-arrow-down"></i> -3 dari kemarin</div>
                </div>
            </div>
            <div class="dash-chart-area">
                <div class="dash-chart-box">
                    <div class="dash-chart-title">Grafik Penggajian 6 Bulan Terakhir</div>
                    <div class="dash-bar-chart" id="dashChart">
                        <div class="dash-bar" data-label="Jan" style="height:0%;background:rgba(79,70,229,0.5);" data-height="50"></div>
                        <div class="dash-bar" data-label="Feb" style="height:0%;background:rgba(79,70,229,0.6);" data-height="65"></div>
                        <div class="dash-bar" data-label="Mar" style="height:0%;background:rgba(79,70,229,0.5);" data-height="55"></div>
                        <div class="dash-bar" data-label="Apr" style="height:0%;background:rgba(79,70,229,0.7);" data-height="80"></div>
                        <div class="dash-bar" data-label="Mei" style="height:0%;background:rgba(6,182,212,0.6);" data-height="70"></div>
                        <div class="dash-bar" data-label="Jun" style="height:0%;background:linear-gradient(180deg,#4f46e5,#06b6d4);" data-height="90"></div>
                    </div>
                </div>
                <div class="dash-chart-box">
                    <div class="dash-chart-title">Notifikasi Terbaru</div>
                    <div id="dashNotifications">
                        <div class="dash-notification active">
                            <div class="dash-notif-icon" style="background:rgba(34,197,94,0.12);color:#22c55e;"><i class="fas fa-check"></i></div>
                            <div><small style="color:rgba(255,255,255,0.45);">Gaji periode Juni telah diproses</small></div>
                        </div>
                        <div class="dash-notification">
                            <div class="dash-notif-icon" style="background:rgba(245,158,11,0.12);color:#f59e0b;"><i class="fas fa-clock"></i></div>
                            <div><small style="color:rgba(255,255,255,0.45);">3 karyawan mengajukan cuti</small></div>
                        </div>
                        <div class="dash-notification">
                            <div class="dash-notif-icon" style="background:rgba(79,70,229,0.12);color:#4f46e5;"><i class="fas fa-user-plus"></i></div>
                            <div><small style="color:rgba(255,255,255,0.45);">2 karyawan baru bergabung</small></div>
                        </div>
                        <div class="dash-notification">
                            <div class="dash-notif-icon" style="background:rgba(236,72,153,0.12);color:#ec4899;"><i class="fas fa-file-alt"></i></div>
                            <div><small style="color:rgba(255,255,255,0.45);">Slip gaji Mei sudah tersedia</small></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ==================== TIMELINE ==================== -->
<section class="timeline-section" id="timeline">
    <div class="container">
        <h2 class="section-title" data-aos="fade-up">Cara <span class="gradient-text">Kerja</span></h2>
        <p class="section-subtitle" data-aos="fade-up" data-aos-delay="100">4 langkah mudah untuk memulai mengelola penggajian dengan PayrollPro.</p>
        <div class="timeline-wrapper" data-aos="fade-up" data-aos-delay="200">
            <div class="timeline-line"></div>
            <div class="timeline-line-fill"></div>
            <div class="timeline-item">
                <div class="timeline-content">
                    <div class="timeline-step">Langkah 01</div>
                    <div class="timeline-title">Tambah Karyawan</div>
                    <p class="timeline-desc">Daftarkan data karyawan baru ke dalam sistem lengkap dengan informasi identitas dan posisi.</p>
                </div>
                <div class="timeline-dot"><i class="fas fa-user-plus"></i></div>
                <div class="timeline-content"></div>
            </div>
            <div class="timeline-item">
                <div class="timeline-content"></div>
                <div class="timeline-dot"><i class="fas fa-clipboard-check"></i></div>
                <div class="timeline-content">
                    <div class="timeline-step">Langkah 02</div>
                    <div class="timeline-title">Kelola Absensi</div>
                    <p class="timeline-desc">Pantau kehadiran karyawan harian dengan sistem absensi digital yang akurat.</p>
                </div>
            </div>
            <div class="timeline-item">
                <div class="timeline-content">
                    <div class="timeline-step">Langkah 03</div>
                    <div class="timeline-title">Hitung Gaji</div>
                    <p class="timeline-desc">Sistem otomatis menghitung gaji bersih berdasarkan absensi, tunjangan, dan potongan.</p>
                </div>
                <div class="timeline-dot"><i class="fas fa-calculator"></i></div>
                <div class="timeline-content"></div>
            </div>
            <div class="timeline-item">
                <div class="timeline-content"></div>
                <div class="timeline-dot"><i class="fas fa-print"></i></div>
                <div class="timeline-content">
                    <div class="timeline-step">Langkah 04</div>
                    <div class="timeline-title">Cetak Slip Gaji</div>
                    <p class="timeline-desc">Generate dan distribusikan slip gaji PDF profesional ke seluruh karyawan.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ==================== TESTIMONIALS ==================== -->
<section class="testimonials-section" id="testimonials">
    <div class="container">
        <h2 class="section-title" data-aos="fade-up">Apa Kata <span class="gradient-text">Mereka</span></h2>
        <p class="section-subtitle" data-aos="fade-up" data-aos-delay="100">Ribuan perusahaan telah mempercayai PayrollPro untuk mengelola penggajian.</p>
        <div class="swiper testimonialSwiper" data-aos="fade-up" data-aos-delay="200">
            <div class="swiper-wrapper">
                <div class="swiper-slide">
                    <div class="testimonial-card">
                        <div class="testimonial-stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                        <p class="testimonial-text">"PayrollPro mengubah cara kami mengelola penggajian. Proses yang tadinya memakan waktu 3 hari kini selesai dalam hitungan jam."</p>
                        <div class="testimonial-author">
                            <div class="testimonial-avatar" style="background:rgba(79,70,229,0.2);color:#4f46e5;">BS</div>
                            <div>
                                <div class="testimonial-name">Budi Santoso</div>
                                <div class="testimonial-role">HR Director, TechVision Inc.</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="testimonial-card">
                        <div class="testimonial-stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                        <p class="testimonial-text">"Fitur absensi digital sangat membantu. Kami tidak lagi khawatir tentang manipulasi data kehadiran karyawan."</p>
                        <div class="testimonial-author">
                            <div class="testimonial-avatar" style="background:rgba(6,182,212,0.2);color:#06b6d4;">SR</div>
                            <div>
                                <div class="testimonial-name">Sari Rahayu</div>
                                <div class="testimonial-role">HR Manager, GlobalTech</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="testimonial-card">
                        <div class="testimonial-stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                        <p class="testimonial-text">"Dashboard analitiknya luar biasa. Saya bisa melihat seluruh data HR hanya dalam satu tampilan. Sangat intuitif!"</p>
                        <div class="testimonial-author">
                            <div class="testimonial-avatar" style="background:rgba(139,92,246,0.2);color:#8b5cf6;">AW</div>
                            <div>
                                <div class="testimonial-name">Ahmad Wijaya</div>
                                <div class="testimonial-role">CEO, Digital Dynamics</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="testimonial-card">
                        <div class="testimonial-stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i></div>
                        <p class="testimonial-text">"Sejak menggunakan PayrollPro, efisiensi tim HR kami meningkat 400%. Slip gaji otomatis sangat memudahkan."</p>
                        <div class="testimonial-author">
                            <div class="testimonial-avatar" style="background:rgba(236,72,153,0.2);color:#ec4899;">DP</div>
                            <div>
                                <div class="testimonial-name">Dewi Puspita</div>
                                <div class="testimonial-role">Finance Lead, Nusantara Corp</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="swiper-pagination"></div>
        </div>
    </div>
</section>

<!-- ==================== LOGO CLIENTS MARQUEE ==================== -->
<section class="clients-section">
    <div class="container">
        <h6 class="text-center mb-4" style="color:rgba(255,255,255,0.25);text-transform:uppercase;letter-spacing:3px;font-size:0.8rem;" data-aos="fade-up">Dipercaya oleh Perusahaan Terkemuka</h6>
    </div>
    <div class="marquee-wrap">
        <div class="marquee-wrapper">
            <div class="marquee-item"><i class="fas fa-building me-2"></i>TechVision</div>
            <div class="marquee-item"><i class="fas fa-laptop me-2"></i>Digital Dynamics</div>
            <div class="marquee-item"><i class="fas fa-globe me-2"></i>GlobalTech</div>
            <div class="marquee-item"><i class="fas fa-leaf me-2"></i>Nusantara Corp</div>
            <div class="marquee-item"><i class="fas fa-rocket me-2"></i>StartupHub</div>
            <div class="marquee-item"><i class="fas fa-shield-alt me-2"></i>SecureBank</div>
            <div class="marquee-item"><i class="fas fa-heart me-2"></i>HealthPlus</div>
            <div class="marquee-item"><i class="fas fa-graduation-cap me-2"></i>EduPlatform</div>
            <div class="marquee-item"><i class="fas fa-shopping-cart me-2"></i>RetailMax</div>
            <div class="marquee-item"><i class="fas fa-industry me-2"></i>MegaIndo</div>
            <!-- Duplicate for seamless loop -->
            <div class="marquee-item"><i class="fas fa-building me-2"></i>TechVision</div>
            <div class="marquee-item"><i class="fas fa-laptop me-2"></i>Digital Dynamics</div>
            <div class="marquee-item"><i class="fas fa-globe me-2"></i>GlobalTech</div>
            <div class="marquee-item"><i class="fas fa-leaf me-2"></i>Nusantara Corp</div>
            <div class="marquee-item"><i class="fas fa-rocket me-2"></i>StartupHub</div>
            <div class="marquee-item"><i class="fas fa-shield-alt me-2"></i>SecureBank</div>
            <div class="marquee-item"><i class="fas fa-heart me-2"></i>HealthPlus</div>
            <div class="marquee-item"><i class="fas fa-graduation-cap me-2"></i>EduPlatform</div>
            <div class="marquee-item"><i class="fas fa-shopping-cart me-2"></i>RetailMax</div>
            <div class="marquee-item"><i class="fas fa-industry me-2"></i>MegaIndo</div>
        </div>
    </div>
</section>

<!-- ==================== PRICING ==================== -->
<section class="pricing-section" id="pricing">
    <div class="container">
        <h2 class="section-title" data-aos="fade-up">Paket <span class="gradient-text">Harga</span></h2>
        <p class="section-subtitle" data-aos="fade-up" data-aos-delay="100">Pilih paket yang sesuai dengan kebutuhan perusahaan Anda.</p>
        <div class="row g-4 justify-content-center">
            <div class="col-lg-4" data-aos="fade-up" data-aos-delay="0">
                <div class="pricing-card">
                    <div class="pricing-plan">Starter</div>
                    <div class="pricing-price">Rp 299K<span>/bln</span></div>
                    <div class="pricing-period">Cocok untuk usaha kecil</div>
                    <ul class="pricing-features">
                        <li><i class="fas fa-check"></i> Hingga 25 karyawan</li>
                        <li><i class="fas fa-check"></i> Penggajian otomatis</li>
                        <li><i class="fas fa-check"></i> Absensi digital</li>
                        <li><i class="fas fa-check"></i> Slip gaji PDF</li>
                        <li class="disabled"><i class="fas fa-times"></i> Laporan analitik</li>
                        <li class="disabled"><i class="fas fa-times"></i> API Integration</li>
                    </ul>
                    <a href="{{ route('register') }}" class="btn btn-glow-outline w-100">Pilih Paket</a>
                </div>
            </div>
            <div class="col-lg-4" data-aos="fade-up" data-aos-delay="100">
                <div class="pricing-card popular">
                    <div class="popular-badge">Paling Populer</div>
                    <div class="pricing-plan">Professional</div>
                    <div class="pricing-price">Rp 699K<span>/bln</span></div>
                    <div class="pricing-period">Cocok untuk perusahaan menengah</div>
                    <ul class="pricing-features">
                        <li><i class="fas fa-check"></i> Hingga 200 karyawan</li>
                        <li><i class="fas fa-check"></i> Semua fitur Starter</li>
                        <li><i class="fas fa-check"></i> Laporan analitik</li>
                        <li><i class="fas fa-check"></i> Multi cabang</li>
                        <li><i class="fas fa-check"></i> API Integration</li>
                        <li class="disabled"><i class="fas fa-times"></i> Custom branding</li>
                    </ul>
                    <a href="{{ route('register') }}" class="btn btn-glow w-100 btn-pulse">Pilih Paket</a>
                </div>
            </div>
            <div class="col-lg-4" data-aos="fade-up" data-aos-delay="200">
                <div class="pricing-card">
                    <div class="pricing-plan">Enterprise</div>
                    <div class="pricing-price">Rp 1.499K<span>/bln</span></div>
                    <div class="pricing-period">Cocok untuk korporasi besar</div>
                    <ul class="pricing-features">
                        <li><i class="fas fa-check"></i> Karyawan tidak terbatas</li>
                        <li><i class="fas fa-check"></i> Semua fitur Pro</li>
                        <li><i class="fas fa-check"></i> Custom branding</li>
                        <li><i class="fas fa-check"></i> Dedicated support</li>
                        <li><i class="fas fa-check"></i> SLA Guarantee</li>
                        <li><i class="fas fa-check"></i> On-premise option</li>
                    </ul>
                    <a href="{{ route('register') }}" class="btn btn-glow-outline w-100">Pilih Paket</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ==================== FAQ ==================== -->
<section class="faq-section" id="faq">
    <div class="container">
        <h2 class="section-title" data-aos="fade-up">Pertanyaan <span class="gradient-text">Umum</span></h2>
        <p class="section-subtitle" data-aos="fade-up" data-aos-delay="100">Jawaban atas pertanyaan yang sering diajukan tentang PayrollPro.</p>
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="faq-item active" data-aos="fade-up" data-aos-delay="0">
                    <div class="faq-question" onclick="toggleFaq(this)">
                        Bagaimana cara memulai menggunakan PayrollPro?
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Cukup daftar akun gratis, masukkan data perusahaan Anda, tambahkan data karyawan, dan mulai proses penggajian. Tim support kami akan membantu proses migrasi data dari sistem lama Anda.</p>
                    </div>
                </div>
                <div class="faq-item" data-aos="fade-up" data-aos-delay="100">
                    <div class="faq-question" onclick="toggleFaq(this)">
                        Apakah data saya aman di PayrollPro?
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Keamanan data adalah prioritas kami. Kami menggunakan enkripsi AES-256, backup otomatis harian, dan server tersertifikasi ISO 27001. Data Anda dijamin aman dan tidak akan dibagikan ke pihak ketiga.</p>
                    </div>
                </div>
                <div class="faq-item" data-aos="fade-up" data-aos-delay="200">
                    <div class="faq-question" onclick="toggleFaq(this)">
                        Bisakah saya migrasi dari sistem penggajian lama?
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Tentu bisa. PayrollPro mendukung impor data dari Excel, CSV, dan berbagai format lainnya. Tim kami juga menyediakan bantuan migrasi data secara gratis untuk paket Professional dan Enterprise.</p>
                    </div>
                </div>
                <div class="faq-item" data-aos="fade-up" data-aos-delay="300">
                    <div class="faq-question" onclick="toggleFaq(this)">
                        Bagaimana sistem perhitungan PPh 21?
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>PayrollPro menggunakan metode perhitungan PPh 21 terbaru sesuai peraturan perpajakan Indonesia. Sistem akan otomatis menghitung pajak penghasilan, termasuk untuk karyawan dengan penghasilan di atas PTKP.</p>
                    </div>
                </div>
                <div class="faq-item" data-aos="fade-up" data-aos-delay="400">
                    <div class="faq-question" onclick="toggleFaq(this)">
                        Apakah ada masa percobaan gratis?
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Ya, kami menyediakan masa percobaan gratis selama 14 hari untuk semua paket. Tidak perlu kartu kredit. Anda bisa menikmati semua fitur premium selama masa percobaan.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ==================== CTA SECTION ==================== -->
<section class="cta-section">
    <div class="container">
        <div class="cta-box" data-aos="zoom-in">
            <div class="cta-floating-circle cta-circle-1"></div>
            <div class="cta-floating-circle cta-circle-2"></div>
            <div class="cta-floating-circle cta-circle-3"></div>
            <h2 class="cta-title">Siap Mengelola Penggajian<br>Dengan Lebih <span class="gradient-text">Mudah?</span></h2>
            <p class="cta-desc">Bergabung dengan 500+ perusahaan yang telah mempercayai PayrollPro.</p>
            <div class="cta-buttons">
                <a href="{{ route('register') }}" class="btn btn-glow btn-lg btn-pulse">
                    <i class="fas fa-rocket me-2"></i>Daftar Gratis
                </a>
                <a href="#" class="btn btn-glow-outline btn-lg">
                    <i class="fas fa-headset me-2"></i>Hubungi Kami
                </a>
            </div>
        </div>
    </div>
</section>

<!-- ==================== FOOTER ==================== -->
<footer class="footer">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4">
                <div class="footer-brand">PayrollPro</div>
                <p class="footer-desc">Platform penggajian modern untuk mengelola HR, absensi, dan penggajian karyawan secara terintegrasi.</p>
                <div class="footer-social">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                    <a href="#"><i class="fab fa-youtube"></i></a>
                </div>
            </div>
            <div class="col-lg-2 col-md-4">
                <div class="footer-title">Produk</div>
                <ul class="footer-links">
                    <li><a href="#">Fitur</a></li>
                    <li><a href="#">Harga</a></li>
                    <li><a href="#">Integrasi</a></li>
                    <li><a href="#">API</a></li>
                    <li><a href="#">Changelog</a></li>
                </ul>
            </div>
            <div class="col-lg-2 col-md-4">
                <div class="footer-title">Perusahaan</div>
                <ul class="footer-links">
                    <li><a href="#">Tentang Kami</a></li>
                    <li><a href="#">Blog</a></li>
                    <li><a href="#">Karir</a></li>
                    <li><a href="#">Mitra</a></li>
                    <li><a href="#">Kontak</a></li>
                </ul>
            </div>
            <div class="col-lg-2 col-md-4">
                <div class="footer-title">Dukungan</div>
                <ul class="footer-links">
                    <li><a href="#">Help Center</a></li>
                    <li><a href="#">Dokumentasi</a></li>
                    <li><a href="#">Status</a></li>
                    <li><a href="#">Keamanan</a></li>
                    <li><a href="#">Privacy</a></li>
                </ul>
            </div>
            <div class="col-lg-2 col-md-4">
                <div class="footer-title">Kontak</div>
                <ul class="footer-links">
                    <li><a href="#"><i class="fas fa-envelope me-2" style="font-size:0.8rem;"></i>hi@payrollpro.id</a></li>
                    <li><a href="#"><i class="fas fa-phone me-2" style="font-size:0.8rem;"></i>+62 21 1234 5678</a></li>
                    <li><a href="#"><i class="fas fa-map-marker-alt me-2" style="font-size:0.8rem;"></i>Jakarta, Indonesia</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            &copy; {{ date('Y') }} PayrollPro. All rights reserved.
        </div>
    </div>
</footer>

<!-- ==================== SCRIPTS ==================== -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/typed.js@2.1.0/lib/typed.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/countup.js@2.8.0/dist/countUp.umd.js"></script>
<script src="https://cdn.jsdelivr.net/particles.js/2.0.0/particles.min.js"></script>
<script>
(function(){
    // ========== Loading Screen ==========
    window.addEventListener('load', function() {
        setTimeout(function() {
            var ls = document.getElementById('loading-screen');
            if (ls) ls.classList.add('hidden');
        }, 1800);
    });

    // ========== AOS Init ==========
    AOS.init({ duration: 800, easing: 'ease-out-cubic', once: true, offset: 80 });

    // ========== Particles.js ==========
    if (typeof particlesJS !== 'undefined') {
        particlesJS('particles-js', {
            particles: {
                number: { value: 55, density: { enable: true, value_area: 1000 } },
                color: { value: ['#4f46e5', '#06b6d4', '#8b5cf6'] },
                shape: { type: 'circle' },
                opacity: { value: 0.25, random: true },
                size: { value: 3, random: true },
                line_linked: { enable: true, distance: 150, color: '#4f46e5', opacity: 0.1, width: 1 },
                move: { enable: true, speed: 1.5, direction: 'none', random: true, straight: false, out_mode: 'out' }
            },
            interactivity: {
                detect_on: 'canvas',
                events: { onhover: { enable: true, mode: 'grab' }, onclick: { enable: true, mode: 'push' } },
                modes: { grab: { distance: 140, line_linked: { opacity: 0.25 } } }
            }
        });
    }

    // ========== Typed.js ==========
    if (typeof Typed !== 'undefined') {
        new Typed('#typed-text', {
            strings: ['Payroll Otomatis', 'Absensi Digital', 'Slip Gaji Online', 'HR Management', 'Employee Management'],
            typeSpeed: 60, backSpeed: 40, backDelay: 2000, loop: true, showCursor: false
        });
    }

    // ========== Navbar Scroll ==========
    window.addEventListener('scroll', function() {
        var nav = document.getElementById('mainNav');
        if (nav) nav.classList.toggle('scrolled', window.scrollY > 50);
    });

    // ========== CountUp ==========
    var counters = document.querySelectorAll('.count-up');
    var counted = false;
    function startCountUp() {
        if (counted) return;
        var section = document.getElementById('stats');
        if (!section) return;
        var rect = section.getBoundingClientRect();
        if (rect.top < window.innerHeight && rect.bottom > 0) {
            counted = true;
            counters.forEach(function(el) {
                var target = parseFloat(el.getAttribute('data-target'));
                var decimals = parseInt(el.getAttribute('data-decimals') || '0');
                if (typeof countUp !== 'undefined') {
                    var Counter = countUp.CountUp;
                    var counter = new Counter(el, target, { duration: 2.5, decimalPlaces: decimals, separator: '.', decimal: ',', useGrouping: true });
                    if (!counter.error) counter.start();
                } else {
                    var start = 0;
                    var step = target / 156;
                    var isFloat = target % 1 !== 0;
                    function update() {
                        start += step;
                        if (start >= target) {
                            el.textContent = isFloat ? target.toFixed(decimals) : target.toLocaleString('id-ID');
                            return;
                        }
                        el.textContent = isFloat ? start.toFixed(decimals) : Math.floor(start).toLocaleString('id-ID');
                        requestAnimationFrame(update);
                    }
                    update();
                }
            });
        }
    }
    window.addEventListener('scroll', startCountUp);
    window.addEventListener('load', startCountUp);

    // ========== Swiper ==========
    if (typeof Swiper !== 'undefined') {
        new Swiper('.testimonialSwiper', {
            slidesPerView: 1, spaceBetween: 24, loop: true,
            autoplay: { delay: 4000, disableOnInteraction: false },
            pagination: { el: '.swiper-pagination', clickable: true },
            breakpoints: { 768: { slidesPerView: 2 }, 1024: { slidesPerView: 3 } }
        });
    }

    // ========== Dashboard Animated Bars ==========
    function animateDashBars() {
        var bars = document.querySelectorAll('#dashChart .dash-bar');
        bars.forEach(function(bar, i) {
            setTimeout(function() {
                bar.style.height = bar.getAttribute('data-height') + '%';
            }, i * 150);
        });
    }
    var dashChartObserved = false;
    function checkDashChart() {
        if (dashChartObserved) return;
        var chart = document.getElementById('dashChart');
        if (!chart) return;
        var rect = chart.getBoundingClientRect();
        if (rect.top < window.innerHeight && rect.bottom > 0) {
            dashChartObserved = true;
            animateDashBars();
        }
    }
    window.addEventListener('scroll', checkDashChart);
    window.addEventListener('load', checkDashChart);

    // ========== Dashboard Dynamic Widget Data ==========
    function randomVal(min, max) { return Math.floor(Math.random() * (max - min + 1)) + min; }
    setInterval(function() {
        var emp = randomVal(240, 260);
        var att = randomVal(220, 250);
        var sal = randomVal(22, 28);
        var leave = randomVal(5, 20);
        var el1 = document.getElementById('dw-employee');
        var el2 = document.getElementById('dw-salary');
        var el3 = document.getElementById('dw-attendance');
        var el4 = document.getElementById('dw-leave');
        if (el1) el1.textContent = emp;
        if (el2) el2.textContent = 'Rp ' + sal + '.M';
        if (el3) el3.textContent = att;
        if (el4) el4.textContent = leave;
    }, 4000);

    // ========== Dashboard Bar Chart Randomize ==========
    setInterval(function() {
        var bars = document.querySelectorAll('#dashChart .dash-bar');
        bars.forEach(function(bar) {
            var newH = randomVal(35, 95);
            bar.style.height = newH + '%';
        });
    }, 5000);

    // ========== Notification Rotation ==========
    var notifIndex = 0;
    setInterval(function() {
        var notifs = document.querySelectorAll('#dashNotifications .dash-notification');
        if (notifs.length === 0) return;
        notifs.forEach(function(n) { n.classList.remove('active'); });
        notifIndex = (notifIndex + 1) % notifs.length;
        notifs[notifIndex].classList.add('active');
    }, 3000);

    // ========== FAQ Toggle ==========
    window.toggleFaq = function(el) {
        var parent = el.parentElement;
        var wasActive = parent.classList.contains('active');
        document.querySelectorAll('.faq-item').forEach(function(i) { i.classList.remove('active'); });
        if (!wasActive) parent.classList.add('active');
    };

    // ========== Cursor Glow ==========
    var glow = document.getElementById('cursorGlow');
    document.addEventListener('mousemove', function(e) {
        if (glow) {
            glow.style.left = e.clientX + 'px';
            glow.style.top = e.clientY + 'px';
        }
    });

    // ========== Button Ripple Effect ==========
    document.querySelectorAll('.btn-glow, .btn-glow-outline').forEach(function(btn) {
        btn.addEventListener('click', function(e) {
            var ripple = document.createElement('span');
            var rect = this.getBoundingClientRect();
            ripple.style.cssText = 'position:absolute;border-radius:50%;background:rgba(255,255,255,0.25);width:0;height:0;left:' + (e.clientX - rect.left) + 'px;top:' + (e.clientY - rect.top) + 'px;transform:translate(-50%,-50%);pointer-events:none;z-index:10;';
            this.style.position = 'relative';
            this.style.overflow = 'hidden';
            this.appendChild(ripple);
            ripple.animate([
                { width: '0', height: '0', opacity: 1 },
                { width: '350px', height: '350px', opacity: 0 }
            ], { duration: 600 });
            setTimeout(function() { ripple.remove(); }, 600);
        });
    });

    // ========== Smooth Scroll for Anchor Links ==========
    document.querySelectorAll('a[href^="#"]').forEach(function(a) {
        a.addEventListener('click', function(e) {
            var target = document.querySelector(this.getAttribute('href'));
            if (target) {
                e.preventDefault();
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                // Close mobile nav
                var navCollapse = document.querySelector('.navbar-collapse');
                if (navCollapse && navCollapse.classList.contains('show')) {
                    var bsCollapse = bootstrap.Collapse.getInstance(navCollapse);
                    if (bsCollapse) bsCollapse.hide();
                }
            }
        });
    });
})();
</script>
</body>
</html>
