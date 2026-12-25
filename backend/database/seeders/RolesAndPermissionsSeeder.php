<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Modules\Roles\Models\Role;
use App\Modules\Roles\Models\Permission;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        $permissionsPath = database_path('seeders/data/permissions.json');
        $rolesPath = database_path('seeders/data/roles.json');

        $permissions = json_decode(file_get_contents($permissionsPath), true);
        $roles = json_decode(file_get_contents($rolesPath), true);

        if (!is_array($permissions) || !is_array($roles)) {
            throw new \RuntimeException('Invalid roles or permissions JSON file.');
        }

        DB::transaction(function () use ($permissions, $roles) {

            $permissionIds = [];

            foreach ($permissions as $data) {
                $permission = Permission::firstOrCreate(
                    ['slug' => str()->slug($data['name'])],
                    [
                        'name' => $data['name'],
                        'module' => $data['module'],
                    ]
                );

                $permissionIds[$data['name']] = $permission->id;
            }

            foreach ($roles as $data) {
                $permissionNames = $data['permissions'] ?? [];

                unset($data['permissions']);

                $role = Role::firstOrCreate(
                    ['slug' => str()->slug($data['name'])],
                    $data
                );

                if (in_array('*', $permissionNames, true)) {
                    $role->permissions()->syncWithoutDetaching(
                        array_values($permissionIds)
                    );
                } else {
                    $ids = [];

                    foreach ($permissionNames as $name) {
                        if (!isset($permissionIds[$name])) {
                            throw new \RuntimeException(
                                "Permission '{$name}' not found."
                            );
                        }

                        $ids[] = $permissionIds[$name];
                    }

                    $role->permissions()->syncWithoutDetaching($ids);
                }
            }
        });
    }
}
