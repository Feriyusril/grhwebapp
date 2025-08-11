<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Profile;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create roles
        $adminRole = Role::create(['name' => 'admin']);
        $customerRole = Role::create(['name' => 'customer']);

        // Create permissions
        $permissions = [
            'manage_products',
            'manage_orders',
            'manage_users',
            'manage_designs',
            'manage_coupons',
            'manage_settings',
        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission]);
        }

        // Assign all permissions to admin role
        $adminRole->givePermissionTo(Permission::all());

        // Create admin user
        $admin = User::create([
            'name' => 'Admin GRH Apparel',
            'email' => 'admin@grhapparel.com',
            'password' => Hash::make('Admin123!'),
            'email_verified_at' => now(),
        ]);

        $admin->assignRole('admin');

        Profile::create([
            'user_id' => $admin->id,
            'first_name' => 'Admin',
            'last_name' => 'GRH Apparel',
            'phone' => '081234567890',
        ]);

        // Create sample customer
        $customer = User::create([
            'name' => 'John Doe',
            'email' => 'customer@example.com',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);

        $customer->assignRole('customer');

        Profile::create([
            'user_id' => $customer->id,
            'first_name' => 'John',
            'last_name' => 'Doe',
            'phone' => '081234567891',
            'bio' => 'Suka desain kaos custom',
        ]);
    }
}
