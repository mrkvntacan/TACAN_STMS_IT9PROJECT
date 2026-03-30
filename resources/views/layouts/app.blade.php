<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'SportsTMS')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body          { background: #f8f9fa; }
        .nav-link     { color: rgba(255,255,255,.8) !important; border-radius: 5px; }
        .nav-link:hover,
        .nav-link.active { background: rgba(255,255,255,.2); color: #fff !important; font-weight: 600; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-md navbar-dark bg-primary sticky-top shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('home') }}">🏆 SportsTMS</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="nav">
            <ul class="navbar-nav ms-auto gap-1">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}"
                       href="{{ route('home') }}"><i class="bi bi-house"></i> Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('teams.index') ? 'active' : '' }}"
                       href="{{ route('teams.index') }}"><i class="bi bi-list-ul"></i> View Teams</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('teams.create') ? 'active' : '' }}"
                       href="{{ route('teams.create') }}"><i class="bi bi-plus-circle"></i> Add Team</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}"
                       href="{{ route('about') }}"><i class="bi bi-info-circle"></i> About</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<main class="container py-4">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @yield('content')
</main>

<footer class="text-center text-muted small py-4 border-top bg-white mt-4">
    &copy; {{ date('Y') }} Sports &amp; Tournament Management System
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
