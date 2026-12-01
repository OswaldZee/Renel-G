@extends('layouts.app')
@section('title', 'Priority Areas | Renel Ghana Foundation')
@section('description', 'Explore Renel Ghana Foundation’s priority areas: health, education, gender mainstreaming and social inclusion, and climate and environmental protection.')
@section('content')
<section class="bg-[#333333] py-16 text-white sm:py-20 lg:py-24"><div class="container-shell grid gap-8 lg:grid-cols-[1fr_.75fr] lg:items-end"><div><p class="eyebrow !text-[#ff8a00]">Priority areas</p><h1 class="mt-4 max-w-3xl text-5xl leading-[1.04] tracking-[-.035em] sm:text-6xl">Rights and opportunity across every part of life.</h1></div><p class="max-w-xl text-base leading-7 text-white/70">Renel’s programmes respond to community needs through education, health, gender equality, social inclusion and environmental action.</p></div></section>
<section class="container-shell py-12 sm:py-16 lg:py-20"><div class="grid gap-4 sm:grid-cols-2">
    @forelse($focusAreas as $index => $area)
        <article class="group flex min-h-[400px] overflow-hidden rounded-[1.5rem] border border-forest/10 {{ $index === 1 ? 'bg-[#ff8a00]' : 'bg-white' }} shadow-[0_22px_58px_-45px_rgba(51,51,51,.58)]">
            <a href="{{ route('focus-areas.show', $area) }}" class="grid w-full md:grid-cols-[.9fr_1.1fr]">
                <div class="min-h-[245px] overflow-hidden bg-[#333333] md:min-h-full"><img src="{{ $area->image_url }}" alt="{{ $area->title }} programme work" loading="lazy" class="h-full w-full object-cover transition duration-500 group-hover:scale-105"></div>
                <div class="flex flex-col p-6 sm:p-8"><p class="text-[.62rem] font-bold uppercase tracking-[.16em] {{ $index === 1 ? 'text-[#333333]/65' : 'text-[#a65300]' }}">Priority area</p><h2 class="mt-3 font-editorial text-3xl leading-snug text-forest">{{ $area->title }}</h2><p class="mt-4 flex-1 text-sm leading-6 {{ $index === 1 ? 'text-[#333333]/75' : 'text-charcoal/65' }}">{{ $area->introduction }}</p><span class="mt-6 inline-flex min-h-11 items-center justify-center self-start rounded-full {{ $index === 1 ? 'border border-[#333333]/25' : 'bg-[#333333] text-white' }} px-5 py-3 text-xs font-bold uppercase tracking-[.1em]">Explore this area</span></div>
            </a>
        </article>
    @empty
        <div class="col-span-full rounded-2xl border border-dashed border-forest/20 bg-white p-12 text-center text-sm text-charcoal/60">Priority area information will appear here when published.</div>
    @endforelse
</div></section>
@endsection
