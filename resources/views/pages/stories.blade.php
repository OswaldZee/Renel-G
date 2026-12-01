@extends('layouts.app')
@section('title', 'News and Stories | Renel Ghana Foundation')
@section('description', 'News, stories and updates from Renel Ghana Foundation’s work across Ghana.')
@section('content')
<section class="bg-[#815b14] py-16 text-white sm:py-20 lg:py-24"><div class="container-shell grid gap-8 lg:grid-cols-[1fr_.75fr] lg:items-end"><div><p class="eyebrow !text-[#ff8a00]">News & blogs</p><h1 class="mt-4 max-w-3xl text-5xl leading-[1.04] tracking-[-.035em] sm:text-6xl">Stories from the work and the people behind it.</h1></div><p class="max-w-xl text-base leading-7 text-white/75">Updates from Renel Ghana Foundation on rights, inclusion, learning and community opportunity.</p></div></section>
<section class="container-shell py-12 sm:py-16 lg:py-20">
    <form method="get" action="{{ route('news.index') }}" class="flex max-w-2xl gap-2 rounded-full border border-forest/10 bg-white p-2" role="search"><label class="sr-only" for="story-search">Search stories</label><input id="story-search" name="q" value="{{ request('q') }}" placeholder="Search news and stories" class="min-w-0 flex-1 rounded-full bg-transparent px-4 py-3 text-sm outline-none"><button class="min-h-11 rounded-full bg-[#333333] px-6 py-3 text-xs font-bold uppercase tracking-[.1em] text-white transition hover:bg-[#ff8a00] hover:text-[#333333]">Search</button></form>
    <div class="mt-8 grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
        @forelse($stories as $story)
            <article class="group flex min-h-[430px] flex-col overflow-hidden rounded-[1.25rem] border border-forest/10 bg-white shadow-[0_20px_55px_-45px_rgba(51,51,51,.55)] transition duration-300 hover:-translate-y-1">
                @if($story->featured_image_url)<a href="{{ route('news.show', $story) }}" class="block h-[230px] overflow-hidden bg-[#333333]"><img src="{{ $story->featured_image_url }}" alt="{{ $story->image_alt ?: $story->title }}" loading="lazy" class="h-full w-full object-cover transition duration-500 group-hover:scale-105"></a>@endif
                <div class="flex flex-1 flex-col p-5 sm:p-6"><p class="text-[.63rem] font-bold uppercase tracking-[.14em] text-[#a65300]">{{ $story->category?->name ?: 'News' }}<span class="mx-2 text-[#ff8a00]">·</span>{{ $story->published_at->format('M j, Y') }}</p><h2 class="mt-3 text-2xl leading-snug text-forest"><a href="{{ route('news.show', $story) }}" class="transition hover:text-[#a65300]">{{ $story->title }}</a></h2><p class="mt-3 flex-1 text-sm leading-6 text-charcoal/65">{{ $story->excerpt }}</p><a href="{{ route('news.show', $story) }}" class="mt-5 inline-flex min-h-11 items-center self-start rounded-full border border-forest/15 px-5 py-3 text-xs font-bold uppercase tracking-[.1em] text-forest transition hover:border-[#ff8a00] hover:bg-[#ff8a00]">Read story</a></div>
            </article>
        @empty
            <div class="col-span-full rounded-2xl border border-dashed border-forest/20 bg-white px-6 py-16 text-center"><h2 class="text-2xl text-forest">No stories match that search.</h2><p class="mx-auto mt-2 max-w-lg text-sm leading-6 text-charcoal/60">Try another title or browse all published stories.</p></div>
        @endforelse
    </div>
    <div class="mt-10">{{ $stories->links() }}</div>
</section>
@endsection
