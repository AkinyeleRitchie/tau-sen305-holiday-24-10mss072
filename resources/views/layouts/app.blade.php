<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">
<head>
    <meta charset="utf-8">
    <script>
        try { document.documentElement.dataset.bsTheme = localStorage.getItem('draftlyTheme') || 'dark'; } catch (e) {}
    </script>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@hasSection('title')@yield('title') · @endif Draftly</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Lora:ital,wght@0,400;0,600;0,700;1,400&family=Playfair+Display:ital,wght@0,700;1,700&display=swap">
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
        /* fonts */
        body { font-family: 'Lora', Georgia, serif; line-height: 1.75; min-height: 100vh; }
        h1, h2, .brand, #preloader span { font-family: 'Playfair Display', Georgia, serif !important; }
        #preloader span { font-size: clamp(2.25rem, 9vw, 3.25rem); }

        /* drifting colour behind the glass */
        body::before, body::after { content: ""; position: fixed; z-index: -1; width: 55vmax; height: 55vmax; border-radius: 50%; pointer-events: none; animation: drift 16s ease-in-out infinite alternate; }
        body::before { top: -20vmax; left: -15vmax; background: radial-gradient(circle, rgba(99,156,197,.55), transparent 65%); }
        body::after { bottom: -22vmax; right: -15vmax; background: radial-gradient(circle, rgba(235,47,51,.38), transparent 65%); animation-delay: -8s; }
        @keyframes drift { to { transform: translate(14vw, 10vh) scale(1.2); } }

        /* glass */
        .navbar, .card, .list-group-item, .alert { background: rgba(255,255,255,.07); backdrop-filter: blur(14px); -webkit-backdrop-filter: blur(14px); }
        .card { --bs-card-bg: rgba(255,255,255,.07); --bs-card-border-color: rgba(255,255,255,.18); --bs-card-border-width: 1px; border-radius: 1.25rem; box-shadow: 0 10px 35px rgba(0,0,0,.3); }
        .navbar { position: sticky; top: 0; z-index: 10; border-bottom: 1px solid rgba(255,255,255,.15); }
        .form-control, .form-select { background-color: rgba(255,255,255,.08); border-color: rgba(255,255,255,.25); border-radius: .75rem; transition: .25s; }
        .form-control:focus, .form-select:focus { background-color: rgba(255,255,255,.14); border-color: var(--stone); box-shadow: 0 0 0 .25rem rgba(99,156,197,.35); }
        .form-select option { background: var(--navy); }

        /* hover */
        a { text-decoration: none; transition: color .25s; }
        .card { transition: translate .3s, box-shadow .3s, border-color .3s; }
        article.card:hover, form.card:hover { translate: 0 -6px; border-color: var(--stone); box-shadow: 0 18px 45px rgba(99,156,197,.3); }
        article.card h2 a::after { content: ""; position: absolute; inset: 0; }
        article.card:hover h2 a { color: var(--scarlet); }
        .btn { border-radius: 999px; transition: translate .2s, box-shadow .2s, background-color .2s, color .2s; }
        .btn:hover { translate: 0 -2px; box-shadow: 0 8px 20px rgba(0,0,0,.35); }
        .btn-primary:hover { box-shadow: 0 8px 22px rgba(235,47,51,.55); }
        .btn-outline-light:hover { background: var(--stone); border-color: var(--stone); color: var(--navy); }
        .navbar a:not(.brand) { background: linear-gradient(var(--scarlet), var(--scarlet)) left bottom / 0 2px no-repeat; transition: background-size .3s, color .25s; }
        .navbar a:not(.brand):hover { background-size: 100% 2px; color: var(--stone); }
        .brand img { transition: rotate .4s, scale .4s; }
        .brand:hover img { rotate: -10deg; scale: 1.15; }
        .list-group-item:hover { background: rgba(99,156,197,.3); }

        /* entrance */
        main h1, main .card, main .list-group-item { animation: rise .7s ease-out backwards; }
        main .row > :nth-child(2) .card { animation-delay: .1s; }
        main .row > :nth-child(3) .card { animation-delay: .2s; }
        main .row > :nth-child(4) .card { animation-delay: .3s; }
        main .row > :nth-child(5) .card { animation-delay: .4s; }
        main .row > :nth-child(6) .card { animation-delay: .5s; }
        @keyframes rise { from { opacity: 0; transform: translateY(28px); } }

        @media (prefers-reduced-motion: reduce) {
            body::before, body::after, main * { animation: none !important; }
        }
        /* light mode */
        #preloader { color: #fff; }
        [data-bs-theme=light] { --bs-body-bg: #eef4fa; --bs-body-color: var(--navy); --bs-link-color-rgb: 3,32,61; }
        [data-bs-theme=light] :is(.navbar, .card, .list-group-item, .alert) { background: rgba(255,255,255,.65); }
        [data-bs-theme=light] .card { --bs-card-border-color: rgba(3,32,61,.15); box-shadow: 0 10px 30px rgba(3,32,61,.12); }
        [data-bs-theme=light] :is(.form-control, .form-select) { background-color: #fff; border-color: rgba(3,32,61,.25); }
        [data-bs-theme=light] .form-select option { background: #fff; }
        [data-bs-theme=light] .btn-outline-light { color: var(--navy); border-color: var(--navy); }
        [data-bs-theme=light] .text-stone { color: #2f6690; }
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
            <button type="button" id="themeToggle" class="btn btn-outline-light btn-sm" aria-label="Switch between dark and light mode">🌓 Theme</button>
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
    <script>
        document.getElementById('themeToggle').addEventListener('click', () => {
            const root = document.documentElement;
            const next = root.dataset.bsTheme === 'light' ? 'dark' : 'light';
            root.dataset.bsTheme = next;
            try { localStorage.setItem('draftlyTheme', next); } catch (e) {}
        });
    </script>
</body>
</html>
