@extends('layouts.app')
@section('title','Sign In — STMS')
@section('content')
<style>
.auth-page { min-height: calc(100vh - 120px); display: flex; align-items: center; justify-content: center; padding: 1rem 0; }
.auth-card { width: 100%; max-width: 420px; }
</style>
<div class="auth-page">
    <div class="auth-card">
        <div class="text-center mb-4">
            <div style="width:52px;height:52px;background:var(--navy);border-radius:14px;display:flex;align-items:center;justify-content:center;margin:0 auto .75rem;font-size:1.4rem;">🏆</div>
            <h2 style="font-weight:800;color:var(--navy);letter-spacing:-.4px;font-size:1.5rem;">Welcome back</h2>
            <p class="text-muted mb-0" style="font-size:.875rem;">Sign in to your STMS account</p>
        </div>
        <div class="card">
            <div class="card-body p-4">
                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Email address</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                            <input type="email" name="email" value="{{ old('email') }}"
                                   class="form-control @error('email') is-invalid @enderror"
                                   placeholder="you@school.edu" required autofocus>
                            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-lock"></i></span>
                            <input type="password" name="password" id="loginPw"
                                   class="form-control @error('password') is-invalid @enderror"
                                   placeholder="••••••••" required>
                            <button type="button" class="pw-toggle" onclick="togglePw('loginPw','loginPwIcon')">
                                <i class="bi bi-eye" id="loginPwIcon"></i>
                            </button>
                            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="d-flex align-items-center mb-4">
                        <div class="form-check mb-0">
                            <input type="checkbox" name="remember" class="form-check-input" id="remember">
                            <label class="form-check-label" for="remember" style="font-size:.85rem;">Remember me</label>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary w-100" style="padding:.65rem;font-size:.95rem;">
                        <i class="bi bi-box-arrow-in-right me-1"></i> Sign In
                    </button>
                </form>
            </div>
        </div>
        <p class="text-center mt-3 mb-3" style="font-size:.875rem;color:var(--slate);">
            Don't have an account? <a href="{{ route('register') }}" style="color:var(--navy);font-weight:700;">Create one</a>
        </p>
        <div class="card" style="border:1.5px dashed #e2e8f0;background:#f8fafc;">
            <div class="card-body p-3">
                <div class="section-label mb-2"><i class="bi bi-info-circle me-1"></i>Demo Accounts</div>
                <div style="font-size:.78rem;color:var(--slate);line-height:2;">
                    <div><span class="badge badge-admin me-1">Admin</span> admin@sports.test</div>
                    <div><span class="badge badge-team_manager me-1">Manager</span> manager@sports.test</div>
                    <div><span class="badge badge-spectator me-1">Spectator</span> viewer@sports.test</div>
                    <div class="mt-1 fw-semibold" style="color:var(--navy);">Password: <code>password</code></div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
