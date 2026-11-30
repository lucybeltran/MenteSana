<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CitySeeder extends Seeder
{
    public function run(): void
    {
        $cities = [
            ['name' => 'Potosí',          'country' => 'BOL', 'timezone' => 'America/La_Paz'],
            ['name' => 'Sucre',           'country' => 'BOL', 'timezone' => 'America/La_Paz'],
            ['name' => 'La Paz',          'country' => 'BOL', 'timezone' => 'America/La_Paz'],
            ['name' => 'Cochabamba',      'country' => 'BOL', 'timezone' => 'America/La_Paz'],
            ['name' => 'Santa Cruz',      'country' => 'BOL', 'timezone' => 'America/La_Paz'],
        ];

        foreach ($cities as $city) {
            DB::table('cities')->insertOrIgnore(array_merge($city, [
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }
    }
}
