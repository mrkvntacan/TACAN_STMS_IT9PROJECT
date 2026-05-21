@extends('layouts.app')
@section('title','Dashboard — STMS')
@section('content')

@php $user = auth()->user(); @endphp

<div class="d-flex justify-content-between align-items-start mb-4 flex-wrap gap-2">
    <div>
        <p class="section-label mb-1">Dashboard</p>
        <h1 class="page-title">Welcome back, {{ explode(' ', $user->name)[0] }}! 👋</h1>
    </div>
    <span class="badge badge-{{ $user->role }}" style="font-size:.8rem;padding:.4em .8em;">
        {{ ucfirst(str_replace('_',' ', $user->role)) }}
    </span>
</div>

{{-- ══ ADMIN ══ --}}
@if($user->isAdmin())

<div class="row g-3 mb-4">
    @foreach([
        ['Tournaments',$stats['tournaments'],'🏆','stat-gold',  route('tournaments.index')],
        ['Teams',      $stats['teams'],      '👥','stat-green', route('teams.index')],
        ['Matches',    $stats['matches'],    '⚽','stat-blue',  route('tournaments.index')],
        ['Users',      $stats['users'],      '👤','stat-navy',  route('users.index')],
    ] as [$lbl,$cnt,$icon,$cls,$link])
    <div class="col-6 col-md-3">
        <a href="{{ $link }}" class="text-decoration-none">
            <div class="stat-card {{ $cls }}">
                <div class="stat-icon">{{ $icon }}</div>
                <div class="stat-num mt-1">{{ $cnt }}</div>
                <div class="stat-lbl">{{ $lbl }}</div>
            </div>
        </a>
    </div>
    @endforeach
</div>

<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-header"><h6 class="fw-bold mb-0">Quick Actions</h6></div>
            <div class="card-body d-flex flex-column gap-2">
                <a href="{{ route('tournaments.create') }}" class="quick-action">
                    <span class="qa-icon" style="background:#fef3c7;">🏆</span><span>New Tournament</span>
                    <i class="bi bi-chevron-right ms-auto text-muted" style="font-size:.75rem;"></i>
                </a>
                <a href="{{ route('teams.create') }}" class="quick-action">
                    <span class="qa-icon" style="background:#d1fae5;">👥</span><span>Add Team</span>
                    <i class="bi bi-chevron-right ms-auto text-muted" style="font-size:.75rem;"></i>
                </a>
                <a href="{{ route('sports.create') }}" class="quick-action">
                    <span class="qa-icon" style="background:#dbeafe;">🎮</span><span>Add Sport</span>
                    <i class="bi bi-chevron-right ms-auto text-muted" style="font-size:.75rem;"></i>
                </a>
                <a href="{{ route('venues.index') }}" class="quick-action">
                    <span class="qa-icon" style="background:#ede9fe;">📍</span><span>Manage Venues</span>
                    <i class="bi bi-chevron-right ms-auto text-muted" style="font-size:.75rem;"></i>
                </a>
                <a href="{{ route('users.index') }}" class="quick-action">
                    <span class="qa-icon" style="background:#fee2e2;">🔐</span><span>Manage Users</span>
                    <i class="bi bi-chevron-right ms-auto text-muted" style="font-size:.75rem;"></i>
                </a>
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-0">Recent Tournaments</h6>
                <a href="{{ route('tournaments.index') }}" class="btn btn-sm btn-outline-secondary">View all</a>
            </div>
            <div class="card-body p-0">
                @forelse($recent_tournaments as $t)
                <div class="d-flex justify-content-between align-items-center px-4 py-3" style="border-bottom:1px solid #f1f5f9;">
                    <div>
                        <a href="{{ route('tournaments.show', $t) }}" class="fw-semibold text-decoration-none" style="color:var(--navy);">{{ $t->name }}</a>
                        <div style="font-size:.78rem;color:var(--slate);">{{ $t->sport->name }} · {{ ucfirst(str_replace('_',' ',$t->format)) }}</div>
                    </div>
                    <div class="d-flex gap-1 align-items-center">
                        <span class="badge badge-{{ $t->status }}">{{ ucfirst($t->status) }}</span>
                        <a href="{{ route('tournaments.standings', $t) }}" class="btn btn-sm btn-outline-secondary btn-icon" title="Standings"><i class="bi bi-bar-chart-fill"></i></a>
                        <a href="{{ route('tournaments.matches', $t) }}"   class="btn btn-sm btn-outline-secondary btn-icon" title="Matches"><i class="bi bi-calendar-event"></i></a>
                    </div>
                </div>
                @empty
                <div class="empty-state"><i class="bi bi-trophy"></i><p>No tournaments yet. <a href="{{ route('tournaments.create') }}">Create one</a>.</p></div>
                @endforelse
            </div>
        </div>
    </div>
