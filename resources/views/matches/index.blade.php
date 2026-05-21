@extends('layouts.app')
@section('title', $tournament->name . ' — Matches')
@section('content')

<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('tournaments.index') }}">Tournaments</a></li>
        <li class="breadcrumb-item"><a href="{{ route('tournaments.show', $tournament) }}">{{ $tournament->name }}</a></li>
        <li class="breadcrumb-item active">Matches</li>
    </ol>
</nav>

<div class="d-flex align-items-center gap-3 mb-4 flex-wrap">
    <a href="{{ route('tournaments.show', $tournament) }}" class="btn btn-outline-secondary btn-sm btn-icon"><i class="bi bi-arrow-left"></i></a>
    <div>
        <h1 class="page-title">{{ $tournament->name }}</h1>
        <p class="text-muted mb-0" style="font-size:.875rem;">Match Schedule & Results
            @if($matches->count()) · {{ $matches->where('status','completed')->count() }} completed, {{ $matches->whereIn('status',['scheduled','ongoing'])->count() }} remaining @endif
        </p>
    </div>
    <div class="ms-auto d-flex gap-2">
        <a href="{{ route('tournaments.standings', $tournament) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-bar-chart-fill me-1"></i>Standings</a>
    </div>
</div>

@if($matches->count())
@php $total=$matches->count();$completed=$matches->where('status','completed')->count();$pct=$total>0?round(($completed/$total)*100):0; @endphp
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3"><div class="card text-center p-3"><div style="font-size:1.5rem;">📋</div><div class="fw-bold mt-1" style="font-size:1.4rem;color:var(--navy);">{{ $total }}</div><div style="font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:var(--slate);">Total</div></div></div>
    <div class="col-6 col-md-3"><div class="card text-center p-3" style="border-color:#a7f3d0;"><div style="font-size:1.5rem;">✅</div><div class="fw-bold mt-1" style="font-size:1.4rem;color:var(--green);">{{ $completed }}</div><div style="font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:var(--slate);">Completed</div></div></div>
    <div class="col-6 col-md-3"><div class="card text-center p-3" style="border-color:#fde68a;"><div style="font-size:1.5rem;">⚡</div><div class="fw-bold mt-1" style="font-size:1.4rem;color:#d97706;">{{ $matches->where('status','ongoing')->count() }}</div><div style="font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:var(--slate);">Ongoing</div></div></div>
    <div class="col-6 col-md-3"><div class="card text-center p-3"><div style="font-size:1.5rem;">📅</div><div class="fw-bold mt-1" style="font-size:1.4rem;color:var(--blue);">{{ $matches->where('status','scheduled')->count() }}</div><div style="font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:var(--slate);">Scheduled</div></div></div>
</div>
<div class="mb-4">
    <div class="d-flex justify-content-between mb-1" style="font-size:.78rem;color:var(--slate);"><span>Progress</span><span class="fw-semibold">{{ $pct }}% complete</span></div>
    <div style="height:8px;background:#f1f5f9;border-radius:4px;overflow:hidden;"><div style="height:100%;width:{{ $pct }}%;background:linear-gradient(90deg,var(--green),#34d399);border-radius:4px;"></div></div>
</div>
@endif

@if(auth()->user()->isAdmin())
<div class="card mb-4">
    <div class="card-header"><h6 class="fw-bold mb-0"><i class="bi bi-plus-circle me-2" style="color:var(--green);"></i>Schedule a Match</h6></div>
    <div class="card-body">
        @php $approvedTeams=$tournament->teams()->wherePivot('status','approved')->get(); @endphp
        @if($approvedTeams->isEmpty())
        <div class="alert alert-warning mb-0"><i class="bi bi-exclamation-triangle me-2"></i>No approved teams yet. Approve team registrations first.</div>
        @else
        <form method="POST" action="{{ route('tournaments.matches.store', $tournament) }}">
            @csrf
            <div class="row g-2 align-items-end">
                <div class="col-md-2"><label class="form-label">Team A *</label><select name="team_a_id" class="form-select form-select-sm" required><option value="">Select</option>@foreach($approvedTeams as $t)<option value="{{ $t->id }}">{{ $t->name }}</option>@endforeach</select></div>
                <div class="col-md-2"><label class="form-label">Team B *</label><select name="team_b_id" class="form-select form-select-sm" required><option value="">Select</option>@foreach($approvedTeams as $t)<option value="{{ $t->id }}">{{ $t->name }}</option>@endforeach</select></div>
                <div class="col-md-1"><label class="form-label">Round *</label><input type="number" name="round" value="{{ ($matches->max('round')??0)+1 }}" min="1" class="form-control form-control-sm" required></div>
                <div class="col-md-2"><label class="form-label">Date & Time</label><input type="datetime-local" name="scheduled_at" class="form-control form-control-sm" min="{{ now()->format('Y-m-d\TH:i') }}"></div>
                <div class="col-md-3"><label class="form-label">Venue</label><select name="venue_id" class="form-select form-select-sm"><option value="">— None —</option>@foreach($venues as $v)<option value="{{ $v->id }}">{{ $v->name }}</option>@endforeach</select></div>
                <div class="col-md-1"><button type="submit" class="btn btn-primary btn-sm w-100"><i class="bi bi-plus-lg"></i></button></div>
            </div>
        </form>
        @endif
    </div>
