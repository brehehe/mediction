<?php

namespace Database\Seeders\Service;

use App\Models\Service\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Free Demo
        Service::create([
            'name' => 'Demo',
            'description' => '14-day trial period',
            'price' => 0,
            'duration_days' => 14,
            'is_trial' => true,
            'is_active' => true,
        ]);

        // Basic Plan
        Service::create([
            'name' => 'Basic',
            'description' => 'Monthly subscription',
            'price' => 100000,
            'duration_days' => 30,
            'is_trial' => false,
            'is_active' => true,
        ]);

        // Premium Plan
        Service::create([
            'name' => 'Premium',
            'description' => 'Annual subscription',
            'price' => 1000000,
            'duration_days' => 365,
            'is_trial' => false,
            'is_active' => true,
        ]);
    }
}
