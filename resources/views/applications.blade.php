@extends('layout')

@section('title', 'My Applications')

@section('content')
<div class="container">

    {{-- Page Header --}}
    <div class="dashboard-header">
        <div>
            <h1 class="dashboard-title">My Applications</h1>
            <p class="text-muted">Track every job you've applied to in one place.</p>
        </div>
    </div>

    {{-- Stats Row --}}
    <div class="stats-row" style="grid-template-columns: repeat(3, 1fr);">
        <div class="stat-card">
            <span class="stat-number">6</span>
            <span class="stat-label">Total applied</span>
        </div>
        <div class="stat-card">
            <span class="stat-number">2</span>
            <span class="stat-label">Under review</span>
        </div>
        <div class="stat-card">
            <span class="stat-number">1</span>
            <span class="stat-label">Interviews scheduled</span>
        </div>
    </div>

    {{-- Applications List --}}
    <div class="section">
        <h2 class="section-title">All applications</h2>

        <div class="applications-list">

            {{-- Application 1 --}}
            <div class="application-card">
                <div class="application-left">
                    <div>
                        <h3 class="job-title">Frontend Developer</h3>
                        <p class="job-company">Nexus Technologies · Lahore</p>
                        <p class="job-meta">Applied on June 25, 2026</p>
                    </div>
                </div>
                <div class="application-right">
                    <span class="match-badge badge-match-high">85% match</span>
                    <span class="app-status badge-success">Under review</span>
                    <a href="/jobs/1" class="btn-ghost btn-sm">View job</a>
                </div>
            </div>

            {{-- Application 2 --}}
            <div class="application-card">
                <div class="application-left">
                    <div>
                        <h3 class="job-title">UI/UX Designer</h3>
                        <p class="job-company">CreativeHub · Remote</p>
                        <p class="job-meta">Applied on June 23, 2026</p>
                    </div>
                </div>
                <div class="application-right">
                    <span class="match-badge badge-match-mid">58% match</span>
                    <span class="app-status badge-warning">Pending</span>
                    <a href="/jobs/2" class="btn-ghost btn-sm">View job</a>
                </div>
            </div>

            {{-- Application 3 --}}
            <div class="application-card">
                <div class="application-left">
                    <div>
                        <h3 class="job-title">React Developer</h3>
                        <p class="job-company">TechFlow · Karachi</p>
                        <p class="job-meta">Applied on June 20, 2026</p>
                    </div>
                </div>
                <div class="application-right">
                    <span class="match-badge badge-match-high">91% match</span>
                    <span class="app-status badge-success" style="background:#E8F4FD; color:#1A6FA8; border-color:#1A6FA8;">Interview</span>
                    <a href="/jobs/3" class="btn-ghost btn-sm">View job</a>
                </div>
            </div>

            {{-- Application 4 --}}
            <div class="application-card">
                <div class="application-left">
                    <div>
                        <h3 class="job-title">Data Scientist</h3>
                        <p class="job-company">Analytics Co · Islamabad</p>
                        <p class="job-meta">Applied on June 18, 2026</p>
                    </div>
                </div>
                <div class="application-right">
                    <span class="match-badge badge-match-low">32% match</span>
                    <span class="app-status badge-danger">Rejected</span>
                    <a href="/jobs/4" class="btn-ghost btn-sm">View job</a>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection