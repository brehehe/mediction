<?php

namespace App\Exports;

use App\Models\PaymentMethod\PaymentMethod;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class PaymentMethodMasterExport implements FromArray, ShouldAutoSize, WithHeadings, WithStyles, WithTitle
{
    public function __construct(protected ?string $companyId) {}

    public function title(): string
    {
        return 'Data Metode Pembayaran';
    }

    public function headings(): array
    {
        return [
            'Nama Metode',
            'Kode',
            'Tipe Fee/Diskon (rupiah/percentage)',
            'Nilai Fee/Diskon',
            'Tipe Admin Fee (rupiah/percentage)',
            'Nilai Admin Fee',
            'Nama Rekening/Akun',
            'Pembayaran Offline (1/0)',
            'Pembayaran Tunggal (1/0)',
        ];
    }

    public function array(): array
    {
        $methods = PaymentMethod::where('company_id', $this->companyId)
            ->with('account')
            ->get();

        $rows = [];
        foreach ($methods as $method) {
            $rows[] = [
                $method->name,
                $method->code ?? '',
                $method->type ?? 'rupiah',
                $method->value ?? 0,
                $method->type_admin_fee ?? 'rupiah',
                $method->value_admin_fee ?? 0,
                $method->account->name ?? '',
                $method->is_offline_payment ? '1' : '0',
                $method->is_single_payment ? '1' : '0',
            ];
        }

        return $rows;
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
