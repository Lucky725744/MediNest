<?php

namespace App\Modules\Inventory\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateMedicineBatchRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'medicine_id' => ['sometimes', 'required', 'exists:medicines,id'],
            'batch_number' => [
                'sometimes',
                'required',
                'string',
                'max:255',
                Rule::unique('medicine_batches', 'batch_number')
                    ->where('medicine_id', $this->medicine_id ?? $this->route('medicineBatch'))
                    ->ignore($this->route('medicine-batch')),
            ],
            'manufacturing_date' => ['nullable', 'date', 'before_or_equal:today'],
            'expiry_date' => ['sometimes', 'required', 'date', 'after:today', 'after:manufacturing_date'],
            'purchase_price' => ['sometimes', 'required', 'numeric', 'min:0'],
            'mrp' => ['sometimes', 'required', 'numeric', 'min:0'],
            'selling_price' => ['sometimes', 'required', 'numeric', 'min:0', 'lte:mrp'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }
}
