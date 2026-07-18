@extends('layouts.admin')
@section('title', ($model->exists ? 'Edit ' : 'Add ').$title)
@section('content')
<div class="mb-7">
    <a href="{{ route($routeBase.'.index') }}" class="text-sm font-semibold text-muted hover:text-accent">← Back to {{ strtolower($title) }}</a>
    <h1 class="mt-5 text-3xl font-black tracking-tight">{{ $model->exists ? 'Edit' : 'Add' }} {{ $title }}</h1>
</div>

@php($presentValue = (bool) old('is_current', data_get($model, 'is_current', false)))
<form action="{{ $model->exists ? route($routeBase.'.update', $model) : route($routeBase.'.store') }}" method="POST" enctype="multipart/form-data" class="surface max-w-5xl rounded-3xl p-6 sm:p-8">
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
                    <label class="flex cursor-pointer items-center gap-3 rounded-2xl border border-subtle p-4">
                        <input type="checkbox" name="{{ $name }}" value="1" class="size-4 accent-lime-400" @if($name === 'is_current') data-present-toggle @endif @checked(old($name, $model->exists ? (bool) data_get($model, $name) : ($field['default'] ?? false)))>
                        <span class="text-sm font-semibold">{{ $field['label'] }}</span>
                    </label>
                @else
                    <label for="{{ $name }}" class="form-label">{{ $field['label'] }} @if($field['required'] ?? false)<span class="text-accent">*</span>@endif</label>
                    @if($type === 'textarea')
                        <textarea id="{{ $name }}" name="{{ $name }}" rows="7" class="form-input" @required($field['required'] ?? false)>{{ $value }}</textarea>
                    @elseif($type === 'select')
                        <select id="{{ $name }}" name="{{ $name }}" class="form-input" @required($field['required'] ?? false)>
                            @foreach($field['options'] as $optionValue => $optionLabel)<option value="{{ $optionValue }}" @selected((string) $value === (string) $optionValue)>{{ $optionLabel }}</option>@endforeach
                        </select>
                    @elseif($type === 'file' && isset($field['crop']))
                        @php($previewPath = data_get($model, $name))
                        @php($previewId = 'crop-preview-'.$name)
                        @php($placeholderId = 'crop-placeholder-'.$name)
                        <div class="project-placeholder mb-4 grid aspect-[16/10] max-w-xl place-items-center overflow-hidden rounded-2xl">
                            <img id="{{ $previewId }}" src="{{ $previewPath ? Storage::url($previewPath) : '' }}" alt="{{ $field['label'] }} preview" class="h-full w-full object-cover {{ $previewPath ? '' : 'hidden' }}">
                            <span id="{{ $placeholderId }}" class="px-5 text-center text-sm font-bold text-muted {{ $previewPath ? 'hidden' : '' }}">No image selected</span>
                        </div>
                        <label for="{{ $name }}" class="btn-secondary cursor-pointer !rounded-xl !px-4 !py-3">Choose & crop image</label>
                        <input id="{{ $name }}" name="{{ $name }}" type="file" class="sr-only" accept="{{ $field['accept'] ?? 'image/*' }}" data-crop-input data-crop-aspect="{{ $field['crop']['aspect'] }}" data-crop-width="{{ $field['crop']['width'] }}" data-crop-height="{{ $field['crop']['height'] }}" data-crop-preview="{{ $previewId }}" data-crop-placeholder="{{ $placeholderId }}" data-crop-title="{{ $field['crop']['title'] }}" @required($field['required'] ?? false)>
                        <p class="mt-3 text-xs text-muted">Crop ratio 16:10. Output {{ $field['crop']['width'] }}&times;{{ $field['crop']['height'] }} px.</p>
                    @else
                        <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}" value="{{ $type === 'file' ? '' : $value }}" class="form-input" @if(isset($field['step'])) step="{{ $field['step'] }}" @endif @if(isset($field['accept'])) accept="{{ $field['accept'] }}" @endif @if($name === 'end_date') data-end-date @disabled($presentValue) @endif @required($field['required'] ?? false)>
                    @endif
                    @error($name)<p class="mt-2 text-xs text-red-400">{{ $message }}</p>@enderror
                @endif
            </div>
        @endforeach
    </div>
    <div class="mt-8 flex flex-wrap gap-3"><button type="submit" class="btn-primary">{{ $model->exists ? 'Save changes' : 'Create item' }}</button><a href="{{ route($routeBase.'.index') }}" class="btn-secondary">Cancel</a></div>
</form>
@endsection