</div>

{{-- Pending registrations --}}
@php
    $pendingRegs = collect();
    foreach($recent_tournaments as $t) {
        foreach($t->teams()->wherePivot('status','pending')->get() as $team) {
            $pendingRegs->push(['tournament'=>$t,'team'=>$team]);
        }
    }
@endphp
@if($pendingRegs->count())
<div class="card">
    <div class="card-header d-flex align-items-center gap-2">
        <span style="width:8px;height:8px;background:var(--gold);border-radius:50%;display:inline-block;"></span>
        <h6 class="fw-bold mb-0">Pending Team Registrations
            <span class="badge ms-1" style="background:var(--gold3);color:#92400e;">{{ $pendingRegs->count() }}</span>
        </h6>
    </div>
    <div class="card-body p-0">
        @foreach($pendingRegs as $reg)
        <div class="d-flex justify-content-between align-items-center px-4 py-3" style="border-bottom:1px solid #f1f5f9;">
            <div>
                <span class="fw-semibold" style="color:var(--navy);">{{ $reg['team']->name }}</span>
                <div style="font-size:.78rem;color:var(--slate);">wants to join: <a href="{{ route('tournaments.show', $reg['tournament']) }}" class="text-decoration-none fw-semibold" style="color:var(--navy);">{{ $reg['tournament']->name }}</a></div>
            </div>
            <div class="d-flex gap-2">
                <form method="POST" action="{{ route('tournaments.teams.status', [$reg['tournament'], $reg['team']]) }}">
                    @csrf @method('PATCH')
                    <input type="hidden" name="status" value="approved">
                    <button class="btn btn-sm btn-success"><i class="bi bi-check-lg"></i> Approve</button>
                </form>
                <form method="POST" action="{{ route('tournaments.teams.status', [$reg['tournament'], $reg['team']]) }}">
                    @csrf @method('PATCH')
                    <input type="hidden" name="status" value="rejected">
                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-x-lg"></i> Reject</button>
                </form>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endif

{{-- ══ TEAM MANAGER ══ --}}
@elseif($user->isTeamManager())

<div class="row g-3 mb-4">
    <div class="col-6 col-md-3"><div class="stat-card stat-green"><div class="stat-icon">👥</div><div class="stat-num mt-1">{{ $my_teams->count() }}</div><div class="stat-lbl">My Teams</div></div></div>
    <div class="col-6 col-md-3"><div class="stat-card stat-blue"><div class="stat-icon">🏃</div><div class="stat-num mt-1">{{ $my_teams->sum(fn($t) => $t->players->count()) }}</div><div class="stat-lbl">Total Players</div></div></div>
    <div class="col-6 col-md-3"><div class="stat-card stat-gold"><div class="stat-icon">🏆</div><div class="stat-num mt-1">{{ $stats['tournaments'] }}</div><div class="stat-lbl">Tournaments</div></div></div>
    <div class="col-6 col-md-3"><div class="stat-card stat-navy"><div class="stat-icon">📋</div><div class="stat-num mt-1">{{ $my_teams->sum(fn($t) => $t->tournaments->count()) }}</div><div class="stat-lbl">Enrollments</div></div></div>
</div>

@if($my_teams->isEmpty())
<div class="alert alert-info d-flex align-items-center gap-2">
    <i class="bi bi-info-circle-fill flex-shrink-0"></i>
    <span>You don't manage any teams yet. Ask an admin to assign you as a team manager.</span>
</div>
@endif

