@extends("layouts.app")

@section("title", "All Matches - STMS")

@section("content")
<div class="row g-4">
    <!-- Header -->
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <h1 class="page-title">Matches</h1>
                <p class="text-muted mb-0">
                    @if(auth()->user()->isTeamManager())
                        Matches in your sport category
                    @else
                        Live and upcoming matches across all tournaments
                    @endif
                </p>
            </div>
        </div>
    </div>

    <!-- Manager Sport Info -->
    @if(auth()->user()->isTeamManager() && auth()->user()->sport)
    <div class="col-12">
        <div class="alert alert-info mb-0">
            <i class="bi bi-info-circle-fill me-2"></i>
            Showing matches for your sport category: <strong>{{ auth()->user()->sport->name }}</strong>
        </div>
    </div>
    @endif

    <!-- Filters -->
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('matches.index') }}" method="GET" class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="all" {{ $statusFilter === 'all' ? 'selected' : '' }}>All Statuses</option>
                            <option value="scheduled" {{ $statusFilter === 'scheduled' ? 'selected' : '' }}>Scheduled</option>
                            <option value="ongoing" {{ $statusFilter === 'ongoing' ? 'selected' : '' }}>Ongoing</option>
                            <option value="completed" {{ $statusFilter === 'completed' ? 'selected' : '' }}>Completed</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Tournament</label>
                        <select name="tournament" class="form-select">
                            <option value="all">All Tournaments</option>
                            @foreach($tournaments as $t)
                            <option value="{{ $t->id }}" {{ $tournamentFilter == $t->id ? 'selected' : '' }}>{{ $t->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">&nbsp;</label>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="bi bi-funnel me-1"></i>Filter
                            </button>
                            <a href="{{ route('matches.index') }}" class="btn btn-outline-secondary">Reset</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Matches List -->
    <div class="col-12">
        @if($matches->isEmpty())
        <div class="card">
            <div class="empty-state py-5">
                <i class="bi bi-calendar-x"></i>
                <p>No matches found</p>
            </div>
        </div>
        @else
        <div class="row g-3">
            @foreach($matches as $match)
            <div class="col-md-6 col-lg-4">
                <a href="{{ route('matches.show', $match) }}" class="text-decoration-none">
                    <div class="match-card h-100 {{ $match->status === 'ongoing' ? 'ongoing' : '' }}">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <span class="badge badge-{{ $match->tournament->sport->type ?? 'sports' }}">{{ $match->tournament->sport->name ?? 'Unknown' }}</span>
                            <span class="badge badge-{{ $match->status }}">{{ ucfirst($match->status) }}</span>
                        </div>
                        
                        <div class="text-center my-3">
                            <div class="d-flex justify-content-center align-items-center gap-3">
                                <div class="text-center">
                                    <div class="fw-bold">{{ $match->teamA->name ?? 'TBD' }}</div>
                                </div>
                                <div class="text-center">
                                    @if(in_array($match->status, ['completed', 'ongoing']))
                                    <div class="fs-4 fw-bold">{{ $match->score_a ?? 0 }} - {{ $match->score_b ?? 0 }}</div>
                                    @if($match->status === 'ongoing')<div class="small" style="color:var(--info);"><i class="bi bi-broadcast"></i> Live</div>@endif
                                    @else
                                    <div class="text-muted">vs</div>
                                    @endif
                                </div>
                                <div class="text-center">
                                    <div class="fw-bold">{{ $match->teamB->name ?? 'TBD' }}</div>
                                </div>
                            </div>
                        </div>

                        <div class="border-top pt-2 mt-2">
                            <div class="small text-muted d-flex justify-content-between">
                                <span><i class="bi bi-trophy me-1"></i>{{ Str::limit($match->tournament->name, 25) }}</span>
                                @if($match->scheduled_at)
                                <span><i class="bi bi-clock me-1"></i>{{ $match->scheduled_at->format('M d, g:i A') }}</span>
                                @endif
                            </div>
                            @if($match->venue)
                            <div class="small text-muted mt-1">
                                <i class="bi bi-geo-alt me-1"></i>{{ $match->venue->name }}
                            </div>
                            @endif
                        </div>
                    </div>
                </a>
            </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-4">
            {{ $matches->withQueryString()->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
