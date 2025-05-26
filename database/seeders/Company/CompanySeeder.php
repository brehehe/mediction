<?php

namespace Database\Seeders\Company;

use App\Models\Branch\Branch;
use App\Models\Company\Company;
use App\Models\Company\CompanyDetail;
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
use App\Helpers\RoleHelper;
use App\Models\Master\CodeSystem\Patient\AdministrativeGender;
use App\Models\Role\RoleCompany;
use App\Models\User\UserDetail;

class CompanySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            ['name' => 'Super Admin'],
            ['name' => 'Dokter'],
            ['name' => 'Perawat'],
            ['name' => 'Apoteker'],
            ['name' => 'Resepsionis'],
            ['name' => 'Kasir'],
            ['name' => 'Pasien'], // Tanpa company_id
            ['name' => 'Medis'],
        ];

         foreach ($roles as $role) {
            Role::create([
                'name'        => $role['name'],
                'guard_name'  => 'web',
            ]);
        }




        $company_datas = [
            [
                'code'    => '1Br0ck',                                                      // Str::random(6)
                'name'    => 'Burningroom Mediction',
                'email'   => 'burningroommediction@gmail.com',
                'phone'   => '08'.Factory::create()->numberBetween(100000000, 999999999),
                'website' => 'https://burningroom.co.id',

                'address'      => Factory::create()->streetAddress(),
                'province'     => Factory::create()->state(),
                'city'         => Factory::create()->city(),
                'district'     => Factory::create()->citySuffix(),
                'sub_district' => Factory::create()->streetName(),
                'postal_code'  => Factory::create()->postcode(),
                'country'      => 'Indonesia',

                'pic_name'     => 'Burningroom Technology',
                'pic_position' => 'CEO',
                'pic_email'    => 'burningroomofficial.co.id@gmail.com',
                'pic_phone'    => '08'.Factory::create()->numberBetween(100000000, 999999999),

                'is_active'   => true,
                'is_central'  => true,
                'is_main'     => true,
                'is_lifetime' => true,
                'expires_at'  => true ? null : now()->addDays($service->duration_days),

                'roles'      => ['Super Admin', 'Pasien'],
                'one_health' => [
                    'organization_id' => config('app.one_health.organization_id'),
                    'client_id'       => config('app.one_health.client_id'),
                    'client_secret'   => config('app.one_health.client_secret'),
                ],
                'branch' => 'Pusat',
                'medicine_types' => [
                    [
                        'name'=>'Paten',
                        'service_price' => 1000,
                        'is_single' => true,
                    ],
                    [
                        'name'=>'Puyer',
                        'service_price' => 1000,
                        'is_single' => false,
                    ],
                    [
                        'name'=>'Capsule',
                        'service_price' => 500,
                        'is_single' => false,
                    ],
                    [
                        'name'=>'Syrup',
                        'service_price' => 2000,
                        'is_single' => false,
                    ],
                    [
                        'name'=>'Cream',
                        'service_price' => 1500,
                        'is_single' => false,
                    ],
                    [
                        'name'=>'Mix',
                        'service_price' => 1000,
                        'is_single' => false,
                    ],
                ],
            ],
            [
                'code'    => '2P5mpn',                                                     // Str::random(6)
                'name'    => 'PRAKTIK SWASTA MANDIRI drg Pradipto Natryo Nugroho,Sp.KG',
                'email'   => 'pradiptopradipto31@gmail.com',
                'phone'   => '031123456',
                'website' => null,

                'address'      => "Jl. Raya Jemursari No.240A, Surabaya",
                'province'     => 'Jawa Timur',
                'city'         => 'Kota Surabaya',
                'district'     => 'Wonocolo',
                'sub_district' => null,
                'postal_code'  => null,
                'country'      => 'Indonesia',

                'pic_name'     => 'Pradipto Natryo Nugroho,Sp.KG',
                'pic_position' => 'CEO',
                'pic_email'    => "pradiptopradipto31@gmail.com",
                'pic_phone'    => '031123456',

                'is_active'   => true,
                'is_central'  => true,
                'is_main'     => true,
                'is_lifetime' => true,
                'expires_at'  => true ? null : now()->addDays($service->duration_days),

                'roles'  => ['Medis', 'Pasien'],
                'one_health' => [
                    // 'organization_id' => config('app.one_health.organization_id'),
                    // 'client_id'       => config('app.one_health.client_id'),
                    // 'client_secret'   => config('app.one_health.client_secret'),
                ],

                'company_detail' => [
                    'one_health_code'   => '1004946874',
                    'facility_code'     => '35780100662',
                    'organization_id'   => '100494687',
                    'longitude'         => '112.75353',
                    'latitude'          => '-7.31622',
                    'province_code'     => '35',
                    'city_code'         => '3578',
                    'district_code'     => '357802',
                    'sub_district_code' => null,
                ],

                'branch' => 'Pusat',
                'medicine_types' => [
                    [
                        'name'=>'Paten',
                        'service_price' => 1000,
                        'is_single' => true,
                    ],
                    [
                        'name'=>'Puyer',
                        'service_price' => 1000,
                        'is_single' => false,
                    ],
                    [
                        'name'=>'Capsule',
                        'service_price' => 500,
                        'is_single' => false,
                    ],
                    [
                        'name'=>'Syrup',
                        'service_price' => 2000,
                        'is_single' => false,
                    ],
                    [
                        'name'=>'Cream',
                        'service_price' => 1500,
                        'is_single' => false,
                    ],
                    [
                        'name'=>'Mix',
                        'service_price' => 1000,
                        'is_single' => false,
                    ],
                ],
            ]
        ];

        foreach ($company_datas as $key => $company_data) {
            $company = Company::create([
                'code'    => $company_data['code'],
                'name'    => $company_data['name'],
                'email'   => $company_data['email'],
                'phone'   => $company_data['phone'],
                'website' => $company_data['website'],

                'address'      => $company_data['address'],
                'province'     => $company_data['province'],
                'city'         => $company_data['city'],
                'district'     => $company_data['district'],
                'sub_district' => $company_data['sub_district'],
                'postal_code'  => $company_data['postal_code'],
                'country'      => $company_data['country'],

                'pic_name'     => $company_data['pic_name'],
                'pic_position' => $company_data['pic_position'],
                'pic_email'    => $company_data['pic_email'],
                'pic_phone'    => $company_data['pic_phone'],

                'is_active'   => $company_data['is_active'],
                'is_central'  => $company_data['is_central'],
                'is_main'     => $company_data['is_main'],
                'is_lifetime' => $company_data['is_lifetime'],
                'expires_at'  => $company_data['expires_at'],
            ]);

            $roles = Role::get();

            foreach ($roles as $role) {
                RoleCompany::create([
                    'role_id'    => $role->uuid,
                    'company_id' => $company->id,
                ]);
            }

            $user = User::create([
                'name'              => $company->pic_name,
                'email'             => $company->email_company,
                'username'          => strtolower(str_replace(' ', '', $company->pic_name)),
                'password'          => bcrypt('12345678'),                                     // Default password, should be changed
                'email_verified_at' => now(),
            ]);

            UserDetail::create([
                'user_id' => $user->id,
                'administrative_gender'=>AdministrativeGender::first()->code,
                'address' => $company->address,
                'status' => 'active',
                'company_id' => $company->id,
            ]);

            RoleHelper::assignRoleToUserInCompany($user, 'Super Admin', $company->id);

            // 1. Buat user baru
            $dokter = User::create([
                'name'              => 'Dokter ' . $company->name,
                'email'             => 'dokter.' . strtolower(str_replace(' ', '', $company->name)) . '@example.com',
                'username'          => 'dokter' . strtolower(str_replace(' ', '', $company->name)),
                'password'          => bcrypt('12345678'), // Default password, sebaiknya diganti nanti
                'email_verified_at' => now(),
            ]);

            // 2. Detail user dokter
            UserDetail::create([
                'user_id' => $dokter->id,
                'administrative_gender' => AdministrativeGender::first()->code,
                'address' => $company->address,
                'status' => 'active',
                'company_id' => $company->id,
            ]);

            // 3. Assign role Dokter ke user tersebut
            RoleHelper::assignRoleToUserInCompany($dokter, 'Dokter', $company->id);


            if (isset($company_data['one_health']['organization_id'])) {
                $company->oneHealthy()->create([
                    'organization_id' => Crypt::encryptString($company_data['one_health']['organization_id']),
                    'client_id'       => Crypt::encryptString($company_data['one_health']['client_id']),
                    'client_secret'   => Crypt::encryptString($company_data['one_health']['client_secret']),
                ]);
            }

            if (isset($company_data['company_detail'])) {
                $company?->companyDetail()->create(
                    [
                        'one_health_code'   => $company_data['company_detail']['one_health_code'],
                        'facility_code'     => $company_data['company_detail']['facility_code'],
                        'organization_id'   => $company_data['company_detail']['organization_id'],
                        'longitude'         => $company_data['company_detail']['longitude'],
                        'latitude'          => $company_data['company_detail']['latitude'],
                        'province_code'     => $company_data['company_detail']['province_code'],
                        'city_code'         => $company_data['company_detail']['city_code'],
                        'district_code'     => $company_data['company_detail']['district_code'],
                        'sub_district_code' => $company_data['company_detail']['sub_district_code'],
                    ]
                );
            }

            Branch::create([
                'company_id' => $company->id,
                'name'       => $company_data['branch'],
            ]);

            foreach ($company_data['medicine_types'] as $medicine_type) {
                $company->medicineTypes()->create([
                    'name' => $medicine_type['name'],
                    'service_price' => $medicine_type['service_price'],
                    'is_single' => $medicine_type['is_single'],
                ]);
            }
        }
    }
}
