@props(['project'])
<article class="group reveal">
    <a href="{{ route('portfolio.show', $project) }}" class="block overflow-hidden rounded-[2rem] surface transition duration-500 hover:-translate-y-1 hover:border-accent/40">
        <div class="relative aspect-[16/10] overflow-hidden project-placeholder">
            @if($project->thumbnail_path)
                <img src="{{ Storage::url($project->thumbnail_path) }}" alt="{{ $project->name }}" class="h-full w-full object-cover transition duration-700 group-hover:scale-105" loading="lazy">
            @else
                <div class="absolute inset-0 grid place-items-center p-8"><span class="max-w-sm text-center text-3xl font-black tracking-[-.04em] text-white/90">{{ $project->name }}</span></div>
                <div class="absolute bottom-5 left-5 flex gap-2">@foreach(array_slice($project->technology_stack ?? [], 0, 3) as $tech)<span class="rounded-full bg-black/40 px-3 py-1.5 text-[11px] font-semibold backdrop-blur">{{ $tech }}</span>@endforeach</div>
            @endif
            <span class="absolute right-5 top-5 grid size-11 place-items-center rounded-full bg-white text-lg text-black transition duration-300 group-hover:rotate-45">↗</span>
        </div>
        <div class="p-6 sm:p-7">
            <div class="mb-3 flex items-center justify-between gap-3 text-xs font-semibold uppercase tracking-[.16em] text-muted"><span>{{ $project->company }}</span><span>{{ $project->completed_at?->format('Y') }}</span></div>
            <h2 class="text-xl font-black tracking-tight sm:text-2xl">{{ $project->name }}</h2>
            <p class="mt-3 line-clamp-2 text-sm leading-7 text-muted">{{ $project->short_description }}</p>
        </div>
    </a>
</article>