</div>
@endif

@if($matches->isEmpty())
<div class="card"><div class="empty-state"><i class="bi bi-calendar-x"></i><p class="fw-semibold mb-1" style="color:var(--navy);">No matches yet</p><p>@if(auth()->user()->isAdmin())Generate a bracket or add matches manually above.@else Check back once the organizer schedules matches.@endif</p></div></div>
@else
@foreach($matches->groupBy('round') as $round=>$roundMatches)
<div class="mb-4">
    <div class="d-flex align-items-center gap-2 mb-3">
        <span class="fw-bold" style="color:var(--navy);font-size:.95rem;">Round {{ $round }}</span>
        <span class="badge" style="background:#f1f5f9;color:var(--slate);">{{ $roundMatches->count() }} match(es)</span>
    </div>
    <div class="card">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead><tr><th>Match</th><th class="text-center">Score</th><th>Venue</th><th>Scheduled</th><th>Status</th>@if(auth()->user()->isAdmin())<th>Actions</th>@endif</tr></thead>
                <tbody>
                    @foreach($roundMatches as $m)
                    <tr style="{{ $m->status==='ongoing'?'background:#f0fdf4;':'' }}">
                        <td>
                            <div class="fw-semibold" style="color:var(--navy);">{{ $m->teamA->name }} <span class="text-muted" style="font-weight:400;">vs</span> {{ $m->teamB->name }}</div>
                        </td>
                        <td class="text-center">
                            @if(in_array($m->status, ['completed', 'ongoing']))
                            <div class="fw-bold" style="color:var(--navy);font-size:1.05rem;">{{ $m->score_a ?? 0 }} – {{ $m->score_b ?? 0 }}</div>
                            @if($m->status === 'completed' && $m->winner)<div style="font-size:.72rem;color:var(--green);"><i class="bi bi-trophy-fill me-1"></i>{{ $m->winner->name }}</div>@endif
                            @if($m->status === 'ongoing')<div style="font-size:.72rem;color:var(--info);"><i class="bi bi-broadcast me-1"></i>Live</div>@endif
                            @else<span class="text-muted">—</span>@endif
                        </td>
                        <td style="color:var(--slate);font-size:.875rem;">{{ $m->venue->name??'—' }}</td>
                        <td style="color:var(--slate);font-size:.82rem;">{{ $m->scheduled_at?$m->scheduled_at->format('M d, h:i A'):'—' }}</td>
                        <td><span class="badge badge-{{ $m->status }}">{{ ucfirst($m->status) }}</span></td>
                        @if(auth()->user()->isAdmin())
                        <td>
                            <div class="d-flex gap-1">
                                <button class="btn btn-sm btn-outline-secondary btn-icon" data-bs-toggle="modal" data-bs-target="#editMatch{{ $m->id }}" title="Edit"><i class="bi bi-pencil"></i></button>
                                <form method="POST" action="{{ route('tournaments.matches.destroy',[$tournament,$m]) }}" class="d-inline" onsubmit="return confirm('Delete this match?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger btn-icon" title="Delete"><i class="bi bi-trash"></i></button></form>
                            </div>
                        </td>
                        @endif
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

