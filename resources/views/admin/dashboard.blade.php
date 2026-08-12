@extends('layouts.admin')
@section('title', 'Dashboard')
@section('content')
<div class="mb-8">
    <p class="eyebrow">Overview</p>
    <h1 class="text-3xl font-black tracking-tight sm:text-4xl">Good to see you, {{ str(auth()->user()->name)->before(' ') }}.</h1>
    <p class="mt-3 max-w-2xl text-muted">Manage your professional story, keep content current, and preview changes from one workspace.</p>
</div>

<div class="grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-3 xl:grid-cols-5">
    @foreach($counts as $label => $count)
        <div class="surface metric-card last:col-span-2 lg:last:col-span-1" data-metric-card>
            <div class="flex items-start justify-between gap-3"><p class="text-[10px] font-bold uppercase tracking-[.15em] text-muted sm:text-xs">{{ $label }}</p><span class="size-2 rounded-full bg-accent/70"></span></div>
            <p class="mt-4 text-3xl font-black text-accent sm:text-4xl">{{ $count }}</p>
            <p class="mt-2 text-[10px] font-semibold uppercase tracking-[.12em] text-muted">Managed items</p>
        </div>
    @endforeach
</div>

<div class="mt-7 grid min-w-0 gap-6 xl:grid-cols-[1.3fr_.7fr]">
    <section class="surface min-w-0 rounded-3xl p-5 sm:p-6">
        <div class="mb-5 flex items-center justify-between gap-4">
            <div class="min-w-0"><p class="text-xs font-bold uppercase tracking-[.15em] text-muted">Recent</p><h2 class="mt-2 text-xl font-black">Portfolio projects</h2></div>
            <a href="{{ route('admin.projects.create') }}" class="btn-primary shrink-0 !px-4 !py-2 text-xs">Add project</a>
        </div>
        <div class="divide-y divide-subtle">
            @forelse($projects as $project)
                <div class="flex items-center justify-between gap-4 py-4">
                    <div class="min-w-0"><p class="truncate font-bold">{{ $project->name }}</p><p class="mt-1 truncate text-xs text-muted">{{ $project->company }}</p></div>
                    <a href="{{ route('admin.projects.edit', $project) }}" class="shrink-0 rounded-xl border border-subtle px-3 py-2 text-xs font-bold transition hover:border-accent hover:text-accent">Edit &nearr;</a>
                </div>
            @empty
                <div class="empty-state">No projects yet.</div>
            @endforelse
        </div>
        <a href="{{ route('admin.projects.index') }}" class="mt-5 inline-flex items-center gap-2 text-sm font-bold text-accent">Manage all projects <span aria-hidden="true">&rarr;</span></a>
    </section>

    <section class="project-placeholder min-w-0 rounded-3xl border border-accent/15 p-6">
        <p class="text-xs font-bold uppercase tracking-[.15em] text-accent">Quick actions</p>
        <h2 class="mt-3 text-2xl font-black tracking-tight">Keep your portfolio fresh.</h2>
        <p class="mt-3 text-sm leading-7 text-muted">Update your public identity, replace the downloadable CV, or publish a recent project.</p>
        <div class="mt-6 grid gap-2">
            <a href="{{ route('admin.profile.edit') }}" class="btn-secondary justify-between !rounded-xl !px-4 !py-3">Edit profile <span>&nearr;</span></a>
            <a href="{{ route('admin.resume.edit') }}" class="btn-secondary justify-between !rounded-xl !px-4 !py-3">Replace resume <span>&nearr;</span></a>
            <a href="{{ route('admin.projects.create') }}" class="btn-secondary justify-between !rounded-xl !px-4 !py-3">New project <span>&nearr;</span></a>
            <a href="{{ route('admin.settings.edit') }}" class="btn-secondary justify-between !rounded-xl !px-4 !py-3">Application settings <span>&nearr;</span></a>
        </div>
    </section>
</div>
@endsection
