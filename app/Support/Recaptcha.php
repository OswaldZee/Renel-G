<?php

namespace App\Support;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\ValidationException;

class Recaptcha
{
    public static function verify(Request $request, ?string $action = null): void
    {
        $secret = config('foundation.recaptcha.secret_key');
        if (! filled($secret)) return;

        $token = $request->input('g-recaptcha-response');
        if (! filled($token)) {
            throw ValidationException::withMessages(['captcha' => 'Please complete the security check and try again.']);
        }

        $response = Http::asForm()->timeout(10)->post('https://www.google.com/recaptcha/api/siteverify', [
            'secret' => $secret,
            'response' => $token,
            'remoteip' => $request->ip(),
        ]);

        if (! $response->successful()) {
            throw ValidationException::withMessages(['captcha' => 'The security check could not be completed. Please try again.']);
        }

        $data = $response->json();
        $minimumScore = (float) config('foundation.recaptcha.minimum_score', 0.5);
        $scorePassed = (bool) ($data['success'] ?? false)
            && (! isset($data['score']) || (float) $data['score'] >= $minimumScore);
        $actionPassed = ! $action || (string) ($data['action'] ?? '') === $action;

        if (! $scorePassed || ! $actionPassed) {
            throw ValidationException::withMessages(['captcha' => 'The security check was unsuccessful. Please try again.']);
        }
    }
}
