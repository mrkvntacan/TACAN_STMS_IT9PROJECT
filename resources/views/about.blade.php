@extends('layouts.app')

@section('title', 'About — SportsTMS')

@section('content')

<div class="row justify-content-center">
    <div class="col-lg-8">

        {{-- Hero --}}
        <div class="text-center mb-4 py-4">
            <div style="font-size:3rem;margin-bottom:.75rem;">🏆</div>
            <h2 style="font-size:1.8rem;font-weight:800;color:#111827;margin-bottom:.5rem;">About SportsTMS</h2>
            <p class="text-muted" style="font-size:1rem;max-width:480px;margin:0 auto;">
                A simple, efficient Sports & Tournament Management System built with Laravel.
            </p>
        </div>

        {{-- What is it --}}
        <div class="card mb-4">
            <div class="card-body p-4">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <div class="d-inline-flex align-items-center justify-content-center rounded-3"
                         style="width:40px;height:40px;background:#eff6ff;">
                        <i class="bi bi-info-circle-fill" style="color:#1a56db;font-size:1.1rem;"></i>
                    </div>
                    <h5 class="fw-bold mb-0" style="color:#111827;">What is SportsTMS?</h5>
                </div>
                <p class="text-muted mb-0" style="font-size:.9rem;line-height:1.7;">
                    SportsTMS allows administrators to register teams, assign coaches, track player counts,
                    and manage team statuses for tournament scheduling — all secured with role-based access control.
                </p>
            </div>
        </div>

        {{-- Features --}}
        <div class="card mb-4">
            <div class="card-body p-4">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <div class="d-inline-flex align-items-center justify-content-center rounded-3"
                         style="width:40px;height:40px;background:#ecfdf5;">
                        <i class="bi bi-stars" style="color:#059669;font-size:1.1rem;"></i>
                    </div>
                    <h5 class="fw-bold mb-0" style="color:#111827;">Features</h5>
                </div>
                <div class="row g-2">
                    @foreach([
                        ['bi-people-fill',      '#1a56db', 'Team Registration & Management'],
                        ['bi-person-badge-fill', '#059669', 'Head Coach Assignment'],
                        ['bi-123',              '#d97706', 'Player Count Tracking'],
                        ['bi-toggle-on',        '#7c3aed', 'Active / Inactive Status'],
                        ['bi-shield-lock-fill', '#dc2626', 'Role-Based Access Control'],
                        ['bi-pencil-square',    '#0891b2', 'Full CRUD Operations'],
                    ] as [$icon, $color, $label])
                    <div class="col-md-6">
                        <div class="d-flex align-items-center gap-2 p-2 rounded-3" style="background:#f9fafb;">
                            <i class="bi {{ $icon }}" style="color:{{ $color }};font-size:1rem;"></i>
                            <span style="font-size:.875rem;color:#374151;font-weight:500;">{{ $label }}</span>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Tech Stack --}}
        <div class="card">
            <div class="card-body p-4">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <div class="d-inline-flex align-items-center justify-content-center rounded-3"
                         style="width:40px;height:40px;background:#fef2f2;">
                        <i class="bi bi-stack" style="color:#dc2626;font-size:1.1rem;"></i>
                    </div>
                    <h5 class="fw-bold mb-0" style="color:#111827;">Built With</h5>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    @foreach([
                        ['Laravel 12',    '#dc2626', '#fef2f2'],
                        ['Bootstrap 5',   '#1a56db', '#eff6ff'],
                        ['PHP 8.2',       '#7c3aed', '#f5f3ff'],
                        ['SQLite',        '#059669', '#ecfdf5'],
                        ['Bootstrap Icons', '#0891b2', '#ecfeff'],
                        ['Vite',          '#d97706', '#fffbeb'],
                    ] as [$tech, $color, $bg])
                    <span class="badge px-3 py-2"
                          style="background:{{ $bg }};color:{{ $color }};border:1.5px solid {{ $color }}30;font-size:.8rem;border-radius:8px;">
                        {{ $tech }}
                    </span>
                    @endforeach
                </div>
            </div>
        </div>

    </div>
</div>

@endsection
