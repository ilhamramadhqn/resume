@extends('layouts.admin')
@section('title', 'Portfolio')
@section('content')
<div class="mb-7 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
    <div>
        <p class="eyebrow">Work</p>
        <h1 class="text-3xl font-black tracking-tight">Portfolio</h1>
        <p class="mt-2 text-sm text-muted">Drag projects by the handle to arrange their public display order.</p>
        <p class="mt-2 min-h-5 text-xs font-semibold text-muted" data-sort-status aria-live="polite"></p>
    </div>
    <a href="{{ route('admin.projects.create') }}" class="btn-primary self-start">Add project <span>+</span></a>
</div>

@php($sortStart = ($projects->currentPage() - 1) * $projects->perPage())
<div class="grid gap-5 xl:grid-cols-2" data-sortable data-sort-url="{{ route('admin.sort-order.update', 'projects') }}" data-sort-start="{{ $sortStart }}">
    @forelse($projects as $project)
        <article class="surface surface-hover relative flex flex-col gap-5 rounded-3xl p-5 sm:flex-row" data-sort-row data-id="{{ $project->getKey() }}">
            <button type="button" data-drag-handle class="absolute right-4 top-4 z-10 inline-grid size-9 cursor-grab place-items-center rounded-xl border border-subtle bg-[#0d120f]/90 text-muted backdrop-blur hover:border-accent hover:text-accent active:cursor-grabbing" aria-label="Drag to reorder {{ $project->name }}">
                <svg class="size-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><circle cx="8" cy="6" r="1.5"/><circle cx="16" cy="6" r="1.5"/><circle cx="8" cy="12" r="1.5"/><circle cx="16" cy="12" r="1.5"/><circle cx="8" cy="18" r="1.5"/><circle cx="16" cy="18" r="1.5"/></svg>
            </button>
            <div class="project-placeholder grid aspect-[16/10] w-full shrink-0 place-items-center overflow-hidden rounded-2xl sm:w-44">
                @if($project->thumbnail_path)<img src="{{ Storage::url($project->thumbnail_path) }}" alt="" class="h-full w-full object-cover">@else<span class="px-4 text-center text-sm font-black">{{ $project->name }}</span>@endif
            </div>
            <div class="flex min-w-0 flex-1 flex-col">
                <div class="flex items-start justify-between gap-3 pr-10"><div><p class="text-xs font-bold uppercase tracking-[.14em] text-accent">{{ $project->company }}</p><h2 class="mt-2 font-black">{{ $project->name }}</h2></div><span class="rounded-full px-2.5 py-1 text-[10px] font-bold {{ $project->is_published ? 'bg-accent/10 text-accent' : 'bg-white/5 text-muted' }}">{{ $project->is_published ? 'Published' : 'Draft' }}</span></div>
                <p class="mt-2 line-clamp-2 text-xs leading-5 text-muted">{{ $project->short_description }}</p>
                <div class="mt-auto flex flex-wrap gap-2 pt-4"><a href="{{ route('admin.projects.edit', $project) }}" class="rounded-lg border border-subtle px-3 py-2 text-xs font-bold hover:border-accent">Edit</a><a href="{{ route('admin.projects.images.index', $project) }}" class="rounded-lg border border-subtle px-3 py-2 text-xs font-bold hover:border-accent">Gallery ({{ $project->images_count }})</a><form action="{{ route('admin.projects.destroy', $project) }}" method="POST" onsubmit="return confirm('Delete this project and gallery?')">@csrf @method('DELETE')<button class="rounded-lg border border-red-500/20 px-3 py-2 text-xs font-bold text-red-400" type="submit">Delete</button></form></div>
            </div>
        </article>
    @empty
        <div class="surface rounded-3xl p-10 text-center text-sm text-muted">No projects yet.</div>
    @endforelse
</div>
@if($projects->hasPages())<div class="mt-6">{{ $projects->links() }}</div>@endif
@endsection
