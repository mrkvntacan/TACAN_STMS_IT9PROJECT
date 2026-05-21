@extends('layouts.app')
@section('title','Venues')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="page-title">Venues</h1>
        <p class="text-muted mb-0" style="font-size:.875rem;">{{ $venues->count() }} venue(s)</p>
    </div>
</div>

<div class="row g-4">
    @if(auth()->user()->isAdmin())
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h6 class="fw-bold mb-0"><i class="bi bi-plus-circle me-2 text-success"></i>Add Venue</h6>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('venues.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Name *</label>
                        <input type="text" name="name" value="{{ old('name') }}" class="form-control" placeholder="e.g. Main Gymnasium" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Location</label>
                        <input type="text" name="location" value="{{ old('location') }}" class="form-control" placeholder="e.g. Building A">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Capacity</label>
                        <input type="number" name="capacity" value="{{ old('capacity') }}" class="form-control" placeholder="e.g. 500" min="1">
                    </div>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-plus-lg"></i> Add Venue
                    </button>
                </form>
            </div>
        </div>
    </div>
    @endif

    <div class="{{ auth()->user()->isAdmin() ? 'col-md-8' : 'col-12' }}">
        <div class="card">
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th>#</th><th>Name</th><th>Location</th><th>Capacity</th><th>Matches</th>
                            @if(auth()->user()->isAdmin())<th></th>@endif
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($venues as $i => $v)
                        <tr>
                            <td class="text-muted" style="font-size:.8rem;">{{ $i+1 }}</td>
                            <td class="fw-semibold" style="color:var(--navy);">{{ $v->name }}</td>
                            <td style="color:var(--slate);font-size:.875rem;">{{ $v->location ?? '—' }}</td>
                            <td style="font-size:.875rem;">{{ $v->capacity ? number_format($v->capacity) : '—' }}</td>
                            <td>
                                <span class="badge" style="background:#f1f5f9;color:var(--slate);">{{ $v->matches_count }}</span>
                            </td>
                            @if(auth()->user()->isAdmin())
                            <td>
                                <div class="d-flex gap-1">
                                    <button class="btn btn-sm btn-outline-secondary btn-icon" data-bs-toggle="modal" data-bs-target="#editVenue{{ $v->id }}" title="Edit"><i class="bi bi-pencil"></i></button>
                                    <form method="POST" action="{{ route('venues.destroy', $v) }}" onsubmit="return confirm('Delete?')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger btn-icon"><i class="bi bi-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                            @endif
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6">
                                <div class="empty-state">
                                    <i class="bi bi-geo-alt"></i>
                                    <p>No venues yet.</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- Edit Venue Modals --}}
@if(auth()->user()->isAdmin())
@foreach($venues as $v)
<div class="modal fade" id="editVenue{{ $v->id }}" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius:14px;border:none;box-shadow:0 20px 60px rgba(0,0,0,.15);">
            <form method="POST" action="{{ route('venues.update', $v) }}">
                @csrf @method('PUT')
                <div class="modal-header" style="border-bottom:1px solid #f1f5f9;">
                    <h5 class="modal-title fw-bold" style="color:var(--navy);">Edit Venue</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Name *</label>
                        <input type="text" name="name" value="{{ $v->name }}" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Location</label>
                        <input type="text" name="location" value="{{ $v->location }}" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Capacity</label>
                        <input type="number" name="capacity" value="{{ $v->capacity }}" class="form-control" min="1">
                    </div>
                </div>
                <div class="modal-footer" style="border-top:1px solid #f1f5f9;">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach
@endif

@endsection
