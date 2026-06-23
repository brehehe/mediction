<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice - <?php echo e($transaction->code); ?></title>
    <style>
        @page {
            size: A5;
            margin: 10mm;
        }
        body {
            font-family: Arial, sans-serif;
            font-size: 9px;
            color: #333;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 100%;
            max-width: 100%;
            margin: auto;
        }
        .header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 20px;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
        }
        .header-left {
            width: 30%;
        }
        .header-left img {
            max-height: 55px;
            max-width: 100%;
        }
        .header-right {
            width: 70%;
            text-align: right;
        }
        .store-name {
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 5px;
        }
        .store-info {
            font-size: 8px;
            color: #555;
            line-height: 1.4;
        }
        .info-table, .item-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .info-table td {
            padding: 4px;
            vertical-align: top;
            font-size: 9px;
        }
        .info-table td:nth-child(1), .info-table td:nth-child(3) {
            font-weight: bold;
            width: 18%;
        }
        .info-table td:nth-child(2), .info-table td:nth-child(4) {
            width: 32%;
        }
        .item-table th, .item-table td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        .item-table th {
            background-color: #f4f4f4;
            font-weight: bold;
        }
        .item-table td.text-right, .item-table th.text-right {
            text-align: right;
        }
        .item-table td.text-center, .item-table th.text-center {
            text-align: center;
        }
        .summary-section {
            width: 65%;
            float: right;
        }
        .summary-table {
            width: 100%;
            border-collapse: collapse;
        }
        .summary-table td {
            padding: 6px;
        }
        .summary-table .bold td {
            font-weight: bold;
            border-top: 1px solid #333;
        }
        .clearfix::after {
            content: "";
            clear: both;
            display: table;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 9px;
            color: #666;
            border-top: 1px dashed #ccc;
            padding-top: 10px;
        }
        @media print {
            .no-print {
                display: none !important;
            }
        }
    </style>
