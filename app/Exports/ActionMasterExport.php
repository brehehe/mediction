<?php

namespace App\Exports;

use App\Models\Product\Product;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ActionMasterExport implements FromArray, ShouldAutoSize, WithHeadings, WithStyles, WithTitle
{
    public function __construct(protected ?string $companyId, protected ?string $productTypeId) {}

    public function title(): string
    {
        return 'Data Tindakan';
    }

    public function headings(): array
    {
        return [
            'Nama Tindakan',
            'Deskripsi',
            'HPP Rata-rata (Rp)',
            'Tarif Jasa (Rp)',
            'Tipe Insentif Dokter (rupiah/percentage)',
            'Insentif Dokter (Rp/%)',
            'Tipe Insentif Perawat (rupiah/percentage)',
            'Insentif Perawat (Rp/%)',
        ];
    }

    public function array(): array
    {
        $actions = Product::where('product_type_id', $this->productTypeId)
            ->where('company_id', $this->companyId)
            ->where('is_non_stock', true)
            ->with(['productPrice' => function ($q) {
                $q->where('company_id', $this->companyId);
            }])
            ->get();

        $rows = [];
        foreach ($actions as $action) {
            $priceModel = $action->productPrice;
            $rows[] = [
                $action->name,
                $action->description ?? '',
                $priceModel?->hpp_average ?? 0,
                $priceModel?->price ?? 0,
                $action->type_incentive_doctor ?? 'rupiah',
                $action->incentive_doctor ?? 0,
                $action->type_incentive_nurse ?? 'rupiah',
                $action->incentive_nurse ?? 0,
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
