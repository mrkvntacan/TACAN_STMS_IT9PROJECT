@extends('layouts.app')
@section('title', $tournament->name . ' — Standings')
@section('content')

<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('tournaments.index') }}">Tournaments</a></li>
        <li class="breadcrumb-item"><a href="{{ route('tournaments.show', $tournament) }}">{{ $tournament->name }}</a></li>
        <li class="breadcrumb-item active">Standings</li>
    </ol>
</nav>

<div class="d-flex align-items-center gap-3 mb-4 flex-wrap">
    <a href="{{ route('tournaments.show', $tournament) }}" class="btn btn-outline-secondary btn-sm btn-icon"><i class="bi bi-arrow-left"></i></a>
    <div>
        <h1 class="page-title">{{ $tournament->name }}</h1>
        <div class="d-flex gap-2 flex-wrap mt-1">
            <span class="badge badge-{{ $tournament->status }}">{{ ucfirst($tournament->status) }}</span>
            <span class="badge badge-{{ $tournament->sport->type }}">{{ $tournament->sport->name }}</span>
            <span class="badge" style="background:#f1f5f9;color:var(--slate);">{{ ucfirst(str_replace('_',' ',$tournament->format)) }}</span>
        </div>
    </div>
    <div class="ms-auto d-flex gap-2">
        <a href="{{ route('tournaments.matches', $tournament) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-calendar-event me-1"></i>Matches</a>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-0"><i class="bi bi-bar-chart-fill me-2" style="color:var(--blue);"></i>Standings Table</h6>
                @if(!empty($standings))<span style="font-size:.75rem;color:var(--slate);">{{ count($standings) }} team(s)</span>@endif
            </div>
            @if(empty($standings))
            <div class="empty-state"><i class="bi bi-bar-chart"></i><p class="fw-semibold mb-1" style="color:var(--navy);">No standings yet</p><p>Standings appear once match results are submitted.</p></div>
            @else
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead><tr><th style="width:44px;" class="text-center">Pos</th><th>Team</th><th class="text-center" title="Played">P</th><th class="text-center" title="Wins">W</th><th class="text-center" title="Draws">D</th><th class="text-center" title="Losses">L</th><th class="text-center" title="For">GF</th><th class="text-center" title="Against">GA</th><th class="text-center" title="Difference">GD</th><th class="text-center" title="Points"><strong>PTS</strong></th></tr></thead>
                    <tbody>
                        @foreach($standings as $i=>$row)
                        @php $gd=$row['gf']-$row['ga']; @endphp
                        <tr style="{{ $i===0?'background:#fef3c7;':($i===1?'background:#f8fafc;':'') }}">
                            <td class="text-center fw-bold" style="font-size:1.05rem;">@if($i===0)🥇@elseif($i===1)🥈@elseif($i===2)🥉@else<span style="color:var(--slate);font-size:.9rem;">{{ $i+1 }}</span>@endif</td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div style="width:30px;height:30px;background:{{ $i===0?'#d97706':'var(--navy)' }};border-radius:7px;display:flex;align-items:center;justify-content:center;color:#fff;font-weight:800;font-size:.65rem;flex-shrink:0;">{{ strtoupper(substr($row['team']->name,0,2)) }}</div>
                                    <a href="{{ route('teams.show', $row['team']) }}" class="fw-semibold text-decoration-none" style="color:var(--navy);">{{ $row['team']->name }}</a>
                                    @if($i===0)<span class="badge ms-1" style="background:#fef3c7;color:#92400e;font-size:.65rem;">Leader</span>@endif
                                </div>
                            </td>
                            <td class="text-center" style="color:var(--slate);">{{ $row['played'] }}</td>
                            <td class="text-center fw-bold" style="color:var(--green);">{{ $row['wins'] }}</td>
                            <td class="text-center" style="color:var(--slate);">{{ $row['draws'] }}</td>
                            <td class="text-center" style="color:var(--err);">{{ $row['losses'] }}</td>
                            <td class="text-center" style="color:var(--slate);">{{ $row['gf'] }}</td>
                            <td class="text-center" style="color:var(--slate);">{{ $row['ga'] }}</td>
                            <td class="text-center fw-semibold" style="color:{{ $gd>0?'var(--green)':($gd<0?'var(--err)':'var(--slate)') }};">{{ $gd>0?'+':'' }}{{ $gd }}</td>
                            <td class="text-center"><span class="fw-bold" style="font-size:1.05rem;color:var(--navy);">{{ $row['pts'] }}</span></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="px-4 py-2" style="border-top:1px solid #f1f5f9;background:#f8fafc;border-radius:0 0 var(--radius) var(--radius);">
                <span style="font-size:.72rem;color:var(--slate);"><strong>P</strong>=Played · <strong>W</strong>=Win · <strong>D</strong>=Draw · <strong>L</strong>=Loss · <strong>GF</strong>=For · <strong>GA</strong>=Against · <strong>GD</strong>=Diff · <strong>PTS</strong>=Points (W=3, D=1)</span>
            </div>
            @endif
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card mb-3">
            <div class="card-header"><h6 class="fw-bold mb-0"><i class="bi bi-check-circle-fill me-2" style="color:var(--green);"></i>Results @php $cc=$matches->where('status','completed')->count(); @endphp @if($cc)<span class="badge ms-1" style="background:#d1fae5;color:#065f46;">{{ $cc }}</span>@endif</h6></div>
            <div class="card-body p-0">
                @php $completed=$matches->where('status','completed'); @endphp
                @if($completed->isEmpty())
                <div class="empty-state" style="padding:1.5rem 1rem;"><i class="bi bi-hourglass-split" style="font-size:2rem;"></i><p>No completed matches yet.</p></div>
                @else
                @foreach($completed->groupBy('round') as $round=>$rMatches)
                <div style="border-bottom:1px solid #f1f5f9;">
                    <div class="px-3 pt-2 pb-1"><span class="section-label">Round {{ $round }}</span></div>
                    @foreach($rMatches as $m)
                    <div class="px-3 pb-2">
                        <div class="p-2 rounded" style="background:#f8fafc;font-size:.82rem;">
                            <div class="d-flex align-items-center justify-content-between">
                                <span class="{{ $m->winner_id===$m->team_a_id?'fw-bold':'text-muted' }}" style="{{ $m->winner_id===$m->team_a_id?'color:var(--navy)':'' }}">{{ $m->teamA->name }}@if($m->winner_id===$m->team_a_id) <i class="bi bi-trophy-fill ms-1" style="color:var(--gold);font-size:.65rem;"></i>@endif</span>
                                <span class="fw-bold mx-2" style="color:var(--navy);white-space:nowrap;font-size:.9rem;">{{ $m->score_a }} – {{ $m->score_b }}</span>
                                <span class="{{ $m->winner_id===$m->team_b_id?'fw-bold':'text-muted' }}" style="{{ $m->winner_id===$m->team_b_id?'color:var(--navy)':'' }}">@if($m->winner_id===$m->team_b_id)<i class="bi bi-trophy-fill me-1" style="color:var(--gold);font-size:.65rem;"></i>@endif{{ $m->teamB->name }}</span>
                            </div>
                            @if($m->notes)<div class="text-muted mt-1" style="font-size:.7rem;"><i class="bi bi-sticky me-1"></i>{{ $m->notes }}</div>@endif
                        </div>
                    </div>
                    @endforeach
                </div>
                @endforeach
                @endif
            </div>
        </div>

        @php $upcoming=$matches->whereIn('status',['scheduled','ongoing']); @endphp
        @if($upcoming->count())
        <div class="card">
            <div class="card-header"><h6 class="fw-bold mb-0"><i class="bi bi-calendar-event me-2" style="color:var(--blue);"></i>Upcoming & Ongoing <span class="badge ms-1" style="background:#dbeafe;color:#1d4ed8;">{{ $upcoming->count() }}</span></h6></div>
            <div class="card-body p-0">
                @foreach($upcoming as $m)
                <div class="px-3 py-2" style="border-bottom:1px solid #f1f5f9;">
                    <div class="match-card {{ $m->status==='ongoing'?'ongoing':'' }}" style="font-size:.82rem;">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="fw-semibold" style="color:var(--navy);">{{ $m->teamA->name }}</span>
                            <span class="badge badge-{{ $m->status }} mx-2">{{ ucfirst($m->status) }}</span>
                            <span class="fw-semibold" style="color:var(--navy);">{{ $m->teamB->name }}</span>
                        </div>
                        @if($m->scheduled_at)<div style="font-size:.72rem;color:var(--slate);margin-top:.25rem;"><i class="bi bi-clock me-1"></i>{{ $m->scheduled_at->format('M d, Y h:i A') }}</div>@endif
                        @if($m->venue)<div style="font-size:.72rem;color:var(--slate);"><i class="bi bi-geo-alt me-1"></i>{{ $m->venue->name }}</div>@endif
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
