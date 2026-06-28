@extends('layout')

@section('title', 'Upload Documents')

@section('content')
<div class="container">

    {{-- Page Header --}}
    <div class="dashboard-header">
        <div>
            <h1 class="dashboard-title">Document Upload</h1>
            <p class="text-muted">Upload your CV and documents to get verified and appear on the recruiter bench.</p>
        </div>
        <span class="badge badge-success" style="font-size:0.85rem; padding: 6px 14px;">⭐ Premium member</span>
    </div>

    {{-- Info banner --}}
    <div class="alert alert-info mb-lg">
        📋 Documents are reviewed by Chiaro admin within <strong>24 hours</strong>. Once verified, you'll receive a verified badge and appear on recruiter bench shortlists.
    </div>

    <div class="documents-upload-grid">

        {{-- LEFT: Upload form --}}
        <div>
            <div class="card">
                <h2 class="section-title">Upload your CV</h2>

                <form method="POST" action="/documents" enctype="multipart/form-data">
                    @csrf

                    {{-- CV Upload --}}
                    <div class="form-group">
                        <label class="form-label" for="cv">CV / Resume</label>
                        <div class="upload-zone" id="uploadZone">
                            <div class="upload-icon">📄</div>
                            <p class="upload-text">Drag and drop your CV here</p>
                            <p class="upload-hint">or</p>
                            <label for="cv" class="btn-secondary btn-sm" style="cursor:pointer;">Browse file</label>
                            <input
                                type="file"
                                id="cv"
                                name="cv"
                                accept=".pdf,.doc,.docx"
                                style="display:none;"
                                onchange="showFileName(this)"
                            >
                            <p class="upload-hint mt-sm" id="fileName">PDF, DOC, DOCX — max 5MB</p>
                        </div>
                    </div>

                    {{-- Additional notes --}}
                    <div class="form-group">
                        <label class="form-label" for="notes">Additional notes (optional)</label>
                        <textarea
                            class="form-textarea"
                            id="notes"
                            name="notes"
                            placeholder="Any additional context for the admin reviewing your documents..."
                            rows="3"
                        ></textarea>
                    </div>

                    <button type="submit" class="btn-primary btn-full">Submit for verification</button>
                </form>
            </div>
        </div>

        {{-- RIGHT: Status + info --}}
        <div>

            {{-- Verification status --}}
            <div class="card">
                <h3 class="card-title mb-md">Verification status</h3>

                <div class="verification-status">
                    <div class="vstep vstep-done">
                        <div class="vstep-dot dot-success"></div>
                        <div class="vstep-body">
                            <p class="vstep-title">Premium activated</p>
                            <p class="vstep-meta">June 20, 2026</p>
                        </div>
                    </div>
                    <div class="vstep vstep-active">
                        <div class="vstep-dot dot-warning"></div>
                        <div class="vstep-body">
                            <p class="vstep-title">Document upload</p>
                            <p class="vstep-meta">Waiting for your upload</p>
                        </div>
                    </div>
                    <div class="vstep">
                        <div class="vstep-dot" style="background:var(--color-border);"></div>
                        <div class="vstep-body">
                            <p class="vstep-title" style="color:var(--color-text-muted);">Admin review</p>
                            <p class="vstep-meta">Within 24 hours</p>
                        </div>
                    </div>
                    <div class="vstep">
                        <div class="vstep-dot" style="background:var(--color-border);"></div>
                        <div class="vstep-body">
                            <p class="vstep-title" style="color:var(--color-text-muted);">Verified ⭐</p>
                            <p class="vstep-meta">Appear on bench</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- What happens next --}}
            <div class="card mt-md">
                <h3 class="card-title mb-md">What happens after upload?</h3>
                <ul class="diff-list">
                    <li>📋 Admin reviews your document</li>
                    <li>✅ You receive a verified badge</li>
                    <li>⭐ You appear on recruiter bench</li>
                    <li>🔔 You get notified when a recruiter views you</li>
                </ul>
            </div>

        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
function showFileName(input) {
    const fileName = input.files[0]?.name;
    if (fileName) {
        document.getElementById('fileName').textContent = '📄 ' + fileName;
    }
}

// Drag and drop highlight
const zone = document.getElementById('uploadZone');
zone.addEventListener('dragover', (e) => {
    e.preventDefault();
    zone.classList.add('upload-zone-active');
});
zone.addEventListener('dragleave', () => {
    zone.classList.remove('upload-zone-active');
});
zone.addEventListener('drop', (e) => {
    e.preventDefault();
    zone.classList.remove('upload-zone-active');
    const file = e.dataTransfer.files[0];
    if (file) {
        document.getElementById('fileName').textContent = '📄 ' + file.name;
    }
});
</script>
@endsection