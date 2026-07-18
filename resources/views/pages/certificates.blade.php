@extends('layouts.public')
@section('title', 'Certificates')
@section('description', 'Certifications and professional training completed by Ilham Ramadhan.')
@section('content')
<x-page-heading eyebrow="Certificates" title="Learning that extends beyond the classroom." description="Certifications and training across language proficiency, databases, networking, programming, and entrepreneurship." />
<section class="container-site pb-24">
    <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-3">
        @foreach($certificates as $certificate)
            <article class="surface group overflow-hidden rounded-3xl reveal">
                @if($certificate->image_path)<img src="{{ Storage::url($certificate->image_path) }}" alt="{{ $certificate->name }}" class="aspect-[16/10] w-full object-cover" loading="lazy">@else<div class="project-placeholder grid aspect-[16/10] place-items-center"><svg class="size-12 text-accent" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-width="1.5" d="M9 12.75 11.25 15 15 9.75M6.75 3h10.5A1.75 1.75 0 0 1 19 4.75v14.5A1.75 1.75 0 0 1 17.25 21H6.75A1.75 1.75 0 0 1 5 19.25V4.75A1.75 1.75 0 0 1 6.75 3Z"/></svg></div>@endif
                <div class="p-6"><p class="text-xs font-bold uppercase tracking-[.15em] text-accent">{{ $certificate->issuer ?? 'Professional Training' }}</p><h2 class="mt-3 text-lg font-black leading-snug tracking-tight">{{ $certificate->name }}</h2><div class="mt-6 flex items-center justify-between text-xs text-muted"><span>{{ $certificate->issued_at?->format('Y') ?? 'Certificate' }}</span>@if($certificate->credential_url)<a href="{{ $certificate->credential_url }}" target="_blank" rel="noreferrer" class="font-bold text-white hover:text-accent">View credential ↗</a>@endif</div></div>
            </article>
        @endforeach
    </div>
</section>
@endsection
