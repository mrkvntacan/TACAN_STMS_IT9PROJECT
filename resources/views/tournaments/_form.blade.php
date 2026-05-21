<div class="mb-3">
    <label class="form-label fw-semibold">Tournament Name *</label>
    <input type="text" name="name" value="{{ old('name', $tournament->name ?? '') }}" class="form-control" required>
</div>
<div class="mb-3">
    <label class="form-label fw-semibold">Sport *</label>
    <select name="sport_id" class="form-select" required>
        <option value="">— Select —</option>
        @foreach($sports as $s)
            <option value="{{ $s->id }}" {{ old('sport_id', $tournament->sport_id ?? '') == $s->id ? 'selected' : '' }}>
                {{ $s->name }} ({{ ucfirst($s->type) }})
            </option>
        @endforeach
    </select>
</div>
<div class="row g-3 mb-3">
    <div class="col-md-6">
        <label class="form-label fw-semibold">Start Date *</label>
        <input type="date" name="start_date" value="{{ old('start_date', isset($tournament) ? $tournament->start_date->format('Y-m-d') : '') }}" class="form-control" required>
    </div>
    <div class="col-md-6">
        <label class="form-label fw-semibold">End Date *</label>
        <input type="date" name="end_date" value="{{ old('end_date', isset($tournament) ? $tournament->end_date->format('Y-m-d') : '') }}" class="form-control" required>
    </div>
</div>
<div class="mb-3">
    <label class="form-label fw-semibold">Max Teams *</label>
    <input type="number" name="max_teams" value="{{ old('max_teams', $tournament->max_teams ?? 8) }}" class="form-control" min="2" max="64" required>
