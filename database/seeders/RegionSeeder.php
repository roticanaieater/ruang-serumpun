<?php

namespace Database\Seeders;

use App\Models\Region;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RegionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::transaction(function (): void {
            $indonesia = $this->saveRegion([
                'parent_id'=> null,
                'name'=> 'Indonesia',
                'slug'=> 'indonesia',
                'region_type'=> 'country',
                'region_group'=> 'indonesia',
                'country_code'=> 'ID',
                'iso_code'=> 'ID',
                'flag_path'=> null,
                'short_code'=> null,
                'subtitle'=> null,
                'sort_order'=> 1,
                'is_selectable'=> false,
                'is_active'=> true,
            ]);

            $malaysia = $this->saveRegion([
                'parent_id'=> null,
                'name'=> 'Malaysia',
                'slug'=> 'malaysia',
                'region_type'=> 'country',
                'region_group'=> 'malaysia',
                'country_code'=> 'MY',
                'iso_code'=> 'MY',
                'flag_path'=> null,
                'short_code'=> null,
                'subtitle'=> null,
                'sort_order'=> 2,
                'is_selectable'=> false,
                'is_active'=> true,
            ]);

            $indonesiaProvinces = [
                ['aceh', 'Aceh'],
                ['sumatera-utara', 'Sumatera Utara'],
                ['sumatera-barat', 'Sumatera Barat'],
                ['riau', 'Riau'],
                ['kepulauan-riau', 'Kepulauan Riau'],
                ['jambi', 'Jambi'],
                ['sumatera-selatan', 'Sumatera Selatan'],
                ['bangka-belitung', 'Bangka Belitung'],
                ['bengkulu', 'Bengkulu'],
                ['lampung', 'Lampung'],
                ['dki-jakarta', 'DKI Jakarta'],
                ['jawa-barat', 'Jawa Barat'],
                ['jawa-tengah', 'Jawa Tengah'],
                ['di-yogyakarta', 'DI Yogyakarta'],
                ['jawa-timur', 'Jawa Timur'],
                ['banten', 'Banten'],
                ['bali', 'Bali'],
                ['nusa-tenggara-barat', 'Nusa Tenggara Barat'],
                ['nusa-tenggara-timur', 'Nusa Tenggara Timur'],
                ['kalimantan-barat', 'Kalimantan Barat'],
                ['kalimantan-tengah', 'Kalimantan Tengah'],
                ['kalimantan-selatan', 'Kalimantan Selatan'],
                ['kalimantan-timur', 'Kalimantan Timur'],
                ['kalimantan-utara', 'Kalimantan Utara'],
                ['sulawesi-utara', 'Sulawesi Utara'],
                ['gorontalo', 'Gorontalo'],
                ['sulawesi-tengah', 'Sulawesi Tengah'],
                ['sulawesi-barat', 'Sulawesi Barat'],
                ['sulawesi-selatan', 'Sulawesi Selatan'],
                ['sulawesi-tenggara', 'Sulawesi Tenggara'],
                ['maluku', 'Maluku'],
                ['maluku-utara', 'Maluku Utara'],
                ['papua', 'Papua'],
                ['papua-barat', 'Papua Barat'],
                ['papua-selatan', 'Papua Selatan'],
                ['papua-tengah', 'Papua Tengah'],
                ['papua-pegunungan', 'Papua Pegunungan'],
                ['papua-barat-daya', 'Papua Barat Daya'],
            ];

            forEach ($indonesiaProvinces as $index => [$slug, $name]) {
                $this -> saveRegion([
                    'parent_id'=> $indonesia->id,
                    'name'=> $name,
                    'slug'=> $slug,
                    'region_type'=> 'province',
                    'region_group'=> 'indonesia',
                    'country_code'=> 'ID',
                    'iso_code'=> null,
                    'flag_path'=> null,
                    'short_code'=> null,
                    'subtitle'=> null,
                    'sort_order'=> $index + 1,
                    'is_selectable'=> true,
                    'is_active'=> true,
                ]);
            };

            $malaysiaStates = [
                ['johor', 'Johor', 'JHR', 'Flag_of_Johor.svg'],
                ['kedah', 'Kedah', 'KDH', 'Flag_of_Kedah.svg'],
                ['kelantan', 'Kelantan', 'KTN', 'Flag_of_Kelantan.svg'],
                ['melaka', 'Melaka', 'MLK', 'Flag_of_Malacca.svg'],
                ['negeri-sembilan', 'Negeri Sembilan', 'NSN', 'Flag_of_Negeri_Sembilan.svg'],
                ['pahang', 'Pahang', 'PHG', 'Flag_of_Pahang.svg'],
                ['perak', 'Perak', 'PRK', 'Flag_of_Perak.svg'],
                ['perlis', 'Perlis', 'PLS', 'Flag_of_Perlis.svg'],
                ['pulau-pinang', 'Pulau Pinang', 'PNG', 'Flag_of_Penang_(Malaysia).svg'],
                ['sabah', 'Sabah', 'SBH', 'Flag_of_Sabah.svg'],
                ['sarawak', 'Sarawak', 'SWK', 'Flag_of_Sarawak.svg'],
                ['selangor', 'Selangor', 'SGR', 'Flag_of_Selangor.svg'],
                ['terengganu', 'Terengganu', 'TRG', 'Flag_of_Terengganu.svg'],
            ];

            forEach ($malaysiaStates as $index => [$slug, $name, $shortCode, $flagFile]) {
                $this -> saveRegion([
                    'parent_id'=> $malaysia->id,
                    'name'=> $name,
                    'slug'=> $slug,
                    'region_type'=> 'province',
                    'region_group'=> 'malaysia',
                    'country_code'=> 'MY',
                    'iso_code'=> null,
                    'flag_path'=> "images/flags/regions/{$flagFile}",
                    'short_code'=> $shortCode,
                    'subtitle'=> null,
                    'sort_order'=> $index + 1,
                    'is_selectable'=> true,
                    'is_active'=> true,
                ]);
            };

            $malaysiaFederalTerritories = [
                ['kuala-lumpur', 'W.P. Kuala Lumpur', 'KUL', 'Flag_of_Kuala_Lumpur,_Malaysia.svg'],
                ['labuan', 'W.P. Labuan', 'LBN', 'Flag_of_Labuan.svg'],
                ['putrajaya', 'W.P. Putrajaya', 'PJY', 'Flag_of_Putrajaya.svg'],
            ];


            forEach ($malaysiaFederalTerritories as $index => [$slug, $name, $shortCode, $flagFile]) {
                $this -> saveRegion([
                    'parent_id'=> $malaysia->id,
                    'name'=> $name,
                    'slug'=> $slug,
                    'region_type'=> 'federal_territory',
                    'region_group'=> 'malaysia',
                    'country_code'=> 'MY',
                    'iso_code'=> null,
                    'flag_path'=> "images/flags/regions/{$flagFile}",
                    'short_code'=> null,
                    'subtitle'=> null,
                    'sort_order'=> $index + 1,
                    'is_selectable'=> true,
                    'is_active'=> true,
                ]);
            };

            $otherRegions = [
                [
                    'slug' => 'brunei',
                    'name' => 'Brunei Darussalam',
                    'subtitle' => 'Negara Brunei Darussalam',
                    'country_code' => 'BN',
                    'region_type' => 'country',
                    'flag_file' => 'Flag_of_Brunei.svg',
                ],
                [
                    'slug' => 'singapura',
                    'name' => 'Singapura',
                    'subtitle' => 'Republik Singapura',
                    'country_code' => 'SG',
                    'region_type' => 'country',
                    'flag_file' => 'Flag_of_Singapore.svg',
                ],
                [
                    'slug' => 'thailand-selatan',
                    'name' => 'Thailand Selatan',
                    'subtitle' => 'Patani, Yala, Narathiwat',
                    'country_code' => 'TH',
                    'region_type' => 'subregion',
                    'flag_file' => 'patani.svg',
                ],
                [
                    'slug' => 'timor-leste',
                    'name' => 'Timor-Leste',
                    'subtitle' => 'República Democrática de Timor-Leste',
                    'country_code' => 'TL',
                    'region_type' => 'country',
                    'flag_file' => 'Flag_of_East_Timor.svg',
                ],
            ];

            foreach ($otherRegions as $index => $region){
                $this->saveRegion([
                    'parent_id' => null,
                    'name' => $region['name'],
                    'slug' => $region['slug'],
                    'region_type' => $region['region_type'],
                    'region_group' => 'lainnya',
                    'country_code' => $region['country_code'],
                    'iso_code' => null,
                    'flag_path' => 'images/flags/countries/' . $region['flag_file'],
                    'short_code' => null,
                    'subtitle' => $region['subtitle'],
                    'sort_order' => $index + 1,
                    'is_selectable' => true,
                    'is_active' => true,
                ]);
            }
        });
    }

    private function saveRegion(array $attributes): Region {
        return Region::updateOrCreate(
            ['slug' => $attributes['slug']],
            $attributes
        );
    }
}
