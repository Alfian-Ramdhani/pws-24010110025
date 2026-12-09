<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\District;
use Illuminate\Database\Seeder;

class DistrictSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $banggai = City::where('code', '72.01')->firstOrFail();
        $donggala = City::where('code', '72.03')->firstOrFail();
        $sigi = City::where('code', '72.10')->firstOrFail();
        $palu = City::where('code', '72.71')->firstOrFail();

        District::create(['city_id' => $banggai->id, 'code' => '72.01.01', 'name' => 'Batui']);
        District::create(['city_id' => $banggai->id, 'code' => '72.01.02', 'name' => 'Bunta']);
        District::create(['city_id' => $banggai->id, 'code' => '72.01.03', 'name' => 'Kintom']);

        District::create(['city_id' => $donggala->id, 'code' => '72.03.04', 'name' => 'Rio Pakava']);
        District::create(['city_id' => $donggala->id, 'code' => '72.03.06', 'name' => 'Dampelas']);
        District::create(['city_id' => $donggala->id, 'code' => '72.03.08', 'name' => 'Banawa']);

        District::create(['city_id' => $sigi->id, 'code' => '72.10.01', 'name' => 'Sigi Biromaru']);
        District::create(['city_id' => $sigi->id, 'code' => '72.10.02', 'name' => 'Palolo']);
        District::create(['city_id' => $sigi->id, 'code' => '72.10.03', 'name' => 'Nokilalaki']);

        District::create(['city_id' => $palu->id, 'code' => '72.71.01', 'name' => 'Palu Timur']);
        District::create(['city_id' => $palu->id, 'code' => '72.71.02', 'name' => 'Palu Barat']);
        District::create(['city_id' => $palu->id, 'code' => '72.71.03', 'name' => 'Palu Selatan']);
    }
}
