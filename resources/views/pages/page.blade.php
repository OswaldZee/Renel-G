@extends('layouts.app')
@section('title', ($page->seo_title ?: $page->title).' | Renel Ghana Foundation')
@section('description', $page->seo_description ?: Str::limit(strip_tags($page->body), 155))
@section('content')<section class="bg-[#f5f5f5] py-16 md:py-24"><div class="container-shell max-w-4xl"><p class="eyebrow">Renel Ghana Foundation</p><h1 class="mt-4 text-5xl leading-tight text-forest sm:text-6xl">{{ $page->title }}</h1></div></section><section class="container-shell py-14 md:py-20"><article class="prose-body max-w-3xl text-base text-charcoal/75">{!! nl2br(e($page->body)) !!}</article></section>@endsection
