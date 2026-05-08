<?php

namespace Database\Seeders;

use App\Models\Unit;
use Illuminate\Database\Seeder;

class UnitSeeder extends Seeder
{
    public function run()
    {
        $units = [
            ['name' => 'Pieces',    'symbol' => 'pcs'],
            ['name' => 'Box',       'symbol' => 'box'],
            ['name' => 'Karton',    'symbol' => 'ktn'],
            ['name' => 'Kilogram',  'symbol' => 'kg'],
            ['name' => 'Gram',      'symbol' => 'gr'],
            ['name' => 'Liter',     'symbol' => 'ltr'],
            ['name' => 'Meter',     'symbol' => 'm'],
            ['name' => 'Set',       'symbol' => 'set'],
            ['name' => 'Lusin',     'symbol' => 'lsn'],
            ['name' => 'Rim',       'symbol' => 'rim'],
        ];

        foreach ($units as $unit) {
            Unit::firstOrCreate(['symbol' => $unit['symbol']], $unit);
        }
    }
}
