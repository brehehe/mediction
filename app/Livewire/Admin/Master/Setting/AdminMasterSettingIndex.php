<?php

namespace App\Livewire\Admin\Master\Setting;

use App\Helpers\AlertHelper;
use App\Http\Controllers\API\OneHealth\Auth\AuthController;
use App\Http\Controllers\API\OneHealth\MasterData\RegionController;
use App\Models\Company\Company;
use App\Models\Company\OneHealthy;
use App\Models\Country\Country;
use App\Models\Master\Region\City;
use App\Models\Master\Region\District;
use App\Models\Master\Region\Province;
use App\Models\Master\Region\SubDistrict;
use App\Models\Service\Service;
use Illuminate\Support\Env;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\WithFileUploads;

class AdminMasterSettingIndex extends Component
{
    use WithFileUploads;
    public $tabs = [
        'perusahaan', 'satu-sehat'
    ];
    public $currentTab;

    // General
    public $company_id, $getProvinces = [], $getCities = [], $getDistricts = [], $getSubDistricts = [], $services = [], $url, $getCountrys = [];

    // Perusahaan
    public $service_id, $code, $name, $email_company, $phone, $website, $province, $city, $district, $sub_district, $postal_code, $country, $address, $logo_old, $logo, $tax_id, $industry, $description, $pic_name, $pic_position, $pic_phone, $pic_email;

    // Satu Sehat
    public $organization_id, $client_id, $client_secret;

    public function mount() {

        $this->company_id = auth()->user()->company_id;

        $access_token = Cache::get('accessToken');

        if (!$access_token) {
            (new AuthController)->accessToken();
            $access_token = Cache::get('accessToken');
        }
        $this->url = Env('APP_URL');

        $this->getProvinces = Province::select('code', 'name')
            ->orderBy('name', 'asc')
            ->get()
            ->toArray();

        if (empty($this->getProvinces)) {
            $this->reset['getProvinces'];

            (new RegionController)->getProvince();
            $this->getProvinces = Province::select('code', 'name')
            ->orderBy('name', 'asc')
            ->get()
            ->toArray();
        }

        $this->getCountrys = Country::select('code','name')->orderBy('name','asc')->get()->toArray();
        $this->services = Service::select('id','name')->orderBy('name','asc')->get()->toArray();
        $this->setTab('perusahaan');
    }

    public function setTab($tab)
    {
        $this->reset(['organization_id', 'client_id', 'client_secret','service_id','code', 'name', 'email_company', 'phone', 'website', 'province', 'city', 'district', 'sub_district', 'postal_code', 'address', 'logo_old', 'logo', 'tax_id', 'industry', 'description', 'pic_name', 'pic_position', 'pic_phone', 'pic_email']);

        if ($tab === 'satu-sehat') {
            $oneHealth = OneHealthy::where('company_id', $this->company_id)->first();
            if ($oneHealth) {
                $this->organization_id = Crypt::decryptString($oneHealth->organization_id);
                $this->client_id = Crypt::decryptString($oneHealth->client_id);
                $this->client_secret = Crypt::decryptString($oneHealth->client_secret);
            }
        } elseif ($tab === 'perusahaan') {
            $company = Company::find($this->company_id);
            if ($company) {
                $this->service_id = $company->service_id;
                $this->code = $company->code;
                $this->name = $company->name;
                $this->email_company = $company->email_company;
                $this->phone = $company->phone;
                $this->website = $company->website;
                if ($this->province) {
                    $this->province = $company->province;
                    $this->updatedProvince(); // Trigger the updatedProvince even
                }
                if ($this->city) {
                    $this->city = $company->city;
                    $this->updatedCity(); // Trigger the updatedProvince even
                }
                if ($this->district) {
                    $this->district = $company->district;
                    $this->updatedDistrict(); // Trigger the updatedProvince even
                }
                $this->sub_district = $company->sub_district;
                $this->postal_code = $company->postal_code;
                $this->country = $company->country;
                $this->address = $company->address;
                $this->logo_old = $company->logo;
                $this->tax_id = $company->tax_id;
                $this->industry = $company->industry;
                $this->description = $company->description;
                $this->pic_name = $company->pic_name;
                $this->pic_position = $company->pic_position;
                $this->pic_phone = $company->pic_phone;
                $this->pic_email = $company->pic_email;
            }
        }
        $this->currentTab = $tab;
    }

    public function updatedProvince()
    {
        $this->reset(['getCities','city','district','sub_district']);

        if ($this->province) {
            $this->getCities = City::where('parent_code', $this->province)
                ->select('code', 'name')
                ->orderBy('name', 'asc')
                ->get()
                ->toArray();

                if (empty($this->getCities)) {
                    $this->getCities = [];

                    // Membuat instance request dengan parameter yang diperlukan
                    $request = new \Illuminate\Http\Request();
                    $request->merge(['province_codes' => $this->province]); // Pass province code ke request

                    // Memanggil method getCity dan mengirim request
                    (new RegionController)->getCity($request);

                    // Setelah getCity dipanggil, kamu bisa mengambil data lagi jika perlu
                    $this->getCities = City::where('parent_code', $this->province)
                        ->select('code', 'name')
                        ->orderBy('name', 'asc')
                        ->get()
                        ->toArray();
                }
        }
    }

