<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\Province;
use Illuminate\Database\Seeder;

class CitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $province = Province::where('code', 'SULTENG')->firstOrFail();

        City::create(['province_id' => $province->id, 'code' => '72.01', 'name' => 'Kabupaten Banggai']);
        City::create(['province_id' => $province->id, 'code' => '72.03', 'name' => 'Kabupaten Donggala']);
        City::create(['province_id' => $province->id, 'code' => '72.10', 'name' => 'Kabupaten Sigi']);
        City::create(['province_id' => $province->id, 'code' => '72.71', 'name' => 'Kota Palu']);
    }
}
