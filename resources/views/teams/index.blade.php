@extends('layouts.app')
@section('title','Teams')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div><h1 class="page-title">Teams</h1><p class="text-muted mb-0" style="font-size:.875rem;">{{ $teams->count() }} team(s)</p></div>
    @if(auth()->user()->isAdmin())<a href="{{ route('teams.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Add Team</a>@endif
</div>
<div class="card">
    <div class="table-responsive">
        <table class="table mb-0">
            <thead><tr><th>#</th><th>Team</th><th>Sport</th><th>Coach</th><th>Manager</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
                @forelse($teams as $i=>$team)
                <tr>
                    <td class="text-muted" style="font-size:.8rem;">{{ $i+1 }}</td>
                    <td><div class="d-flex align-items-center gap-2"><div style="width:34px;height:34px;background:var(--navy);border-radius:8px;display:flex;align-items:center;justify-content:center;color:#fff;font-weight:800;font-size:.75rem;flex-shrink:0;">{{ strtoupper(substr($team->name,0,2)) }}</div><a href="{{ route('teams.show', $team) }}" class="fw-bold text-decoration-none" style="color:var(--navy);">{{ $team->name }}</a></div></td>
                    <td><span class="badge badge-{{ $team->sport->type }}">{{ $team->sport->name }}</span></td>
                    <td style="color:var(--slate);font-size:.875rem;">{{ $team->coach??'—' }}</td>
                    <td style="color:var(--slate);font-size:.875rem;">{{ $team->manager->name??'—' }}</td>
                    <td><span class="badge badge-{{ $team->status }}">{{ ucfirst($team->status) }}</span></td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="{{ route('teams.show', $team) }}" class="btn btn-sm btn-outline-secondary btn-icon" title="View"><i class="bi bi-eye"></i></a>
                            @if(auth()->user()->isAdmin())
                            <a href="{{ route('teams.edit', $team) }}" class="btn btn-sm btn-outline-secondary btn-icon" title="Edit"><i class="bi bi-pencil"></i></a>
                            <form method="POST" action="{{ route('teams.destroy', $team) }}" onsubmit="return confirm('Delete {{ addslashes($team->name) }}?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger btn-icon" title="Delete"><i class="bi bi-trash"></i></button></form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7"><div class="empty-state"><i class="bi bi-people"></i><p>No teams yet.@if(auth()->user()->isAdmin()) <a href="{{ route('teams.create') }}">Add the first team</a>.@endif</p></div></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
