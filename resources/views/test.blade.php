@extends('layout')

@section('title', 'Test Page')

@section('content')
<div class="container">
    <div class="card" style="max-width: 500px; margin: 60px auto;">
        <h2>It works! 🎉</h2>
        <p class="text-muted mt-md">Your Chiaro foundation is running. Layout + CSS are wired up correctly.</p>
        <div class="mt-lg flex gap-sm">
            <a href="#" class="btn-primary">Primary button</a>
            <a href="#" class="btn-secondary">Secondary</a>
            <a href="#" class="btn-ghost">Ghost</a>
        </div>
    </div>
</div>
@endsection