@extends('layout')

@section('title', 'Create account')

@section('content')
<div class="container">
    <div class="auth-card">

        {{-- Header --}}
        <div class="auth-header">
            <h1 class="auth-title">Create your account</h1>
            <p class="auth-subtitle">Start matching with jobs that fit you</p>
        </div>

        {{-- Register Form --}}
        <form method="POST" action="/register">
            @csrf

            {{-- Full Name --}}
            <div class="form-group">
                <label class="form-label" for="name">Full name</label>
                <input
                    class="form-input"
                    type="text"
                    id="name"
                    name="name"
                    placeholder="Saba Fatima"
                    value="{{ old('name') }}"
                    required
                    autofocus
                >
                @error('name')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </div>

            {{-- Email --}}
            <div class="form-group">
                <label class="form-label" for="email">Email address</label>
                <input
                    class="form-input"
                    type="email"
                    id="email"
                    name="email"
                    placeholder="you@example.com"
                    value="{{ old('email') }}"
                    required
                >
                @error('email')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </div>

            {{-- Role --}}
            <div class="form-group">
                <label class="form-label" for="role">I am a</label>
                <select class="form-select" id="role" name="role" required>
                    <option value="" disabled selected>Select your role</option>
                    <option value="jobseeker" {{ old('role') == 'jobseeker' ? 'selected' : '' }}>Job Seeker</option>
                    <option value="recruiter" {{ old('role') == 'recruiter' ? 'selected' : '' }}>Recruiter</option>
                </select>
                @error('role')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </div>

            {{-- Password --}}
            <div class="form-group">
                <label class="form-label" for="password">Password</label>
                <input
                    class="form-input"
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Min. 8 characters"
                    required
                >
                @error('password')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </div>

            {{-- Confirm Password --}}
            <div class="form-group">
                <label class="form-label" for="password_confirmation">Confirm password</label>
                <input
                    class="form-input"
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    placeholder="Repeat your password"
                    required
                >
            </div>

            {{-- Submit --}}
            <button type="submit" class="btn-primary btn-full">Create account</button>

        </form>

        {{-- Divider --}}
        <div class="auth-divider">
            <span>Already have an account?</span>
        </div>

        {{-- Login link --}}
        <a href="/login" class="btn-secondary btn-full">Log in instead</a>

    </div>
</div>
@endsection