<?php

namespace Database\Seeders;

use App\Models\Shipper;
use Illuminate\Database\Seeder;

class ShipperSeeder extends Seeder
{
    public function run()
    {
        $shippers = [
            ['name' => 'JNE Express',       'cp_phone' => '0218066'],
            ['name' => 'J&T Express',       'cp_phone' => '02150959595'],
            ['name' => 'SiCepat Ekspres',   'cp_phone' => '08071717171'],
            ['name' => 'Anteraja',          'cp_phone' => '02130044499'],
            ['name' => 'Kurir Internal',    'cp_phone' => '08001234567'],
        ];

        foreach ($shippers as $shipper) {
            Shipper::firstOrCreate(['name' => $shipper['name']], $shipper);
        }
    }
}
