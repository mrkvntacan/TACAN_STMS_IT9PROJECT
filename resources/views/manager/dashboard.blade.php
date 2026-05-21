@extends("layouts.app")

@section("title", "Manager Dashboard - STMS")

@section("content")
<div class="row g-4">
    <!-- Header -->
    <div class="col-12">
        <h1 class="page-title">Manager Dashboard</h1>
        <p class="text-muted mb-0">Welcome back, {{ auth()->user()->name }}</p>
    </div>

    <!-- Team Card -->
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-shield-fill text-purple" style="color:var(--cp);"></i>
                    <strong>My Team</strong>
                </div>
                <span class="badge badge-{{ $team->status }}">{{ ucfirst($team->status) }}</span>
            </div>
            <div class="card-body">
                <div class="row g-4">
                    <div class="col-md-6">
                        <h3 class="h4 mb-1">{{ $team->name }}</h3>
                        <p class="text-muted mb-2">{{ $team->sport->name ?? 'No Sport' }}</p>
                        <div class="d-flex gap-3 text-sm">
                            <span><i class="bi bi-person-badge me-1"></i> Coach: {{ $team->coach ?? 'Not set' }}</span>
                            <span><i class="bi bi-people me-1"></i> Players: {{ $team->players->count() }}</span>
                        </div>
                        @if($team->description)
                        <p class="mt-2 mb-0 text-muted">{{ Str::limit($team->description, 150) }}</p>
                        @endif
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex flex-column gap-2">
                            <a href="{{ route('manager.team.edit') }}" class="btn btn-outline-primary btn-sm">
                                <i class="bi bi-pencil-square me-1"></i> Edit Team Info
                            </a>
                            <a href="{{ route('teams.players', $team) }}" class="btn btn-outline-primary btn-sm">
                                <i class="bi bi-people me-1"></i> Manage Players ({{ $team->players->count() }})
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats Row -->
    <div class="col-md-4">
        <div class="card text-center h-100">
            <div class="card-body">
                <div class="display-5 fw-bold" style="color:var(--cp);">{{ $team->tournaments->count() }}</div>
                <div class="text-muted">Tournaments Registered</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-center h-100">
            <div class="card-body">
                <div class="display-5 fw-bold" style="color:var(--ok);">{{ $upcomingMatches->count() }}</div>
                <div class="text-muted">Upcoming Matches</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-center h-100">
            <div class="card-body">
                <div class="display-5 fw-bold" style="color:var(--cta);">{{ $team->players->count() }}</div>
                <div class="text-muted">Team Players</div>
            </div>
        </div>
    </div>

    <!-- Upcoming Matches -->
    <div class="col-md-8">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <strong><i class="bi bi-calendar-event me-2"></i>Upcoming Matches</strong>
                @if($upcomingMatches->isNotEmpty())
                <a href="{{ route('tournaments.matches', $upcomingMatches->first()->tournament) }}" class="btn btn-sm btn-outline-primary">View All</a>
                @endif
            </div>
            <div class="card-body">
                @forelse($upcomingMatches as $match)
                <div class="match-card mb-2 {{ $match->status === 'ongoing' ? 'ongoing' : '' }}">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="small text-muted mb-1">{{ $match->tournament->name }} • Round {{ $match->round }}</div>
                            <div class="d-flex align-items-center gap-2">
                                <span class="fw-semibold {{ $match->team_a_id === $team->id ? 'text-primary' : '' }}">{{ $match->teamA->name ?? 'TBD' }}</span>
                                <span class="text-muted">vs</span>
                                <span class="fw-semibold {{ $match->team_b_id === $team->id ? 'text-primary' : '' }}">{{ $match->teamB->name ?? 'TBD' }}</span>
                            </div>
                            @if($match->scheduled_at)
                            <div class="small text-muted mt-1">
                                <i class="bi bi-clock me-1"></i>{{ $match->scheduled_at->format('M d, Y g:i A') }}
                                @if($match->venue)
                                <span class="ms-2"><i class="bi bi-geo-alt me-1"></i>{{ $match->venue->name }}</span>
                                @endif
                            </div>
                            @endif
                        </div>
                        <span class="badge badge-{{ $match->status }}">{{ ucfirst($match->status) }}</span>
                    </div>
                </div>
                @empty
                <div class="empty-state py-4">
                    <i class="bi bi-calendar-x"></i>
                    <p>No upcoming matches scheduled</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Available Tournaments -->
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-header">
                <strong><i class="bi bi-trophy me-2"></i>Available Tournaments</strong>
            </div>
            <div class="card-body">
                @forelse($availableTournaments as $tournament)
                <div class="border-bottom pb-2 mb-2">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="fw-semibold small">{{ $tournament->name }}</div>
                            <div class="text-muted" style="font-size:.75rem;">
                                {{ $tournament->start_date->format('M d') }} - {{ $tournament->end_date->format('M d, Y') }}
                            </div>
                            <div class="mt-1">
                                <span class="badge badge-{{ $tournament->sport->type ?? 'sports' }}">{{ $tournament->sport->name ?? 'Unknown' }}</span>
                            </div>
                        </div>
                        <form action="{{ route('manager.tournaments.register', $tournament) }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-success">
                                <i class="bi bi-plus-lg"></i>
                            </button>
                        </form>
                    </div>
                </div>
                @empty
                <div class="empty-state py-3">
                    <i class="bi bi-inbox"></i>
                    <p class="small">No available tournaments in your category</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- My Tournaments -->
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <strong><i class="bi bi-trophy-fill me-2"></i>My Tournaments</strong>
                <a href="{{ route('tournaments.index') }}" class="btn btn-sm btn-outline-primary">Browse All</a>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    @forelse($team->tournaments as $tournament)
                    <div class="col-md-6 col-lg-4">
                        <a href="{{ route('tournaments.show', $tournament) }}" class="text-decoration-none">
                            <div class="tournament-card h-100">
                                <div class="card-accent accent-{{ $tournament->status }}"></div>
                                <div class="p-3">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <span class="badge badge-{{ $tournament->sport->type ?? 'sports' }}">{{ $tournament->sport->name ?? 'Unknown' }}</span>
                                        @php
                                            $status = $tournament->pivot->status ?? 'approved';
                                        @endphp
                                        <span class="badge badge-{{ $status }}">{{ ucfirst($status) }}</span>
                                    </div>
                                    <h5 class="mb-1" style="font-size:1rem;">{{ $tournament->name }}</h5>
                                    <div class="text-muted small">
                                        {{ $tournament->start_date->format('M d') }} - {{ $tournament->end_date->format('M d, Y') }}
                                    </div>
                                    <div class="mt-2 d-flex gap-2">
                                        <a href="{{ route('tournaments.standings', $tournament) }}" class="btn btn-sm btn-outline-primary">Standings</a>
                                        <a href="{{ route('tournaments.matches', $tournament) }}" class="btn btn-sm btn-outline-secondary">Matches</a>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    @empty
                    <div class="col-12">
                        <div class="empty-state py-4">
                            <i class="bi bi-trophy"></i>
                            <p>Not registered in any tournaments yet</p>
                            <a href="{{ route('tournaments.index') }}" class="btn btn-primary btn-sm mt-2">Browse Tournaments</a>
                        </div>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
