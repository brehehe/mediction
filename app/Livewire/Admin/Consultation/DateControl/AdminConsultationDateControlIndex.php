<?php

namespace App\Livewire\Admin\Consultation\DateControl;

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
    public $filterDoctor = null, $filterPatient = null, $filterLocations = null, $filterStartDate = null, $filterEndDate = null;

    public function mount()
    {
        $this->doctors = User::role('Dokter')->select('id', 'name')->get()->pluck('name', 'id')->toArray();
        $this->patients = User::role('Pasien')->select('id', 'name')->get()->pluck('name', 'id')->toArray();
        $this->locations = Location::select('id', 'name')->get()->pluck('name', 'id')->toArray();
        $this->filterStartDate = date('Y-m-d');
        $this->filterEndDate = date('Y-m-d');
    }

    public function render()
    {
        $userControlDoctors = UserControlSchedule::search($this->search);

        if ($this->filterDoctor) {
            $userControlDoctors->where('doctor_id', $this->filterDoctor);
        }

        if ($this->filterPatient) {
            $userControlDoctors->where('patient_id', $this->filterPatient);
        }

        if ($this->filterLocations) {
            $userControlDoctors->where('location_id', $this->filterLocations);
        }

        // if ($this->filterStartDate) {
        //     $userControlDoctors->whereDate('date', '>=', $this->filterStartDate);
        // }

        // if ($this->filterEndDate) {
        //     $userControlDoctors->whereDate('date', '<=', $this->filterEndDate);
        // }

        return view('livewire.admin.consultation.date-control.admin-consultation-date-control-index', [
            'userControlDoctors' => $userControlDoctors->paginate($this->perPage)
        ])
            ->extends('layout.app')
            ->section('content');
    }
}
