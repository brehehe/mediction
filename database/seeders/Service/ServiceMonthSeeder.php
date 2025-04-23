<?php

namespace Database\Seeders\Service;

use App\Models\Service\ServiceMonth;
use Illuminate\Database\Seeder;

class ServiceMonthSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //

        $serviceMonths = [
            [
                'name' => '14 (Trial)',
                'description' => '14 Hari (Trial)',
                'duration_days' => 14,
                'price' => 0,
                'is_trial' => true,
            ],
            [
                'name' => '1 Bulan',
                'description' => '1 Bulan',
                'duration_days' => 30,
                'price' => 100000,
                'is_trial' => false,
            ],
            [
                'name' => '3 Bulan',
                'description' => '3 Bulan',
                'duration_days' => 90,
                'price' => 200000,
                'is_trial' => false,
            ],
            [
                'name' => '6 Bulan',
                'description' => '6 Bulan',
                'duration_days' => 180,
                'price' => 300000,
                'is_trial' => false,
            ],
            [
                'name' => '1 Tahun',
                'description' => '1 Tahun',
                'duration_days' => 365,
                'price' => 500000,
                'is_trial' => false,
            ],
            [
                'name' => 'Lifetime',
                'description' => 'Lifetime',
                'duration_days' => 0,
                'price' => 0,
                'is_trial' => false,
                'is_lifetime' => true,
            ],
        ];

        foreach ($serviceMonths as $serviceMonth) {
            ServiceMonth::create($serviceMonth);
        }
    }
}
