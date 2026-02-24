<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Transaction\TransactionDetail;
use Illuminate\Support\Facades\DB;

$q = TransactionDetail::query()
    ->whereNull('transaction_recipe_id')
    ->whereNull('odontogram_code')
    ->select('product_id', 'name', DB::raw('SUM(quantity) as total_quantity'))
    ->groupBy('product_id', 'name')
    ->orderByDesc('total_quantity')
    ->limit(5)
    ->get();

foreach($q as $row) {
    echo "Product: " . ($row->product->name ?? $row->name) . " - Qty: " . $row->total_quantity . "\n";
}
