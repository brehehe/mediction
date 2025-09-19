<?php

namespace App\Livewire\Admin\Consultation\DateControl;

use App\Helpers\AlertHelper;
use App\Models\Location\Location;
use App\Models\User;
use App\Models\User\UserControlSchedule;
use Livewire\Component;
use Livewire\WithPagination;

class AdminConsultationDateControlIndex extends Component
{
    use WithPagination;
    public $perPage = 5, $search = '';
    public $doctors = [], $patients = [], $locations = [];
    public $filterDoctor = null, $filterPatient = null, $filterLocation = null, $filterStartDate = null, $filterEndDate = null;
    public $months = [];
    public $years = [];
    public $selectedMonth = null;
    public $selectedYear = null;

    public function mount()
    {
        $this->months = [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember',
        ];

        $this->years = range(date('Y') - 5, date('Y') + 5);

        $this->selectedMonth = date('n');
        $this->selectedYear = date('Y');

        $this->locations = Location::select('id', 'name')->get()->pluck('name', 'id')->toArray();
    }

    public function render()
    {
        $userControlDoctors = UserControlSchedule::search($this->search);

        if ($this->filterLocation) {
            $userControlDoctors->where('location_id', $this->filterLocation);
        }

        if ($this->selectedMonth && $this->selectedYear) {
            $userControlDoctors->whereMonth('date', (int) $this->selectedMonth)
                ->whereYear('date', (int) $this->selectedYear);
        }

        $paginated = $userControlDoctors->paginate($this->perPage);

        // hitung total produk dari hasil query
        $allProducts = collect();
        foreach ($paginated->whereIn('status', ['draft', null]) as $transaction) {
            if (!empty($transaction->products)) {
                $allProducts = $allProducts->merge($transaction->products);
            }
        }

        $productTotals = $allProducts->countBy(); // contoh: ['Paracetamol' => 5, 'Vaksin A' => 3]

        return view('livewire.admin.consultation.date-control.admin-consultation-date-control-index', [
            'userControlDoctors' => $paginated,
            'productTotals' => $productTotals,
        ])
            ->extends('layout.app')
            ->section('content');
    }

    public function confirmDetail($id)
    {
        return AlertHelper::confirmSave('detail', 'Apakah anda Yakin merubah status bahwa pasien sudah melaksanakan konsultasi?', $id);
    }

    public function detail($id)
    {
        $transaction = UserControlSchedule::find($id[0]);
        if ($transaction) {
            $transaction->status = 'completed';
            $transaction->save();

            return AlertHelper::success('Berhasil', 'Berhasil merubah status bahwa pasien sudah melaksanakan konsultasi');
        } else {
            return AlertHelper::error('Gagal', 'Data tidak ditemukan');
        }
    }

    public function confirmBack($id)
    {
        return AlertHelper::confirmSave('back', 'Apakah anda Yakin merubah status bahwa pasien belum melaksanakan konsultasi?', $id);
    }

    public function back($id)
    {
        $transaction = UserControlSchedule::find($id[0]);
        if ($transaction) {
            $transaction->status = 'draft';
            $transaction->save();

            return AlertHelper::success('Berhasil', 'Berhasil merubah status bahwa pasien belum melaksanakan konsultasi');
        } else {
            return AlertHelper::error('Gagal', 'Data tidak ditemukan');
        }
    }
}
