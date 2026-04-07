@extends('layouts.app')

@section('title', 'Home — SportsTMS')

@section('content')

{{-- Hero --}}
<div class="hero-section text-center mb-5">
    <div style="font-size:3.5rem;line-height:1;margin-bottom:1rem;">🏆</div>
    <h1 class="fw-800 mb-3" style="font-size:2.4rem;font-weight:800;letter-spacing:-0.5px;">
        Sports & Tournament<br>Management System
    </h1>
    <p style="opacity:.85;font-size:1.05rem;max-width:480px;margin:0 auto 2rem;">
        Manage teams, coaches, and tournaments all in one place — fast, simple, and organized.
    </p>

    @auth
        <a href="{{ route('dashboard') }}" class="btn btn-lg me-2"
           style="background:#fff;color:#1a56db;font-weight:700;box-shadow:0 4px 20px rgba(0,0,0,.15);">
            <i class="bi bi-speedometer2 me-2"></i>Go to Dashboard
        </a>
        <a href="{{ route('teams.index') }}" class="btn btn-lg"
           style="background:rgba(255,255,255,.15);color:#fff;border:2px solid rgba(255,255,255,.4);font-weight:600;">
            <i class="bi bi-people-fill me-2"></i>View Teams
        </a>
    @else
        <a href="{{ route('login') }}" class="btn btn-lg me-2"
           style="background:#fff;color:#1a56db;font-weight:700;box-shadow:0 4px 20px rgba(0,0,0,.15);">
            <i class="bi bi-box-arrow-in-right me-2"></i>Login
        </a>
        <a href="{{ route('register') }}" class="btn btn-lg"
           style="background:rgba(255,255,255,.15);color:#fff;border:2px solid rgba(255,255,255,.4);font-weight:600;">
            <i class="bi bi-person-plus me-2"></i>Register
        </a>
    @endauth
</div>

{{-- Feature Cards --}}
<div class="row g-4">
    @foreach([
        ['bi-shield-check',    '#1a56db', 'Team Registration',  'Register teams with coach info, player counts, and sport type.'],
        ['bi-trophy-fill',     '#059669', 'Tournament Ready',   'Track active and inactive teams for easy tournament scheduling.'],
        ['bi-people-fill',     '#d97706', 'Player Management',  'Record and monitor player counts across multiple sports.'],
        ['bi-lock-fill',       '#7c3aed', 'Secure Access',      'Role-based access control keeps your data safe and organized.'],
        ['bi-bar-chart-fill',  '#0891b2', 'Live Stats',         'Dashboard overview with real-time team and status statistics.'],
        ['bi-pencil-square',   '#db2777', 'Full CRUD',          'Admins can create, update, and delete team records anytime.'],
    ] as [$icon, $color, $title, $desc])
    <div class="col-md-4">
        <div class="card h-100 p-4" style="transition:.2s;" onmouseover="this.style.transform='translateY(-4px)'" onmouseout="this.style.transform='translateY(0)'">
            <div class="d-inline-flex align-items-center justify-content-center rounded-3 mb-3"
                 style="width:52px;height:52px;background:{{ $color }}18;">
                <i class="bi {{ $icon }}" style="font-size:1.4rem;color:{{ $color }};"></i>
            </div>
            <h6 class="fw-700 mb-2" style="font-weight:700;color:#111827;">{{ $title }}</h6>
            <p class="text-muted mb-0" style="font-size:.875rem;line-height:1.6;">{{ $desc }}</p>
        </div>
    </div>
    @endforeach
</div>

@endsection
