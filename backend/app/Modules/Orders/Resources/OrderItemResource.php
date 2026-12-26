<?php

namespace App\Modules\Orders\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderItemResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'medicine_id' => $this->medicine_id,
            'medicine_batch_id' => $this->medicine_batch_id,
            'medicine_name' => $this->medicine_name,
            'batch_number' => $this->batch_number,
            'quantity' => $this->quantity,
            'mrp' => $this->mrp,
            'selling_price' => $this->selling_price,
            'discount' => $this->discount,
            'tax_amount' => $this->tax_amount,
            'total_amount' => $this->total_amount,
            'medicine' => $this->whenLoaded('medicine', fn() => [
                'id' => $this->medicine->id,
                'name' => $this->medicine->name,
            ]),
        ];
    }
}
