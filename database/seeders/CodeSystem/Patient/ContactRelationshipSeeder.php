<?php

namespace Database\Seeders\CodeSystem\Patient;

use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Master\CodeSystem\Patient\ContactRelationship;

class ContactRelationshipSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $datas = [
            [
                'code'       => 'BP',
                'display'    => 'Billing contact person',
                'definition' => 'Billing contact person',
            ],
            [
                'code'       => 'CP',
                'display'    => 'Contact person',
                'definition' => 'Contact person',
            ],
            [
                'code'       => 'EP',
                'display'    => 'Emergency contact person',
                'definition' => 'Emergency contact person',
            ],
            [
                'code'       => 'PR',
                'display'    => 'Person preparing referral',
                'definition' => 'Person preparing referral',
            ],
            [
                'code'       => 'E',
                'display'    => 'Employer',
                'definition' => 'Employer',
            ],
            [
                'code'       => 'C',
                'display'    => 'Emergency Contact',
                'definition' => 'Emergency Contact',
            ],
            [
                'code'       => 'F',
                'display'    => 'Federal Agency',
                'definition' => 'Federal Agency',
            ],
            [
                'code'       => 'I',
                'display'    => 'Insurance Company',
                'definition' => 'Insurance Company',
            ],
            [
                'code'       => 'N',
                'display'    => 'Next-of-Kin',
                'definition' => 'Next-of-Kin',
            ],
            [
                'code'       => 'S',
                'display'    => 'State Agency',
                'definition' => 'State Agency',
            ],
            [
                'code'       => 'U',
                'display'    => 'Unknown',
                'definition' => 'Unknown',
            ],

        ];

        foreach ($datas as $key => $value) {
            ContactRelationship::create([
                'code'       => Str::upper($value['code']),
                'display'    => $value['display'],
                'definition' => $value['definition'],
            ]);
        }
    }
}