</div>
@if(isset($isEdit) && $isEdit)
<div class="mb-3">
    <label class="form-label fw-semibold">Status</label>
    <select name="status" class="form-select">
        @foreach(['upcoming','ongoing','completed','cancelled'] as $s)
            <option value="{{ $s }}" {{ old('status', $tournament->status ?? 'upcoming') === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
        @endforeach
    </select>
</div>
@endif
<div class="mb-3">
    <label class="form-label fw-semibold">Description</label>
    <textarea name="description" class="form-control" rows="3">{{ old('description', $tournament->description ?? '') }}</textarea>
</div>

{{-- Prize Pool Section --}}
<div class="card mb-3" style="border:1px solid #e2e8f0;">
    <div class="card-header" style="background:#f8fafc;">
        <strong><i class="bi bi-trophy me-2"></i>Prize Pool</strong>
    </div>
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label fw-semibold"><i class="bi bi-trophy-fill text-warning me-1"></i>Champion Prize</label>
                <select name="champion_prize_id" class="form-select">
                    <option value="">— No Prize —</option>
                    @foreach($prizes as $prize)
                        <option value="{{ $prize->id }}" {{ old('champion_prize_id', $tournament->champion_prize_id ?? '') == $prize->id ? 'selected' : '' }}>
                            {{ $prize->name }} @if($prize->type === 'cash' && $prize->value)- ₱{{ number_format($prize->value, 2) }}@endif
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold"><i class="bi bi-medal text-secondary me-1"></i>1st Runner-up</label>
                <select name="first_runner_up_prize_id" class="form-select">
                    <option value="">— No Prize —</option>
                    @foreach($prizes as $prize)
                        <option value="{{ $prize->id }}" {{ old('first_runner_up_prize_id', $tournament->first_runner_up_prize_id ?? '') == $prize->id ? 'selected' : '' }}>
                            {{ $prize->name }} @if($prize->type === 'cash' && $prize->value)- ₱{{ number_format($prize->value, 2) }}@endif
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold"><i class="bi bi-medal text-bronze me-1"></i>2nd Runner-up</label>
                <select name="second_runner_up_prize_id" class="form-select">
                    <option value="">— No Prize —</option>
                    @foreach($prizes as $prize)
                        <option value="{{ $prize->id }}" {{ old('second_runner_up_prize_id', $tournament->second_runner_up_prize_id ?? '') == $prize->id ? 'selected' : '' }}>
                            {{ $prize->name }} @if($prize->type === 'cash' && $prize->value)- ₱{{ number_format($prize->value, 2) }}@endif
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold"><i class="bi bi-award text-info me-1"></i>3rd Runner-up</label>
                <select name="third_runner_up_prize_id" class="form-select">
                    <option value="">— No Prize —</option>
                    @foreach($prizes as $prize)
                        <option value="{{ $prize->id }}" {{ old('third_runner_up_prize_id', $tournament->third_runner_up_prize_id ?? '') == $prize->id ? 'selected' : '' }}>
                            {{ $prize->name }} @if($prize->type === 'cash' && $prize->value)- ₱{{ number_format($prize->value, 2) }}@endif
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold"><i class="bi bi-gift text-success me-1"></i>Consolation Prize</label>
                <select name="consolation_prize_id" class="form-select">
                    <option value="">— No Prize —</option>
                    @foreach($prizes as $prize)
                        <option value="{{ $prize->id }}" {{ old('consolation_prize_id', $tournament->consolation_prize_id ?? '') == $prize->id ? 'selected' : '' }}>
                            {{ $prize->name }} @if($prize->type === 'cash' && $prize->value)- ₱{{ number_format($prize->value, 2) }}@endif
                        </option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>
</div>

{{-- Bracket Configuration --}}
<div class="card mb-3" style="border:1px solid #e2e8f0;">
    <div class="card-header" style="background:#f8fafc;">
        <strong><i class="bi bi-diagram-3 me-2"></i>Bracket Configuration</strong>
    </div>
    <div class="card-body">
        <div class="mb-3">
            <label class="form-label fw-semibold">Bracket Type</label>
            <select name="bracket_type" id="bracket_type" class="form-select">
                <option value="single_elimination" {{ old('bracket_type', $tournament->bracket_type ?? 'single_elimination') === 'single_elimination' ? 'selected' : '' }}>Single Elimination</option>
                <option value="double_elimination" {{ old('bracket_type', $tournament->bracket_type ?? '') === 'double_elimination' ? 'selected' : '' }}>Double Elimination</option>
                <option value="round_robin" {{ old('bracket_type', $tournament->bracket_type ?? '') === 'round_robin' ? 'selected' : '' }}>Round Robin</option>
                <option value="custom" {{ old('bracket_type', $tournament->bracket_type ?? '') === 'custom' ? 'selected' : '' }}>Custom</option>
            </select>
        </div>

        <div class="row g-3" id="bracket_stages">
            <div class="col-6 col-md-4">
                <div class="form-check">
                    <input type="checkbox" name="has_quarterfinals" id="has_quarterfinals" value="1" class="form-check-input" {{ old('has_quarterfinals', $tournament->has_quarterfinals ?? false) ? 'checked' : '' }}>
                    <label class="form-check-label" for="has_quarterfinals">Quarterfinals</label>
                </div>
            </div>
            <div class="col-6 col-md-4">
                <div class="form-check">
                    <input type="checkbox" name="has_semifinals" id="has_semifinals" value="1" class="form-check-input" {{ old('has_semifinals', $tournament->has_semifinals ?? true) ? 'checked' : '' }}>
                    <label class="form-check-label" for="has_semifinals">Semi-finals</label>
                </div>
            </div>
            <div class="col-6 col-md-4">
                <div class="form-check">
                    <input type="checkbox" name="has_finals" id="has_finals" value="1" class="form-check-input" {{ old('has_finals', $tournament->has_finals ?? true) ? 'checked' : '' }}>
                    <label class="form-check-label" for="has_finals">Finals</label>
                </div>
            </div>
            <div class="col-6 col-md-4">
                <div class="form-check">
                    <input type="checkbox" name="has_upper_bracket" id="has_upper_bracket" value="1" class="form-check-input" {{ old('has_upper_bracket', $tournament->has_upper_bracket ?? false) ? 'checked' : '' }}>
                    <label class="form-check-label" for="has_upper_bracket">Upper Bracket</label>
                </div>
            </div>
            <div class="col-6 col-md-4">
                <div class="form-check">
                    <input type="checkbox" name="has_lower_bracket" id="has_lower_bracket" value="1" class="form-check-input" {{ old('has_lower_bracket', $tournament->has_lower_bracket ?? false) ? 'checked' : '' }}>
                    <label class="form-check-label" for="has_lower_bracket">Lower Bracket</label>
                </div>
            </div>
        </div>
    </div>
</div>

