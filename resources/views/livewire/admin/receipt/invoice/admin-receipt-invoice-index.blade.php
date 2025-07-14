<div>
    <!-- Information Section -->
    <div class="info-section">
        <div class="info-row">
            <span class="info-label">No. Invoice:</span>
            <span>{{ $transaction->code }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">Tanggal:</span>
            <span>{{ $transaction->created_at->format('d/m/Y') }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">Waktu:</span>
            <span>{{ $transaction->created_at->format('H:i:s') }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">Kasir:</span>
            <span>{{ $transaction->cashier_name ?? null }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">Pelanggan:</span>
            <span>{{ $transaction->patient->name ?? ($transaction->patient_name ?? 'Umum') }}</span>
        </div>
        @if (isset($transaction->doctor_name))
            <div class="info-row">
                <span class="info-label">Dokter:</span>
                <span>{{ $transaction->doctor_name }}</span>
            </div>
        @endif
    </div>

    <!-- Transaction Details -->
    <div class="transaction-section">
        <div class="section-title">DETAIL TRANSAKSI</div>

        <div class="transaction-header">
            <div>Item</div>
            <div class="text-center">Qty</div>
            <div class="text-right">Harga</div>
            <div class="text-right">Total</div>
        </div>

        @foreach ($transaction->transactionDetails->whereIn('type_transaction', ['medicine', 'action', 'other']) as $item)
            <div class="transaction-item">
                <div class="item-name">{{ $item->product->name ?? $item->name }}</div>
                <div class="text-center">{{ $item->quantity }}</div>
                <div class="text-right">{{ number_format($item->price, 0, ',', '.') }}</div>
                <div class="text-right">{{ number_format($item->sub_total_price, 0, ',', '.') }}</div>
            </div>
        @endforeach

    </div>

    <!-- Summary Section -->
    <div class="summary-section">
        <div class="summary-row">
            <span>Subtotal:</span>
            <span>Rp {{ number_format($transaction->sub_total_price, 0, ',', '.') }}</span>
        </div>
        <div class="summary-row">
            <span>Diskon:</span>
            <span>Rp {{ number_format($transaction->discount_value, 0, ',', '.') }}</span>
        </div>
        <div class="summary-row summary-total">
            <span>TOTAL:</span>
            <span>Rp {{ number_format($transaction->grand_total_price_admin_fee, 0, ',', '.') }}</span>
        </div>
        <div class="summary-row">
            <span>Bayar:</span>
            <span>Rp {{ number_format($transaction->payment_amount, 0, ',', '.') }}</span>
        </div>
        <div class="summary-row">
            <span>Kembalian:</span>
            <span>Rp {{ number_format($transaction->payment_change, 0, ',', '.') }}</span>
        </div>
    </div>

</div>
