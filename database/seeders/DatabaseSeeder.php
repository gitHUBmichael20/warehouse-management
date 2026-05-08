<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $this->call([
            // 1. Master data units
            UnitSeeder::class,

            // 2. Roles & permissions (harus sebelum user)
            RoleSeeder::class,
            PermissionSeeder::class,

            // 3. User super admin
            SuperAdminUserSeeder::class,

            // 4. Kategori transaksi barang (Receiving & Dispatching)
            GoodsTransactionCategorySeeder::class,

            // 5. Data master tambahan
            GoodsCategorySeeder::class,
            SupplierSeeder::class,
            ShipperSeeder::class,

            // 6. Sample barang
            GoodsSeeder::class,
        ]);
    }
}
