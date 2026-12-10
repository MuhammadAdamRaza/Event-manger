<?php

namespace App\Contracts;

interface PaymentGateway
{
    /**
     * Create a payment intent for the given amount (in smallest currency unit or decimal).
     *
     * @return array{id: string, client_secret: string, status: string, provider: string}
     */
    public function createIntent(float $amount, string $currency = 'pkr', array $metadata = []): array;
}
