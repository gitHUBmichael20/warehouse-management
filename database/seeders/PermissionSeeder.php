<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Reset cached roles & permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            // Goods
            'goods.view',
            'goods.create',
            'goods.update',
            'goods.delete',
            // Goods Transaction
            'goods-transaction.view',
            'goods-transaction.create',
            'goods-transaction.update',
            'goods-transaction.delete',
            // User
            'user.view',
            'user.create',
            'user.update',
            'user.delete',
            // Goods Transaction Category
            'goods-transaction-category.view',
            'goods-transaction-category.create',
            'goods-transaction-category.update',
            'goods-transaction-category.delete',
            // Goods Category
            'goods-category.view',
            'goods-category.create',
            'goods-category.update',
            'goods-category.delete',
            // Supplier
            'supplier.view',
            'supplier.create',
            'supplier.update',
            'supplier.delete',
            // Shipper
            'shipper.view',
            'shipper.create',
            'shipper.update',
            'shipper.delete',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        // Super Admin dapat semua permission
        $superAdmin = Role::where('name', 'Super Admin')->first();
        if ($superAdmin) {
            $superAdmin->syncPermissions($permissions);
        }

        // Warehouse Admin dapat permission terbatas (tidak bisa manage user & role)
        $warehouseAdmin = Role::where('name', 'Warehouse Admin')->first();
        if ($warehouseAdmin) {
            $warehouseAdmin->syncPermissions([
                'goods.view', 'goods.create', 'goods.update',
                'goods-transaction.view', 'goods-transaction.create', 'goods-transaction.update',
                'goods-category.view',
                'goods-transaction-category.view',
                'supplier.view', 'supplier.create', 'supplier.update',
                'shipper.view', 'shipper.create', 'shipper.update',
            ]);
        }
    }
}
