<?php

namespace Database\Seeders\CodeSystem\Patient;

use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use App\Models\Master\CodeSystem\Patient\AddressUse;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class AddressUseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $datas = [
            [
                'code'       => 'home',
                'display'    => 'Home',
                'definition' => 'A communication address at a home.',
            ],
            [
                'code'       => 'work',
                'display'    => 'Work',
                'definition' => 'An office address. First choice for business related contacts during business hours.',
            ],
            [
                'code'       => 'temp',
                'display'    => 'Temporary',
                'definition' => 'A temporary address. The period can provide more detailed information.',
            ],
            [
                'code'       => 'old',
                'display'    => 'Old / Incorrect',
                'definition' => 'This address is no longer in use (or was never correct but retained for records).',
            ],
            [
                'code'       => 'billing',
                'display'    => 'Billing',
                'definition' => 'An address to be used to send bills, invoices, receipts etc.',
            ],
        ];

        foreach ($datas as $key => $value) {
            AddressUse::create([
                'code'       => Str::lower($value['code']),
                'display'    => $value['display'],
                'definition' => $value['definition'],
            ]);
        }
    }
}
