@extends('layouts.admin')

@section('title', 'Account Security')

@section('content')
<div class="mb-7 max-w-3xl">
    <p class="eyebrow">Admin account</p>
    <h1 class="text-3xl font-black tracking-tight">Account security</h1>
    <p class="mt-2 text-sm leading-6 text-muted">Change the password used to access this admin panel. Your public profile information is managed separately.</p>
</div>

<div class="grid max-w-5xl gap-6 lg:grid-cols-[minmax(0,1fr)_300px]">
    <form action="{{ route('admin.account.password.update') }}" method="POST" class="surface rounded-3xl p-6 sm:p-8" data-dirty-form>
        @csrf
        @method('PUT')

        <div class="mb-7 border-b border-subtle pb-6">
            <p class="text-xs font-bold uppercase tracking-[0.16em] text-accent">Password</p>
            <h2 class="mt-2 text-xl font-black">Update admin password</h2>
            <p class="mt-2 text-sm leading-6 text-muted">Confirm your current password before choosing a new one.</p>
        </div>

        <div class="space-y-6">
            <div>
                <label class="form-label" for="current_password">Current password</label>
                <div class="relative">
                    <input
                        class="form-input !pr-20"
                        id="current_password"
                        name="current_password"
                        type="password"
                        autocomplete="current-password"
                        required
                        @if($errors->has('current_password')) aria-invalid="true" aria-describedby="current-password-error" @endif
                    >
                    <button type="button" data-password-toggle="current_password" aria-pressed="false" class="absolute right-3 top-1/2 -translate-y-1/2 rounded-lg px-2.5 py-1.5 text-xs font-bold text-muted transition hover:bg-white/5 hover:text-white">Show</button>
                </div>
                @error('current_password')<p id="current-password-error" class="mt-2 text-xs text-red-300">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="form-label" for="password">New password</label>
                <div class="relative">
                    <input
                        class="form-input !pr-20"
                        id="password"
                        name="password"
                        type="password"
                        autocomplete="new-password"
                        minlength="12"
                        required
                        @if($errors->has('password')) aria-invalid="true" aria-describedby="password-error password-help" @else aria-describedby="password-help" @endif
                    >
                    <button type="button" data-password-toggle="password" aria-pressed="false" class="absolute right-3 top-1/2 -translate-y-1/2 rounded-lg px-2.5 py-1.5 text-xs font-bold text-muted transition hover:bg-white/5 hover:text-white">Show</button>
                </div>
                <p id="password-help" class="form-help">Use at least 12 characters with uppercase, lowercase, a number, and a symbol.</p>
                @error('password')<p id="password-error" class="mt-2 text-xs text-red-300">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="form-label" for="password_confirmation">Confirm new password</label>
                <div class="relative">
                    <input
                        class="form-input !pr-20"
                        id="password_confirmation"
                        name="password_confirmation"
                        type="password"
                        autocomplete="new-password"
                        minlength="12"
                        required
                    >
                    <button type="button" data-password-toggle="password_confirmation" aria-pressed="false" class="absolute right-3 top-1/2 -translate-y-1/2 rounded-lg px-2.5 py-1.5 text-xs font-bold text-muted transition hover:bg-white/5 hover:text-white">Show</button>
                </div>
            </div>
        </div>

        <div class="mt-8 flex flex-col gap-3 border-t border-subtle pt-6 sm:flex-row sm:items-center sm:justify-between">
            <p data-form-status class="admin-form-status" aria-live="polite">Password changes are saved only after confirmation.</p>
            <button type="submit" class="btn-primary shrink-0 !px-5 !py-3">Update password</button>
        </div>
    </form>

    <aside class="surface-soft h-fit rounded-3xl p-6 lg:sticky lg:top-24">
        <span class="grid size-11 place-items-center rounded-2xl bg-accent/10 text-accent" aria-hidden="true">
            <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round" d="M8 11V8a4 4 0 0 1 8 0v3m-9 0h10a2 2 0 0 1 2 2v6H5v-6a2 2 0 0 1 2-2Z" />
                <path stroke-linecap="round" d="M12 15v1" />
            </svg>
        </span>
        <h2 class="mt-5 text-lg font-black">Security checklist</h2>
        <ul class="mt-4 space-y-3 text-sm leading-6 text-muted">
            @foreach([
                'Use a password unique to this admin panel.',
                'Avoid names, birthdays, or reused credentials.',
                'Store the password in a trusted password manager.',
                'Other admin sessions are signed out after an update.',
            ] as $tip)
                <li class="flex gap-3">
                    <span class="mt-2 size-1.5 shrink-0 rounded-full bg-accent" aria-hidden="true"></span>
                    <span>{{ $tip }}</span>
                </li>
            @endforeach
        </ul>
    </aside>
</div>
@endsection
