<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Transaction\Transaction;
use Illuminate\Support\Facades\DB;

echo "Doctor -> Patients:\n";
$drq = Transaction::whereNotNull('doctor_id')
    ->whereNotNull('patient_id')
    ->where('status', 'completed')
    ->with(['doctor:id,name', 'patient:id,name'])
    ->select('doctor_id', 'patient_id', DB::raw('count(*) as total_visits'), DB::raw('MAX(date) as last_visit'))
    ->groupBy('doctor_id', 'patient_id')
    ->limit(5)
    ->get();

foreach($drq as $row) {
    echo "Dr: " . ($row->doctor->name ?? '-') . " | Patient: " . ($row->patient->name ?? '-') . " | Visits: {$row->total_visits}\n";
}

echo "\nPoly -> Doctor and Patients:\n";
$polyq = Transaction::whereNotNull('poly_id')
    ->whereNotNull('doctor_id')
    ->whereNotNull('patient_id')
    ->where('status', 'completed')
    ->with(['poly:id,name', 'doctor:id,name', 'patient:id,name'])
    ->select('poly_id', 'doctor_id', 'patient_id', DB::raw('count(*) as total_visits'))
    ->groupBy('poly_id', 'doctor_id', 'patient_id')
    ->limit(5)
    ->get();

foreach($polyq as $row) {
    echo "Poly: " . ($row->poly->name ?? '-') . " | Dr: " . ($row->doctor->name ?? '-') . " | Patient: " . ($row->patient->name ?? '-') . "\n";
}
