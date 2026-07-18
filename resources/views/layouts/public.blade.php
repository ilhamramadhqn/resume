<!DOCTYPE html>
<html lang="en" class="bg-ink">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#070a08">
    <title>@yield('title', $profile?->full_name ?? 'Ilham Ramadhan') &middot; Portfolio</title>
    <meta name="description" content="@yield('description', $profile?->seo_description ?? 'Professional resume and portfolio website.')">
    <meta property="og:title" content="@yield('title', $profile?->full_name ?? 'Ilham Ramadhan') &middot; Portfolio">
    <meta property="og:description" content="@yield('description', $profile?->seo_description ?? 'Professional resume and portfolio website.')">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <link rel="canonical" href="{{ url()->current() }}">
    <script>document.documentElement.classList.add('js')</script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script type="application/ld+json">{!! json_encode([
        '@context' => 'https://schema.org', '@type' => 'Person',
        'name' => $profile?->full_name ?? 'Ilham Ramadhan', 'jobTitle' => $profile?->job_title,
        'email' => $profile?->email, 'telephone' => $profile?->phone,
        'sameAs' => $socialLinks?->pluck('url')->values() ?? [],
    ], JSON_UNESCAPED_SLASHES) !!}</script>
</head>
<body id="top" class="min-h-screen font-sans antialiased">
    <a href="#main-content" class="fixed left-4 top-4 z-[100] -translate-y-24 rounded-full bg-accent px-4 py-2 text-sm font-bold text-ink transition focus:translate-y-0">Skip to content</a>

    <header class="sticky top-0 z-50 border-b border-subtle bg-[#070a08]/88 backdrop-blur-xl">
        <div class="container-site flex h-18 items-center justify-between">
            <a href="{{ route('home') }}" class="group flex items-center gap-3" aria-label="Home">
                <span class="grid size-9 place-items-center rounded-full bg-accent text-sm font-black text-ink transition group-hover:rotate-6">IR</span>
                <span class="hidden text-sm font-bold tracking-tight sm:block">Ilham Ramadhan</span>
            </a>

            <nav class="hidden items-center gap-6 lg:flex" aria-label="Main navigation">
                @foreach(['home' => 'Home', 'about' => 'About', 'experience' => 'Experience', 'portfolio.index' => 'Portfolio', 'skills' => 'Skills', 'certificates' => 'Certificates'] as $routeName => $label)
                    @php($active = request()->routeIs($routeName) || ($routeName === 'portfolio.index' && request()->routeIs('portfolio.*')))
                    <a href="{{ route($routeName) }}" class="nav-link {{ $active ? 'active' : '' }}" @if($active) aria-current="page" @endif>{{ $label }}</a>
                @endforeach
            </nav>

            <div class="flex items-center gap-3">
                <a href="{{ route('contact') }}" class="btn-primary hidden !px-5 !py-2.5 sm:inline-flex">Let&apos;s talk <span aria-hidden="true">&nearr;</span></a>
                <button type="button" data-menu-toggle aria-expanded="false" class="icon-button lg:hidden" aria-label="Open navigation">
                    <svg data-menu-open-icon class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-width="1.8" d="M4 7h16M4 12h16M4 17h16"/></svg>
                    <svg data-menu-close-icon class="hidden size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-width="1.8" d="m6 6 12 12M18 6 6 18"/></svg>
                </button>
            </div>
        </div>
    </header>

    <div data-menu-backdrop class="fixed inset-0 z-40 hidden bg-black/70 backdrop-blur-sm lg:hidden"></div>
    <nav data-mobile-menu class="surface fixed inset-x-4 top-[5.5rem] z-[60] hidden max-h-[calc(100vh-7rem)] overflow-y-auto rounded-[1.75rem] p-3 shadow-2xl shadow-black/60 lg:hidden" aria-label="Mobile navigation">
        <div class="px-2 pb-2 pt-1"><p class="text-xs font-bold uppercase tracking-[.18em] text-muted">Navigate</p></div>
        <div class="grid gap-1">
            @foreach(['home' => 'Home', 'about' => 'About', 'experience' => 'Experience', 'portfolio.index' => 'Portfolio', 'skills' => 'Skills', 'certificates' => 'Certificates', 'contact' => 'Contact'] as $routeName => $label)
                @php($active = request()->routeIs($routeName) || ($routeName === 'portfolio.index' && request()->routeIs('portfolio.*')))
                <a href="{{ route($routeName) }}" class="mobile-nav-link {{ $active ? 'active' : '' }}" @if($active) aria-current="page" @endif><span>{{ $label }}</span><span aria-hidden="true">&nearr;</span></a>
            @endforeach
        </div>
        <div class="mt-2 border-t border-subtle p-2 pt-4">
            <a href="{{ route('resume.download') }}" class="btn-secondary w-full !rounded-2xl">Download CV <span aria-hidden="true">&darr;</span></a>
        </div>
    </nav>

    @if(session('success'))
        <div class="container-site pt-5" data-toast role="status" aria-live="polite">
            <div class="toast border-accent/30 bg-[#111a0d]/95 text-accent">
                <div class="flex gap-3"><span class="mt-0.5 grid size-5 shrink-0 place-items-center rounded-full bg-accent text-xs font-black text-ink">&#10003;</span><p>{{ session('success') }}</p></div>
                <button type="button" data-toast-dismiss class="text-muted transition hover:text-white" aria-label="Dismiss notification">&times;</button>
            </div>
        </div>
    @endif

    <main id="main-content">@yield('content')</main>

    <footer class="mt-24 border-t border-subtle bg-black/10">
        <div class="container-site grid gap-10 py-12 md:grid-cols-[1.4fr_1fr_1fr]">
            <div>
                <div class="mb-4 flex items-center gap-3"><span class="grid size-9 place-items-center rounded-full bg-accent text-sm font-black text-ink">IR</span><span class="font-bold">Ilham Ramadhan</span></div>
                <p class="max-w-md text-sm leading-7 text-muted">Building dependable web products that turn complex operational needs into clear, useful experiences.</p>
            </div>
            <div>
                <p class="mb-4 text-xs font-bold uppercase tracking-[.2em] text-muted">Explore</p>
                <div class="grid gap-2 text-sm"><a href="{{ route('portfolio.index') }}" class="transition hover:text-accent">Selected work</a><a href="{{ route('experience') }}" class="transition hover:text-accent">Experience</a><a href="{{ route('resume.download') }}" class="transition hover:text-accent">Download CV</a></div>
            </div>
            <div>
                <p class="mb-4 text-xs font-bold uppercase tracking-[.2em] text-muted">Connect</p>
                <div class="grid gap-2 text-sm">
                    @foreach($socialLinks ?? [] as $link)<a href="{{ $link->url }}" target="_blank" rel="noreferrer" class="transition hover:text-accent">{{ $link->platform }} &nearr;</a>@endforeach
                    @if($profile?->email)<a href="mailto:{{ $profile->email }}" class="break-all transition hover:text-accent">{{ $profile->email }}</a>@endif
                </div>
            </div>
        </div>
        <div class="container-site flex flex-col gap-3 border-t border-subtle py-6 text-xs text-muted sm:flex-row sm:items-center sm:justify-between">
            <p>&copy; {{ now()->year }} Ilham Ramadhan.</p>
            <div class="flex items-center gap-5"><p>Designed and built with Laravel.</p><a href="#top" class="font-bold text-white transition hover:text-accent">Back to top &uarr;</a></div>
        </div>
    </footer>
</body>
</html>
