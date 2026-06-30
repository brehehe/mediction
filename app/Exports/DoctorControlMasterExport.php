<?php

namespace App\Exports;

use App\Models\User\ControlDoctor;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class DoctorControlMasterExport implements FromArray, ShouldAutoSize, WithHeadings, WithStyles, WithTitle
{
    public function __construct(protected ?string $companyId) {}

    public function title(): string
    {
        return 'Data Jadwal Dokter';
    }

    public function headings(): array
    {
        return [
            'Email Dokter',
            'No Telepon Dokter',
            'Nama Poli/Lokasi',
            'Hari (Koma terpisah, cth: Senin, Rabu, Jumat)',
            'Jam Mulai (HH:MM)',
            'Jam Selesai (HH:MM)',
            'Maksimal Pasien',
            'Kuota Tidak Terbatas (1/0)',
        ];
    }

    public function array(): array
    {
        $controls = ControlDoctor::where('company_id', $this->companyId)
            ->with(['user', 'location'])
            ->get();

        $rows = [];
        foreach ($controls as $control) {
            $daysArray = json_decode($control->days, true) ?: [];
            $daysString = implode(', ', $daysArray);

            $rows[] = [
                $control->user->email ?? '',
                $control->user->phone ?? '',
                $control->location->name ?? '',
                $daysString,
                $control->start_time ? substr($control->start_time, 0, 5) : '08:00',
                $control->end_time ? substr($control->end_time, 0, 5) : '17:00',
                $control->max_patients ?? 0,
                $control->is_unlimited ? '1' : '0',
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
