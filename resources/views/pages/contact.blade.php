@extends('layouts.app')
@section('title', 'Contact Renel Ghana Foundation')
@section('description', 'Contact Renel Ghana Foundation at its Accra or North-East office, or send a message through the contact form.')
@section('content')
<section class="bg-[#815b14] py-16 text-white sm:py-20 lg:py-24"><div class="container-shell grid gap-8 lg:grid-cols-[1fr_.75fr] lg:items-end"><div><p class="eyebrow !text-[#ff8a00]">Contact us</p><h1 class="mt-4 max-w-3xl text-5xl leading-[1.04] tracking-[-.035em] sm:text-6xl">Let’s start a conversation.</h1></div><p class="max-w-xl text-base leading-7 text-white/75">Questions, feedback, volunteer interest and partnership enquiries are welcome. Choose the office or contact channel that works for you.</p></div></section>
<section class="container-shell grid gap-10 py-14 sm:py-18 lg:grid-cols-[.85fr_1.15fr] lg:gap-14 lg:py-20">
    <div><p class="eyebrow">Reach Renel</p><h2 class="mt-3 text-3xl leading-tight text-forest">We are glad you are here.</h2>
        <div class="mt-7 grid gap-3">
            <article class="rounded-2xl border border-forest/10 bg-white p-5"><p class="text-xs font-bold uppercase tracking-[.14em] text-[#a65300]">Head office</p><p class="mt-2 text-sm leading-6 text-forest">{{ config('renel.contact.head_office') }}</p></article>
            <article class="rounded-2xl border border-forest/10 bg-white p-5"><p class="text-xs font-bold uppercase tracking-[.14em] text-[#a65300]">North-East office</p><p class="mt-2 text-sm leading-6 text-forest">{{ config('renel.contact.north_east_office') }}</p></article>
        </div>
        <div class="mt-6 rounded-2xl bg-[#333333] p-6 text-white"><p class="eyebrow !text-[#ff8a00]">Get in touch</p><div class="mt-4 space-y-4">
            @foreach(config('renel.contact.emails') as $email)<a href="mailto:{{ $email }}" class="flex items-center gap-3 text-sm font-semibold text-white/85 transition hover:text-[#ff8a00]"><i data-lucide="mail" class="h-4 w-4 text-[#ff8a00]"></i>{{ $email }}</a>@endforeach
            @foreach(config('renel.contact.phones') as $phone)<a href="tel:{{ preg_replace('/\s+/', '', $phone) }}" class="flex items-center gap-3 text-sm font-semibold text-white/85 transition hover:text-[#ff8a00]"><i data-lucide="phone" class="h-4 w-4 text-[#ff8a00]"></i>{{ $phone }}</a>@endforeach
            <a href="tel:{{ preg_replace('/\s+/', '', config('renel.contact.main_phone')) }}" class="flex items-center gap-3 text-sm font-semibold text-white/85 transition hover:text-[#ff8a00]"><i data-lucide="phone-call" class="h-4 w-4 text-[#ff8a00]"></i>{{ config('renel.contact.main_phone') }}</a>
        </div><a href="https://www.google.com/maps/place/Renel+Ghana+Foundation/@5.6343054,-0.1547511,17z/data!3m1!4b1!4m6!3m5!1s0xfdf9b519a4f9821:0xf99138f0a1c5a406!8m2!3d5.6343054!4d-0.1521762!16s%2Fg%2F11df0klj67?entry=ttu&amp;g_ep=EgoyMDI2MTEyMy4wIKXMDSoASAFQAw%3D%3D" target="_blank" rel="noopener noreferrer" class="mt-6 inline-flex min-h-11 items-center justify-center rounded-full border border-white/25 px-5 py-3 text-xs font-semibold text-white transition hover:border-[#ff8a00] hover:bg-[#ff8a00] hover:text-[#333333]">View the Accra office map</a></div>
    </div>
    <form action="{{ route('contact.submit') }}" method="post" class="grid gap-4 rounded-[1.5rem] border border-forest/10 bg-white p-6 shadow-[0_20px_55px_-45px_rgba(51,51,51,.55)] sm:grid-cols-2 sm:p-8" @if(config('foundation.recaptcha.site_key')) data-recaptcha="{{ config('foundation.recaptcha.site_key') }}" data-recaptcha-action="contact" @endif>
        @csrf<input type="text" name="website" tabindex="-1" autocomplete="off" class="hidden" aria-hidden="true">
        <div class="sm:col-span-2"><p class="eyebrow">Connect with us</p><h2 class="mt-2 text-2xl text-forest">Send us a message.</h2><p class="mt-2 text-sm leading-6 text-charcoal/65">Whether you have questions, feedback or ideas, we’re here to listen.</p></div>
        <div><label for="contact-name" class="form-label">Your name *</label><input id="contact-name" name="name" required autocomplete="name" value="{{ old('name') }}" class="form-input rounded-xl"></div>
        <div><label for="contact-phone" class="form-label">Phone number</label><input id="contact-phone" name="phone" autocomplete="tel" value="{{ old('phone') }}" class="form-input rounded-xl"></div>
        <div class="sm:col-span-2"><label for="contact-email" class="form-label">Email address *</label><input id="contact-email" type="email" name="email" required autocomplete="email" value="{{ old('email') }}" class="form-input rounded-xl"></div>
        <div class="sm:col-span-2"><label for="contact-subject" class="form-label">Subject</label><input id="contact-subject" name="subject" value="{{ old('subject') }}" class="form-input rounded-xl"></div>
        <div class="sm:col-span-2"><label for="contact-message" class="form-label">Your message *</label><textarea id="contact-message" name="message" required minlength="10" rows="6" class="form-input rounded-xl">{{ old('message') }}</textarea></div>
        <div class="sm:col-span-2"><button class="inline-flex min-h-12 items-center justify-center rounded-full bg-[#ff8a00] px-6 py-3 text-sm font-bold text-[#000000] transition hover:bg-[#333333] hover:text-white">Send message</button><p class="mt-3 text-xs leading-5 text-charcoal/50">Your details will only be used to respond to this enquiry.</p></div>
    </form>
</section>
<section class="w-full" aria-label="Renel Ghana Foundation location map">
    <iframe
        title="Map showing Renel Ghana Foundation in Accra, Ghana"
        src="https://www.google.com/maps?q=5.6343054,-0.1521762&amp;z=17&amp;output=embed"
        class="block h-[360px] w-full border-0 sm:h-[440px] lg:h-[520px]"
        loading="lazy"
        referrerpolicy="no-referrer-when-downgrade"
        allowfullscreen></iframe>
</section>
@endsection
