@extends('layouts.app')
@section('title', $kind.' | Renel Ghana Foundation')
@section('description', $description)
@section('content')
<section class="bg-[#333333] py-16 text-white sm:py-20 lg:py-24"><div class="container-shell max-w-5xl"><p class="eyebrow !text-[#ff8a00]">{{ $eyebrow }}</p><h1 class="mt-4 max-w-4xl text-5xl leading-[1.04] tracking-[-.035em] sm:text-6xl">{{ $title }}</h1><p class="mt-5 max-w-2xl text-base leading-7 text-white/70">{{ $description }}</p></div></section>
<section class="container-shell py-14 sm:py-18 lg:py-20">
    <div class="grid gap-5 lg:grid-cols-2">
        @forelse($documents as $document)
            <article class="flex min-h-[275px] flex-col overflow-hidden rounded-[1.5rem] border border-forest/10 bg-white p-6 shadow-[0_22px_55px_-44px_rgba(51,51,51,.55)] sm:p-8">
                <div class="flex items-start justify-between gap-5"><span class="grid h-14 w-14 shrink-0 place-items-center rounded-full bg-[#fff1e2] text-[#a65300]"><i data-lucide="file-text" class="h-6 w-6"></i></span><span class="rounded-full bg-[#333333] px-3 py-1.5 text-[.62rem] font-bold uppercase tracking-[.14em] text-white">PDF · {{ $document['size'] }}</span></div>
                <p class="eyebrow mt-7">{{ $document['type'] }} · {{ $document['period'] }}</p><h2 class="mt-2 font-editorial text-3xl leading-snug text-forest">{{ $document['title'] }}</h2><p class="mt-3 max-w-xl text-sm leading-6 text-charcoal/65">{{ $document['description'] }}</p>
                <a href="{{ asset($document['path']) }}" download class="mt-auto inline-flex min-h-12 items-center justify-center self-start rounded-full bg-[#ff8a00] px-6 py-3 text-xs font-bold uppercase tracking-[.1em] text-[#000000] transition hover:bg-[#333333] hover:text-white" aria-label="Download {{ $document['title'] }} as a PDF">Download PDF</a>
            </article>
        @empty
            <div class="col-span-full rounded-2xl border border-dashed border-forest/20 bg-white p-10 text-center"><h2 class="text-2xl text-forest">No documents are published yet.</h2><p class="mt-2 text-sm text-charcoal/60">Published files will be listed here when they are available.</p></div>
        @endforelse
    </div>
</section>
@endsection
