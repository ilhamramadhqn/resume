@extends('layouts.admin')
@section('title', 'Settings')
@section('content')
@php($setting = fn (string $key) => old($key, \App\Models\Setting::value($key)))
<div class="mb-7">
    <p class="eyebrow">Configuration</p>
    <h1 class="text-3xl font-black tracking-tight">Application settings</h1>
    <p class="mt-2 text-sm text-muted">Site-wide branding and delivery options used across every public page.</p>
</div>

<form action="{{ route('admin.settings.update') }}" method="POST" class="grid max-w-6xl gap-6 lg:grid-cols-[1fr_280px]" data-dirty-form>
    @csrf
    @method('PUT')
    <div class="surface rounded-3xl p-6 sm:p-8">
        <div class="grid gap-6 sm:grid-cols-2">
            <div><label class="form-label" for="site_name">Site name *</label><input class="form-input" id="site_name" name="site_name" value="{{ $setting('site_name') }}" maxlength="80" required><p class="form-help">Brand name in the header, footer, and copyright line.</p></div>
            <div><label class="form-label" for="site_initials">Logo initials *</label><input class="form-input" id="site_initials" name="site_initials" value="{{ $setting('site_initials') }}" maxlength="4" required><p class="form-help">Shown in the round logo badge. 1&ndash;4 characters.</p></div>
            <div class="sm:col-span-2"><label class="form-label" for="site_tagline">Footer tagline</label><textarea class="form-input" id="site_tagline" name="site_tagline" rows="3" maxlength="300">{{ $setting('site_tagline') }}</textarea><p class="form-help">Short paragraph under the footer logo.</p></div>
            <div><label class="form-label" for="footer_note">Footer note</label><input class="form-input" id="footer_note" name="footer_note" value="{{ $setting('footer_note') }}" maxlength="120"><p class="form-help">Small credit line at the bottom of every page.</p></div>
            <div><label class="form-label" for="contact_recipient_email">Contact form recipient</label><input class="form-input" id="contact_recipient_email" name="contact_recipient_email" type="email" value="{{ $setting('contact_recipient_email') }}" maxlength="160"><p class="form-help">Leave empty to send contact messages to the profile email.</p></div>
        </div>
    </div>

    <aside class="surface h-fit rounded-3xl p-6 lg:sticky lg:top-24">
        <p class="form-label">Preview</p>
        <div class="mt-1 flex items-center gap-3 rounded-2xl border border-subtle p-4">
            <span class="grid size-9 shrink-0 place-items-center rounded-full bg-accent text-sm font-black text-ink">{{ \App\Models\Setting::value('site_initials') }}</span>
            <span class="truncate font-bold">{{ \App\Models\Setting::value('site_name') }}</span>
        </div>
        <p class="mt-4 text-xs leading-5 text-muted">The preview reflects the last saved values. Empty optional fields fall back to the built-in defaults.</p>
        <a href="{{ route('home') }}" target="_blank" class="btn-secondary mt-5 w-full !rounded-xl !px-4 !py-2.5 text-xs">Open website &nearr;</a>
    </aside>

    <div class="admin-form-actions lg:col-span-2">
        <p data-form-status class="admin-form-status" aria-live="polite">Settings apply to the public website as soon as they are saved.</p>
        <button type="submit" class="btn-primary !px-5 !py-3">Save settings</button>
    </div>
</form>
@endsection
