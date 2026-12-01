<?php

namespace App\Services\Payments;

use App\Services\Payments\Gateways\FlutterwaveGateway;
use App\Services\Payments\Gateways\PaystackGateway;
use App\Models\Setting;

class PaymentGatewayManager
{
    public function available(): bool
    {
        return $this->configured($this->defaultGateway());
    }

    public function defaultGateway(): string { return (string) Setting::valueFor('payment_gateway', config('foundation.payment.default', 'paystack')); }

    public function configured(string $gateway): bool
    {
        return match ($gateway) {
            'paystack' => filled(config('foundation.payment.paystack_secret')),
            'flutterwave' => filled(config('foundation.payment.flutterwave_secret')) && filled(config('foundation.payment.flutterwave_hash')),
            default => false,
        };
    }

    public function for(string $gateway): PaymentGateway
    {
        if (! $this->configured($gateway)) throw new \RuntimeException('The selected payment gateway is not configured.');

        return match ($gateway) {
            'paystack' => app(PaystackGateway::class),
            'flutterwave' => app(FlutterwaveGateway::class),
            default => throw new \InvalidArgumentException('Unsupported payment gateway.'),
        };
    }
}
