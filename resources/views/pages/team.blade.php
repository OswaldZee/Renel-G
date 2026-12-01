@extends('layouts.app')
@section('title', 'Our Team | Renel Ghana Foundation')
@section('description', 'Meet the board and team members working with Renel Ghana Foundation.')
@section('content')
<section class="bg-[#815b14] py-16 text-white sm:py-20 lg:py-24">
    <div class="container-shell grid gap-8 lg:grid-cols-[1fr_.75fr] lg:items-end">
        <div><p class="eyebrow !text-[#ff8a00]">Our team</p><h1 class="mt-4 max-w-3xl text-5xl leading-[1.04] tracking-[-.035em] sm:text-6xl">People behind the work.</h1></div>
        <p class="max-w-xl text-base leading-7 text-white/75">A board of directors and a committed team work with communities, partners and volunteers to advance rights and opportunity.</p>
    </div>
</section>
<section class="container-shell py-16 sm:py-20 lg:py-24">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between"><div><p class="eyebrow">Governance</p><h2 class="mt-3 text-4xl leading-tight text-forest sm:text-5xl">Board of directors.</h2></div><p class="max-w-md text-sm leading-6 text-charcoal/65">Leadership profiles are shown as published by the foundation.</p></div>
    <div class="mt-9 grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
        @foreach($board as $member)
            <article class="overflow-hidden rounded-2xl border border-forest/10 bg-white shadow-[0_20px_50px_-42px_rgba(51,51,51,.5)]">
                @if($member->image_url)<img src="{{ $member->image_url }}" alt="Portrait of {{ $member->name }}" loading="lazy" class="aspect-[1.42/1] w-full object-cover object-top">@else<div class="grid aspect-[1.42/1] place-items-center bg-[#333333] font-editorial text-5xl text-[#ff8a00]">{{ mb_substr($member->name, 0, 1) }}</div>@endif
                <div class="p-6 sm:p-7"><p class="eyebrow">{{ $member->role }}</p><h3 class="mt-2 text-2xl leading-snug text-forest">{{ $member->name }}</h3>@if($member->biography)<p class="mt-3 text-sm leading-6 text-charcoal/65">{{ $member->biography }}</p>@endif</div>
            </article>
        @endforeach
    </div>
</section>
<section class="bg-[#333333] py-16 text-white sm:py-20 lg:py-24">
    <div class="container-shell"><p class="eyebrow !text-[#ff8a00]">Our team</p><h2 class="mt-3 max-w-2xl text-4xl leading-tight sm:text-5xl">Working alongside communities.</h2>
        <div class="mt-9 grid gap-3 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
            @foreach($staff as $member)
                <article class="rounded-2xl border border-white/10 bg-white/[.06] p-5">
                    <p class="text-[.62rem] font-bold uppercase tracking-[.15em] text-[#ff8a00]">{{ $member->role }}</p>
                    <h3 class="mt-2 text-lg font-semibold leading-snug">{{ $member->name }}</h3>
                </article>
            @endforeach
        </div>
    </div>
</section>
<section class="container-shell py-14 sm:py-16"><div class="flex flex-col justify-between gap-5 rounded-[1.5rem] bg-[#ff8a00] p-7 sm:flex-row sm:items-center sm:p-9"><div><p class="text-xs font-bold uppercase tracking-[.16em] text-[#333333]/65">Join our cause</p><h2 class="mt-2 text-3xl text-[#333333]">Work with Renel.</h2></div><a href="{{ route('involved') }}" class="inline-flex min-h-12 items-center justify-center rounded-full bg-[#333333] px-6 py-3 text-sm font-bold text-white transition hover:bg-black">Get involved</a></div></section>
@endsection
