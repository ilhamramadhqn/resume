@extends('layouts.public')
@section('title', $project->name)
@section('description', $project->short_description)
@section('content')
<section class="container-site pb-8 pt-10 sm:pt-14">
    <a href="{{ route('portfolio.index') }}" class="mb-10 inline-flex items-center gap-2 text-sm font-semibold text-muted hover:text-accent">← Back to portfolio</a>
    <div class="grid gap-10 lg:grid-cols-[1.3fr_.7fr] lg:items-end">
        <div class="reveal"><p class="eyebrow">{{ $project->company ?? 'Selected project' }}</p><h1 class="display-title">{{ $project->name }}</h1><p class="mt-7 max-w-3xl text-lg leading-8 text-muted">{{ $project->short_description }}</p></div>
        <dl class="surface grid grid-cols-2 gap-6 rounded-3xl p-6 reveal"><div><dt class="text-xs uppercase tracking-[.15em] text-muted">Role</dt><dd class="mt-2 text-sm font-bold">{{ $project->role ?? 'Developer' }}</dd></div><div><dt class="text-xs uppercase tracking-[.15em] text-muted">Completed</dt><dd class="mt-2 text-sm font-bold">{{ $project->completed_at?->format('F Y') ?? 'Ongoing' }}</dd></div><div class="col-span-2"><dt class="text-xs uppercase tracking-[.15em] text-muted">Stack</dt><dd class="mt-3 flex flex-wrap gap-2">@foreach($project->technology_stack ?? [] as $tech)<span class="tag">{{ $tech }}</span>@endforeach</dd></div></dl>
    </div>
</section>

<section class="container-site pb-12">
    <div class="project-placeholder relative aspect-[16/10] overflow-hidden rounded-[2.5rem] border border-subtle reveal">
        @if($project->thumbnail_path)<img src="{{ Storage::url($project->thumbnail_path) }}" alt="{{ $project->name }}" class="h-full w-full object-cover">@else<div class="absolute inset-0 grid place-items-center p-8 text-center text-4xl font-black tracking-tight sm:text-6xl">{{ $project->name }}</div>@endif
    </div>
</section>

<section class="container-site grid gap-12 pb-14 lg:grid-cols-[.7fr_1.3fr]">
    <div class="reveal"><p class="eyebrow">Project story</p><h2 class="section-title">What I delivered.</h2><div class="mt-8 flex flex-wrap gap-3">@if($project->demo_url)<a href="{{ $project->demo_url }}" target="_blank" rel="noreferrer" class="btn-primary">Live demo ↗</a>@endif @if($project->github_url)<a href="{{ $project->github_url }}" target="_blank" rel="noreferrer" class="btn-secondary">GitHub ↗</a>@endif</div></div>
    <div class="surface rounded-3xl p-7 sm:p-9 reveal"><ul class="space-y-5">@foreach($project->description as $description)<li class="flex gap-4 leading-8 text-muted"><span class="mt-3.5 size-2 shrink-0 rounded-full bg-accent"></span><span>{{ $description }}</span></li>@endforeach</ul></div>
</section>

@if($project->images->isNotEmpty())
<section class="divider-soft surface-tint border-y py-14">
    <div class="container-site">
        <div class="mb-10 reveal">
            <p class="eyebrow">Gallery</p>
            <h2 class="section-title">Project screens.</h2>
            <p class="mt-4 text-sm text-muted">Select any screen to preview it in full size.</p>
        </div>

        <div data-project-gallery class="grid gap-6 md:grid-cols-2">
            @foreach($project->images as $image)
                @php($imageLabel = $image->caption ?: $project->name.' screenshot')
                <figure class="overflow-hidden rounded-3xl surface reveal">
                    <button
                        type="button"
                        data-gallery-item
                        data-gallery-index="{{ $loop->index }}"
                        data-gallery-src="{{ Storage::url($image->image_path) }}"
                        data-gallery-alt="{{ $imageLabel }}"
                        data-gallery-caption="{{ $image->caption }}"
                        class="gallery-trigger group relative block w-full overflow-hidden text-left"
                        aria-label="Preview image {{ $loop->iteration }} of {{ $loop->count }}: {{ $imageLabel }}"
                    >
                        <img src="{{ Storage::url($image->image_path) }}" alt="{{ $imageLabel }}" class="aspect-[16/10] w-full object-cover transition duration-500 group-hover:scale-[1.02]" loading="lazy">
                        <span class="pointer-events-none absolute inset-0 grid place-items-center bg-black/0 transition duration-300 group-hover:bg-black/35 group-focus-visible:bg-black/35" aria-hidden="true">
                            <span class="translate-y-2 rounded-full bg-black/75 px-4 py-2 text-xs font-bold text-white opacity-0 shadow-xl backdrop-blur transition duration-300 group-hover:translate-y-0 group-hover:opacity-100 group-focus-visible:translate-y-0 group-focus-visible:opacity-100">View larger</span>
                        </span>
                    </button>
                    @if($image->caption)<figcaption class="p-4 text-sm text-muted">{{ $image->caption }}</figcaption>@endif
                </figure>
            @endforeach
        </div>
    </div>
</section>

<dialog data-gallery-preview class="gallery-lightbox" aria-labelledby="gallery-preview-title">
    <div class="flex h-full min-h-0 flex-col">
        <header class="flex shrink-0 items-center justify-between gap-4 border-b border-white/10 px-4 py-3 sm:px-6">
            <div>
                <h2 id="gallery-preview-title" class="text-sm font-bold text-white">Project image preview</h2>
                <p data-gallery-counter class="mt-1 text-xs text-white/65" aria-live="polite"></p>
            </div>
            <button type="button" data-gallery-close class="gallery-lightbox-control" aria-label="Close image preview">
                <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-width="1.8" d="m6 6 12 12M18 6 6 18"/></svg>
            </button>
        </header>

        <div class="relative flex min-h-0 flex-1 items-center justify-center px-14 py-4 sm:px-20 sm:py-6">
            <button type="button" data-gallery-previous class="gallery-lightbox-control absolute left-2 top-1/2 -translate-y-1/2 sm:left-5" aria-label="Preview previous image">
                <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m15 18-6-6 6-6"/></svg>
            </button>

            <figure class="flex max-h-full min-h-0 max-w-full flex-col items-center gap-3">
                <img data-gallery-preview-image src="" alt="" class="gallery-lightbox-image rounded-xl shadow-2xl shadow-black/50">
                <figcaption data-gallery-caption class="max-w-3xl text-center text-sm text-white/75"></figcaption>
            </figure>

            <button type="button" data-gallery-next class="gallery-lightbox-control absolute right-2 top-1/2 -translate-y-1/2 sm:right-5" aria-label="Preview next image">
                <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m9 18 6-6-6-6"/></svg>
            </button>
        </div>
    </div>
</dialog>
@endif

@if($relatedProjects->isNotEmpty())<section class="container-site py-14"><div class="mb-10 reveal"><p class="eyebrow">Keep exploring</p><h2 class="section-title">More selected work.</h2></div><div class="grid gap-7 md:grid-cols-2">@foreach($relatedProjects as $related)<x-project-card :project="$related" />@endforeach</div></section>@endif
@endsection
