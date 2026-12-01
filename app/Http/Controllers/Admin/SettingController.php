<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Setting;
use App\Services\Payments\PaymentGatewayManager;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SettingController extends Controller
{
    private const PUBLIC_KEYS = ['organization_name', 'logo_url', 'favicon_url', 'contact_email', 'contact_phone', 'office_address', 'map_embed_url', 'ga4_measurement_id', 'google_site_verification', 'social_facebook', 'facebook_latest_post_url', 'social_instagram', 'social_linkedin', 'payment_gateway'];

    public function edit(PaymentGatewayManager $gateways)
    {
        return view('admin.settings.edit', [
            'settings' => Setting::pluck('value', 'key'),
            'paystackConfigured' => $gateways->configured('paystack'),
            'flutterwaveConfigured' => $gateways->configured('flutterwave'),
        ]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'organization_name' => ['required', 'string', 'max:190'], 'logo_url' => ['nullable', 'url', 'max:1000'], 'favicon_url' => ['nullable', 'url', 'max:1000'], 'contact_email' => ['nullable', 'email', 'max:190'],
            'contact_phone' => ['nullable', 'string', 'max:50'], 'office_address' => ['nullable', 'string', 'max:500'],
            'map_embed_url' => ['nullable', 'url', 'max:1000'], 'ga4_measurement_id' => ['nullable', 'regex:/^G-[A-Z0-9]+$/', 'max:30'],
            'social_facebook' => ['nullable', 'url', 'max:500'], 'social_instagram' => ['nullable', 'url', 'max:500'],
            'facebook_latest_post_url' => ['nullable', 'url', 'max:1000', 'regex:/^https:\/\/(?:(?:www|web)\.)?facebook\.com\/.+/i'],
            'social_linkedin' => ['nullable', 'url', 'max:500'], 'payment_gateway' => ['required', Rule::in(['paystack', 'flutterwave'])],
            'google_site_verification' => ['nullable', 'string', 'max:250'],
        ]);
        foreach ($data as $key => $value) Setting::updateOrCreate(['key' => $key], ['value' => $value, 'is_public' => in_array($key, self::PUBLIC_KEYS, true)]);
        AuditLog::create(['user_id' => auth()->id(), 'action' => 'settings.updated', 'subject_type' => Setting::class, 'ip_address' => $request->ip()]);
        return back()->with('success', 'Website settings saved. Payment credentials remain in the server environment file.');
    }
}
