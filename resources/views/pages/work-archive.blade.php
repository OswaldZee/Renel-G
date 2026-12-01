@extends('layouts.app')
@section('title', $archive['title'].' | Renel Ghana Foundation')
@section('description', $archive['description'])
@section('content')
<section class="bg-[#815b14] py-16 text-white sm:py-20 lg:py-24"><div class="container-shell max-w-5xl"><a href="{{ route('work.index') }}" class="inline-flex min-h-10 items-center rounded-full border border-white/20 px-4 py-2 text-xs font-semibold text-white/75 transition hover:border-[#ff8a00] hover:text-white">All our work</a><p class="eyebrow mt-7 !text-[#ff8a00]">Our work</p><h1 class="mt-3 max-w-4xl text-5xl leading-[1.05] tracking-[-.03em] sm:text-6xl">{{ $archive['title'] }}</h1><p class="mt-5 max-w-3xl text-base leading-7 text-white/75">{{ $archive['description'] }}</p></div></section>
<section class="container-shell py-14 sm:py-18 lg:py-20" x-data="{ activeWorkSubheading: 'all' }" aria-labelledby="work-items-heading">
    <div class="flex flex-col gap-5 border-b border-forest/10 pb-7 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="eyebrow">Browse by section</p>
            <h2 id="work-items-heading" class="mt-3 text-3xl leading-tight text-forest sm:text-4xl">Stories and updates</h2>
        </div>
        <p class="max-w-xl text-sm leading-6 text-charcoal/65">Choose a heading from the project write-up to filter this work area.</p>
    </div>
    <div class="mt-6 flex flex-wrap gap-2" role="group" aria-label="Filter stories by table of contents heading">
        <button type="button" @click="activeWorkSubheading = 'all'" :aria-pressed="activeWorkSubheading === 'all'" class="inline-flex min-h-11 items-center rounded-full border border-forest/15 bg-white px-4 py-2.5 text-xs font-semibold text-forest transition hover:border-[#ff8a00] hover:bg-[#ff8a00] hover:text-[#333333] aria-pressed:border-[#ff8a00] aria-pressed:bg-[#ff8a00] aria-pressed:text-[#333333]">
            All stories <span class="ml-2 text-[.68rem] opacity-70">{{ $stories->count() }}</span>
        </button>
        @foreach($archive['subheadings'] as $subheading)
            <button type="button" @click="activeWorkSubheading = @js($subheading['slug'])" :aria-pressed="activeWorkSubheading === @js($subheading['slug'])" class="inline-flex min-h-11 items-center rounded-full border border-forest/15 bg-white px-4 py-2.5 text-xs font-semibold text-forest transition hover:border-[#ff8a00] hover:bg-[#ff8a00] hover:text-[#333333] aria-pressed:border-[#ff8a00] aria-pressed:bg-[#ff8a00] aria-pressed:text-[#333333]">
                {{ $subheading['title'] }} <span class="ml-2 text-[.68rem] opacity-70">{{ $stories->where('work_subheading_slug', $subheading['slug'])->count() }}</span>
            </button>
        @endforeach
    </div>
    <div class="mt-8 grid gap-x-6 gap-y-10 sm:grid-cols-2 xl:grid-cols-3">
        @forelse($stories as $story)
            <article x-cloak x-show="activeWorkSubheading === 'all' || activeWorkSubheading === $el.dataset.workSubheading" data-work-subheading="{{ $story->work_subheading_slug }}" class="group overflow-hidden rounded-2xl border border-forest/10 bg-white shadow-[0_18px_50px_-42px_rgba(51,51,51,.55)]">
                @if($story->featured_image_url)<a href="{{ route('news.show', $story) }}" class="block h-[235px] overflow-hidden bg-[#333333]"><img src="{{ $story->featured_image_url }}" alt="{{ $story->image_alt ?: $story->title }}" loading="lazy" class="h-full w-full object-cover transition duration-500 group-hover:scale-105"></a>@endif
                <div class="flex min-h-[250px] flex-col p-6"><p class="eyebrow">{{ $subheadingTitles[$story->work_subheading_slug] }}<span class="mx-2 text-[#ff8a00]">·</span>{{ $story->published_at->format('F j, Y') }}</p><h3 class="mt-3 text-2xl leading-snug text-forest"><a href="{{ route('news.show', $story) }}" class="transition hover:text-[#a65300]">{{ $story->title }}</a></h3><p class="mt-3 line-clamp-3 text-sm leading-6 text-charcoal/65">{{ $story->excerpt }}</p><a href="{{ route('news.show', $story) }}" class="mt-auto inline-flex min-h-10 items-center pt-5 text-xs font-bold uppercase tracking-[.1em] text-[#a65300]">Read story</a></div>
            </article>
        @empty
            <div class="col-span-full rounded-2xl border border-dashed border-forest/20 bg-white p-10 text-center"><h2 class="text-2xl text-forest">Updates are being prepared.</h2><p class="mt-2 text-sm text-charcoal/60">New information will appear here when it is ready to share.</p></div>
        @endforelse
    </div>
</section>
@endsection
