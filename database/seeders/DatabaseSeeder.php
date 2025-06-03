<?php

namespace Database\Seeders;

use Database\Seeders\CodeSystem\Encounter\ActCodeSeeder;
use Database\Seeders\CodeSystem\Encounter\ActPrioritySeeder;
use Database\Seeders\CodeSystem\Encounter\EncounterStatusSeeder;
use Database\Seeders\CodeSystem\Encounter\EncounterTypeSeeder;
use Database\Seeders\CodeSystem\Encounter\ParticipationTypeSeeder;
use Database\Seeders\CodeSystem\Encounter\ServiceTypeSeeder;
use Database\Seeders\CodeSystem\Encounter\SystemTypeSeeder;
use Database\Seeders\CodeSystem\Location\AddressUseSeeder as Location_AddressUseSeeder;
use Database\Seeders\CodeSystem\Location\ContactPointSystemSeeder as Location_ContactPointSystemSeeder;
use Database\Seeders\CodeSystem\Location\ContactPointUseSeeder as Location_ContactPointUseSeeder;
use Database\Seeders\CodeSystem\Master\General\AddressTypeSeeder;
use Database\Seeders\CodeSystem\Organization\AddressTypeSeeder as Organization_AddressTypeSeeder;
use Database\Seeders\CodeSystem\Organization\AddressUseSeeder as Organization_AddressUseSeeder;
use Database\Seeders\CodeSystem\Organization\ContactPointSystemSeeder as Organization_ContactPointSystemSeeder;
use Database\Seeders\CodeSystem\Organization\ContactPointUseSeeder as Organization_ContactPointUseSeeder;
use Database\Seeders\CodeSystem\Organization\IdentifierUseSeeder as Organization_IdentifierUseSeeder;
use Database\Seeders\CodeSystem\Location\IdentifierUseSeeder as Location_IdentifierUseSeeder;
use Database\Seeders\CodeSystem\Location\LocationModeSeeder as Location_LocationModeSeeder;
use Database\Seeders\CodeSystem\Location\LocationStatusSeeder as Location_LocationStatusSeeder;
use Database\Seeders\CodeSystem\Organization\OrganizationTypeSeeder;
use Database\Seeders\CodeSystem\Patient\AddressUseSeeder;
use Database\Seeders\CodeSystem\Patient\AdministrativeGenderSeeder;
use Database\Seeders\CodeSystem\Patient\ContactPointSystemSeeder;
use Database\Seeders\CodeSystem\Patient\ContactPointUseSeeder;
use Database\Seeders\CodeSystem\Patient\ContactRelationshipSeeder;
use Database\Seeders\CodeSystem\Patient\IdentifierUseSeeder;
use Database\Seeders\CodeSystem\Patient\MaritalStatusSeeder;
use Database\Seeders\Company\CompanySeeder;
use Database\Seeders\Country\CountrySeeder;
use Database\Seeders\Icd\IcdSeeder;
use Database\Seeders\Region\CitySeeder;
use Database\Seeders\Region\DistrictSeeder;
use Database\Seeders\Region\ProvinceSeeder;
use Database\Seeders\Region\SubDistrictSeeder;
use Database\Seeders\Service\ServiceMonthSeeder;
use Database\Seeders\Service\ServiceSeeder;
use Database\Seeders\Type\TypeSeeder;
use Database\Seeders\Unit\UnitSeeder;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Artisan;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        Artisan::call('optimize:clear');

        $this->call([
            ServiceSeeder::class,
            ServiceMonthSeeder::class,

            // Master
            IdentifierUseSeeder::class,
            AdministrativeGenderSeeder::class,
            AddressUseSeeder::class,
            MaritalStatusSeeder::class,
            ContactRelationshipSeeder::class,
            ContactPointSystemSeeder::class,
            ContactPointUseSeeder::class,

            EncounterStatusSeeder::class,
            ActCodeSeeder::class,
            EncounterTypeSeeder::class,
            ServiceTypeSeeder::class,
            ActPrioritySeeder::class,
            ParticipationTypeSeeder::class,

            UnitSeeder::class,
            TypeSeeder::class,

            // Region
            CountrySeeder::class,
            // ProvinceSeeder::class,
            // CitySeeder::class,
            // DistrictSeeder::class,
            // SubDistrictSeeder::class,

            //Organization
            Organization_IdentifierUseSeeder::class,
            OrganizationTypeSeeder::class,
            Organization_ContactPointSystemSeeder::class,
            Organization_ContactPointUseSeeder::class,
            Organization_AddressUseSeeder::class,
            Organization_AddressTypeSeeder::class,

            // Location
            Location_IdentifierUseSeeder::class,
            Location_LocationStatusSeeder::class,
            Location_LocationModeSeeder::class,
            Location_ContactPointSystemSeeder::class,
            Location_ContactPointUseSeeder::class,
<<<<<<< HEAD
            Location_AddressUseSeeder::class
=======
            Location_AddressUseSeeder::class,
            // Company
            CompanySeeder::class,


            // Icd
            IcdSeeder::class,
>>>>>>> f4d6fea61b70435877d4656f4fcf964c6d806268
        ]);
    }
}
