<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Chiaro') — Match. Learn. Land.</title>

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    {{-- Global stylesheet --}}
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">

    {{-- Page-specific styles --}}
    @yield('styles')
</head>
<body>

    {{-- ===== NAV ===== --}}
    <nav class="navbar">
        <div class="nav-inner">

            {{-- Logo --}}
            <a href="/" class="nav-logo">Chiaro</a>

            {{-- Hamburger (mobile) --}}
            <button class="nav-toggle" id="navToggle" aria-label="Toggle menu">
                <span></span><span></span><span></span>
            </button>

            {{-- Nav links --}}
            <ul class="nav-links" id="navLinks">

                @auth
                    @if(auth()->user()->role === 'jobseeker')
                        <li><a href="/dashboard" class="nav-link">Dashboard</a></li>
                        <li><a href="/skills" class="nav-link">My Skills</a></li>
                        <li><a href="/applications" class="nav-link">Applications</a></li>
                        <li><a href="/notifications" class="nav-link">Notifications</a></li>
                    @elseif(auth()->user()->role === 'recruiter')
                        <li><a href="/recruiter/dashboard" class="nav-link">Dashboard</a></li>
                    @elseif(auth()->user()->role === 'admin')
                        <li><a href="/admin" class="nav-link">Admin Panel</a></li>
                    @endif

                    <li class="nav-user">
                        <span class="nav-username">{{ auth()->user()->name }}</span>
                        <form method="POST" action="/logout" style="display:inline;">
                            @csrf
                            <button type="submit" class="btn-ghost btn-sm">Log out</button>
                        </form>
                    </li>

                @endauth

                @guest
                    <li><a href="/login" class="nav-link">Log in</a></li>
                    <li><a href="/register" class="btn-primary btn-sm">Get started</a></li>
                @endguest

            </ul>
        </div>
    </nav>

    {{-- ===== FLASH MESSAGES ===== --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-error">{{ session('error') }}</div>
    @endif

    {{-- ===== MAIN CONTENT ===== --}}
    <main class="main-content">
        @yield('content')
    </main>

    {{-- ===== FOOTER ===== --}}
    <footer class="footer">
        <div class="footer-inner">
            <span class="footer-logo">Chiaro</span>
            <p class="footer-tagline">Match. Learn. Land.</p>
            <p class="footer-copy">&copy; {{ date('Y') }} Chiaro. Built at UMT Sialkot.</p>
        </div>
    </footer>

    {{-- Mobile nav toggle --}}
    <script>
        const toggle = document.getElementById('navToggle');
        const links  = document.getElementById('navLinks');
        toggle.addEventListener('click', () => {
            links.classList.toggle('open');
        });
    </script>

    {{-- Page-specific scripts --}}
    @yield('scripts')

</body>
</html>