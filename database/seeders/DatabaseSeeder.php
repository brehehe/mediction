<?php

namespace Database\Seeders;

use App\Models\User;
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
            UnitSeeder::class,
            TypeSeeder::class,
        ]);
    }
}
