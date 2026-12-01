<?php

namespace App\Services\Payments\Gateways;

use App\Models\Donation;
use App\Services\Payments\PaymentGateway;
use Illuminate\Support\Facades\Http;

class PaystackGateway implements PaymentGateway
{
    private function client() { return Http::acceptJson()->withToken(config('foundation.payment.paystack_secret'))->timeout(20); }

    public function initialize(Donation $donation): string
    {
        $response = $this->client()->post('https://api.paystack.co/transaction/initialize', [
            'email' => $donation->donor?->email ?? $donation->checkout_email,
            'amount' => (int) round(((float) $donation->amount) * 100),
            'currency' => $donation->currency,
            'reference' => $donation->reference,
            'callback_url' => route('donations.callback'),
            'metadata' => ['donation_reference' => $donation->reference],
        ])->throw()->json();

        if (! ($response['status'] ?? false) || empty($response['data']['authorization_url'])) throw new \RuntimeException('Payment provider did not return a checkout link.');
        return $response['data']['authorization_url'];
    }

    public function verify(string $reference, ?string $providerTransactionId = null): array
    {
        $response = $this->client()->get('https://api.paystack.co/transaction/verify/'.rawurlencode($reference))->throw()->json();
        $data = $response['data'] ?? [];
        $providerStatus = (string) ($data['status'] ?? '');
        return ['success' => ($response['status'] ?? false) && $providerStatus === 'success', 'pending' => in_array($providerStatus, ['pending', 'ongoing'], true), 'reference' => $data['reference'] ?? '', 'amount' => ((int) ($data['amount'] ?? 0)) / 100, 'currency' => $data['currency'] ?? '', 'provider_id' => isset($data['id']) ? (string) $data['id'] : null, 'response' => ['status' => $providerStatus, 'reference' => $data['reference'] ?? null, 'id' => $data['id'] ?? null]];
    }

    public function validWebhook(string $rawBody, array $headers): bool
    {
        $provided = $headers['x-paystack-signature'][0] ?? '';
        return filled($provided) && hash_equals(hash_hmac('sha512', $rawBody, config('foundation.payment.paystack_secret')), $provided);
    }
}
