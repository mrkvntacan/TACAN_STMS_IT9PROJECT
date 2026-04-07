@extends('layouts.app')

@section('title', 'Add Team — SportsTMS')

@section('content')

<div class="d-flex align-items-center gap-3 mb-4">
    <a href="{{ route('teams.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left"></i>
    </a>
    <div>
        <h2 style="font-size:1.6rem;font-weight:800;color:#111827;margin-bottom:.1rem;">Register New Team</h2>
        <p class="text-muted mb-0" style="font-size:.875rem;">Fill in the details below to add a new team.</p>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-body p-4">
                <form action="{{ route('teams.store') }}" method="POST">
                    @csrf
                    @include('teams._form')
                    <hr class="my-4" style="border-color:#f3f4f6;">
                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('teams.index') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-x-lg me-1"></i>Cancel
                        </a>
                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-check-circle-fill me-2"></i>Register Team
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection
