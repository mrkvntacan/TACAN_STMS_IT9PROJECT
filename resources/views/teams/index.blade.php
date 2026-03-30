@extends('layouts.app')

@section('title', 'View Teams — SportsTMS')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold mb-0">Registered Teams</h2>
    <a href="{{ route('teams.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Add Team
    </a>
</div>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-primary">
                <tr>
                    <th>#</th>
                    <th>Team Name</th>
                    <th>Sport</th>
                    <th>Coach</th>
                    <th>Players</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($teams as $i => $team)
                <tr>
                    <td class="text-muted">{{ $i + 1 }}</td>
                    <td class="fw-semibold">{{ $team->name }}</td>
                    <td>{{ $team->sport }}</td>
                    <td>{{ $team->coach }}</td>
                    <td>{{ $team->players_count }}</td>
                    <td>
                        <span class="badge {{ $team->status === 'Active' ? 'bg-success' : 'bg-secondary' }}">
                            {{ $team->status }}
                        </span>
                    </td>
                    <td class="text-end">
                        <a href="{{ route('teams.edit', $team) }}" class="btn btn-warning btn-sm">
                            <i class="bi bi-pencil"></i> Edit
                        </a>
                        <form action="{{ route('teams.destroy', $team) }}" method="POST"
                              class="d-inline" onsubmit="return confirm('Delete {{ $team->name }}?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm">
                                <i class="bi bi-trash"></i> Delete
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-5 text-muted">
                        <div class="fs-1">📋</div>
                        <p class="fw-semibold mt-2">No teams registered yet.</p>
                        <a href="{{ route('teams.create') }}" class="btn btn-primary btn-sm">Add your first team</a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer text-muted small">
        Total: {{ $teams->count() }} team(s)
    </div>
</div>

@endsection
