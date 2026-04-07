@extends('layouts.app')

@section('title', 'Login — SportsTMS')

@section('content')
<div class="row justify-content-center py-3">
    <div class="col-md-5 col-lg-4">

        <div class="card auth-card overflow-hidden">
            {{-- Header --}}
            <div class="auth-header">
                <div style="font-size:2.2rem;margin-bottom:.5rem;">🏆</div>
                <h4 class="fw-bold mb-1" style="font-size:1.3rem;">Welcome Back</h4>
                <p style="opacity:.8;font-size:.85rem;margin:0;">Sign in to your SportsTMS account</p>
            </div>

            {{-- Form --}}
            <div class="card-body p-4">
                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="email" class="form-label">Email Address</label>
                        <div class="input-group">
                            <span class="input-group-text" style="border-radius:10px 0 0 10px;border:1.5px solid #e5e7eb;border-right:none;background:#f9fafb;">
                                <i class="bi bi-envelope text-muted"></i>
                            </span>
                            <input type="email" name="email" id="email"
                                   value="{{ old('email') }}"
                                   placeholder="you@example.com"
                                   class="form-control @error('email') is-invalid @enderror"
                                   style="border-radius:0 10px 10px 0;border-left:none;"
                                   autofocus required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <div class="input-group">
                            <span class="input-group-text" style="border-radius:10px 0 0 10px;border:1.5px solid #e5e7eb;border-right:none;background:#f9fafb;">
                                <i class="bi bi-lock text-muted"></i>
                            </span>
                            <input type="password" name="password" id="password"
                                   placeholder="••••••••"
                                   class="form-control @error('password') is-invalid @enderror"
                                   style="border-radius:0 10px 10px 0;border-left:none;"
                                   required>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-4 d-flex align-items-center">
                        <div class="form-check">
                            <input type="checkbox" name="remember" id="remember" class="form-check-input">
                            <label for="remember" class="form-check-label" style="font-size:.85rem;color:#6b7280;">
                                Remember me
                            </label>
                        </div>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary btn-lg" style="font-size:.95rem;">
                            <i class="bi bi-box-arrow-in-right me-2"></i>Sign In
                        </button>
                    </div>
                </form>

                <p class="text-center mt-4 mb-0" style="font-size:.85rem;color:#6b7280;">
                    Don't have an account?
                    <a href="{{ route('register') }}" class="fw-semibold text-decoration-none" style="color:#1a56db;">
                        Create one here
                    </a>
                </p>
            </div>
        </div>

        {{-- Demo credentials hint --}}
        <div class="card mt-3" style="border-radius:12px;background:#fffbeb;border:1.5px solid #fde68a;">
            <div class="card-body py-3 px-4">
                <p class="mb-1" style="font-size:.8rem;font-weight:700;color:#92400e;">
                    <i class="bi bi-info-circle-fill me-1"></i>Demo Accounts
                </p>
                <p class="mb-0" style="font-size:.78rem;color:#78350f;line-height:1.7;">
                    <strong>Admin:</strong> admin@sportstms.com / password<br>
                    <strong>User:</strong> user@sportstms.com / password
                </p>
            </div>
        </div>

    </div>
</div>
@endsection
