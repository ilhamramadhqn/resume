@extends('layouts.admin')
@section('title', ($model->exists ? 'Edit ' : 'Add ').$title)
@section('content')
<div class="mb-7">
    <a href="{{ route($routeBase.'.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-muted transition hover:text-accent">&larr; Back to {{ strtolower($title) }}</a>
    <p class="eyebrow mt-6">{{ $model->exists ? 'Update content' : 'New content' }}</p>
    <h1 class="text-3xl font-black tracking-tight">{{ $model->exists ? 'Edit' : 'Add' }} {{ $title }}</h1>
    <p class="mt-2 text-sm text-muted">Fields marked with <span class="text-accent">*</span> are required.</p>
</div>

@php($presentValue = (bool) old('is_current', data_get($model, 'is_current', false)))
<form action="{{ $model->exists ? route($routeBase.'.update', $model) : route($routeBase.'.store') }}" method="POST" enctype="multipart/form-data" class="surface max-w-5xl rounded-3xl p-5 sm:p-8" data-dirty-form>
    @csrf
    @if($model->exists)@method('PUT')@endif
    <div class="grid gap-6 sm:grid-cols-2">
        @foreach($fields as $field)
            @php($name = $field['name'])
            @php($type = $field['type'] ?? 'text')
            @php($rawValue = old($name, data_get($model, $name, $field['default'] ?? '')))
            @php($value = $rawValue instanceof \Carbon\CarbonInterface ? $rawValue->format('Y-m-d') : (is_array($rawValue) ? implode($type === 'textarea' ? "\n" : ', ', $rawValue) : $rawValue))

            @if($name === 'sort_order')
                <input type="hidden" name="sort_order" value="{{ $value }}">
                @continue
            @endif

            <div class="{{ ($field['wide'] ?? false) ? 'sm:col-span-2' : '' }} {{ $field['class'] ?? '' }}">
                @if($type === 'checkbox')
                    <label class="check-card">
                        <input type="checkbox" name="{{ $name }}" value="1" class="mt-0.5 size-4 shrink-0 accent-lime-400" @if($name === 'is_current') data-present-toggle @endif @checked(old($name, $model->exists ? (bool) data_get($model, $name) : ($field['default'] ?? false)))>
                        <span><span class="block text-sm font-semibold">{{ $field['label'] }}</span><span class="mt-1 block text-xs leading-5 text-muted">Toggle this setting on or off.</span></span>
                    </label>
                @else
                    <label for="{{ $name }}" class="form-label">{{ $field['label'] }} @if($field['required'] ?? false)<span class="text-accent">*</span>@endif</label>
                    @if($type === 'textarea')
                        <textarea id="{{ $name }}" name="{{ $name }}" rows="7" class="form-input" @error($name) aria-invalid="true" aria-describedby="{{ $name }}-error" @enderror @required($field['required'] ?? false)>{{ $value }}</textarea>
                    @elseif($type === 'select')
                        <select id="{{ $name }}" name="{{ $name }}" class="form-input" @error($name) aria-invalid="true" aria-describedby="{{ $name }}-error" @enderror @required($field['required'] ?? false)>
                            @foreach($field['options'] as $optionValue => $optionLabel)<option value="{{ $optionValue }}" @selected((string) $value === (string) $optionValue)>{{ $optionLabel }}</option>@endforeach
                        </select>
                    @elseif($type === 'file' && isset($field['crop']))
                        @php($previewPath = data_get($model, $name))
                        @php($previewId = 'crop-preview-'.$name)
                        @php($placeholderId = 'crop-placeholder-'.$name)
                        <div class="project-placeholder mb-4 grid aspect-[16/10] max-w-xl place-items-center overflow-hidden rounded-2xl border border-subtle">
                            <img id="{{ $previewId }}" src="{{ $previewPath ? Storage::url($previewPath) : '' }}" alt="{{ $field['label'] }} preview" class="h-full w-full object-cover {{ $previewPath ? '' : 'hidden' }}">
                            <span id="{{ $placeholderId }}" class="px-5 text-center text-sm font-bold text-muted {{ $previewPath ? 'hidden' : '' }}">No image selected</span>
                        </div>
                        <label for="{{ $name }}" class="btn-secondary cursor-pointer !rounded-xl !px-4 !py-3">Choose & crop image</label>
                        <input id="{{ $name }}" name="{{ $name }}" type="file" class="sr-only" accept="{{ $field['accept'] ?? 'image/*' }}" data-crop-input data-crop-aspect="{{ $field['crop']['aspect'] }}" data-crop-width="{{ $field['crop']['width'] }}" data-crop-height="{{ $field['crop']['height'] }}" data-crop-preview="{{ $previewId }}" data-crop-placeholder="{{ $placeholderId }}" data-crop-title="{{ $field['crop']['title'] }}" @required($field['required'] ?? false)>
                        <p class="form-help">Crop ratio 16:10. Output {{ $field['crop']['width'] }}&times;{{ $field['crop']['height'] }} px.</p>
                    @else
                        <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}" value="{{ $type === 'file' ? '' : $value }}" class="form-input" @if(isset($field['step'])) step="{{ $field['step'] }}" @endif @if(isset($field['accept'])) accept="{{ $field['accept'] }}" @endif @if($name === 'end_date') data-end-date @disabled($presentValue) @endif @error($name) aria-invalid="true" aria-describedby="{{ $name }}-error" @enderror @required($field['required'] ?? false)>
                    @endif
                    @error($name)<p id="{{ $name }}-error" class="mt-2 text-xs text-red-400">{{ $message }}</p>@enderror
                @endif
            </div>
        @endforeach
    </div>

    <div class="admin-form-actions">
        <p data-form-status class="admin-form-status" aria-live="polite">Changes are saved only after you submit this form.</p>
        <div class="flex gap-3"><a href="{{ route($routeBase.'.index') }}" class="btn-secondary !px-5 !py-3">Cancel</a><button type="submit" class="btn-primary !px-5 !py-3">{{ $model->exists ? 'Save changes' : 'Create item' }}</button></div>
    </div>
</form>
@endsection
