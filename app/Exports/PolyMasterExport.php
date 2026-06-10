<?php

namespace App\Exports;

use App\Models\Location\Location;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class PolyMasterExport implements FromArray, ShouldAutoSize, WithHeadings, WithStyles, WithTitle
{
    public function __construct(protected array $companyBranches) {}

    public function title(): string
    {
        return 'Data Poli';
    }

    public function headings(): array
    {
        return [
            'Nama Poli',
            'Deskripsi',
            'Status (active/suspended/inactive)',
            'Mode (instance/kind)',
            'Tipe Fisik (bu/wi/co/he/rn/ho/ca/rd/area)',
        ];
    }

    public function array(): array
    {
        $polies = Location::whereIn('company_id', $this->companyBranches)
            ->get();

        $rows = [];
        foreach ($polies as $poly) {
            $rows[] = [
                $poly->name,
                $poly->description ?? '',
                $poly->status ?? 'active',
                $poly->mode ?? 'instance',
                $poly->physical_type ?? 'bu',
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
