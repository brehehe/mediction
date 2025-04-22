<?php

namespace App\Livewire\Admin\Master\Setting;

use App\Helpers\AlertHelper;
use App\Models\Company\OneHealthy;
use Illuminate\Support\Facades\Crypt;
use Livewire\Component;

class AdminMasterSettingIndex extends Component
{
    public $tabs = [
        'perusahaan', 'satu-sehat'
    ];
    public $currentTab;

    // General
    public $company_id;

    // Perusahaan

    // Satu Sehat
    public $organization_id, $client_id, $client_secret;

    public function mount() {
        $this->company_id = auth()->user()->company_id;
        $this->setTab('perusahaan');
    }

    public function setTab($tab)
    {
        $this->reset(['organization_id', 'client_id', 'client_secret']);
        if ($tab === 'satu-sehat') {
            $oneHealth = OneHealthy::where('company_id', $this->company_id)->first();
            if ($oneHealth) {
                $this->organization_id = Crypt::decryptString($oneHealth->organization_id);
                $this->client_id = Crypt::decryptString($oneHealth->client_id);
                $this->client_secret = Crypt::decryptString($oneHealth->client_secret);
            }
        }
        $this->currentTab = $tab;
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
        }
    }

    public function render()
    {
        return view('livewire.admin.master.setting.admin-master-setting-index')
        ->extends('layout.app')
        ->section('content');
    }
}
