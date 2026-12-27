<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Modules\Users\Models\User;
use App\Modules\Categories\Models\Category;
use App\Modules\Medicines\Models\Medicine;
use App\Modules\Inventory\Models\MedicineBatch;
use App\Modules\ShippingAddresses\Models\ShippingAddress;
use Illuminate\Foundation\Testing\DatabaseMigrations;

class ConcurrentOrderTest extends TestCase
{
    use DatabaseMigrations;

    public function test_500_concurrent_orders_cannot_oversell_stock(): void
    {
        // Create test category
        $category = Category::create([
            'name' => 'Test Medicines',
            'slug' => 'test-medicines',
            'description' => 'Category for concurrency testing',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        // Create test user
        $user = User::factory()->create();

        // Create medicine
        $medicine = Medicine::factory()->create([
            'category_id' => $category->id,
            'is_active' => true,
        ]);

        // Create shipping address
        $address = ShippingAddress::create([
            'user_id' => $user->id,
            'name' => 'Test Customer',
            'phone' => '9876543210',
            'email' => 'test@example.com',
            'address_line1' => '123 Test Street',
            'address_line2' => null,
            'city' => 'Delhi',
            'state' => 'Delhi',
            'postal_code' => '110001',
            'country' => 'India',
            'is_default' => true,
        ]);

        // Create batch with 100 available units
        $batch = MedicineBatch::create([
            'medicine_id' => $medicine->id,
            'batch_number' => 'CONCURRENT-001',
            'manufacturing_date' => now()->subMonths(1),
            'expiry_date' => now()->addMonths(6),
            'purchase_price' => 50,
            'mrp' => 100,
            'selling_price' => 90,
            'received_quantity' => 100,
            'quantity' => 100,
            'is_active' => true,
        ]);

        // Generate API token
        $token = $user->createToken('concurrency-test')->plainTextToken;

        // Prepare order payload
        $payload = json_encode([
            'user_id' => $user->id,
            'shipping_address_id' => $address->id,
            'payment_method' => 'COD',
            'discount_type' => 'fixed',
            'discount_value' => 0,
            'shipping_charge' => 0,
            'tax_percentage' => 0,
            'items' => [
                [
                    'medicine_id' => $medicine->id,
                    'quantity' => 1,
                ],
            ],
        ]);

        $baseUrl = env('CONCURRENCY_TEST_URL', 'http://127.0.0.1:8000');

        // Initialize concurrent requests
        $multiHandle = curl_multi_init();
        $handles = [];

        for ($i = 0; $i < 500; $i++) {
            $handle = curl_init($baseUrl . '/api/v1/orders');

            curl_setopt_array($handle, [
                CURLOPT_POST => true,
                CURLOPT_POSTFIELDS => $payload,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_HTTPHEADER => [
                    'Accept: application/json',
                    'Content-Type: application/json',
                    "Authorization: Bearer {$token}",
                ],
                CURLOPT_TIMEOUT => 120,
                CURLOPT_CONNECTTIMEOUT => 30,
            ]);

            curl_multi_add_handle($multiHandle, $handle);
            $handles[] = $handle;
        }

        // Execute requests concurrently
        do {
            $status = curl_multi_exec($multiHandle, $running);

            if ($running && $status === CURLM_OK) {
                curl_multi_select($multiHandle, 1);
            }
        } while ($running && $status === CURLM_OK);

        // Collect response statistics
        $success = 0;
        $rejected = 0;
        $failed = [];

        foreach ($handles as $handle) {
            $httpStatus = curl_getinfo($handle, CURLINFO_HTTP_CODE);
            $response = curl_multi_getcontent($handle);
            $curlError = curl_error($handle);

            if ($httpStatus === 201) {
                $success++;
            } elseif ($httpStatus === 422) {
                $rejected++;
            } else {
                $failed[] = [
                    'status' => $httpStatus,
                    'error' => $curlError,
                    'response' => $response,
                ];
            }

            curl_multi_remove_handle($multiHandle, $handle);
            curl_close($handle);
        }

        curl_multi_close($multiHandle);

        // Verify HTTP responses
        $this->assertEmpty(
            $failed,
            'Unexpected HTTP responses: ' . json_encode($failed)
        );

        $this->assertSame(100, $success, 'Unexpected successful order count.');
        $this->assertSame(400, $rejected, 'Unexpected rejected order count.');

        // Verify stock was not oversold
        $this->assertDatabaseHas('medicine_batches', [
            'id' => $batch->id,
            'quantity' => 0,
        ]);

        // Verify exactly 100 orders were created
        $this->assertDatabaseCount('orders', 100);

        // Verify exactly 100 order items were created
        $this->assertDatabaseCount('order_items', 100);
    }
}
