@extends('layout')

@section('title', 'Verified Bench Candidates')

@section('content')
<div class="container">

    {{-- Back link --}}
    <a href="/recruiter/dashboard" class="back-link">← Back to dashboard</a>

    {{-- Page Header --}}
    <div class="dashboard-header">
        <div>
            <h1 class="dashboard-title">⭐ Verified Bench</h1>
            <p class="text-muted">Pre-qualified candidates whose skills match <strong>Frontend Developer</strong>. Ranked by fit.</p>
        </div>
        <div class="flex gap-sm">
            <a href="/recruiter/jobs/1/apps" class="btn-ghost btn-sm">View all applicants</a>
        </div>
    </div>

    {{-- Info banner --}}
    <div class="alert alert-info mb-lg">
        ⭐ These are <strong>verified Premium users</strong> whose skill profiles match your job requirements. They have been notified and are ready to hear from you.
    </div>

    {{-- Bench candidates list --}}
    <div class="bench-list">

        {{-- Candidate 1 --}}
        <div class="bench-card">
            <div class="bench-left">
                <div class="bench-avatar">SA</div>
                <div class="bench-info">
                    <h3 class="bench-name">Saba Aslam</h3>
                    <p class="bench-meta">Lahore, Pakistan · Premium ⭐</p>
                    <div class="job-skills mt-sm">
                        <span class="badge badge-success">HTML</span>
                        <span class="badge badge-success">CSS</span>
                        <span class="badge badge-success">JavaScript</span>
                        <span class="badge badge-success">React</span>
                        <span class="badge badge-danger">TypeScript</span>
                    </div>
                </div>
            </div>
            <div class="bench-right">
                <div class="match-badge badge-match-high" style="font-size:1rem; padding: 8px 18px;">92% match</div>
                <div class="bench-actions">
                    <a href="#" class="btn-primary btn-sm">Contact</a>
                    <a href="#" class="btn-ghost btn-sm">View profile</a>
                </div>
            </div>
        </div>

        {{-- Candidate 2 --}}
        <div class="bench-card">
            <div class="bench-left">
                <div class="bench-avatar">AR</div>
                <div class="bench-info">
                    <h3 class="bench-name">Areeha Rauf</h3>
                    <p class="bench-meta">Lahore, Pakistan · Premium ⭐</p>
                    <div class="job-skills mt-sm">
                        <span class="badge badge-success">HTML</span>
                        <span class="badge badge-success">CSS</span>
                        <span class="badge badge-success">JavaScript</span>
                        <span class="badge badge-danger">React</span>
                        <span class="badge badge-danger">TypeScript</span>
                    </div>
                </div>
            </div>
            <div class="bench-right">
                <div class="match-badge badge-match-high" style="font-size:1rem; padding: 8px 18px;">78% match</div>
                <div class="bench-actions">
                    <a href="#" class="btn-primary btn-sm">Contact</a>
                    <a href="#" class="btn-ghost btn-sm">View profile</a>
                </div>
            </div>
        </div>

        {{-- Candidate 3 --}}
        <div class="bench-card">
            <div class="bench-left">
                <div class="bench-avatar">MK</div>
                <div class="bench-info">
                    <h3 class="bench-name">Maria Khan</h3>
                    <p class="bench-meta">Karachi, Pakistan · Premium ⭐</p>
                    <div class="job-skills mt-sm">
                        <span class="badge badge-success">HTML</span>
                        <span class="badge badge-success">CSS</span>
                        <span class="badge badge-danger">JavaScript</span>
                        <span class="badge badge-danger">React</span>
                        <span class="badge badge-danger">TypeScript</span>
                    </div>
                </div>
            </div>
            <div class="bench-right">
                <div class="match-badge badge-match-mid" style="font-size:1rem; padding: 8px 18px;">61% match</div>
                <div class="bench-actions">
                    <a href="#" class="btn-primary btn-sm">Contact</a>
                    <a href="#" class="btn-ghost btn-sm">View profile</a>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection