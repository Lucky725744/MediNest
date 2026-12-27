<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Modules\ShippingAddresses\Models\ShippingAddress;
use App\Modules\Users\Models\User;

class ShippingAddressSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::take(5)->get();

        foreach ($users as $index => $user) {
            ShippingAddress::firstOrCreate(
                [
                    'user_id' => $user->id,
                    'address_line1' => 'House No. ' . ($index + 101) . ', Main Road',
                ],
                [
                    'name' => $user->name,
                    'phone' => $user->phone ?? '9876543210',
                    'email' => $user->email,
                    'address_line2' => 'Near City Center',
                    'city' => 'Faridabad',
                    'state' => 'Haryana',
                    'postal_code' => '121001',
                    'country' => 'India',
                    'is_default' => true,
                ]
            );
        }
    }
}