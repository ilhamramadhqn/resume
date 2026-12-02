@extends('layouts.public')

@php($siteName = $profile?->full_name ?? \App\Models\Setting::value('site_name'))
@section('title', $siteName.($profile?->job_title ? ' · '.$profile->job_title : ''))
@section('description', $profile?->seo_description ?? '')

@section('content')
<section class="container-site relative overflow-hidden pb-12 pt-10 sm:pt-12 lg:min-h-[calc(100vh-72px)] lg:py-16">
    <div class="pointer-events-none absolute -right-40 top-0 size-[32rem] rounded-full bg-accent/8 blur-[120px]"></div>
    <div class="grid items-center gap-14 lg:grid-cols-[1.15fr_.85fr]">
        <div class="relative z-10 reveal">
            @if($profile?->available_for_work)
                <div class="mb-8 inline-flex items-center gap-2 rounded-full border border-accent/25 bg-accent/8 px-3.5 py-2 text-xs font-bold text-accent"><span class="size-2 rounded-full bg-accent shadow-[0_0_16px_#b6f23d]"></span>Available for collaboration</div>
            @endif
            <p class="mb-4 text-sm font-bold uppercase tracking-[.24em] text-muted">Hello, I'm</p>
            @php($firstName = \Illuminate\Support\Str::before($siteName, ' '))
            @php($restOfName = \Illuminate\Support\Str::after($siteName, ' '))
            <h1 class="display-title max-w-4xl">{{ $firstName }}@if($restOfName)<br><span class="text-accent">{{ $restOfName }}.</span>@endif</h1>
            <p class="mt-7 text-xl font-bold tracking-tight sm:text-2xl">{{ $profile?->job_title }}</p>
            <p class="mt-6 max-w-2xl text-base leading-8 text-muted sm:text-lg">{{ $profile?->summary }}</p>
            <div class="mt-9 flex flex-wrap gap-3">
                <a href="{{ route('portfolio.index') }}" class="btn-primary">Explore my work <span>↗</span></a>
                <a href="{{ route('resume.download') }}" class="btn-secondary"><svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-width="1.8" stroke-linecap="round" d="M12 3v12m0 0 4-4m-4 4-4-4M5 20h14"/></svg>Download CV</a>
            </div>
            <div class="mt-12 flex flex-wrap items-center gap-x-8 gap-y-4 border-t border-subtle pt-6 text-sm text-muted">
                <span>{{ $profile?->location }}</span><span class="hidden size-1 rounded-full bg-accent sm:block"></span><a href="mailto:{{ $profile?->email }}" class="transition hover:text-accent">{{ $profile?->email }}</a>
            </div>
        </div>
        <div class="relative mx-auto w-full max-w-lg reveal">
            <div class="absolute -inset-3 rotate-3 rounded-[2.7rem] border border-accent/20"></div>
            <div class="surface relative overflow-hidden rounded-[2.4rem] p-4">
                <div class="project-placeholder relative aspect-[4/5] overflow-hidden rounded-[1.9rem]">
                    @if($profile?->profile_photo)
                        <img src="{{ Storage::url($profile->profile_photo) }}" alt="Portrait of {{ $profile->full_name }}" class="h-full w-full object-cover">
                    @else
                        <div class="absolute inset-0 grid place-items-center"><span class="text-gradient text-[8rem] font-black tracking-[-.08em] sm:text-[10rem]">{{ \App\Models\Setting::value('site_initials') }}</span></div>
                        @if($profile?->location)
                            <div class="surface absolute inset-x-6 bottom-6 rounded-2xl p-4">
                                <div class="flex items-center justify-between"><div><p class="text-xs uppercase tracking-[.18em] text-muted">Based in</p><p class="mt-1 text-sm font-bold">{{ $profile->location }}</p></div><span class="brand-mark grid size-10 place-items-center rounded-full">⌁</span></div>
                            </div>
                        @endif
                    @endif
                </div>
            </div>
            <div class="surface absolute -left-6 top-12 hidden rounded-2xl px-4 py-3 shadow-xl sm:block"><p class="text-[10px] uppercase tracking-[.18em] text-muted">Experience</p><p class="mt-1 text-lg font-black">6+ Years</p></div>
        </div>
    </div>
</section>

