@extends('layout')

@section('title', 'Recruiter Dashboard')

@section('content')
<div class="container">

    {{-- Page Header --}}
    <div class="dashboard-header">
        <div>
            <h1 class="dashboard-title">Recruiter Dashboard</h1>
            <p class="text-muted">Manage your job postings and find verified candidates.</p>
        </div>
        <a href="/recruiter/jobs/new" class="btn-primary">+ Post a job</a>
    </div>

    {{-- Stats Row --}}
    <div class="stats-row">
        <div class="stat-card">
            <span class="stat-number">4</span>
            <span class="stat-label">Active jobs</span>
        </div>
        <div class="stat-card">
            <span class="stat-number">38</span>
            <span class="stat-label">Total applicants</span>
        </div>
        <div class="stat-card">
            <span class="stat-number">12</span>
            <span class="stat-label">Bench candidates</span>
        </div>
        <div class="stat-card">
            <span class="stat-number">6</span>
            <span class="stat-label">Under review</span>
        </div>
    </div>

    {{-- Job Listings --}}
    <div class="section">
        <h2 class="section-title">Your job postings</h2>

        <div class="job-list">

            {{-- Job 1 --}}
            <div class="job-card">
                <div class="job-card-top">
                    <div class="job-info">
                        <h3 class="job-title">Frontend Developer</h3>
                        <p class="job-company">Full-time · Lahore · Posted 2 days ago</p>
                    </div>
                    <span class="badge badge-success">Active</span>
                </div>
                <div class="recruiter-job-stats">
                    <div class="recruiter-stat">
                        <span class="recruiter-stat-number">14</span>
                        <span class="recruiter-stat-label">Applicants</span>
                    </div>
                    <div class="recruiter-stat">
                        <span class="recruiter-stat-number">5</span>
                        <span class="recruiter-stat-label">Bench candidates</span>
                    </div>
                    <div class="recruiter-stat">
                        <span class="recruiter-stat-number">3</span>
                        <span class="recruiter-stat-label">Under review</span>
                    </div>
                </div>
                <div class="job-card-footer">
                    <a href="/recruiter/jobs/1/bench" class="btn-primary btn-sm">⭐ View bench</a>
                    <a href="/recruiter/jobs/1/apps" class="btn-secondary btn-sm">View applicants</a>
                </div>
            </div>

            {{-- Job 2 --}}
            <div class="job-card">
                <div class="job-card-top">
                    <div class="job-info">
                        <h3 class="job-title">UI/UX Designer</h3>
                        <p class="job-company">Contract · Remote · Posted 5 days ago</p>
                    </div>
                    <span class="badge badge-success">Active</span>
                </div>
                <div class="recruiter-job-stats">
                    <div class="recruiter-stat">
                        <span class="recruiter-stat-number">9</span>
                        <span class="recruiter-stat-label">Applicants</span>
                    </div>
                    <div class="recruiter-stat">
                        <span class="recruiter-stat-number">4</span>
                        <span class="recruiter-stat-label">Bench candidates</span>
                    </div>
                    <div class="recruiter-stat">
                        <span class="recruiter-stat-number">2</span>
                        <span class="recruiter-stat-label">Under review</span>
                    </div>
                </div>
                <div class="job-card-footer">
                    <a href="/recruiter/jobs/2/bench" class="btn-primary btn-sm">⭐ View bench</a>
                    <a href="/recruiter/jobs/2/apps" class="btn-secondary btn-sm">View applicants</a>
                </div>
            </div>

            {{-- Job 3 --}}
            <div class="job-card">
                <div class="job-card-top">
                    <div class="job-info">
                        <h3 class="job-title">Backend Developer</h3>
                        <p class="job-company">Full-time · Karachi · Posted 1 week ago</p>
                    </div>
                    <span class="badge badge-neutral">Closed</span>
                </div>
                <div class="recruiter-job-stats">
                    <div class="recruiter-stat">
                        <span class="recruiter-stat-number">15</span>
                        <span class="recruiter-stat-label">Applicants</span>
                    </div>
                    <div class="recruiter-stat">
                        <span class="recruiter-stat-number">3</span>
                        <span class="recruiter-stat-label">Bench candidates</span>
                    </div>
                    <div class="recruiter-stat">
                        <span class="recruiter-stat-number">1</span>
                        <span class="recruiter-stat-label">Under review</span>
                    </div>
                </div>
                <div class="job-card-footer">
                    <a href="/recruiter/jobs/3/bench" class="btn-ghost btn-sm">⭐ View bench</a>
                    <a href="/recruiter/jobs/3/apps" class="btn-ghost btn-sm">View applicants</a>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection