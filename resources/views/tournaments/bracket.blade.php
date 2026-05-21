@extends('layouts.app')

@section('title', $tournament->name . ' - Bracket')

@section('content')
<div class="container-fluid">
    {{-- Header --}}
    <div class="d-flex align-items-center gap-3 mb-4">
        <a href="{{ route('tournaments.show', $tournament) }}" class="btn btn-outline-secondary btn-sm btn-icon">
            <i class="bi bi-arrow-left"></i>
        </a>
        <div>
            <h1 class="page-title mb-0">{{ $tournament->name }}</h1>
            <p class="text-muted mb-0">
                <i class="bi bi-trophy me-1"></i> 
                {{ ucfirst(str_replace('_', ' ', $tournament->bracket_type ?? 'single_elimination')) }} Bracket
                @if($tournament->has_quarterfinals)
                    • Quarterfinals
                @endif
                @if($tournament->has_semifinals)
                    • Semifinals
                @endif
                @if($tournament->has_finals)
                    • Finals
                @endif
            </p>
        </div>
    </div>

    {{-- Prize Pool Display --}}
    @if($tournament->championPrize || $tournament->firstRunnerUpPrize || $tournament->secondRunnerUpPrize || $tournament->thirdRunnerUpPrize || $tournament->consolationPrize)
    <div class="card mb-4 border-warning">
        <div class="card-header bg-warning-subtle">
            <h5 class="mb-0"><i class="bi bi-trophy-fill text-warning me-2"></i>Prize Pool</h5>
        </div>
        <div class="card-body">
            {{-- Prize Distribution --}}
            <div class="row g-2">
                @if($tournament->championPrize)
                <div class="col-6 col-md">
                    <div class="text-center p-2 bg-warning-subtle rounded">
                        <i class="bi bi-trophy-fill text-warning"></i>
                        <small class="d-block text-muted">Champion</small>
                        <strong class="small">{{ $tournament->championPrize->display_value }}</strong>
                    </div>
                </div>
                @endif
                @if($tournament->firstRunnerUpPrize)
                <div class="col-6 col-md">
                    <div class="text-center p-2 bg-secondary-subtle rounded">
                        <i class="bi bi-medal text-secondary"></i>
                        <small class="d-block text-muted">1st Runner-up</small>
                        <strong class="small">{{ $tournament->firstRunnerUpPrize->display_value }}</strong>
                    </div>
                </div>
                @endif
                @if($tournament->secondRunnerUpPrize)
                <div class="col-6 col-md">
                    <div class="text-center p-2 bg-bronze rounded" style="background:#cd7f32;">
                        <i class="bi bi-medal text-white"></i>
                        <small class="d-block text-white-50">2nd Runner-up</small>
                        <strong class="small text-white">{{ $tournament->secondRunnerUpPrize->display_value }}</strong>
                    </div>
                </div>
                @endif
                @if($tournament->thirdRunnerUpPrize)
                <div class="col-6 col-md">
                    <div class="text-center p-2 bg-info-subtle rounded">
                        <i class="bi bi-award text-info"></i>
                        <small class="d-block text-muted">3rd Runner-up</small>
                        <strong class="small">{{ $tournament->thirdRunnerUpPrize->display_value }}</strong>
                    </div>
                </div>
                @endif
                @if($tournament->consolationPrize)
                <div class="col-6 col-md">
                    <div class="text-center p-2 bg-success-subtle rounded">
                        <i class="bi bi-gift text-success"></i>
                        <small class="d-block text-muted">Consolation</small>
                        <strong class="small">{{ $tournament->consolationPrize->display_value }}</strong>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
    @endif

    {{-- Round Robin Standings --}}
    @if($tournament->bracket_type === 'round_robin' && $standings)
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0"><i class="bi bi-table me-2"></i>Standings</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Rank</th>
                            <th>Team</th>
                            <th class="text-center">P</th>
                            <th class="text-center">W</th>
                            <th class="text-center">L</th>
                            <th class="text-center">D</th>
                            <th class="text-center">Pts</th>
                            <th class="text-center">+/-</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($standings as $index => $standing)
                        <tr>
                            <td>
                                @if($index === 0)
                                    <span class="badge bg-warning">🥇 1st</span>
                                @elseif($index === 1)
                                    <span class="badge bg-secondary">🥈 2nd</span>
                                @elseif($index === 2)
                                    <span class="badge" style="background:#cd7f32;">🥉 3rd</span>
                                @else
                                    <span class="text-muted">#{{ $index + 1 }}</span>
                                @endif
                            </td>
                            <td class="fw-semibold">{{ $standing['team']->name }}</td>
                            <td class="text-center">{{ $standing['played'] }}</td>
                            <td class="text-center text-success">{{ $standing['wins'] }}</td>
                            <td class="text-center text-danger">{{ $standing['losses'] }}</td>
                            <td class="text-center">{{ $standing['draws'] }}</td>
                            <td class="text-center fw-bold">{{ $standing['points'] }}</td>
                            <td class="text-center">
                                <span class="{{ $standing['point_diff'] > 0 ? 'text-success' : ($standing['point_diff'] < 0 ? 'text-danger' : '') }}">
                                    {{ $standing['point_diff'] > 0 ? '+' : '' }}{{ $standing['point_diff'] }}
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endif

    {{-- Bracket Display --}}
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="bi bi-diagram-3 me-2"></i>Tournament Bracket</h5>
            @can('update', $tournament)
            <a href="{{ route('tournaments.matches.index', $tournament) }}" class="btn btn-sm btn-primary">
                <i class="bi bi-pencil me-1"></i>Manage Matches
            </a>
            @endcan
        </div>
        <div class="card-body">
            @if(empty($bracketStructure))
                <div class="text-center py-5">
                    <i class="bi bi-diagram-3 display-1 text-muted"></i>
                    <p class="text-muted mt-3">No bracket generated yet.</p>
                    @can('update', $tournament)
                    <form action="{{ route('tournaments.bracket.generate', $tournament) }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-magic me-1"></i>Generate Bracket
                        </button>
                    </form>
                    @endcan
                </div>
            @else
                {{-- Bracket Rounds --}}
                <div class="bracket-container" style="overflow-x:auto;">
                    <div class="d-flex gap-4" style="min-width:fit-content;">
                        @foreach($bracketStructure as $round => $matches)
                        <div class="bracket-round" style="min-width:250px;">
                            <h6 class="text-center mb-3 text-muted text-uppercase">
                                @if(isset($matches[0]['notes']))
                                    {{ $matches[0]['notes'] }}
                                @else
                                    Round {{ $round }}
                                @endif
                            </h6>
                            
                            <div class="d-flex flex-column gap-3">
                                @foreach($matches as $match)
                                <div class="match-card border rounded {{ $match['status'] === 'completed' ? 'border-success' : ($match['status'] === 'ongoing' ? 'border-warning' : '') }}" 
                                     style="background:#fff;">
                                    {{-- Team A --}}
                                    <div class="d-flex justify-content-between align-items-center p-2 {{ $match['winner'] === $match['team_a'] ? 'bg-success-subtle' : '' }} {{ $match['team_a'] === 'TBD' ? 'text-muted' : '' }}" 
                                         style="border-bottom:1px solid #dee2e6;">
                                        <span class="fw-semibold {{ $match['winner'] === $match['team_a'] ? 'text-success' : '' }}">
                                            {{ $match['team_a'] }}
                                            @if($match['winner'] === $match['team_a'])
                                                <i class="bi bi-check-circle-fill ms-1"></i>
                                            @endif
                                        </span>
                                        @if($match['status'] === 'completed' || $match['status'] === 'ongoing')
                                            <span class="badge bg-dark">{{ $match['score_a'] ?? '-' }}</span>
                                        @endif
                                    </div>
                                    
                                    {{-- Team B --}}
                                    <div class="d-flex justify-content-between align-items-center p-2 {{ $match['winner'] === $match['team_b'] ? 'bg-success-subtle' : '' }} {{ $match['team_b'] === 'TBD' ? 'text-muted' : '' }}">
                                        <span class="fw-semibold {{ $match['winner'] === $match['team_b'] ? 'text-success' : '' }}">
                                            {{ $match['team_b'] }}
                                            @if($match['winner'] === $match['team_b'])
                                                <i class="bi bi-check-circle-fill ms-1"></i>
                                            @endif
                                        </span>
                                        @if($match['status'] === 'completed' || $match['status'] === 'ongoing')
                                            <span class="badge bg-dark">{{ $match['score_b'] ?? '-' }}</span>
                                        @endif
                                    </div>
                                    
                                    {{-- Match Info --}}
                                    @if($match['scheduled_at'])
                                    <div class="px-2 pb-2">
                                        <small class="text-muted">
                                            <i class="bi bi-calendar-event me-1"></i>{{ $match['scheduled_at'] }}
                                        </small>
                                    </div>
                                    @endif
                                    
                                    {{-- Status Badge --}}
                                    <div class="px-2 pb-2">
                                        @if($match['status'] === 'completed')
                                            <span class="badge bg-success">Completed</span>
                                        @elseif($match['status'] === 'ongoing')
                                            <span class="badge bg-warning">Live</span>
                                        @elseif($match['status'] === 'scheduled')
                                            <span class="badge bg-secondary">Scheduled</span>
                                        @endif
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
