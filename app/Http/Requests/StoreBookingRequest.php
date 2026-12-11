<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'ticket_type_id' => ['required', 'integer', 'exists:ticket_types,id'],
            'quantity' => ['required', 'integer', 'min:1', 'max:10'],
            'promo_code' => ['nullable', 'string', 'max:50'],
            'payment_intent_id' => ['nullable', 'string', 'max:255'],
            'stripe_session_id' => ['nullable', 'string', 'max:255'],
        ];
    }
}
