<?php

namespace Database\Seeders\Company;

use App\Models\Company\Company;
use App\Models\Company\CompanyServiceHistory;
use App\Models\Service\Service;
use App\Models\Spatie\Role;
use App\Models\User;
use Faker\Factory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Str;

class CompanySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $service = Service::where('is_trial', true)->first();

        $company = Company::create([
            'code' => '1Br0ck', // Str::random(6)
            'name' => 'Burningroom Mediction',
            'company_email' => 'burningroommediction@gmail.com',
            // 'email' => Factory::create()->email(),
            'phone' => '08'.Factory::create()->numberBetween(100000000, 999999999),
            'website' => Factory::create()->url(),

            'address' => Factory::create()->streetAddress(),
            'city' => Factory::create()->city(),
            'province' => Factory::create()->state(),
            'district' => Factory::create()->citySuffix(),
            'sub_district' => Factory::create()->streetName(),
            'postal_code' => Factory::create()->postcode(),
            'country' => Factory::create()->country(),

            'pic_name' => 'Burningroom Technology',
            'pic_position' => 'CEO',
            'pic_phone' => '08'.Factory::create()->numberBetween(100000000, 999999999),

            'is_active' => true,
            'is_central' => true,
            'is_main' => true,
            'service_id' => $service->id,
            'expires_at' => true ? null : now()->addDays($service->duration_days),
        ]);

        CompanyServiceHistory::create([
            'company_id' => $company->id,
            'service_id' => $service->id,
            'start_date' => now(),
            'end_date' => now()->addDays($service->duration_days),
            'duration_days' => $service->duration_days,
            'price' => $service->price,
            'status' => 'active',
        ]);

        Role::create([
            'name' => 'Super Admin',
            'company_id' => $company->id,
        ]);

        $user = User::create([
            'company_id' => $company->id,
            'name' => $company->pic_name,
            'email' => $company->company_email,
            'username' => strtolower(str_replace(' ', '', $company->pic_name)),
            'password' => bcrypt('12345678'), // Default password, should be changed
            'email_verified_at' => now(),
        ]);

        $user->assignRole('Super Admin');

        $company->oneHealthy()->create([
            'organization_id' => Crypt::encryptString(config('app.one_health.organization_id')),
            'client_id' => Crypt::encryptString(config('app.one_health.client_id')),
            'client_secret' => Crypt::encryptString(config('app.one_health.client_secret')),
        ]);
    }
}
