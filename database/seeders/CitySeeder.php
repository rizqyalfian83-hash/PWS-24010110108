<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\Province;
use Illuminate\Database\Seeder;

class CitySeeder extends Seeder
{
    public function run(): void
    {
        $province = Province::where('code', 'BABEL')->firstOrFail();

        $cities = [
            ['code' => '19.01', 'name' => 'Kabupaten Bangka'],
            ['code' => '19.02', 'name' => 'Kabupaten Belitung'],
            ['code' => '19.03', 'name' => 'Kabupaten Bangka Barat'],
            ['code' => '19.71', 'name' => 'Kota Pangkalpinang'],
        ];

        foreach ($cities as $city) {
            City::create($city + ['province_id' => $province->id]);
        }
    }
}