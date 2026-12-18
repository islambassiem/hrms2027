<?php

namespace Database\Seeders;

use App\Enums\PermissionsEnum;
use App\Enums\RolesEnum;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->seedRoles();
        $this->seedPermissions();
        $this->givePermissionTo(
            Role::query()->where('name', RolesEnum::DEPARTMENT_HEAD->value)->first(),
            [
                // list of permissions
            ]
        );
        $this->givePermissionTo(
            Role::query()->where('name', RolesEnum::HR_PERSONNEL->value)->first(),
            [
                // list of permissions
            ]
        );
    }

    private function seedRoles()
    {
        $roles = RolesEnum::cases();

        foreach ($roles as $role) {
            Role::create([
                'name' => $role->value,
            ]);
        }
    }

    private function seedPermissions()
    {
        $permissions = PermissionsEnum::cases();

        foreach ($permissions as $permission) {
            Permission::create([
                'name' => $permission->value,
            ]);
        }
    }

    /**
     * @param  string[]  $permissions
     */
    private function givePermissionTo(Role $role, array $permissions): void
    {
        if (\count($permissions) === 0) {
            return;
        }
        foreach ($permissions as $permission) {
            $role->givePermissionTo($permission);
        }
    }
}