    public function updatedCity()
    {
        $this->reset(['getDistricts','district','sub_district']);

        if ($this->city) {
            $this->getDistricts = District::where('parent_code', $this->city)
                ->select('code', 'name')
                ->orderBy('name', 'asc')
                ->get()
                ->toArray();

                if (empty($this->getDistricts)) {
                    $this->getDistricts = [];

                    // Membuat instance request dengan parameter yang diperlukan
                    $request = new \Illuminate\Http\Request();
                    $request->merge(['city_codes' => $this->city]); // Pass city code ke request

                    // Memanggil method getDistrict dan mengirim request
                    (new RegionController)->getDistrict($request);

                    // Setelah getDistrict dipanggil, kamu bisa mengambil data lagi jika perlu
                    $this->getDistricts = District::where('parent_code', $this->city)
                        ->select('code', 'name')
                        ->orderBy('name', 'asc')
                        ->get()
                        ->toArray();
                }
        }
    }

    public function updatedDistrict()
    {
        $this->reset(['getSubDistricts','sub_district']);

        if ($this->district) {
            $this->getSubDistricts = SubDistrict::where('parent_code', $this->district)
                ->select('code', 'name')
                ->orderBy('name', 'asc')
                ->get()
                ->toArray();

                if (empty($this->getSubDistricts)) {
                    $this->getSubDistricts = [];

                    // Membuat instance request dengan parameter yang diperlukan
                    $request = new \Illuminate\Http\Request();
                    $request->merge(['district_codes' => $this->district]); // Pass district code ke request

                    // Memanggil method getSubDistrist dan mengirim request
                    (new RegionController)->getSubDistrist($request);

                    // Setelah getSubDistrist dipanggil, kamu bisa mengambil data lagi jika perlu
                    $this->getSubDistricts = SubDistrict::where('parent_code', $this->district)
                        ->select('code', 'name')
                        ->orderBy('name', 'asc')
                        ->get()
                        ->toArray();
                }
        }
    }


    public function save()
    {
        if ($this->currentTab === 'satu-sehat') {
            $this->validate([
                'organization_id' => 'required',
                'client_id' => 'required',
                'client_secret' => 'required',
            ]);

            OneHealthy::updateOrCreate([
                'company_id' => $this->company_id,
            ],[
                'organization_id' => Crypt::encryptString($this->organization_id),
                'client_id' => Crypt::encryptString($this->client_id),
                'client_secret' => Crypt::encryptString($this->client_secret),
            ]);

            return AlertHelper::success('Berhasil','Data berhasil disimpan.');
        } elseif ($this->currentTab === 'perusahaan') {
            $this->validate([
                'service_id' =>'required',
                'code' =>'required',
                'name' =>'required',
                'email_company' =>'required',
                'phone' =>'required',
                'province' =>'required',
                'city' =>'required',
                'district' =>'required',
                'sub_district' =>'required',
                'postal_code' =>'required',
                'country' =>'required',
                'address' =>'required',
                'description' =>'required',
                'pic_name' =>'required',
                'pic_position' =>'required',
                'pic_phone' =>'required',
                'pic_email' =>'required',
                'logo'=>'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            ]);

            if ($this->logo) {
                $logoPath = $this->logo->storeAs(
                    'public/company',
                    $this->name . '_' . time() . '.' . $this->logo->getClientOriginalExtension()
                );
                $this->logo = str_replace('public/', '', $logoPath); // Simpan hanya path relatif untuk database
            } else {
                $this->logo = $this->logo_old;
            }

            Company::updateOrCreate([
                'id' => $this->company_id,
            ],[
                'service_id' => $this->service_id,
                'code' => $this->code,
                'name' => $this->name,
                'email_company' => $this->email_company,
                'phone' => $this->phone,
                'website' => $this->website,
                'province' => $this->province,
                'city' => $this->city,
                'district' => $this->district,
               'sub_district' => $this->sub_district,
                'postal_code' => $this->postal_code,
                'address' => $this->address,
                'logo' => $this->logo,
                'tax_id' => $this->tax_id,
                'industry' => $this->industry,
                'description' => $this->description,
                'pic_name' => $this->pic_name,
                'pic_position' => $this->pic_position,
                'pic_phone' => $this->pic_phone,
                'pic_email' => $this->pic_email,
            ]);

            return AlertHelper::success('Berhasil','Data berhasil disimpan.');
        }
    }

    public function render()
    {
        return view('livewire.admin.master.setting.admin-master-setting-index')
        ->extends('layout.app')
        ->section('content');
    }
}
