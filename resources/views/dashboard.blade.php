@extends('layouts.app')

@section('title', 'Dashboard — SportsTMS')

@section('content')

{{-- Page Header --}}
<div class="d-flex justify-content-between align-items-start mb-4">
    <div>
        <h2 style="font-size:1.6rem;font-weight:800;color:#111827;margin-bottom:.2rem;">
            Welcome back, {{ auth()->user()->name }}! 👋
        </h2>
        <p class="text-muted mb-0" style="font-size:.9rem;">
            Here's what's happening with your teams today.
        </p>
    </div>
    <span class="badge px-3 py-2 d-flex align-items-center gap-1"
          style="font-size:.8rem;border-radius:10px;
                 background:{{ auth()->user()->isAdmin() ? '#fef2f2' : '#eff6ff' }};
                 color:{{ auth()->user()->isAdmin() ? '#dc2626' : '#1a56db' }};
                 border:1.5px solid {{ auth()->user()->isAdmin() ? '#fecaca' : '#bfdbfe' }};">
        <i class="bi {{ auth()->user()->isAdmin() ? 'bi-shield-fill' : 'bi-person-fill' }}"></i>
        {{ auth()->user()->isAdmin() ? 'Administrator' : 'User' }}
    </span>
</div>

{{-- Stat Cards --}}
<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="stat-card stat-blue">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-label mb-2">Total Teams</div>
                    <div class="stat-number">{{ $totalTeams }}</div>
                </div>
                <div class="stat-icon">🏆</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card stat-green">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-label mb-2">Active Teams</div>
                    <div class="stat-number">{{ $activeTeams }}</div>
                </div>
                <div class="stat-icon">✅</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card stat-orange">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-label mb-2">Inactive Teams</div>
                    <div class="stat-number">{{ $totalTeams - $activeTeams }}</div>
                </div>
                <div class="stat-icon">📋</div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    {{-- Quick Actions --}}
    <div class="col-md-7">
        <div class="card h-100">
            <div class="card-body p-4">
                <h6 class="fw-bold mb-3" style="color:#374151;">
                    <i class="bi bi-lightning-fill text-warning me-2"></i>Quick Actions
                </h6>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('teams.index') }}" class="btn btn-primary">
                        <i class="bi bi-people-fill me-2"></i>View All Teams
                    </a>
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('teams.create') }}" class="btn btn-success">
                            <i class="bi bi-plus-circle-fill me-2"></i>Add New Team
                        </a>
                        <a href="{{ route('admin.inbox') }}" class="btn d-inline-flex align-items-center gap-2"
                           style="background:#eff6ff;color:#1a56db;border:1.5px solid #bfdbfe;">
                            <i class="bi bi-inbox-fill"></i>Inbox
                            @if($unreadMessages > 0)
                                <span style="background:#ef4444;color:#fff;border-radius:20px;font-size:.65rem;font-weight:700;padding:.15rem .5rem;">{{ $unreadMessages }}</span>
                            @endif
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Role Info --}}
    <div class="col-md-5">
        <div class="card h-100"
             style="border-left: 4px solid {{ auth()->user()->isAdmin() ? '#dc2626' : '#1a56db' }};">
            <div class="card-body p-4">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <i class="bi {{ auth()->user()->isAdmin() ? 'bi-shield-lock-fill' : 'bi-eye-fill' }}"
                       style="font-size:1.2rem;color:{{ auth()->user()->isAdmin() ? '#dc2626' : '#1a56db' }};"></i>
                    <h6 class="fw-bold mb-0" style="color:#374151;">
                        {{ auth()->user()->isAdmin() ? 'Admin Privileges' : 'Your Access Level' }}
                    </h6>
                </div>
                @if(auth()->user()->isAdmin())
                    <p class="text-muted mb-3" style="font-size:.85rem;">You have full control over all team records.</p>
                    <div class="d-flex flex-wrap gap-1">
                        @foreach(['Create', 'Read', 'Update', 'Delete'] as $perm)
                            <span class="badge" style="background:#fef2f2;color:#dc2626;border:1px solid #fecaca;">
                                <i class="bi bi-check-circle-fill me-1"></i>{{ $perm }}
                            </span>
                        @endforeach
                    </div>
                @else
                    <p class="text-muted mb-3" style="font-size:.85rem;">You have view-only access to team records.</p>
                    <div class="d-flex flex-wrap gap-1">
                        <span class="badge" style="background:#eff6ff;color:#1a56db;border:1px solid #bfdbfe;">
                            <i class="bi bi-check-circle-fill me-1"></i>Read
                        </span>
                        @foreach(['Create', 'Update', 'Delete'] as $perm)
                            <span class="badge" style="background:#f9fafb;color:#9ca3af;border:1px solid #e5e7eb;">
                                <i class="bi bi-x-circle-fill me-1"></i>{{ $perm }}
                            </span>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

@endsection
