<?php

namespace Database\Seeders\Region;

use App\Http\Controllers\API\OneHealth\Auth\AuthController;
use App\Http\Controllers\API\OneHealth\MasterData\RegionController;
use App\Models\Master\Region\City;
use App\Models\Master\Region\District;
use App\Models\Master\Region\Province;
use App\Models\Master\Region\SubDistrict;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class RegionSeeder extends Seeder
{
    public $url;

    public function __construct()
    {
        $this->url = config('app.one_health.url');
    }

    public function run(): void
    {
        $access_token = Cache::get('accessToken');

        if (empty($access_token)) {
            (new AuthController)->accessToken();
            $access_token = Cache::get('accessToken');
        }

        // Helper untuk fetch data dengan retry
        $fetchData = function ($url, $params = []) use (&$access_token) {
            for ($attempt = 0; $attempt < 3; $attempt++) {
                $response = Http::withToken($access_token['access_token'] ?? '')
                                ->withOptions(['verify' => false])
                                ->get($url, $params);

                // Handle unauthorized
                if ($response->unauthorized()) {
                    (new AuthController)->accessToken();
                    $access_token = Cache::get('accessToken');
                    continue;
                }

                $data = json_decode($response->body(), true)['data'] ?? [];

                if (!empty($data)) {
                    return $data;
                }
            }

            return [];
        };

        $provinces = $fetchData($this->url . "/masterdata/v1/provinces");

        foreach ($provinces as $province) {
            Province::updateOrCreate(
                ['code' => $province['code']],
                [
                    'parent_code' => $province['parent_code'],
                    'bps_code'    => $province['bps_code'],
                    'name'        => $province['name'],
                ]
            );

            $cities = $fetchData($this->url . "/masterdata/v1/cities", [
                'province_codes' => $province['code'],
            ]);

            foreach ($cities as $city) {
                City::updateOrCreate(
                    [
                        'code'        => $city['code'],
                        'parent_code' => $city['parent_code'],
                    ],
                    [
                        'bps_code'    => $city['bps_code'],
                        'name'        => $city['name'],
                    ]
                );

                $districts = $fetchData($this->url . "/masterdata/v1/districts", [
                    'city_codes' => $city['code'],
                ]);

                foreach ($districts as $district) {
                    District::updateOrCreate(
                        [
                            'code'        => $district['code'],
                            'parent_code' => $district['parent_code'],
                        ],
                        [
                            'bps_code'    => $district['bps_code'],
                            'name'        => $district['name'],
                        ]
                    );

                    $sub_districts = $fetchData($this->url . "/masterdata/v1/sub-districts", [
                        'district_codes' => $district['code'],
                    ]);

                    foreach ($sub_districts as $sub_district) {
                        SubDistrict::updateOrCreate(
                            [
                                'code'        => $sub_district['code'],
                                'parent_code' => $sub_district['parent_code'],
                            ],
                            [
                                'bps_code'    => $sub_district['bps_code'],
                                'name'        => $sub_district['name'],
                            ]
                        );
                    }
                }
            }
        }
    }   
}
