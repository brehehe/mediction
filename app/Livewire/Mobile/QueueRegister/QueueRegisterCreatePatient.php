<?php

namespace App\Livewire\Mobile\QueueRegister;

use App\Models\Master\CodeSystem\Patient\MasterPatientMaritalStatus;
use App\Traits\OneHealth\AuthenticateTrait;
use App\Traits\Region\RegionTrait;
use Livewire\Component;

class QueueRegisterCreatePatient extends Component
{
    use RegionTrait, AuthenticateTrait;
    public bool $use_mother_nik = false; // default: NIK (OFF)
    public $identity_card;

    //Array
    public $provinces = [];
    public $cities = [];
    public $districts = [];
    public $subDistricts = [];
    public $maritalStatusDetails = [];

    //Data
    public $province_code;
    public $city_code;
    public $district_code;
    public $sub_district_code;

    public function render()
    {
        return view('livewire.mobile.queue-register.queue-register-create-patient')->layout('layout.mobile.app-mobile', [
            'activeTab'  => 'queue-register-create-patient',
            'title'      => 'Queue',
            'showHeader' => false,
            'showBottom' => false,
        ]);
    }

    public function mount()
    {
        $this->provinces = [];
        $this->provinces = $this->getProvinceTrait();

        $this->maritalStatusDetails = MasterPatientMaritalStatus::select('code', 'display')->get()->map(function ($item) {
            return [
                'code' => $item->code,
                'display' => $item->display,             // versi asli
                'display_ind' => $item->display_ind,     // otomatis dari accessor
            ];
        });
    }

    public function updatedUseMotherNik($value): void
    {
        $this->identity_card = null;
    }

    public function updatedProvinceCode()
    {
        $this->city_code = null;
        $this->cities    = $this->getCityTrait($this->province_code);
        $this->reset(['city_code', 'district_code', 'sub_district_code']);
    }

    public function updatedCityCode()
    {
        $this->districts = $this->getDistrictTrait($this->city_code);
        $this->reset(['district_code', 'sub_district_code']);
    }

    public function updatedDistrictCode()
    {
        $this->subDistricts = $this->getSubDistrictTrait($this->district_code);
        $this->reset('sub_district_code');
    }
}
