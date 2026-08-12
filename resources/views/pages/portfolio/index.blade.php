@extends('layouts.public')
@section('title', 'Portfolio')
@section('description', 'Selected ERP, e-commerce, corporate, and community web projects developed by Ilham Ramadhan.')
@section('content')
<x-page-heading eyebrow="Portfolio" title="Selected systems and digital experiences." description="A collection of projects built to improve operations, present information clearly, and support real communities and businesses." />
<section class="container-site pb-14">
    <div class="grid gap-7 md:grid-cols-2 xl:grid-cols-3">@forelse($projects as $project)<x-project-card :project="$project" />@empty<div class="surface col-span-full rounded-3xl p-10 text-center text-muted">No projects published yet.</div>@endforelse</div>
    @if($projects->hasPages())<div class="mt-12">{{ $projects->links() }}</div>@endif
</section>
@endsection
