@extends('layouts.app')

@section('title', 'Teams — SportsTMS')

@section('content')

{{-- Page Header --}}
<div class="d-flex justify-content-between align-items-start mb-4">
    <div>
        <h2 style="font-size:1.6rem;font-weight:800;color:#111827;margin-bottom:.2rem;">Registered Teams</h2>
        <p class="text-muted mb-0" style="font-size:.9rem;">
            {{ $teams->count() }} team(s) total
            @if(!auth()->user()->isAdmin())
                &nbsp;·&nbsp;<span style="color:#1a56db;"><i class="bi bi-eye-fill me-1"></i>View-only access</span>
            @endif
        </p>
    </div>
    @if(auth()->user()->isAdmin())
        <a href="{{ route('teams.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle-fill me-2"></i>Add Team
        </a>
    @endif
</div>

<div class="card mb-4">
    <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th style="width:50px;">#</th>
                    <th>Team Name</th>
                    <th>Sport</th>
                    <th>Head Coach</th>
                    <th>Players</th>
                    <th>Status</th>
                    @if(auth()->user()->isAdmin())
                        <th style="width:180px;text-align:center;">Actions</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse($teams as $i => $team)
                <tr>
                    <td class="text-muted fw-semibold">{{ $i + 1 }}</td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <span class="d-inline-flex align-items-center justify-content-center rounded-circle fw-bold text-white"
                                  style="width:34px;height:34px;font-size:.75rem;background:linear-gradient(135deg,#1a56db,#3b82f6);flex-shrink:0;">
                                {{ strtoupper(substr($team->name, 0, 2)) }}
                            </span>
                            <span class="fw-semibold" style="color:#111827;">{{ $team->name }}</span>
                        </div>
                    </td>
                    <td>
                        <span class="badge" style="background:#eff6ff;color:#1a56db;border:1px solid #bfdbfe;font-weight:600;">
                            {{ $team->sport }}
                        </span>
                    </td>
                    <td style="color:#374151;">{{ $team->coach }}</td>
                    <td>
                        <span class="fw-semibold" style="color:#374151;">{{ $team->players_count }}</span>
                        <span class="text-muted" style="font-size:.8rem;"> players</span>
                    </td>
                    <td>
                        @if($team->status === 'Active')
                            <span class="badge d-inline-flex align-items-center gap-1"
                                  style="background:#ecfdf5;color:#065f46;border:1px solid #a7f3d0;">
                                <span style="width:6px;height:6px;border-radius:50%;background:#10b981;display:inline-block;"></span>
                                Active
                            </span>
                        @else
                            <span class="badge d-inline-flex align-items-center gap-1"
                                  style="background:#f9fafb;color:#6b7280;border:1px solid #e5e7eb;">
                                <span style="width:6px;height:6px;border-radius:50%;background:#9ca3af;display:inline-block;"></span>
                                Inactive
                            </span>
                        @endif
                    </td>

                    @if(auth()->user()->isAdmin())
                    <td>
                        <div class="d-flex align-items-center justify-content-center gap-2">
                            {{-- Edit Button --}}
                            <a href="{{ route('teams.edit', $team) }}"
                               class="d-inline-flex align-items-center gap-1 text-decoration-none fw-600"
                               style="background:#1a56db;color:#fff;border:none;border-radius:8px;padding:.38rem .85rem;font-size:.8rem;font-weight:600;transition:.2s;"
                               onmouseover="this.style.background='#1e40af';"
                               onmouseout="this.style.background='#1a56db';">
                                <i class="bi bi-pencil-fill" style="font-size:.75rem;"></i> Edit
                            </a>

                            {{-- Delete Button --}}
                            <form action="{{ route('teams.destroy', $team) }}" method="POST"
                                  class="m-0" onsubmit="return confirm('Delete {{ addslashes($team->name) }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="d-inline-flex align-items-center gap-1 fw-semibold"
                                        style="background:#dc2626;color:#fff;border:none;border-radius:8px;padding:.38rem .85rem;font-size:.8rem;font-weight:600;transition:.2s;cursor:pointer;"
                                        onmouseover="this.style.background='#b91c1c';"
                                        onmouseout="this.style.background='#dc2626';">
                                    <i class="bi bi-trash-fill" style="font-size:.75rem;"></i> Delete
                                </button>
                            </form>
                        </div>
                    </td>
                    @endif
                </tr>
                @empty
                <tr>
                    <td colspan="{{ auth()->user()->isAdmin() ? 7 : 6 }}" class="text-center py-5">
                        <div style="font-size:3rem;margin-bottom:.75rem;">📋</div>
                        <p class="fw-semibold mb-1" style="color:#374151;">No teams registered yet</p>
                        <p class="text-muted mb-3" style="font-size:.875rem;">Get started by adding your first team.</p>
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('teams.create') }}" class="btn btn-primary btn-sm">
                                <i class="bi bi-plus-circle-fill me-1"></i>Add First Team
                            </a>
                        @endif
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Contact Admin Form — Users Only --}}
@if(!auth()->user()->isAdmin())
<div class="card" style="border:1.5px solid #bfdbfe;border-radius:16px;">

    {{-- Card Header --}}
    <div class="d-flex align-items-center gap-3 px-4 pt-4 pb-3"
         style="border-bottom:1.5px solid #eff6ff;">
        <div class="d-inline-flex align-items-center justify-content-center rounded-3 flex-shrink-0"
             style="width:44px;height:44px;background:linear-gradient(135deg,#1a56db,#3b82f6);">
            <i class="bi bi-headset" style="font-size:1.2rem;color:#fff;"></i>
        </div>
        <div>
            <h6 class="fw-bold mb-0" style="color:#111827;font-size:1rem;">Contact Administrator</h6>
            <p class="mb-0" style="color:#6b7280;font-size:.8rem;">
                Send a message to request changes to team records.
            </p>
        </div>
    </div>

    {{-- Form --}}
    <div class="card-body p-4">
        <form action="{{ route('contact.admin') }}" method="POST">
            @csrf

            <div class="row g-3">
                {{-- Sender info (read-only) --}}
                <div class="col-md-6">
                    <label class="form-label" style="font-size:.82rem;font-weight:600;color:#374151;">
                        <i class="bi bi-person-fill me-1 text-primary"></i>Your Name
                    </label>
                    <input type="text" class="form-control"
                           value="{{ auth()->user()->name }}" disabled
                           style="background:#f9fafb;color:#6b7280;font-size:.875rem;">
                </div>
                <div class="col-md-6">
                    <label class="form-label" style="font-size:.82rem;font-weight:600;color:#374151;">
                        <i class="bi bi-envelope-fill me-1 text-primary"></i>Your Email
                    </label>
                    <input type="email" class="form-control"
                           value="{{ auth()->user()->email }}" disabled
                           style="background:#f9fafb;color:#6b7280;font-size:.875rem;">
                </div>

                {{-- Subject --}}
                <div class="col-12">
                    <label for="subject" class="form-label" style="font-size:.82rem;font-weight:600;color:#374151;">
                        <i class="bi bi-tag-fill me-1 text-primary"></i>Subject <span class="text-danger">*</span>
                    </label>
                    <input type="text" name="subject" id="subject"
                           value="{{ old('subject') }}"
                           placeholder="e.g. Request to add a new team"
                           class="form-control @error('subject') is-invalid @enderror"
                           style="font-size:.875rem;">
                    @error('subject')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Message --}}
                <div class="col-12">
                    <label for="message" class="form-label" style="font-size:.82rem;font-weight:600;color:#374151;">
                        <i class="bi bi-chat-text-fill me-1 text-primary"></i>Message <span class="text-danger">*</span>
                    </label>
                    <textarea name="message" id="message" rows="4"
                              placeholder="Describe what you need the admin to do..."
                              class="form-control @error('message') is-invalid @enderror"
                              style="font-size:.875rem;resize:none;">{{ old('message') }}</textarea>
                    @error('message')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <div class="text-end mt-1" style="font-size:.75rem;color:#9ca3af;">
                        Max 1000 characters
                    </div>
                </div>

                {{-- Submit --}}
                <div class="col-12 d-flex justify-content-end">
                    <button type="submit"
                            class="d-inline-flex align-items-center gap-2 fw-semibold"
                            style="background:linear-gradient(135deg,#1a56db,#3b82f6);color:#fff;border:none;border-radius:10px;padding:.55rem 1.4rem;font-size:.875rem;cursor:pointer;transition:.2s;box-shadow:0 4px 12px rgba(26,86,219,.25);"
                            onmouseover="this.style.background='linear-gradient(135deg,#1e40af,#1a56db)';"
                            onmouseout="this.style.background='linear-gradient(135deg,#1a56db,#3b82f6)';">
                        <i class="bi bi-send-fill"></i> Send Message
                    </button>
                </div>
            </div>
        </form>
    </div>

    {{-- Footer note --}}
    <div class="px-4 pb-3" style="font-size:.78rem;color:#9ca3af;">
        <i class="bi bi-info-circle me-1"></i>
        Messages are sent to <strong style="color:#6b7280;">admin@sportstms.com</strong>
    </div>
</div>
@endif

@endsection
