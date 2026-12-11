<?php

namespace App\Services;

use App\Contracts\PaymentGateway;
use Stripe\StripeClient;

class StripePaymentGateway implements PaymentGateway
{
    private StripeClient $client;

    public function __construct(?string $secret = null)
    {
        $this->client = new StripeClient($secret ?: (string) config('services.stripe.secret'));
    }

    public function createIntent(float $amount, string $currency = 'pkr', array $metadata = []): array
    {
        $intent = $this->client->paymentIntents->create([
            'amount' => max(100, (int) round($amount * 100)),
            'currency' => strtolower($currency),
            'automatic_payment_methods' => ['enabled' => true],
            'metadata' => $metadata,
        ]);

        return [
            'id' => $intent->id,
            'client_secret' => (string) $intent->client_secret,
            'status' => $intent->status,
            'provider' => 'stripe',
        ];
    }

    public function refund(string $paymentIntentId): array
    {
        $refund = $this->client->refunds->create([
            'payment_intent' => $paymentIntentId,
        ]);

        return [
            'id' => $refund->id,
            'status' => (string) $refund->status,
            'provider' => 'stripe',
        ];
    }
}
