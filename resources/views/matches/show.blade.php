@extends("layouts.app")

@section("title", "Match Details - STMS")

@section("content")
<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                    <span class="badge badge-{{ $match->tournament->sport->type ?? 'sports' }}">{{ $match->tournament->sport->name ?? 'Unknown' }}</span>
                    <span class="badge badge-{{ $match->status }} ms-1">{{ ucfirst($match->status) }}</span>
                </div>
                <a href="{{ route('matches.index') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i>Back to Matches
                </a>
            </div>
            <div class="card-body text-center py-5">
                <div class="text-muted small mb-2">
                    <i class="bi bi-trophy me-1"></i>{{ $match->tournament->name }}
                    <span class="mx-2">•</span>
                    Round {{ $match->round }}
                </div>

                <div class="row align-items-center g-3 my-4">
                    <div class="col-5 text-end">
                        <div class="fs-3 fw-bold">{{ $match->teamA->name ?? 'TBD' }}</div>
                    </div>
                    <div class="col-2">
                        @if(in_array($match->status, ['completed', 'ongoing']))
                        <div class="fs-2 fw-bold" style="color:var(--cp);">{{ $match->score_a ?? 0 }} - {{ $match->score_b ?? 0 }}</div>
                        @if($match->status === 'ongoing')<div class="small" style="color:var(--info);"><i class="bi bi-broadcast"></i> Live</div>@endif
                        @else
                        <div class="text-muted fs-4">vs</div>
                        @endif
                    </div>
                    <div class="col-5 text-start">
                        <div class="fs-3 fw-bold">{{ $match->teamB->name ?? 'TBD' }}</div>
                    </div>
                </div>

                @if($match->status === 'completed' && $match->winner)
                <div class="alert alert-success d-inline-block">
                    <i class="bi bi-trophy-fill me-2"></i>Winner: <strong>{{ $match->winner->name }}</strong>
                </div>
                @endif

                <hr class="my-4">

                <div class="row text-start">
                    @if($match->scheduled_at)
                    <div class="col-md-6 mb-2">
                        <div class="text-muted small"><i class="bi bi-clock me-1"></i>Scheduled</div>
                        <div>{{ $match->scheduled_at->format('F d, Y g:i A') }}</div>
                    </div>
                    @endif
                    @if($match->venue)
                    <div class="col-md-6 mb-2">
                        <div class="text-muted small"><i class="bi bi-geo-alt me-1"></i>Venue</div>
                        <div>{{ $match->venue->name }}</div>
                    </div>
                    @endif
                    @if($match->notes)
                    <div class="col-12 mt-2">
                        <div class="text-muted small"><i class="bi bi-sticky me-1"></i>Notes</div>
                        <div>{{ $match->notes }}</div>
                    </div>
                    @endif
                </div>

                <div class="mt-4">
                    <a href="{{ route('tournaments.standings', $match->tournament) }}" class="btn btn-outline-primary">
                        <i class="bi bi-bar-chart-fill me-1"></i>View Tournament Standings
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
