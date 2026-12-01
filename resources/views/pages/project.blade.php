@extends('layouts.app')
@section('title', $project->title.' | Projects | Renel Ghana Foundation')
@section('description', $project->excerpt ?: Str::limit(strip_tags($project->description), 155))
@section('og_image', $project->featured_image_url ?: asset('images/renel/homepage-renel-branding.jpg'))
@section('content')
<section class="bg-forest py-14 text-white md:py-20">
    <div class="container-shell max-w-5xl">
        <a href="{{ route('projects.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-white/65 hover:text-white"> All projects</a>
        <p class="eyebrow mt-8 !text-gold">{{ $project->category?->name ?: 'Project' }} @if($project->location) · {{ $project->location }} @endif</p>
        <h1 class="mt-4 max-w-4xl text-5xl leading-tight sm:text-6xl">{{ $project->title }}</h1>
        @if($project->excerpt)<p class="mt-6 max-w-3xl text-lg leading-8 text-white/75">{{ $project->excerpt }}</p>@endif
    </div>
</section>
@if($project->featured_image_url)
    <div class="container-shell -mt-5"><img class="max-h-[560px] w-full object-cover" src="{{ $project->featured_image_url }}" alt="{{ $project->image_alt ?: $project->title }}" fetchpriority="high"></div>
@endif
<section class="container-shell grid gap-12 py-16 md:grid-cols-[1.2fr_.8fr] md:py-20">
    <article class="prose-body text-charcoal/75">
        @if($project->description)<h2 class="mb-5 text-3xl text-forest">About this project</h2><p>{{ $project->description }}</p>@endif
        @foreach([['Objectives',$project->objectives],['Activities',$project->activities],['Beneficiaries',$project->beneficiaries],['Outcomes',$project->outcomes]] as [$heading,$content])
            @if($content)<h2 class="mb-3 mt-9 text-2xl text-forest">{{ $heading }}</h2><p>{{ $content }}</p>@endif
        @endforeach
    </article>
    <aside class="h-fit border border-forest/10 bg-white p-7">
        <p class="eyebrow">Project details</p><dl class="mt-5 divide-y divide-forest/10 text-sm">
            @if($project->location)<div class="flex justify-between gap-4 py-3"><dt class="text-charcoal/55">Location</dt><dd class="text-right font-semibold text-forest">{{ $project->location }}</dd></div>@endif
            @if($project->starts_on)<div class="flex justify-between gap-4 py-3"><dt class="text-charcoal/55">Start date</dt><dd class="text-right font-semibold text-forest">{{ $project->starts_on->format('M Y') }}</dd></div>@endif
            <div class="flex justify-between gap-4 py-3"><dt class="text-charcoal/55">Status</dt><dd class="text-right font-semibold capitalize text-forest">{{ $project->status }}</dd></div>
            @if($project->focusArea)<div class="flex justify-between gap-4 py-3"><dt class="text-charcoal/55">Focus area</dt><dd class="text-right font-semibold text-forest">{{ $project->focusArea->title }}</dd></div>@endif
        </dl>
        <a href="{{ route('donate', ['project' => $project->id]) }}" class="mt-6 inline-flex w-full items-center justify-center gap-2 bg-gold px-5 py-3.5 text-sm font-bold text-forest">Support this work </a>
        <a href="{{ route('involved') }}" class="mt-3 inline-flex w-full items-center justify-center border border-forest/20 px-5 py-3.5 text-sm font-semibold text-forest">Take part</a>
    </aside>
</section>
@if($project->images->isNotEmpty())
    <section class="container-shell pb-20"><h2 class="text-3xl text-forest">Project gallery</h2><div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">@foreach($project->images as $image)<img src="{{ $image->path }}" alt="{{ $image->alt_text ?: $project->title.' project photo' }}" loading="lazy" class="aspect-[4/3] w-full object-cover">@endforeach</div></section>
@endif
@endsection
