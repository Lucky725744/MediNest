<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Modules\Categories\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Medicines', 'children' => ['Tablets', 'Capsules', 'Syrups', 'Injections']],
            ['name' => 'Healthcare', 'children' => ['First Aid', 'Medical Devices', 'Personal Care']],
            ['name' => 'Baby Care', 'children' => ['Baby Food', 'Diapers', 'Baby Hygiene']],
            ['name' => 'Health Supplements', 'children' => ['Vitamins', 'Protein Supplements', 'Minerals']],
            ['name' => 'Ayurvedic', 'children' => ['Herbal Medicines', 'Ayurvedic Supplements']],
        ];

        foreach ($categories as $index => $item) {
            $parent = Category::firstOrCreate(
                ['slug' => str()->slug($item['name'])],
                [
                    'name' => $item['name'],
                    'description' => $item['name'] . ' products',
                    'is_active' => true,
                    'sort_order' => $index + 1,
                ]
            );

            foreach ($item['children'] as $childIndex => $child) {
                Category::firstOrCreate(
                    ['slug' => str()->slug($child)],
                    [
                        'parent_id' => $parent->id,
                        'name' => $child,
                        'description' => $child . ' products',
                        'is_active' => true,
                        'sort_order' => $childIndex + 1,
                    ]
                );
            }
        }
    }
}