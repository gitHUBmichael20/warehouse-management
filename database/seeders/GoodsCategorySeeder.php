<?php

namespace Database\Seeders;

use App\Models\GoodsCategory;
use Illuminate\Database\Seeder;

class GoodsCategorySeeder extends Seeder
{
    public function run()
    {
        $categories = [
            ['name' => 'Elektronik', 'description' => 'Perangkat elektronik dan komponen'],
            ['name' => 'Alat Tulis Kantor', 'description' => 'Perlengkapan kantor dan tulis menulis'],
            ['name' => 'Bahan Baku', 'description' => 'Bahan baku produksi'],
            ['name' => 'Peralatan', 'description' => 'Peralatan dan perkakas'],
            ['name' => 'Kemasan', 'description' => 'Material kemasan dan packaging'],
        ];

        foreach ($categories as $category) {
            GoodsCategory::firstOrCreate(['name' => $category['name']], $category);
        }
    }
}
