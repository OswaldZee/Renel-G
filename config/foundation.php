<?php

return [
    'name' => env('FOUNDATION_NAME', 'Renel Ghana Foundation'),
    'notification_email' => env('FOUNDATION_NOTIFICATION_EMAIL'),
    'phone' => env('FOUNDATION_PHONE'),
    'address' => env('FOUNDATION_ADDRESS'),
    'ga4_id' => env('GA4_MEASUREMENT_ID'),
    'brevo' => [
        'api_key' => env('BREVO_API_KEY'),
        'newsletter_list_id' => env('BREVO_NEWSLETTER_LIST_ID'),
    ],
    'recaptcha' => [
        'site_key' => env('RECAPTCHA_SITE_KEY'),
        'secret_key' => env('RECAPTCHA_SECRET_KEY'),
        'minimum_score' => (float) env('RECAPTCHA_MINIMUM_SCORE', 0.5),
    ],
    'map_embed_url' => env('FOUNDATION_MAP_EMBED_URL'),
    'payment' => [
        'default' => env('PAYMENT_GATEWAY', 'paystack'),
        'paystack_secret' => env('PAYSTACK_SECRET_KEY'),
        'flutterwave_secret' => env('FLUTTERWAVE_SECRET_KEY'),
        'flutterwave_hash' => env('FLUTTERWAVE_SECRET_HASH'),
        'currency' => env('DONATION_CURRENCY', 'GHS'),
    ],
];
