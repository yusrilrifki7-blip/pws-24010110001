<?php

namespace Database\Seeders;

use App\Models\Province;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProvinceSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // updateOrCreate: aman dijalankan berulang kali (tidak error "Duplicate entry")
        Province::updateOrCreate(['code' => 'NTB'], ['name' => 'Nusa Tenggara Barat']);
        Province::updateOrCreate(['code' => 'NTT'], ['name' => 'Nusa Tenggara Timur']);
        Province::updateOrCreate(['code' => 'SUMUT'], ['name' => 'Sumatera Utara']);
    }
}
