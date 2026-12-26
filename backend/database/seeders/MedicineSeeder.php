<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Modules\Medicines\Models\Medicine;
use App\Modules\Categories\Models\Category;

class MedicineSeeder extends Seeder
{
    public function run(): void
    {
        $category = Category::where('name', 'Medicines')->first();

        if (!$category) {
            $this->command->warn('Medicines category not found.');
            return;
        }

       $path = database_path('seeders/data/medicines.json');

        $medicines = json_decode(file_get_contents($path), true);

        foreach ($medicines as $medicine) {
            Medicine::firstOrCreate(
                ['slug' => str()->slug($medicine['name'])],
                array_merge($medicine, [
                    'category_id' => $category->id,
                    'slug' => str()->slug($medicine['name']),
                    'is_active' => true,
                ])
            );
        }

        $this->command->info('Medicine seeder completed successfully.');
    }
}
