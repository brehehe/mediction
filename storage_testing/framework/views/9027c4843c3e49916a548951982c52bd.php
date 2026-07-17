<div id="invoice">
    <div class="logo-section">
        <div class="store-name"><?php
use App\Models\Transaction\TransactionDetail;
        use App\Models\Transaction\TransactionRecipe;
        use Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys;
        use Livewire\Mechanisms\ExtendBlade\ExtendBlade;

        echo e(Auth::user()->company->name); ?></div>
        <div class="store-info">
            <div class="store-info-line"><?php echo e(Auth::user()->company->companyDetail->address); ?></div>
            <div class="store-info-line"><?php echo e(Auth::user()->company->companyDetail->city); ?></div>
            <div class="store-info-line"><?php echo e(Auth::user()->company->companyDetail->province); ?></div>
            
        </div>
    </div>
    <!-- Info Section -->
    <div class="info-section">
        <div class="info-row">
            <span class="label">No. Invoice</span>
            <span class="value"><?php echo e($transaction->code); ?></span>
        </div>
        <div class="info-row">
            <span class="label">Tanggal</span>
            <span class="value"><?php echo e($transaction->created_at->format('d/m/Y')); ?></span>
        </div>
        <div class="info-row">
            <span class="label">Waktu</span>
            <span class="value"><?php echo e($transaction->created_at->format('H:i:s')); ?></span>
        </div>
        <div class="info-row">
            <span class="label">Kasir</span>
            <span class="value"><?php echo e($transaction->cashier_name ?? '-'); ?></span>
        </div>
        <div class="info-row">
            <span class="label">Pelanggan</span>
            <span class="value"><?php echo e($transaction->patient->name ?? ($transaction->patient_name ?? 'Umum')); ?></span>
        </div>
        <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php } ?><?php if (isset($transaction->doctor_name)) { ?>
            <div class="info-row">
                <span class="label">Dokter</span>
                <span class="value"><?php echo e($transaction->doctor_name); ?></span>
            </div>
        <?php } ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if ENDBLOCK]><![endif]--><?php } ?>
    </div>

    <!-- Transaction Details -->
    <div class="transaction-section">
        <div class="section-title">DETAIL TRANSAKSI</div>
        <div class="transaction-list">
            <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php SupportCompiledWireKeys::openLoop(); ?><?php } ?><?php $__currentLoopData = $transaction->transactionDetails->whereNull('transaction_detail_id')->whereIn('type_transaction', ['medicine', 'action', 'other']);
        $__env->addLoop($__currentLoopData);
        foreach ($__currentLoopData as $item) {
            $__env->incrementLoopIndices();
            $loop = $__env->getLastLoop(); ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><?php SupportCompiledWireKeys::startLoopIteration(); ?><?php } ?>
                <div class="transaction-item">
                    <span class="item-name"><?php echo e($item->product->name ?? $item->name); ?></span>
                    <span class="item-total"><?php echo e(number_format($item->sub_total_price, 0, ',', '.')); ?></span>
                </div>

                <?php
                    $transactionDetails = TransactionDetail::where(
                        'transaction_id',
                        $transaction->id,
                    )
                        ->where('transaction_detail_id', $item->id)
                        ->get();
            ?>

                <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php SupportCompiledWireKeys::openLoop(); ?><?php } ?><?php $__currentLoopData = $transactionDetails;
            $__env->addLoop($__currentLoopData);
            foreach ($__currentLoopData as $detail) {
                $__env->incrementLoopIndices();
                $loop = $__env->getLastLoop(); ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><?php SupportCompiledWireKeys::startLoopIteration(); ?><?php } ?>
                    <div class="transaction-item sub-item">
                        <span class="item-name">- <?php echo e($detail->product->name ?? $detail->name); ?></span>
                        <span class="item-total"><?php echo e(number_format($detail->sub_total_price, 0, ',', '.')); ?></span>
                    </div>
                <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><?php SupportCompiledWireKeys::endLoop(); ?><?php } ?><?php } $__env->popLoop();
            $loop = $__env->getLastLoop(); ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if ENDBLOCK]><![endif]--><?php SupportCompiledWireKeys::closeLoop(); ?><?php } ?>
            <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><?php SupportCompiledWireKeys::endLoop(); ?><?php } ?><?php } $__env->popLoop();
        $loop = $__env->getLastLoop(); ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if ENDBLOCK]><![endif]--><?php SupportCompiledWireKeys::closeLoop(); ?><?php } ?>

            <?php
            $totalPriveService = TransactionRecipe::where('transaction_id', $transaction->id)
                ->selectRaw('COALESCE(SUM(price_service_one + price_service_other + sub_total_price), 0) as total')
                ->value('total');
        $transactionRecipes = TransactionRecipe::where(
            'transaction_id',
            $transaction->id,
        )->get();
        ?>

            <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php SupportCompiledWireKeys::openLoop(); ?><?php } ?><?php $__currentLoopData = $transaction->transactionRecipes;
        $__env->addLoop($__currentLoopData);
        foreach ($__currentLoopData as $key_recipe => $recipe) {
            $__env->incrementLoopIndices();
            $loop = $__env->getLastLoop(); ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><?php SupportCompiledWireKeys::startLoopIteration(); ?><?php } ?>
                <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php } ?><?php if ($recipe->transactionDetail->count() > 1) { ?>
                    <div class="transaction-item">
                        <span class="item-name">/R<?php echo e($key_recipe + 1); ?></span>
                    </div>
                    <div class="transaction-item">
                        <span class="item-name">
                            <?php echo e($recipe?->notes && trim($recipe->notes) !== '' ? $recipe->notes : '.............................'); ?>

                        </span>
                        <span class="item-total">
                            <?php echo e(number_format(
                                $recipe->price_service_one +
                                    $recipe->price_service_other +
                                    $recipe->sub_total_price +
                                    $recipe->transactionDetail->sum('sub_total_price'),
                                0,
                                ',',
                                '.',
                            )); ?>

                        </span>
                    </div>
                <?php } else { ?>
                    <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if BLOCK]><![endif]--><?php SupportCompiledWireKeys::openLoop(); ?><?php } ?><?php $__currentLoopData = $recipe->transactionDetail;
                    $__env->addLoop($__currentLoopData);
                    foreach ($__currentLoopData as $i => $detail) {
                        $__env->incrementLoopIndices();
                        $loop = $__env->getLastLoop(); ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><?php SupportCompiledWireKeys::startLoopIteration(); ?><?php } ?>
                        <div class="transaction-item">
                            <span class="item-name"><?php echo e($detail->product->name ?? $detail->name); ?></span>
                            <span class="item-total">
                                <?php echo e(number_format(
                                    $recipe->price_service_one + $recipe->price_service_other + $recipe->sub_total_price + $detail->sub_total_price,
                                    0,
                                    ',',
                                    '.',
                                )); ?>

                            </span>
                        </div>
                    <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><?php SupportCompiledWireKeys::endLoop(); ?><?php } ?><?php } $__env->popLoop();
                    $loop = $__env->getLastLoop(); ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if ENDBLOCK]><![endif]--><?php SupportCompiledWireKeys::closeLoop(); ?><?php } ?>
                <?php } ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if ENDBLOCK]><![endif]--><?php } ?>
            <?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><?php SupportCompiledWireKeys::endLoop(); ?><?php } ?><?php } $__env->popLoop();
        $loop = $__env->getLastLoop(); ?><?php if (ExtendBlade::isRenderingLivewireComponent()) { ?><!--[if ENDBLOCK]><![endif]--><?php SupportCompiledWireKeys::closeLoop(); ?><?php } ?>

            
        </div>
    </div>

    <!-- Summary Section -->
    <div class="summary-section">
        <?php
        $totalBeforeRounding = $transaction->grand_total_price + ($transaction->promotion_real ?? 0) + $transaction->discount_value - $transaction->rounding;
        ?>
        <div class="summary-row">
            <span class="label">Total</span>
            <span class="value"><?php echo e(number_format($totalBeforeRounding, 0, ',', '.')); ?></span>
        </div>
        <div class="summary-row">
            <span class="label">Pembulatan</span>
            <span class="value"><?php echo e(number_format($transaction->rounding, 0, ',', '.')); ?></span>
        </div>
        <div class="summary-row">
            <span class="label">Diskon</span>
            <span
                class="value"><?php echo e(number_format($transaction->promotion_real + $transaction->discount_value, 0, ',', '.')); ?></span>
        </div>
        <div class="summary-row total">
            <span class="label">Grand Total</span>
            <span class="value"><?php echo e(number_format($transaction->grand_total_price_admin_fee, 0, ',', '.')); ?></span>
        </div>
        <div class="summary-row">
            <span class="label">Bayar</span>
            <span class="value"><?php echo e(number_format($transaction->payment_amount, 0, ',', '.')); ?></span>
        </div>
        <div class="summary-row">
            <span class="label">Kembalian</span>
            <span class="value"><?php echo e(number_format($transaction->payment_change, 0, ',', '.')); ?></span>
        </div>
    </div>
    <div class="footer">
        <div class="footer-line">Terima kasih atas kunjungan Anda!</div>
        <div class="footer-line">Obat yang dibeli tidak dapat dikembalikan</div>
        <div class="footer-line">Gunakan sesuai petunjuk Apoteker</div>
        <div class="footer-line">Simpan di tempat sejuk & kering</div>
    </div>
</div>
<?php /**PATH /var/www/html/mediction/ravedental.mediction.id/resources/views/print/invoice.blade.php ENDPATH**/ ?>