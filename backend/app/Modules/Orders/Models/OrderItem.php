<?php

namespace App\Modules\Orders\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Modules\Medicines\Models\Medicine;
use App\Modules\Inventory\Models\MedicineBatch;

class OrderItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id', 'medicine_id', 'medicine_batch_id',
        'medicine_name', 'batch_number', 'quantity',
        'mrp', 'selling_price', 'discount', 'tax_amount',
        'total_amount'
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'mrp' => 'decimal:2',
            'selling_price' => 'decimal:2',
            'discount' => 'decimal:2',
            'tax_amount' => 'decimal:2',
            'total_amount' => 'decimal:2',
        ];
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function medicine()
    {
        return $this->belongsTo(Medicine::class);
    }

    public function medicineBatch()
    {
        return $this->belongsTo(MedicineBatch::class);
    }
}
