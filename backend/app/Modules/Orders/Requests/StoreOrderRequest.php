<?php

namespace App\Modules\Orders\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'user_id' => ['required', 'integer', 'exists:users,id'],

            'shipping_address_id' => [
                'required',
                'integer',
                Rule::exists('shipping_addresses', 'id')
                    ->where('user_id', $this->input('user_id')),
            ],

            'items' => ['required', 'array', 'min:1'],
            'items.*.medicine_id' => ['required', 'integer', 'exists:medicines,id', 'distinct'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],

            'payment_method' => ['nullable', 'string', 'max:50'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'shipping_address_id.required' => 'Please select a shipping address.',
            'shipping_address_id.exists' => 'The selected shipping address does not belong to this customer.',
        ];
    }
}