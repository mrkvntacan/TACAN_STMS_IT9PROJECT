@extends('layouts.app')
@section('title','Tournaments')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
    <div>
        <h1 class="page-title">Tournaments</h1>
        <p class="text-muted mb-0" style="font-size:.875rem;">{{ $tournaments->count() }} tournament(s) found</p>
    </div>
    @if(auth()->user()->isAdmin())
        <a href="{{ route('tournaments.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> New Tournament</a>
    @endif
</div>

{{-- Filter Bar --}}
@if(auth()->user()->isTeamManager() && auth()->user()->sport)
<div class="alert alert-info mb-4">
    <i class="bi bi-info-circle-fill me-2"></i>
    Showing tournaments for your sport category: <strong>{{ auth()->user()->sport->name }}</strong>
</div>
@endif
<div class="card mb-4">
    <div class="card-body py-3 px-4">
        <form method="GET" action="{{ route('tournaments.index') }}" class="row g-2 align-items-end">
            @if(!auth()->user()->isTeamManager())
            <div class="col-12 col-md-auto">
                <label class="form-label mb-1" style="font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:var(--slate);">Type</label>
                <div class="d-flex gap-1">
                    @foreach(['all'=>'All','sports'=>'🏀 Sports','esports'=>'🎮 Esports'] as $val=>$lbl)
                    <a href="{{ request()->fullUrlWithQuery(['type'=>$val,'sport_id'=>'all','status'=>$statusFilter]) }}"
                       class="btn btn-sm {{ $typeFilter===$val ? 'btn-primary' : 'btn-outline-secondary' }}">{{ $lbl }}</a>
                    @endforeach
                </div>
            </div>
            <div class="col-12 col-md-auto">
                <label class="form-label mb-1" style="font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:var(--slate);">Sport</label>
                <select name="sport_id" class="form-select form-select-sm" style="min-width:160px;" onchange="this.form.submit()">
                    <option value="all" {{ $sportFilter==='all'?'selected':'' }}>All Sports</option>
                    @foreach($sports as $s)
                    <option value="{{ $s->id }}" {{ $sportFilter==$s->id?'selected':'' }} {{ $typeFilter!=='all'&&$s->type!==$typeFilter?'disabled':'' }}>
                        {{ $s->name }} ({{ ucfirst($s->type) }})
                    </option>
                    @endforeach
                </select>
                <input type="hidden" name="type" value="{{ $typeFilter }}">
            </div>
            @endif
            <div class="col-12 col-md-auto">
                <label class="form-label mb-1" style="font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:var(--slate);">Status</label>
                <div class="d-flex gap-1 flex-wrap">
                    @foreach(['all'=>'All','upcoming'=>'Upcoming','ongoing'=>'Ongoing','completed'=>'Completed','cancelled'=>'Cancelled'] as $val=>$lbl)
                    <a href="{{ request()->fullUrlWithQuery(['status'=>$val]) }}"
                       class="btn btn-sm {{ $statusFilter===$val ? 'btn-primary' : 'btn-outline-secondary' }}">
                        {{ $lbl }}
                        @if($val!=='all')<span class="ms-1" style="opacity:.65;font-size:.7rem;">{{ \App\Models\Tournament::where('status',$val)->count() }}</span>@endif
                    </a>
                    @endforeach
                </div>
            </div>
            @if($typeFilter!=='all'||$sportFilter!=='all'||$statusFilter!=='all')
            <div class="col-12 col-md-auto">
                <a href="{{ route('tournaments.index') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-x-lg me-1"></i>Reset</a>
            </div>
            @endif
        </form>
    </div>
</div>

@if($tournaments->isEmpty())
<div class="card">
    <div class="empty-state">
        <i class="bi bi-trophy"></i>
        <p class="fw-semibold mb-1" style="color:var(--navy);">No tournaments found</p>
        <p>@if($typeFilter!=='all'||$sportFilter!=='all'||$statusFilter!=='all')<a href="{{ route('tournaments.index') }}">Clear filters</a>@elseif(auth()->user()->isAdmin())<a href="{{ route('tournaments.create') }}">Create the first tournament</a>@else Check back soon!@endif</p>
    </div>
</div>
@else
<div class="row g-4">
    @foreach($tournaments as $t)
    @php $accents=['upcoming'=>'accent-upcoming','ongoing'=>'accent-ongoing','completed'=>'accent-completed','cancelled'=>'accent-cancelled']; @endphp
    <div class="col-md-6 col-lg-4">
        <div class="tournament-card h-100">
            <div class="card-accent {{ $accents[$t->status]??'accent-completed' }}"></div>
            <div class="p-4">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <span class="badge badge-{{ $t->status }}">{{ ucfirst($t->status) }}</span>
                    <span class="badge badge-{{ $t->sport->type }}">{{ $t->sport->name }}</span>
                </div>
                <h5 class="fw-bold mb-1" style="color:var(--navy);font-size:1rem;">{{ $t->name }}</h5>
                <div class="text-muted mb-2" style="font-size:.8rem;">
                    <i class="bi bi-diagram-3 me-1"></i>{{ ucfirst(str_replace('_',' ',$t->format)) }} &nbsp;·&nbsp;
                    <i class="bi bi-people me-1"></i>Max {{ $t->max_teams }} teams
                </div>
                <div class="d-flex align-items-center gap-2 mb-2" style="font-size:.8rem;color:var(--slate);">
                    <i class="bi bi-calendar3"></i>{{ $t->start_date->format('M d') }} – {{ $t->end_date->format('M d, Y') }}
                </div>
                <div class="d-flex align-items-center gap-2 mb-3" style="font-size:.8rem;color:var(--slate);">
                    <i class="bi bi-person me-1"></i>{{ $t->organizer->name }}
                </div>
                @if($t->prize)
                <div class="mb-3" style="font-size:.8rem;color:#92400e;background:var(--gold3);padding:.3rem .6rem;border-radius:6px;display:inline-flex;align-items:center;gap:.3rem;">
                    <i class="bi bi-trophy-fill" style="color:var(--gold);"></i>{{ $t->prize }}
                </div>
                @endif
                <div class="d-flex gap-2 mt-3 pt-3" style="border-top:1px solid #f1f5f9;">
                    <a href="{{ route('tournaments.show', $t) }}" class="btn btn-primary btn-sm flex-grow-1">View Details</a>
                    <a href="{{ route('tournaments.standings', $t) }}" class="btn btn-outline-secondary btn-sm btn-icon" title="Standings"><i class="bi bi-bar-chart-fill"></i></a>
                    <a href="{{ route('tournaments.matches', $t) }}"   class="btn btn-outline-secondary btn-sm btn-icon" title="Matches"><i class="bi bi-calendar-event"></i></a>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>
@endif
@endsection
