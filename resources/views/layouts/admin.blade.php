<!DOCTYPE html>
<html lang="en" class="bg-ink">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="theme-color" content="#070a08"><meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') · Portfolio CMS</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen font-sans antialiased">
    <div class="min-h-screen lg:grid lg:grid-cols-[260px_1fr]">
        <aside data-mobile-menu class="fixed inset-y-0 left-0 z-50 hidden w-[280px] border-r border-subtle bg-[#090d0a] p-5 lg:sticky lg:top-0 lg:block lg:h-screen lg:w-auto">
            <div class="flex items-center justify-between"><a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3"><span class="grid size-9 place-items-center rounded-full bg-accent text-sm font-black text-ink">IR</span><div><p class="text-sm font-black">Portfolio CMS</p><p class="text-[10px] uppercase tracking-[.16em] text-muted">Admin workspace</p></div></a><button data-menu-toggle aria-expanded="true" class="grid size-9 place-items-center rounded-full border border-subtle lg:hidden" aria-label="Close menu">×</button></div>
            <nav class="mt-10 space-y-1">
                @foreach([
                    ['admin.dashboard', 'Dashboard', '⌂'], ['admin.profile.*', 'Profile', '◉'], ['admin.experiences.*', 'Experience', '↗'], ['admin.educations.*', 'Education', '◇'], ['admin.skills.*', 'Skills', '✦'], ['admin.certificates.*', 'Certificates', '□'], ['admin.projects.*', 'Portfolio', '▦'], ['admin.social-links.*', 'Social Links', '∞'], ['admin.resume.*', 'Resume PDF', '↓'],
                ] as [$pattern, $label, $icon])
                    @php($route = str_replace(['.*', '*'], ['.index', ''], $pattern))
                    @if($pattern === 'admin.dashboard') @php($route = 'admin.dashboard') @endif
                    @if($pattern === 'admin.profile.*') @php($route = 'admin.profile.edit') @endif
                    @if($pattern === 'admin.resume.*') @php($route = 'admin.resume.edit') @endif
                    <a href="{{ route($route) }}" class="admin-link {{ request()->routeIs($pattern) ? 'active' : '' }}"><span class="grid size-7 place-items-center rounded-lg bg-white/[.035] text-xs text-accent">{{ $icon }}</span>{{ $label }}</a>
                @endforeach
            </nav>
            <div class="absolute inset-x-5 bottom-5"><a href="{{ route('home') }}" target="_blank" class="admin-link">↗ View website</a><form action="{{ route('admin.logout') }}" method="POST">@csrf<button class="admin-link w-full" type="submit">← Sign out</button></form></div>
        </aside>
        <main class="min-w-0">
            <header class="sticky top-0 z-30 flex h-18 items-center justify-between border-b border-subtle bg-[#070a08]/85 px-5 backdrop-blur-xl sm:px-8"><button data-menu-toggle aria-expanded="false" class="grid size-10 place-items-center rounded-full border border-subtle lg:hidden" aria-label="Open menu"><svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-width="1.8" d="M4 7h16M4 12h16M4 17h16"/></svg></button><div class="hidden lg:block"><p class="text-xs uppercase tracking-[.16em] text-muted">Signed in as</p><p class="text-sm font-bold">{{ auth()->user()->name }}</p></div><a href="{{ route('home') }}" target="_blank" class="btn-secondary !px-4 !py-2 text-xs">Preview site ↗</a></header>
            <div class="p-5 sm:p-8 lg:p-10">
                @if(session('success'))<div class="mb-6 rounded-2xl border border-accent/25 bg-accent/8 px-5 py-4 text-sm text-accent">{{ session('success') }}</div>@endif
                @if($errors->any())<div class="mb-6 rounded-2xl border border-red-500/25 bg-red-500/8 px-5 py-4 text-sm text-red-300"><p class="font-bold">Please review the highlighted fields.</p><ul class="mt-2 list-disc pl-5">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
                @yield('content')
            </div>
        </main>
    </div>

    <dialog data-crop-dialog class="crop-dialog m-auto w-[min(92vw,760px)] rounded-[2rem] border border-subtle bg-[#0d120f] p-0 text-white shadow-2xl shadow-black/70">
        <div class="border-b border-subtle px-6 py-5 sm:px-7">
            <p class="text-xs font-bold uppercase tracking-[.16em] text-accent">Image editor</p>
            <h2 data-crop-title class="mt-2 text-xl font-black">Crop image</h2>
            <p data-crop-description class="mt-1 text-sm text-muted">Drag to reposition and scroll or pinch to zoom.</p>
        </div>
        <div class="bg-black/40 p-4 sm:p-6">
            <div class="h-[min(58vh,520px)] overflow-hidden rounded-2xl bg-black">
                <img data-crop-image class="block max-w-full" alt="Image selected for cropping">
            </div>
        </div>
        <div class="flex flex-col-reverse gap-3 border-t border-subtle px-6 py-5 sm:flex-row sm:justify-end sm:px-7">
            <button type="button" data-crop-cancel class="btn-secondary">Cancel</button>
            <button type="button" data-crop-apply class="btn-primary">Apply crop</button>
        </div>
    </dialog>
</body>
</html>
