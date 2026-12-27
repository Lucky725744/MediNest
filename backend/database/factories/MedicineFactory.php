<?php

namespace Database\Factories;

use App\Modules\Medicines\Models\Medicine;
use App\Modules\Categories\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class MedicineFactory extends Factory
{
    protected $model = Medicine::class;

    public function definition(): array
    {
        $name = fake()->unique()->words(2, true);

        return [
            'category_id' => Category::query()->value('id'),
            'name' => $name,
            'slug' => Str::slug($name),
            'generic_name' => fake()->word(),
            'brand_name' => fake()->company(),
            'manufacturer' => fake()->company(),
            'description' => fake()->sentence(),
            'composition' => fake()->sentence(),
            'dosage_form' => 'Tablet',
            'strength' => '500mg',
            'mrp' => 100,
            'selling_price' => 90,
            'prescription_required' => false,
            'is_active' => true,
            'sort_order' => 1,
        ];
    }
}