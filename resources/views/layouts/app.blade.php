<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'SportsTMS')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Inter', sans-serif; }

        body { background: #f0f4f8; min-height: 100vh; display: flex; flex-direction: column; }

        /* Navbar */
        .navbar {
            background: linear-gradient(135deg, #1a56db 0%, #1e40af 100%) !important;
            padding: 0.75rem 0;
            box-shadow: 0 4px 20px rgba(26,86,219,0.3);
        }
        .navbar-brand {
            font-size: 1.3rem;
            font-weight: 800;
            letter-spacing: -0.3px;
            color: #fff !important;
        }
        .nav-link {
            color: rgba(255,255,255,.75) !important;
            border-radius: 8px;
            padding: 0.45rem 0.85rem !important;
            font-size: 0.875rem;
            font-weight: 500;
            transition: all .2s;
        }
        .nav-link:hover { background: rgba(255,255,255,.15); color: #fff !important; }
        .nav-link.active { background: rgba(255,255,255,.2); color: #fff !important; font-weight: 600; }
        .dropdown-menu { border: none; box-shadow: 0 10px 40px rgba(0,0,0,.12); border-radius: 12px; padding: 0.5rem; }
        .dropdown-item { border-radius: 8px; font-size: 0.875rem; padding: 0.5rem 0.85rem; }
        .dropdown-item:hover { background: #f0f4f8; }

        /* Main content */
        main { flex: 1; }

        /* Cards */
        .card { border: none; border-radius: 16px; box-shadow: 0 2px 12px rgba(0,0,0,.06); }
        .card-footer { background: transparent; border-top: 1px solid #f0f4f8; border-radius: 0 0 16px 16px !important; }

        /* Stat cards */
        .stat-card { border-radius: 16px; padding: 1.5rem; color: #fff; position: relative; overflow: hidden; }
        .stat-card::after { content: ''; position: absolute; top: -20px; right: -20px; width: 100px; height: 100px; border-radius: 50%; background: rgba(255,255,255,.1); }
        .stat-card .stat-icon { font-size: 2.2rem; opacity: .9; }
        .stat-card .stat-number { font-size: 2.5rem; font-weight: 800; line-height: 1; }
        .stat-card .stat-label { font-size: 0.85rem; opacity: .85; font-weight: 500; }
        .stat-blue   { background: linear-gradient(135deg, #1a56db, #3b82f6); }
        .stat-green  { background: linear-gradient(135deg, #059669, #10b981); }
        .stat-orange { background: linear-gradient(135deg, #d97706, #f59e0b); }

        /* Buttons */
        .btn { border-radius: 10px; font-weight: 600; font-size: 0.875rem; padding: 0.5rem 1.1rem; }
        .btn-primary { background: linear-gradient(135deg, #1a56db, #3b82f6); border: none; box-shadow: 0 4px 12px rgba(26,86,219,.3); }
        .btn-primary:hover { background: linear-gradient(135deg, #1e40af, #1a56db); box-shadow: 0 6px 16px rgba(26,86,219,.4); }
        .btn-success { background: linear-gradient(135deg, #059669, #10b981); border: none; box-shadow: 0 4px 12px rgba(5,150,105,.3); }
        .btn-success:hover { background: linear-gradient(135deg, #047857, #059669); }
        .btn-warning { background: linear-gradient(135deg, #d97706, #f59e0b); border: none; color: #fff; box-shadow: 0 4px 12px rgba(217,119,6,.3); }
        .btn-warning:hover { background: linear-gradient(135deg, #b45309, #d97706); color: #fff; }
        .btn-danger { background: linear-gradient(135deg, #dc2626, #ef4444); border: none; box-shadow: 0 4px 12px rgba(220,38,38,.3); }
        .btn-danger:hover { background: linear-gradient(135deg, #b91c1c, #dc2626); }
        .btn-outline-secondary { border-color: #d1d5db; color: #6b7280; }
        .btn-outline-secondary:hover { background: #f9fafb; color: #374151; border-color: #9ca3af; }
        .btn-lg { padding: 0.75rem 1.75rem; font-size: 1rem; border-radius: 12px; }
        .btn-sm { padding: 0.35rem 0.8rem; font-size: 0.8rem; border-radius: 8px; }

        /* Table */
        .table thead th { font-size: 0.78rem; font-weight: 700; text-transform: uppercase; letter-spacing: .5px; color: #6b7280; background: #f8fafc; border-bottom: 2px solid #e5e7eb; padding: 0.9rem 1rem; }
        .table tbody td { padding: 0.9rem 1rem; vertical-align: middle; border-color: #f3f4f6; font-size: 0.9rem; }
        .table tbody tr:hover { background: #f8fafc; }

        /* Forms */
        .form-control, .form-select {
            border-radius: 10px;
            border: 1.5px solid #e5e7eb;
            padding: 0.6rem 0.9rem;
            font-size: 0.9rem;
            transition: all .2s;
        }
        .form-control:focus, .form-select:focus {
            border-color: #1a56db;
            box-shadow: 0 0 0 3px rgba(26,86,219,.1);
        }
        .form-label { font-size: 0.85rem; font-weight: 600; color: #374151; margin-bottom: 0.4rem; }

        /* Badges */
        .badge { border-radius: 8px; font-weight: 600; font-size: 0.75rem; padding: 0.35em 0.7em; }

        /* Alerts */
        .alert { border: none; border-radius: 12px; font-size: 0.9rem; }
        .alert-success { background: #ecfdf5; color: #065f46; }
        .alert-warning { background: #fffbeb; color: #92400e; }
        .alert-info    { background: #eff6ff; color: #1e40af; }
        .alert-danger  { background: #fef2f2; color: #991b1b; }

        /* Hero section */
        .hero-section {
            background: linear-gradient(135deg, #1a56db 0%, #1e40af 60%, #1e3a8a 100%);
            border-radius: 20px;
            color: #fff;
            padding: 4rem 2rem;
            position: relative;
            overflow: hidden;
        }
        .hero-section::before {
            content: '';
            position: absolute;
            top: -60px; right: -60px;
            width: 250px; height: 250px;
            border-radius: 50%;
            background: rgba(255,255,255,.06);
        }
        .hero-section::after {
            content: '';
            position: absolute;
            bottom: -80px; left: -40px;
            width: 300px; height: 300px;
            border-radius: 50%;
            background: rgba(255,255,255,.04);
        }

        /* Auth card */
        .auth-card { border-radius: 20px; box-shadow: 0 8px 40px rgba(0,0,0,.1); }
        .auth-header { background: linear-gradient(135deg, #1a56db, #3b82f6); border-radius: 20px 20px 0 0; padding: 2rem; text-align: center; color: #fff; }

        /* Footer */
        footer { background: #fff; border-top: 1px solid #e5e7eb; padding: 1.5rem 0; }

        /* Page header */
        .page-header { margin-bottom: 1.75rem; }
        .page-header h2 { font-size: 1.6rem; font-weight: 800; color: #111827; margin-bottom: 0.2rem; }
        .page-header p { color: #6b7280; font-size: 0.9rem; margin: 0; }

        /* Role badge in nav */
        .role-badge-admin { background: rgba(239,68,68,.2); color: #fca5a5; border: 1px solid rgba(239,68,68,.3); }
        .role-badge-user  { background: rgba(255,255,255,.15); color: rgba(255,255,255,.9); border: 1px solid rgba(255,255,255,.2); }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-md sticky-top">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">
            🏆 SportsTMS
        </a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="nav">
            <ul class="navbar-nav ms-auto gap-1 align-items-md-center">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">
                        <i class="bi bi-house-fill me-1"></i>Home
                    </a>
                </li>

                @auth
                    @php $unread = auth()->user()->isAdmin() ? \App\Models\ContactMessage::where('is_read', false)->count() : 0; @endphp
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                            <i class="bi bi-speedometer2 me-1"></i>Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('teams.*') ? 'active' : '' }}" href="{{ route('teams.index') }}">
                            <i class="bi bi-people-fill me-1"></i>Teams
                        </a>
                    </li>
                    @if(auth()->user()->isAdmin())
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.inbox') ? 'active' : '' }} d-flex align-items-center gap-1"
                           href="{{ route('admin.inbox') }}">
                            <i class="bi bi-inbox-fill me-1"></i>Inbox
                            @if($unread > 0)
                                <span style="background:#ef4444;color:#fff;border-radius:20px;font-size:.65rem;font-weight:700;padding:.15rem .45rem;line-height:1.4;">{{ $unread }}</span>
                            @endif
                        </a>
                    </li>
                    @endif
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">
                            <i class="bi bi-info-circle me-1"></i>About
                        </a>
                    </li>
                    <li class="nav-item dropdown ms-1">
                        <a class="nav-link dropdown-toggle d-flex align-items-center gap-2" href="#" role="button" data-bs-toggle="dropdown">
                            <span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-white text-primary fw-bold"
                                  style="width:30px;height:30px;font-size:.8rem;">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </span>
                            <span>{{ auth()->user()->name }}</span>
                            <span class="badge {{ auth()->user()->isAdmin() ? 'role-badge-admin' : 'role-badge-user' }} ms-1" style="font-size:.7rem;">
                                {{ auth()->user()->isAdmin() ? 'Admin' : 'User' }}
                            </span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end mt-2">
                            <li class="px-3 py-2 border-bottom mb-1">
                                <div class="fw-semibold text-dark" style="font-size:.85rem;">{{ auth()->user()->name }}</div>
                                <div class="text-muted" style="font-size:.78rem;">{{ auth()->user()->email }}</div>
                            </li>
                            @if(auth()->user()->isAdmin())
                            <li>
                                <a href="{{ route('admin.inbox') }}" class="dropdown-item fw-semibold d-flex align-items-center gap-2">
                                    <i class="bi bi-inbox-fill text-primary"></i>Inbox
                                    @if($unread > 0)
                                        <span style="background:#ef4444;color:#fff;border-radius:20px;font-size:.65rem;font-weight:700;padding:.15rem .45rem;">{{ $unread }}</span>
                                    @endif
                                </a>
                            </li>
                            @endif
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger fw-semibold">
                                        <i class="bi bi-box-arrow-right me-2"></i>Logout
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </li>
                @else
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">
                            <i class="bi bi-info-circle me-1"></i>About
                        </a>
                    </li>
                    <li class="nav-item ms-1">
                        <a class="nav-link {{ request()->routeIs('login') ? 'active' : '' }}" href="{{ route('login') }}">
                            <i class="bi bi-box-arrow-in-right me-1"></i>Login
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('register') }}"
                           class="btn btn-sm ms-1"
                           style="background:rgba(255,255,255,.2);color:#fff;border:1.5px solid rgba(255,255,255,.4);border-radius:8px;padding:.4rem .9rem;font-weight:600;">
                            <i class="bi bi-person-plus me-1"></i>Register
                        </a>
                    </li>
                @endauth
            </ul>
        </div>
    </div>
</nav>

<main class="container py-4">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2 mb-4">
            <i class="bi bi-check-circle-fill fs-5"></i>
            <span>{{ session('success') }}</span>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @yield('content')
</main>

<footer>
    <div class="container text-center">
        <span class="text-muted small">
            &copy; {{ date('Y') }} <strong>SportsTMS</strong> — Sports &amp; Tournament Management System
        </span>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
