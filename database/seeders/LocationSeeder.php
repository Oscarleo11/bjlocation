<?php

namespace Database\Seeders;

use App\Models\Country;
use App\Models\City;
use App\Models\District;
use Illuminate\Database\Seeder;

class LocationSeeder extends Seeder
{
    public function run(): void
    {
        // Bénin
        $benin = Country::firstOrCreate(
            ['code' => 'BJ'],
            ['name' => 'Bénin']
        );

        // Villes du Bénin
        $cotonou = City::firstOrCreate(
            ['country_id' => $benin->id, 'name' => 'Cotonou'],
        );

        $porto = City::firstOrCreate(
            ['country_id' => $benin->id, 'name' => 'Porto-Novo'],
        );

        $parakou = City::firstOrCreate(
            ['country_id' => $benin->id, 'name' => 'Parakou'],
        );

        // Quartiers de Cotonou
        District::firstOrCreate(
            ['city_id' => $cotonou->id, 'name' => 'Cocody'],
        );
        District::firstOrCreate(
            ['city_id' => $cotonou->id, 'name' => 'Haie Vive'],
        );
        District::firstOrCreate(
            ['city_id' => $cotonou->id, 'name' => 'Jonquet'],
        );
        District::firstOrCreate(
            ['city_id' => $cotonou->id, 'name' => 'Zogbo'],
        );
        District::firstOrCreate(
            ['city_id' => $cotonou->id, 'name' => 'Saint-Michel'],
        );

        // Quartiers de Porto-Novo
        District::firstOrCreate(
            ['city_id' => $porto->id, 'name' => 'Gare routière'],
        );
        District::firstOrCreate(
            ['city_id' => $porto->id, 'name' => 'Centre-veille'],
        );

        // Quartiers de Parakou
        District::firstOrCreate(
            ['city_id' => $parakou->id, 'name' => 'Résidences'],
        );
        District::firstOrCreate(
            ['city_id' => $parakou->id, 'name' => 'Carrefour'],
        );
    }
}
