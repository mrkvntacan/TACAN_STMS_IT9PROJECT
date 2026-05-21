<div class="mb-3">
    <label class="form-label fw-semibold">Team Name *</label>
    <input type="text" name="name" value="{{ old('name', $team->name ?? '') }}" class="form-control" required>
</div>
<div class="row g-3 mb-3">
    <div class="col-md-6">
        <label class="form-label fw-semibold">Sport *</label>
        <select name="sport_id" class="form-select" required>
            <option value="">— Select —</option>
            @foreach($sports as $s)
                <option value="{{ $s->id }}" {{ old('sport_id', $team->sport_id ?? '') == $s->id ? 'selected' : '' }}>
                    {{ $s->name }} ({{ ucfirst($s->type) }})
                </option>
            @endforeach
        </select>
    </div>
    <div class="col-md-6">
        <label class="form-label fw-semibold">Status *</label>
        <select name="status" class="form-select" required>
            <option value="active"   {{ old('status', $team->status ?? 'active') === 'active'   ? 'selected' : '' }}>Active</option>
            <option value="inactive" {{ old('status', $team->status ?? '') === 'inactive' ? 'selected' : '' }}>Inactive</option>
        </select>
    </div>
</div>
<div class="row g-3 mb-3">
    <div class="col-md-6">
        <label class="form-label fw-semibold">Coach</label>
        <input type="text" name="coach" value="{{ old('coach', $team->coach ?? '') }}" class="form-control">
    </div>
    <div class="col-md-6">
        <label class="form-label fw-semibold">Team Manager</label>
        <select name="manager_id" class="form-select">
            <option value="">— None —</option>
            @foreach($managers as $m)
                <option value="{{ $m->id }}" {{ old('manager_id', $team->manager_id ?? '') == $m->id ? 'selected' : '' }}>{{ $m->name }}</option>
            @endforeach
        </select>
    </div>
</div>
<div class="mb-3">
    <label class="form-label fw-semibold">Description</label>
    <textarea name="description" class="form-control" rows="2">{{ old('description', $team->description ?? '') }}</textarea>
</div>
