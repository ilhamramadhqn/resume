@extends('layouts.public')
@section('title', 'Contact')
@section('description', 'Contact Ilham Ramadhan for full-stack development opportunities and project collaboration.')
@section('content')
<x-page-heading eyebrow="Contact" title="Let's turn an idea into something useful." description="Have a project, role, or technical challenge in mind? Share a little context and I’ll get back to you." />
<section class="container-site grid gap-8 pb-24 lg:grid-cols-[.75fr_1.25fr]">
    <div class="space-y-5 reveal">
        <div class="surface rounded-3xl p-7"><p class="text-xs font-bold uppercase tracking-[.17em] text-muted">Email</p><a href="mailto:{{ $profile?->email }}" class="mt-3 block break-all text-lg font-black hover:text-accent">{{ $profile?->email }}</a></div>
        <div class="surface rounded-3xl p-7"><p class="text-xs font-bold uppercase tracking-[.17em] text-muted">Phone</p><a href="tel:{{ preg_replace('/\s+/', '', $profile?->phone) }}" class="mt-3 block text-lg font-black hover:text-accent">{{ $profile?->phone }}</a></div>
        <div class="surface rounded-3xl p-7"><p class="text-xs font-bold uppercase tracking-[.17em] text-muted">Location</p><p class="mt-3 text-lg font-black">{{ $profile?->location }}</p></div>
        <div class="flex flex-wrap gap-3">@foreach($socialLinks as $link)<a href="{{ $link->url }}" target="_blank" rel="noreferrer" class="btn-secondary !px-5 !py-3">{{ $link->platform }} ↗</a>@endforeach</div>
    </div>
    <form action="{{ route('contact.store') }}" method="POST" class="surface rounded-[2rem] p-6 sm:p-9 reveal">
        @csrf
        <div class="grid gap-6 sm:grid-cols-2"><div><label for="name" class="form-label">Your name</label><input id="name" name="name" value="{{ old('name') }}" class="form-input" required>@error('name')<p class="mt-2 text-xs text-red-400">{{ $message }}</p>@enderror</div><div><label for="email" class="form-label">Email address</label><input id="email" type="email" name="email" value="{{ old('email') }}" class="form-input" required>@error('email')<p class="mt-2 text-xs text-red-400">{{ $message }}</p>@enderror</div><div class="sm:col-span-2"><label for="subject" class="form-label">Subject</label><input id="subject" name="subject" value="{{ old('subject') }}" class="form-input" required>@error('subject')<p class="mt-2 text-xs text-red-400">{{ $message }}</p>@enderror</div><div class="sm:col-span-2"><label for="message" class="form-label">Tell me about your project</label><textarea id="message" name="message" rows="7" class="form-input resize-y" required>{{ old('message') }}</textarea>@error('message')<p class="mt-2 text-xs text-red-400">{{ $message }}</p>@enderror</div></div>
        <button class="btn-primary mt-7" type="submit">Send message <span>↗</span></button>
    </form>
</section>
@endsection
