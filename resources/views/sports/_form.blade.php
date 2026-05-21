<div class="mb-3">
    <label class="form-label fw-semibold">Name *</label>
    <input type="text" name="name" value="{{ old('name', $sport->name ?? '') }}" class="form-control" required>
</div>
<div class="mb-3">
    <label class="form-label fw-semibold">Type *</label>
    <select name="type" class="form-select" required>
        <option value="sports"  {{ old('type', $sport->type ?? '') === 'sports'  ? 'selected' : '' }}>Sports</option>
        <option value="esports" {{ old('type', $sport->type ?? '') === 'esports' ? 'selected' : '' }}>Esports</option>
    </select>
</div>
<div class="mb-3">
    <label class="form-label fw-semibold">Description</label>
    <textarea name="description" class="form-control" rows="3">{{ old('description', $sport->description ?? '') }}</textarea>
</div>
