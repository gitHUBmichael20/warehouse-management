<?php

namespace Database\Seeders;

use App\Models\Supplier;
use Illuminate\Database\Seeder;

class SupplierSeeder extends Seeder
{
    public function run()
    {
        $suppliers = [
            [
                'name'     => 'PT Maju Bersama',
                'address'  => 'Jl. Industri No. 10, Bekasi, Jawa Barat',
                'cp_name'  => 'Budi Santoso',
                'cp_phone' => '081234567890',
            ],
            [
                'name'     => 'CV Sumber Makmur',
                'address'  => 'Jl. Raya Cibitung No. 45, Bekasi, Jawa Barat',
                'cp_name'  => 'Siti Rahayu',
                'cp_phone' => '082198765432',
            ],
            [
                'name'     => 'PT Global Distribusi',
                'address'  => 'Kawasan Industri EJIP, Cikarang, Jawa Barat',
                'cp_name'  => 'Ahmad Fauzi',
                'cp_phone' => '085311223344',
            ],
            [
                'name'     => 'UD Karya Mandiri',
                'address'  => 'Jl. Veteran No. 7, Bogor, Jawa Barat',
                'cp_name'  => 'Dewi Lestari',
                'cp_phone' => '087788990011',
            ],
        ];

        foreach ($suppliers as $supplier) {
            Supplier::firstOrCreate(['name' => $supplier['name']], $supplier);
        }
    }
}
