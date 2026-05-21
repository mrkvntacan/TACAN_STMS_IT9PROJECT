@extends("layouts.app")

@section("title", "Standings - STMS")

@section("content")
<div class="row g-4">
    <!-- Header -->
    <div class="col-12">
        <h1 class="page-title">Tournament Standings</h1>
        <p class="text-muted mb-0">View rankings and results for all tournaments</p>
    </div>

    <!-- Tournaments Grid -->
    <div class="col-12">
        @if($tournaments->isEmpty())
        <div class="card">
            <div class="empty-state py-5">
                <i class="bi bi-bar-chart"></i>
                <p>No active tournaments</p>
            </div>
        </div>
        @else
        <div class="row g-3">
            @foreach($tournaments as $tournament)
            <div class="col-md-6 col-lg-4">
                <div class="tournament-card h-100">
                    <div class="card-accent accent-{{ $tournament->status }}"></div>
                    <div class="p-3">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <span class="badge badge-{{ $tournament->sport->type ?? 'sports' }}">{{ $tournament->sport->name ?? 'Unknown' }}</span>
                            <span class="badge badge-{{ $tournament->status }}">{{ ucfirst($tournament->status) }}</span>
                        </div>
                        
                        <h5 class="mb-1">{{ $tournament->name }}</h5>
                        <p class="text-muted small mb-2">
                            {{ $tournament->start_date->format('M d') }} - {{ $tournament->end_date->format('M d, Y') }}
                        </p>

                        <div class="d-flex gap-3 mb-3 text-sm">
                            <span class="text-muted"><i class="bi bi-people me-1"></i>{{ $tournament->teams->count() }} teams</span>
                            <span class="text-muted"><i class="bi bi-check-circle me-1"></i>{{ $tournament->completed_matches }}/{{ $tournament->total_matches }} matches</span>
                        </div>

                        @if($tournament->completed_matches > 0)
                        <div class="progress mb-3" style="height:6px;">
                            @php $pct = $tournament->total_matches > 0 ? ($tournament->completed_matches / $tournament->total_matches) * 100 : 0; @endphp
                            <div class="progress-bar bg-success" style="width:{{ $pct }}%"></div>
                        </div>
                        @endif

                        <div class="d-flex gap-2">
                            <a href="{{ route('tournaments.standings', $tournament) }}" class="btn btn-sm btn-primary w-100">
                                <i class="bi bi-bar-chart-fill me-1"></i>Standings
                            </a>
                            <a href="{{ route('tournaments.matches', $tournament) }}" class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-calendar-event"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-4">
            {{ $tournaments->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
