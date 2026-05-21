<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'STMS')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --navy:   #0f172a;
            --navy2:  #1e293b;
            --gold:   #f59e0b;
            --gold2:  #fbbf24;
            --gold3:  #fef3c7;
            --slate:  #64748b;
            --light:  #f1f5f9;
            --green:  #10b981;
            --blue:   #3b82f6;
        }
        * { font-family: 'Inter', system-ui, sans-serif; box-sizing: border-box; margin: 0; padding: 0; }
        html, body { height: 100%; }
        body { background: #0a0f1e; color: #fff; overflow-x: hidden; }

        /* ── NAVBAR — fixed, transparent over hero ── */
        .navbar {
            position: fixed;
            top: 0; left: 0; right: 0;
            z-index: 1000;
            padding: 1rem 0;
            background: transparent;
            transition: background .3s ease, backdrop-filter .3s ease, padding .3s ease;
        }
        .navbar.scrolled {
            background: rgba(10,15,30,.92);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            padding: .6rem 0;
            box-shadow: 0 1px 0 rgba(255,255,255,.06);
        }
        .navbar-brand {
            font-weight: 900;
            font-size: 1.15rem;
            color: #fff !important;
            letter-spacing: -.4px;
            display: flex;
            align-items: center;
            gap: .5rem;
            text-decoration: none;
        }
        .brand-icon {
            width: 32px; height: 32px;
            background: var(--gold);
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            font-size: .9rem;
        }
        .nav-link {
            color: rgba(255,255,255,.7) !important;
            font-size: .875rem;
            font-weight: 500;
            padding: .4rem .75rem !important;
            border-radius: 8px;
            transition: all .15s;
            display: flex; align-items: center; gap: .35rem;
            text-decoration: none;
        }
        .nav-link:hover { color: #fff !important; background: rgba(255,255,255,.1); }
        .navbar-toggler { border: 1px solid rgba(255,255,255,.25); padding: .35rem .6rem; }
        .navbar-toggler-icon { filter: invert(1); }
        .btn-nav-gold {
            background: var(--gold);
            color: var(--navy);
            font-weight: 700;
            font-size: .82rem;
            padding: .4rem 1rem;
            border-radius: 8px;
            border: none;
            text-decoration: none;
            display: inline-flex; align-items: center; gap: .35rem;
            transition: all .15s;
        }
        .btn-nav-gold:hover { background: var(--gold2); color: var(--navy); }

        /* ── HERO — true 100vh fullscreen ── */
        .hero {
            position: relative;
            width: 100%;
            height: 100vh;
            min-height: 600px;
            display: flex;
            align-items: center;
            overflow: hidden;
            background: #0a0f1e;
        }

        /* Multi-layer background */
        .hero-bg {
            position: absolute;
            inset: 0;
            pointer-events: none;
        }
        /* Deep space gradient */
        .hero-bg::before {
            content: '';
            position: absolute;
            inset: 0;
            background:
                radial-gradient(ellipse 80% 70% at 70% 55%, rgba(245,158,11,.11) 0%, transparent 65%),
                radial-gradient(ellipse 55% 90% at 15% 85%, rgba(59,130,246,.07) 0%, transparent 60%),
                radial-gradient(ellipse 45% 50% at 85% 10%, rgba(139,92,246,.06) 0%, transparent 55%),
                radial-gradient(ellipse 60% 40% at 50% 0%,  rgba(245,158,11,.04) 0%, transparent 50%);
        }
        /* Grid overlay */
        .hero-bg::after {
            content: '';
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(rgba(255,255,255,.022) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,.022) 1px, transparent 1px);
            background-size: 64px 64px;
        }
        /* Bottom fade to page */
        .hero-fade {
            position: absolute;
            bottom: 0; left: 0; right: 0;
            height: 180px;
            background: linear-gradient(to bottom, transparent, #0a0f1e);
            pointer-events: none;
            z-index: 3;
        }

        /* ── HERO CONTENT ── */
        .hero-inner {
            position: relative;
            z-index: 4;
            width: 100%;
        }

        /* Pill */
        .hero-pill {
            display: inline-flex;
            align-items: center;
            gap: .5rem;
            background: rgba(245,158,11,.1);
            border: 1px solid rgba(245,158,11,.28);
            color: #fbbf24;
            font-size: .75rem;
            font-weight: 700;
            letter-spacing: .5px;
            padding: .35rem 1rem;
            border-radius: 100px;
            text-transform: uppercase;
            margin-bottom: 1.5rem;
        }
        .hero-pill .dot {
            width: 6px; height: 6px;
            background: var(--gold);
            border-radius: 50%;
            animation: pulse-dot 2s ease-in-out infinite;
        }
        @keyframes pulse-dot {
            0%,100% { opacity:1; transform:scale(1); }
            50%      { opacity:.4; transform:scale(.65); }
        }

        /* Headline */
        .hero-h1 {
            font-size: clamp(2.4rem, 6vw, 4.2rem);
            font-weight: 900;
            line-height: 1.06;
            letter-spacing: -.7px;
            color: #fff;
            margin-bottom: 1.5rem;
        }
        .hero-h1 .gold-text {
            background: linear-gradient(135deg, #fde68a 0%, #f59e0b 40%, #d97706 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* Sub */
        .hero-sub {
            color: rgba(255,255,255,.55);
            font-size: 1.05rem;
            line-height: 1.75;
            max-width: 480px;
            margin-bottom: 2.25rem;
        }

        /* CTA */
        .btn-cta-gold {
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: #0a0f1e;
            font-weight: 800;
            font-size: .95rem;
            padding: .8rem 2rem;
            border-radius: 12px;
            border: none;
            box-shadow: 0 8px 28px rgba(245,158,11,.38);
            transition: all .2s ease;
            text-decoration: none;
            display: inline-flex; align-items: center; gap: .5rem;
        }
        .btn-cta-gold:hover {
            transform: translateY(-2px);
            box-shadow: 0 14px 36px rgba(245,158,11,.5);
            color: #0a0f1e;
        }
        .btn-cta-ghost {
            background: rgba(255,255,255,.06);
            color: rgba(255,255,255,.85);
            font-weight: 700;
            font-size: .95rem;
            padding: .8rem 2rem;
            border-radius: 12px;
            border: 1px solid rgba(255,255,255,.14);
            transition: all .2s ease;
            text-decoration: none;
            display: inline-flex; align-items: center; gap: .5rem;
            backdrop-filter: blur(8px);
        }
        .btn-cta-ghost:hover {
            background: rgba(255,255,255,.11);
            border-color: rgba(255,255,255,.25);
            color: #fff;
            transform: translateY(-2px);
        }

        /* Stats */
        .hero-stats {
            display: flex;
            align-items: center;
            gap: 2rem;
            flex-wrap: wrap;
            margin-top: 2.5rem;
        }
        .hero-stat .num {
            font-size: 1.7rem;
            font-weight: 900;
            color: #fff;
            line-height: 1;
        }
        .hero-stat .lbl {
            font-size: .68rem;
            font-weight: 700;
            color: rgba(255,255,255,.4);
            text-transform: uppercase;
            letter-spacing: .6px;
            margin-top: .2rem;
        }
        .stat-sep {
            width: 1px;
            height: 38px;
            background: rgba(255,255,255,.1);
        }

        /* ── SVG ILLUSTRATION ── */
        .hero-svg-wrap {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Animations */
        @keyframes float-slow {
            0%,100% { transform: translateY(0) rotate(0deg); }
            50%      { transform: translateY(-20px) rotate(3deg); }
        }
        @keyframes float-med {
            0%,100% { transform: translateY(0) rotate(0deg); }
            50%      { transform: translateY(-13px) rotate(-2deg); }
        }
        @keyframes float-fast {
            0%,100% { transform: translateY(0); }
            50%      { transform: translateY(-9px); }
        }
        @keyframes glow-pulse {
            0%,100% { opacity:.5; }
            50%      { opacity:1; }
        }
        .float-slow { animation: float-slow 6s ease-in-out infinite; }
        .float-med  { animation: float-med  4.5s ease-in-out infinite; }
        .float-fast { animation: float-fast 3.5s ease-in-out infinite; }

        /* ── BELOW-HERO SECTIONS ── */
        .below-hero {
            background: #f1f5f9;
            color: var(--navy);
        }
        .feature-card {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 1.5rem;
            transition: box-shadow .2s, transform .2s;
            height: 100%;
        }
        .feature-card:hover {
            box-shadow: 0 8px 30px rgba(0,0,0,.08);
            transform: translateY(-3px);
        }
        .feature-icon {
            width: 48px; height: 48px;
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.3rem;
            margin-bottom: 1rem;
        }

        /* ── FOOTER ── */
        footer {
            background: var(--navy);
            color: rgba(255,255,255,.45);
            font-size: .8rem;
            padding: 1.25rem 0;
            text-align: center;
        }

        /* ── ALERTS ── */
        .alert { border: none; border-radius: 10px; font-size: .875rem; padding: .85rem 1rem; }
        .alert-success { background: #d1fae5; color: #065f46; }
        .alert-danger   { background: #fee2e2; color: #b91c1c; }

        @media (max-width: 991px) {
            .hero-h1 { font-size: clamp(2rem, 8vw, 3rem); }
            .hero-svg-wrap { display: none !important; }
        }
        @media (max-width: 576px) {
            .hero-stats { gap: 1.25rem; }
        }
    </style>
</head>
<body>

{{-- Fixed transparent navbar --}}
<nav class="navbar navbar-expand-md" id="mainNav">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">
            <span class="brand-icon">🏆</span>
            <span> <span style="color:var(--gold);">Sports & Tournament Management System</span></span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="nav">
            <ul class="navbar-nav ms-auto align-items-md-center gap-1 mt-2 mt-md-0">
                @auth
                @php $u = auth()->user(); @endphp
                <li class="nav-item"><a class="nav-link" href="{{ route('dashboard') }}"><i class="bi bi-grid-fill"></i> Dashboard</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('tournaments.index') }}"><i class="bi bi-trophy-fill"></i> Tournaments</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('teams.index') }}"><i class="bi bi-people-fill"></i> Teams</a></li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                        <i class="bi bi-bar-chart-fill"></i> Results
                    </a>
                    <ul class="dropdown-menu" style="border:none;border-radius:12px;box-shadow:0 10px 40px rgba(0,0,0,.15);padding:.5rem;min-width:220px;">
                        @php $navT = \App\Models\Tournament::where('status','!=','cancelled')->latest()->take(4)->get(); @endphp
                        @forelse($navT as $nt)
                        <li>
                            <div class="px-3 pt-1" style="font-size:.72rem;font-weight:700;color:#64748b;text-transform:uppercase;letter-spacing:.4px;">{{ $nt->name }}</div>
                            <div class="d-flex gap-1 px-2 pb-1">
                                <a href="{{ route('tournaments.standings', $nt) }}" class="dropdown-item py-1" style="font-size:.8rem;border-radius:6px;">
                                    <i class="bi bi-bar-chart-fill me-1" style="color:#3b82f6;"></i>Standings
                                </a>
                                <a href="{{ route('tournaments.matches', $nt) }}" class="dropdown-item py-1" style="font-size:.8rem;border-radius:6px;">
                                    <i class="bi bi-calendar-event me-1" style="color:#10b981;"></i>Matches
                                </a>
                            </div>
                        </li>
                        @empty
                        <li><span class="dropdown-item text-muted" style="font-size:.82rem;">No tournaments yet</span></li>
                        @endforelse
                        <li><hr class="dropdown-divider my-1"></li>
                        <li><a href="{{ route('tournaments.index') }}" class="dropdown-item" style="font-size:.82rem;border-radius:6px;"><i class="bi bi-list me-2"></i>All Tournaments</a></li>
                    </ul>
                </li>
                <li class="nav-item dropdown ms-md-2">
                    <a class="nav-link dropdown-toggle d-flex align-items-center gap-2" href="#" data-bs-toggle="dropdown">
                        <span style="width:28px;height:28px;background:var(--gold);color:var(--navy);border-radius:50%;font-size:.72rem;font-weight:800;display:flex;align-items:center;justify-content:center;">{{ strtoupper(substr($u->name,0,1)) }}</span>
                        <span class="d-none d-lg-inline" style="font-size:.85rem;">{{ $u->name }}</span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" style="border:none;border-radius:12px;box-shadow:0 10px 40px rgba(0,0,0,.15);padding:.5rem;min-width:180px;">
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button class="dropdown-item text-danger" style="border-radius:8px;font-size:.85rem;padding:.5rem .75rem;">
                                    <i class="bi bi-box-arrow-right me-2"></i>Sign Out
                                </button>
                            </form>
                        </li>
                    </ul>
                </li>
                @else
                <li class="nav-item"><a class="nav-link" href="{{ route('login') }}"><i class="bi bi-box-arrow-in-right"></i> Login</a></li>
                <li class="nav-item ms-1"><a href="{{ route('register') }}" class="btn-nav-gold"><i class="bi bi-person-plus"></i> Register</a></li>
                @endauth
            </ul>
        </div>
    </div>
</nav>

{{-- Alerts (shown above hero if any) --}}
@if(session('success') || $errors->any())
<div style="position:fixed;top:80px;left:50%;transform:translateX(-50%);z-index:999;width:min(500px,90vw);">
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2">
        <i class="bi bi-check-circle-fill"></i><span>{{ session('success') }}</span>
        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
    </div>
    @endif
    @if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show">
        <ul class="mb-0 ps-3">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif
</div>
@endif

@yield('content')

<footer>
    <div class="container">
        &copy; {{ date('Y') }} &nbsp;·&nbsp; STMS &nbsp;·&nbsp; Sports & Esports
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Navbar becomes solid on scroll
    const nav = document.getElementById('mainNav');
    window.addEventListener('scroll', () => {
        nav.classList.toggle('scrolled', window.scrollY > 40);
    });
</script>
</body>
</html>
