<!doctype html>
<html lang="en" data-ga-id="{{ $siteSettings->get('ga4_measurement_id') ?: config('foundation.ga4_id') }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#333333">
    @php
        $metaTitle = $seoMetadata?->title ?: trim($__env->yieldContent('title', 'Renel Ghana Foundation — Dignity. Opportunity. Inclusion.'));
        $metaDescription = $seoMetadata?->description ?: trim($__env->yieldContent('description', 'Renel Ghana Foundation promotes and protects the rights of women, children, young people and persons with disabilities in Ghana.'));
        $metaImage = $seoMetadata?->og_image ?: trim($__env->yieldContent('og_image', asset('images/renel/homepage-renel-branding.jpg')));
        $metaImage = asset($metaImage);
        $metaCanonical = $seoMetadata?->canonical_url ?: url()->current();
    @endphp
    <title>{{ $metaTitle }}</title>
    <meta name="description" content="{{ $metaDescription }}">
    @if($seoMetadata?->focus_keywords)<meta name="keywords" content="{{ $seoMetadata->focus_keywords }}">@endif
    <meta name="robots" content="{{ $seoMetadata?->no_index ? 'noindex,follow' : 'index,follow' }}">
    @if($siteSettings->get('google_site_verification'))<meta name="google-site-verification" content="{{ $siteSettings->get('google_site_verification') }}">@endif
    <link rel="canonical" href="{{ $metaCanonical }}">
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:title" content="{{ $metaTitle }}">
    <meta property="og:description" content="{{ $metaDescription }}">
    <meta property="og:url" content="{{ $metaCanonical }}">
    <meta property="og:image" content="{{ $metaImage }}">
    <meta name="twitter:image" content="{{ $metaImage }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $metaTitle }}">
    <meta name="twitter:description" content="{{ $metaDescription }}">
    @if(session('track_event'))<meta name="foundation-event" content="{{ session('track_event') }}">@endif
    <link rel="icon" href="{{ $siteSettings->get('favicon_url') ?: asset('favicon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @if(config('foundation.recaptcha.site_key'))
        <script src="https://www.google.com/recaptcha/api.js?render={{ urlencode(config('foundation.recaptcha.site_key')) }}" async defer></script>
    @endif
    @php
        $jsonFlags = JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES;
        $organizationSchema = json_encode([
            chr(64).'context' => 'https://schema.org', chr(64).'type' => 'NGO',
            'name' => $siteSettings->get('organization_name', config('foundation.name')),
            'url' => config('app.url'),
            'description' => 'Renel Ghana Foundation promotes and protects the rights of women, youths, children, and persons with disabilities.',
            'areaServed' => [chr(64).'type' => 'Country', 'name' => 'Ghana'],
            'email' => $siteSettings->get('contact_email', config('foundation.notification_email')),
        ], $jsonFlags);
        $breadcrumbSchema = json_encode([
            chr(64).'context' => 'https://schema.org', chr(64).'type' => 'BreadcrumbList',
            'itemListElement' => [
                [chr(64).'type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => route('home')],
                [chr(64).'type' => 'ListItem', 'position' => 2, 'name' => strip_tags($metaTitle), 'item' => $metaCanonical],
            ],
        ], $jsonFlags);
    @endphp
    <script type="application/ld+json">{!! $organizationSchema !!}</script>
    @if(!request()->routeIs('home'))
        <script type="application/ld+json">{!! $breadcrumbSchema !!}</script>
    @endif
    @stack('schema')
</head>
<body class="min-h-screen font-sans antialiased" x-data style="--page-banner-image: url('{{ asset('images/renel/african-children-arms-crossed.jpg') }}')">
    <a href="#main" class="skip-link">Skip to content</a>
    <header class="home-site-header site-header-solid sticky top-0 z-30 w-full border-b border-forest/10 bg-white text-[#333333]" x-data="{ open: false, scrolled: window.scrollY > 24 }" x-on:scroll.window="scrolled = window.scrollY > 24" x-bind:class="{ 'is-scrolled': scrolled }">
        <div class="container-shell flex min-h-[82px] items-center justify-between gap-6">
            <a href="{{ route('home') }}" class="flex min-w-0 shrink-0 items-center rounded-lg p-1" aria-label="Renel Ghana Foundation home">
                <img src="{{ asset('images/renel-foundation-logo.png') }}" alt="Renel Ghana Foundation" class="h-[76px] w-[136px] max-w-[42vw] object-contain sm:h-[82px] sm:w-[146px]">
            </a>
            <nav class="hidden items-center gap-6 lg:flex" aria-label="Main navigation">
                @foreach($siteMenus['primary'] as $item)
                    @if(!empty($item['children']))
                        <div class="group relative flex h-full items-center">
                            <a class="nav-link inline-flex min-h-[82px] items-center" href="{{ $item['url'] }}" aria-haspopup="true">{{ $item['label'] }}</a>
                            <div class="invisible absolute left-0 top-[calc(100%-8px)] z-50 w-72 translate-y-2 rounded-2xl border border-white/10 bg-[#333333]/95 p-2 opacity-0 shadow-[0_20px_55px_-25px_rgba(0,0,0,.8)] backdrop-blur-xl transition duration-200 group-hover:visible group-hover:translate-y-0 group-hover:opacity-100 group-focus-within:visible group-focus-within:translate-y-0 group-focus-within:opacity-100">
                                @foreach($item['children'] as $child)
                                    <a href="{{ $child['url'] }}" class="block rounded-xl px-4 py-3 text-xs font-semibold leading-5 text-white/75 transition hover:bg-white/10 hover:text-[#ff8a00]">{{ $child['label'] }}</a>
                                @endforeach
                            </div>
                        </div>
                    @else
                        <a class="nav-link" href="{{ $item['url'] }}">{{ $item['label'] }}</a>
                    @endif
                @endforeach
            </nav>
            <div class="hidden items-center gap-3 lg:flex">
                <a href="{{ route('contact') }}" class="px-2 py-3 text-sm font-semibold transition hover:text-brand-orange-dark">Contact</a>
                <a href="{{ route('donate') }}" data-analytics-event="donate_click" class="inline-flex items-center gap-2 rounded-full bg-[#ff8a00] px-5 py-3 text-sm font-bold text-[#000000] transition duration-300 hover:bg-[#333333] hover:text-white">Donate </a>
            </div>
            <button @click="open = !open" class="grid h-11 w-11 place-items-center border border-current/25 text-current lg:hidden" :aria-expanded="open.toString()" aria-controls="mobile-nav" aria-label="Toggle navigation">
                <i x-show="!open" data-lucide="menu" class="h-5 w-5"></i><i x-show="open" data-lucide="x" class="h-5 w-5"></i>
            </button>
        </div>
        <nav id="mobile-nav" x-cloak x-show="open" x-transition class="home-mobile-nav absolute inset-x-0 top-full border-t border-forest/10 bg-white px-6 pb-6 pt-3 shadow-xl lg:hidden" aria-label="Mobile navigation">
            <div class="container-shell grid gap-1">
                @foreach($siteMenus['primary'] as $item)
                    <a class="mobile-link" href="{{ $item['url'] }}">{{ $item['label'] }}</a>
                    @foreach($item['children'] ?? [] as $child)<a class="mobile-sublink" href="{{ $child['url'] }}">{{ $child['label'] }}</a>@endforeach
                @endforeach
                <a class="mobile-link" href="{{ route('contact') }}">Contact</a>
                <a href="{{ route('donate') }}" data-analytics-event="donate_click" class="mt-3 inline-flex items-center justify-center gap-2 rounded-full bg-[#ff8a00] px-5 py-3 font-bold text-[#000000] transition duration-300 hover:bg-[#333333] hover:text-white">Donate now </a>
            </div>
        </nav>
    </header>
    @include('partials.flash')
    <main id="main">@yield('content')</main>
    @include('partials.footer')
    <div x-data="{ open: !localStorage.getItem('renel-analytics-consent') }" x-show="open" x-cloak class="fixed inset-x-4 bottom-4 z-50 mx-auto max-w-3xl border border-forest/15 bg-white p-5 shadow-[0_20px_70px_-25px_rgba(51,51,51,.5)] sm:flex sm:items-center sm:justify-between sm:gap-6" role="region" aria-label="Cookie preferences">
        <div><p class="font-semibold text-forest">Your privacy matters</p><p class="mt-1 max-w-xl text-sm leading-6 text-charcoal/70">We use optional analytics to understand how visitors use this site. Analytics stays off unless you choose to allow it.</p></div>
        <div class="mt-4 flex shrink-0 gap-2 sm:mt-0"><button @click="window.foundationConsent.reject(); open = false" class="border border-forest/20 px-4 py-2.5 text-sm font-semibold text-forest hover:bg-ivory">Decline</button><button @click="window.foundationConsent.accept()" class="bg-forest px-4 py-2.5 text-sm font-semibold text-white hover:bg-emerald hover:text-black">Allow analytics</button></div>
    </div>
</body>
</html>
