<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Modules\Users\Models\User;
use App\Modules\Roles\Models\Role;

class UsersSeeder extends Seeder
{
    public function run(): void
    {
        $path = database_path('seeders/data/users.json');
        $users = json_decode(file_get_contents($path), true);

        if (!is_array($users)) {
            throw new \RuntimeException('Invalid users JSON file.');
        }

        foreach ($users as $data) {
            $roleSlug = $data['role'];
            unset($data['role']);

            $user = User::firstOrCreate(
                ['email' => $data['email']],
                $data
            );

            $role = Role::where('slug', $roleSlug)->firstOrFail();

            $user->roles()->syncWithoutDetaching([$role->id]);
        }
    }
}