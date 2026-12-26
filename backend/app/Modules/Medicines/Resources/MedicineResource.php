<?php
namespace App\Modules\Medicines\Resources;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MedicineResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'category_id' => $this->category_id,
            'name' => $this->name,
            'slug' => $this->slug,
            'generic_name' => $this->generic_name,
            'brand_name' => $this->brand_name,
            'manufacturer' => $this->manufacturer,
            'description' => $this->description,
            'composition' => $this->composition,
            'dosage_form' => $this->dosage_form,
            'strength' => $this->strength,
            'mrp' => $this->mrp,
            'selling_price' => $this->selling_price,
            'prescription_required' => $this->prescription_required,
            'image' => $this->image,
            'is_active' => $this->is_active,
            'sort_order' => $this->sort_order,
            'category' => $this->whenLoaded('category'),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
