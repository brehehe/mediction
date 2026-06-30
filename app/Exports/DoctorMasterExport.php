<?php

namespace App\Exports;

use App\Models\User;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class DoctorMasterExport implements FromArray, ShouldAutoSize, WithColumnFormatting, WithHeadings, WithStyles, WithTitle
{
    public function __construct(protected ?string $companyId) {}

    public function title(): string
    {
        return 'Data Dokter';
    }

    public function headings(): array
    {
        return [
            'Nama',
            'Username',
            'Email',
            'No Telepon',
            'NIK',
            'No SIP',
            'Spesialisasi',
            'Jenis Dokter',
            'Tipe Dokter (in/out)',
            'Status Aktif (1/0)',
            'Persentase Rujukan (%)',
            'Tarif Dokter (Rp)',
            'Insentif Dokter (Rp/%)',
            'Tipe Insentif Dokter (rupiah/percentage)',
            'Insentif Perawat (Rp/%)',
            'Tipe Insentif Perawat (rupiah/percentage)',
            'Alamat',
            'Jenis Kelamin (male/female)',
        ];
    }

    public function columnFormats(): array
    {
        return [
            'D' => NumberFormat::FORMAT_TEXT, // No Telepon
            'E' => NumberFormat::FORMAT_TEXT, // NIK
            'F' => NumberFormat::FORMAT_TEXT, // No SIP
        ];
    }

    public function array(): array
    {
        $doctors = User::where('company_id', $this->companyId)
            ->where('type_user', 'employee')
            ->whereHas('roles', function ($q) {
                $q->where('name', 'Dokter');
            })
            ->with(['userDetail', 'roleDoctor', 'userPrice' => function ($q) {
                $q->where('company_id', $this->companyId);
            }])
            ->get();

        $rows = [];
        foreach ($doctors as $doc) {
            $detailModel = $doc->userDetail;
            $priceModel = $doc->userPrice;

            // Prefix dengan apostrophe agar Excel tidak konversi ke angka
            $nik = $detailModel?->identity_card ?? '';
            $phone = $doc->phone ?? '';
            $sipNumber = $detailModel?->sip_number ?? '';

            $rows[] = [
                $doc->name,
                $doc->username,
                $doc->email,
                $phone !== '' ? "\t".$phone : '',    // tab prefix agar dibaca teks
                $nik !== '' ? "\t".$nik : '',         // tab prefix agar dibaca teks
                $sipNumber !== '' ? "\t".$sipNumber : '',
                $detailModel?->specialization ?? '',
                $detailModel?->doctor_type ?? 'general',
                $detailModel?->type ?? 'in',
                $doc->is_active ? '1' : '0',
                $detailModel?->referral_percentage ?? 0,
                $priceModel?->price_doctor ?? 0,
                $priceModel?->incentive_doctor ?? 0,
                $priceModel?->type_incentive_doctor ?? 'rupiah',
                $priceModel?->incentive_nurse ?? 0,
                $priceModel?->type_incentive_nurse ?? 'rupiah',
                $detailModel?->address ?? '',
                $detailModel?->administrative_gender ?? 'male',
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
