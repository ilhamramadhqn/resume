@extends('layouts.public')

@section('title', 'Ilham Ramadhan · Full-Stack Developer')
@section('description', $profile?->seo_description)

@section('content')
<section class="container-site relative overflow-hidden pb-20 pt-14 sm:pt-20 lg:min-h-[calc(100vh-72px)] lg:py-24">
    <div class="pointer-events-none absolute -right-40 top-0 size-[32rem] rounded-full bg-accent/8 blur-[120px]"></div>
    <div class="grid items-center gap-14 lg:grid-cols-[1.15fr_.85fr]">
        <div class="relative z-10 reveal">
            @if($profile?->available_for_work)
                <div class="mb-8 inline-flex items-center gap-2 rounded-full border border-accent/25 bg-accent/8 px-3.5 py-2 text-xs font-bold text-accent"><span class="size-2 rounded-full bg-accent shadow-[0_0_16px_#b6f23d]"></span>Available for collaboration</div>
            @endif
            <p class="mb-4 text-sm font-bold uppercase tracking-[.24em] text-muted">Hello, I'm</p>
            <h1 class="display-title max-w-4xl">Ilham<br><span class="text-accent">Ramadhan.</span></h1>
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
            <div class="surface relative overflow-hidden rounded-[2.4rem] p-4 shadow-2xl shadow-black/40">
                <div class="project-placeholder relative aspect-[4/5] overflow-hidden rounded-[1.9rem]">
                    @if($profile?->profile_photo)
                        <img src="{{ Storage::url($profile->profile_photo) }}" alt="Portrait of {{ $profile->full_name }}" class="h-full w-full object-cover">
                    @else
                        <div class="absolute inset-0 grid place-items-center"><span class="text-[8rem] font-black tracking-[-.08em] text-white/90 sm:text-[10rem]">IR</span></div>
                        <div class="absolute inset-x-6 bottom-6 rounded-2xl border border-white/10 bg-black/40 p-4 backdrop-blur-md">
                            <div class="flex items-center justify-between"><div><p class="text-xs uppercase tracking-[.18em] text-white/55">Based in</p><p class="mt-1 text-sm font-bold">Bandung, Indonesia</p></div><span class="grid size-10 place-items-center rounded-full bg-accent text-ink">⌁</span></div>
                        </div>
                    @endif
                </div>
            </div>
            <div class="surface absolute -left-6 top-12 hidden rounded-2xl px-4 py-3 shadow-xl sm:block"><p class="text-[10px] uppercase tracking-[.18em] text-muted">Experience</p><p class="mt-1 text-lg font-black">6+ Years</p></div>
        </div>
    </div>
</section>

<section class="border-y border-subtle bg-white/[.015]">
    <div class="container-site grid grid-cols-2 divide-x divide-y divide-subtle sm:grid-cols-4 sm:divide-y-0">
        @foreach([['6+', 'Years building'], ['4', 'Work experiences'], ['3', 'Featured projects'], ['2', 'Academic degrees']] as [$value, $label])
            <div class="px-4 py-7 text-center transition hover:bg-white/[.02] sm:px-5 sm:py-10"><p class="text-3xl font-black tracking-tight text-accent">{{ $value }}</p><p class="mt-2 text-[10px] font-semibold uppercase tracking-[.14em] text-muted sm:text-xs">{{ $label }}</p></div>
        @endforeach
    </div>
</section>

<section class="container-site py-24 sm:py-32">
    <div class="mb-12 flex flex-col gap-6 sm:flex-row sm:items-end sm:justify-between reveal">
        <div><p class="eyebrow">Selected work</p><h2 class="section-title">Products built for<br>real operations.</h2></div>
        <a href="{{ route('portfolio.index') }}" class="btn-secondary self-start sm:self-auto">View all projects <span>↗</span></a>
    </div>
    <div class="grid gap-7 lg:grid-cols-3">
        @forelse($featuredProjects as $project)<x-project-card :project="$project" />@empty<p class="text-muted">Projects will appear here.</p>@endforelse
    </div>
</section>

<section class="border-y border-subtle bg-white/[.015] py-24 sm:py-32">
    <div class="container-site grid gap-14 lg:grid-cols-[.75fr_1.25fr]">
        <div class="reveal"><p class="eyebrow">Experience</p><h2 class="section-title">From ideas to stable production systems.</h2><p class="mt-6 max-w-md leading-8 text-muted">I work across the product lifecycle—from understanding business requirements and structuring data to implementation, testing, deployment, and maintenance.</p><a href="{{ route('experience') }}" class="btn-secondary mt-8">Full experience <span>↗</span></a></div>
        <div class="divide-y divide-subtle border-y border-subtle">
            @foreach($latestExperiences as $experience)
                <article class="-mx-4 grid gap-3 rounded-2xl px-4 py-7 transition hover:bg-white/[.025] sm:grid-cols-[1fr_auto] sm:items-start reveal">
                    <div><p class="text-xs font-bold uppercase tracking-[.16em] text-accent">{{ $experience->company }}</p><h3 class="mt-2 text-xl font-black tracking-tight">{{ $experience->position }}</h3><p class="mt-2 text-sm text-muted">{{ $experience->employment_type }} · {{ $experience->location }}</p></div>
                    <p class="text-sm font-semibold text-muted">{{ $experience->start_date->format('M Y') }} — {{ $experience->is_current ? 'Present' : $experience->end_date?->format('M Y') }}</p>
                </article>
            @endforeach
        </div>
    </div>
</section>

<section class="container-site py-24 sm:py-32">
    <div class="grid gap-12 lg:grid-cols-[.8fr_1.2fr] lg:items-start">
        <div class="reveal"><p class="eyebrow">Capabilities</p><h2 class="section-title">A practical full-stack toolkit.</h2><p class="mt-6 leading-8 text-muted">Technologies I use to create, ship, and maintain web applications.</p></div>
        <div class="grid gap-4 sm:grid-cols-2">
            @foreach(['programming_language' => 'Languages', 'framework' => 'Frameworks', 'database' => 'Databases', 'tool' => 'Tools'] as $key => $label)
                <div class="surface surface-hover rounded-3xl p-6 reveal"><p class="mb-5 text-xs font-bold uppercase tracking-[.18em] text-accent">{{ $label }}</p><div class="flex flex-wrap gap-2">@foreach($skillGroups->get($key, []) as $skill)<span class="tag">{{ $skill->name }}</span>@endforeach</div></div>
            @endforeach
        </div>
    </div>
</section>

<section class="container-site pb-8">
    <div class="project-placeholder overflow-hidden rounded-[2.5rem] border border-accent/15 px-6 py-16 text-center sm:px-10 sm:py-20 reveal">
        <p class="eyebrow">Let's build something</p><h2 class="mx-auto max-w-3xl section-title">Have a product, system, or collaboration in mind?</h2><p class="mx-auto mt-6 max-w-xl leading-8 text-muted">I'm always interested in thoughtful challenges where reliable engineering can make work clearer and more effective.</p><a href="{{ route('contact') }}" class="btn-primary mt-9">Start a conversation <span>↗</span></a>
    </div>
</section>
@endsection
