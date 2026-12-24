<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@hasSection('title')@yield('title') · @endif Draftly</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <style>
        :root { --navy: #03203D; --stone: #639CC5; --scarlet: #EB2F33; }
        [data-bs-theme=dark] { --bs-body-bg: var(--navy); --bs-body-color: #fff; --bs-border-color: var(--stone); --bs-link-color-rgb: 255,255,255; --bs-link-hover-color-rgb: 99,156,197; }
        .btn-primary { --bs-btn-bg: var(--scarlet); --bs-btn-border-color: var(--scarlet); --bs-btn-hover-bg: #c4181c; --bs-btn-hover-border-color: #c4181c; --bs-btn-active-bg: #c4181c; font-weight: 700; }
        .card { --bs-card-bg: transparent; --bs-card-border-color: var(--stone); --bs-card-border-width: 2px; }
        h1 { border-bottom: 3px solid var(--scarlet); padding-bottom: .4rem; }
        .navbar { border-bottom: 3px solid var(--stone); }
        .brand { font: 700 1.5rem Georgia, serif; }
        .text-stone { color: var(--stone); }
        .badge-publisher { background: var(--scarlet); }
        #preloader { position: fixed; inset: 0; z-index: 2000; display: flex; align-items: center; justify-content: center; background: var(--navy); transition: opacity .4s, visibility .4s; }
        #preloader.done { opacity: 0; visibility: hidden; }
        #preloader span { font: italic 700 clamp(3rem, 14vw, 6rem) Georgia, serif; opacity: 0; animation: write .6s ease-out forwards; }
        #preloader span:nth-child(even) { color: var(--stone); }
        #preloader span:first-child { color: var(--scarlet); }
        @keyframes write { from { opacity: 0; transform: translateY(30px) rotate(-20deg); } to { opacity: 1; transform: none; } }
    </style>
    <noscript><style>#preloader { display: none !important; }</style></noscript>
</head>
<body>
    @if (request()->routeIs('home'))
    <div id="preloader" role="status" aria-label="Loading Draftly">
        @foreach (str_split('Draftly') as $i => $letter)
            <span style="animation-delay: {{ $i * 0.18 }}s">{{ $letter }}</span>
        @endforeach
    </div>
    <script>
        (() => {
            const preloader = document.getElementById('preloader');
            const reloaded = performance.getEntriesByType('navigation')[0]?.type === 'reload';
            let seen = false;
            try {
                seen = sessionStorage.getItem('draftlyHomeSeen');
                sessionStorage.setItem('draftlyHomeSeen', '1');
            } catch (e) {}

            if (seen && !reloaded) {
                preloader.remove();
                return;
            }
            window.addEventListener('load', () => setTimeout(
                () => preloader.classList.add('done'),
                Math.max(0, 2000 - performance.now())
            ));
        })();
    </script>
    @endif

    <nav class="navbar">
        <div class="container gap-3 justify-content-start">
            <a class="navbar-brand brand me-auto d-flex align-items-center gap-2" href="{{ route('home') }}">
                <img src="{{ asset('favicon.svg') }}" alt="" width="36" height="36">Draftly
            </a>
            @auth
                <span>{{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">@csrf <button class="btn btn-primary btn-sm">Log out</button></form>
            @else
                <a href="{{ route('login') }}">Log in</a>
                <a href="{{ route('register') }}">Register</a>
            @endauth
        </div>
    </nav>

    <main class="container py-4">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @yield('content')
    </main>
</body>
</html>
