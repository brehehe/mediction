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

        <table class="item-table">
            <thead>
                <tr>
                    <th>Keterangan</th>
                    <th class="text-right">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Total Tagihan</td>
                    <td class="text-right"><?php echo e(number_format($transactionDetailNonService + $transactionRecipes, 0, ',', '.')); ?></td>
                </tr>
            </tbody>
        </table>

        <div class="clearfix">
            <div class="summary-section">
                <table class="summary-table">
                    <tr>
                        <td>Total</td>
                        <td class="text-right"><?php echo e(number_format(($transaction->sub_total_price_before_rounding > 0 ? $transaction->sub_total_price_before_rounding : ($transaction->sub_total_price > 0 ? $transaction->sub_total_price : $transaction->sub_total_price_embalage)), 0, ',', '.')); ?></td>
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
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($transaction->remaining_bill > 0): ?>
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
<?php /**PATH /var/www/html/mediction/otto.mediction.id/resources/views/print/invoice-total-a5.blade.php ENDPATH**/ ?>