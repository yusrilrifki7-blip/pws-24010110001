<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\Province;
use Illuminate\Database\Seeder;

class CitySeeder extends Seeder
{
    public function run(): void
    {
        $province = Province::where('code', 'SUMUT')->firstOrFail();

        $cities = [
            '12.07' => 'Kabupaten Deli Serdang',
            '12.71' => 'Kota Medan',
            '12.72' => 'Kota Pematangsiantar',
            '12.75' => 'Kota Binjai',
        ];

        foreach ($cities as $code => $name) {
            City::updateOrCreate(['code' => $code], ['province_id' => $province->id, 'name' => $name]);
        }
    }
    
}
