@extends('layouts.app')

@section('title', 'Edit Team — SportsTMS')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-0">Edit Team</h2>
        <small class="text-muted">Updating: <strong>{{ $team->name }}</strong></small>
    </div>
    <a href="{{ route('teams.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left"></i> Back to Teams
    </a>
</div>

<div class="card shadow-sm mx-auto" style="max-width: 700px;">
    <div class="card-body p-4">
        <form action="{{ route('teams.update', $team) }}" method="POST">
            @csrf
            @method('PUT')
            @include('teams._form')
            <hr class="my-4">
            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('teams.index') }}" class="btn btn-outline-secondary">Cancel</a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i> Save Changes
                </button>
            </div>
        </form>
    </div>
</div>

@endsection
