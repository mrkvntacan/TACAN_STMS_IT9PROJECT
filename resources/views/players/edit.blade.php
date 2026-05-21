@extends('layouts.app')
@section('title','Edit Player')
@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="d-flex align-items-center gap-3 mb-4">
            <a href="{{ route('teams.show', $team) }}" class="btn btn-outline-secondary btn-sm btn-icon"><i class="bi bi-arrow-left"></i></a>
            <div>
                <h1 class="page-title">Edit: {{ $player->name }}</h1>
                <p class="text-muted mb-0" style="font-size:.82rem;">Team: <strong>{{ $team->name }}</strong></p>
            </div>
        </div>
        <div class="card">
            <div class="card-body p-4">
                <form method="POST" action="{{ route('teams.players.update', [$team, $player]) }}">
                    @csrf @method('PUT')
                    @include('players._form')
                    <button type="submit" class="btn btn-primary w-100 mt-2">
                        <i class="bi bi-check-lg"></i> Update Player
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
