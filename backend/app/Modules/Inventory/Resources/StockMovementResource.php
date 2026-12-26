<?php

namespace App\Modules\Inventory\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StockMovementResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'medicine_batch_id' => $this->medicine_batch_id,
            'type' => $this->type,
            'quantity' => $this->quantity,
            'reference_type' => $this->reference_type,
            'reference_id' => $this->reference_id,
            'notes' => $this->notes,
            'created_by' => $this->created_by,
            'medicine_batch' => $this->whenLoaded('medicineBatch', fn() => [
                'id' => $this->medicineBatch->id,
                'batch_number' => $this->medicineBatch->batch_number,
                'medicine' => [
                    'id' => $this->medicineBatch->medicine->id,
                    'name' => $this->medicineBatch->medicine->name,
                ],
            ]),
            'created_by_user' => $this->whenLoaded('createdBy', fn() => [
                'id' => $this->createdBy?->id,
                'name' => $this->createdBy?->name,
            ]),
            'created_at' => $this->created_at,
        ];
    }
}
