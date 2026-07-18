@extends('layouts.public')
@section('title', 'Experience')
@section('description', 'Professional experience and responsibilities of Ilham Ramadhan across full-stack development and web platform roles.')
@section('content')
<x-page-heading eyebrow="Experience" title="Building, shipping, and improving web products." description="A timeline of roles where I translated operational needs into dependable applications, from early implementation through production support." />
<section class="container-site pb-24">
    <div class="relative mx-auto max-w-5xl">
        <div class="absolute bottom-0 left-[7px] top-0 w-px bg-gradient-to-b from-accent via-[#273229] to-transparent sm:left-[11.5rem]"></div>
        @foreach($experiences as $experience)
            <article class="relative grid gap-5 pb-14 pl-10 sm:grid-cols-[9rem_1fr] sm:gap-10 sm:pl-0 reveal">
                <div class="sm:text-right"><p class="text-sm font-bold">{{ $experience->start_date->format('M Y') }}</p><p class="mt-1 text-xs text-muted">{{ $experience->is_current ? 'Present' : $experience->end_date?->format('M Y') }}</p></div>
                <span class="absolute left-0 top-1.5 grid size-[15px] place-items-center rounded-full border-4 border-[#070a08] bg-accent sm:left-[10.95rem]"></span>
                <div class="surface rounded-3xl p-6 sm:p-8"><div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between"><div><p class="text-xs font-bold uppercase tracking-[.16em] text-accent">{{ $experience->company }}</p><h2 class="mt-2 text-2xl font-black tracking-tight">{{ $experience->position }}</h2><p class="mt-2 text-sm text-muted">{{ $experience->employment_type }} · {{ $experience->location }}</p></div>@if($experience->is_current)<span class="self-start rounded-full bg-accent/10 px-3 py-1.5 text-xs font-bold text-accent">Current role</span>@endif</div><ul class="mt-7 space-y-3">@foreach($experience->description as $description)<li class="flex gap-3 text-sm leading-7 text-muted"><span class="mt-3 size-1.5 shrink-0 rounded-full bg-accent"></span><span>{{ $description }}</span></li>@endforeach</ul></div>
            </article>
        @endforeach
    </div>
</section>
@endsection
