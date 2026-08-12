<!DOCTYPE html>
<html lang="en" class="site">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f5f6fc" media="(prefers-color-scheme: light)">
    <meta name="theme-color" content="#080a16" media="(prefers-color-scheme: dark)">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" href="{{ route('favicon') }}" type="image/svg+xml">
    <title>@yield('title', 'Admin') &middot; Portfolio CMS</title>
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
</head>
<body class="min-h-screen font-sans antialiased">
    <a href="#admin-content" class="fixed left-4 top-4 z-[100] -translate-y-24 rounded-full bg-accent px-4 py-2 text-sm font-bold text-ink transition focus:translate-y-0">Skip to content</a>

    <div class="min-h-screen lg:grid lg:grid-cols-[260px_1fr]">
        <div data-menu-backdrop class="fixed inset-0 z-40 hidden bg-[#06081a]/55 backdrop-blur-sm lg:hidden"></div>
        <aside data-mobile-menu class="admin-sidebar fixed inset-y-0 left-0 z-50 hidden w-[min(86vw,300px)] overflow-y-auto border-r p-5 lg:sticky lg:top-0 lg:block lg:h-screen lg:w-auto">
            <div class="flex items-center justify-between">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
                    <span class="grid size-10 place-items-center rounded-full bg-accent text-sm font-black text-ink">{{ \App\Models\Setting::value('site_initials') }}</span>
                    <div><p class="text-sm font-black">Portfolio CMS</p><p class="text-[10px] uppercase tracking-[.16em] text-muted">Admin workspace</p></div>
                </a>
                <button type="button" data-menu-toggle aria-expanded="true" class="icon-button !size-9 lg:hidden" aria-label="Close menu">
                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-width="1.8" d="m6 6 12 12M18 6 6 18"/></svg>
                </button>
            </div>

            <nav class="mt-9 space-y-1" aria-label="Admin navigation">
                @foreach([
                    ['admin.dashboard', 'Dashboard', '01'], ['admin.profile.*', 'Profile', '02'], ['admin.experiences.*', 'Experience', '03'], ['admin.educations.*', 'Education', '04'], ['admin.skills.*', 'Skills', '05'], ['admin.certificates.*', 'Certificates', '06'], ['admin.projects.*', 'Portfolio', '07'], ['admin.social-links.*', 'Social Links', '08'], ['admin.resume.*', 'Resume PDF', '09'], ['admin.settings.*', 'Settings', '10'], ['admin.account.*', 'Account Security', '11'],
                ] as [$pattern, $label, $icon])
                    @php($route = str_replace(['.*', '*'], ['.index', ''], $pattern))
                    @if($pattern === 'admin.dashboard') @php($route = 'admin.dashboard') @endif
                    @if($pattern === 'admin.profile.*') @php($route = 'admin.profile.edit') @endif
                    @if($pattern === 'admin.resume.*') @php($route = 'admin.resume.edit') @endif
                    @if($pattern === 'admin.settings.*') @php($route = 'admin.settings.edit') @endif
                    @if($pattern === 'admin.account.*') @php($route = 'admin.account.edit') @endif
                    @php($active = request()->routeIs($pattern))
                    <a href="{{ route($route) }}" class="admin-link {{ $active ? 'active' : '' }}" @if($active) aria-current="page" @endif><span class="grid size-7 place-items-center rounded-lg surface-tint text-[9px] font-black tracking-wider text-accent">{{ $icon }}</span>{{ $label }}</a>
                @endforeach
            </nav>

            <div class="mt-6 border-t border-subtle pt-3">
                <a href="{{ route('home') }}" target="_blank" class="admin-link">&nearr; View website</a>
                <form action="{{ route('admin.logout') }}" method="POST">@csrf<button class="admin-link w-full" type="submit">&larr; Sign out</button></form>
            </div>
        </aside>

        <main class="min-w-0">
            <header class="site-header sticky top-0 z-30 flex h-18 items-center justify-between px-5 sm:px-8">
                <div class="flex min-w-0 items-center gap-3">
                    <button type="button" data-menu-toggle aria-expanded="false" class="icon-button shrink-0 lg:hidden" aria-label="Open menu">
                        <svg data-menu-open-icon class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path stroke-width="1.8" stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16"/></svg>
                        <svg data-menu-close-icon class="hidden size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-width="1.8" d="m6 6 12 12M18 6 6 18"/></svg>
                    </button>
                    <div class="min-w-0">
                        <p class="hidden text-xs uppercase tracking-[.16em] text-muted lg:block">Signed in as</p>
                        <p class="truncate text-sm font-bold lg:hidden">@yield('title', 'Dashboard')</p>
                        <p class="hidden text-sm font-bold lg:block">{{ auth()->user()->name }}</p>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    @include('components.theme-toggle')
                    <a href="{{ route('home') }}" target="_blank" class="btn-secondary !px-4 !py-2 text-xs">Preview site <span aria-hidden="true">&nearr;</span></a>
                </div>
            </header>

            <div id="admin-content" class="mx-auto max-w-[1600px] p-5 sm:p-8 lg:p-10">
                @if(session('success'))
                    <div class="mb-6" data-toast role="status" aria-live="polite"><div class="toast surface text-accent"><div class="flex gap-3"><span class="mt-0.5 grid size-5 shrink-0 place-items-center rounded-full bg-accent text-xs font-black text-ink">&#10003;</span><p>{{ session('success') }}</p></div><button type="button" data-toast-dismiss class="text-muted hover:text-accent" aria-label="Dismiss notification">&times;</button></div></div>
                @endif
                @if($errors->any())
                    <div class="toast toast-danger mb-6" role="alert"><div><p class="font-bold">Please review the highlighted fields.</p><ul class="mt-2 list-disc space-y-1 pl-5">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div></div>
                @endif
                @yield('content')
            </div>
        </main>
    </div>

    <dialog data-crop-dialog class="crop-dialog surface-panel m-auto w-[min(92vw,760px)] rounded-[2rem] p-0">
        <div class="border-b border-subtle px-6 py-5 sm:px-7">
            <p class="text-xs font-bold uppercase tracking-[.16em] text-accent">Image editor</p>
            <h2 data-crop-title class="mt-2 text-xl font-black">Crop image</h2>
            <p data-crop-description class="mt-1 text-sm text-muted">Drag to reposition and scroll or pinch to zoom.</p>
        </div>
        <div class="surface-tint p-4 sm:p-6"><div class="h-[min(58vh,520px)] overflow-hidden rounded-2xl bg-[#06081a]"><img data-crop-image class="block max-w-full" alt="Image selected for cropping"></div></div>
        <div class="flex flex-col-reverse gap-3 border-t border-subtle px-6 py-5 sm:flex-row sm:justify-end sm:px-7">
            <button type="button" data-crop-cancel class="btn-secondary">Cancel</button>
            <button type="button" data-crop-apply class="btn-primary">Apply crop</button>
        </div>
    </dialog>
</body>
</html>
