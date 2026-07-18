@props(['eyebrow', 'title', 'description' => null])
<section class="container-site pb-12 pt-16 sm:pb-16 sm:pt-24">
    <div class="max-w-4xl reveal">
        <nav class="mb-8 flex items-center gap-2 text-xs font-semibold text-muted" aria-label="Breadcrumb">
            <a href="{{ route('home') }}" class="transition hover:text-accent">Home</a><span aria-hidden="true">/</span><span aria-current="page" class="text-white">{{ $eyebrow }}</span>
        </nav>
        <p class="eyebrow">{{ $eyebrow }}</p>
        <h1 class="display-title">{{ $title }}</h1>
        @if($description)<p class="mt-7 max-w-2xl text-base leading-8 text-muted sm:text-lg">{{ $description }}</p>@endif
    </div>
</section>
