@extends('layout')

@section('title', 'Verify Documents')

@section('content')
<div class="container">

    {{-- Back link --}}
    <a href="/admin" class="back-link">← Back to admin</a>

    {{-- Page Header --}}
    <div class="dashboard-header">
        <div>
            <h1 class="dashboard-title">Verify Documents</h1>
            <p class="text-muted">Review uploaded documents and verify Premium users.</p>
        </div>
    </div>

    {{-- Pending documents --}}
    <div class="section">
        <h2 class="section-title">Pending verification <span class="badge badge-warning" style="vertical-align:middle;">7</span></h2>

        <div class="documents-list">

            {{-- Document 1 --}}
            <div class="document-card">
                <div class="document-left">
                    <div class="document-icon">📄</div>
                    <div>
                        <h3 class="bench-name">Saba Aslam</h3>
                        <p class="bench-meta">CV / Resume · Uploaded June 25, 2026</p>
                        <p class="bench-meta">saba.aslam@email.com · Lahore</p>
                    </div>
                </div>
                <div class="document-actions">
                    <a href="#" class="btn-ghost btn-sm">👁 Preview</a>
                    <form method="POST" action="/admin/documents/1/verify" style="display:inline;">
                        @csrf
                        <button type="submit" class="btn-primary btn-sm">Verify</button>
                    </form>
                    <form method="POST" action="/admin/documents/1/reject" style="display:inline;">
                        @csrf
                        <button type="submit" class="btn-ghost btn-sm" style="color:var(--color-match-low); border-color:var(--color-match-low);">Reject</button>
                    </form>
                </div>
            </div>

            {{-- Document 2 --}}
            <div class="document-card">
                <div class="document-left">
                    <div class="document-icon">📄</div>
                    <div>
                        <h3 class="bench-name">Maria Khan</h3>
                        <p class="bench-meta">CV / Resume · Uploaded June 24, 2026</p>
                        <p class="bench-meta">maria.khan@email.com · Karachi</p>
                    </div>
                </div>
                <div class="document-actions">
                    <a href="#" class="btn-ghost btn-sm">👁 Preview</a>
                    <form method="POST" action="/admin/documents/2/verify" style="display:inline;">
                        @csrf
                        <button type="submit" class="btn-primary btn-sm">Verify</button>
                    </form>
                    <form method="POST" action="/admin/documents/2/reject" style="display:inline;">
                        @csrf
                        <button type="submit" class="btn-ghost btn-sm" style="color:var(--color-match-low); border-color:var(--color-match-low);">Reject</button>
                    </form>
                </div>
            </div>

            {{-- Document 3 --}}
            <div class="document-card">
                <div class="document-left">
                    <div class="document-icon">📄</div>
                    <div>
                        <h3 class="bench-name">Ali Raza</h3>
                        <p class="bench-meta">CV / Resume · Uploaded June 23, 2026</p>
                        <p class="bench-meta">ali.raza@email.com · Islamabad</p>
                    </div>
                </div>
                <div class="document-actions">
                    <a href="#" class="btn-ghost btn-sm">👁 Preview</a>
                    <form method="POST" action="/admin/documents/3/verify" style="display:inline;">
                        @csrf
                        <button type="submit" class="btn-primary btn-sm">Verify</button>
                    </form>
                    <form method="POST" action="/admin/documents/3/reject" style="display:inline;">
                        @csrf
                        <button type="submit" class="btn-ghost btn-sm" style="color:var(--color-match-low); border-color:var(--color-match-low);">Reject</button>
                    </form>
                </div>
            </div>

        </div>
    </div>

    {{-- Verified documents --}}
    <div class="section">
        <h2 class="section-title">Already verified</h2>

        <div class="documents-list">

            <div class="document-card">
                <div class="document-left">
                    <div class="document-icon">✅</div>
                    <div>
                        <h3 class="bench-name">Areeha Rauf</h3>
                        <p class="bench-meta">CV / Resume · Verified June 20, 2026</p>
                        <p class="bench-meta">areeha.rauf@email.com · Lahore</p>
                    </div>
                </div>
                <div class="document-actions">
                    <span class="badge badge-success">Verified ⭐</span>
                </div>
            </div>

        </div>
    </div>

</div>
@endsection