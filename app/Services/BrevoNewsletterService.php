<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class BrevoNewsletterService
{
    public function subscribe(string $email): void
    {
        $apiKey = config('foundation.brevo.api_key');
        if (! filled($apiKey)) return;

        $payload = [
            'email' => strtolower($email),
            'updateEnabled' => true,
        ];
        if (filled(config('foundation.brevo.newsletter_list_id'))) {
            $payload['listIds'] = [(int) config('foundation.brevo.newsletter_list_id')];
        }

        try {
            Http::acceptJson()
                ->withToken($apiKey)
                ->timeout(15)
                ->post('https://api.brevo.com/v3/contacts', $payload)
                ->throw();
        } catch (\Throwable $exception) {
            Log::warning('Brevo newsletter subscription could not be synchronized.', [
                'email' => $email,
                'exception' => $exception->getMessage(),
            ]);
        }
    }

    public function unsubscribe(string $email): void
    {
        $apiKey = config('foundation.brevo.api_key');
        if (! filled($apiKey)) return;

        try {
            Http::acceptJson()
                ->withToken($apiKey)
                ->timeout(15)
                ->delete('https://api.brevo.com/v3/contacts/'.rawurlencode(strtolower($email)))
                ->throw();
        } catch (\Throwable $exception) {
            Log::warning('Brevo newsletter removal could not be synchronized.', [
                'email' => $email,
                'exception' => $exception->getMessage(),
            ]);
        }
    }
}
