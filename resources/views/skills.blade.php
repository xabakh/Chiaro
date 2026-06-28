@extends('layout')

@section('title', 'My Skills')

@section('content')
<div class="container">

    {{-- Page Header --}}
    <div class="dashboard-header">
        <div>
            <h1 class="dashboard-title">My Skills</h1>
            <p class="text-muted">Add skills to your profile to get better job matches.</p>
        </div>
    </div>

    <div class="skills-grid">

        {{-- LEFT: Add a skill --}}
        <div class="card">
            <h2 class="section-title">Add a skill</h2>

            <form method="POST" action="/skills">
                @csrf

                <div class="form-group">
                    <label class="form-label" for="skill_name">Skill name</label>
                    <input
                        class="form-input"
                        type="text"
                        id="skill_name"
                        name="skill_name"
                        placeholder="e.g. Python, Figma, SQL"
                        required
                    >
                </div>

                <div class="form-group">
                    <label class="form-label" for="proficiency">Proficiency level</label>
                    <select class="form-select" id="proficiency" name="proficiency" required>
                        <option value="" disabled selected>Select level</option>
                        <option value="beginner">Beginner — I know the basics</option>
                        <option value="intermediate">Intermediate — I use it regularly</option>
                        <option value="advanced">Advanced — I'm confident and fast</option>
                        <option value="expert">Expert — I could teach it</option>
                    </select>
                </div>

                <button type="submit" class="btn-primary btn-full">Add skill</button>
            </form>
        </div>

        {{-- RIGHT: Current skills --}}
        <div>
            <h2 class="section-title">Your current skills</h2>

            {{-- Empty state --}}
            {{-- Show this when user has no skills yet --}}
            {{-- @if(count($skills) === 0) --}}
            <div class="empty-state card">
                <p class="empty-icon">🎯</p>
                <p class="empty-title">No skills yet</p>
                <p class="text-muted text-small">Add your first skill to start getting matched with jobs.</p>
            </div>
            {{-- @endif --}}

            {{-- Skill list (shown when Areeha wires backend) --}}
            {{-- @foreach($skills as $skill) --}}

            {{-- DUMMY skills for now --}}
            <div class="skill-list">

                <div class="skill-item">
                    <div class="skill-item-left">
                        <span class="skill-name">HTML</span>
                        <span class="proficiency-badge proficiency-advanced">Advanced</span>
                    </div>
                    <form method="POST" action="/skills/1/delete">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-ghost btn-sm skill-delete">Remove</button>
                    </form>
                </div>

                <div class="skill-item">
                    <div class="skill-item-left">
                        <span class="skill-name">CSS</span>
                        <span class="proficiency-badge proficiency-advanced">Advanced</span>
                    </div>
                    <form method="POST" action="/skills/2/delete">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-ghost btn-sm skill-delete">Remove</button>
                    </form>
                </div>

                <div class="skill-item">
                    <div class="skill-item-left">
                        <span class="skill-name">JavaScript</span>
                        <span class="proficiency-badge proficiency-intermediate">Intermediate</span>
                    </div>
                    <form method="POST" action="/skills/3/delete">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-ghost btn-sm skill-delete">Remove</button>
                    </form>
                </div>

                <div class="skill-item">
                    <div class="skill-item-left">
                        <span class="skill-name">Python</span>
                        <span class="proficiency-badge proficiency-beginner">Beginner</span>
                    </div>
                    <form method="POST" action="/skills/4/delete">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-ghost btn-sm skill-delete">Remove</button>
                    </form>
                </div>

            </div>
            {{-- @endforeach --}}

        </div>
    </div>
</div>
@endsection