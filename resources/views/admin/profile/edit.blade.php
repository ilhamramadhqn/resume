@extends('layouts.admin')
@section('title', 'Profile')
@section('content')
<div class="mb-7">
    <p class="eyebrow">Identity</p>
    <h1 class="text-3xl font-black tracking-tight">Profile</h1>
    <p class="mt-2 text-sm text-muted">This content powers the hero, about, contact, and SEO metadata.</p>
</div>

<form action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data" class="grid max-w-6xl gap-6 lg:grid-cols-[1fr_280px]" data-dirty-form>
    @csrf
    @method('PUT')
    <div class="surface rounded-3xl p-6 sm:p-8">
        <div class="grid gap-6 sm:grid-cols-2">
            <div><label class="form-label" for="full_name">Full name *</label><input class="form-input" id="full_name" name="full_name" value="{{ old('full_name', $profile->full_name) }}" required></div>
            <div><label class="form-label" for="job_title">Professional title *</label><input class="form-input" id="job_title" name="job_title" value="{{ old('job_title', $profile->job_title) }}" required></div>
            <div class="sm:col-span-2"><label class="form-label" for="summary">Short summary *</label><textarea class="form-input" id="summary" name="summary" rows="4" required>{{ old('summary', $profile->summary) }}</textarea></div>
            <div class="sm:col-span-2"><label class="form-label" for="about">About</label><textarea class="form-input" id="about" name="about" rows="7">{{ old('about', $profile->about) }}</textarea></div>
            <div><label class="form-label" for="email">Email *</label><input class="form-input" id="email" name="email" type="email" value="{{ old('email', $profile->email) }}" required></div>
            <div><label class="form-label" for="phone">Phone</label><input class="form-input" id="phone" name="phone" value="{{ old('phone', $profile->phone) }}"></div>
            <div><label class="form-label" for="location">Location</label><input class="form-input" id="location" name="location" value="{{ old('location', $profile->location) }}"></div>
            <div><label class="form-label" for="birth_place">Birth place</label><input class="form-input" id="birth_place" name="birth_place" value="{{ old('birth_place', $profile->birth_place) }}"></div>
            <div class="sm:col-span-2"><label class="form-label" for="seo_description">SEO description</label><textarea class="form-input" id="seo_description" name="seo_description" rows="3">{{ old('seo_description', $profile->seo_description) }}</textarea></div>
            <div class="sm:col-span-2"><label class="check-card"><input type="checkbox" name="available_for_work" value="1" class="mt-0.5 size-4 accent-lime-400" @checked(old('available_for_work', $profile->available_for_work ?? true))><span><span class="block text-sm font-semibold">Show &ldquo;available for collaboration&rdquo; status</span><span class="mt-1 block text-xs text-muted">Displays an availability badge on the public homepage.</span></span></label></div>
        </div>
    </div>

    <aside class="surface h-fit rounded-3xl p-6 lg:sticky lg:top-24">
        <p class="form-label">Profile photo</p>
        <div class="project-placeholder mb-5 grid aspect-[4/5] place-items-center overflow-hidden rounded-2xl">
            <img id="profile-photo-preview" src="{{ $profile->profile_photo ? Storage::url($profile->profile_photo) : '' }}" class="h-full w-full object-cover {{ $profile->profile_photo ? '' : 'hidden' }}" alt="Profile photo preview">
            <span id="profile-photo-placeholder" class="text-6xl font-black {{ $profile->profile_photo ? 'hidden' : '' }}">IR</span>
        </div>
        <label for="profile_photo" class="btn-secondary w-full cursor-pointer !rounded-xl !px-4 !py-3">Choose & crop photo</label>
        <input id="profile_photo" class="sr-only" type="file" name="profile_photo" accept="image/jpeg,image/png,image/webp" data-crop-input data-crop-aspect="0.8" data-crop-width="800" data-crop-height="1000" data-crop-preview="profile-photo-preview" data-crop-placeholder="profile-photo-placeholder" data-crop-title="Crop profile photo">
        <p class="mt-3 text-xs leading-5 text-muted">Choose an image and adjust the 4:5 crop used on the website. The saved result is optimized to 800&times;1000 px.</p>
    </aside>
    <div class="admin-form-actions lg:col-span-2">
        <p data-form-status class="admin-form-status" aria-live="polite">Profile changes are not published until saved.</p>
        <button type="submit" class="btn-primary !px-5 !py-3">Save profile</button>
    </div>
</form>
@endsection
