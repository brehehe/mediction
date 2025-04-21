<?php

namespace Database\Seeders\CodeSystem\Patient;

use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use App\Models\Master\CodeSystem\Patient\MaritalStatus;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class MaritalStatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $datas = [
            [
                'code'       => 'A',
                'display'    => 'Annulled',
                'definition' => 'Marriage contract has been declared null and to not have existed',
            ],
            [
                'code'       => 'D',
                'display'    => 'Divorced',
                'definition' => 'Marriage contract has been declared dissolved and inactive',
            ],
            [
                'code'       => 'I',
                'display'    => 'Interlocutory',
                'definition' => 'Subject to an Interlocutory Decree.',
            ],
            [
                'code'       => 'L',
                'display'    => 'Legally Separated',
                'definition' => null,
            ],
            [
                'code'       => 'M',
                'display'    => 'Married',
                'definition' => 'A current marriage contract is active',
            ],
            [
                'code'       => 'C',
                'display'    => 'Common Law',
                'definition' => "a marriage recognized in some jurisdictions and based on the parties' agreement to consider themselves married and can also be based on documentation of cohabitation.",
            ],
            [
                'code'       => 'P',
                'display'    => 'Polygamous',
                'definition' => 'More than 1 current spouse',
            ],
            [
                'code'       => 'T',
                'display'    => 'Domestic partner',
                'definition' => 'Person declares that a domestic partner relationship exists.',
            ],
            [
                'code'       => 'U',
                'display'    => 'Unmarried',
                'definition' => 'Currently not in a marriage contract.',
            ],
            [
                'code'       => 'S',
                'display'    => 'Never Married',
                'definition' => 'No marriage contract has ever been entered',
            ],
            [
                'code'       => 'W',
                'display'    => 'Widowed',
                'definition' => 'The spouse has died',
            ],
            [
                'code'       => 'UNK',
                'display'    => 'Unknown',
                'definition' => '**Description:**A proper value is applicable, but not known.',
            ],
        ];

        foreach ($datas as $key => $value) {
            MaritalStatus::create([
                'code'       => Str::upper($value['code']),
                'display'    => $value['display'],
                'definition' => $value['definition'],
            ]);
        }
    }
}
