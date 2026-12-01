<?php

namespace App\Services\Payments;

use App\Mail\BrandedNotification;
use App\Models\Donation;
use App\Models\DonationTransaction;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class DonationVerificationService
{
    public function confirm(string $gatewayName, string $reference, ?string $providerTransactionId = null): Donation
    {
        $donation = Donation::with('donor')->where('reference', $reference)->firstOrFail();
        if ($donation->status === 'successful') return $donation;
        if ($donation->gateway !== $gatewayName) throw new \RuntimeException('Payment gateway does not match this donation.');

        $result = app(PaymentGatewayManager::class)->for($gatewayName)->verify($reference, $providerTransactionId);
        $amountMatches = number_format((float) $result['amount'], 2, '.', '') === number_format((float) $donation->amount, 2, '.', '');
        $identityMatches = hash_equals($donation->reference, (string) $result['reference']) && strtoupper((string) $result['currency']) === strtoupper($donation->currency);
        $verified = $result['success'] && $amountMatches && $identityMatches;
        $status = $verified ? 'successful' : (($result['pending'] ?? false) ? 'pending' : 'failed');

        $sendReceipt = DB::transaction(function () use ($donation, $result, $status, $verified): bool {
            $lockedDonation = Donation::whereKey($donation->id)->lockForUpdate()->firstOrFail();
            if ($lockedDonation->status === 'successful') return false;
            $transaction = $lockedDonation->transactions()->where('reference', $lockedDonation->reference)->lockForUpdate()->firstOrFail();
            $transaction->update(['status' => $status, 'gateway_response' => $result['response'], 'verified_at' => now()]);
            $lockedDonation->update(['status' => $status, 'verified_at' => $verified ? now() : null]);
            return $verified;
        });

        $donation->refresh()->load('donor', 'project');
        if ($sendReceipt) $this->sendReceipt($donation);
        return $donation;
    }

    private function sendReceipt(Donation $donation): void
    {
        $receiptEmail = $donation->donor?->email ?? $donation->checkout_email;
        if (! $receiptEmail) return;
        try {
            Mail::to($receiptEmail)->send(new BrandedNotification('emails.donation-receipt', ['donation' => $donation], 'Your donation receipt'));
        } catch (\Throwable $exception) {
            Log::warning('Donation receipt could not be sent.', ['donation_id' => $donation->id, 'exception' => $exception->getMessage()]);
        }
    }
}
