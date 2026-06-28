@extends('layout')

@section('title', 'Approve Recruiters')

@section('content')
<div class="container">

    {{-- Back link --}}
    <a href="/admin" class="back-link">← Back to admin</a>

    {{-- Page Header --}}
    <div class="dashboard-header">
        <div>
            <h1 class="dashboard-title">Approve Recruiters</h1>
            <p class="text-muted">Review and approve recruiter registration requests.</p>
        </div>
    </div>

    {{-- Pending approvals --}}
    <div class="section">
        <h2 class="section-title">Pending approval <span class="badge badge-warning" style="vertical-align:middle;">4</span></h2>

        <div class="recruiter-approval-list">

            {{-- Recruiter 1 --}}
            <div class="approval-card">
                <div class="approval-left">
                    <div class="bench-avatar">NT</div>
                    <div>
                        <h3 class="bench-name">Nexus Technologies</h3>
                        <p class="bench-meta">contact@nexustech.pk · Lahore</p>
                        <p class="bench-meta">Registered: June 25, 2026</p>
                    </div>
                </div>
                <div class="approval-actions">
                    <form method="POST" action="/admin/recruiters/1/approve" style="display:inline;">
                        @csrf
                        <button type="submit" class="btn-primary btn-sm">Approve</button>
                    </form>
                    <form method="POST" action="/admin/recruiters/1/reject" style="display:inline;">
                        @csrf
                        <button type="submit" class="btn-ghost btn-sm" style="color:var(--color-match-low); border-color:var(--color-match-low);">Reject</button>
                    </form>
                </div>
            </div>

            {{-- Recruiter 2 --}}
            <div class="approval-card">
                <div class="approval-left">
                    <div class="bench-avatar">CH</div>
                    <div>
                        <h3 class="bench-name">CreativeHub</h3>
                        <p class="bench-meta">hr@creativehub.io · Remote</p>
                        <p class="bench-meta">Registered: June 24, 2026</p>
                    </div>
                </div>
                <div class="approval-actions">
                    <form method="POST" action="/admin/recruiters/2/approve" style="display:inline;">
                        @csrf
                        <button type="submit" class="btn-primary btn-sm">Approve</button>
                    </form>
                    <form method="POST" action="/admin/recruiters/2/reject" style="display:inline;">
                        @csrf
                        <button type="submit" class="btn-ghost btn-sm" style="color:var(--color-match-low); border-color:var(--color-match-low);">Reject</button>
                    </form>
                </div>
            </div>

            {{-- Recruiter 3 --}}
            <div class="approval-card">
                <div class="approval-left">
                    <div class="bench-avatar">TF</div>
                    <div>
                        <h3 class="bench-name">TechFlow</h3>
                        <p class="bench-meta">jobs@techflow.pk · Karachi</p>
                        <p class="bench-meta">Registered: June 23, 2026</p>
                    </div>
                </div>
                <div class="approval-actions">
                    <form method="POST" action="/admin/recruiters/3/approve" style="display:inline;">
                        @csrf
                        <button type="submit" class="btn-primary btn-sm">Approve</button>
                    </form>
                    <form method="POST" action="/admin/recruiters/3/reject" style="display:inline;">
                        @csrf
                        <button type="submit" class="btn-ghost btn-sm" style="color:var(--color-match-low); border-color:var(--color-match-low);">Reject</button>
                    </form>
                </div>
            </div>

        </div>
    </div>

    {{-- Already approved --}}
    <div class="section">
        <h2 class="section-title">Already approved</h2>

        <div class="recruiter-approval-list">

            <div class="approval-card">
                <div class="approval-left">
                    <div class="bench-avatar">AC</div>
                    <div>
                        <h3 class="bench-name">Analytics Co</h3>
                        <p class="bench-meta">hr@analyticsco.pk · Islamabad</p>
                        <p class="bench-meta">Approved: June 20, 2026</p>
                    </div>
                </div>
                <div class="approval-actions">
                    <span class="badge badge-success">Approved</span>
                </div>
            </div>

        </div>
    </div>

</div>
@endsection