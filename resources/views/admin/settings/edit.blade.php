@extends('layouts.admin')
@section('title', 'Website settings')
@section('page_title', 'Website settings')
@section('content')
<div><p class="eyebrow">Configuration</p><h1 class="mt-2 text-3xl text-forest">Website settings</h1><p class="mt-2 text-sm text-charcoal/55">Public organization details and integration controls. Secret keys are kept in the server environment, never in this dashboard.</p></div>
<form action="{{ route('admin.settings.update') }}" method="post" class="mt-7 max-w-4xl border border-forest/10 bg-white p-5 sm:p-8">@csrf @method('put')
    <h2 class="text-xl text-forest">Organization details</h2>
    <div class="mt-5 grid gap-5 sm:grid-cols-2">
        <div><label for="organization_name" class="form-label">Organization name *</label><input id="organization_name" name="organization_name" required value="{{ old('organization_name',$settings->get('organization_name',config('foundation.name'))) }}" class="form-input"></div>
        <div><label for="contact_email" class="form-label">Public email</label><input id="contact_email" type="email" name="contact_email" value="{{ old('contact_email',$settings->get('contact_email',config('foundation.notification_email'))) }}" class="form-input"></div>
        <div><label for="contact_phone" class="form-label">Public telephone</label><input id="contact_phone" name="contact_phone" value="{{ old('contact_phone',$settings->get('contact_phone',config('foundation.phone'))) }}" class="form-input"></div>
        <div><label for="office_address" class="form-label">Office address</label><input id="office_address" name="office_address" value="{{ old('office_address',$settings->get('office_address')) }}" class="form-input"></div>
        <div><label for="logo_url" class="form-label">Logo image URL</label><input id="logo_url" type="url" name="logo_url" value="{{ old('logo_url',$settings->get('logo_url')) }}" placeholder="https://example.org/logo.svg" class="form-input"></div>
        <div><label for="favicon_url" class="form-label">Favicon URL</label><input id="favicon_url" type="url" name="favicon_url" value="{{ old('favicon_url',$settings->get('favicon_url')) }}" placeholder="https://example.org/favicon.svg" class="form-input"></div>
        <div class="sm:col-span-2"><label for="map_embed_url" class="form-label">Google Maps embed URL</label><input id="map_embed_url" type="url" name="map_embed_url" value="{{ old('map_embed_url',$settings->get('map_embed_url')) }}" placeholder="https://www.google.com/maps/embed?..." class="form-input"><p class="mt-1 text-xs text-charcoal/45">Use the embed URL from Google Maps; do not paste an unrestricted script.</p></div>
    </div>
    <h2 class="mt-9 border-t border-forest/10 pt-7 text-xl text-forest">Social accounts</h2>
    <div class="mt-5 grid gap-5 sm:grid-cols-2">
        @foreach(['social_facebook'=>'Facebook URL','social_instagram'=>'Instagram URL','social_linkedin'=>'LinkedIn URL'] as $key=>$label)
            <div><label for="{{ $key }}" class="form-label">{{ $label }}</label><input id="{{ $key }}" type="url" name="{{ $key }}" value="{{ old($key,$settings->get($key)) }}" class="form-input"></div>
        @endforeach
        <div class="sm:col-span-2"><label for="facebook_latest_post_url" class="form-label">Latest Facebook post URL</label><input id="facebook_latest_post_url" type="url" name="facebook_latest_post_url" value="{{ old('facebook_latest_post_url',$settings->get('facebook_latest_post_url',config('renel.facebook_latest_post_url'))) }}" placeholder="https://www.facebook.com/your-page/posts/..." class="form-input"><p class="mt-1 text-xs text-charcoal/45">Paste the public post URL to feature in the footer card.</p></div>
    </div>
    <h2 class="mt-9 border-t border-forest/10 pt-7 text-xl text-forest">Search and analytics</h2>
    <div class="mt-5 grid gap-5 sm:grid-cols-2">
        <div><label for="ga4_measurement_id" class="form-label">Google Analytics 4 Measurement ID</label><input id="ga4_measurement_id" name="ga4_measurement_id" value="{{ old('ga4_measurement_id',$settings->get('ga4_measurement_id',config('foundation.ga4_id'))) }}" placeholder="G-XXXXXXXXXX" class="form-input"><p class="mt-1 text-xs text-charcoal/45">Analytics scripts load only after a visitor accepts the cookie prompt.</p></div>
        <div><label for="google_site_verification" class="form-label">Google Search Console verification token</label><input id="google_site_verification" name="google_site_verification" value="{{ old('google_site_verification',$settings->get('google_site_verification')) }}" class="form-input"><p class="mt-1 text-xs text-charcoal/45">Paste the verification token from Search Console. The meta tag is added to public pages.</p></div>
    </div>
    <h2 class="mt-9 border-t border-forest/10 pt-7 text-xl text-forest">Donations</h2>
    <div class="mt-5 grid gap-5 sm:grid-cols-2">
        <div><label for="payment_gateway" class="form-label">Default payment provider</label><select id="payment_gateway" name="payment_gateway" class="form-input"><option value="paystack" @selected(old('payment_gateway',$settings->get('payment_gateway','paystack'))==='paystack')>Paystack</option><option value="flutterwave" @selected(old('payment_gateway',$settings->get('payment_gateway','paystack'))==='flutterwave')>Flutterwave</option></select></div>
        <div class="border border-forest/10 bg-ivory p-4 text-xs leading-6"><p class="font-bold text-forest">Provider credentials</p><p class="mt-1">Paystack: <strong class="{{ $paystackConfigured ? 'text-forest' : 'text-brand-orange-dark' }}">{{ $paystackConfigured ? 'Configured' : 'Not configured' }}</strong></p><p>Flutterwave: <strong class="{{ $flutterwaveConfigured ? 'text-forest' : 'text-brand-orange-dark' }}">{{ $flutterwaveConfigured ? 'Configured' : 'Not configured' }}</strong></p><p class="mt-2 text-charcoal/55">Set API secret and webhook keys in `.env`. Credentials are never saved in the database.</p></div>
    </div>
    <div class="mt-8 border-t border-forest/10 pt-6"><button class="inline-flex items-center gap-2 bg-forest px-6 py-3 text-sm font-bold text-white"><i data-lucide="save" class="h-4 w-4"></i>Save settings</button></div>
</form>
@endsection
