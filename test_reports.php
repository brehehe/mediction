<?php

use App\Livewire\Admin\Report\DoctorPatient\AdminReportDoctorPatientIndex;
use App\Livewire\Admin\Report\Polyclinic\AdminReportPolyclinicIndex;
use Livewire\Livewire;

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

try {
    echo "Testing AdminReportDoctorPatientIndex...\n";
    $component = Livewire::test(AdminReportDoctorPatientIndex::class);
    $component->assertStatus(200);
    echo "AdminReportDoctorPatientIndex loaded successfully.\n";

    echo "Testing AdminReportPolyclinicIndex...\n";
    $component = Livewire::test(AdminReportPolyclinicIndex::class);
    $component->assertStatus(200);
    echo "AdminReportPolyclinicIndex loaded successfully.\n";

    echo "\nAll components tests passed.\n";
} catch (\Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
    echo $e->getTraceAsString() . "\n";
}
