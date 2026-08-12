<table>
    <thead>
        <tr style="background-color: #1E3A8A; color: #FFFFFF; font-weight: bold; text-align: center;">
            <th style="border: 1px solid #CCCCCC;">NO</th>
            <th style="border: 1px solid #CCCCCC;">NAMA DOKTER</th>
            <th style="border: 1px solid #CCCCCC;">NOMER TRANSAKSI</th>
            <th style="border: 1px solid #CCCCCC;">NAMA PASIEN</th>
            <th style="border: 1px solid #CCCCCC;">POLI</th>
            <th style="border: 1px solid #CCCCCC;">TANGGAL</th>
            <th style="border: 1px solid #CCCCCC;">JAM MASUK</th>
            <th style="border: 1px solid #CCCCCC;">TARIF (GROSS)</th>
            <th style="border: 1px solid #CCCCCC;">DISKON</th>
            <th style="border: 1px solid #CCCCCC;">GRAND TOTAL</th>
            <th style="border: 1px solid #CCCCCC;">TERBAYAR</th>
            <th style="border: 1px solid #CCCCCC;">SISA PEMBAYARAN</th>
        </tr>
    </thead>
    <tbody>
        @forelse($transactions as $index => $trx)
            <!-- Transaction Header Row -->
            <tr style="background-color: #F3F4F6; font-weight: bold;">
                <td style="border: 1px solid #CCCCCC; text-align: center;">{{ $index + 1 }}</td>
                <td style="border: 1px solid #CCCCCC;">{{ $trx->doctor->name ?? '-' }}</td>
                <td style="border: 1px solid #CCCCCC;">{{ $trx->code }}</td>
                <td style="border: 1px solid #CCCCCC;">{{ $trx->patient->name ?? $trx->patient_name ?? '-' }}</td>
                <td style="border: 1px solid #CCCCCC;">{{ $trx->location->name ?? '-' }}</td>
                <td style="border: 1px solid #CCCCCC;">{{ $trx->date ? \Carbon\Carbon::parse($trx->date)->format('Y-m-d') : '-' }}</td>
                <td style="border: 1px solid #CCCCCC;">{{ $trx->created_at ? $trx->created_at->format('H:i') : '-' }}</td>
                <td style="border: 1px solid #CCCCCC; text-align: right;">{{ ($trx->total_action_price ?? 0) + ($trx->total_action_discount ?? 0) }}</td>
                <td style="border: 1px solid #CCCCCC; text-align: right; color: #DC2626;">{{ $trx->total_action_discount ?? 0 }}</td>
                <td style="border: 1px solid #CCCCCC; text-align: right; color: #047857;">{{ $trx->total_action_price ?? 0 }}</td>
                <td style="border: 1px solid #CCCCCC; text-align: right; color: #16A34A;">{{ $trx->payment_amount ?? 0 }}</td>
                <td style="border: 1px solid #CCCCCC; text-align: right; color: #D97706;">{{ $trx->remaining_bill ?? 0 }}</td>
            </tr>

            <!-- Sub Table 1: RINCIAN PERAWATAN / TINDAKAN -->
            <tr style="background-color: #EFF6FF; font-weight: bold; color: #1D4ED8;">
                <td colspan="12" style="border: 1px solid #CCCCCC;">
                    RINCIAN PERAWATAN / TINDAKAN
                </td>
            </tr>
            <tr style="background-color: #F9FAFB; font-weight: bold;">
                <td style="border: 1px solid #CCCCCC;"></td>
                <td colspan="4" style="border: 1px solid #CCCCCC;">NAMA PERAWATAN / TINDAKAN</td>
                <td style="border: 1px solid #CCCCCC; text-align: center;">QUANTITY</td>
                <td style="border: 1px solid #CCCCCC; text-align: right;">TARIF (GROSS)</td>
                <td style="border: 1px solid #CCCCCC; text-align: right;">DISKON</td>
                <td colspan="4" style="border: 1px solid #CCCCCC; text-align: right;">TOTAL AKHIR</td>
            </tr>
            @foreach($trx->transactionDetails as $detail)
                <tr>
                    <td style="border: 1px solid #CCCCCC;"></td>
                    <td colspan="4" style="border: 1px solid #CCCCCC;">{{ $detail->product->name ?? $detail->name }}</td>
                    <td style="border: 1px solid #CCCCCC; text-align: center;">{{ (int) $detail->quantity }}</td>
                    <td style="border: 1px solid #CCCCCC; text-align: right;">{{ $detail->sub_total_price + ($detail->discount ?? 0) }}</td>
                    <td style="border: 1px solid #CCCCCC; text-align: right; color: #DC2626;">{{ $detail->discount ?? 0 }}</td>
                    <td colspan="4" style="border: 1px solid #CCCCCC; text-align: right; font-weight: bold;">{{ $detail->sub_total_price }}</td>
                </tr>
            @endforeach

            <!-- Sub Table 2: RINCIAN PEMBAYARAN & TERMIN -->
            <tr style="background-color: #ECFDF5; font-weight: bold; color: #047857;">
                <td colspan="12" style="border: 1px solid #CCCCCC;">
                    RINCIAN PEMBAYARAN & TERMIN
                </td>
            </tr>
            <tr style="background-color: #F9FAFB; font-weight: bold;">
                <td style="border: 1px solid #CCCCCC;"></td>
                <td colspan="3" style="border: 1px solid #CCCCCC;">JENIS / TERMIN</td>
                <td colspan="3" style="border: 1px solid #CCCCCC;">METODE PEMBAYARAN</td>
                <td colspan="2" style="border: 1px solid #CCCCCC;">TANGGAL BAYAR</td>
                <td colspan="3" style="border: 1px solid #CCCCCC; text-align: right;">NOMINAL TERBAYAR</td>
            </tr>
            @forelse($trx->transactionPayments as $pIndex => $payment)
                <tr>
                    <td style="border: 1px solid #CCCCCC;"></td>
                    <td colspan="3" style="border: 1px solid #CCCCCC; font-weight: bold;">
                        @if($payment->is_down_payment || ($trx->is_pending_payment && $pIndex === 0))
                            DP (Down Payment)
                        @else
                            Termin {{ $pIndex + 1 }}
                        @endif
                    </td>
                    <td colspan="3" style="border: 1px solid #CCCCCC;">{{ $payment->paymentMethod->name ?? 'Tunai' }}</td>
                    <td colspan="2" style="border: 1px solid #CCCCCC;">{{ $payment->created_at ? $payment->created_at->format('Y-m-d H:i') : '-' }}</td>
                    <td colspan="3" style="border: 1px solid #CCCCCC; text-align: right; font-weight: bold; color: #047857;">{{ $payment->payment_amount ?? 0 }}</td>
                </tr>
            @empty
                <tr>
                    <td style="border: 1px solid #CCCCCC;"></td>
                    <td colspan="3" style="border: 1px solid #CCCCCC; font-weight: bold;">Pelunasan Langsung</td>
                    <td colspan="3" style="border: 1px solid #CCCCCC;">Tunai</td>
                    <td colspan="2" style="border: 1px solid #CCCCCC;">{{ $trx->created_at ? $trx->created_at->format('Y-m-d H:i') : '-' }}</td>
                    <td colspan="3" style="border: 1px solid #CCCCCC; text-align: right; font-weight: bold; color: #047857;">{{ $trx->payment_amount ?? 0 }}</td>
                </tr>
            @endforelse
            <tr style="background-color: #F3F4F6; font-weight: bold;">
                <td style="border: 1px solid #CCCCCC;"></td>
                <td colspan="8" style="border: 1px solid #CCCCCC; text-align: right;">TOTAL TERBAYAR / SISA PEMBAYARAN:</td>
                <td colspan="3" style="border: 1px solid #CCCCCC; text-align: right; color: #047857;">
                    Terbayar: Rp {{ number_format($trx->payment_amount ?? 0, 0, ',', '.') }} | Sisa: Rp {{ number_format($trx->remaining_bill ?? 0, 0, ',', '.') }}
                </td>
            </tr>

            <!-- Blank Row Separator between Transactions -->
            <tr>
                <td colspan="12" style="height: 15px;"></td>
            </tr>
        @empty
            <tr>
                <td colspan="12" style="text-align: center;">Data rekap perawatan tidak ditemukan.</td>
            </tr>
        @endforelse
    </tbody>
</table>
