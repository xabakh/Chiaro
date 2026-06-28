@extends('layout')

@section('title', 'Notifications')

@section('content')
<div class="container">

    {{-- Page Header --}}
    <div class="dashboard-header">
        <div>
            <h1 class="dashboard-title">Notifications</h1>
            <p class="text-muted">Stay updated on your applications and matches.</p>
        </div>
        <button class="btn-ghost btn-sm">Mark all as read</button>
    </div>

    {{-- Notifications List --}}
    <div class="notif-list">

        {{-- Unread notification --}}
        <div class="notif-card notif-unread">
            <div class="notif-icon notif-icon-match">🎯</div>
            <div class="notif-body">
                <p class="notif-title">New high match job!</p>
                <p class="notif-text">You have a <strong>91% match</strong> with React Developer at TechFlow, Karachi.</p>
                <p class="notif-time">2 hours ago</p>
            </div>
            <a href="/jobs/3" class="btn-primary btn-sm">View job</a>
        </div>

        {{-- Unread notification --}}
        <div class="notif-card notif-unread">
            <div class="notif-icon notif-icon-bench">⭐</div>
            <div class="notif-body">
                <p class="notif-title">You're on the bench!</p>
                <p class="notif-text">A recruiter at Nexus Technologies added you to their verified candidate shortlist.</p>
                <p class="notif-time">5 hours ago</p>
            </div>
            <a href="/dashboard" class="btn-primary btn-sm">View</a>
        </div>

        {{-- Read notification --}}
        <div class="notif-card">
            <div class="notif-icon notif-icon-status">📋</div>
            <div class="notif-body">
                <p class="notif-title">Application status updated</p>
                <p class="notif-text">Your application for <strong>Frontend Developer</strong> at Nexus Technologies is now under review.</p>
                <p class="notif-time">Yesterday</p>
            </div>
            <a href="/applications" class="btn-ghost btn-sm">View</a>
        </div>

        {{-- Read notification --}}
        <div class="notif-card">
            <div class="notif-icon notif-icon-match">🎯</div>
            <div class="notif-body">
                <p class="notif-title">3 new jobs match your profile</p>
                <p class="notif-text">New jobs were posted that match your skills. Check your dashboard for details.</p>
                <p class="notif-time">2 days ago</p>
            </div>
            <a href="/dashboard" class="btn-ghost btn-sm">View</a>
        </div>

        {{-- Read notification --}}
        <div class="notif-card">
            <div class="notif-icon notif-icon-status">✅</div>
            <div class="notif-body">
                <p class="notif-title">Skills profile updated</p>
                <p class="notif-text">Your skill profile was updated. Your job matches have been recalculated.</p>
                <p class="notif-time">3 days ago</p>
            </div>
            <a href="/skills" class="btn-ghost btn-sm">View skills</a>
        </div>

    </div>
</div>
@endsection