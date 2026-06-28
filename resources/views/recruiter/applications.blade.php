@extends('layout')

@section('title', 'Application Review')

@section('content')
<div class="container">

    {{-- Back link --}}
    <a href="/recruiter/dashboard" class="back-link">← Back to dashboard</a>

    {{-- Page Header --}}
    <div class="dashboard-header">
        <div>
            <h1 class="dashboard-title">Application Review</h1>
            <p class="text-muted">Reviewing applicants for <strong>Frontend Developer</strong> — ranked by match percentage.</p>
        </div>
        <a href="/recruiter/jobs/1/bench" class="btn-primary btn-sm">⭐ View bench</a>
    </div>

    {{-- Filter tabs --}}
    <div class="filter-tabs">
        <button class="filter-tab active">All (14)</button>
        <button class="filter-tab">Under review (3)</button>
        <button class="filter-tab">Shortlisted (2)</button>
        <button class="filter-tab">Rejected (1)</button>
    </div>

    {{-- Applications list --}}
    <div class="review-list">

        {{-- Applicant 1 --}}
        <div class="review-card">
            <div class="review-left">
                <div class="bench-avatar">SA</div>
                <div class="bench-info">
                    <h3 class="bench-name">Saba Aslam</h3>
                    <p class="bench-meta">Lahore · Applied June 25, 2026</p>
                    <div class="job-skills mt-sm">
                        <span class="badge badge-success">HTML</span>
                        <span class="badge badge-success">CSS</span>
                        <span class="badge badge-success">JavaScript</span>
                        <span class="badge badge-success">React</span>
                        <span class="badge badge-danger">TypeScript</span>
                    </div>
                </div>
            </div>
            <div class="review-right">
                <div class="match-badge badge-match-high">92% match</div>
                <select class="form-select review-status-select">
                    <option value="pending">Pending</option>
                    <option value="review" selected>Under review</option>
                    <option value="shortlisted">Shortlisted</option>
                    <option value="rejected">Rejected</option>
                </select>
                <a href="#" class="btn-ghost btn-sm">View profile</a>
            </div>
        </div>

        {{-- Applicant 2 --}}
        <div class="review-card">
            <div class="review-left">
                <div class="bench-avatar">MK</div>
                <div class="bench-info">
                    <h3 class="bench-name">Maria Khan</h3>
                    <p class="bench-meta">Karachi · Applied June 24, 2026</p>
                    <div class="job-skills mt-sm">
                        <span class="badge badge-success">HTML</span>
                        <span class="badge badge-success">CSS</span>
                        <span class="badge badge-success">JavaScript</span>
                        <span class="badge badge-danger">React</span>
                        <span class="badge badge-danger">TypeScript</span>
                    </div>
                </div>
            </div>
            <div class="review-right">
                <div class="match-badge badge-match-mid">74% match</div>
                <select class="form-select review-status-select">
                    <option value="pending" selected>Pending</option>
                    <option value="review">Under review</option>
                    <option value="shortlisted">Shortlisted</option>
                    <option value="rejected">Rejected</option>
                </select>
                <a href="#" class="btn-ghost btn-sm">View profile</a>
            </div>
        </div>

        {{-- Applicant 3 --}}
        <div class="review-card">
            <div class="review-left">
                <div class="bench-avatar">AR</div>
                <div class="bench-info">
                    <h3 class="bench-name">Ali Raza</h3>
                    <p class="bench-meta">Islamabad · Applied June 23, 2026</p>
                    <div class="job-skills mt-sm">
                        <span class="badge badge-success">HTML</span>
                        <span class="badge badge-success">CSS</span>
                        <span class="badge badge-danger">JavaScript</span>
                        <span class="badge badge-danger">React</span>
                        <span class="badge badge-danger">TypeScript</span>
                    </div>
                </div>
            </div>
            <div class="review-right">
                <div class="match-badge badge-match-low">48% match</div>
                <select class="form-select review-status-select">
                    <option value="pending" selected>Pending</option>
                    <option value="review">Under review</option>
                    <option value="shortlisted">Shortlisted</option>
                    <option value="rejected">Rejected</option>
                </select>
                <a href="#" class="btn-ghost btn-sm">View profile</a>
            </div>
        </div>

    </div>
</div>
@endsection