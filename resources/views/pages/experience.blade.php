@extends('layouts.public')

@section('title', 'Experience')
@section('description', 'Professional experience and responsibilities of Ilham Ramadhan across full-stack development and web platform roles.')

@section('content')
<x-page-heading
    eyebrow="Experience"
    title="Building, shipping, and improving web products."
    description="A clear look at the roles, responsibilities, and practical experience behind the products I build."
/>

<section class="container-site pb-24 sm:pb-28">
    <div class="mx-auto max-w-6xl">
        <div class="mb-14 grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-4 reveal" aria-label="Career overview">
            @foreach([
                ['value' => $experienceStats['total'], 'label' => 'Total roles'],
                ['value' => $experienceStats['professional'], 'label' => 'Professional roles'],
                ['value' => $experienceStats['internships'], 'label' => 'Internships'],
                ['value' => $experienceStats['current'], 'label' => 'Current position'],
            ] as $stat)
                <div class="surface rounded-2xl px-4 py-5 sm:px-6 sm:py-6">
                    <p class="text-3xl font-black tracking-[-0.04em] text-white sm:text-4xl">{{ str_pad((string) $stat['value'], 2, '0', STR_PAD_LEFT) }}</p>
                    <p class="mt-2 text-xs font-bold uppercase tracking-[0.14em] text-muted">{{ $stat['label'] }}</p>
                </div>
            @endforeach
        </div>

        <div class="relative">
            <div class="absolute bottom-0 left-[7px] top-5 w-px bg-gradient-to-b from-accent via-[#344038] to-transparent lg:left-[12.5rem]" aria-hidden="true"></div>

            <ol class="space-y-8 sm:space-y-10" aria-label="Professional experience timeline">
                @forelse($experiences as $experience)
                    @php
                        $isInternship = strcasecmp((string) $experience->employment_type, 'Internship') === 0;
                        $responsibilities = collect($experience->description)->filter();
                    @endphp

                    <li class="relative grid gap-5 pl-10 lg:grid-cols-[10rem_minmax(0,1fr)] lg:gap-20 lg:pl-0 reveal">
                        <span class="absolute left-0 top-4 grid size-4 place-items-center rounded-full border-[4px] border-[#070a08] bg-accent shadow-[0_0_0_5px_rgba(182,242,61,.08)] lg:left-[12rem]" aria-hidden="true"></span>

                        <div class="pt-1 lg:text-right">
                            <p class="text-[0.65rem] font-bold uppercase tracking-[0.18em] text-accent">Period</p>
                            <p class="mt-2 text-sm font-extrabold text-white">
                                <time datetime="{{ $experience->start_date->format('Y-m') }}">{{ $experience->start_date->format('M Y') }}</time>
                                <span class="mx-1 text-zinc-600" aria-hidden="true">&mdash;</span>
                                @if($experience->is_current)
                                    <span>Present</span>
                                @else
                                    <time datetime="{{ $experience->end_date?->format('Y-m') }}">{{ $experience->end_label }}</time>
                                @endif
                            </p>
                            <p class="mt-1.5 text-xs font-medium text-muted">{{ $experience->duration_label }}</p>
                        </div>

                        <article class="surface surface-hover group relative overflow-hidden rounded-[1.75rem] p-5 sm:p-7 lg:p-8">
                            <div class="absolute inset-y-0 left-0 w-px bg-gradient-to-b from-accent/80 via-accent/20 to-transparent" aria-hidden="true"></div>

                            <div class="flex flex-col gap-6 sm:flex-row sm:items-start sm:justify-between">
                                <div class="min-w-0">
                                    <div class="flex flex-wrap items-center gap-2">
                                        @if($isInternship)
                                            <span class="inline-flex items-center gap-2 rounded-full border border-amber-300/20 bg-amber-300/[0.07] px-3 py-1.5 text-[0.65rem] font-bold uppercase tracking-[0.12em] text-amber-200">
                                                <span class="size-1.5 rounded-full bg-amber-300" aria-hidden="true"></span>
                                                Internship
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-2 rounded-full border border-accent/20 bg-accent/[0.07] px-3 py-1.5 text-[0.65rem] font-bold uppercase tracking-[0.12em] text-accent">
                                                <span class="size-1.5 rounded-full bg-accent" aria-hidden="true"></span>
                                                Professional role
                                            </span>
                                            <span class="tag">{{ $experience->employment_type }}</span>
                                        @endif

                                        @if($experience->is_current)
                                            <span class="inline-flex items-center gap-2 rounded-full border border-accent/20 bg-accent/10 px-3 py-1.5 text-xs font-bold text-accent">
                                                <span class="size-1.5 animate-pulse rounded-full bg-accent" aria-hidden="true"></span>
                                                Current
                                            </span>
                                        @endif
                                    </div>

                                    <p class="mt-5 text-xs font-bold uppercase tracking-[0.16em] text-accent">{{ $experience->company }}</p>
                                    <h2 class="mt-2 text-2xl font-black tracking-[-0.035em] text-white sm:text-3xl">{{ $experience->position }}</h2>

                                    @if($experience->location)
                                        <p class="mt-3 flex items-center gap-2 text-sm text-muted">
                                            <svg class="size-4 shrink-0 text-zinc-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 21s7-5.25 7-12a7 7 0 1 0-14 0c0 6.75 7 12 7 12Z" />
                                                <circle cx="12" cy="9" r="2.5" />
                                            </svg>
                                            {{ $experience->location }}
                                        </p>
                                    @endif
                                </div>

                                <span class="shrink-0 font-mono text-sm font-bold text-zinc-700 transition group-hover:text-accent/50" aria-label="Experience number {{ $loop->iteration }}">
                                    {{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}
                                </span>
                            </div>

                            @if($responsibilities->isNotEmpty())
                                <div class="mt-7 border-t border-white/[0.06] pt-6 sm:mt-8 sm:pt-7">
                                    <div class="mb-4 flex items-end justify-between gap-4">
                                        <h3 class="text-xs font-bold uppercase tracking-[0.16em] text-zinc-300">Key responsibilities</h3>
                                        <span class="text-xs font-medium text-zinc-600">{{ $responsibilities->count() }} points</span>
                                    </div>

                                    <ul class="grid gap-3 md:grid-cols-2">
                                        @foreach($responsibilities as $description)
                                            <li class="flex gap-3 rounded-2xl border border-white/[0.055] bg-white/[0.018] p-4 text-sm leading-6 text-muted">
                                                <span class="mt-0.5 grid size-5 shrink-0 place-items-center rounded-full bg-accent/10 text-accent" aria-hidden="true">
                                                    <svg class="size-3" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="m4 8 2.5 2.5L12 5" />
                                                    </svg>
                                                </span>
                                                <span>{{ $description }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                        </article>
                    </li>
                @empty
                    <li class="empty-state ml-10 lg:ml-60">
                        Experience details will be available soon.
                    </li>
                @endforelse
            </ol>
        </div>

        <div class="project-placeholder mt-16 overflow-hidden rounded-[2rem] border border-white/[0.07] p-6 reveal sm:p-9 lg:flex lg:items-center lg:justify-between lg:gap-10">
            <div class="max-w-2xl">
                <p class="text-xs font-bold uppercase tracking-[0.18em] text-accent">From experience to execution</p>
                <h2 class="mt-3 text-2xl font-black tracking-[-0.035em] text-white sm:text-3xl">See how these roles translate into real products.</h2>
                <p class="mt-3 text-sm leading-7 text-muted">Explore selected applications, the problems they solve, and the technology behind each build.</p>
            </div>
            <div class="mt-6 flex flex-col gap-3 sm:flex-row lg:mt-0 lg:shrink-0">
                <a href="{{ route('portfolio.index') }}" class="btn-primary">View portfolio <span aria-hidden="true">&nearr;</span></a>
                <a href="{{ route('contact') }}" class="btn-secondary">Contact me</a>
            </div>
        </div>
    </div>
</section>
@endsection
