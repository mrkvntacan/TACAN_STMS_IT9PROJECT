@extends('layouts.app')
@section('title','Add Sport')
@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="d-flex align-items-center gap-3 mb-4">
            <a href="{{ route('sports.index') }}" class="btn btn-outline-secondary btn-sm btn-icon"><i class="bi bi-arrow-left"></i></a>
            <h1 class="page-title">Add Sport</h1>
        </div>
        <div class="card"><div class="card-body p-4">
            <form method="POST" action="{{ route('sports.store') }}">
                @csrf
                @include('sports._form')
                <button type="submit" class="btn btn-primary w-100 mt-2"><i class="bi bi-check-lg"></i> Create Sport</button>
            </form>
        </div></div>
    </div>
</div>
@endsection
