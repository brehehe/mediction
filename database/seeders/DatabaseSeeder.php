<?php

namespace Database\Seeders;

use App\Models\User;
use Database\Seeders\CodeSystem\Patient\AddressUseSeeder;
use Database\Seeders\CodeSystem\Patient\AdministrativeGenderSeeder;
use Database\Seeders\CodeSystem\Patient\ContactPointSystemSeeder;
use Database\Seeders\CodeSystem\Patient\ContactPointUseSeeder;
use Database\Seeders\CodeSystem\Patient\ContactRelationshipSeeder;
use Database\Seeders\CodeSystem\Patient\IdentifierUseSeeder;
use Database\Seeders\CodeSystem\Patient\MaritalStatusSeeder;
use Database\Seeders\Company\CompanySeeder;
use Database\Seeders\Service\ServiceSeeder;
use Database\Seeders\Type\TypeSeeder;
use Database\Seeders\Unit\UnitSeeder;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            ServiceSeeder::class,
            CompanySeeder::class,
            //master
            IdentifierUseSeeder::class,
            AdministrativeGenderSeeder::class,
            AddressUseSeeder::class,
            MaritalStatusSeeder::class,
            ContactRelationshipSeeder::class,
            ContactPointSystemSeeder::class,
            ContactPointUseSeeder::class,
            
            UnitSeeder::class,
            TypeSeeder::class,
        ]);
    }
}
