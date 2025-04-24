<?php

namespace Database\Seeders\Company;

use App\Models\Branch\Branch;
use App\Models\Company\Company;
use App\Models\Company\CompanyService;
use App\Models\Company\CompanyServiceHistory;
use App\Models\Service\Service;
use App\Models\Service\ServiceMonth;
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
        $company = Company::create([
            'code' => '1Br0ck', // Str::random(6)
            'name' => 'Burningroom Mediction',
            'email_company' => 'burningroommediction@gmail.com',
            // 'email' => Factory::create()->email(),
            'phone' => '08'.Factory::create()->numberBetween(100000000, 999999999),
            'website' => Factory::create()->url(),

            'address' => Factory::create()->streetAddress(),
            'province' => Factory::create()->state(),
            'city' => Factory::create()->city(),
            'district' => Factory::create()->citySuffix(),
            'sub_district' => Factory::create()->streetName(),
            'postal_code' => Factory::create()->postcode(),
            'country' => Factory::create()->country(),

            'pic_name' => 'Burningroom Technology',
            'pic_position' => 'CEO',
            'pic_email' => 'burningroomofficial.co.id@gmail.com',
            'pic_phone' => '08'.Factory::create()->numberBetween(100000000, 999999999),

            'is_active' => true,
            'is_central' => true,
            'is_main' => true,
            'is_lifetime' => true,
            'expires_at' => true ? null : now()->addDays($service->duration_days),
        ]);

        $services = Service::get();
        $serviceMonth = ServiceMonth::where('is_lifetime', true)->first();

        foreach ($services as $service) {
            CompanyService::create([
                'company_id' => $company->id,
                'service_id' => $service->id,
                'service_month_id' => $serviceMonth->id,
                'start_date' => now(),
                'duration_days' => 0,
                'is_lifetime' => true,
            ]);

            CompanyServiceHistory::create([
                'company_id' => $company->id,
                'service_id' => $service->id,
                'service_month_id' => $serviceMonth->id,
                'start_date' => now(),
            ]);
        }

        $roles = [
            ['name' => 'Super Admin'],
            ['name' => 'Dokter'],
            ['name' => 'Perawat'],
            ['name' => 'Apoteker'],
            ['name' => 'Resepsionis'],
            ['name' => 'Kasir'],
            ['name' => 'Pasien'], // Tanpa company_id
        ];

        foreach ($roles as $role) {
            Role::create($role);
        }

        $user = User::create([
            'company_id' => $company->id,
            'name' => $company->pic_name,
            'email' => $company->email_company,
            'username' => strtolower(str_replace(' ', '', $company->pic_name)),
            'password' => bcrypt('12345678'), // Default password, should be changed
            'email_verified_at' => now(),
        ]);

        $user->assignRole(['Super Admin', 'Pasien']);

        $company->oneHealthy()->create([
            'organization_id' => Crypt::encryptString(config('app.one_health.organization_id')),
            'client_id' => Crypt::encryptString(config('app.one_health.client_id')),
            'client_secret' => Crypt::encryptString(config('app.one_health.client_secret')),
        ]);

        Branch::create([
            'company_id' => $company->id,
            'name' => 'Pusat',
        ]);
    }
}
