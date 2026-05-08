<?php

namespace Database\Seeders;

use App\Models\Goods;
use App\Models\GoodsCategory;
use App\Models\Unit;
use Illuminate\Database\Seeder;

class GoodsSeeder extends Seeder
{
    public function run()
    {
        $pcs     = Unit::where('symbol', 'pcs')->first();
        $elektro = GoodsCategory::where('name', 'Elektronik')->first();
        $atk     = GoodsCategory::where('name', 'Alat Tulis Kantor')->first();
        $bahan   = GoodsCategory::where('name', 'Bahan Baku')->first();
        $alat    = GoodsCategory::where('name', 'Peralatan')->first();

        $goods = [
            [
                'code'          => 'ELK-001',
                'name'          => 'Laptop Asus VivoBook 14',
                'description'   => 'Laptop bisnis 14 inch, RAM 8GB, SSD 512GB',
                'unit_id'       => $pcs?->id,
                'minimum_stock' => 3,
                'stock'         => 15,
                'price'         => 8500000,
                'categories'    => [$elektro?->id],
            ],
            [
                'code'          => 'ELK-002',
                'name'          => 'Mouse Wireless Logitech M235',
                'description'   => 'Mouse wireless 2.4GHz, baterai AA',
                'unit_id'       => $pcs?->id,
                'minimum_stock' => 10,
                'stock'         => 45,
                'price'         => 185000,
                'categories'    => [$elektro?->id],
            ],
            [
                'code'          => 'ELK-003',
                'name'          => 'Keyboard USB Logitech K120',
                'description'   => 'Keyboard USB standar, layout US',
                'unit_id'       => $pcs?->id,
                'minimum_stock' => 10,
                'stock'         => 30,
                'price'         => 145000,
                'categories'    => [$elektro?->id],
            ],
            [
                'code'          => 'ATK-001',
                'name'          => 'Kertas HVS A4 70gsm',
                'description'   => 'Kertas HVS ukuran A4, 70 gram, 1 rim (500 lembar)',
                'unit_id'       => $pcs?->id,
                'minimum_stock' => 20,
                'stock'         => 8,  // sengaja low stock
                'price'         => 45000,
                'categories'    => [$atk?->id],
            ],
            [
                'code'          => 'ATK-002',
                'name'          => 'Pulpen Pilot G2 0.5mm',
                'description'   => 'Pulpen gel hitam, 12 pcs per pak',
                'unit_id'       => $pcs?->id,
                'minimum_stock' => 5,
                'stock'         => 25,
                'price'         => 72000,
                'categories'    => [$atk?->id],
            ],
            [
                'code'          => 'BBK-001',
                'name'          => 'Kardus Box 40x30x30cm',
                'description'   => 'Kardus packaging double wall',
                'unit_id'       => $pcs?->id,
                'minimum_stock' => 50,
                'stock'         => 200,
                'price'         => 8500,
                'categories'    => [$bahan?->id],
            ],
            [
                'code'          => 'ALT-001',
                'name'          => 'Hand Pallet Jack 2 Ton',
                'description'   => 'Hand pallet manual kapasitas 2 ton, fork panjang 1150mm',
                'unit_id'       => $pcs?->id,
                'minimum_stock' => 1,
                'stock'         => 3,
                'price'         => 3200000,
                'categories'    => [$alat?->id],
            ],
            [
                'code'          => 'ALT-002',
                'name'          => 'Timbangan Digital 100kg',
                'description'   => 'Timbangan digital platform kapasitas 100kg',
                'unit_id'       => $pcs?->id,
                'minimum_stock' => 1,
                'stock'         => 2,
                'price'         => 1500000,
                'categories'    => [$alat?->id],
            ],
        ];

        foreach ($goods as $item) {
            $categories = $item['categories'];
            unset($item['categories']);

            // Hapus null dari kategori
            $categories = array_filter($categories);

            $good = Goods::firstOrCreate(['code' => $item['code']], $item);

            if (!empty($categories)) {
                $good->categories()->syncWithoutDetaching($categories);
            }
        }
    }
}
