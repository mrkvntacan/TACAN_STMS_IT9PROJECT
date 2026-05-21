@extends('layouts.app')
@section('title', $team->name . ' — Roster')
@section('content')

@php $canEdit = auth()->user()->isAdmin() || (auth()->user()->isTeamManager() && $team->manager_id === auth()->id()); @endphp

<div class="d-flex align-items-center gap-3 mb-4 flex-wrap">
    <a href="{{ route('teams.show', $team) }}" class="btn btn-outline-secondary btn-sm btn-icon">
        <i class="bi bi-arrow-left"></i>
    </a>
    <div>
        <h1 class="page-title">{{ $team->name }} — Roster</h1>
        <p class="text-muted mb-0" style="font-size:.875rem;">
            {{ $team->sport->name }} · {{ $team->players->count() }} player(s)
        </p>
    </div>
    @if($canEdit)
    <a href="{{ route('teams.players.create', $team) }}" class="btn btn-primary btn-sm ms-auto">
        <i class="bi bi-plus-lg"></i> Add Player
    </a>
    @endif
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Jersey</th>
                    <th>Name</th>
                    <th>Position</th>
                    <th>Status</th>
                    @if($canEdit)<th>Actions</th>@endif
                </tr>
            </thead>
            <tbody>
                @forelse($team->players->sortBy('jersey_number') as $p)
                <tr>
                    <td class="text-muted" style="font-size:.8rem;">{{ $loop->iteration }}</td>
                    <td>
                        <span class="fw-bold" style="color:var(--navy);">
                            {{ $p->jersey_number ? '#'.$p->jersey_number : '—' }}
                        </span>
                    </td>
                    <td class="fw-semibold" style="color:var(--navy);">{{ $p->name }}</td>
                    <td style="color:var(--slate);font-size:.875rem;">{{ $p->position ?? '—' }}</td>
                    <td><span class="badge badge-{{ $p->status }}">{{ ucfirst($p->status) }}</span></td>
                    @if($canEdit)
                    <td>
                        <div class="d-flex gap-1">
                            <a href="{{ route('teams.players.edit', [$team, $p]) }}"
                               class="btn btn-sm btn-outline-secondary btn-icon">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form method="POST" action="{{ route('teams.players.destroy', [$team, $p]) }}"
                                  onsubmit="return confirm('Remove {{ addslashes($p->name) }}?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger btn-icon">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                    @endif
                </tr>
                @empty
                <tr>
                    <td colspan="{{ $canEdit ? 6 : 5 }}">
                        <div class="empty-state">
                            <i class="bi bi-person-plus"></i>
                            <p>No players yet.
                                @if($canEdit)
                                    <a href="{{ route('teams.players.create', $team) }}">Add the first player</a>.
                                @endif
                            </p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
