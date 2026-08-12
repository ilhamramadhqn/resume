@php($siteName = \App\Models\Setting::value('site_name'))
@php($siteInitials = \App\Models\Setting::value('site_initials'))
<!DOCTYPE html>
<html lang="en" class="site">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f5f6fc" media="(prefers-color-scheme: light)">
    <meta name="theme-color" content="#080a16" media="(prefers-color-scheme: dark)">
    <link rel="icon" href="{{ route('favicon') }}" type="image/svg+xml">
    <title>@yield('title', $profile?->full_name ?? $siteName) &middot; Portfolio</title>
    <meta name="description" content="@yield('description', $profile?->seo_description ?? 'Professional resume and portfolio website.')">
    <meta property="og:title" content="@yield('title', $profile?->full_name ?? $siteName) &middot; Portfolio">
    <meta property="og:description" content="@yield('description', $profile?->seo_description ?? 'Professional resume and portfolio website.')">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <link rel="canonical" href="{{ url()->current() }}">
    <script>
        // Applied before first paint so a chosen theme never flashes the other one.
        (function () {
            var stored = null;
            try { stored = localStorage.getItem('theme'); } catch (error) { stored = null; }
            if (stored === 'dark' || stored === 'light') document.documentElement.setAttribute('data-theme', stored);
            document.documentElement.classList.add('js');
        })();
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script type="application/ld+json">{!! json_encode([
        '@context' => 'https://schema.org', '@type' => 'Person',
        'name' => $profile?->full_name ?? $siteName, 'jobTitle' => $profile?->job_title,
        'email' => $profile?->email, 'telephone' => $profile?->phone,
        'sameAs' => $socialLinks?->pluck('url')->values() ?? [],
    ], JSON_UNESCAPED_SLASHES) !!}</script>
</head>
<body id="top" class="min-h-screen font-sans antialiased">
    <a href="#main-content" class="btn-primary fixed left-4 top-4 z-[100] -translate-y-24 !px-4 !py-2 text-sm transition focus:translate-y-0">Skip to content</a>

    <header class="site-header sticky top-0 z-50">
        <div class="container-site flex h-18 items-center justify-between">
            <a href="{{ route('home') }}" class="group flex items-center gap-3" aria-label="Home">
                <span class="brand-mark grid size-9 place-items-center rounded-2xl text-sm font-black transition group-hover:rotate-6">{{ $siteInitials }}</span>
                <span class="hidden text-sm font-bold tracking-tight sm:block">{{ $siteName }}</span>
            </a>

            <nav class="hidden items-center gap-6 lg:flex" aria-label="Main navigation">
                @foreach(['home' => 'Home', 'about' => 'About', 'experience' => 'Experience', 'portfolio.index' => 'Portfolio', 'skills' => 'Skills', 'certificates' => 'Certificates'] as $routeName => $label)
                    @php($active = request()->routeIs($routeName) || ($routeName === 'portfolio.index' && request()->routeIs('portfolio.*')))
                    <a href="{{ route($routeName) }}" class="nav-link {{ $active ? 'active' : '' }}" @if($active) aria-current="page" @endif>{{ $label }}</a>
                @endforeach
            </nav>

            <div class="flex items-center gap-3">
                @include('components.theme-toggle')
                <a href="{{ route('contact') }}" class="btn-primary hidden !px-5 !py-2.5 sm:inline-flex">Let&apos;s talk <span aria-hidden="true">&nearr;</span></a>
                <button type="button" data-menu-toggle aria-expanded="false" class="icon-button lg:hidden" aria-label="Open navigation">
                    <svg data-menu-open-icon class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-width="1.8" d="M4 7h16M4 12h16M4 17h16"/></svg>
                    <svg data-menu-close-icon class="hidden size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-width="1.8" d="m6 6 12 12M18 6 6 18"/></svg>
                </button>
            </div>
        </div>
    </header>

    <div data-menu-backdrop class="fixed inset-0 z-40 hidden bg-[#06081a]/55 backdrop-blur-sm lg:hidden"></div>
    <nav data-mobile-menu class="surface fixed inset-x-4 top-[5.5rem] z-[60] hidden max-h-[calc(100vh-7rem)] overflow-y-auto rounded-[1.75rem] p-3 lg:hidden" aria-label="Mobile navigation">
        <div class="px-2 pb-2 pt-1"><p class="text-xs font-bold uppercase tracking-[.18em] text-muted">Navigate</p></div>
        <div class="grid gap-1">
            @foreach(['home' => 'Home', 'about' => 'About', 'experience' => 'Experience', 'portfolio.index' => 'Portfolio', 'skills' => 'Skills', 'certificates' => 'Certificates', 'contact' => 'Contact'] as $routeName => $label)
                @php($active = request()->routeIs($routeName) || ($routeName === 'portfolio.index' && request()->routeIs('portfolio.*')))
                <a href="{{ route($routeName) }}" class="mobile-nav-link {{ $active ? 'active' : '' }}" @if($active) aria-current="page" @endif><span>{{ $label }}</span><span aria-hidden="true">&nearr;</span></a>
            @endforeach
        </div>
        <div class="divider-soft mt-2 border-t p-2 pt-4">
            <a href="{{ route('resume.download') }}" class="btn-secondary w-full !rounded-2xl">Download CV <span aria-hidden="true">&darr;</span></a>
        </div>
    </nav>

    @if(session('success'))
        <div class="container-site pt-5" data-toast role="status" aria-live="polite">
            <div class="toast surface text-accent">
                <div class="flex gap-3"><span class="brand-mark mt-0.5 grid size-5 shrink-0 place-items-center rounded-full text-xs font-black">&#10003;</span><p>{{ session('success') }}</p></div>
                <button type="button" data-toast-dismiss class="text-muted transition hover:text-accent" aria-label="Dismiss notification">&times;</button>
            </div>
        </div>
    @endif

    <main id="main-content">@yield('content')</main>

    <footer class="divider-soft surface-tint mt-16 border-t">
        <div class="container-site grid gap-10 py-12 md:grid-cols-[1.4fr_1fr_1fr]">
            <div>
                <div class="mb-4 flex items-center gap-3"><span class="brand-mark grid size-9 place-items-center rounded-2xl text-sm font-black">{{ $siteInitials }}</span><span class="font-bold">{{ $siteName }}</span></div>
                <p class="max-w-md text-sm leading-7 text-muted">{{ \App\Models\Setting::value('site_tagline') }}</p>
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
        <div class="container-site divider-soft flex flex-col gap-3 border-t py-6 text-xs text-muted sm:flex-row sm:items-center sm:justify-between">
            <p>&copy; {{ now()->year }} {{ $siteName }}.</p>
            <div class="flex items-center gap-5"><p>{{ \App\Models\Setting::value('footer_note') }}</p><a href="#top" class="font-bold transition hover:text-accent">Back to top &uarr;</a></div>
        </div>
    </footer>
</body>
</html>
