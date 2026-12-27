<?php
namespace App\Modules\Medicines\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Modules\Categories\Models\Category;
use App\Modules\Inventory\Models\MedicineBatch;

class Medicine extends Model
{
    use HasFactory;

    protected $fillable = ['category_id','name','slug','generic_name','brand_name','manufacturer','description','composition','dosage_form','strength','mrp','selling_price','prescription_required','image','is_active','sort_order'];

    protected function casts(): array
    {
        return [
            'mrp' => 'decimal:2',
            'selling_price' => 'decimal:2',
            'prescription_required' => 'boolean',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function batches()
    {
        return $this->hasMany(MedicineBatch::class);
    }

    protected static function newFactory()
    {
        return \Database\Factories\MedicineFactory::new();
    }
}
