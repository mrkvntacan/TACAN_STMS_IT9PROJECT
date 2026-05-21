@extends('layouts.app')
@section('title', $team->name)
@section('content')
@php $canEdit = auth()->user()->isAdmin() || (auth()->user()->isTeamManager() && $team->manager_id === auth()->id()); @endphp

<div class="d-flex align-items-center gap-3 mb-4 flex-wrap">
    <a href="{{ route('teams.index') }}" class="btn btn-outline-secondary btn-sm btn-icon"><i class="bi bi-arrow-left"></i></a>
    <div>
        <h1 class="page-title">{{ $team->name }}</h1>
        <div class="d-flex gap-2 mt-1"><span class="badge badge-{{ $team->status }}">{{ ucfirst($team->status) }}</span><span class="badge badge-{{ $team->sport->type }}">{{ $team->sport->name }}</span></div>
    </div>
    @if(auth()->user()->isAdmin())<a href="{{ route('teams.edit', $team) }}" class="btn btn-sm btn-outline-secondary ms-auto"><i class="bi bi-pencil"></i> Edit</a>@endif
</div>

<div class="row g-4">
    <div class="col-md-4">
        <div class="card mb-3">
            <div class="card-header"><h6 class="fw-bold mb-0"><i class="bi bi-info-circle me-2" style="color:var(--blue);"></i>Team Info</h6></div>
            <div class="card-body" style="font-size:.875rem;">
                <div class="mb-3"><div class="section-label">Sport</div><span class="badge badge-{{ $team->sport->type }}">{{ $team->sport->name }}</span></div>
                <div class="mb-3"><div class="section-label">Coach</div><div class="fw-semibold" style="color:var(--navy);">{{ $team->coach??'—' }}</div></div>
                <div class="mb-3"><div class="section-label">Manager</div><div class="fw-semibold" style="color:var(--navy);">{{ $team->manager->name??'—' }}</div></div>
                @if($team->description)<div><div class="section-label">About</div><div style="color:var(--slate);line-height:1.6;">{{ $team->description }}</div></div>@endif
            </div>
        </div>
        @if($team->tournaments->count())
        <div class="card">
            <div class="card-header"><h6 class="fw-bold mb-0"><i class="bi bi-trophy me-2" style="color:var(--gold);"></i>Tournaments</h6></div>
            <div class="card-body p-0">
                @foreach($team->tournaments as $t)
                <div class="d-flex justify-content-between align-items-center px-3 py-2" style="border-bottom:1px solid #f1f5f9;">
                    <a href="{{ route('tournaments.show', $t) }}" class="text-decoration-none fw-semibold" style="font-size:.85rem;color:var(--navy);">{{ $t->name }}</a>
                    <span class="badge badge-{{ $t->pivot->status }}">{{ ucfirst($t->pivot->status) }}</span>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>
    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-0"><i class="bi bi-people-fill me-2" style="color:var(--green);"></i>Players <span class="badge ms-1" style="background:#f1f5f9;color:var(--slate);">{{ $team->players->count() }}</span></h6>
                @if($canEdit)<a href="{{ route('teams.players.create', $team) }}" class="btn btn-sm btn-primary"><i class="bi bi-plus-lg"></i> Add Player</a>@endif
            </div>
            @if($team->players->count())
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead><tr><th>#</th><th>Jersey</th><th>Name</th><th>Position</th><th>Status</th>@if($canEdit)<th></th>@endif</tr></thead>
                    <tbody>
                        @foreach($team->players->sortBy('jersey_number') as $p)
                        <tr>
                            <td class="text-muted" style="font-size:.8rem;">{{ $loop->iteration }}</td>
                            <td class="fw-bold" style="color:var(--navy);">{{ $p->jersey_number?'#'.$p->jersey_number:'—' }}</td>
                            <td class="fw-semibold" style="color:var(--navy);">{{ $p->name }}</td>
                            <td style="color:var(--slate);font-size:.875rem;">{{ $p->position??'—' }}</td>
                            <td><span class="badge badge-{{ $p->status }}">{{ ucfirst($p->status) }}</span></td>
                            @if($canEdit)
                            <td><div class="d-flex gap-1">
                                <a href="{{ route('teams.players.edit',[$team,$p]) }}" class="btn btn-sm btn-outline-secondary btn-icon"><i class="bi bi-pencil"></i></a>
                                <form method="POST" action="{{ route('teams.players.destroy',[$team,$p]) }}" onsubmit="return confirm('Remove {{ addslashes($p->name) }}?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger btn-icon"><i class="bi bi-trash"></i></button></form>
                            </div></td>
                            @endif
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <div class="empty-state"><i class="bi bi-person-plus"></i><p>No players yet.@if($canEdit) <a href="{{ route('teams.players.create', $team) }}">Add the first player</a>.@endif</p></div>
            @endif
        </div>
    </div>
</div>
@endsection
