@extends("layouts.app")

@section("title", "Setup Your Team - STMS")

@section("content")
<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="card">
            <div class="card-header text-center">
                <div class="mb-3">
                    <i class="bi bi-shield-fill display-4" style="color:var(--cp);"></i>
                </div>
                <h3 class="page-title mb-1">Welcome, Manager!</h3>
                <p class="text-muted mb-0">Set up your team to get started</p>
            </div>
            <div class="card-body text-center">
                <div class="alert alert-info mb-4">
                    <i class="bi bi-info-circle-fill me-2"></i>
                    As a team manager, you can create <strong>one team</strong> in the 
                    <strong>{{ $sport->name ?? 'your assigned' }}</strong> category.
                </div>

                <div class="mb-4">
                    <h5 class="mb-3">What you can do:</h5>
                    <div class="row g-3 text-start">
                        <div class="col-md-6">
                            <div class="d-flex align-items-start gap-2">
                                <i class="bi bi-check-circle-fill text-success mt-1"></i>
                                <div>
                                    <strong>Manage Players</strong>
                                    <p class="small text-muted mb-0">Add and manage your team roster</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex align-items-start gap-2">
                                <i class="bi bi-check-circle-fill text-success mt-1"></i>
                                <div>
                                    <strong>Register Tournaments</strong>
                                    <p class="small text-muted mb-0">Join tournaments in your category</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex align-items-start gap-2">
                                <i class="bi bi-check-circle-fill text-success mt-1"></i>
                                <div>
                                    <strong>Track Matches</strong>
                                    <p class="small text-muted mb-0">View your match schedule</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex align-items-start gap-2">
                                <i class="bi bi-check-circle-fill text-success mt-1"></i>
                                <div>
                                    <strong>View Standings</strong>
                                    <p class="small text-muted mb-0">Check tournament rankings</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <a href="{{ route('manager.team.create') }}" class="btn btn-primary btn-lg">
                    <i class="bi bi-plus-circle me-2"></i>Create Your Team
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
