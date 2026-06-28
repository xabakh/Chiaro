@extends('layout')

@section('title', 'Admin Dashboard')

@section('content')
<div class="container">

    {{-- Page Header --}}
    <div class="dashboard-header">
        <div>
            <h1 class="dashboard-title">Admin Dashboard</h1>
            <p class="text-muted">Manage the Chiaro platform — users, recruiters, and documents.</p>
        </div>
    </div>

    {{-- Stats Row --}}
    <div class="stats-row">
        <div class="stat-card">
            <span class="stat-number">142</span>
            <span class="stat-label">Total users</span>
        </div>
        <div class="stat-card">
            <span class="stat-number">18</span>
            <span class="stat-label">Recruiters</span>
        </div>
        <div class="stat-card">
            <span class="stat-number">4</span>
            <span class="stat-label">Pending approvals</span>
        </div>
        <div class="stat-card">
            <span class="stat-number">7</span>
            <span class="stat-label">Documents to verify</span>
        </div>
    </div>

    {{-- Quick actions --}}
    <div class="section">
        <h2 class="section-title">Quick actions</h2>
        <div class="admin-actions-grid">

            <a href="/admin/recruiters" class="admin-action-card">
                <div class="admin-action-icon">👤</div>
                <div>
                    <p class="admin-action-title">Approve recruiters</p>
                    <p class="text-muted text-small">4 pending approvals</p>
                </div>
                <span class="badge badge-warning">4 pending</span>
            </a>

            <a href="/admin/documents" class="admin-action-card">
                <div class="admin-action-icon">📄</div>
                <div>
                    <p class="admin-action-title">Verify documents</p>
                    <p class="text-muted text-small">7 documents awaiting review</p>
                </div>
                <span class="badge badge-warning">7 pending</span>
            </a>

        </div>
    </div>

    {{-- Recent activity --}}
    <div class="section">
        <h2 class="section-title">Recent activity</h2>
        <div class="activity-list">

            <div class="activity-item">
                <div class="activity-dot dot-success"></div>
                <div class="activity-body">
                    <p class="activity-text">New recruiter registered — <strong>Nexus Technologies</strong></p>
                    <p class="activity-time">2 hours ago</p>
                </div>
            </div>

            <div class="activity-item">
                <div class="activity-dot dot-warning"></div>
                <div class="activity-body">
                    <p class="activity-text">Document uploaded by <strong>Saba Aslam</strong> — awaiting verification</p>
                    <p class="activity-time">4 hours ago</p>
                </div>
            </div>

            <div class="activity-item">
                <div class="activity-dot dot-success"></div>
                <div class="activity-body">
                    <p class="activity-text">New user registered — <strong>Maria Khan</strong></p>
                    <p class="activity-time">Yesterday</p>
                </div>
            </div>

            <div class="activity-item">
                <div class="activity-dot dot-primary"></div>
                <div class="activity-body">
                    <p class="activity-text">Job posted by <strong>CreativeHub</strong> — UI/UX Designer</p>
                    <p class="activity-time">Yesterday</p>
                </div>
            </div>

            <div class="activity-item">
                <div class="activity-dot dot-success"></div>
                <div class="activity-body">
                    <p class="activity-text">Recruiter approved — <strong>TechFlow Karachi</strong></p>
                    <p class="activity-time">2 days ago</p>
                </div>
            </div>

        </div>
    </div>

</div>
@endsection