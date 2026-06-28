@extends('layout')

@section('title', 'Job Detail')

@section('content')
<div class="container">

    {{-- Back link --}}
    <a href="/dashboard" class="back-link">← Back to jobs</a>

    <div class="job-detail-grid">

        {{-- LEFT COLUMN: Main info --}}
        <div class="job-detail-main">

            {{-- Job Header --}}
            <div class="card job-detail-header">
                <div class="job-detail-top">
                    <div>
                        <h1 class="job-detail-title">{{ $job['title'] ?? 'Frontend Developer' }}</h1>
                        <p class="job-detail-company">{{ $job['company'] ?? 'Nexus Technologies' }}</p>
                        <div class="job-detail-meta">
                            <span>📍 {{ $job['location'] ?? 'Lahore, Pakistan' }}</span>
                            <span>💼 {{ $job['type'] ?? 'Full-time' }}</span>
                            <span>🕐 Posted {{ $job['posted_at'] ?? '2 days ago' }}</span>
                        </div>
                    </div>
                    <div class="match-badge badge-match-high" style="font-size:1.1rem; padding: 10px 20px;">
                        {{ $job['match_percent'] ?? '85' }}% match
                    </div>
                </div>

                <hr class="divider">

                {{-- Apply button --}}
                <form method="POST" action="/jobs/{{ $job['id'] ?? 1 }}/apply">
                    @csrf
                    <button type="submit" class="btn-primary btn-lg">Apply now</button>
                </form>
            </div>

            {{-- Job Description --}}
            <div class="card mt-md">
                <h2 class="section-title">About this role</h2>
                <p class="text-muted">
                    {{ $job['description'] ?? 'We are looking for a talented Frontend Developer to join our growing team. You will be responsible for building and maintaining high-quality web applications using modern technologies.' }}
                </p>
            </div>

            {{-- Responsibilities --}}
            <div class="card mt-md">
                <h2 class="section-title">Responsibilities</h2>
                <ul class="detail-list">
                    <li>Build responsive web interfaces using HTML, CSS, and JavaScript</li>
                    <li>Collaborate with designers and backend developers</li>
                    <li>Write clean, maintainable code following best practices</li>
                    <li>Participate in code reviews and team meetings</li>
                    <li>Optimize applications for performance and scalability</li>
                </ul>
            </div>

        </div>

        {{-- RIGHT COLUMN: Match info --}}
        <div class="job-detail-sidebar">

            {{-- Match breakdown --}}
            <div class="card">
                <h3 class="card-title mb-md">Your match breakdown</h3>

                {{-- Match meter --}}
                <div class="match-meter-wrap">
                    <div class="match-meter-bar">
                        <div class="match-meter-fill" style="width: {{ $job['match_percent'] ?? 85 }}%; background-color: var(--color-match-high);"></div>
                    </div>
                    <span class="match-meter-label">{{ $job['match_percent'] ?? 85 }}%</span>
                </div>

                <hr class="divider">

                {{-- Skills you have --}}
                <div class="skill-section">
                    <p class="skill-section-label have">✓ Skills you have</p>
                    <div class="job-skills">
                        <span class="badge badge-success">HTML</span>
                        <span class="badge badge-success">CSS</span>
                        <span class="badge badge-success">JavaScript</span>
                    </div>
                </div>

                {{-- Skills you're missing --}}
                <div class="skill-section mt-md">
                    <p class="skill-section-label missing">✗ Skills to learn</p>
                    <div class="job-skills">
                        <span class="badge badge-danger">React</span>
                        <span class="badge badge-danger">TypeScript</span>
                    </div>
                </div>
            </div>

            {{-- Required skills --}}
            <div class="card mt-md">
                <h3 class="card-title mb-md">Required skills</h3>
                <div class="job-skills">
                    <span class="badge">HTML</span>
                    <span class="badge">CSS</span>
                    <span class="badge">JavaScript</span>
                    <span class="badge missing-skill">React</span>
                    <span class="badge missing-skill">TypeScript</span>
                </div>
            </div>

            {{-- Salary --}}
            <div class="card mt-md">
                <h3 class="card-title mb-md">Compensation</h3>
                <p class="stat-number" style="font-size:1.5rem;">{{ $job['salary'] ?? 'PKR 80,000–120,000' }}</p>
                <p class="text-muted text-small">per month</p>
            </div>

        </div>
    </div>
</div>
@endsection