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

        <table class="transaction-table">
            <thead>
                <tr>
                    <th>Item</th>
                    <th>Qty</th>
                    <th>Harga</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($transaction->transactionDetails->whereNull('transaction_detail_id')->whereIn('type_transaction', ['medicine', 'action', 'other']) as $item)
                    <tr>
                        <td class="item-name">{{ $item->product->name ?? $item->name }}</td>
                        <td class="text-center">{{ $item->quantity }}</td>
                        <td class="text-right">{{ number_format($item->price, 0, ',', '.') }}</td>
                        <td class="text-right">{{ number_format($item->sub_total_price, 0, ',', '.') }}</td>
                    </tr>
                    @php
                        $transactionDetails = App\Models\Transaction\TransactionDetail::where(
                            'transaction_id',
                            $transaction->id,
                        )
                            ->where('transaction_detail_id', $item->id)
                            ->get();
                    @endphp
                    @foreach ($transactionDetails as $detail)
                        <tr style="background-color: #f9f9f9;">
                            <td class="item-name indent" style="padding-left: 15px;">
                                {{ $detail->product->name ?? $detail->name }}</td>
                            <td class="text-center">{{ $detail->quantity }}</td>
                            <td class="text-right" colspan=2>{{ number_format($detail->sub_total_price, 0, ',', '.') }}
                            </td>
                        </tr>
                    @endforeach
                @endforeach

                @foreach ($transaction->transactionRecipes as $key_recipe => $recipe)
                    <tr>
                        <td class="item-name" colspan="3">/R{{ $key_recipe + 1 }}</td>
                        {{-- <td class="text-center">{{ $recipe->numero_recipe }}</td> --}}
                        <td class="text-right">
                            {{ number_format($recipe->price_service_one + $recipe->price_service_other + $recipe->sub_total_price + $recipe->transactionDetail->sum('sub_total_price'), 0, ',', '.') }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Summary Section -->
    <div class="summary-section">
        <div class="summary-row">
            <span>Sub Total:</span>
            <span>Rp
                {{ number_format($transaction->sub_total_price - $transaction->rounding + $transaction->discount_value + $transaction->promotion_value, 0, ',', '.') }}</span>
        </div>
        <div class="summary-row">
            <span>Pembulatan:</span>
            <span>Rp {{ number_format($transaction->rounding, 0, ',', '.') }}</span>
        </div>
        <div class="summary-row">
            <span>Grand Total:</span>
            <span>Rp
                {{ number_format($transaction->sub_total_price + $transaction->discount_value + $transaction->promotion_value, 0, ',', '.') }}</span>
        </div>
        <div class="summary-row">
            <span>Promo:</span>
            <span>Rp {{ number_format($transaction->promotion_value, 0, ',', '.') }}</span>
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
