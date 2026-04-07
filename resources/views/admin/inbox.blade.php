@extends('layouts.app')

@section('title', 'Inbox — SportsTMS Admin')

@section('content')

{{-- Page Header --}}
<div class="d-flex justify-content-between align-items-start mb-4">
    <div>
        <h2 style="font-size:1.6rem;font-weight:800;color:#111827;margin-bottom:.2rem;">
            <i class="bi bi-inbox-fill me-2" style="color:#1a56db;"></i>Admin Inbox
        </h2>
        <p class="text-muted mb-0" style="font-size:.9rem;">
            {{ $messages->count() }} message(s) received from users
        </p>
    </div>
    <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i>Back to Dashboard
    </a>
</div>

@if($messages->isEmpty())
    {{-- Empty State --}}
    <div class="card text-center py-5">
        <div class="card-body">
            <div style="font-size:3.5rem;margin-bottom:1rem;">📭</div>
            <h5 class="fw-bold mb-1" style="color:#374151;">No messages yet</h5>
            <p class="text-muted mb-0" style="font-size:.875rem;">
                When users send you a message, they will appear here.
            </p>
        </div>
    </div>
@else
    <div class="d-flex flex-column gap-3">
        @foreach($messages as $msg)
        <div class="card" style="border-radius:14px;border:1.5px solid {{ $msg->is_read ? '#e5e7eb' : '#bfdbfe' }};
                                  background:{{ $msg->is_read ? '#fff' : '#f0f9ff' }};">
            <div class="card-body p-4">
                <div class="d-flex align-items-start justify-content-between gap-3">

                    {{-- Left: Avatar + Info --}}
                    <div class="d-flex align-items-start gap-3 flex-grow-1">
                        {{-- Avatar --}}
                        <div class="d-inline-flex align-items-center justify-content-center rounded-circle fw-bold text-white flex-shrink-0"
                             style="width:44px;height:44px;font-size:.85rem;
                                    background:linear-gradient(135deg,#1a56db,#3b82f6);">
                            {{ strtoupper(substr($msg->user->name, 0, 2)) }}
                        </div>

                        {{-- Message Content --}}
                        <div class="flex-grow-1">
                            <div class="d-flex align-items-center gap-2 flex-wrap mb-1">
                                <span class="fw-bold" style="color:#111827;font-size:.95rem;">
                                    {{ $msg->user->name }}
                                </span>
                                <span style="color:#9ca3af;font-size:.78rem;">
                                    {{ $msg->user->email }}
                                </span>
                                @if(!$msg->is_read)
                                    <span class="badge"
                                          style="background:#eff6ff;color:#1a56db;border:1px solid #bfdbfe;font-size:.7rem;">
                                        New
                                    </span>
                                @endif
                                <span class="ms-auto text-muted" style="font-size:.78rem;">
                                    <i class="bi bi-clock me-1"></i>
                                    {{ $msg->created_at->diffForHumans() }}
                                </span>
                            </div>

                            <div class="fw-semibold mb-2" style="color:#374151;font-size:.9rem;">
                                <i class="bi bi-tag-fill me-1" style="color:#1a56db;font-size:.75rem;"></i>
                                {{ $msg->subject }}
                            </div>

                            <p class="mb-0" style="color:#6b7280;font-size:.875rem;line-height:1.7;
                                                   background:#f9fafb;border-radius:10px;padding:.75rem 1rem;
                                                   border-left:3px solid #1a56db;">
                                {{ $msg->message }}
                            </p>
                        </div>
                    </div>

                    {{-- Right: Delete --}}
                    <form action="{{ route('admin.inbox.destroy', $msg) }}" method="POST"
                          class="flex-shrink-0" onsubmit="return confirm('Delete this message?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="d-inline-flex align-items-center gap-1 fw-semibold"
                                style="background:#fef2f2;color:#dc2626;border:1.5px solid #fecaca;
                                       border-radius:8px;padding:.38rem .85rem;font-size:.8rem;
                                       cursor:pointer;transition:.2s;"
                                onmouseover="this.style.background='#fee2e2';"
                                onmouseout="this.style.background='#fef2f2';">
                            <i class="bi bi-trash-fill" style="font-size:.75rem;"></i> Delete
                        </button>
                    </form>

                </div>

                {{-- Footer: timestamp --}}
                <div class="mt-3 pt-3" style="border-top:1px solid #f3f4f6;">
                    <span class="text-muted" style="font-size:.75rem;">
                        <i class="bi bi-calendar3 me-1"></i>
                        Sent on {{ $msg->created_at->format('F d, Y \a\t h:i A') }}
                    </span>
                </div>
            </div>
        </div>
        @endforeach
    </div>
@endif

@endsection
