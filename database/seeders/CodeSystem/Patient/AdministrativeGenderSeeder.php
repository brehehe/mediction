<?php

namespace Database\Seeders\CodeSystem\Patient;

use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Master\CodeSystem\Patient\AdministrativeGender;

class AdministrativeGenderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $datas = [
            [
                'code'       => 'male',
                'display'    => 'Male',
                'definition' => 'Male.',
                'comments'   => 'Male',
            ],
            [
                'code'       => 'female',
                'display'    => 'Female',
                'definition' => 'Female.',
                'comments'   => 'Female',
            ],
            [
                'code'       => 'other',
                'display'    => 'Other',
                'definition' => 'Other.',
                'comments'   => 'The administrative gender is a value other than male/female/unknown. Where this value is selected, systems may often choose to include an extension with the localized more specific value.',
            ],
            [
                'code'       => 'unknown',
                'display'    => 'Unknown',
                'definition' => 'Unknown.',
                'comments'   => "A proper value is applicable, but not known. Usage Notes: This means the actual value is not known. If the only thing that is unknown is how to properly express the value in the necessary constraints (value set, datatype, etc.), then the OTH or UNC flavor should be used. No properties should be included for a datatype with this property unless: Those properties themselves directly translate to a semantic of 'unknown'. (E.g. a local code sent as a translation that conveys 'unknown') Those properties further qualify the nature of what is unknown. (E.g. specifying a use code of 'H' and a URL prefix of 'tel:' to convey that it is the home phone number that is unknown.)",
            ],
        ];

        foreach ($datas as $key => $value) {
            AdministrativeGender::create([
                'code'       => Str::lower($value['code']),
                'display'    => $value['display'],
                'definition' => $value['definition'],
                'comments'   => $value['comments'],
            ]);
        }
    }
}
