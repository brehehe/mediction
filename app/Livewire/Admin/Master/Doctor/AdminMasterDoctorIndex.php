<?php

namespace App\Livewire\Admin\Master\Doctor;

use App\Helpers\AlertHelper;
use App\Http\Controllers\API\TestingController;
use App\service\apiservice;
use Illuminate\Support\Facades\Http;
use Livewire\Component;

class AdminMasterDoctorIndex extends Component
{
    public $nik;
    protected $apiService;

    public function mount()
    {
        $this->apiService = app(apiservice::class);
    }

    public function openModal() {
        $this->dispatch('open-modal', ['id'=>'modal']);
    }

    public function closeModal() {
        $this->reset(['nik']);
        $this->dispatch('close-modal', ['id'=>'modal']);
    }

    public function searchNik() {
        if ($this->nik == '') {
            AlertHelper::error('Gagal', 'NIK tidak boleh kosong');
            return;
        }

        if (!is_numeric($this->nik)) {
            AlertHelper::error('Gagal', 'NIK harus berupa angka');
            return;
        }

        if (strlen($this->nik) < 16) {
            AlertHelper::error('Gagal', 'NIK harus 16 digit');
            return;
        }

        $data = [
            'company_id' => auth()->user()->company_id,
            'nik' => $this->nik,
            'name' => 'dr. Yoga Yandika, Sp.A',
        ];



        dd(app(apiservice::class)->getPratition($data));

    }

    public function render()
    {
        return view('livewire.admin.master.doctor.admin-master-doctor-index')
        ->extends('layout.app')
        ->section('content');
    }
}
