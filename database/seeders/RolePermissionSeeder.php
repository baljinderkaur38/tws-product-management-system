<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // 1. Create Permissions 
        Permission::create(['name' => 'view products']);
        Permission::create(['name' => 'add products']);
        Permission::create(['name' => 'edit products']);
        Permission::create(['name' => 'delete products']);
        Permission::create(['name' => 'manage users']);

        // 2. Create Roles and Assign Permissions 
        
        $adminRole = Role::firstOrCreate(['name' => 'Admin']);
        $adminRole->givePermissionTo(Permission::all());

        $managerRole = Role::firstOrCreate(['name' => 'Manager']);
        $managerRole->givePermissionTo(['view products', 'add products', 'edit products']);

        $customerRole = Role::firstOrCreate(['name' => 'Customer']);
        $customerRole->givePermissionTo(['view products']);

        // 2. Create Admin from .env
        $admin = User::create([
            'name' => env('ADMIN_NAME', 'Admin User'), // Fallback if .env is missing
            'email' => env('ADMIN_EMAIL', 'admin@example.com'),
            'password' => Hash::make(env('ADMIN_PASSWORD', 'AdminTWS151"')),
            'email_verified_at' => now(),
        ]);
        $admin->assignRole($adminRole);

        // 3. Create Manager from .env
        $manager = User::create([
            'name' => env('MANAGER_NAME', 'Manager User'),
            'email' => env('MANAGER_EMAIL', 'manager@example.com'),
            'password' => Hash::make(env('MANAGER_PASSWORD', 'ManagerTWS151"')),
            'email_verified_at' => now(),
        ]);
        $manager->assignRole($managerRole);

        // 4. Create customer from .env
        $customer = User::create([
            'name' => env('CUSTOMER_NAME', 'TEST User'),
            'email' => env('CUSTOMER_EMAIL', 'test@example.com'),
            'password' => Hash::make(env('CUSTOMER_PASSWORD', 'TestTWS151"')),
            'email_verified_at' => now(),
        ]);
        $customer->assignRole($customerRole);

        // 5. Create Initial Categories
        $shoes = Category::create(['name' => 'Shoes']);
        $clothing = Category::create(['name' => 'Clothing']);

        // 6. Create Initial Products
        Product::create([
            'category_id' => $clothing->id,
            'name' => 'H&M T-shirt',
            'slug' => Str::slug('H&M T-shirt'),
            'description' => 'Women Regular Fit T-shirt',
            'price' => 499.00,
            'image' => '',
        ]);

        Product::create([
            'category_id' => $shoes->id,
            'name' => 'REDTAPE Sneakers',
            'slug' => Str::slug('REDTAPE Sneakers'),
            'description' => 'Comfortable Running sneakers.',
            'price' => 720.00,
            'image' => '',
        ]);
    }
}
