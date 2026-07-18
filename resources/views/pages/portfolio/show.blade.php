@extends('layouts.public')
@section('title', $project->name)
@section('description', $project->short_description)
@section('content')
<section class="container-site pb-12 pt-16 sm:pt-24">
    <a href="{{ route('portfolio.index') }}" class="mb-10 inline-flex items-center gap-2 text-sm font-semibold text-muted hover:text-accent">← Back to portfolio</a>
    <div class="grid gap-10 lg:grid-cols-[1.3fr_.7fr] lg:items-end">
        <div class="reveal"><p class="eyebrow">{{ $project->company ?? 'Selected project' }}</p><h1 class="display-title">{{ $project->name }}</h1><p class="mt-7 max-w-3xl text-lg leading-8 text-muted">{{ $project->short_description }}</p></div>
        <dl class="surface grid grid-cols-2 gap-6 rounded-3xl p-6 reveal"><div><dt class="text-xs uppercase tracking-[.15em] text-muted">Role</dt><dd class="mt-2 text-sm font-bold">{{ $project->role ?? 'Developer' }}</dd></div><div><dt class="text-xs uppercase tracking-[.15em] text-muted">Completed</dt><dd class="mt-2 text-sm font-bold">{{ $project->completed_at?->format('F Y') ?? 'Ongoing' }}</dd></div><div class="col-span-2"><dt class="text-xs uppercase tracking-[.15em] text-muted">Stack</dt><dd class="mt-3 flex flex-wrap gap-2">@foreach($project->technology_stack ?? [] as $tech)<span class="tag">{{ $tech }}</span>@endforeach</dd></div></dl>
    </div>
</section>

<section class="container-site pb-20">
    <div class="project-placeholder relative aspect-[16/10] overflow-hidden rounded-[2.5rem] border border-subtle reveal">
        @if($project->thumbnail_path)<img src="{{ Storage::url($project->thumbnail_path) }}" alt="{{ $project->name }}" class="h-full w-full object-cover">@else<div class="absolute inset-0 grid place-items-center p-8 text-center text-4xl font-black tracking-tight sm:text-6xl">{{ $project->name }}</div>@endif
    </div>
</section>

<section class="container-site grid gap-12 pb-24 lg:grid-cols-[.7fr_1.3fr]">
    <div class="reveal"><p class="eyebrow">Project story</p><h2 class="section-title">What I delivered.</h2><div class="mt-8 flex flex-wrap gap-3">@if($project->demo_url)<a href="{{ $project->demo_url }}" target="_blank" rel="noreferrer" class="btn-primary">Live demo ↗</a>@endif @if($project->github_url)<a href="{{ $project->github_url }}" target="_blank" rel="noreferrer" class="btn-secondary">GitHub ↗</a>@endif</div></div>
    <div class="surface rounded-3xl p-7 sm:p-9 reveal"><ul class="space-y-5">@foreach($project->description as $description)<li class="flex gap-4 leading-8 text-muted"><span class="mt-3.5 size-2 shrink-0 rounded-full bg-accent"></span><span>{{ $description }}</span></li>@endforeach</ul></div>
</section>

@if($project->images->isNotEmpty())
<section class="border-y border-subtle bg-white/[.015] py-24"><div class="container-site"><div class="mb-10 reveal"><p class="eyebrow">Gallery</p><h2 class="section-title">Project screens.</h2></div><div class="grid gap-6 md:grid-cols-2">@foreach($project->images as $image)<figure class="overflow-hidden rounded-3xl surface reveal"><img src="{{ Storage::url($image->image_path) }}" alt="{{ $image->caption ?: $project->name.' screenshot' }}" class="aspect-[16/10] w-full object-cover" loading="lazy">@if($image->caption)<figcaption class="p-4 text-sm text-muted">{{ $image->caption }}</figcaption>@endif</figure>@endforeach</div></div></section>
@endif

@if($relatedProjects->isNotEmpty())<section class="container-site py-24"><div class="mb-10 reveal"><p class="eyebrow">Keep exploring</p><h2 class="section-title">More selected work.</h2></div><div class="grid gap-7 md:grid-cols-2">@foreach($relatedProjects as $related)<x-project-card :project="$related" />@endforeach</div></section>@endif
@endsection