@if(auth()->user()->isAdmin())
@foreach($roundMatches as $m)
<div class="modal fade" id="editMatch{{ $m->id }}" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius:var(--radius);border:none;box-shadow:0 20px 60px rgba(0,0,0,.15);">
            <form method="POST" action="{{ route('tournaments.matches.update',[$tournament,$m]) }}">
                @csrf @method('PUT')
                <div class="modal-header" style="border-bottom:1px solid #f1f5f9;">
                    <div><h5 class="modal-title fw-bold" style="color:var(--navy);">{{ $m->teamA->name }} vs {{ $m->teamB->name }}</h5><div style="font-size:.78rem;color:var(--slate);">Round {{ $m->round }}</div></div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="p-3 rounded mb-3" style="background:#f8fafc;border:1.5px solid #e2e8f0;">
                        <div class="section-label mb-2">Score</div>
                        <div class="row g-3">
                            <div class="col-6"><label class="form-label">{{ $m->teamA->name }}</label><input type="number" name="score_a" value="{{ $m->score_a }}" class="form-control text-center fw-bold" min="0" placeholder="0" style="font-size:1.5rem;"></div>
                            <div class="col-6"><label class="form-label">{{ $m->teamB->name }}</label><input type="number" name="score_b" value="{{ $m->score_b }}" class="form-control text-center fw-bold" min="0" placeholder="0" style="font-size:1.5rem;"></div>
                        </div>
                    </div>
                    <div class="row g-3">
                        <div class="col-6"><label class="form-label">Status</label><select name="status" class="form-select status-select" data-match-id="{{ $m->id }}">@foreach(['scheduled','ongoing','completed','cancelled'] as $s)<option value="{{ $s }}" {{ $m->status===$s?'selected':'' }}>{{ ucfirst($s) }}</option>@endforeach</select></div>
                        <div class="col-6"><label class="form-label">Scheduled At</label><input type="datetime-local" name="scheduled_at" id="scheduled_at_{{ $m->id }}" value="{{ $m->scheduled_at?$m->scheduled_at->format('Y-m-d\TH:i'):'' }}" class="form-control" min="{{ now()->format('Y-m-d\TH:i') }}" {{ in_array($m->status, ['completed','cancelled'])?'disabled':'' }}></div>
                        <div class="col-12"><label class="form-label">Venue</label><select name="venue_id" id="venue_{{ $m->id }}" class="form-select" {{ in_array($m->status, ['completed','cancelled'])?'disabled':'' }}><option value="">— None —</option>@foreach($venues as $v)<option value="{{ $v->id }}" {{ $m->venue_id==$v->id?'selected':'' }}>{{ $v->name }}</option>@endforeach</select></div>
                        <div class="col-12"><label class="form-label">Notes</label><textarea name="notes" class="form-control" rows="2" placeholder="Optional notes...">{{ $m->notes }}</textarea></div>
                    </div>
                </div>
                <div class="modal-footer" style="border-top:1px solid #f1f5f9;">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Save Result</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach
@endif
@endforeach
@endif

{{-- Error Modal --}}
<div class="modal fade" id="errorModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius:var(--radius);border:none;box-shadow:0 20px 60px rgba(0,0,0,.15);">
            <div class="modal-header" style="border-bottom:1px solid #f1f5f9;background:#fee2e2;">
                <h5 class="modal-title fw-bold" style="color:#991b1b;"><i class="bi bi-exclamation-triangle-fill me-2"></i>Error</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body py-4">
                <p id="errorModalMessage" class="mb-0" style="color:var(--slate);"></p>
            </div>
            <div class="modal-footer" style="border-top:1px solid #f1f5f9;">
                <button type="button" class="btn btn-danger" data-bs-dismiss="modal"><i class="bi bi-check-lg me-1"></i>OK</button>
            </div>
        </div>
    </div>
</div>

<script>
// Error modal function
function showError(message) {
    document.getElementById('errorModalMessage').textContent = message;
    const modal = new bootstrap.Modal(document.getElementById('errorModal'));
    modal.show();
}

document.querySelectorAll('.status-select').forEach(select => {
    // Store original status to prevent invalid transitions
    const originalStatus = select.value;
    const finalStatuses = ['completed', 'cancelled'];

    select.addEventListener('change', function() {
        const matchId = this.getAttribute('data-match-id');
        const newStatus = this.value;
        const scheduledInput = document.getElementById('scheduled_at_' + matchId);
        const venueSelect = document.getElementById('venue_' + matchId);

        // Prevent changing from final statuses
        if (finalStatuses.includes(originalStatus) && originalStatus !== newStatus) {
            showError('Cannot change status from "' + originalStatus + '" to "' + newStatus + '". ' + originalStatus + ' matches are final.');
            this.value = originalStatus;
            return;
        }

        // Warn for future dates but don't block (timezone/clock issues)
        if ((newStatus === 'completed' || newStatus === 'ongoing') && scheduledInput && scheduledInput.value) {
            const scheduledDate = new Date(scheduledInput.value);
            const now = new Date();
            // Add 1 minute buffer to account for clock differences
            const bufferedNow = new Date(now.getTime() + 60000);
            if (scheduledDate > bufferedNow) {
                const action = newStatus === 'completed' ? 'complete' : 'start';
                // Show warning but don't block - server will do final validation
                if (!confirm('Warning: This match is scheduled for ' + scheduledDate.toLocaleString() + '. Are you sure you want to ' + action + ' it now?')) {
                    this.value = originalStatus;
                    return;
                }
            }
        }

        // Require scheduled_at for ongoing matches
        if (newStatus === 'ongoing') {
            const hasScheduledDate = scheduledInput && scheduledInput.value;
            if (!hasScheduledDate) {
                showError('A scheduled date/time is required to start a match.');
                this.value = originalStatus;
                return;
            }
        }

        // Disable scheduled_at and venue for completed/cancelled matches
        const isCompleted = newStatus === 'completed';
        const isCancelled = newStatus === 'cancelled';
        const shouldDisable = isCompleted || isCancelled;

        if (scheduledInput) {
            scheduledInput.disabled = shouldDisable;
            scheduledInput.classList.toggle('bg-light', shouldDisable);
        }
        if (venueSelect) {
            venueSelect.disabled = shouldDisable;
            venueSelect.classList.toggle('bg-light', shouldDisable);
        }
    });
});
</script>
@endsection
