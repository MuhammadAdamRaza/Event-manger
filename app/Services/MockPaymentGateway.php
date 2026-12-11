<?php

namespace App\Services;

use App\Contracts\PaymentGateway;
use Illuminate\Support\Str;

class MockPaymentGateway implements PaymentGateway
{
    public function createIntent(float $amount, string $currency = 'pkr', array $metadata = []): array
    {
        $id = 'pi_mock_' . Str::random(16);

        return [
            'id' => $id,
            'client_secret' => $id . '_secret_' . Str::random(12),
            'status' => 'succeeded',
            'provider' => 'mock',
        ];
    }

    public function refund(string $paymentIntentId): array
    {
        return [
            'id' => 're_mock_' . Str::random(16),
            'status' => 'succeeded',
            'provider' => 'mock',
        ];
    }
}
