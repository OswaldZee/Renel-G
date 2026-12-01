<footer class="bg-forest-deep text-white">
    <div class="container-shell grid gap-12 py-16 md:grid-cols-[1.3fr_.8fr_.8fr_1.2fr] md:py-20">
        <div>
            <a href="{{ route('home') }}" class="inline-flex items-center rounded-xl p-2" aria-label="Renel Ghana Foundation home"><img src="{{ asset('images/renel-foundation-footer-logo.jpg') }}" alt="Renel Ghana Foundation" class="h-24 w-[171px] max-w-full object-contain"></a>
            <p class="mt-6 max-w-xs text-sm leading-7 text-white/65">We work for a Ghana where women, children, young people and persons with disabilities can live with dignity, exercise their rights and reach their full potential.</p>
            <div class="mt-6 flex gap-3">
                @foreach(['social_facebook' => 'Facebook', 'social_instagram' => 'Instagram', 'social_linkedin' => 'LinkedIn'] as $key => $label)
                    @if($siteSettings->get($key))<a href="{{ $siteSettings->get($key) }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $label }}" class="inline-flex items-center justify-center rounded-full border border-white/20 px-3 py-2 text-[.65rem] font-bold text-white/75 transition hover:border-gold hover:text-brand-orange-light">{{ $label }}</a>@endif
                @endforeach
            </div>
            <div class="mt-8">
                <p class="eyebrow !text-brand-orange-light">Newsletter</p>
                <p class="mt-2 max-w-xs text-sm leading-6 text-white/65">Occasional news about rights, inclusion and community opportunity.</p>
                <form action="{{ route('newsletter.subscribe') }}" method="post" class="mt-4" @if(config('foundation.recaptcha.site_key')) data-recaptcha="{{ config('foundation.recaptcha.site_key') }}" data-recaptcha-action="newsletter" @endif>@csrf<input type="text" name="website" tabindex="-1" autocomplete="off" class="hidden" aria-hidden="true"><label for="newsletter-email" class="sr-only">Email address</label><div class="flex border-b border-white/35"><input id="newsletter-email" name="email" type="email" required autocomplete="email" placeholder="Your email address" class="min-w-0 flex-1 bg-transparent py-3 text-sm text-white placeholder:text-white/45 focus:outline-none"><button type="submit" aria-label="Subscribe to newsletter" class="px-2 text-xs font-bold text-brand-orange-light transition hover:text-white">Subscribe</button></div><label class="mt-3 flex items-start gap-2 text-xs leading-5 text-white/55"><input type="checkbox" name="consent" value="1" required class="mt-1 accent-gold">I agree to receive occasional updates. I can unsubscribe at any time.</label></form>
            </div>
        </div>
        <div><p class="eyebrow !text-brand-orange-light">Explore</p><ul class="mt-5 space-y-3 text-sm text-white/70">@foreach($siteMenus['footer'] as $item)<li><a class="hover:text-white" href="{{ $item['url'] }}">{{ $item['label'] }}</a></li>@endforeach</ul></div>
        <div><p class="eyebrow !text-brand-orange-light">Take part</p><ul class="mt-5 space-y-3 text-sm text-white/70"><li><a class="hover:text-white" href="{{ route('involved') }}">Volunteer</a></li><li><a class="hover:text-white" href="{{ route('involved') }}#partnership">Become a partner</a></li><li><a class="hover:text-white" href="{{ route('donate') }}">Make a donation</a></li><li><a class="hover:text-white" href="{{ route('contact') }}">Contact us</a></li></ul></div>
        <div><p class="eyebrow !text-brand-orange-light">Contact</p><p class="mt-4 text-sm leading-6 text-white/65">{{ config('renel.contact.head_office') }}</p><div class="mt-3 space-y-2 text-sm text-white/75"><a class="block hover:text-[#ff8a00]" href="mailto:{{ config('renel.contact.emails.0') }}">{{ config('renel.contact.emails.0') }}</a><a class="block hover:text-[#ff8a00]" href="tel:{{ preg_replace('/\s+/', '', config('renel.contact.main_phone')) }}">{{ config('renel.contact.main_phone') }}</a></div>
        @php($facebookPostUrl = $siteSettings->get('facebook_latest_post_url') ?: config('renel.facebook_latest_post_url'))
        @if($facebookPostUrl)
                <div class="mt-5 w-full max-w-[340px]">
                    <p class="mb-3 text-xs font-bold uppercase tracking-[.14em] text-white/75">Latest from Facebook</p>
                    <iframe
                        title="Latest post from Renel Ghana Foundation on Facebook"
                        src="https://web.facebook.com/plugins/post.php?href={{ urlencode($facebookPostUrl) }}&amp;show_text=true&amp;width=340"
                        width="340"
                        height="320"
                        class="block w-full max-w-[340px] rounded-lg border-0 bg-white"
                        style="border:none"
                        allow="autoplay; clipboard-write; encrypted-media; picture-in-picture"
                        loading="eager"></iframe>
                    <a href="{{ $facebookPostUrl }}" target="_blank" rel="noopener noreferrer" class="mt-3 inline-flex text-xs font-semibold text-white/75 underline underline-offset-4 hover:text-[#ff8a00]">View post on Facebook</a>
                </div>
            @endif
        </div>
    </div>
    <div class="border-t border-white/10"><div class="container-shell flex flex-col gap-3 py-5 text-xs text-white/50 sm:flex-row sm:items-center sm:justify-between"><p>© {{ now()->year }} {{ $siteSettings->get('organization_name', config('foundation.name')) }}. All rights reserved.</p><div class="flex gap-5"><a href="{{ route('sitemap') }}" class="hover:text-white">Sitemap</a><a href="{{ route('login') }}" class="hover:text-white">Admin</a><a href="{{ route('contact') }}" class="hover:text-white">Privacy enquiries</a></div></div></div>
</footer>
