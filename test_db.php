<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

$tables = DB::select("SELECT table_name FROM information_schema.tables WHERE table_schema='public'");
foreach($tables as $table) {
    if (strpos($table->table_name, 'poly') !== false || strpos($table->table_name, 'poli') !== false) {
        echo "Table: " . $table->table_name . "\n";
        print_r(Schema::getColumnListing($table->table_name));
    }
}
