@extends('layouts.app')

@section('title', 'Add Team — SportsTMS')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold mb-0">Register New Team</h2>
    <a href="{{ route('teams.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left"></i> Back to Teams
    </a>
</div>

<div class="card shadow-sm mx-auto" style="max-width: 700px;">
    <div class="card-body p-4">
        <form action="{{ route('teams.store') }}" method="POST">
            @csrf
            @include('teams._form')
            <hr class="my-4">
            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('teams.index') }}" class="btn btn-outline-secondary">Cancel</a>
                <button type="submit" class="btn btn-success">
                    <i class="bi bi-check-circle"></i> Register Team
                </button>
            </div>
        </form>
    </div>
</div>

@endsection
