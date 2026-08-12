@extends('layouts.public')
@section('title', 'About')
@section('description', 'Learn about Ilham Ramadhan, his background, education, and approach to full-stack development.')
@section('content')
<x-page-heading eyebrow="About me" title="Curious by nature. Practical by choice." :description="$profile?->summary" />

<section class="container-site grid gap-12 pb-14 lg:grid-cols-[.8fr_1.2fr] lg:gap-20">
    <div class="reveal">
        <div class="surface relative aspect-[4/5] overflow-hidden rounded-[2rem] project-placeholder">
            @if($profile?->profile_photo)<img src="{{ Storage::url($profile->profile_photo) }}" alt="{{ $profile->full_name }}" class="h-full w-full object-cover">@else<div class="text-gradient absolute inset-0 grid place-items-center text-[8rem] font-black">{{ \App\Models\Setting::value('site_initials') }}</div>@endif
        </div>
        <div class="surface -mt-6 relative mx-4 rounded-2xl p-5"><p class="text-xs font-bold uppercase tracking-[.18em] text-accent">Quick profile</p><dl class="mt-4 grid gap-3 text-sm"><div class="flex justify-between gap-4"><dt class="text-muted">Location</dt><dd class="text-right font-semibold">{{ $profile?->location }}</dd></div><div class="flex justify-between gap-4"><dt class="text-muted">Email</dt><dd class="text-right font-semibold">{{ $profile?->email }}</dd></div><div class="flex justify-between gap-4"><dt class="text-muted">Status</dt><dd class="text-right font-semibold text-accent">{{ $profile?->available_for_work ? 'Open to connect' : 'Currently focused' }}</dd></div></dl></div>
    </div>
    <div class="reveal">
        <p class="eyebrow">My story</p><h2 class="section-title">Engineering with context, clarity, and care.</h2>
        <div class="prose-resume mt-8"><p>{{ $profile?->about }}</p><p>Across enterprise applications, company websites, and community platforms, I have worked on both the visible interface and the systems behind it. I value direct communication, thoughtful architecture, and the discipline needed to keep software stable after launch.</p><p>My academic path in Information Systems and Informatics supports a balanced view: software must be technically sound, but it must also fit the people and operations it serves.</p></div>
        <div class="mt-8 flex flex-wrap gap-3"><a href="{{ route('resume.download') }}" class="btn-primary">Download CV</a><a href="{{ route('contact') }}" class="btn-secondary">Contact me</a></div>
    </div>
</section>

<section class="divider-soft surface-tint border-y py-14">
    <div class="container-site">
        <div class="mb-12 reveal"><p class="eyebrow">Education</p><h2 class="section-title">A foundation for continuous learning.</h2></div>
        <div class="grid gap-6 lg:grid-cols-3">
            @foreach($educations as $education)
                <article class="surface rounded-3xl p-7 reveal"><p class="text-xs font-bold uppercase tracking-[.15em] text-accent">{{ $education->start_year }} — {{ $education->end_year }}</p><h3 class="mt-5 text-xl font-black tracking-tight">{{ $education->institution }}</h3><p class="mt-2 text-sm font-semibold">{{ $education->degree }} · {{ $education->field_of_study }}</p>@if($education->gpa)<p class="mt-4 text-sm text-muted">GPA {{ number_format($education->gpa, 2) }} / 4.00</p>@endif<div class="mt-5 flex flex-wrap gap-2">@foreach($education->coursework ?? [] as $course)<span class="tag">{{ $course }}</span>@endforeach</div></article>
            @endforeach
        </div>
    </div>
</section>

<section class="container-site py-14">
    <div class="grid gap-10 lg:grid-cols-[.65fr_1.35fr]"><div class="reveal"><p class="eyebrow">Career snapshot</p><h2 class="section-title">Growing through every role.</h2></div><div class="divide-y divide-subtle border-y border-subtle">@foreach($experiences as $experience)<div class="grid gap-2 py-6 sm:grid-cols-[1fr_auto] reveal"><div><p class="font-black">{{ $experience->position }}</p><p class="mt-1 text-sm text-muted">{{ $experience->company }}</p></div><p class="text-sm text-muted">{{ $experience->start_date->format('Y') }} — {{ $experience->is_current ? 'Now' : $experience->end_date?->format('Y') }}</p></div>@endforeach</div></div>
</section>
@endsection
