@extends("layouts.app")

@section("title", "Create Team - STMS")

@section("content")
<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="card">
            <div class="card-header">
                <strong><i class="bi bi-shield-fill me-2" style="color:var(--cp);"></i>Create Your Team</strong>
            </div>
            <div class="card-body">
                @if(!$sport)
                <div class="alert alert-warning mb-4">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    <strong>No sport category assigned!</strong>
                    <p class="mb-0">Your account doesn't have a sport category. Please contact an administrator or re-register with a sport selection.</p>
                </div>
                @else
                <div class="alert alert-info mb-4">
                    <i class="bi bi-info-circle-fill me-2"></i>
                    You are creating a team in the <strong>{{ $sport->name }}</strong> category.
                    <br><small class="text-muted">Note: You can only create one team as a manager.</small>
                </div>
                @endif

                <form action="{{ route('manager.team.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Team Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" 
                               value="{{ old('name') }}" placeholder="Enter team name" required>
                        @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Coach</label>
                        <input type="text" name="coach" class="form-control @error('coach') is-invalid @enderror" 
                               value="{{ old('coach') }}" placeholder="Enter coach name (optional)">
                        @error('coach')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control @error('description') is-invalid @enderror" 
                                  rows="3" placeholder="Brief description of your team (optional)">{{ old('description') }}</textarea>
                        @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <input type="hidden" name="sport_id" value="{{ $sport->id ?? auth()->user()->sport_id }}">

                    {{-- Players Section --}}
                    <hr class="my-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <label class="form-label mb-0"><i class="bi bi-people me-2"></i>Team Players</label>
                        <button type="button" class="btn btn-sm btn-outline-primary" onclick="addPlayerRow()">
                            <i class="bi bi-plus-lg me-1"></i>Add Player
                        </button>
                    </div>
                    <div id="players-container">
                        {{-- Player rows will be added here dynamically --}}
                    </div>
                    @error('players')<div class="text-danger small mt-2">{{ $message }}</div>@enderror

                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg me-1"></i>Create Team & Players
                        </button>
                        <a href="{{ route('home') }}" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
let playerCount = 0;

function addPlayerRow() {
    playerCount++;
    const container = document.getElementById('players-container');
    const row = document.createElement('div');
    row.className = 'player-row mb-3 p-3 border rounded';
    row.id = `player-row-${playerCount}`;
    row.innerHTML = `
        <div class="d-flex justify-content-between mb-2">
            <span class="text-muted small">Player #${playerCount}</span>
            <button type="button" class="btn btn-sm btn-outline-danger" onclick="removePlayerRow(${playerCount})">
                <i class="bi bi-trash"></i>
            </button>
        </div>
        <div class="row g-2">
            <div class="col-md-4">
                <input type="text" name="players[${playerCount}][name]" class="form-control form-control-sm" 
                       placeholder="Full Name *" required>
            </div>
            <div class="col-md-3">
                <input type="text" name="players[${playerCount}][jersey_number]" class="form-control form-control-sm" 
                       placeholder="Jersey #">
            </div>
            <div class="col-md-3">
                <input type="text" name="players[${playerCount}][position]" class="form-control form-control-sm" 
                       placeholder="Position">
            </div>
            <div class="col-md-2">
                <select name="players[${playerCount}][status]" class="form-select form-select-sm">
                    <option value="active">Active</option>
                    <option value="injured">Injured</option>
                    <option value="substitute">Sub</option>
                </select>
            </div>
        </div>
    `;
    container.appendChild(row);
}

function removePlayerRow(id) {
    const row = document.getElementById(`player-row-${id}`);
    if (row) row.remove();
}

// Add one player row by default
addPlayerRow();
</script>
@endsection
