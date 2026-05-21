@extends('layouts.app')
@section('title', $tournament->name)
@section('content')

@php $user = auth()->user(); @endphp

<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('tournaments.index') }}">Tournaments</a></li>
        <li class="breadcrumb-item active">{{ $tournament->name }}</li>
    </ol>
</nav>

<div class="d-flex align-items-start gap-3 mb-4 flex-wrap">
    <a href="{{ route('tournaments.index') }}" class="btn btn-outline-secondary btn-sm btn-icon mt-1"><i class="bi bi-arrow-left"></i></a>
    <div class="flex-grow-1">
        <h1 class="page-title">{{ $tournament->name }}</h1>
        <div class="d-flex gap-2 flex-wrap mt-1">
            <span class="badge badge-{{ $tournament->status }}">{{ ucfirst($tournament->status) }}</span>
            <span class="badge badge-{{ $tournament->sport->type }}">{{ $tournament->sport->name }}</span>
            <span class="badge" style="background:#f1f5f9;color:var(--slate);">{{ ucfirst(str_replace('_',' ',$tournament->format)) }}</span>
        </div>
    </div>
    <div class="d-flex gap-2 flex-wrap">
        <a href="{{ route('tournaments.standings', $tournament) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-bar-chart-fill"></i> Standings</a>
        <a href="{{ route('tournaments.matches', $tournament) }}"   class="btn btn-sm btn-outline-secondary"><i class="bi bi-calendar-event"></i> Matches</a>
        @if($user->isAdmin())
        <a href="{{ route('tournaments.edit', $tournament) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i> Edit</a>
        <form method="POST" action="{{ route('tournaments.destroy', $tournament) }}" onsubmit="return confirm('Delete this tournament?')">
            @csrf @method('DELETE')
            <button class="btn btn-sm btn-outline-danger btn-icon"><i class="bi bi-trash"></i></button>
        </form>
        @endif
    </div>
</div>

