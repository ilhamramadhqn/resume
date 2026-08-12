@extends('layouts.public')
@section('title', 'Contact')
@section('description', 'Contact Ilham Ramadhan for full-stack development opportunities and project collaboration.')
@section('content')
<x-page-heading eyebrow="Contact" title="Let's turn an idea into something useful." description="Have a project, role, or technical challenge in mind? Share a little context and I’ll get back to you." />

<section class="container-site grid gap-8 pb-14 lg:grid-cols-[.75fr_1.25fr]">
    <div class="space-y-5 reveal">
        @if($profile?->email)
            <div class="surface surface-hover rounded-3xl p-7"><p class="text-xs font-bold uppercase tracking-[.17em] text-muted">Email</p><a href="mailto:{{ $profile->email }}" class="mt-3 block break-all text-lg font-black transition hover:text-accent">{{ $profile->email }}</a></div>
        @endif
        @if($profile?->phone)
            <div class="surface surface-hover rounded-3xl p-7"><p class="text-xs font-bold uppercase tracking-[.17em] text-muted">Phone</p><a href="tel:{{ preg_replace('/\s+/', '', $profile->phone) }}" class="mt-3 block text-lg font-black transition hover:text-accent">{{ $profile->phone }}</a></div>
        @endif
        @if($profile?->location)
            <div class="surface surface-hover rounded-3xl p-7"><p class="text-xs font-bold uppercase tracking-[.17em] text-muted">Location</p><p class="mt-3 text-lg font-black">{{ $profile->location }}</p><p class="mt-2 text-sm text-muted">Available for remote and on-site collaboration.</p></div>
        @endif
        @if($socialLinks->isNotEmpty())
            <div class="flex flex-wrap gap-3">@foreach($socialLinks as $link)<a href="{{ $link->url }}" target="_blank" rel="noreferrer" class="btn-secondary !px-5 !py-3">{{ $link->platform }} &nearr;</a>@endforeach</div>
        @endif
    </div>

    <form action="{{ route('contact.store') }}" method="POST" class="surface rounded-[2rem] p-6 sm:p-9 reveal" data-dirty-form data-dirty-status="Message draft not sent yet." data-submit-label="Sending..." data-submit-status="Sending your message...">
        @csrf
        <div class="mb-7 flex items-start justify-between gap-5 border-b border-subtle pb-6">
            <div><p class="text-xs font-bold uppercase tracking-[.17em] text-accent">Project inquiry</p><h2 class="mt-2 text-2xl font-black tracking-tight">Tell me what you need.</h2></div>
            <span class="hidden rounded-full border border-subtle px-3 py-1.5 text-xs font-semibold text-muted sm:inline-flex">Usually replies in 1–2 days</span>
        </div>
        <div class="grid gap-6 sm:grid-cols-2">
            <div>
                <label for="name" class="form-label">Your name <span class="text-accent">*</span></label>
                <input id="name" name="name" value="{{ old('name') }}" class="form-input" autocomplete="name" @error('name') aria-invalid="true" aria-describedby="name-error" @enderror required>
                @error('name')<p id="name-error" class="mt-2 text-xs text-danger">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="email" class="form-label">Email address <span class="text-accent">*</span></label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" class="form-input" autocomplete="email" @error('email') aria-invalid="true" aria-describedby="email-error" @enderror required>
                @error('email')<p id="email-error" class="mt-2 text-xs text-danger">{{ $message }}</p>@enderror
            </div>
            <div class="sm:col-span-2">
                <label for="subject" class="form-label">Subject <span class="text-accent">*</span></label>
                <input id="subject" name="subject" value="{{ old('subject') }}" class="form-input" placeholder="e.g. Laravel application development" @error('subject') aria-invalid="true" aria-describedby="subject-error" @enderror required>
                @error('subject')<p id="subject-error" class="mt-2 text-xs text-danger">{{ $message }}</p>@enderror
            </div>
            <div class="sm:col-span-2">
                <label for="message" class="form-label">Tell me about your project <span class="text-accent">*</span></label>
                <textarea id="message" name="message" rows="7" class="form-input resize-y" placeholder="Goals, timeline, current challenges, and anything else that may help." @error('message') aria-invalid="true" aria-describedby="message-error" @enderror required>{{ old('message') }}</textarea>
                @error('message')<p id="message-error" class="mt-2 text-xs text-danger">{{ $message }}</p>@enderror
            </div>
        </div>
        <div class="mt-7 flex flex-col gap-4 border-t border-subtle pt-6 sm:flex-row sm:items-center sm:justify-between">
            <p data-form-status class="admin-form-status" aria-live="polite">Your details are only used to reply to this inquiry.</p>
            <button class="btn-primary sm:min-w-40" type="submit">Send message <span aria-hidden="true">&nearr;</span></button>
        </div>
    </form>
</section>
@endsection
