@extends('layouts.admin')
@section('title', $title)
@section('content')
<div class="mb-7 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
    <div>
        <p class="eyebrow">Content</p>
        <h1 class="text-3xl font-black tracking-tight">{{ $title }}</h1>
        <p class="mt-2 text-sm text-muted">Drag rows by the handle to arrange their public display order.</p>
        <p class="mt-2 min-h-5 text-xs font-semibold text-muted" data-sort-status aria-live="polite"></p>
    </div>
    <a href="{{ route($routeBase.'.create') }}" class="btn-primary self-start">Add new <span>+</span></a>
</div>

@php($sortStart = ($items->currentPage() - 1) * $items->perPage())
<div class="surface overflow-hidden rounded-3xl">
    <div class="overflow-x-auto">
        <table class="w-full min-w-[900px] text-left">
            <thead class="border-b border-subtle bg-white/[.02] text-xs uppercase tracking-[.14em] text-muted">
                <tr>
                    <th class="w-16 px-4 py-4 text-center font-bold">Order</th>
                    @foreach($columns as $label)<th class="px-5 py-4 font-bold">{{ $label }}</th>@endforeach
                    <th class="px-5 py-4 text-right font-bold">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-subtle" data-sortable data-sort-url="{{ route('admin.sort-order.update', $sortResource) }}" data-sort-start="{{ $sortStart }}">
                @forelse($items as $item)
                    <tr class="transition hover:bg-white/[.015]" data-sort-row data-id="{{ $item->getKey() }}">
                        <td class="px-4 py-4 text-center">
                            <button type="button" data-drag-handle class="inline-grid size-9 cursor-grab place-items-center rounded-xl border border-subtle text-muted hover:border-accent hover:text-accent active:cursor-grabbing" aria-label="Drag to reorder {{ data_get($item, array_key_first($columns)) }}">
                                <svg class="size-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><circle cx="8" cy="6" r="1.5"/><circle cx="16" cy="6" r="1.5"/><circle cx="8" cy="12" r="1.5"/><circle cx="16" cy="12" r="1.5"/><circle cx="8" cy="18" r="1.5"/><circle cx="16" cy="18" r="1.5"/></svg>
                            </button>
                        </td>
                        @foreach($columns as $key => $label)
                            @php($value = data_get($item, $key))
                            <td class="max-w-xs px-5 py-4 text-sm">
                                @if($value instanceof \Carbon\CarbonInterface)
                                    {{ $value->format('M Y') }}
                                @elseif(is_bool($value))
                                    <span class="rounded-full px-2.5 py-1 text-xs font-bold {{ $value ? 'bg-accent/10 text-accent' : 'bg-white/5 text-muted' }}">{{ $value ? 'Yes' : 'No' }}</span>
                                @elseif(is_array($value))
                                    {{ implode(', ', $value) }}
                                @elseif($key === 'url')
                                    <span class="block max-w-xs truncate text-muted">{{ $value }}</span>
                                @else
                                    <span class="line-clamp-2">{{ $value }}</span>
                                @endif
                            </td>
                        @endforeach
                        <td class="px-5 py-4">
                            <div class="flex justify-end gap-2">
                                <a href="{{ route($routeBase.'.edit', $item) }}" class="rounded-lg border border-subtle px-3 py-2 text-xs font-bold hover:border-accent hover:text-accent">Edit</a>
                                <form action="{{ route($routeBase.'.destroy', $item) }}" method="POST" onsubmit="return confirm('Delete this item?')">
                                    @csrf @method('DELETE')
                                    <button class="rounded-lg border border-red-500/20 px-3 py-2 text-xs font-bold text-red-400 hover:bg-red-500/10" type="submit">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="{{ count($columns) + 2 }}" class="px-5 py-14 text-center text-sm text-muted">No content yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@if($items->hasPages())<div class="mt-6">{{ $items->links() }}</div>@endif
@endsection
