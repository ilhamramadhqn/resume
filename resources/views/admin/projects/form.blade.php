@extends('layouts.admin')
@section('title', $project->exists ? 'Edit Project' : 'Add Project')
@section('content')
<div class="mb-7">
    <a href="{{ route('admin.projects.index') }}" class="text-sm font-semibold text-muted hover:text-accent">&larr; Back to portfolio</a>
    <h1 class="mt-5 text-3xl font-black tracking-tight">{{ $project->exists ? 'Edit project' : 'Add project' }}</h1>
</div>

<form action="{{ $project->exists ? route('admin.projects.update', $project) : route('admin.projects.store') }}" method="POST" enctype="multipart/form-data" class="surface max-w-6xl rounded-3xl p-5 sm:p-8" data-dirty-form>
    @csrf
    @if($project->exists)@method('PUT')@endif
    <input type="hidden" name="sort_order" value="{{ old('sort_order', $project->sort_order ?? 0) }}">

    <div class="grid gap-6 sm:grid-cols-2">
        <div><label class="form-label" for="name">Project name *</label><input id="name" name="name" value="{{ old('name', $project->name) }}" class="form-input" required></div>
        <div><label class="form-label" for="company">Company</label><input id="company" name="company" value="{{ old('company', $project->company) }}" class="form-input"></div>
        <div><label class="form-label" for="role">Role</label><input id="role" name="role" value="{{ old('role', $project->role) }}" class="form-input"></div>
        <div><label class="form-label" for="completed_at">Completion date</label><input id="completed_at" type="date" name="completed_at" value="{{ old('completed_at', $project->completed_at?->format('Y-m-d')) }}" class="form-input"></div>
        <div class="sm:col-span-2"><label class="form-label" for="short_description">Short description *</label><textarea id="short_description" name="short_description" rows="3" class="form-input" required>{{ old('short_description', $project->short_description) }}</textarea></div>
        <div class="sm:col-span-2"><label class="form-label" for="description">Project highlights (one per line) *</label><textarea id="description" name="description" rows="8" class="form-input" required>{{ old('description', implode("\n", $project->description ?? [])) }}</textarea></div>
        <div class="sm:col-span-2"><label class="form-label" for="technology_stack">Technology stack (comma separated)</label><input id="technology_stack" name="technology_stack" value="{{ old('technology_stack', implode(', ', $project->technology_stack ?? [])) }}" class="form-input"></div>
        <div><label class="form-label" for="demo_url">Demo URL</label><input id="demo_url" type="url" name="demo_url" value="{{ old('demo_url', $project->demo_url) }}" class="form-input"></div>
        <div><label class="form-label" for="github_url">GitHub URL</label><input id="github_url" type="url" name="github_url" value="{{ old('github_url', $project->github_url) }}" class="form-input"></div>

        <div class="sm:col-span-2">
            <p class="form-label">Thumbnail</p>
            <div class="project-placeholder mb-4 grid aspect-[16/10] max-w-2xl place-items-center overflow-hidden rounded-2xl">
                <img id="project-thumbnail-preview" src="{{ $project->thumbnail_path ? Storage::url($project->thumbnail_path) : '' }}" alt="Project thumbnail preview" class="h-full w-full object-cover {{ $project->thumbnail_path ? '' : 'hidden' }}">
                <span id="project-thumbnail-placeholder" class="px-5 text-center text-sm font-bold text-muted {{ $project->thumbnail_path ? 'hidden' : '' }}">No thumbnail selected</span>
            </div>
            <label for="thumbnail_path" class="btn-secondary cursor-pointer !rounded-xl !px-4 !py-3">Choose & crop thumbnail</label>
            <input id="thumbnail_path" type="file" name="thumbnail_path" accept="image/jpeg,image/png,image/webp" class="sr-only" data-crop-input data-crop-aspect="1.6" data-crop-width="1600" data-crop-height="1000" data-crop-preview="project-thumbnail-preview" data-crop-placeholder="project-thumbnail-placeholder" data-crop-title="Crop project thumbnail">
            <p class="mt-3 text-xs text-muted">Crop ratio 16:10 to match project cards and detail pages. Output 1600&times;1000 px.</p>
        </div>

        <label class="check-card"><input type="checkbox" name="is_featured" value="1" class="mt-0.5 size-4 accent-lime-400" @checked(old('is_featured', $project->is_featured))><span><span class="block text-sm font-semibold">Featured on homepage</span><span class="mt-1 block text-xs text-muted">Show this project in the selected work section.</span></span></label>
        <label class="check-card"><input type="checkbox" name="is_published" value="1" class="mt-0.5 size-4 accent-lime-400" @checked(old('is_published', $project->exists ? $project->is_published : true))><span><span class="block text-sm font-semibold">Published</span><span class="mt-1 block text-xs text-muted">Make this project visible on the public website.</span></span></label>
    </div>

    <div class="admin-form-actions">
        <p data-form-status class="admin-form-status" aria-live="polite">Project changes are saved only after submission.</p>
        <div class="flex flex-wrap gap-3">
            @if($project->exists)<a href="{{ route('admin.projects.images.index', $project) }}" class="btn-secondary !px-5 !py-3">Manage gallery</a>@endif
            <button class="btn-primary !px-5 !py-3" type="submit">{{ $project->exists ? 'Save changes' : 'Create project' }}</button>
        </div>
    </div>
</form>
@endsection
