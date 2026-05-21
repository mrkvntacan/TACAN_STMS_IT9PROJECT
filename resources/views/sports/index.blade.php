@extends('layouts.app')
@section('title','Sports & Esports')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div><h1 class="page-title">Sports & Esports</h1><p class="text-muted mb-0" style="font-size:.875rem;">{{ $sports->count() }} sport(s)</p></div>
    @if(auth()->user()->isAdmin())<a href="{{ route('sports.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Add Sport</a>@endif
</div>
@php $icons=['Basketball'=>'🏀','Football'=>'⚽','Volleyball'=>'🏐','Badminton'=>'🏸','Table Tennis'=>'🏓','League of Legends'=>'🎮','Dota 2'=>'🎯','Valorant'=>'🔫','Mobile Legends'=>'📱']; @endphp
<div class="row g-3">
    @forelse($sports as $sport)
    <div class="col-md-4 col-lg-3">
        <div class="sport-card h-100">
            <div class="sport-icon" style="background:{{ $sport->type==='esports'?'#ede9fe':'#dbeafe' }};">{{ $icons[$sport->name]??'🏅' }}</div>
            <div class="d-flex justify-content-between align-items-start">
                <div><h6 class="fw-bold mb-1" style="color:var(--navy);">{{ $sport->name }}</h6><span class="badge badge-{{ $sport->type }}">{{ ucfirst($sport->type) }}</span></div>
                @if(auth()->user()->isAdmin())
                <div class="d-flex gap-1">
                    <a href="{{ route('sports.edit', $sport) }}" class="btn btn-sm btn-outline-secondary btn-icon"><i class="bi bi-pencil"></i></a>
                    <form method="POST" action="{{ route('sports.destroy', $sport) }}" onsubmit="return confirm('Delete?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger btn-icon"><i class="bi bi-trash"></i></button></form>
                </div>
                @endif
            </div>
            @if($sport->description)<p class="text-muted mt-2 mb-2" style="font-size:.8rem;line-height:1.5;">{{ $sport->description }}</p>@endif
            <div class="d-flex gap-3 mt-3 pt-3" style="border-top:1px solid #f1f5f9;font-size:.78rem;color:var(--slate);">
                <span><i class="bi bi-people me-1"></i>{{ $sport->teams_count }} teams</span>
                <span><i class="bi bi-trophy me-1"></i>{{ $sport->tournaments_count }} tournaments</span>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12"><div class="card"><div class="empty-state"><i class="bi bi-controller"></i><p>No sports yet.@if(auth()->user()->isAdmin()) <a href="{{ route('sports.create') }}">Add the first sport</a>.@endif</p></div></div></div>
    @endforelse
</div>
@endsection
