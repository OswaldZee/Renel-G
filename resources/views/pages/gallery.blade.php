@extends('layouts.app')
@section('title', 'Gallery | Renel Ghana Foundation')
@section('description', 'Photographs from community programmes and stories shared by Renel Ghana Foundation.')
@section('content')
<section class="bg-[#333333] py-16 text-white sm:py-20 lg:py-24"><div class="container-shell grid gap-8 lg:grid-cols-[1fr_.75fr] lg:items-end"><div><p class="eyebrow !text-[#ff8a00]">Gallery</p><h1 class="mt-4 max-w-3xl text-5xl leading-[1.04] tracking-[-.035em] sm:text-6xl">Let’s make a difference in the lives of others.</h1></div><p class="max-w-xl text-base leading-7 text-white/70">A selection of photographs from the foundation’s published community work and stories.</p></div></section>
<section class="container-shell py-12 sm:py-16 lg:py-20"><div class="grid grid-cols-2 gap-3 sm:grid-cols-3 sm:gap-4 lg:grid-cols-4">
    @forelse($photos as $photo)
        <a href="{{ route('news.show', $photo) }}" class="group relative aspect-[.88/1] overflow-hidden rounded-2xl bg-[#333333] sm:aspect-[.95/1]"><img src="{{ $photo->featured_image_url }}" alt="{{ $photo->image_alt ?: $photo->title }}" loading="lazy" class="h-full w-full object-cover transition duration-500 group-hover:scale-105"><span class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/0 to-black/0"></span><span class="absolute inset-x-4 bottom-4 text-sm font-semibold leading-5 text-white sm:inset-x-5 sm:bottom-5">{{ $photo->title }}</span></a>
    @empty
        <div class="col-span-full rounded-2xl border border-dashed border-forest/20 bg-white p-12 text-center text-sm text-charcoal/60">Gallery photographs will be published here as they are approved for sharing.</div>
    @endforelse
</div></section>
<section class="bg-[#815b14] py-14 text-white sm:py-16"><div class="container-shell flex flex-col justify-between gap-6 sm:flex-row sm:items-center"><div><p class="eyebrow !text-[#ff8a00]">Take part</p><h2 class="mt-2 text-3xl">Help create more opportunities.</h2></div><a href="{{ route('donations.page') }}" class="inline-flex min-h-12 items-center justify-center rounded-full bg-[#ff8a00] px-6 py-3 text-sm font-bold text-[#000000] transition hover:bg-white">Support our work</a></div></section>
@endsection
