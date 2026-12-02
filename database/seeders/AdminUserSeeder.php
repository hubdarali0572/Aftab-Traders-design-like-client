<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class AdminUserSeeder extends Seeder
{
    use WithoutModelEvents;
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Find super admin role
        $AdminRole = Role::firstOrCreate(['name' => 'SuperAdmin']);

        // Create super admin user and assign role
        $AdminUser = User::firstOrCreate([
            'name' => 'Danish Aftab',
            'email' => 'danishaftab2930@gmail.com',
            'user_type' => 'SuperAdmin',
            'role_id' => $AdminRole->id,
            'password' => Hash::make('danish@2930'),
        ]);
        $AdminUser->assignRole($AdminRole);
    }
}
