@extends('layouts.app')

@section('title', 'Home — SportsTMS')

@section('content')

<div class="text-center py-5">
    <div class="display-1">🏆</div>
    <h1 class="fw-bold mt-3">Sports & Tournament Management</h1>
    <p class="text-muted fs-5 mb-4">Manage teams, coaches, and tournaments in one place.</p>
    <a href="{{ route('teams.index') }}" class="btn btn-primary btn-lg me-2">
        <i class="bi bi-list-ul"></i> View Teams
    </a>
    <a href="{{ route('teams.create') }}" class="btn btn-success btn-lg">
        <i class="bi bi-plus-circle"></i> Add Team
    </a>
</div>

<div class="row g-4 mt-2">
    @foreach([
        ['⚽', 'Team Registration',  'Register teams with coach and player details.'],
        ['🥇', 'Tournament Ready',   'Track active and inactive teams for scheduling.'],
        ['👥', 'Player Management',  'Record player counts across multiple sports.'],
    ] as [$icon, $title, $desc])
    <div class="col-md-4">
        <div class="card h-100 shadow-sm text-center p-4">
            <div class="fs-1">{{ $icon }}</div>
            <h5 class="fw-bold mt-3">{{ $title }}</h5>
            <p class="text-muted mb-0">{{ $desc }}</p>
        </div>
    </div>
    @endforeach
</div>

@endsection
