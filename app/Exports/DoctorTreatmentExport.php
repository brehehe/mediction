<?php

namespace App\Exports;

use App\Models\Transaction\TransactionDetail;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class DoctorTreatmentExport implements FromArray, ShouldAutoSize, WithHeadings, WithStyles, WithTitle
{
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
     * Get sheet headings.
     */
    public function headings(): array
    {
        return [
            'No',
            'Tanggal',
            'Jam Masuk',
            'Nama Dokter',
            'Nomer Transaksi',
            'Nama Pasien',
            'Poli',
            'Nama Perawatan / Tindakan',
            'Quantity',
            'Tarif / Billing (Sebelum Diskon) (Rp)',
            'Diskon (Rp)',
            'Total Akhir (Setelah Diskon) (Rp)',
            'Jumlah Dibayar / DP (Rp)',
            'Sisa Tagihan (Rp)',
            'Status Pembayaran',
        ];
    }

    /**
     * Get sheet data array.
     */
    public function array(): array
    {
        $query = TransactionDetail::query()
            ->join('transactions', 'transaction_details.transaction_id', '=', 'transactions.id')
            ->leftJoin('users as docs', function ($join) {
                $join->on('docs.id', '=', DB::raw('COALESCE(transaction_details.doctor_id, transactions.doctor_id)'));
            })
            ->leftJoin('users as patients', 'patients.id', '=', 'transactions.patient_id')
            ->leftJoin('products', 'products.id', '=', 'transaction_details.product_id')
            ->leftJoin('locations', 'locations.id', '=', 'transactions.location_id')
            ->where('transactions.company_id', $this->companyId)
            ->where('transactions.status', 'completed')
            ->whereNull('transactions.deleted_at')
            ->where('transaction_details.type_transaction', 'action')
            ->whereNull('transaction_details.deleted_at');

        if ($this->startDate && $this->endDate) {
            $query->whereBetween('transactions.date', [$this->startDate, $this->endDate]);
        }

        if ($this->doctorId) {
            $query->where(function ($q) {
                $q->where('transaction_details.doctor_id', $this->doctorId)
                    ->orWhere(function ($subQ) {
                        $subQ->whereNull('transaction_details.doctor_id')
                            ->where('transactions.doctor_id', $this->doctorId);
                    });
            });
        }

        $data = $query->select(
            'transactions.date as transaction_date',
            'transactions.created_at as transaction_created_at',
            'docs.name as doctor_name',
            'transactions.code as transaction_code',
            DB::raw('COALESCE(patients.name, transactions.patient_name) as patient_name'),
            'locations.name as location_name',
            DB::raw('COALESCE(products.name, transaction_details.name) as treatment_name'),
            'transaction_details.quantity as qty',
            'transaction_details.sub_total_price as total_billing',
            'transaction_details.discount as discount_amount',
            'transactions.payment_amount as transaction_paid_amount',
            'transactions.remaining_bill as transaction_remaining_bill',
            'transactions.status_payment as transaction_status_payment',
            'transactions.is_pending_payment as transaction_is_pending'
        )
            ->orderBy('transactions.date', 'desc')
            ->orderBy('transactions.code', 'asc')
            ->get();

        $rows = [];
        $no = 1;
        foreach ($data as $item) {
            $net = (float) $item->total_billing;
            $discount = (float) ($item->discount_amount ?? 0);
            $gross = $net + $discount;
            $paid = (float) ($item->transaction_paid_amount ?? 0);
            $remaining = (float) ($item->transaction_remaining_bill ?? 0);

            $statusPayment = 'Lunas';
            if ($item->transaction_is_pending || $remaining > 0) {
                $statusPayment = ($paid > 0) ? 'DP / Belum Lunas' : 'Belum Lunas';
            }

            $rows[] = [
                $no++,
                $item->transaction_date ? Carbon::parse($item->transaction_date)->format('Y-m-d') : '-',
                $item->transaction_created_at ? Carbon::parse($item->transaction_created_at)->format('H:i') : '-',
                $item->doctor_name ?? '-',
                $item->transaction_code ?? '-',
                $item->patient_name ?? '-',
                $item->location_name ?? '-',
                $item->treatment_name ?? '-',
                (int) $item->qty,
                $gross,
                $discount,
                $net,
                $paid,
                $remaining,
                $statusPayment,
            ];
        }

        return $rows;
    }

    /**
     * Define styles for the worksheet.
     */
    public function styles(Worksheet $sheet): array
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