@foreach($my_teams as $team)
<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center gap-3">
            <div style="width:40px;height:40px;background:var(--navy);border-radius:10px;display:flex;align-items:center;justify-content:center;color:#fff;font-weight:800;font-size:.8rem;flex-shrink:0;">{{ strtoupper(substr($team->name,0,2)) }}</div>
            <div>
                <div class="fw-bold" style="color:var(--navy);">{{ $team->name }}</div>
                <div style="font-size:.78rem;color:var(--slate);">{{ $team->sport->name }} · {{ $team->players->count() }} players</div>
            </div>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('teams.show', $team) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-eye"></i> View</a>
            <a href="{{ route('teams.players.create', $team) }}" class="btn btn-sm btn-primary"><i class="bi bi-plus-lg"></i> Add Player</a>
        </div>
    </div>
    <div class="card-body">
        <div class="row g-4">
            <div class="col-md-6">
                <p class="section-label">Roster</p>
                @if($team->players->count())
                <table class="table table-sm mb-0">
                    <thead><tr><th>Name</th><th>Position</th><th>Status</th></tr></thead>
                    <tbody>
                        @foreach($team->players->take(5) as $p)
                        <tr>
                            <td class="fw-semibold">{{ $p->name }}</td>
                            <td style="color:var(--slate);font-size:.82rem;">{{ $p->position ?? '—' }}</td>
                            <td><span class="badge badge-{{ $p->status }}">{{ ucfirst($p->status) }}</span></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                @if($team->players->count() > 5)<a href="{{ route('teams.show', $team) }}" style="font-size:.78rem;color:var(--slate);">+{{ $team->players->count()-5 }} more</a>@endif
                @else<p style="font-size:.875rem;color:var(--slate);">No players yet.</p>@endif
            </div>
            <div class="col-md-6">
                <p class="section-label">Tournament Enrollments</p>
                @if($team->tournaments->count())
                    @foreach($team->tournaments as $t)
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <a href="{{ route('tournaments.show', $t) }}" class="text-decoration-none fw-semibold" style="font-size:.875rem;color:var(--navy);">{{ $t->name }}</a>
                        <span class="badge badge-{{ $t->pivot->status }}">{{ ucfirst($t->pivot->status) }}</span>
                    </div>
                    @endforeach
                @else<p style="font-size:.875rem;color:var(--slate);" class="mb-2">Not enrolled in any tournament.</p>@endif
                <a href="{{ route('tournaments.index') }}" class="btn btn-sm btn-outline-secondary w-100 mt-1"><i class="bi bi-trophy me-1"></i> Browse Tournaments</a>
            </div>
        </div>
    </div>
</div>
@endforeach

{{-- ══ SPECTATOR ══ --}}
@else

<div class="alert alert-secondary d-flex align-items-center gap-2 mb-4">
    <i class="bi bi-eye-fill flex-shrink-0"></i>
    <span>You have <strong>view-only</strong> access. Browse tournaments, teams, and standings below.</span>
</div>

<div class="row g-3 mb-4">
    @foreach([
        ['Tournaments',$stats['tournaments'],'🏆','stat-gold',  route('tournaments.index')],
        ['Teams',      $stats['teams'],      '👥','stat-green', route('teams.index')],
        ['Matches',    $stats['matches'],    '⚽','stat-blue',  route('tournaments.index')],
        ['Sports',     \App\Models\Sport::count(),'🎮','stat-navy',route('sports.index')],
    ] as [$lbl,$cnt,$icon,$cls,$link])
    <div class="col-6 col-md-3">
        <a href="{{ $link }}" class="text-decoration-none">
            <div class="stat-card {{ $cls }}"><div class="stat-icon">{{ $icon }}</div><div class="stat-num mt-1">{{ $cnt }}</div><div class="stat-lbl">{{ $lbl }}</div></div>
        </a>
    </div>
    @endforeach
</div>

@php
    $activeTournaments = \App\Models\Tournament::with(['sport','matches.teamA','matches.teamB','matches.winner','teams'])
        ->whereIn('status',['ongoing','upcoming'])->latest()->take(4)->get();
@endphp

