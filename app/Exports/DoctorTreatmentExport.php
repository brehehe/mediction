<?php

namespace App\Exports;

use App\Models\Transaction\Transaction;
use Illuminate\Support\Carbon;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class DoctorTreatmentExport implements FromArray, ShouldAutoSize, WithStyles, WithTitle
{
    protected array $styledRows = [];

    /**
     * Create a new export instance.
     */
    public function __construct(
        protected ?string $startDate,
        protected ?string $endDate,
        protected ?string $doctorId,
        protected ?string $companyId
    ) {}

    /**
     * Get the title of the sheet.
     */
    public function title(): string
    {
        return 'Rekap Perawatan Dokter';
    }

    /**
     * Get array data matrix for Excel export.
     */
    public function array(): array
    {
        $query = Transaction::query()
            ->where('transactions.company_id', $this->companyId)
            ->whereIn('transactions.status', ['completed', 'process', 'pending', 'take_medicine'])
            ->whereHas('transactionDetails', function ($q) {
                $q->where('type_transaction', 'action')
                    ->whereNull('deleted_at');
            });

        if ($this->startDate && $this->endDate) {
            $query->whereBetween('transactions.date', [$this->startDate, $this->endDate]);
        }

        if ($this->doctorId) {
            $query->where(function ($q) {
                $q->where('transactions.doctor_id', $this->doctorId)
                    ->orWhereHas('transactionDetails', function ($tdq) {
                        $tdq->where('type_transaction', 'action')
                            ->where('doctor_id', $this->doctorId)
                            ->whereNull('deleted_at');
                    });
            });
        }

        $query->withSum(['transactionDetails as total_action_price' => function ($q) {
            $q->where('type_transaction', 'action')
                ->whereNull('deleted_at');
            if ($this->doctorId) {
                $q->where(function ($subQ) {
                    $subQ->where('doctor_id', $this->doctorId)
                        ->orWhere(function ($subQ2) {
                            $subQ2->whereNull('doctor_id')
                                ->whereHas('transaction', function ($tq) {
                                    $tq->where('doctor_id', $this->doctorId);
                                });
                        });
                });
            }
        }], 'sub_total_price');

        $query->withSum(['transactionDetails as total_action_discount' => function ($q) {
            $q->where('type_transaction', 'action')
                ->whereNull('deleted_at');
            if ($this->doctorId) {
                $q->where(function ($subQ) {
                    $subQ->where('doctor_id', $this->doctorId)
                        ->orWhere(function ($subQ2) {
                            $subQ2->whereNull('doctor_id')
                                ->whereHas('transaction', function ($tq) {
                                    $tq->where('doctor_id', $this->doctorId);
                                });
                        });
                });
            }
        }], 'discount');

        $transactions = $query->with([
            'doctor:id,name',
            'patient:id,name',
            'location:id,name',
            'transactionPayments' => function ($q) {
                $q->with('paymentMethod:id,name')->orderBy('order', 'asc')->orderBy('created_at', 'asc');
            },
            'transactionDetails' => function ($q) {
                $q->where('type_transaction', 'action')
                    ->whereNull('deleted_at')
                    ->with('product:id,name');
                if ($this->doctorId) {
                    $q->where(function ($subQ) {
                        $subQ->where('doctor_id', $this->doctorId)
                            ->orWhere(function ($subQ2) {
                                $subQ2->whereNull('doctor_id')
                                    ->whereHas('transaction', function ($tq) {
                                        $tq->where('doctor_id', $this->doctorId);
                                    });
                            });
                    });
                }
            },
        ])
            ->orderBy('transactions.date', 'desc')
            ->orderBy('transactions.code', 'asc')
            ->get();

        $rows = [];
        $currentRow = 1;

        // Header Row (Row 1)
        $rows[] = [
            'NO',
            'NAMA DOKTER',
            'NOMER TRANSAKSI',
            'NAMA PASIEN',
            'POLI',
            'TANGGAL',
            'JAM MASUK',
            'TARIF (GROSS)',
            'DISKON',
            'GRAND TOTAL',
            'TERBAYAR',
            'SISA PEMBAYARAN',
        ];
        $this->styledRows['header'][] = $currentRow;
        $currentRow++;

        foreach ($transactions as $index => $trx) {
            $gross = (float) (($trx->total_action_price ?? 0) + ($trx->total_action_discount ?? 0));
            $discount = (float) ($trx->total_action_discount ?? 0);
            $grandTotal = (float) ($trx->total_action_price ?? 0);
            $paid = (float) ($trx->payment_amount ?? 0);
            $remaining = (float) ($trx->remaining_bill ?? 0);

            // 1. Transaction Header Row
            $rows[] = [
                $index + 1,
                $trx->doctor->name ?? '-',
                $trx->code,
                $trx->patient->name ?? $trx->patient_name ?? '-',
                $trx->location->name ?? '-',
                $trx->date ? Carbon::parse($trx->date)->format('Y-m-d') : '-',
                $trx->created_at ? Carbon::parse($trx->created_at)->format('H:i') : '-',
                'Rp '.number_format($gross, 0, ',', '.'),
                'Rp '.number_format($discount, 0, ',', '.'),
                'Rp '.number_format($grandTotal, 0, ',', '.'),
                'Rp '.number_format($paid, 0, ',', '.'),
                'Rp '.number_format($remaining, 0, ',', '.'),
            ];
            $this->styledRows['trx_header'][] = $currentRow;
            $currentRow++;

            // 2. Sub Table 1: RINCIAN PERAWATAN / TINDAKAN
            $rows[] = ['', 'RINCIAN PERAWATAN / TINDAKAN', '', '', '', '', '', '', '', '', '', ''];
            $this->styledRows['section_tindakan'][] = $currentRow;
            $currentRow++;

            $rows[] = ['', 'NAMA PERAWATAN / TINDAKAN', '', '', '', 'QUANTITY', 'TARIF (GROSS)', 'DISKON', 'TOTAL AKHIR', '', '', ''];
            $this->styledRows['sub_header'][] = $currentRow;
            $currentRow++;

            foreach ($trx->transactionDetails as $detail) {
                $dGross = (float) ($detail->sub_total_price + ($detail->discount ?? 0));
                $dDiscount = (float) ($detail->discount ?? 0);
                $dNet = (float) $detail->sub_total_price;

                $rows[] = [
                    '',
                    $detail->product->name ?? $detail->name,
                    '',
                    '',
                    '',
                    (int) $detail->quantity,
                    'Rp '.number_format($dGross, 0, ',', '.'),
                    'Rp '.number_format($dDiscount, 0, ',', '.'),
                    'Rp '.number_format($dNet, 0, ',', '.'),
                    '',
                    '',
                    '',
                ];
                $this->styledRows['item'][] = $currentRow;
                $currentRow++;
            }

            // 3. Sub Table 2: RINCIAN PEMBAYARAN & TERMIN
            $rows[] = ['', 'RINCIAN PEMBAYARAN & TERMIN', '', '', '', '', '', '', '', '', '', ''];
            $this->styledRows['section_pembayaran'][] = $currentRow;
            $currentRow++;

            $rows[] = ['', 'JENIS / TERMIN', '', '', 'METODE PEMBAYARAN', '', 'TANGGAL BAYAR', '', 'NOMINAL TERBAYAR', '', '', ''];
            $this->styledRows['sub_header'][] = $currentRow;
            $currentRow++;

            $payments = $trx->transactionPayments;
            if ($payments->count() > 0) {
                foreach ($payments as $pIndex => $payment) {
                    $terminLabel = ($payment->is_down_payment || ($trx->is_pending_payment && $pIndex === 0))
                        ? 'DP (Down Payment)'
                        : 'Termin '.($pIndex + 1);

                    $methodName = $payment->paymentMethod->name ?? 'Tunai';
                    $payDate = $payment->created_at ? $payment->created_at->format('Y-m-d H:i') : '-';
                    $pAmount = (float) ($payment->payment_amount ?? 0);

                    $rows[] = [
                        '',
                        $terminLabel,
                        '',
                        '',
                        $methodName,
                        '',
                        $payDate,
                        '',
                        'Rp '.number_format($pAmount, 0, ',', '.'),
                        '',
                        '',
                        '',
                    ];
                    $this->styledRows['item'][] = $currentRow;
                    $currentRow++;
                }
            } else {
                $payDate = $trx->created_at ? $trx->created_at->format('Y-m-d H:i') : '-';
                $rows[] = [
                    '',
                    'Pelunasan Langsung',
                    '',
                    '',
                    'Tunai',
                    '',
                    $payDate,
                    '',
                    'Rp '.number_format($paid, 0, ',', '.'),
                    '',
                    '',
                    '',
                ];
                $this->styledRows['item'][] = $currentRow;
                $currentRow++;
            }

            // Summary row for payments
            $summaryText = 'Terbayar: Rp '.number_format($paid, 0, ',', '.').($remaining > 0 ? (' (Sisa: Rp '.number_format($remaining, 0, ',', '.').')') : ' (Lunas)');
            $rows[] = ['', 'TOTAL TERBAYAR / SISA PEMBAYARAN:', '', '', '', '', '', '', $summaryText, '', '', ''];
            $this->styledRows['footer'][] = $currentRow;
            $currentRow++;

            // Blank separator row
            $rows[] = ['', '', '', '', '', '', '', '', '', '', '', ''];
            $currentRow++;
        }

        return $rows;
    }

    /**
     * Define styles for the worksheet.
     */
    public function styles(Worksheet $sheet): array
    {
        $styles = [];

        // 1. Table Header Style
        if (isset($this->styledRows['header'])) {
            foreach ($this->styledRows['header'] as $r) {
                $styles[$r] = [
                    'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'color' => ['rgb' => '1E3A8A']],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                ];
            }
        }

        // 2. Transaction Header Row Style
        if (isset($this->styledRows['trx_header'])) {
            foreach ($this->styledRows['trx_header'] as $r) {
                $styles[$r] = [
                    'font' => ['bold' => true],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'color' => ['rgb' => 'F3F4F6']],
                ];
            }
        }

        // 3. Section Titles (Tindakan)
        if (isset($this->styledRows['section_tindakan'])) {
            foreach ($this->styledRows['section_tindakan'] as $r) {
                $styles[$r] = [
                    'font' => ['bold' => true, 'color' => ['rgb' => '1D4ED8']],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'color' => ['rgb' => 'EFF6FF']],
                ];
            }
        }

        // 4. Section Titles (Pembayaran)
        if (isset($this->styledRows['section_pembayaran'])) {
            foreach ($this->styledRows['section_pembayaran'] as $r) {
                $styles[$r] = [
                    'font' => ['bold' => true, 'color' => ['rgb' => '047857']],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'color' => ['rgb' => 'ECFDF5']],
                ];
            }
        }

        // 5. Sub Table Headers
        if (isset($this->styledRows['sub_header'])) {
            foreach ($this->styledRows['sub_header'] as $r) {
                $styles[$r] = [
                    'font' => ['bold' => true, 'size' => 10],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'color' => ['rgb' => 'F9FAFB']],
                ];
            }
        }

        // 6. Summary Footer
        if (isset($this->styledRows['footer'])) {
            foreach ($this->styledRows['footer'] as $r) {
                $styles[$r] = [
                    'font' => ['bold' => true],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'color' => ['rgb' => 'F3F4F6']],
                ];
            }
        }

        return $styles;
    }
}
