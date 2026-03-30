@extends('layouts.app')

@section('title', 'About — SportsTMS')

@section('content')

<div class="text-center py-4">
    <div class="fs-1">🏆</div>
    <h2 class="fw-bold mt-3">About SportsTMS</h2>
    <p class="text-muted fs-5">Sports & Tournament Management System</p>
</div>

<div class="row g-4 justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-3"><i class="bi bi-info-circle text-primary me-2"></i>What is SportsTMS?</h5>
                <p class="text-muted">
                    SportsTMS is a simple and efficient Sports & Tournament Management System built with Laravel.
                    It allows administrators to register teams, assign coaches, track player counts,
                    and manage team statuses for tournament scheduling.
                </p>

                <hr>

                <h5 class="fw-bold mb-3"><i class="bi bi-gear text-primary me-2"></i>Features</h5>
                <ul class="text-muted">
                    <li>Register and manage sports teams</li>
                    <li>Assign head coaches to teams</li>
                    <li>Track number of players per team</li>
                    <li>Set team status (Active / Inactive)</li>
                    <li>Full CRUD — Create, Read, Update, Delete</li>
                </ul>

                <hr>

                <h5 class="fw-bold mb-3"><i class="bi bi-stack text-primary me-2"></i>Built With</h5>
                <div class="d-flex gap-2 flex-wrap">
                    <span class="badge bg-danger fs-6">Laravel</span>
                    <span class="badge bg-primary fs-6">Bootstrap 5</span>
                    <span class="badge bg-secondary fs-6">SQLite / MySQL</span>
                    <span class="badge bg-dark fs-6">PHP</span>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
