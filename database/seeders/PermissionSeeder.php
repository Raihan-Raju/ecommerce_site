<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [

            // Dashboard
            ['name' => 'View Dashboard', 'slug' => 'dashboard.view', 'module' => 'dashboard'],

            // User Management
            ['name' => 'View Users', 'slug' => 'users.view', 'module' => 'users'],
            ['name' => 'Create Users', 'slug' => 'users.create', 'module' => 'users'],
            ['name' => 'Edit Users', 'slug' => 'users.edit', 'module' => 'users'],
            ['name' => 'Delete Users', 'slug' => 'users.delete', 'module' => 'users'],
            ['name' => 'Manage User Status', 'slug' => 'users.status', 'module' => 'users'],

            // Role & Permission
            ['name' => 'View Roles', 'slug' => 'roles.view', 'module' => 'roles'],
            ['name' => 'Manage Roles', 'slug' => 'roles.manage', 'module' => 'roles'],
            ['name' => 'View Permissions', 'slug' => 'permissions.view', 'module' => 'permissions'],
            ['name' => 'Manage Permissions', 'slug' => 'permissions.manage', 'module' => 'permissions'],

            // Products
            ['name' => 'View Products', 'slug' => 'products.view', 'module' => 'products'],
            ['name' => 'Create Products', 'slug' => 'products.create', 'module' => 'products'],
            ['name' => 'Edit Products', 'slug' => 'products.edit', 'module' => 'products'],
            ['name' => 'Delete Products', 'slug' => 'products.delete', 'module' => 'products'],

            // Categories
            ['name' => 'View Categories', 'slug' => 'categories.view', 'module' => 'categories'],
            ['name' => 'Manage Categories', 'slug' => 'categories.manage', 'module' => 'categories'],

            // Orders
            ['name' => 'View Orders', 'slug' => 'orders.view', 'module' => 'orders'],
            ['name' => 'Process Orders', 'slug' => 'orders.process', 'module' => 'orders'],
            ['name' => 'Cancel Orders', 'slug' => 'orders.cancel', 'module' => 'orders'],

            // POS & Sales
            ['name' => 'Access POS', 'slug' => 'pos.access', 'module' => 'pos'],
            ['name' => 'Create Sales', 'slug' => 'sales.create', 'module' => 'sales'],
            ['name' => 'View Sales', 'slug' => 'sales.view', 'module' => 'sales'],
            ['name' => 'Apply Discounts', 'slug' => 'sales.discount', 'module' => 'sales'],

            // Inventory
            ['name' => 'View Inventory', 'slug' => 'inventory.view', 'module' => 'inventory'],
            ['name' => 'Manage Stock', 'slug' => 'inventory.manage', 'module' => 'inventory'],

            // Suppliers
            ['name' => 'View Suppliers', 'slug' => 'suppliers.view', 'module' => 'suppliers'],
            ['name' => 'Manage Suppliers', 'slug' => 'suppliers.manage', 'module' => 'suppliers'],

            // Cost Management
            ['name' => 'View Costs', 'slug' => 'costs.view', 'module' => 'costs'],
            ['name' => 'Manage Costs', 'slug' => 'costs.manage', 'module' => 'costs'],

            // Reports & Financial Data
            ['name' => 'View Reports', 'slug' => 'reports.view', 'module' => 'reports'],
            ['name' => 'View Financial Data', 'slug' => 'finance.view', 'module' => 'finance'],
            ['name' => 'View Profit & Loss', 'slug' => 'profit_loss.view', 'module' => 'finance'],

            // Coupons & Reviews
            ['name' => 'Manage Coupons', 'slug' => 'coupons.manage', 'module' => 'coupons'],
            ['name' => 'Manage Reviews', 'slug' => 'reviews.manage', 'module' => 'reviews'],

            // Password Reset Requests
            ['name' => 'View Password Reset Requests', 'slug' => 'password_resets.view', 'module' => 'password_resets'],
            ['name' => 'Manage Password Reset Requests', 'slug' => 'password_resets.manage', 'module' => 'password_resets'],

            // Audit Logs
            ['name' => 'View Audit Logs', 'slug' => 'audit_logs.view', 'module' => 'audit_logs'],

            // Banner & Advertisement
            ['name' => 'Manage Banners', 'slug' => 'banners.manage', 'module' => 'banners'],
        ];

        foreach ($permissions as $permission) {
            DB::table('permissions')->updateOrInsert(
                ['slug' => $permission['slug']],
                array_merge($permission, [
                    'updated_at' => now(),
                    'created_at' => now(),
                ])
            );
        }
    }
}
