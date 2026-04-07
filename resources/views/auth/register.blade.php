@extends('layouts.app')

@section('title', 'Register — SportsTMS')

@section('content')
<div class="row justify-content-center py-3">
    <div class="col-md-5 col-lg-4">

        <div class="card auth-card overflow-hidden">
            {{-- Header --}}
            <div class="auth-header">
                <div style="font-size:2.2rem;margin-bottom:.5rem;">🏆</div>
                <h4 class="fw-bold mb-1" style="font-size:1.3rem;">Create Account</h4>
                <p style="opacity:.8;font-size:.85rem;margin:0;">Join SportsTMS today</p>
            </div>

            {{-- Form --}}
            <div class="card-body p-4">
                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="name" class="form-label">Full Name</label>
                        <div class="input-group">
                            <span class="input-group-text" style="border-radius:10px 0 0 10px;border:1.5px solid #e5e7eb;border-right:none;background:#f9fafb;">
                                <i class="bi bi-person text-muted"></i>
                            </span>
                            <input type="text" name="name" id="name"
                                   value="{{ old('name') }}"
                                   placeholder="Juan dela Cruz"
                                   class="form-control @error('name') is-invalid @enderror"
                                   style="border-radius:0 10px 10px 0;border-left:none;"
                                   autofocus required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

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
                                   required>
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
                                   placeholder="Min. 8 characters"
                                   class="form-control @error('password') is-invalid @enderror"
                                   style="border-radius:0 10px 10px 0;border-left:none;"
                                   required>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="password_confirmation" class="form-label">Confirm Password</label>
                        <div class="input-group">
                            <span class="input-group-text" style="border-radius:10px 0 0 10px;border:1.5px solid #e5e7eb;border-right:none;background:#f9fafb;">
                                <i class="bi bi-lock-fill text-muted"></i>
                            </span>
                            <input type="password" name="password_confirmation" id="password_confirmation"
                                   placeholder="Repeat password"
                                   class="form-control"
                                   style="border-radius:0 10px 10px 0;border-left:none;"
                                   required>
                        </div>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-success btn-lg" style="font-size:.95rem;">
                            <i class="bi bi-person-check-fill me-2"></i>Create Account
                        </button>
                    </div>
                </form>

                <p class="text-center mt-4 mb-0" style="font-size:.85rem;color:#6b7280;">
                    Already have an account?
                    <a href="{{ route('login') }}" class="fw-semibold text-decoration-none" style="color:#1a56db;">
                        Sign in here
                    </a>
                </p>
            </div>
        </div>

    </div>
</div>
@endsection
