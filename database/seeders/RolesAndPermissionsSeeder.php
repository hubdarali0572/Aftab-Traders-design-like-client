<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $this->seedPermissions();
        $this->seedRoles();
    }

    private function seedPermissions()
    {
        $permissions = [

            // Users
            'add new users',
            'add new customers',

            // Definitions
            'add new product',
            'add new purchase product',

            // Stock Management
            'stock management',

            // Invoice / Voucher Preview
            'invoice voucher preview',

            // Reports
            'sale invoice',
            'retail invoice',
            'payment voucher',
            'bank statement adjustment form',
            'bank statement entry',
            'ledger report',
            'debitors report',
            'e day book report',
            'bank statement report',

        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }
    }

    private function seedRoles()
    {

        // Create roles
        $superAdminRole = Role::firstOrCreate([
            'name' => 'SuperAdmin',
            'guard_name' => 'web',
        ]);
        // Assign permissions to roles
        $superAdminRole->givePermissionTo(Permission::all());

        // Ensure the default User role exists
        Role::firstOrCreate([
            'name' => 'User',
            'guard_name' => 'web',
        ]);
    }
}
