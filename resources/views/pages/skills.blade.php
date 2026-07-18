@extends('layouts.public')
@section('title', 'Skills')
@section('description', 'Programming languages, frameworks, databases, and developer tools used by Ilham Ramadhan.')
@section('content')
<x-page-heading eyebrow="Skills" title="Tools chosen for useful, maintainable software." description="A practical toolkit shaped by full-stack application development, operations, deployment, and continuous improvement." />
<section class="container-site pb-24">
    @php($categories = ['programming_language' => ['Programming Languages', 'Code that powers interfaces, APIs, and business logic.', '01'], 'framework' => ['Frameworks', 'Productive foundations for structured application delivery.', '02'], 'database' => ['Databases', 'Reliable storage and querying for operational data.', '03'], 'tool' => ['Tools & Software', 'Daily tools for collaboration, deployment, design, and maintenance.', '04']])
    <div class="grid gap-6 lg:grid-cols-2">
        @foreach($categories as $key => [$label, $copy, $number])
            <article class="surface group rounded-[2rem] p-7 transition hover:border-accent/30 sm:p-9 reveal"><div class="flex items-start justify-between"><div><span class="text-xs font-black tracking-[.2em] text-accent">{{ $number }}</span><h2 class="mt-4 text-2xl font-black tracking-tight">{{ $label }}</h2><p class="mt-3 max-w-md text-sm leading-7 text-muted">{{ $copy }}</p></div><span class="text-3xl text-muted transition group-hover:rotate-45 group-hover:text-accent">↗</span></div><div class="mt-8 flex flex-wrap gap-2.5">@foreach($skillGroups->get($key, []) as $skill)<span class="tag !px-4 !py-2.5 !text-sm">{{ $skill->name }}@if($skill->level)<small class="ml-2 text-[10px] uppercase text-accent">{{ $skill->level }}</small>@endif</span>@endforeach</div></article>
        @endforeach
    </div>
</section>
@endsection