<section class="container-site py-4 sm:py-6" aria-label="Career highlights">
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        @foreach($homeStats as $index => $stat)
            <div class="stat-card surface surface-hover reveal rounded-3xl p-6 sm:p-7" style="--stat-delay: {{ $index * 90 }}ms">
                <p class="stat-value text-gradient text-4xl font-black tracking-[-.04em] sm:text-5xl"
                   data-count-to="{{ $stat['value'] }}"
                   data-count-suffix="{{ $stat['suffix'] }}">{{ $stat['value'] }}{{ $stat['suffix'] }}</p>
                <span class="stat-rule mt-5 block h-0.5 w-10 rounded-full" aria-hidden="true"></span>
                <p class="mt-4 text-xs font-bold uppercase tracking-[.16em] text-muted">{{ $stat['label'] }}</p>
            </div>
        @endforeach
    </div>
</section>

<section class="container-site py-14 sm:py-20">
    <div class="mb-12 flex flex-col gap-6 sm:flex-row sm:items-end sm:justify-between reveal">
        <div><p class="eyebrow">Selected work</p><h2 class="section-title">Products built for<br>real operations.</h2></div>
        <a href="{{ route('portfolio.index') }}" class="btn-secondary self-start sm:self-auto">View all projects <span>↗</span></a>
    </div>
    <div class="grid gap-7 lg:grid-cols-3">
        @forelse($featuredProjects as $project)<x-project-card :project="$project" />@empty<p class="text-muted">Projects will appear here.</p>@endforelse
    </div>
</section>

<section id="experience" class="divider-soft surface-tint border-y py-14 sm:py-20">
    <div class="container-site grid gap-10 lg:grid-cols-[.75fr_1.25fr] lg:gap-14">
        <div class="reveal">
            <p class="eyebrow">Experience</p>
            <h2 class="section-title">From ideas to stable production systems.</h2>
            <p class="mt-5 max-w-md leading-7 text-muted sm:mt-6 sm:leading-8">I work across the product lifecycle—from understanding business requirements and structuring data to implementation, testing, deployment, and maintenance.</p>
            <a href="{{ route('experience') }}" class="btn-secondary mt-7 w-full sm:mt-8 sm:w-auto">Full experience <span>↗</span></a>
        </div>
        <div class="home-experience-list">
            @foreach($latestExperiences as $experience)
                <article class="home-experience-entry tint-hover reveal">
                    <div class="min-w-0">
                        <p class="text-xs font-bold uppercase tracking-[.16em] text-accent">{{ $experience->company }}</p>
                        <h3 class="mt-2 break-words text-xl font-black leading-snug tracking-tight">{{ $experience->position }}</h3>
                        <div class="mt-3 flex flex-wrap items-center gap-x-2 gap-y-1 text-sm text-muted">
                            @if($experience->employment_type)<span>{{ $experience->employment_type }}</span>@endif
                            @if($experience->employment_type && $experience->location)<span aria-hidden="true">·</span>@endif
                            @if($experience->location)<span class="break-words">{{ $experience->location }}</span>@endif
                        </div>
                    </div>
                    <time class="home-experience-period" datetime="{{ $experience->start_date->format('Y-m') }}">
                        {{ $experience->start_date->format('M Y') }} — {{ $experience->is_current ? 'Present' : $experience->end_date?->format('M Y') }}
                    </time>
                </article>
            @endforeach
        </div>
    </div>
</section>

<section class="container-site py-14 sm:py-20">
    <div class="grid gap-12 lg:grid-cols-[.8fr_1.2fr] lg:items-start">
        <div class="reveal"><p class="eyebrow">Capabilities</p><h2 class="section-title">A practical full-stack toolkit.</h2><p class="mt-6 leading-8 text-muted">Technologies I use to create, ship, and maintain web applications.</p></div>
        <div class="grid gap-4 sm:grid-cols-2">
            @foreach(['programming_language' => 'Languages', 'framework' => 'Frameworks', 'database' => 'Databases', 'tool' => 'Tools'] as $key => $label)
                <div class="surface surface-hover rounded-3xl p-6 reveal"><p class="mb-5 text-xs font-bold uppercase tracking-[.18em] text-accent">{{ $label }}</p><div class="flex flex-wrap gap-2">@foreach($skillGroups->get($key, []) as $skill)<span class="tag">{{ $skill->name }}</span>@endforeach</div></div>
            @endforeach
        </div>
    </div>
</section>

<section class="container-site pb-6">
    <div class="project-placeholder overflow-hidden rounded-[2.5rem] border border-accent/15 px-6 py-16 text-center sm:px-10 sm:py-20 reveal">
        <p class="eyebrow">Let's build something</p><h2 class="mx-auto max-w-3xl section-title">Have a product, system, or collaboration in mind?</h2><p class="mx-auto mt-6 max-w-xl leading-8 text-muted">I'm always interested in thoughtful challenges where reliable engineering can make work clearer and more effective.</p><a href="{{ route('contact') }}" class="btn-primary mt-9">Start a conversation <span>↗</span></a>
    </div>
</section>
@endsection
