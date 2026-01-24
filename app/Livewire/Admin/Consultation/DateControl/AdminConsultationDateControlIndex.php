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
    public $statusFilter = 'all'; // all, draft, completed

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

    private function getBaseQuery()
    {
        $query = UserControlSchedule::query()
            ->search($this->search)
            ->where('company_id', auth()->user()->company_id)
            ->with(['user', 'doctor', 'location', 'transaction']);

        // Filter by status
        if ($this->statusFilter === 'draft') {
            $query->whereHas('transaction', function ($q) {
                $q->where(function ($subQ) {
                    $subQ->where('status', 'draft')
                         ->orWhereNull('status');
                });
            });
        } elseif ($this->statusFilter === 'completed') {
            $query->whereHas('transaction', function ($q) {
                $q->where('status', 'completed');
            });
        }
        // 'all' doesn't need additional filter

        if ($this->selectedMonth && $this->selectedYear) {
            $query->whereMonth('date', $this->selectedMonth)
                ->whereYear('date', $this->selectedYear);
        }

        if ($this->filterLocation) {
            $query->where('location_id', $this->filterLocation);
        }

        return $query->orderBy('date', 'desc');
    }

    public function render()
    {
        $userControlDoctors = $this->getBaseQuery();

        $paginated = $userControlDoctors->paginate($this->perPage);

        // hitung total produk dari hasil query
        $allProducts = collect();
        foreach ($paginated as $userControlSchedule) {
            // Only count products for draft status
            if ($userControlSchedule->transaction && in_array($userControlSchedule->transaction->status, ['draft', null])) {
                if (!empty($userControlSchedule->products)) {
                    $allProducts = $allProducts->merge($userControlSchedule->products);
                }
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
