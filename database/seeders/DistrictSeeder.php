<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\District;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DistrictSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // kode kota => [kode kecamatan => nama kecamatan]
        $data = [
            '12.07' => ['12.07.01' => 'Gunung Meriah', '12.07.02' => 'Tanjung Morawa'],
            '12.71' => ['12.71.01' => 'Medan Kota', '12.71.02' => 'Medan Sunggal'],
            '12.72' => ['12.72.01' => 'Siantar Timur', '12.72.02' => 'Siantar Barat'],
            '12.75' => ['12.75.01' => 'Binjai Utara', '12.75.02' => 'Binjai Kota'],
        ];

        foreach ($data as $cityCode => $districts) {
            $city = City::where('code', $cityCode)->firstOrFail();

            foreach ($districts as $code => $name) {
                District::updateOrCreate(['code' => $code], ['city_id' => $city->id, 'name' => $name]);
            }
        }
    }
    
}
