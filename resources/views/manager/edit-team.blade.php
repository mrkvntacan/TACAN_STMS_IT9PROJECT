@extends('layouts.app')

@section('title', 'Edit Team - STMS')

@section('content')
<div class="row g-4">
    <!-- Header -->
    <div class="col-12">
        <h1 class="page-title">Edit Team</h1>
        <p class="text-muted mb-0">Update your team information</p>
    </div>

    <!-- Edit Team Form -->
    <div class="col-12 col-md-8 mx-auto">
        <div class="card">
            <div class="card-header">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-shield-fill" style="color:var(--cp);"></i>
                    <strong>Team Information</strong>
                </div>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('manager.team.update') }}">
                    @csrf
                    @method('PUT')

                    @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    <div class="mb-3">
                        <label for="name" class="form-label">Team Name *</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" 
                               id="name" name="name" value="{{ old('name', $team->name) }}" required>
                        @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="coach" class="form-label">Coach</label>
                        <input type="text" class="form-control @error('coach') is-invalid @enderror" 
                               id="coach" name="coach" value="{{ old('coach', $team->coach) }}" 
                               placeholder="Enter coach name">
                        @error('coach')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Sport Category</label>
                        <input type="text" class="form-control" value="{{ $team->sport->name ?? 'Not assigned' }}" disabled>
                        <div class="form-text text-muted">Sport category cannot be changed. Contact admin if needed.</div>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control @error('description') is-invalid @enderror" 
                                  id="description" name="description" rows="4" 
                                  placeholder="Enter team description...">{{ old('description', $team->description) }}</textarea>
                        @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex gap-2 justify-content-between">
                        <a href="{{ route('manager.dashboard') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left me-1"></i>Back to Dashboard
                        </a>
                        <div class="d-flex gap-2">
                            <a href="{{ route('teams.players', $team) }}" class="btn btn-outline-primary">
                                <i class="bi bi-people me-1"></i>Manage Players
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-lg me-1"></i>Update Team
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