<div class="row g-4">
    <div class="col-md-4">
        <div class="card mb-3">
            <div class="card-header"><h6 class="fw-bold mb-0"><i class="bi bi-info-circle me-2" style="color:var(--blue);"></i>Details</h6></div>
            <div class="card-body" style="font-size:.875rem;">
                <div class="mb-3"><div class="section-label">Organizer</div><div class="fw-semibold" style="color:var(--navy);">{{ $tournament->organizer->name }}</div></div>
                <div class="mb-3"><div class="section-label">Dates</div><div class="fw-semibold" style="color:var(--navy);">{{ $tournament->start_date->format('M d, Y') }} – {{ $tournament->end_date->format('M d, Y') }}</div></div>
                <div class="mb-3">
                    <div class="section-label">Teams</div>
                    <div class="d-flex align-items-center gap-2">
                        <div class="fw-semibold" style="color:var(--navy);">{{ $teams->count() }} / {{ $tournament->max_teams }}</div>
                        <div style="flex:1;height:6px;background:#f1f5f9;border-radius:3px;overflow:hidden;">
                            <div style="height:100%;background:var(--green);width:{{ $tournament->max_teams>0?min(100,($teams->count()/$tournament->max_teams)*100):0 }}%;border-radius:3px;"></div>
                        </div>
                    </div>
                </div>
                @if($tournament->prize)<div class="mb-3"><div class="section-label">Prize</div><div class="fw-bold" style="color:#92400e;background:var(--gold3);padding:.35rem .65rem;border-radius:6px;display:inline-block;">🏆 {{ $tournament->prize }}</div></div>@endif
                @if($tournament->description)<div><div class="section-label">About</div><div style="color:var(--slate);line-height:1.6;">{{ $tournament->description }}</div></div>@endif
            </div>
        </div>

        @if(in_array($tournament->status,['upcoming','ongoing']) && ($user->isAdmin()||$user->isTeamManager()))
        <div class="card">
            <div class="card-header"><h6 class="fw-bold mb-0"><i class="bi bi-person-plus-fill me-2" style="color:var(--green);"></i>Register Team</h6></div>
            <div class="card-body">
                <form method="POST" action="{{ route('tournaments.teams.register', $tournament) }}">
                    @csrf
                    <select name="team_id" class="form-select mb-3" required>
                        <option value="">— Select a team —</option>
                        @foreach($allTeams as $t)
                        @php $alreadyIn=$teams->contains('id',$t->id); @endphp
                        <option value="{{ $t->id }}" {{ $alreadyIn?'disabled':'' }}>{{ $t->name }}{{ $alreadyIn?' ✓':'' }}</option>
                        @endforeach
                    </select>
                    @if($allTeams->isEmpty())<p class="text-muted mb-2" style="font-size:.8rem;">No active teams for this sport yet.</p>@endif
                    <button type="submit" class="btn btn-success w-100" {{ $allTeams->isEmpty()?'disabled':'' }}>
                        <i class="bi bi-plus-lg"></i> {{ $user->isAdmin()?'Add Team':'Submit Registration' }}
                    </button>
                    @if($user->isTeamManager())<p class="text-muted mt-2 mb-0" style="font-size:.75rem;"><i class="bi bi-info-circle me-1"></i>Pending admin approval.</p>@endif
                </form>
            </div>
        </div>
        @endif
    </div>

    <div class="col-md-8">
        <div class="card mb-3">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-0"><i class="bi bi-people-fill me-2" style="color:var(--green);"></i>Registered Teams <span class="badge ms-1" style="background:#f1f5f9;color:var(--slate);">{{ $teams->count() }}</span></h6>
                @if($user->isAdmin())
                <form method="POST" action="{{ route('tournaments.bracket', $tournament) }}" onsubmit="return confirm('Generate bracket from approved teams?')">
                    @csrf
                    <button class="btn btn-sm btn-gold"><i class="bi bi-shuffle"></i> Generate Bracket</button>
                </form>
                @endif
            </div>
            @if($teams->isEmpty())
            <div class="empty-state"><i class="bi bi-people"></i><p>No teams registered yet.</p></div>
            @else
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead><tr><th>#</th><th>Team</th><th>Coach</th><th>Status</th>@if($user->isAdmin())<th>Actions</th>@endif</tr></thead>
                    <tbody>
                        @foreach($teams as $i=>$team)
                        @php $regStatus=$team->pivot->status; @endphp
                        <tr>
                            <td class="text-muted" style="font-size:.8rem;">{{ $i+1 }}</td>
                            <td><a href="{{ route('teams.show', $team) }}" class="fw-semibold text-decoration-none" style="color:var(--navy);">{{ $team->name }}</a></td>
                            <td style="color:var(--slate);font-size:.875rem;">{{ $team->coach??'—' }}</td>
                            <td><span class="badge badge-{{ $regStatus }}">{{ ucfirst($regStatus) }}</span></td>
                            @if($user->isAdmin())
                            <td>
                                <div class="d-flex gap-1">
                                    @if($regStatus==='pending')
                                    <form method="POST" action="{{ route('tournaments.teams.status',[$tournament,$team]) }}">@csrf @method('PATCH')<input type="hidden" name="status" value="approved"><button class="btn btn-sm btn-success btn-icon" title="Approve"><i class="bi bi-check-lg"></i></button></form>
                                    <form method="POST" action="{{ route('tournaments.teams.status',[$tournament,$team]) }}">@csrf @method('PATCH')<input type="hidden" name="status" value="rejected"><button class="btn btn-sm btn-danger btn-icon" title="Reject"><i class="bi bi-x-lg"></i></button></form>
                                    @endif
                                    <form method="POST" action="{{ route('tournaments.teams.remove',[$tournament,$team]) }}" onsubmit="return confirm('Remove {{ addslashes($team->name) }}?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger btn-icon" title="Remove"><i class="bi bi-trash"></i></button></form>
                                </div>
                            </td>
                            @endif
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @endif
        </div>

        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-0"><i class="bi bi-calendar-event me-2" style="color:var(--blue);"></i>Matches</h6>
                <a href="{{ route('tournaments.matches', $tournament) }}" class="btn btn-sm btn-outline-secondary">View All</a>
            </div>
            @if($tournament->matches->isEmpty())
            <div class="empty-state"><i class="bi bi-calendar-x"></i><p>No matches yet.@if($user->isAdmin()) Generate a bracket or add matches manually.@endif</p></div>
            @else
            <div class="card-body p-0">
                @foreach($tournament->matches->groupBy('round') as $round=>$rMatches)
                <div class="px-4 py-3" style="border-bottom:1px solid #f1f5f9;">
                    <div class="section-label mb-2">Round {{ $round }}</div>
                    @foreach($rMatches as $m)
                    <div class="match-card mb-2 {{ $m->status==='ongoing'?'ongoing':'' }}">
                        <div class="d-flex justify-content-between align-items-center">
                            <div style="font-size:.875rem;">
                                <span class="fw-semibold" style="color:var(--navy);">{{ $m->teamA->name }}</span>
                                <span class="text-muted mx-2">vs</span>
                                <span class="fw-semibold" style="color:var(--navy);">{{ $m->teamB->name }}</span>
                                @if($m->status==='completed')<span class="ms-2 fw-bold" style="color:var(--green);">{{ $m->score_a }}–{{ $m->score_b }}</span>@endif
                            </div>
                            <span class="badge badge-{{ $m->status }}">{{ ucfirst($m->status) }}</span>
                        </div>
                        @if($m->scheduled_at)<div style="font-size:.75rem;color:var(--slate);margin-top:.25rem;"><i class="bi bi-clock me-1"></i>{{ $m->scheduled_at->format('M d, h:i A') }}</div>@endif
                    </div>
                    @endforeach
                </div>
                @endforeach
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
