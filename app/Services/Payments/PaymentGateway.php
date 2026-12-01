<?php

namespace App\Services\Payments;

use App\Models\Donation;

interface PaymentGateway
{
    public function initialize(Donation $donation): string;
    public function verify(string $reference, ?string $providerTransactionId = null): array;
    public function validWebhook(string $rawBody, array $headers): bool;
}
