@extends('layout')

@section('title', 'Upgrade to Premium')

@section('content')
<div class="container">

    {{-- Page Header --}}
    <div class="upgrade-header">
        <div class="hero-badge">⭐ Premium membership</div>
        <h1 class="upgrade-title">Unlock your full potential</h1>
        <p class="upgrade-subtitle">Get verified, get found by recruiters, and get AI-powered career guidance.</p>
    </div>

    {{-- Pricing cards --}}
    <div class="pricing-grid">

        {{-- Free plan --}}
        <div class="pricing-card">
            <div class="pricing-top">
                <h2 class="pricing-name">Free</h2>
                <div class="pricing-price">PKR 0 <span class="pricing-period">/ month</span></div>
                <p class="text-muted text-small">Everything you need to get started.</p>
            </div>
            <hr class="divider">
            <ul class="pricing-features">
                <li class="feature-item feature-yes">✅ Browse all jobs</li>
                <li class="feature-item feature-yes">✅ See match percentages</li>
                <li class="feature-item feature-yes">✅ Add unlimited skills</li>
                <li class="feature-item feature-yes">✅ Apply to jobs</li>
                <li class="feature-item feature-no">❌ Verified badge</li>
                <li class="feature-item feature-no">❌ Appear on recruiter bench</li>
                <li class="feature-item feature-no">❌ Upload CV / documents</li>
                <li class="feature-item feature-no">❌ AI career consultancy</li>
            </ul>
            <div class="pricing-action">
                <button class="btn-ghost btn-full" disabled>Current plan</button>
            </div>
        </div>

        {{-- Premium plan --}}
        <div class="pricing-card pricing-featured">
            <div class="pricing-top">
                <div class="pricing-badge">Most popular</div>
                <h2 class="pricing-name">Premium</h2>
                <div class="pricing-price">PKR 999 <span class="pricing-period">/ month</span></div>
                <p class="text-muted text-small">For serious job seekers who want results.</p>
            </div>
            <hr class="divider">
            <ul class="pricing-features">
                <li class="feature-item feature-yes">✅ Everything in Free</li>
                <li class="feature-item feature-yes">✅ Verified badge on profile</li>
                <li class="feature-item feature-yes">✅ Appear on recruiter bench</li>
                <li class="feature-item feature-yes">✅ Upload CV / documents</li>
                <li class="feature-item feature-yes">✅ AI career consultancy</li>
                <li class="feature-item feature-yes">✅ Priority in search results</li>
                <li class="feature-item feature-yes">✅ Get notified when benched</li>
                <li class="feature-item feature-yes">✅ Cancel anytime</li>
            </ul>
            <div class="pricing-action">
                <form method="POST" action="/upgrade/checkout">
                    @csrf
                    <button type="submit" class="btn-primary btn-full btn-lg">Upgrade now — PKR 999/mo</button>
                </form>
            </div>
        </div>

    </div>

    {{-- Why premium --}}
    <div class="upgrade-why">
        <h2 class="text-center mb-lg">Why go Premium?</h2>
        <div class="steps-grid">
            <div class="step-card">
                <div class="step-number">⭐</div>
                <h3 class="step-title">Get on the bench</h3>
                <p class="text-muted text-small">Recruiters actively search our verified bench for candidates. You can't be found without Premium.</p>
            </div>
            <div class="step-card">
                <div class="step-number">🤖</div>
                <h3 class="step-title">AI career advice</h3>
                <p class="text-muted text-small">Get personalized guidance on which skills to learn next for any specific job you're targeting.</p>
            </div>
            <div class="step-card">
                <div class="step-number">✅</div>
                <h3 class="step-title">Verified badge</h3>
                <p class="text-muted text-small">A verified badge signals to recruiters that your profile and documents have been reviewed by Chiaro.</p>
            </div>
        </div>
    </div>

</div>
@endsection