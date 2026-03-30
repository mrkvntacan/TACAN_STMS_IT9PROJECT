{{-- Reusable team form fields --}}
<div class="row g-3">

    <div class="col-12">
        <label for="name" class="form-label fw-semibold">Team Name <span class="text-danger">*</span></label>
        <input type="text" name="name" id="name"
               value="{{ old('name', $team->name ?? '') }}"
               placeholder="e.g. Golden Eagles"
               class="form-control @error('name') is-invalid @enderror">
        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="sport" class="form-label fw-semibold">Sport <span class="text-danger">*</span></label>
        <input type="text" name="sport" id="sport"
               value="{{ old('sport', $team->sport ?? '') }}"
               placeholder="e.g. Basketball"
               class="form-control @error('sport') is-invalid @enderror">
        @error('sport') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="coach" class="form-label fw-semibold">Head Coach <span class="text-danger">*</span></label>
        <input type="text" name="coach" id="coach"
               value="{{ old('coach', $team->coach ?? '') }}"
               placeholder="e.g. John Santos"
               class="form-control @error('coach') is-invalid @enderror">
        @error('coach') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="players_count" class="form-label fw-semibold">Number of Players <span class="text-danger">*</span></label>
        <input type="number" name="players_count" id="players_count" min="1"
               value="{{ old('players_count', $team->players_count ?? '') }}"
               placeholder="e.g. 12"
               class="form-control @error('players_count') is-invalid @enderror">
        @error('players_count') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="status" class="form-label fw-semibold">Status <span class="text-danger">*</span></label>
        <select name="status" id="status"
                class="form-select @error('status') is-invalid @enderror">
            <option value="Active"   {{ old('status', $team->status ?? 'Active') === 'Active'   ? 'selected' : '' }}>Active</option>
            <option value="Inactive" {{ old('status', $team->status ?? '')        === 'Inactive' ? 'selected' : '' }}>Inactive</option>
        </select>
        @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

</div>
