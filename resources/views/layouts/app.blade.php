<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@hasSection('title')@yield('title') · @endif Draftly</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <style>
        :root { --navy: #03203D; --stone: #639CC5; --scarlet: #EB2F33; --white: #FFFFFF; }
        * { box-sizing: border-box; }
        body { margin: 0; background: var(--navy); color: var(--white); font-family: system-ui, sans-serif; line-height: 1.6; }
        a { color: inherit; }
        h1 { border-bottom: 3px solid var(--scarlet); padding-bottom: .4rem; }
        nav { display: flex; flex-wrap: wrap; gap: 1rem; align-items: center; padding: 1rem 5%; border-bottom: 3px solid var(--stone); }
        nav .brand { margin-right: auto; display: flex; gap: .6rem; align-items: center; font: 700 1.5rem Georgia, serif; text-decoration: none; }
        nav form { margin: 0; }
        main { max-width: 60rem; margin: 2rem auto; padding: 0 1rem; }
        .card { border: 2px solid var(--stone); border-radius: 12px; padding: 1.5rem; max-width: 26rem; margin: 0 auto; }
        label { display: block; margin-top: 1rem; font-weight: 600; }
        input:not([type=checkbox]) { width: 100%; padding: .6rem; border: 2px solid var(--stone); border-radius: 8px; font: inherit; background: var(--white); color: var(--navy); }
        button { background: var(--scarlet); color: var(--white); border: 0; border-radius: 8px; padding: .5rem 1.2rem; font: inherit; font-weight: 700; cursor: pointer; }
        .card button { width: 100%; margin-top: 1.25rem; }
        .error { display: block; background: var(--white); color: #b3141a; padding: 0 .5rem; border-radius: 4px; }
        .flash { border-left: 6px solid var(--scarlet); background: var(--stone); color: var(--navy); font-weight: 600; padding: .75rem 1rem; }
        #preloader { position: fixed; inset: 0; z-index: 99; display: flex; align-items: center; justify-content: center; background: var(--navy); transition: opacity .4s, visibility .4s; }
        #preloader.done { opacity: 0; visibility: hidden; }
        #preloader span { font: italic 700 clamp(3rem, 14vw, 6rem) Georgia, serif; opacity: 0; animation: write .6s ease-out forwards; }
        #preloader span:nth-child(even) { color: var(--stone); }
        #preloader span:first-child { color: var(--scarlet); }
        @keyframes write { from { opacity: 0; transform: translateY(30px) rotate(-20deg); } to { opacity: 1; transform: none; } }
    </style>
    <noscript><style>#preloader { display: none; }</style></noscript>
</head>
<body>
    <div id="preloader" role="status" aria-label="Loading Draftly"><span style="animation-delay:0.00s">D</span><span style="animation-delay:0.18s">r</span><span style="animation-delay:0.36s">a</span><span style="animation-delay:0.54s">f</span><span style="animation-delay:0.72s">t</span><span style="animation-delay:0.90s">l</span><span style="animation-delay:1.08s">y</span></div>
    <nav>
        <a class="brand" href="{{ route('home') }}"><img src="{{ asset('favicon.svg') }}" alt="" width="36" height="36">Draftly</a>
        @auth
            <span>{{ auth()->user()->name }}</span>
            <form method="POST" action="{{ route('logout') }}">@csrf <button>Log out</button></form>
        @else
            <a href="{{ route('login') }}">Log in</a>
            <a href="{{ route('register') }}">Register</a>
        @endauth
    </nav>
    <main>
        @if (session('success'))
            <p class="flash">{{ session('success') }}</p>
        @endif
        @yield('content')
    </main>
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
</body>
</html>
