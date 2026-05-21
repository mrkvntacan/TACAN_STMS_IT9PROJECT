@extends('layouts.app')
@section('title','Edit Tournament')
@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="d-flex align-items-center gap-3 mb-4">
            <a href="{{ route('tournaments.show', $tournament) }}" class="btn btn-outline-secondary btn-sm btn-icon"><i class="bi bi-arrow-left"></i></a>
            <h1 class="page-title">Edit: {{ $tournament->name }}</h1>
        </div>
        <div class="card">
            <div class="card-body p-4">
                <form method="POST" action="{{ route('tournaments.update', $tournament) }}">
                    @csrf @method('PUT')
                    @include('tournaments._form', ['isEdit'=>true])
                    <button type="submit" class="btn btn-primary w-100 mt-2"><i class="bi bi-check-lg"></i> Update Tournament</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
