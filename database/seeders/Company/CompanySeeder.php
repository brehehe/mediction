<?php

namespace Database\Seeders\Company;

use Illuminate\Support\Str;
use App\Models\Company\Company;
use Faker\Factory;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Support\Facades\Crypt;

class CompanySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $company = Company::create([
            'code'    => '1Br0ck', //Str::random(6)
            'name'    => "Burningroom Mediction",
            'email'   => Factory::create()->companyEmail(),
            'phone'   => Factory::create()->phoneNumber(),
            'website' => Factory::create()->url(),

            'address'     => Factory::create()->address(),
            'city'        => Factory::create()->city(),
            'state'       => Factory::create()->state(),
            'postal_code' => Factory::create()->postcode(),
            'country'     => Factory::create()->country(),

            'is_central' => true
        ]);

        $company->oneHealthy()->create([
            'organization_id' => Crypt::encryptString(config('app.one_health.organization_id')),
            'client_id'       => Crypt::encryptString(config('app.one_health.client_id')),
            'client_secret'   => Crypt::encryptString(config('app.one_health.client_secret')),
        ]);
    }
}
