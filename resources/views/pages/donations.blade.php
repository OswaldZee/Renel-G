@extends('layouts.app')
@section('title', 'Donations and Causes | Renel Ghana Foundation')
@section('description', 'Support the causes featured by Renel Ghana Foundation.')
@section('content')
<section class="bg-[#815b14] py-16 text-white sm:py-20 lg:py-24"><div class="container-shell grid gap-8 lg:grid-cols-[1fr_.75fr] lg:items-end"><div><p class="eyebrow !text-[#ff8a00]">Donations</p><h1 class="mt-4 max-w-3xl text-5xl leading-[1.04] tracking-[-.035em] sm:text-6xl">Give them a helping hand.</h1></div><div class="max-w-xl"><p class="text-base leading-7 text-white/75">Choose a cause featured by Renel Ghana Foundation, or support the foundation’s wider work.</p><p class="mt-4 text-xs leading-5 text-white/55">The original cause listing did not include verified current fundraising totals. We do not display unconfirmed amounts.</p></div></div></section>
<section class="container-shell py-14 sm:py-18 lg:py-20"><div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
    @foreach($causes as $cause)
        <article class="group flex min-h-[420px] flex-col overflow-hidden rounded-[1.25rem] border border-forest/10 bg-white shadow-[0_20px_50px_-42px_rgba(51,51,51,.5)] transition duration-300 hover:-translate-y-1">
            <div class="h-[235px] overflow-hidden bg-[#333333]">@if($cause['image'])<img src="{{ $cause['image'] }}" alt="{{ $cause['title'] }}" loading="lazy" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">@else<div class="grid h-full place-items-center bg-[#333333] text-[#ff8a00]"><i data-lucide="hand-heart" class="h-10 w-10"></i></div>@endif</div>
            <div class="flex flex-1 flex-col p-5 sm:p-6"><p class="eyebrow">{{ $cause['category'] }}</p><h2 class="mt-3 font-editorial text-2xl leading-snug text-forest">{{ $cause['title'] }}</h2><p class="mt-3 flex-1 text-sm leading-6 text-charcoal/65">{{ $cause['excerpt'] }}</p><a href="{{ route('donate', ['purpose' => $cause['title']]) }}" class="mt-5 inline-flex min-h-12 items-center justify-center rounded-full bg-[#ff8a00] px-5 py-3 text-xs font-bold uppercase tracking-[.1em] text-[#000000] transition hover:bg-[#333333] hover:text-white">Support this cause</a></div>
        </article>
    @endforeach
</div></section>
<section class="bg-[#333333] py-14 text-white sm:py-16"><div class="container-shell flex flex-col justify-between gap-5 sm:flex-row sm:items-center"><div><p class="eyebrow !text-[#ff8a00]">Make a difference</p><h2 class="mt-2 text-3xl">Humanity starts with you.</h2></div><a href="{{ route('involved') }}" class="inline-flex min-h-12 items-center justify-center rounded-full border border-white/25 px-6 py-3 text-sm font-semibold text-white transition hover:border-[#ff8a00] hover:bg-[#ff8a00] hover:text-[#333333]">Volunteer with Renel</a></div></section>
@endsection
