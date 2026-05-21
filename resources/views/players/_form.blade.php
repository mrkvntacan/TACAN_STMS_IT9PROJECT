<div class="mb-3">
    <label class="form-label fw-semibold">Name *</label>
    <input type="text" name="name" value="{{ old('name', $player->name ?? '') }}" class="form-control" required>
</div>
<div class="row g-3 mb-3">
    <div class="col-md-6">
        <label class="form-label fw-semibold">Position</label>
        <input type="text" name="position" value="{{ old('position', $player->position ?? '') }}" class="form-control" placeholder="e.g. Point Guard">
    </div>
    <div class="col-md-6">
        <label class="form-label fw-semibold">Jersey #</label>
        <input type="number" name="jersey_number" value="{{ old('jersey_number', $player->jersey_number ?? '') }}" class="form-control" min="0" max="999">
    </div>
</div>
<div class="mb-3">
    <label class="form-label fw-semibold">Status *</label>
    <select name="status" class="form-select" required>
        @foreach(['active','injured','suspended'] as $s)
            <option value="{{ $s }}" {{ old('status', $player->status ?? 'active') === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
        @endforeach
    </select>
</div>
