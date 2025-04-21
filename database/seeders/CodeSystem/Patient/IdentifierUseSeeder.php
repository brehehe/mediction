<?php

namespace Database\Seeders\CodeSystem\Patient;

use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use App\Models\Master\CodeSystem\Patient\IdentifierUse;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class IdentifierUseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $datas = [
            [
                'code'       => 'usual',
                'display'    => 'Usual',
                'definition' => 'The identifier recommended for display and use in real-world interactions which should be used when such identifier is different from the "official" identifier.',
            ],
            [
                'code'       => 'official',
                'display'    => 'Official',
                'definition' => 'The identifier considered to be most trusted for the identification of this item. Sometimes also known as "primary" and "main". The determination of "official" is subjective and implementation guides often provide additional guidelines for use.',
            ],
            [
                'code'       => 'temp',
                'display'    => 'Temp',
                'definition' => 'A temporary identifier.',
            ],
            [
                'code'       => 'secondary',
                'display'    => 'Secondary',
                'definition' => 'An identifier that was assigned in secondary use - it serves to identify the object in a relative context, but cannot be consistently assigned to the same object again in a different context.',
            ],
            [
                'code'       => 'old',
                'display'    => 'Old',
                'definition' => 'The identifier id no longer considered valid, but may be relevant for search purposes. E.g. Changes to identifier schemes, account merges, etc.',
            ],
        ];

        foreach ($datas as $key => $value) {
            IdentifierUse::create([
                'code'       => Str::lower($value['code']),
                'display'    => $value['display'],
                'definition' => $value['definition'],
            ]);
        }
    }
}
