@extends('layouts.app')

@section('title', 'Edit Team — SportsTMS')

@section('content')

<div class="d-flex align-items-center gap-3 mb-4">
    <a href="{{ route('teams.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left"></i>
    </a>
    <div>
        <h2 style="font-size:1.6rem;font-weight:800;color:#111827;margin-bottom:.1rem;">Edit Team</h2>
        <p class="text-muted mb-0" style="font-size:.875rem;">
            Updating: <strong style="color:#1a56db;">{{ $team->name }}</strong>
        </p>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-body p-4">
                <form action="{{ route('teams.update', $team) }}" method="POST">
                    @csrf
                    @method('PUT')
                    @include('teams._form')
                    <hr class="my-4" style="border-color:#f3f4f6;">
                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('teams.index') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-x-lg me-1"></i>Cancel
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save-fill me-2"></i>Save Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection
