@extends('layouts.app')
@section('title','User Management')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="page-title">User Management</h1>
        <p class="text-muted mb-0" style="font-size:.875rem;">{{ $users->count() }} registered user(s)</p>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                <tr><th>#</th><th>User</th><th>Email</th><th>Role</th><th>Joined</th><th>Actions</th></tr>
            </thead>
            <tbody>
                @foreach($users as $i => $u)
                <tr>
                    <td class="text-muted" style="font-size:.8rem;">{{ $i+1 }}</td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div style="width:32px;height:32px;background:var(--navy);border-radius:8px;display:flex;align-items:center;justify-content:center;color:#fff;font-weight:800;font-size:.72rem;flex-shrink:0;">
                                {{ strtoupper(substr($u->name,0,2)) }}
                            </div>
                            <span class="fw-semibold" style="color:var(--navy);">
                                {{ $u->name }}
                                @if($u->id === auth()->id())
                                    <span class="badge" style="background:var(--gold3);color:#92400e;font-size:.65rem;">You</span>
                                @endif
                            </span>
                        </div>
                    </td>
                    <td style="font-size:.82rem;color:var(--slate);">{{ $u->email }}</td>
                    <td>
                        @if($u->id !== auth()->id())
                        <form method="POST" action="{{ route('users.role', $u) }}" class="d-flex gap-2 align-items-center">
                            @csrf @method('PATCH')
                            <select name="role" class="form-select form-select-sm" style="width:145px;">
                                @foreach(['admin','team_manager','spectator'] as $r)
                                    <option value="{{ $r }}" {{ $u->role === $r ? 'selected' : '' }}>
                                        {{ ucfirst(str_replace('_',' ',$r)) }}
                                    </option>
                                @endforeach
                            </select>
                            <button class="btn btn-sm btn-outline-primary">Save</button>
                        </form>
                        @else
                            <span class="badge badge-{{ $u->role }}">{{ ucfirst(str_replace('_',' ',$u->role)) }}</span>
                        @endif
                    </td>
                    <td style="font-size:.8rem;color:var(--slate);">{{ $u->created_at->format('M d, Y') }}</td>
                    <td>
                        @if($u->id !== auth()->id())
                        <form method="POST" action="{{ route('users.destroy', $u) }}"
                              onsubmit="return confirm('Delete {{ addslashes($u->name) }}?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger btn-icon"><i class="bi bi-trash"></i></button>
                        </form>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@endsection
