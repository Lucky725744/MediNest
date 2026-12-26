<?php

namespace App\Modules\Inventory\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MedicineBatchResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'medicine_id' => $this->medicine_id,
            'batch_number' => $this->batch_number,
            'manufacturing_date' => $this->manufacturing_date?->format('Y-m-d'),
            'expiry_date' => $this->expiry_date?->format('Y-m-d'),
            'purchase_price' => $this->purchase_price,
            'mrp' => $this->mrp,
            'selling_price' => $this->selling_price,
            'received_quantity' => $this->received_quantity,
            'quantity' => $this->quantity,
            'is_active' => $this->is_active,
            'medicine' => $this->whenLoaded('medicine', fn() => [
                'id' => $this->medicine->id,
                'name' => $this->medicine->name,
                'generic_name' => $this->medicine->generic_name,
            ]),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
