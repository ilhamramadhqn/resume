@extends('layouts.admin')
@section('title', 'Resume PDF')
@section('content')
<div class="mb-7"><p class="eyebrow">Document</p><h1 class="text-3xl font-black tracking-tight">Resume PDF</h1><p class="mt-2 text-sm text-muted">Replace the file served by every Download CV button.</p></div>
<div class="grid max-w-4xl gap-6 md:grid-cols-[1fr_.7fr]">
    <form action="{{ route('admin.resume.update') }}" method="POST" enctype="multipart/form-data" class="surface rounded-3xl p-6 sm:p-8" data-dirty-form data-submit-label="Uploading..." data-submit-status="Uploading the new resume...">
        @csrf @method('PUT')
        <label class="form-label" for="resume_pdf">New PDF file</label>
        <input id="resume_pdf" name="resume_pdf" type="file" accept="application/pdf" class="form-input" required>
        <p class="form-help">PDF only, maximum 10 MB. Uploading replaces the current public resume.</p>
        <div class="mt-7 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <p data-form-status class="admin-form-status" aria-live="polite">Select a PDF to replace the current file.</p>
            <button type="submit" class="btn-primary">Upload resume</button>
        </div>
    </form>
    <div class="project-placeholder rounded-3xl border border-accent/15 p-6">
        <p class="text-xs font-bold uppercase tracking-[.15em] text-accent">Current file</p>
        @if($resumePath)
            <p class="mt-4 break-all text-sm font-semibold">{{ $resumePath }}</p>
            <a href="{{ route('resume.download') }}" target="_blank" class="btn-secondary mt-6 !px-4 !py-2 text-xs">Test download &nearr;</a>
        @else
            <p class="mt-4 text-sm text-muted">No resume uploaded yet.</p>
        @endif
    </div>
</div>
@endsection
