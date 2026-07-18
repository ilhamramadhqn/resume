@props(['eyebrow', 'title', 'description' => null])
<section class="container-site pb-12 pt-20 sm:pb-16 sm:pt-28">
    <div class="max-w-4xl reveal">
        <p class="eyebrow">{{ $eyebrow }}</p>
        <h1 class="display-title">{{ $title }}</h1>
        @if($description)<p class="mt-7 max-w-2xl text-base leading-8 text-muted sm:text-lg">{{ $description }}</p>@endif
    </div>
</section>
