<?php

namespace App\Contracts;

interface PaymentGateway
{
    /**
     * Create a payment intent for the given amount.
     *
     * @return array{id: string, client_secret: string, status: string, provider: string}
     */
    public function createIntent(float $amount, string $currency = 'pkr', array $metadata = []): array;

    /**
     * Refund a completed payment intent.
     *
     * @return array{id: string, status: string, provider: string}
     */
    public function refund(string $paymentIntentId): array;
}