@if($activeTournaments->count())
<h5 class="fw-bold mb-3" style="color:var(--navy);"><i class="bi bi-play-circle-fill me-2" style="color:var(--green);"></i>Active & Upcoming Tournaments</h5>
@foreach($activeTournaments as $t)
<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div class="d-flex align-items-center gap-3">
            <div style="width:38px;height:38px;background:{{ $t->status==='ongoing' ? 'var(--green)' : 'var(--blue)' }};border-radius:9px;display:flex;align-items:center;justify-content:center;font-size:1rem;flex-shrink:0;">{{ $t->status==='ongoing' ? '⚡' : '📅' }}</div>
            <div>
                <a href="{{ route('tournaments.show', $t) }}" class="fw-bold text-decoration-none" style="color:var(--navy);font-size:.95rem;">{{ $t->name }}</a>
                <div style="font-size:.75rem;color:var(--slate);"><span class="badge badge-{{ $t->sport->type }} me-1">{{ $t->sport->name }}</span>{{ $t->start_date->format('M d') }}–{{ $t->end_date->format('M d, Y') }}</div>
            </div>
        </div>
        <div class="d-flex gap-2">
            <span class="badge badge-{{ $t->status }}">{{ ucfirst($t->status) }}</span>
            <a href="{{ route('tournaments.standings', $t) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-bar-chart-fill me-1"></i>Standings</a>
            <a href="{{ route('tournaments.matches', $t) }}"   class="btn btn-sm btn-outline-secondary"><i class="bi bi-calendar-event me-1"></i>Matches</a>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="row g-0">
            <div class="col-md-5" style="border-right:1px solid #f1f5f9;">
                <div class="px-4 py-3">
                    <div class="section-label mb-2"><i class="bi bi-people-fill me-1"></i>Teams ({{ $t->teams->count() }}/{{ $t->max_teams }})</div>
                    @if($t->teams->count())
                    <table class="table table-sm mb-0" style="font-size:.82rem;">
                        <thead><tr><th>Team</th><th class="text-center">Status</th></tr></thead>
                        <tbody>
                            @foreach($t->teams->take(5) as $team)
                            <tr>
                                <td><a href="{{ route('teams.show', $team) }}" class="text-decoration-none fw-semibold" style="color:var(--navy);">{{ $team->name }}</a></td>
                                <td class="text-center"><span class="badge badge-{{ $team->pivot->status }}">{{ ucfirst($team->pivot->status) }}</span></td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    @else<p style="font-size:.82rem;color:var(--slate);" class="mb-0">No teams yet.</p>@endif
                </div>
            </div>
            <div class="col-md-7">
                <div class="px-4 py-3">
                    <div class="section-label mb-2"><i class="bi bi-calendar-event me-1"></i>Recent Matches</div>
                    @php $recentMatches = $t->matches->sortByDesc('scheduled_at')->take(4); @endphp
                    @if($recentMatches->count())
                    @foreach($recentMatches as $m)
                    <div class="d-flex align-items-center justify-content-between mb-2 p-2 rounded" style="background:{{ $m->status==='ongoing' ? '#f0fdf4' : '#f8fafc' }};border:1px solid {{ $m->status==='ongoing' ? '#a7f3d0' : '#f1f5f9' }};">
                        <div style="font-size:.82rem;flex:1;min-width:0;">
                            <div class="d-flex align-items-center gap-1">
                                <span class="fw-semibold text-truncate" style="color:var(--navy);max-width:90px;">{{ $m->teamA->name }}</span>
                                @if(in_array($m->status, ['completed', 'ongoing']))<span class="fw-bold mx-1" style="color:var(--navy);white-space:nowrap;">{{ $m->score_a ?? 0 }}–{{ $m->score_b ?? 0 }}</span>
                                @else<span class="text-muted mx-1">vs</span>@endif
                                <span class="fw-semibold text-truncate" style="color:var(--navy);max-width:90px;">{{ $m->teamB->name }}</span>
                            </div>
                            @if($m->status==='completed' && $m->winner)<div style="font-size:.7rem;color:var(--green);"><i class="bi bi-trophy-fill me-1"></i>{{ $m->winner->name }}</div>@endif
                            @if($m->status==='ongoing')<div style="font-size:.7rem;color:var(--info);"><i class="bi bi-broadcast me-1"></i>Live</div>@endif
                            @if($m->scheduled_at)<div style="font-size:.7rem;color:var(--slate);"><i class="bi bi-clock me-1"></i>{{ $m->scheduled_at->format('M d, h:i A') }}</div>@endif
                        </div>
                        <span class="badge badge-{{ $m->status }} ms-2 flex-shrink-0">{{ ucfirst($m->status) }}</span>
                    </div>
                    @endforeach
                    @else<p style="font-size:.82rem;color:var(--slate);" class="mb-0">No matches scheduled yet.</p>@endif
                </div>
            </div>
        </div>
    </div>
</div>
@endforeach
@endif

<div class="card mt-2">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h6 class="fw-bold mb-0"><i class="bi bi-people-fill me-2" style="color:var(--green);"></i>Registered Teams</h6>
        <a href="{{ route('teams.index') }}" class="btn btn-sm btn-outline-secondary">View all</a>
    </div>
    <div class="table-responsive">
        <table class="table mb-0">
            <thead><tr><th>Team</th><th>Sport</th><th>Coach</th><th>Players</th><th>Status</th></tr></thead>
            <tbody>
                @forelse($recent_teams as $t)
                <tr>
                    <td><div class="d-flex align-items-center gap-2"><div style="width:28px;height:28px;background:var(--navy);border-radius:6px;display:flex;align-items:center;justify-content:center;color:#fff;font-weight:800;font-size:.65rem;flex-shrink:0;">{{ strtoupper(substr($t->name,0,2)) }}</div><a href="{{ route('teams.show', $t) }}" class="fw-semibold text-decoration-none" style="color:var(--navy);">{{ $t->name }}</a></div></td>
                    <td><span class="badge badge-{{ $t->sport->type }}">{{ $t->sport->name }}</span></td>
                    <td style="color:var(--slate);font-size:.875rem;">{{ $t->coach ?? '—' }}</td>
                    <td style="color:var(--slate);font-size:.875rem;">{{ $t->players->count() }}</td>
                    <td><span class="badge badge-{{ $t->status }}">{{ ucfirst($t->status) }}</span></td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center text-muted py-3">No teams yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endif
@endsection
