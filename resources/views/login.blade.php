@extends('layout')

@section('title', 'Log in')

@section('content')
<div class="container">
    <div class="auth-card">

        {{-- Header --}}
        <div class="auth-header">
            <h1 class="auth-title">Welcome back</h1>
            <p class="auth-subtitle">Log in to your Chiaro account</p>
        </div>

        {{-- Login Form --}}
        <form method="POST" action="/login">
            @csrf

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
                    autofocus
                >
                @error('email')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </div>

            {{-- Password --}}
            <div class="form-group">
                <div class="flex-between">
                    <label class="form-label" for="password">Password</label>
                    <a href="/forgot-password" class="form-hint">Forgot password?</a>
                </div>
                <input
                    class="form-input"
                    type="password"
                    id="password"
                    name="password"
                    placeholder="••••••••"
                    required
                >
                @error('password')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </div>

            {{-- Remember me --}}
            <div class="form-group remember-row">
                <label class="checkbox-label">
                    <input type="checkbox" name="remember">
                    <span>Remember me for 30 days</span>
                </label>
            </div>

            {{-- Submit --}}
            <button type="submit" class="btn-primary btn-full">Log in</button>

        </form>

        {{-- Divider --}}
        <div class="auth-divider">
            <span>Don't have an account?</span>
        </div>

        {{-- Register link --}}
        <a href="/register" class="btn-secondary btn-full">Create an account</a>

    </div>
</div>
@endsection