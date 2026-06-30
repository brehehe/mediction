<?php

namespace App\Exports;

use App\Models\User\ControlDoctor;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class DoctorControlMasterExport implements FromArray, ShouldAutoSize, WithColumnFormatting, WithHeadings, WithStyles, WithTitle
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

    public function columnFormats(): array
    {
        return [
            'A' => NumberFormat::FORMAT_TEXT, // Email Dokter
            'B' => NumberFormat::FORMAT_TEXT, // No Telepon Dokter
            'E' => NumberFormat::FORMAT_TEXT, // Jam Mulai
            'F' => NumberFormat::FORMAT_TEXT, // Jam Selesai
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

            // Gunakan getRawOriginal agar tidak terkena cast datetime
            $startTime = $control->getRawOriginal('start_time') ?? '';
            $endTime = $control->getRawOriginal('end_time') ?? '';

            // Format ke HH:MM saja (ambil 5 karakter pertama dari "HH:MM:SS")
            $startTime = $startTime ? substr($startTime, 0, 5) : '08:00';
            $endTime = $endTime ? substr($endTime, 0, 5) : '17:00';

            $phone = $control->user->phone ?? '';

            $rows[] = [
                $control->user->email ?? '',
                $phone !== '' ? "\t".$phone : '',
                $control->location->name ?? '',
                $daysString,
                $startTime,
                $endTime,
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
