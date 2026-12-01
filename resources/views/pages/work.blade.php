@extends('layouts.app')
@section('title', 'Our Work | Renel Ghana Foundation')
@section('description', 'Explore Renel Ghana Foundation’s work across health, education, gender equality, social inclusion and environmental protection.')
@section('content')
<section class="bg-[#815b14] py-16 text-white sm:py-20 lg:py-24">
    <div class="container-shell grid gap-8 lg:grid-cols-[1fr_.75fr] lg:items-end"><div><p class="eyebrow !text-[#ff8a00]">Our work</p><h1 class="mt-4 max-w-3xl text-5xl leading-[1.04] tracking-[-.035em] sm:text-6xl">Stronger communities begin with opportunity.</h1></div><p class="max-w-xl text-base leading-7 text-white/75">Renel works alongside communities and partners to protect rights, expand access and help people realize their full potential.</p></div>
</section>
<section class="container-shell py-16 sm:py-20 lg:py-24">
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach($focusAreas as $area)
            <article class="group flex min-h-[430px] flex-col overflow-hidden rounded-[1.25rem] border border-forest/10 bg-white shadow-[0_20px_50px_-42px_rgba(51,51,51,.48)] transition duration-300 hover:-translate-y-1 hover:shadow-[0_26px_60px_-40px_rgba(51,51,51,.36)]">
                <div class="h-[225px] overflow-hidden bg-[#333333]"><img src="{{ $area->image_url }}" alt="{{ $area->title }} programme work" loading="lazy" class="h-full w-full object-cover transition duration-500 group-hover:scale-105"></div>
                <div class="flex flex-1 flex-col p-5 sm:p-6"><p class="eyebrow">Priority area</p><h2 class="mt-3 text-2xl leading-snug text-forest">{{ $area->title }}</h2><p class="mt-3 flex-1 text-sm leading-6 text-charcoal/65">{{ $area->introduction }}</p><a href="{{ route('focus-areas.show', $area) }}" class="mt-5 inline-flex min-h-11 items-center justify-center rounded-full border border-forest/15 px-5 py-3 text-xs font-bold uppercase tracking-[.1em] text-forest transition hover:border-[#ff8a00] hover:bg-[#ff8a00]">Explore this area</a></div>
            </article>
        @endforeach
    </div>
</section>
<section class="container-shell pb-16 sm:pb-20 lg:pb-24" x-data="{ activeWorkCategory: 'all' }" aria-labelledby="work-updates-heading">
    <div class="flex flex-col gap-6 border-b border-forest/10 pb-7 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="eyebrow">From the table of contents</p>
            <h2 id="work-updates-heading" class="mt-3 text-3xl leading-tight text-forest sm:text-4xl">Our work in action</h2>
        </div>
        <p class="max-w-xl text-sm leading-6 text-charcoal/65">Browse published updates by the work areas in our project write-up.</p>
    </div>
    <div class="mt-6 flex flex-wrap gap-2" role="group" aria-label="Filter work by category">
        <button type="button" @click="activeWorkCategory = 'all'" :aria-pressed="activeWorkCategory === 'all'" class="inline-flex min-h-11 items-center rounded-full border border-forest/15 bg-white px-4 py-2.5 text-xs font-semibold text-forest transition hover:border-[#ff8a00] hover:bg-[#ff8a00] hover:text-[#333333] aria-pressed:border-[#ff8a00] aria-pressed:bg-[#ff8a00] aria-pressed:text-[#333333]">
            All work <span class="ml-2 text-[.68rem] opacity-70">{{ $stories->count() }}</span>
        </button>
        @foreach($workCategories as $category)
            <button type="button" @click="activeWorkCategory = @js($category['slug'])" :aria-pressed="activeWorkCategory === @js($category['slug'])" class="inline-flex min-h-11 items-center rounded-full border border-forest/15 bg-white px-4 py-2.5 text-xs font-semibold text-forest transition hover:border-[#ff8a00] hover:bg-[#ff8a00] hover:text-[#333333] aria-pressed:border-[#ff8a00] aria-pressed:bg-[#ff8a00] aria-pressed:text-[#333333]">
                {{ $category['title'] }} <span class="ml-2 text-[.68rem] opacity-70">{{ $stories->where('work_area_slug', $category['slug'])->count() }}</span>
            </button>
        @endforeach
    </div>
    <div class="mt-8 grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
        @forelse($stories as $story)
            <article x-cloak x-show="activeWorkCategory === 'all' || activeWorkCategory === $el.dataset.workCategory" data-work-category="{{ $story->work_area_slug }}" class="group flex min-h-[390px] flex-col overflow-hidden rounded-[1.25rem] border border-forest/10 bg-white shadow-[0_20px_55px_-45px_rgba(51,51,51,.55)] transition duration-300 hover:-translate-y-1">
                @if($story->featured_image_url)
                    <a href="{{ route('news.show', $story) }}" class="block h-[220px] overflow-hidden bg-[#333333]"><img src="{{ $story->featured_image_url }}" alt="{{ $story->image_alt ?: $story->title }}" loading="lazy" class="h-full w-full object-cover transition duration-500 group-hover:scale-105"></a>
                @endif
                <div class="flex flex-1 flex-col p-5 sm:p-6">
                    <p class="text-[.63rem] font-bold uppercase tracking-[.14em] text-[#a65300]">{{ $workCategoryTitles[$story->work_area_slug] }}<span class="mx-2 text-[#ff8a00]">·</span>{{ $story->published_at->format('M j, Y') }}</p>
                    <h3 class="mt-3 text-xl leading-snug text-forest"><a href="{{ route('news.show', $story) }}" class="transition hover:text-[#a65300]">{{ $story->title }}</a></h3>
                    @if($story->excerpt)
                        <p class="mt-3 flex-1 text-sm leading-6 text-charcoal/65">{{ $story->excerpt }}</p>
                    @endif
                    <a href="{{ route('news.show', $story) }}" class="mt-5 inline-flex min-h-11 items-center self-start rounded-full border border-forest/15 px-5 py-3 text-xs font-bold uppercase tracking-[.1em] text-forest transition hover:border-[#ff8a00] hover:bg-[#ff8a00]">Read story</a>
                </div>
            </article>
        @empty
            <p class="col-span-full rounded-2xl border border-dashed border-forest/20 bg-white px-6 py-12 text-center text-sm text-charcoal/65">Published work updates will appear here when available.</p>
        @endforelse
    </div>
</section>
<section class="bg-[#333333] py-16 text-white sm:py-20"><div class="container-shell grid gap-8 lg:grid-cols-[.8fr_1.2fr] lg:items-center"><div><p class="eyebrow !text-[#ff8a00]">Shared purpose</p><h2 class="mt-3 max-w-xl text-4xl leading-tight sm:text-5xl">Lasting change takes all of us.</h2></div><div class="flex flex-wrap gap-3">@foreach([['Health','/our-work/health'],['Education','/our-work/education'],['Gender and inclusion','/our-work/gender-mainstreaming-and-social-inclusion'],['Climate and environment','/our-work/environment']] as [$label,$url])<a href="{{ $url }}" class="inline-flex min-h-11 items-center rounded-full border border-white/20 px-5 py-3 text-xs font-semibold text-white/80 transition hover:border-[#ff8a00] hover:bg-[#ff8a00] hover:text-[#333333]">{{ $label }}</a>@endforeach</div></div></section>
@endsection
