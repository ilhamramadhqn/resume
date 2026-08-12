@extends('layouts.admin')
@section('title', 'Project Gallery')
@section('content')
@php($nextSortOrder = ($project->images->max('sort_order') ?? 0) + 1)

<div class="mb-7">
    <a href="{{ route('admin.projects.index') }}" class="text-sm font-semibold text-muted hover:text-accent">&larr; Back to portfolio</a>
    <p class="eyebrow mt-6">Gallery</p>
    <h1 class="text-3xl font-black tracking-tight">{{ $project->name }}</h1>
    <p class="mt-2 text-sm text-muted">Drag gallery cards by their handle to change the order.</p>
    <p data-sort-status class="mt-2 min-h-5 text-xs font-semibold text-muted"></p>
</div>

<div class="grid gap-6 xl:grid-cols-[360px_1fr]">
    <form action="{{ route('admin.projects.images.store', $project) }}" method="POST" enctype="multipart/form-data" class="surface h-fit rounded-3xl p-6" data-dirty-form data-submit-label="Uploading...">
        @csrf
        <h2 class="text-lg font-black">Add screenshot</h2>
        <div class="mt-6 space-y-5">
            <div>
                <p class="form-label">Image *</p>
                <div class="project-placeholder mb-4 grid aspect-[16/10] place-items-center overflow-hidden rounded-2xl">
                    <img id="new-gallery-preview" alt="New gallery screenshot preview" class="hidden h-full w-full object-cover">
                    <span id="new-gallery-placeholder" class="px-5 text-center text-xs font-bold text-muted">No screenshot selected</span>
                </div>
                <label for="new_gallery_image" class="btn-secondary w-full cursor-pointer !rounded-xl !px-4 !py-3">Choose & crop screenshot</label>
                <input id="new_gallery_image" type="file" name="image_path" accept="image/jpeg,image/png,image/webp" class="sr-only" required data-crop-input data-crop-aspect="1.6" data-crop-width="1600" data-crop-height="1000" data-crop-preview="new-gallery-preview" data-crop-placeholder="new-gallery-placeholder" data-crop-title="Crop gallery screenshot">
                <p class="mt-3 text-xs text-muted">Crop ratio 16:10. Output 1600&times;1000 px.</p>
            </div>
            <div><label class="form-label" for="caption">Caption</label><input id="caption" name="caption" value="{{ old('caption') }}" class="form-input"></div>
            <input type="hidden" name="sort_order" value="{{ old('sort_order', $nextSortOrder) }}">
        </div>
        <button class="btn-primary mt-6" type="submit">Upload screenshot</button>
    </form>

    <div class="grid gap-5 sm:grid-cols-2" data-sortable data-sort-url="{{ route('admin.projects.images.sort-order', $project) }}" data-sort-start="0">
        @forelse($project->images as $image)
            <article class="surface relative overflow-hidden rounded-3xl" data-sort-row data-id="{{ $image->id }}">
                <button type="button" data-drag-handle class="absolute right-3 top-3 z-10 cursor-grab rounded-xl border border-white/15 bg-[#06081a]/75 px-3 py-2 text-xs font-black text-white backdrop-blur active:cursor-grabbing" aria-label="Drag to reorder {{ $image->caption ?: 'gallery image' }}">&#8942;&#8942; Drag</button>
                <img id="gallery-preview-{{ $image->id }}" src="{{ Storage::url($image->image_path) }}" alt="{{ $image->caption }}" class="aspect-[16/10] w-full object-cover">

                <form action="{{ route('admin.projects.images.update', [$project, $image]) }}" method="POST" enctype="multipart/form-data" class="space-y-3 p-4" data-dirty-form>
                    @csrf
                    @method('PUT')
                    <input name="caption" value="{{ $image->caption }}" placeholder="Screenshot caption" class="form-input !rounded-xl !px-3 !py-2.5 text-xs">
                    <input type="hidden" name="sort_order" value="{{ $image->sort_order }}">
                    <label for="gallery_image_{{ $image->id }}" class="btn-secondary w-full cursor-pointer !rounded-xl !px-3 !py-2.5 text-xs">Replace & crop image</label>
                    <input id="gallery_image_{{ $image->id }}" type="file" name="image_path" accept="image/jpeg,image/png,image/webp" class="sr-only" data-crop-input data-crop-aspect="1.6" data-crop-width="1600" data-crop-height="1000" data-crop-preview="gallery-preview-{{ $image->id }}" data-crop-title="Crop gallery screenshot">
                    <button type="submit" class="w-full rounded-xl border border-subtle px-3 py-2.5 text-xs font-bold hover:border-accent hover:text-accent">Save gallery item</button>
                </form>

                <form action="{{ route('admin.projects.images.destroy', [$project, $image]) }}" method="POST" class="border-t border-subtle p-4 pt-3" onsubmit="return confirm('Delete this screenshot?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-xs font-bold text-danger">Delete screenshot</button>
                </form>
            </article>
        @empty
            <div class="surface rounded-3xl p-10 text-center text-sm text-muted sm:col-span-2">No gallery screenshots yet.</div>
        @endforelse
    </div>
</div>
@endsection
