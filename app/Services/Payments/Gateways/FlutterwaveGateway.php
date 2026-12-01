<?php

namespace App\Services\Payments\Gateways;

use App\Models\Donation;
use App\Services\Payments\PaymentGateway;
use Illuminate\Support\Facades\Http;

class FlutterwaveGateway implements PaymentGateway
{
    private function client() { return Http::acceptJson()->withToken(config('foundation.payment.flutterwave_secret'))->timeout(20); }

    public function initialize(Donation $donation): string
    {
        $response = $this->client()->post('https://api.flutterwave.com/v3/payments', [
            'tx_ref' => $donation->reference,
            'amount' => (float) $donation->amount,
            'currency' => $donation->currency,
            'redirect_url' => route('donations.callback'),
            'customer' => ['email' => $donation->donor?->email ?? $donation->checkout_email, 'name' => $donation->donor?->name ?: 'Anonymous supporter'],
            'meta' => ['donation_reference' => $donation->reference],
            'customizations' => ['title' => config('foundation.name'), 'description' => 'Foundation donation'],
        ])->throw()->json();

        if (($response['status'] ?? '') !== 'success' || empty($response['data']['link'])) throw new \RuntimeException('Payment provider did not return a checkout link.');
        return $response['data']['link'];
    }

    public function verify(string $reference, ?string $providerTransactionId = null): array
    {
        if (! $providerTransactionId) return ['success' => false, 'pending' => true, 'reference' => '', 'amount' => 0, 'currency' => '', 'provider_id' => null, 'response' => []];
        $response = $this->client()->get('https://api.flutterwave.com/v3/transactions/'.rawurlencode($providerTransactionId).'/verify')->throw()->json();
        $data = $response['data'] ?? [];
        $providerStatus = (string) ($data['status'] ?? '');
        return ['success' => ($response['status'] ?? '') === 'success' && $providerStatus === 'successful', 'pending' => in_array($providerStatus, ['pending', 'processing', 'initiated'], true), 'reference' => $data['tx_ref'] ?? '', 'amount' => (float) ($data['amount'] ?? 0), 'currency' => $data['currency'] ?? '', 'provider_id' => isset($data['id']) ? (string) $data['id'] : null, 'response' => ['status' => $providerStatus, 'reference' => $data['tx_ref'] ?? null, 'id' => $data['id'] ?? null]];
    }

    public function validWebhook(string $rawBody, array $headers): bool
    {
        $provided = $headers['verif-hash'][0] ?? '';
        $secretHash = config('foundation.payment.flutterwave_hash');
        return filled($provided) && filled($secretHash) && hash_equals($secretHash, $provided);
    }
}
