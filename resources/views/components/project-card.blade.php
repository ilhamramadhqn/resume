@props(['project'])
<article class="group reveal">
    <a href="{{ route('portfolio.show', $project) }}" class="surface surface-hover flex h-full flex-col overflow-hidden rounded-[2rem]">
        <div class="relative aspect-[16/10] overflow-hidden project-placeholder">
            @if($project->thumbnail_path)
                <img src="{{ Storage::url($project->thumbnail_path) }}" alt="{{ $project->name }}" class="h-full w-full object-cover transition duration-700 group-hover:scale-105" loading="lazy">
            @else
                <div class="absolute inset-0 grid place-items-center p-8"><span class="max-w-sm text-center text-3xl font-black tracking-[-.04em] text-white/90">{{ $project->name }}</span></div>
            @endif
            <span class="absolute right-5 top-5 grid size-11 place-items-center rounded-full bg-white text-lg text-black shadow-lg transition duration-300 group-hover:rotate-45" aria-hidden="true">&nearr;</span>
            <div class="absolute inset-x-0 bottom-0 h-24 bg-gradient-to-t from-black/75 to-transparent"></div>
            <p class="absolute bottom-5 left-5 text-xs font-bold uppercase tracking-[.16em] text-white/75">{{ $project->role ?? 'Web development' }}</p>
        </div>
        <div class="flex flex-1 flex-col p-6 sm:p-7">
            <div class="mb-3 flex items-center justify-between gap-3 text-xs font-semibold uppercase tracking-[.16em] text-muted"><span class="line-clamp-1">{{ $project->company }}</span><span>{{ $project->completed_at?->format('Y') }}</span></div>
            <h2 class="text-xl font-black tracking-tight sm:text-2xl">{{ $project->name }}</h2>
            <p class="mt-3 line-clamp-2 text-sm leading-7 text-muted">{{ $project->short_description }}</p>
            <div class="mt-5 flex flex-wrap gap-2">
                @foreach(array_slice($project->technology_stack ?? [], 0, 4) as $tech)<span class="tag">{{ $tech }}</span>@endforeach
            </div>
            <div class="mt-auto flex items-center justify-between border-t border-subtle pt-5 text-sm font-bold">
                <span>View case study</span><span class="text-accent transition group-hover:translate-x-1" aria-hidden="true">&rarr;</span>
            </div>
        </div>
    </a>
</article>
