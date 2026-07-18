<!DOCTYPE html>
<html lang="en" class="bg-ink">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>Admin Login &middot; Portfolio</title>
    <script>document.documentElement.classList.add('js')</script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen font-sans antialiased">
    <main class="container-site grid min-h-screen place-items-center py-10">
        <div class="w-full max-w-md">
            <a href="{{ route('home') }}" class="mb-8 inline-flex items-center gap-2 text-sm font-semibold text-muted transition hover:text-accent">&larr; Back to website</a>
            <div class="surface relative overflow-hidden rounded-[2rem] p-7 shadow-2xl shadow-black/40 sm:p-9">
                <div class="pointer-events-none absolute -right-16 -top-16 size-48 rounded-full bg-accent/10 blur-3xl"></div>
                <div class="relative mb-8">
                    <div class="flex items-center justify-between"><span class="grid size-12 place-items-center rounded-full bg-accent text-base font-black text-ink">IR</span><span class="rounded-full border border-subtle px-3 py-1.5 text-[10px] font-bold uppercase tracking-[.14em] text-muted">Protected area</span></div>
                    <h1 class="mt-6 text-3xl font-black tracking-tight">Welcome back.</h1>
                    <p class="mt-2 text-sm leading-7 text-muted">Sign in to manage profile and portfolio content.</p>
                </div>

                <form action="{{ route('login.store') }}" method="POST" data-dirty-form data-dirty-status="Credentials ready." data-submit-label="Signing in..." data-submit-status="Checking your credentials...">
                    @csrf
                    <div class="space-y-5">
                        <div>
                            <label for="email" class="form-label">Email</label>
                            <input id="email" name="email" type="email" value="{{ old('email') }}" class="form-input" autocomplete="username" @error('email') aria-invalid="true" aria-describedby="login-email-error" @enderror required autofocus>
                            @error('email')<p id="login-email-error" class="mt-2 text-xs text-red-400">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="password" class="form-label">Password</label>
                            <div class="relative">
                                <input id="password" name="password" type="password" class="form-input !pr-20" autocomplete="current-password" required>
                                <button type="button" data-password-toggle="password" aria-pressed="false" class="absolute right-3 top-1/2 -translate-y-1/2 rounded-lg px-2.5 py-1.5 text-xs font-bold text-muted transition hover:bg-white/5 hover:text-white">Show</button>
                            </div>
                        </div>
                        <label class="flex cursor-pointer items-center gap-3 text-sm text-muted"><input type="checkbox" name="remember" value="1" class="size-4 rounded border-subtle bg-transparent accent-lime-400"><span>Keep me signed in</span></label>
                    </div>
                    <p data-form-status class="admin-form-status mt-5" aria-live="polite"></p>
                    <button type="submit" class="btn-primary mt-3 w-full">Sign in to dashboard <span aria-hidden="true">&nearr;</span></button>
                </form>
            </div>
            <p class="mt-5 text-center text-xs leading-5 text-muted">Only authorized administrators can access this workspace.</p>
        </div>
    </main>
</body>
</html>
