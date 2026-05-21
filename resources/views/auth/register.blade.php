@extends('layouts.app')
@section('title','Register — STMS')
@section('content')
<style>
.auth-page { min-height: calc(100vh - 120px); display: flex; align-items: center; justify-content: center; padding: 1rem 0; }
.auth-card { width: 100%; max-width: 440px; }
.role-radio:checked + .role-option { border-color: var(--navy) !important; background: var(--light); box-shadow: 0 0 0 2px rgba(15,23,42,.1); }
.role-option { transition: all .15s; }
.role-option:hover { border-color: #94a3b8 !important; }
#sport-selection { display: none; }
#sport-selection.show { display: block; }
</style>
<div class="auth-page">
    <div class="auth-card">
        <div class="text-center mb-3">
            <div style="width:52px;height:52px;background:var(--gold);border-radius:14px;display:flex;align-items:center;justify-content:center;margin:0 auto .75rem;font-size:1.4rem;">🎽</div>
            <h2 style="font-weight:800;color:var(--navy);letter-spacing:-.4px;font-size:1.5rem;">Create account</h2>
            <p class="text-muted mb-0" style="font-size:.875rem;">Join the Tournament System</p>
        </div>
        <div class="card">
            <div class="card-body p-4">
                <form method="POST" action="{{ route('register') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Full Name</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-person"></i></span>
                            <input type="text" name="name" value="{{ old('name') }}"
                                   class="form-control @error('name') is-invalid @enderror"
                                   placeholder="Juan dela Cruz" required autofocus>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email address</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                            <input type="email" name="email" value="{{ old('email') }}"
                                   class="form-control @error('email') is-invalid @enderror"
                                   placeholder="you@school.edu" required>
                            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-lock"></i></span>
                            <input type="password" name="password" id="regPw"
                                   class="form-control @error('password') is-invalid @enderror"
                                   placeholder="Min. 8 characters" required>
                            <button type="button" class="pw-toggle" onclick="togglePw('regPw','regPwIcon')">
                                <i class="bi bi-eye" id="regPwIcon"></i>
                            </button>
                            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Confirm Password</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                            <input type="password" name="password_confirmation" id="regPwC"
                                   class="form-control" placeholder="Repeat password" required>
                            <button type="button" class="pw-toggle" onclick="togglePw('regPwC','regPwCIcon')">
                                <i class="bi bi-eye" id="regPwCIcon"></i>
                            </button>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">I am a...</label>
                        <div class="row g-2">
                            <div class="col-6">
                                <label class="d-block" style="cursor:pointer;">
                                    <input type="radio" name="role" value="spectator" class="d-none role-radio"
                                           {{ old('role','spectator') === 'spectator' ? 'checked' : '' }}>
                                    <div class="role-option p-3 border rounded text-center">
                                        <div style="font-size:1.4rem;">👁️</div>
                                        <div class="fw-bold mt-1" style="font-size:.82rem;">Spectator</div>
                                        <div class="text-muted" style="font-size:.7rem;">View only</div>
                                    </div>
                                </label>
                            </div>
                            <div class="col-6">
                                <label class="d-block" style="cursor:pointer;">
                                    <input type="radio" name="role" value="team_manager" class="d-none role-radio"
                                           {{ old('role') === 'team_manager' ? 'checked' : '' }}>
                                    <div class="role-option p-3 border rounded text-center">
                                        <div style="font-size:1.4rem;">🏅</div>
                                        <div class="fw-bold mt-1" style="font-size:.82rem;">Team Manager</div>
                                        <div class="text-muted" style="font-size:.7rem;">Manage a team</div>
                                    </div>
                                </label>
                            </div>
                        </div>
                        @error('role')<div class="text-danger mt-1" style="font-size:.8rem;">{{ $message }}</div>@enderror
                    </div>

                    {{-- Sport selection for Team Manager --}}
                    <div id="sport-selection" class="mb-4 {{ old('role') === 'team_manager' ? 'show' : '' }}">
                        <label class="form-label">Sport Category <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-controller"></i></span>
                            <select name="sport_id" class="form-select @error('sport_id') is-invalid @enderror">
                                <option value="">Select your sport category</option>
                                @foreach(\App\Models\Sport::orderBy('name')->get() as $sport)
                                <option value="{{ $sport->id }}" {{ old('sport_id') == $sport->id ? 'selected' : '' }}>
                                    {{ $sport->name }} ({{ ucfirst($sport->type) }})
                                </option>
                                @endforeach
                            </select>
                            @error('sport_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="form-text text-muted" style="font-size:.75rem;">This determines which tournaments you can join.</div>
                    </div>

                    <button type="submit" class="btn btn-gold w-100" style="padding:.65rem;font-size:.95rem;">
                        <i class="bi bi-person-check me-1"></i> Create Account
                    </button>
                </form>
            </div>
        </div>
        <p class="text-center mt-3" style="font-size:.875rem;color:var(--slate);">
            Already have an account? <a href="{{ route('login') }}" style="color:var(--navy);font-weight:700;">Sign in</a>
        </p>
    </div>
</div>

<script>
function toggleSportSelection() {
    const isManager = document.querySelector('input[name="role"]:checked')?.value === 'team_manager';
    const sportDiv = document.getElementById('sport-selection');
    const sportSelect = sportDiv.querySelector('select');
    if (isManager) {
        sportDiv.classList.add('show');
        sportSelect.setAttribute('required', 'required');
    } else {
        sportDiv.classList.remove('show');
        sportSelect.removeAttribute('required');
        sportSelect.value = '';
    }
}

document.querySelectorAll('input[name="role"]').forEach(radio => {
    radio.addEventListener('change', toggleSportSelection);
});

// Initialize on page load
toggleSportSelection();
</script>
@endsection
