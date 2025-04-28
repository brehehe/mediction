<?php

namespace Database\Seeders\CodeSystem\Encounter;

use App\Models\Master\CodeSystem\Encounter\EncounterType;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class EncounterTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $datas = [
            [
                'code'       => 'ADMS',
                'display'    => 'Annual diabetes mellitus screening',
                'definition' => null,
            ],
            [
                'code'       => 'BD/BM-clin	',
                'display'    => 'Bone drilling/bone marrow punction in clinic',
                'definition' => null,
            ],
            [
                'code'       => 'CCS60',
                'display'    => 'Infant colon screening - 60 minutes',
                'definition' => null,
            ],
            [
                'code'       => 'OKI',
                'display'    => 'Outpatient Kenacort injection',
                'definition' => null,
            ],
        ];

        foreach ($datas as $key => $value) {
            EncounterType::create([
                'code'       => $value['code'],
                'display'    => $value['display'],
                'definition' => $value['definition'],
            ]);
        }
    }
}
