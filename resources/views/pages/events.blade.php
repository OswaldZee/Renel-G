@extends('layouts.app')
@section('title', 'Events | Renel Ghana Foundation')
@section('description', 'Events and activities from Renel Ghana Foundation.')
@section('content')
<section class="bg-[#815b14] py-16 text-white sm:py-20 lg:py-24"><div class="container-shell grid gap-8 lg:grid-cols-[1fr_.75fr] lg:items-end"><div><p class="eyebrow !text-[#ff8a00]">Events</p><h1 class="mt-4 max-w-3xl text-5xl leading-[1.04] tracking-[-.035em] sm:text-6xl">Coming together for change.</h1></div><p class="max-w-xl text-base leading-7 text-white/75">Community events and shared moments from the work of Renel Ghana Foundation.</p></div></section>
<section class="container-shell py-14 sm:py-18 lg:py-20"><div class="max-w-3xl"><p class="eyebrow">Event archive</p><h2 class="mt-3 text-4xl leading-tight text-forest">A record of shared action.</h2></div><div class="mt-8 grid gap-4 md:grid-cols-2">
    @forelse($events as $event)
        <article class="flex min-h-[260px] flex-col rounded-[1.5rem] border border-forest/10 bg-white p-7 shadow-[0_20px_50px_-42px_rgba(51,51,51,.52)] sm:p-8">
            <div class="flex items-center gap-4"><div class="grid h-[4.5rem] w-[4.5rem] shrink-0 place-items-center rounded-2xl bg-[#ff8a00] text-center text-[#333333]"><span><span class="block text-[.57rem] font-bold uppercase tracking-[.16em]">{{ $event['date_object']->format('M') }}</span><span class="font-editorial text-3xl leading-none">{{ $event['date_object']->format('d') }}</span></span></div><span class="rounded-full bg-[#f5f5f5] px-3 py-1.5 text-[.6rem] font-bold uppercase tracking-[.12em] text-charcoal/65">Past event</span></div>
            <h3 class="mt-6 font-editorial text-2xl leading-snug text-forest">{{ $event['title'] }}</h3><p class="mt-2 text-sm text-charcoal/60">{{ $event['date_object']->format('F j, Y') }}@if(!empty($event['time'])) · {{ $event['time'] }}@endif</p>
        </article>
    @empty
        <div class="rounded-2xl border border-dashed border-forest/20 bg-white p-10 text-sm text-charcoal/60">Events will be shared here when details are confirmed.</div>
    @endforelse
</div></section>
<section class="bg-[#333333] py-14 text-white sm:py-16"><div class="container-shell flex flex-col justify-between gap-5 sm:flex-row sm:items-center"><div><p class="eyebrow !text-[#ff8a00]">Stay connected</p><h2 class="mt-2 text-3xl">See updates from the community.</h2></div><a href="{{ route('news.index') }}" class="inline-flex min-h-12 items-center justify-center rounded-full border border-white/25 px-6 py-3 text-sm font-semibold text-white transition hover:border-[#ff8a00] hover:bg-[#ff8a00] hover:text-[#333333]">Read news and stories</a></div></section>
@endsection