</head>
<body onload="window.print()">
    <div class="container">
        <div class="header">
            <div class="header-left">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(Auth::user()->company->logo): ?>
                    <img src="<?php echo e(asset('storage/' . Auth::user()->company->logo)); ?>" alt="Logo">
                <?php else: ?>
                    <h2 style="margin:0;"><?php echo e(Auth::user()->company->name); ?></h2>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
            <div class="header-right">
                <div class="store-name"><?php echo e(Auth::user()->company->name); ?></div>
                <div class="store-info">
                    <?php echo e(Auth::user()->company->companyDetail->address); ?><br>
                    <?php echo e(Auth::user()->company->companyDetail->city); ?>, <?php echo e(Auth::user()->company->companyDetail->province); ?><br>
                    Telp: <?php echo e(Auth::user()->company->phone); ?>

                </div>
            </div>
        </div>

        <table class="info-table">
            <tr>
                <td>No. Invoice</td>
                <td>: <?php echo e($transaction->code); ?></td>
                <td>Kasir</td>
                <td>: <?php echo e($transaction->cashier_name ?? '-'); ?></td>
            </tr>
            <tr>
                <td>Tanggal</td>
                <td>: <?php echo e($transaction->created_at->format('d/m/Y H:i')); ?></td>
                <td>Pelanggan</td>
                <td>: <?php echo e($transaction->patient->name ?? ($transaction->patient_name ?? 'Umum')); ?></td>
            </tr>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($transaction->doctor_name)): ?>
            <tr>
                <td>Dokter</td>
                <td>: <?php echo e($transaction->doctor_name); ?></td>
                <td></td>
                <td></td>
            </tr>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </table>

        <?php
            $productType = App\Models\Product\ProductType::where('name', 'Jasa')->first();
            $productServices = App\Models\Product\Product::where('product_type_id', $productType?->id)->get()->pluck('id')->toArray();

            // 1. Jasa Dokter
            $serviceDetails = $transaction->transactionDetails->whereIn('product_id', $productServices);
            $serviceQty = $serviceDetails->sum('quantity');
            $serviceDiscount = $serviceDetails->sum('discount_value');
            $serviceNet = $serviceDetails->sum('sub_total_price');
            $serviceGross = $serviceNet + $serviceDiscount;
            $servicePrice = $serviceQty > 0 ? ($serviceGross / $serviceQty) : 0;

            // 2. Obat Obatan (Non-Service Details + Recipes)
            $nonServiceDetails = $transaction->transactionDetails->whereNotIn('product_id', $productServices);
            $nonServiceQty = $nonServiceDetails->sum('quantity');
            $nonServiceDiscount = $nonServiceDetails->sum('discount_value');
            $nonServiceNet = $nonServiceDetails->sum('sub_total_price');

            // Recipes
            $recipeQty = $transaction->transactionRecipes->sum('quantity') ?: $transaction->transactionRecipes->count();
            $recipeNet = $transaction->transactionRecipes->sum(function($r) {
                return $r->price_service_one + $r->price_service_other + $r->sub_total_price + $r->transactionDetail->sum('sub_total_price');
            });
            $recipeDiscount = $transaction->transactionRecipes->sum(function($r) {
                return ($r->price_discount ?? 0) + $r->transactionDetail->sum('discount_value');
            });

            $obatQty = $nonServiceQty + $recipeQty;
            $obatDiscount = $nonServiceDiscount + $recipeDiscount;
            $obatNet = $nonServiceNet + $recipeNet;
            $obatGross = $obatNet + $obatDiscount;
            $obatPrice = $obatQty > 0 ? ($obatGross / $obatQty) : 0;
        ?>

        <table class="item-table">
            <thead>
                <tr>
                    <th style="width: 40%;">Keterangan</th>
                    <th class="text-right" style="width: 15%;">Harga</th>
                    <th class="text-center" style="width: 10%;">Qty</th>
                    <th class="text-right" style="width: 15%;">Diskon</th>
                    <th class="text-right" style="width: 20%;">Total</th>
                </tr>
            </thead>
            <tbody>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($serviceGross > 0 || $serviceQty > 0): ?>
                    <tr>
                        <td>Jasa Dokter</td>
                        <td class="text-right"><?php echo e(number_format($servicePrice, 0, ',', '.')); ?></td>
                        <td class="text-center"><?php echo e($serviceQty); ?></td>
                        <td class="text-right"><?php echo e(number_format($serviceDiscount, 0, ',', '.')); ?></td>
                        <td class="text-right"><?php echo e(number_format($serviceNet, 0, ',', '.')); ?></td>
                    </tr>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($obatGross > 0 || $obatQty > 0): ?>
                    <tr>
                        <td>Obat Obatan</td>
                        <td class="text-right"><?php echo e(number_format($obatPrice, 0, ',', '.')); ?></td>
                        <td class="text-center"><?php echo e($obatQty); ?></td>
                        <td class="text-right"><?php echo e(number_format($obatDiscount, 0, ',', '.')); ?></td>
                        <td class="text-right"><?php echo e(number_format($obatNet, 0, ',', '.')); ?></td>
                    </tr>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </tbody>
        </table>

        <div class="clearfix">
            <div class="summary-section">
                <table class="summary-table">
                    <?php
                        $totalBeforeRounding = $transaction->grand_total_price + ($transaction->promotion_real ?? 0) + $transaction->discount_value - $transaction->rounding;
                    ?>
                    <tr>
                        <td>Total</td>
                        <td class="text-right"><?php echo e(number_format($totalBeforeRounding, 0, ',', '.')); ?></td>
                    </tr>
                    <tr>
                        <td>Pembulatan</td>
                        <td class="text-right"><?php echo e(number_format($transaction->rounding, 0, ',', '.')); ?></td>
                    </tr>
                    <tr>
                        <td>Diskon</td>
                        <td class="text-right"><?php echo e(number_format($transaction->promotion_real + $transaction->discount_value, 0, ',', '.')); ?></td>
                    </tr>
                    <tr class="bold">
                        <td>Grand Total</td>
                        <td class="text-right">Rp <?php echo e(number_format($transaction->grand_total_price_admin_fee ?? $transaction->grand_total_price, 0, ',', '.')); ?></td>
                    </tr>
                    <?php
                        $dpAmount = $transaction->transactionPayments->where('is_down_payment', true)->sum('payment_amount');
                    ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($dpAmount > 0): ?>
                    <tr>
                        <td>Down Payment (DP)</td>
                        <td class="text-right"><?php echo e(number_format($dpAmount, 0, ',', '.')); ?></td>
                    </tr>
                    <tr>
                        <td>Sisa Tagihan</td>
                        <td class="text-right"><?php echo e(number_format($transaction->remaining_bill, 0, ',', '.')); ?></td>
                    </tr>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <tr>
                        <td>Bayar</td>
                        <td class="text-right"><?php echo e(number_format($transaction->payment_amount, 0, ',', '.')); ?></td>
                    </tr>
                    <tr>
                        <td>Kembalian</td>
                        <td class="text-right"><?php echo e(number_format($transaction->payment_change, 0, ',', '.')); ?></td>
                    </tr>
                </table>
            </div>
        </div>

        <div class="footer">
            Terima kasih atas kunjungan Anda!
        </div>
    </div>
</body>
</html>
<?php /**PATH /var/www/html/mediction/rahmie.mediction.id/resources/views/print/invoice-total-a5.blade.php ENDPATH**/ ?>