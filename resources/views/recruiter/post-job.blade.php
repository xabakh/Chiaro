@extends('layout')

@section('title', 'Post a Job')

@section('content')
<div class="container">

    {{-- Back link --}}
    <a href="/recruiter/dashboard" class="back-link">← Back to dashboard</a>

    <div class="post-job-grid">

        {{-- LEFT: Form --}}
        <div>
            <h1 class="dashboard-title">Post a new job</h1>
            <p class="text-muted mb-lg">Fill in the details below. Chiaro will automatically match your job with verified candidates.</p>

            <form method="POST" action="/recruiter/jobs">
                @csrf

                {{-- Job Title --}}
                <div class="form-group">
                    <label class="form-label" for="title">Job title</label>
                    <input
                        class="form-input"
                        type="text"
                        id="title"
                        name="title"
                        placeholder="e.g. Frontend Developer"
                        required
                    >
                </div>

                {{-- Job Type --}}
                <div class="form-group">
                    <label class="form-label" for="type">Job type</label>
                    <select class="form-select" id="type" name="type" required>
                        <option value="" disabled selected>Select type</option>
                        <option value="full-time">Full-time</option>
                        <option value="part-time">Part-time</option>
                        <option value="contract">Contract</option>
                        <option value="internship">Internship</option>
                        <option value="remote">Remote</option>
                    </select>
                </div>

                {{-- Location --}}
                <div class="form-group">
                    <label class="form-label" for="location">Location</label>
                    <input
                        class="form-input"
                        type="text"
                        id="location"
                        name="location"
                        placeholder="e.g. Lahore, Pakistan or Remote"
                        required
                    >
                </div>

                {{-- Salary --}}
                <div class="form-group">
                    <label class="form-label" for="salary">Salary range (PKR/month)</label>
                    <input
                        class="form-input"
                        type="text"
                        id="salary"
                        name="salary"
                        placeholder="e.g. 80,000 – 120,000"
                    >
                </div>

                {{-- Description --}}
                <div class="form-group">
                    <label class="form-label" for="description">Job description</label>
                    <textarea
                        class="form-textarea"
                        id="description"
                        name="description"
                        placeholder="Describe the role, responsibilities, and what you're looking for..."
                        rows="5"
                        required
                    ></textarea>
                </div>

                {{-- Required Skills --}}
                <div class="form-group">
                    <label class="form-label">Required skills</label>
                    <p class="form-hint mb-md">Add skills one by one. These will be used to match candidates.</p>

                    <div class="skills-input-row">
                        <input
                            class="form-input"
                            type="text"
                            id="skill-input"
                            placeholder="e.g. React"
                        >
                        <button type="button" class="btn-secondary" onclick="addSkill()">Add</button>
                    </div>

                    {{-- Skills tags appear here --}}
                    <div class="added-skills" id="addedSkills">
                        <span class="badge skill-tag">HTML <button type="button" onclick="removeSkill(this)">×</button></span>
                        <span class="badge skill-tag">CSS <button type="button" onclick="removeSkill(this)">×</button></span>
                        <span class="badge skill-tag">JavaScript <button type="button" onclick="removeSkill(this)">×</button></span>
                    </div>

                    {{-- Hidden input Areeha reads --}}
                    <input type="hidden" name="skills" id="skillsHidden" value="HTML,CSS,JavaScript">
                </div>

                <button type="submit" class="btn-primary btn-lg btn-full">Post job</button>

            </form>
        </div>

        {{-- RIGHT: Info panel --}}
        <div>
            <div class="card">
                <h3 class="card-title mb-md">⭐ How bench matching works</h3>
                <p class="text-muted text-small">After you post this job, Chiaro automatically finds verified Premium candidates whose skills match your requirements.</p>
                <hr class="divider">
                <ul class="diff-list">
                    <li>✅ Candidates are pre-verified by admin</li>
                    <li>✅ Ranked by match percentage</li>
                    <li>✅ Notified automatically</li>
                    <li>✅ Ready to interview immediately</li>
                </ul>
            </div>

            <div class="card mt-md">
                <h3 class="card-title mb-md">📋 Tips for better matches</h3>
                <ul class="diff-list">
                    <li>Be specific with skill names (React, not "frontend")</li>
                    <li>List only required skills, not nice-to-haves</li>
                    <li>Add a clear salary range to attract more applicants</li>
                </ul>
            </div>
        </div>

    </div>
</div>
@endsection

@section('scripts')
<script>
function addSkill() {
    const input = document.getElementById('skill-input');
    const skill = input.value.trim();
    if (!skill) return;

    const container = document.getElementById('addedSkills');
    const hidden = document.getElementById('skillsHidden');

    const tag = document.createElement('span');
    tag.className = 'badge skill-tag';
    tag.innerHTML = `${skill} <button type="button" onclick="removeSkill(this)">×</button>`;
    container.appendChild(tag);

    // Update hidden input
    const current = hidden.value ? hidden.value.split(',') : [];
    current.push(skill);
    hidden.value = current.join(',');

    input.value = '';
    input.focus();
}

function removeSkill(btn) {
    const tag = btn.parentElement;
    const skill = tag.textContent.replace('×', '').trim();
    const hidden = document.getElementById('skillsHidden');

    const current = hidden.value.split(',').filter(s => s.trim() !== skill);
    hidden.value = current.join(',');

    tag.remove();
}

// Allow Enter key to add skill
document.getElementById('skill-input').addEventListener('keypress', function(e) {
    if (e.key === 'Enter') {
        e.preventDefault();
        addSkill();
    }
});
</script>
@endsection