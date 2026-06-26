@extends('layout')

@section('title', 'Dashboard')

@section('content')
<div class="container">

    {{-- Page Header --}}
    <div class="dashboard-header">
        <div>
            <h1 class="dashboard-title">Good morning, {{ $user['name'] ?? 'Saba' }} 👋</h1>
            <p class="text-muted">Here are jobs matched to your skill profile — ranked by fit.</p>
        </div>
        <a href="/skills" class="btn-secondary">Update my skills</a>
    </div>

    {{-- Stats Row --}}
    <div class="stats-row">
        <div class="stat-card">
            <span class="stat-number">{{ $stats['total_jobs'] ?? '24' }}</span>
            <span class="stat-label">Jobs available</span>
        </div>
        <div class="stat-card">
            <span class="stat-number">{{ $stats['high_match'] ?? '6' }}</span>
            <span class="stat-label">High matches (70%+)</span>
        </div>
        <div class="stat-card">
            <span class="stat-number">{{ $stats['applied'] ?? '3' }}</span>
            <span class="stat-label">Applied so far</span>
        </div>
        <div class="stat-card">
            <span class="stat-number">{{ $stats['skills_count'] ?? '8' }}</span>
            <span class="stat-label">Skills in profile</span>
        </div>
    </div>

    {{-- Job Feed --}}
    <div class="section">
        <h2 class="section-title">Jobs for you</h2>

        <div class="job-list">

            {{-- Loop through real jobs when Areeha wires backend --}}
            {{-- @foreach($jobs as $job) --}}

            {{-- DUMMY CARDS for now so you can see the design --}}

            {{-- Job Card 1 - High match --}}
            <div class="job-card">
                <div class="job-card-top">
                    <div class="job-info">
                        <h3 class="job-title">Frontend Developer</h3>
                        <p class="job-company">Nexus Technologies · Lahore</p>
                        <p class="job-meta">Full-time · Posted 2 days ago</p>
                    </div>
                    <div class="match-badge badge-match-high">
                        85% match
                    </div>
                </div>
                <div class="job-skills">
                    <span class="badge">HTML</span>
                    <span class="badge">CSS</span>
                    <span class="badge">JavaScript</span>
                    <span class="badge missing-skill">React</span>
                    <span class="badge missing-skill">TypeScript</span>
                </div>
                <div class="job-card-footer">
                    <span class="missing-hint">Missing: React, TypeScript</span>
                    <a href="/jobs/1" class="btn-primary btn-sm">View job</a>
                </div>
            </div>

            {{-- Job Card 2 - Mid match --}}
            <div class="job-card">
                <div class="job-card-top">
                    <div class="job-info">
                        <h3 class="job-title">UI/UX Designer</h3>
                        <p class="job-company">CreativeHub · Remote</p>
                        <p class="job-meta">Contract · Posted 5 days ago</p>
                    </div>
                    <div class="match-badge badge-match-mid">
                        58% match
                    </div>
                </div>
                <div class="job-skills">
                    <span class="badge">Figma</span>
                    <span class="badge missing-skill">Adobe XD</span>
                    <span class="badge missing-skill">Prototyping</span>
                    <span class="badge missing-skill">User Research</span>
                </div>
                <div class="job-card-footer">
                    <span class="missing-hint">Missing: Adobe XD, Prototyping, User Research</span>
                    <a href="/jobs/2" class="btn-primary btn-sm">View job</a>
                </div>
            </div>

            {{-- Job Card 3 - Low match --}}
            <div class="job-card">
                <div class="job-card-top">
                    <div class="job-info">
                        <h3 class="job-title">Data Scientist</h3>
                        <p class="job-company">Analytics Co · Islamabad</p>
                        <p class="job-meta">Full-time · Posted 1 week ago</p>
                    </div>
                    <div class="match-badge badge-match-low">
                        32% match
                    </div>
                </div>
                <div class="job-skills">
                    <span class="badge">Python</span>
                    <span class="badge missing-skill">TensorFlow</span>
                    <span class="badge missing-skill">R</span>
                    <span class="badge missing-skill">SQL</span>
                    <span class="badge missing-skill">Statistics</span>
                </div>
                <div class="job-card-footer">
                    <span class="missing-hint">Missing: TensorFlow, R, SQL, Statistics</span>
                    <a href="/jobs/3" class="btn-primary btn-sm">View job</a>
                </div>
            </div>

            {{-- End loop --}}
            {{-- @endforeach --}}

        </div>
    </div>

</div>
@endsection