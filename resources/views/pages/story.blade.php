@extends('layouts.app')
@section('title', ($story->seo_title ?: $story->title).' | Renel Ghana Foundation')
@section('description', $story->seo_description ?: Str::limit(strip_tags($story->excerpt ?: $story->body), 155))
@section('og_type', 'article')
@section('og_image', $story->featured_image_url ?: asset('images/renel/015.webp'))
@php
    $articleSchema = json_encode([
        chr(64).'context' => 'https://schema.org', chr(64).'type' => 'Article',
        'headline' => $story->title, 'datePublished' => $story->published_at?->toIso8601String(),
        'author' => [chr(64).'type' => 'Organization', 'name' => config('foundation.name')],
        'image' => $story->featured_image_url ? asset($story->featured_image_url) : null,
    ], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES);
@endphp
@push('schema')<script type="application/ld+json">{!! $articleSchema !!}</script>@endpush
@section('content')
<article>
    <header class="bg-[#815b14] py-14 text-white sm:py-18 lg:py-20"><div class="container-shell max-w-5xl"><a href="{{ route('news.index') }}" class="inline-flex min-h-10 items-center rounded-full border border-white/20 px-4 py-2 text-xs font-semibold text-white/75 transition hover:border-[#ff8a00] hover:text-white">Stories and news</a><p class="eyebrow mt-7 !text-[#ff8a00]">{{ $story->category?->name ?: 'News' }}<span class="mx-2 text-white/35">·</span>{{ $story->published_at->format('F j, Y') }}</p><h1 class="mt-3 max-w-4xl text-4xl leading-tight tracking-[-.03em] sm:text-6xl">{{ $story->title }}</h1>@if($story->excerpt)<p class="mt-5 max-w-3xl text-lg leading-8 text-white/75">{{ $story->excerpt }}</p>@endif</div></header>
    @if($story->featured_image_url)<div class="container-shell -mt-3"><img src="{{ $story->featured_image_url }}" alt="{{ $story->image_alt ?: $story->title }}" class="max-h-[580px] w-full rounded-[1.5rem] object-cover shadow-[0_30px_65px_-45px_rgba(0,0,0,.7)]" fetchpriority="high"></div>@endif
    <div class="container-shell grid gap-12 py-12 sm:py-16 lg:grid-cols-[minmax(0,1fr)_230px] lg:py-20"><div class="prose-body max-w-3xl text-base text-charcoal/75">{!! $story->body !!}</div><aside class="h-fit rounded-2xl border border-forest/10 bg-white p-5"><p class="eyebrow">Share this story</p><div class="mt-4 flex flex-wrap gap-2"><a class="rounded-full border border-forest/15 px-4 py-2 text-xs font-semibold text-forest transition hover:border-[#ff8a00] hover:bg-[#ff8a00]" target="_blank" rel="noopener noreferrer" href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->url()) }}">Facebook</a><a class="rounded-full border border-forest/15 px-4 py-2 text-xs font-semibold text-forest transition hover:border-[#ff8a00] hover:bg-[#ff8a00]" target="_blank" rel="noopener noreferrer" href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode(request()->url()) }}">LinkedIn</a><a class="rounded-full border border-forest/15 px-4 py-2 text-xs font-semibold text-forest transition hover:border-[#ff8a00] hover:bg-[#ff8a00]" href="mailto:?subject={{ urlencode($story->title) }}&body={{ urlencode(request()->url()) }}">Email</a></div><p class="mt-6 border-t border-forest/10 pt-5 text-xs leading-5 text-charcoal/55">Published {{ $story->published_at->format('F j, Y') }}</p></aside></div>
</article>
@endsection
