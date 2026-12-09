<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\District;
use Illuminate\Database\Seeder;

class DistrictSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            '19.01' => [
                ['code' => '19.01.01', 'name' => 'Mendo Barat'],
                ['code' => '19.01.02', 'name' => 'Merawang'],
            ],
            '19.02' => [
                ['code' => '19.02.01', 'name' => 'Membalong'],
                ['code' => '19.02.02', 'name' => 'Tanjungpandan'],
            ],
            '19.03' => [
                ['code' => '19.03.01', 'name' => 'Kelapa'],
                ['code' => '19.03.02', 'name' => 'Tempilang'],
            ],
            '19.71' => [
                ['code' => '19.71.01', 'name' => 'Rangkui'],
                ['code' => '19.71.02', 'name' => 'Bukit Intan'],
            ],
        ];

        foreach ($data as $cityCode => $districts) {
            $city = City::where('code', $cityCode)->firstOrFail();

            foreach ($districts as $district) {
                District::create($district + ['city_id' => $city->id]);
            }
        }
    }
}