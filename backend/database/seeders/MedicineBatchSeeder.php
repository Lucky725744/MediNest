<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Modules\Medicines\Models\Medicine;
use App\Modules\Inventory\Models\MedicineBatch;
use Illuminate\Support\Facades\DB;

class MedicineBatchSeeder extends Seeder
{
    public function run(): void
    {
        $batches = [
            ['medicine' => 'Paracetamol 500mg', 'batch_number' => 'PCM-2026-001', 'purchase_price' => 8, 'mrp' => 15, 'selling_price' => 12, 'quantity' => 500],
            ['medicine' => 'Cetirizine 10mg', 'batch_number' => 'CTZ-2026-001', 'purchase_price' => 5, 'mrp' => 10, 'selling_price' => 8, 'quantity' => 300],
            ['medicine' => 'Amoxicillin 500mg', 'batch_number' => 'AMX-2026-001', 'purchase_price' => 25, 'mrp' => 40, 'selling_price' => 35, 'quantity' => 200],
            ['medicine' => 'Vitamin C 500mg', 'batch_number' => 'VTC-2026-001', 'purchase_price' => 15, 'mrp' => 25, 'selling_price' => 20, 'quantity' => 250],
            ['medicine' => 'ORS Powder', 'batch_number' => 'ORS-2026-001', 'purchase_price' => 10, 'mrp' => 20, 'selling_price' => 15, 'quantity' => 400],
        ];

        DB::transaction(function () use ($batches) {
            foreach ($batches as $item) {
                $medicine = Medicine::where('name', $item['medicine'])->first();
                if (!$medicine) continue;

                $batch = MedicineBatch::firstOrCreate(
                    ['medicine_id' => $medicine->id, 'batch_number' => $item['batch_number']],
                    [
                        'manufacturing_date' => now()->subMonths(2)->toDateString(),
                        'expiry_date' => now()->addMonths(18)->toDateString(),
                        'purchase_price' => $item['purchase_price'],
                        'mrp' => $item['mrp'],
                        'selling_price' => $item['selling_price'],
                        'received_quantity' => $item['quantity'],
                        'quantity' => $item['quantity'],
                        'is_active' => true,
                    ]
                );

                if ($batch->wasRecentlyCreated) {
                    $batch->stockMovements()->create([
                        'type' => 'IN',
                        'quantity' => $item['quantity'],
                        'reference_type' => 'INITIAL_STOCK',
                        'notes' => 'Initial stock seeded',
                    ]);
                }
            }
        });
    }
}
