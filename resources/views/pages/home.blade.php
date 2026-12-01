@extends('layouts.app')
@section('title', 'Renel Ghana Foundation — Humanity Starts With You')
@section('description', 'We encourage women, youth and children to become independent and realize their full potential. Humanity starts with you.')
@section('content')
<section x-data="foundationSlider(@js([
    ["title" => "Humanity starts with you.", "line1" => "Humanity", "line2" => "starts with", "line3" => "you.", "strap" => "Building hope, changing lives", "copy" => "We believe that humanity starts with you. Stand with women, young people and children as they realize their full potential.", "card" => "Humanity starts with you", "category" => "Our mission", "image" => "/images/renel/homepage-event-speaker.jpg", "alt" => "A Renel Ghana Foundation speaker addressing an audience"],
    ["title" => "Give them a helping hand.", "line1" => "Give them", "line2" => "a helping", "line3" => "hand.", "strap" => "Independence. Voice. Opportunity.", "copy" => "We encourage women, youth and children to be independent and shape brighter futures for themselves and their communities.", "card" => "A helping hand", "category" => "Our people", "image" => "/images/renel/homepage-childrens-day.jpg", "alt" => "A speaker engaging school children during World Children's Day"],
    ["title" => "Building hope, changing lives.", "line1" => "Building hope,", "line2" => "changing", "line3" => "lives.", "strap" => "Education opens possibility", "copy" => "From girl education to social inclusion, Renel Ghana Foundation works to protect rights and help people reach their full potential.", "card" => "Education for all", "category" => "Our work", "image" => "/images/renel/homepage-gender-activism.png", "alt" => "Students and community members holding messages against gender-based violence"],
    ["title" => "Rights, dignity and opportunity.", "line1" => "Rights,", "line2" => "dignity and", "line3" => "opportunity.", "strap" => "Our vision for every community", "copy" => "We advocate for women, girls, youth and children to realize their full potential.", "card" => "Our vision", "category" => "Our vision", "image" => "/images/renel/homepage-about-school-community.jpeg", "alt" => "Students and facilitators gathered at a Ghanaian school"]
]))"
    x-on:mouseenter="pause()" x-on:mouseleave="play()" x-on:focusin="pause()" x-on:focusout="if (!$el.contains($event.relatedTarget)) play()" x-on:keydown.left.prevent="previous()" x-on:keydown.right.prevent="next()"
    class="home-hero relative isolate overflow-hidden bg-[#815b14] text-white" aria-roledescription="carousel" aria-label="Renel Ghana Foundation highlights" tabindex="0">
    <div class="absolute inset-0 -z-20 overflow-hidden"><template x-for="(slide,index) in slides" :key="'background-' + slide.title"><div x-cloak x-show="active === index" x-transition:enter="transition-opacity duration-1000 ease-in-out" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition-opacity duration-1000 ease-in-out" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="absolute inset-0"><img :src="slide.image" :alt="slide.alt" :fetchpriority="index === 0 ? 'high' : 'auto'" class="h-full w-full object-cover object-center"></div></template></div>
    <div class="absolute inset-0 -z-10 bg-black/60"></div>
    <div class="container-shell relative z-10 flex min-h-[760px] flex-col justify-center pb-14 pt-32 lg:grid lg:min-h-[800px] lg:grid-cols-[.9fr_1.1fr] lg:items-center lg:gap-8 lg:pt-24">
        <div class="relative min-h-[500px] max-w-[590px] sm:min-h-[450px] lg:min-h-[490px]" aria-live="polite">
            <template x-for="(slide,index) in slides" :key="'copy-' + slide.title"><div x-cloak x-show="active === index" x-transition:enter="transition-all duration-700 ease-out" x-transition:enter-start="translate-y-5 opacity-0 blur-sm" x-transition:enter-end="translate-y-0 opacity-100 blur-0" x-transition:leave="transition-all duration-500 ease-in" x-transition:leave-start="translate-y-0 opacity-100 blur-0" x-transition:leave-end="-translate-y-2 opacity-0 blur-sm" class="absolute inset-x-0 top-0">
                <p class="home-hero-kicker"><span class="mr-3 inline-block h-px w-8 align-middle"></span><span x-text="slide.strap"></span></p>
                <p class="mt-7 text-xs font-semibold uppercase tracking-[.24em] text-white/70">Renel Ghana Foundation</p>
                <h1 class="mt-4 flex min-h-[2.94em] max-w-[620px] flex-col justify-center font-editorial text-[clamp(3rem,5.2vw,5rem)] leading-[.98] tracking-[-.045em] text-white"><span x-text="slide.line1"></span><span x-text="slide.line2"></span><span x-text="slide.line3"></span></h1>
                <p class="mt-6 min-h-[6em] max-w-lg text-sm leading-7 text-white/80 sm:text-base sm:leading-8" x-text="slide.copy"></p>
                <div class="mt-8 flex flex-wrap gap-4"><a href="{{ route('about') }}" class="home-hero-secondary inline-flex min-h-12 items-center gap-3 rounded-full border border-white/45 px-6 py-3.5 text-xs font-bold uppercase tracking-[.12em] text-white transition duration-300">Discover more </a><a href="{{ route('donate') }}" data-analytics-event="donate_click" class="inline-flex min-h-12 items-center gap-3 rounded-full bg-[#ff8a00] px-6 py-3.5 text-xs font-bold uppercase tracking-[.12em] text-[#000000] transition duration-300 hover:bg-[#333333] hover:text-white">Donate now </a></div>
            </div></template>
        </div>
        <div class="mt-7 flex gap-5 overflow-x-auto pb-3 lg:mt-12 lg:justify-end lg:overflow-visible lg:pb-0" aria-label="Choose a highlight">
            <template x-for="(slide,index) in slides" :key="slide.title"><button type="button" @click="go(index)" :aria-label="'Show ' + slide.title" :aria-pressed="active === index" :class="active === index ? 'home-slide-card-active' : ''" class="home-slide-card group relative h-[210px] w-[clamp(140px,39vw,170px)] shrink-0 overflow-hidden rounded-lg text-left shadow-[0_18px_44px_-20px_rgba(0,0,0,.8)] transition duration-500 hover:-translate-y-2 sm:h-[240px] sm:w-[180px] lg:h-[300px] lg:w-[clamp(110px,10vw,155px)]">
                <img :src="slide.image" alt="" loading="lazy" class="absolute inset-0 h-full w-full object-cover transition duration-500 group-hover:scale-105"><span class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/5 to-black/10"></span><span class="absolute left-4 top-4 text-[.58rem] font-bold uppercase tracking-[.18em] text-white/80" x-text="slide.category"></span><span class="absolute inset-x-4 bottom-4"><span class="mb-2 block h-px w-7 bg-[#ff8a00]"></span><span class="block font-editorial text-lg leading-tight text-white sm:text-xl" x-text="slide.card"></span><span class="mt-3 block text-[.62rem] font-semibold uppercase tracking-[.15em] text-white/60" x-text="String(index + 1).padStart(2, '0') + ' / ' + String(slides.length).padStart(2, '0')"></span></span>
            </button></template>
        </div>
        <div class="mt-7 flex items-center gap-4 lg:col-span-2 lg:mt-0 lg:max-w-[46%]">
            <button type="button" @click="previous()" aria-label="Previous highlight" class="home-slider-control rounded-full text-[.58rem] font-bold uppercase tracking-wide">Prev</button><button type="button" @click="next()" aria-label="Next highlight" class="home-slider-control rounded-full text-[.58rem] font-bold uppercase tracking-wide">Next</button>
            <div class="ml-2 h-px flex-1 bg-white/30"><div class="h-full bg-[#ff8a00] transition-all duration-700 ease-in-out" x-bind:style="'width:' + (((active + 1) / slides.length) * 100) + '%' "></div></div>
            <span class="ml-1 font-editorial text-2xl text-white" x-text="String(active + 1).padStart(2,'0')"></span><span class="text-xs text-white/55" x-text="'/ ' + String(slides.length).padStart(2,'0')"></span>
        </div>
    </div>
</section>

<section id="about" class="homepage-map-section bg-[#f5f5f5] py-16 sm:py-20 lg:py-24">
    <div class="container-shell grid items-center gap-12 lg:grid-cols-2 lg:gap-16">
        <div class="group relative mx-auto w-full max-w-[570px]">
            <div class="mr-[18%] h-[240px] overflow-hidden rounded-xl bg-[#f5f5f5] sm:h-[280px]"><img src="/images/renel/homepage-about-community.jpg" alt="Children and community members gathered at a school in Ghana" loading="lazy" class="h-full w-full object-cover grayscale transition duration-700 group-hover:grayscale-0"></div>
            <div class="-mt-10 ml-[16%] h-[240px] overflow-hidden rounded-xl border-[8px] border-[#f5f5f5] bg-[#f5f5f5] sm:h-[280px]"><img src="/images/renel/homepage-about-school-community.jpeg" alt="Students and facilitators gathered in a school hall" loading="lazy" class="h-full w-full object-cover grayscale transition duration-700 group-hover:grayscale-0"></div>
            <div class="absolute left-[8%] top-[45%] grid h-24 w-24 place-items-center rounded-full border-[5px] border-[#f5f5f5] bg-[#ff8a00] text-center text-[#333333] shadow-xl sm:left-[10%] sm:h-28 sm:w-28"><span><span class="block text-[.55rem] font-bold uppercase tracking-[.17em]">Since</span><span class="mt-0.5 block font-editorial text-2xl font-bold sm:text-3xl">2013</span></span></div>
            <span class="absolute bottom-5 right-2 hidden items-center gap-2 rounded-full bg-white/90 px-4 py-2 text-[.62rem] font-bold uppercase tracking-[.14em] text-forest shadow sm:inline-flex"><i data-lucide="hand-heart" class="h-4 w-4 text-brand-orange-dark"></i> Humanity starts with you</span>
        </div>
        <div class="max-w-xl">
            <p class="eyebrow">About Renel Ghana Foundation</p>
            <h2 class="mt-4 text-4xl leading-[1.08] tracking-[-.025em] text-forest sm:text-5xl">Empowering people to realize their full potential.</h2>
            <p class="mt-6 text-base leading-7 text-charcoal/70">Renel Ghana Foundation is a non-governmental organization working to promote and protect the rights of women, youths, children and persons with disabilities. Founded in 2013 and legally registered in Ghana, Renel works with a team of twelve staff and 230 volunteers.</p>
            <p class="mt-4 text-sm leading-7 text-charcoal/65">Its work advances social change through education and social intervention. The approach is gender-transformative, rights-based and built through partnerships at every level.</p>
            <div class="mt-8 grid gap-5 sm:grid-cols-2">
                <div class="border-t-2 border-gold pt-4"><p class="text-xs font-bold uppercase tracking-[.16em] text-brand-orange-dark">Our mission</p><p class="mt-2 text-sm leading-6 text-charcoal/70">To advance integrated, multi-faceted approaches to empowering women, youth and children to significantly and permanently enhance their lives.</p></div>
                <div class="border-t-2 border-forest/20 pt-4"><p class="text-xs font-bold uppercase tracking-[.16em] text-brand-orange-dark">Our vision</p><p class="mt-2 text-sm leading-6 text-charcoal/70">A world where women, children and youth have the chance to realize their full potential.</p></div>
            </div>
            <a href="{{ route('about') }}" class="mt-8 inline-flex items-center gap-3 rounded-full bg-[#ff8a00] px-6 py-3.5 text-sm font-bold text-[#000000] transition hover:bg-[#333333] hover:text-white">Discover our story </a>
        </div>
    </div>
</section>

<section id="values" class="homepage-map-section border-y border-forest/10 bg-[#f5f5f5] py-8 sm:py-10">
    <div class="container-shell">
        <div class="mb-6 flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
            <div><p class="eyebrow">Our values</p><h2 class="mt-2 text-2xl leading-tight text-forest sm:text-3xl">What guides our work.</h2></div>
            <p class="max-w-md text-sm leading-6 text-charcoal/60">The principles behind the way we serve and work with communities.</p>
        </div>
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        @foreach([
            ['Integrity', 'We are committed to doing what is right, honest, and fair.', 'shield-check'],
            ['Respect', 'We treat all stakeholders with dignity and consideration.', 'heart'],
            ['Community involvement', 'We are responsible, active citizens of the places we call home.', 'users'],
            ['Learning', 'We continually acquire knowledge to improve performance and enable growth.', 'book-open'],
        ] as [$value, $description, $icon])
            <article class="group flex min-h-[190px] flex-col rounded-2xl border border-forest/10 bg-forest p-5 text-white shadow-[0_18px_40px_-32px_rgba(51,51,51,.55)] transition duration-300 hover:-translate-y-1 hover:bg-forest-deep sm:p-6">
                <span class="grid h-10 w-10 place-items-center rounded-full bg-emerald/35 text-[#ff8a00]"><i data-lucide="{{ $icon }}" class="h-4 w-4"></i></span>
                <h3 class="mt-4 text-lg font-bold leading-tight">{{ $value }}</h3>
                <p class="mt-2 text-xs leading-5 text-white/65">{{ $description }}</p>
                <a href="{{ route('about') }}" class="mt-auto inline-flex items-center gap-2 pt-4 text-[.65rem] font-bold uppercase tracking-[.14em] text-[#ff8a00] transition group-hover:text-white" aria-label="Learn more about {{ $value }}">Learn more </a>
            </article>
        @endforeach
        </div>
    </div>
</section>

@php($focusImages = [
    '/images/renel/015.webp',
    '/images/renel/010.webp',
    '/images/renel/077.webp',
])
<section id="homepage-work" class="home-work-section relative isolate overflow-hidden bg-[#815b14] py-16 text-white sm:py-20 lg:py-24">
    <div class="container-shell relative z-10">
        <div class="flex flex-col justify-between gap-6 sm:flex-row sm:items-end"><div><p class="eyebrow !text-brand-orange-light">Our work</p><h2 class="mt-3 max-w-2xl text-4xl leading-tight text-white sm:text-5xl">Stronger communities begin with opportunity.</h2><p class="mt-4 max-w-xl text-sm leading-6 text-white/75">Explore the areas where Renel works to advance rights, inclusion and opportunity.</p></div><a href="{{ route('focus-areas.index') }}" class="inline-flex min-h-11 shrink-0 items-center gap-2 self-start rounded-full bg-[#f5f5f5] px-5 py-3 text-xs font-bold text-forest transition hover:bg-[#f5f5f5] sm:self-auto">View all focus areas </a></div>
        <div class="mt-8 grid gap-4 md:grid-cols-2 lg:grid-cols-3">
            @forelse($focusAreas->take(3) as $index => $area)
                @php($highlight = $index === 1)
                <article class="group flex min-h-[400px] flex-col rounded-[1.25rem] border border-white/10 p-2 shadow-[0_22px_50px_-35px_rgba(0,0,0,.7)] {{ $highlight ? 'bg-[#ff8a00] text-[#333333] ring-2 ring-[#ff8a00]' : 'bg-[#333333] text-white' }}">
                    <a href="{{ route('focus-areas.show', $area) }}" class="flex h-full flex-1 flex-col">
                        <div class="h-[225px] overflow-hidden rounded-[1rem] bg-[#333333] sm:h-[240px]"><img src="{{ $area->image_url ?: $focusImages[$index] }}" alt="{{ $area->title }}" loading="lazy" class="h-full w-full object-cover grayscale transition duration-700 group-hover:scale-105 group-hover:grayscale-0"></div>
                        <div class="flex flex-1 flex-col px-3.5 pb-3.5 pt-4 sm:px-4">
                            <p class="text-[.62rem] font-bold uppercase tracking-[.17em] {{ $highlight ? 'text-forest/65' : 'text-[#ff8a00]' }}">Priority area</p>
                            <h3 class="mt-2 min-h-[2.5em] text-xl leading-snug sm:text-[1.35rem]">{{ $area->title }}</h3>
                            <p class="mt-2 line-clamp-3 min-h-[3.75em] text-xs leading-5 {{ $highlight ? 'text-forest/75' : 'text-white/65' }}">{{ $area->introduction ?: 'Learn how this area supports rights, inclusion and opportunity.' }}</p>
                            <span class="mt-auto inline-flex items-center gap-2 pt-4 text-xs font-bold uppercase tracking-[.1em]">Explore this area </span>
                        </div>
                    </a>
                </article>
            @empty
                <div class="rounded-2xl border border-white/15 bg-white/5 p-8 text-sm leading-6 text-white/70 md:col-span-2 xl:col-span-3">Focus area information is being prepared.</div>
            @endforelse
        </div>
    </div>
</section>

<section id="homepage-causes" class="homepage-map-section bg-[#f5f5f5] py-16 sm:py-20 lg:py-24">
    <div class="container-shell">
        <div class="flex flex-col justify-between gap-5 sm:flex-row sm:items-end"><div><p class="eyebrow">Active causes</p><h2 class="mt-3 max-w-2xl text-4xl leading-tight text-forest sm:text-5xl">People and causes you can stand with.</h2></div><a href="{{ route('donations.page') }}" class="inline-flex min-h-11 items-center justify-center self-start rounded-full border border-forest/15 px-5 py-3 text-sm font-bold text-forest transition hover:border-[#ff8a00] hover:bg-white sm:self-auto">View all causes</a></div>
        <div class="mt-8 grid gap-4 md:grid-cols-2 lg:grid-cols-3">
            @foreach($causes->take(3) as $cause)
                <article class="group flex min-h-[380px] flex-col overflow-hidden rounded-[1.25rem] border border-forest/10 bg-white shadow-[0_20px_50px_-42px_rgba(51,51,51,.5)] transition duration-300 hover:-translate-y-1">
                    <div class="h-[220px] overflow-hidden bg-[#333333]">@if($cause['image'])<img src="{{ $cause['image'] }}" alt="{{ $cause['title'] }}" loading="lazy" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">@else<div class="grid h-full place-items-center text-[#ff8a00]"><i data-lucide="hand-heart" class="h-9 w-9"></i></div>@endif</div>
                    <div class="flex flex-1 flex-col p-5 sm:p-6"><p class="eyebrow">{{ $cause['category'] }}</p><h3 class="mt-2 min-h-[2.5em] font-editorial text-2xl leading-snug text-forest">{{ $cause['title'] }}</h3><p class="mt-2 flex-1 text-sm leading-6 text-charcoal/65">{{ $cause['excerpt'] }}</p><a href="{{ route('donate', ['purpose' => $cause['title']]) }}" class="mt-4 inline-flex min-h-11 items-center justify-center self-start rounded-full bg-[#ff8a00] px-5 py-3 text-xs font-bold uppercase tracking-[.1em] text-[#000000] transition hover:bg-[#333333] hover:text-white">Support this cause</a></div>
                </article>
            @endforeach
        </div>
    </div>
</section>

<section id="homepage-impact" class="bg-[#815b14] py-16 text-white sm:py-20 lg:py-24">
    <div class="container-shell grid gap-10 lg:grid-cols-[.8fr_1.2fr] lg:items-center">
        <div><p class="eyebrow !text-brand-orange-light">Our impact</p><h2 class="mt-3 max-w-lg text-4xl leading-tight sm:text-5xl">Progress deserves honest reporting.</h2><p class="mt-5 max-w-lg text-sm leading-7 text-white/75">Renel shares impact information when it has been confirmed by the foundation. This keeps every published figure accountable to the communities it represents.</p><a href="{{ route('impact') }}" class="mt-6 inline-flex items-center gap-2 text-sm font-bold text-brand-orange-light transition hover:text-white">How we measure impact </a></div>
        @if($statistics->isNotEmpty())
            <div class="grid gap-3 sm:grid-cols-2">@foreach($statistics->take(4) as $stat)<div class="min-h-[145px] rounded-xl border border-white/20 bg-white/[.08] p-5 sm:p-6"><p class="font-editorial text-4xl text-brand-orange-light">{{ $stat->value ?? '—' }}{{ $stat->suffix }}</p><p class="mt-3 text-sm leading-5 text-white/85">{{ $stat->label }}</p></div>@endforeach</div>
        @else
            <div class="rounded-2xl border border-white/15 bg-[#333333] p-7 sm:p-9"><span class="grid h-12 w-12 place-items-center rounded-full border border-[#ff8a00]/60 text-[#ff8a00]"><i data-lucide="shield-check" class="h-5 w-5"></i></span><p class="mt-5 font-editorial text-2xl leading-snug text-white sm:text-3xl">No unverified figures. Just a commitment to report what the foundation can stand behind.</p><p class="mt-4 text-sm leading-6 text-white/60">Verified impact measures will be published here when they are available.</p></div>
        @endif
    </div>
</section>

@php($partnerLogos = [
    ['name' => 'Ghana National Education Campaign Coalition', 'image' => '/images/renel/partners/gnecc.webp'],
    ['name' => 'Girls Not Brides', 'image' => '/images/renel/partners/girls-not-brides.webp'],
    ['name' => 'Ghana Education Service', 'image' => '/images/renel/partners/ghana-education-service.webp'],
    ['name' => 'Coalition for Food and Nutrition Security', 'image' => '/images/renel/partners/food-nutrition-security.webp'],
    ['name' => 'Ghana Anti-Corruption Coalition', 'image' => '/images/renel/partners/anti-corruption-coalition.webp'],
    ['name' => 'The World Bank', 'image' => '/images/renel/partners/world-bank.webp'],
    ['name' => 'Plan International', 'image' => '/images/renel/partners/plan-international.webp'],
    ['name' => 'iKasa Ghana', 'image' => '/images/renel/partners/ikasa-ghana.webp'],
    ['name' => 'Ministry of Gender, Children and Social Protection, Ghana', 'image' => '/images/renel/partners/gender-children-social-protection.webp'],
])
<section class="homepage-map-section bg-[#f5f5f5] py-12 sm:py-14" aria-labelledby="partner-carousel-title">
    <div class="container-shell">
        <p class="eyebrow">Our partners</p>
        <h2 id="partner-carousel-title" class="mt-3 max-w-2xl text-3xl leading-tight text-forest sm:text-4xl">Stronger communities take all of us.</h2>
    </div>
    <div class="partner-marquee mt-8" role="region" aria-label="Renel Ghana Foundation partner organizations" tabindex="0">
        <div class="partner-marquee__track">
            <div class="partner-marquee__group" role="list">
                @foreach($partnerLogos as $logo)
                    <div class="partner-logo-card" role="listitem"><img src="{{ $logo['image'] }}" alt="{{ $logo['name'] }}" width="512" height="512" loading="eager" decoding="async"></div>
                @endforeach
            </div>
            <div class="partner-marquee__group partner-marquee__group--duplicate" aria-hidden="true">
                @foreach($partnerLogos as $logo)
                    <div class="partner-logo-card"><img src="{{ $logo['image'] }}" alt="" width="512" height="512" loading="eager" decoding="async"></div>
                @endforeach
            </div>
        </div>
    </div>
</section>

@if($testimonials->isNotEmpty())
    <section class="homepage-map-section bg-[#f5f5f5] py-16 sm:py-20 lg:py-24"><div class="container-shell"><div class="max-w-2xl"><p class="eyebrow">Voices and experiences</p><h2 class="mt-3 text-4xl leading-tight text-forest sm:text-5xl">Perspectives that keep our work grounded.</h2></div><div class="mt-9 grid gap-5 md:grid-cols-2">@foreach($testimonials as $testimonial)<blockquote class="flex min-h-[290px] flex-col rounded-2xl border border-forest/10 bg-white p-7 shadow-[0_20px_50px_-45px_rgba(51,51,51,.55)] sm:p-9"><span class="grid h-11 w-11 place-items-center rounded-full bg-[#fff1e2] text-forest"><i data-lucide="quote" class="h-5 w-5"></i></span><p class="mt-5 flex-1 font-editorial text-xl leading-relaxed text-forest sm:text-2xl">“{{ $testimonial->quote }}”</p><footer class="mt-6 border-t border-forest/10 pt-4 text-sm font-bold text-forest">{{ $testimonial->person_name }}<span class="ml-2 font-normal text-charcoal/55">{{ $testimonial->attribution }}</span></footer></blockquote>@endforeach</div></div></section>
@endif

<section class="relative overflow-hidden bg-[#ff8a00] py-14 sm:py-16 lg:py-20"><div class="absolute inset-0 opacity-[.12]" style="background-image:repeating-linear-gradient(135deg,transparent,transparent 8px,#333333 8px,#333333 9px)"></div><div class="container-shell relative flex flex-col justify-between gap-8 lg:flex-row lg:items-center"><div><p class="text-xs font-bold uppercase tracking-[.19em] text-forest/70">Stand with equal rights</p><h2 class="mt-3 max-w-3xl text-4xl leading-tight text-forest sm:text-5xl">Humanity starts with you.</h2><p class="mt-4 max-w-xl text-sm leading-6 text-forest/75">Your support helps Renel Ghana Foundation work alongside women, children and young people toward dignity and opportunity.</p></div><div class="flex shrink-0 flex-wrap gap-3"><a href="{{ route('donate') }}" data-analytics-event="donate_click" class="inline-flex items-center gap-2 rounded-full bg-forest px-6 py-3.5 text-sm font-bold text-white transition hover:bg-[#000000]">Donate now </a><a href="{{ route('involved') }}" class="inline-flex items-center gap-2 rounded-full border border-forest/30 px-6 py-3.5 text-sm font-bold text-forest transition hover:bg-forest/10">Get involved </a></div></div></section>

<section id="homepage-stories" class="homepage-map-section bg-[#f5f5f5] py-16 sm:py-20 lg:py-24"><div class="container-shell"><div class="flex flex-col justify-between gap-5 sm:flex-row sm:items-end"><div><p class="eyebrow">News and stories</p><h2 class="mt-3 max-w-2xl text-4xl leading-tight text-forest sm:text-5xl">Updates from the work and the people behind it.</h2></div><a href="{{ route('news.index') }}" class="inline-flex min-h-11 items-center gap-2 self-start rounded-full border border-forest/15 px-5 py-3 text-sm font-bold text-forest transition hover:border-emerald hover:bg-white sm:self-auto">View all stories </a></div>
    @if($stories->isNotEmpty())<div class="mt-9 grid gap-4 md:grid-cols-2 xl:grid-cols-3">@foreach($stories as $story)<article class="group flex min-h-[390px] flex-col overflow-hidden rounded-[1.25rem] border border-forest/10 bg-white shadow-[0_20px_55px_-45px_rgba(51,51,51,.5)] transition duration-300 hover:-translate-y-1">@if($story->featured_image_url)<a href="{{ route('news.show', $story) }}" class="block h-[210px] overflow-hidden bg-[#333333]"><img src="{{ $story->featured_image_url }}" alt="{{ $story->image_alt ?: $story->title }}" loading="lazy" class="h-full w-full object-cover transition duration-500 group-hover:scale-105"></a>@endif<div class="flex flex-1 flex-col p-5 sm:p-6"><p class="text-[.62rem] font-bold uppercase tracking-[.15em] text-brand-orange-dark">{{ $story->category?->name ?: 'News' }} <span class="mx-1 text-gold">·</span> {{ $story->published_at->format('M j, Y') }}</p><h3 class="mt-3 text-2xl leading-snug text-forest"><a href="{{ route('news.show', $story) }}" class="transition group-hover:text-brand-orange-dark">{{ $story->title }}</a></h3><p class="mt-3 flex-1 line-clamp-3 text-sm leading-6 text-charcoal/65">{{ $story->excerpt }}</p><a href="{{ route('news.show', $story) }}" class="mt-5 inline-flex min-h-10 items-center self-start rounded-full border border-forest/15 px-4 py-2.5 text-xs font-bold uppercase tracking-[.1em] text-forest transition hover:border-[#ff8a00] hover:bg-[#ff8a00]">Read story</a></div></article>@endforeach</div>@else<div class="mt-9 rounded-2xl border border-forest/10 bg-white p-7 text-sm leading-6 text-charcoal/60">News and stories will be shared here as updates are approved.</div>@endif
</div></section>
@endsection
