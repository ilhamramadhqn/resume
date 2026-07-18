<!DOCTYPE html>
<html lang="en" class="bg-ink">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#070a08">
    <title>@yield('title', $profile?->full_name ?? 'Ilham Ramadhan') · Portfolio</title>
    <meta name="description" content="@yield('description', $profile?->seo_description ?? 'Professional resume and portfolio website.')">
    <meta property="og:title" content="@yield('title', $profile?->full_name ?? 'Ilham Ramadhan') · Portfolio">
    <meta property="og:description" content="@yield('description', $profile?->seo_description ?? 'Professional resume and portfolio website.')">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <link rel="canonical" href="{{ url()->current() }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script type="application/ld+json">{!! json_encode([
        '@context' => 'https://schema.org', '@type' => 'Person',
        'name' => $profile?->full_name ?? 'Ilham Ramadhan', 'jobTitle' => $profile?->job_title,
        'email' => $profile?->email, 'telephone' => $profile?->phone,
        'sameAs' => $socialLinks?->pluck('url')->values() ?? [],
    ], JSON_UNESCAPED_SLASHES) !!}</script>
</head>
<body class="min-h-screen font-sans antialiased">
    <header class="sticky top-0 z-50 border-b border-subtle bg-[#070a08]/85 backdrop-blur-xl">
        <div class="container-site flex h-18 items-center justify-between">
            <a href="{{ route('home') }}" class="group flex items-center gap-3" aria-label="Home">
                <span class="grid size-9 place-items-center rounded-full bg-accent text-sm font-black text-ink transition group-hover:rotate-6">IR</span>
                <span class="hidden text-sm font-bold tracking-tight sm:block">Ilham Ramadhan</span>
            </a>
            <nav class="hidden items-center gap-6 lg:flex" aria-label="Main navigation">
                @foreach(['home' => 'Home', 'about' => 'About', 'experience' => 'Experience', 'portfolio.index' => 'Portfolio', 'skills' => 'Skills', 'certificates' => 'Certificates'] as $routeName => $label)
                    <a href="{{ route($routeName) }}" class="nav-link {{ request()->routeIs($routeName, $routeName === 'portfolio.index' ? 'portfolio.*' : '') ? 'active' : '' }}">{{ $label }}</a>
                @endforeach
            </nav>
            <div class="flex items-center gap-3">
                <a href="{{ route('contact') }}" class="btn-primary hidden !px-5 !py-2.5 sm:inline-flex">Let's talk <span aria-hidden="true">↗</span></a>
                <button type="button" data-menu-toggle aria-expanded="false" class="grid size-10 place-items-center rounded-full border border-subtle lg:hidden" aria-label="Open navigation">
                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-width="1.8" d="M4 7h16M4 12h16M4 17h16"/></svg>
                </button>
            </div>
        </div>
        <nav data-mobile-menu class="container-site hidden border-t border-subtle py-4 lg:hidden" aria-label="Mobile navigation">
            <div class="grid grid-cols-2 gap-2">
                @foreach(['home' => 'Home', 'about' => 'About', 'experience' => 'Experience', 'portfolio.index' => 'Portfolio', 'skills' => 'Skills', 'certificates' => 'Certificates', 'contact' => 'Contact'] as $routeName => $label)
                    <a href="{{ route($routeName) }}" class="rounded-xl px-3 py-2.5 text-sm font-semibold text-muted hover:bg-white/5 hover:text-white">{{ $label }}</a>
                @endforeach
            </div>
        </nav>
    </header>

    @if(session('success'))
        <div class="container-site pt-5"><div class="rounded-2xl border border-accent/30 bg-accent/10 px-5 py-4 text-sm text-accent">{{ session('success') }}</div></div>
    @endif

    <main>@yield('content')</main>

    <footer class="mt-24 border-t border-subtle">
        <div class="container-site grid gap-10 py-12 md:grid-cols-[1.4fr_1fr_1fr]">
            <div>
                <div class="mb-4 flex items-center gap-3"><span class="grid size-9 place-items-center rounded-full bg-accent text-sm font-black text-ink">IR</span><span class="font-bold">Ilham Ramadhan</span></div>
                <p class="max-w-md text-sm leading-7 text-muted">Building dependable web products that turn complex operational needs into clear, useful experiences.</p>
            </div>
            <div>
                <p class="mb-4 text-xs font-bold uppercase tracking-[.2em] text-muted">Explore</p>
                <div class="grid gap-2 text-sm"><a href="{{ route('portfolio.index') }}" class="hover:text-accent">Selected work</a><a href="{{ route('experience') }}" class="hover:text-accent">Experience</a><a href="{{ route('resume.download') }}" class="hover:text-accent">Download CV</a></div>
            </div>
            <div>
                <p class="mb-4 text-xs font-bold uppercase tracking-[.2em] text-muted">Connect</p>
                <div class="grid gap-2 text-sm">
                    @foreach($socialLinks ?? [] as $link)<a href="{{ $link->url }}" target="_blank" rel="noreferrer" class="hover:text-accent">{{ $link->platform }} ↗</a>@endforeach
                    @if($profile?->email)<a href="mailto:{{ $profile->email }}" class="hover:text-accent">{{ $profile->email }}</a>@endif
                </div>
            </div>
        </div>
        <div class="container-site flex flex-col gap-2 border-t border-subtle py-6 text-xs text-muted sm:flex-row sm:items-center sm:justify-between"><p>© {{ now()->year }} Ilham Ramadhan.</p><p>Designed and built with Laravel.</p></div>
    </footer>
</body>
</html>
