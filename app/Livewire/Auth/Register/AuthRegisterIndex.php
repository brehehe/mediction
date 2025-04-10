<?php

namespace App\Livewire\Auth\Register;

use Livewire\Component;

class AuthRegisterIndex extends Component
{
    public $step = 1;

    public $name;

    public $email;

    public $phone;

    public $website;

    public $address;

    public $city;

    public $state;

    public $postal_code;

    public $country;

    public $logo;

    public $tax_id;

    public $registration_number;

    public $industry;

    public $description;

    public function mount()
    {
        $this->step = 1;
    }

    public function nextStep()
    {
        if ($this->step === 1) {
            $this->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:companies,email',
                'phone' => 'required|string|max:20',
            ]);
        } elseif ($this->step === 2) {
            $this->validate([
                'address' => 'required|string|max:255',
                'city' => 'required|string|max:100',
                'state' => 'required|string|max:100',
            ]);
        }

        $this->step++;
    }

    public function prevStep()
    {
        $this->step--;
    }

    public function register()
    {
        $this->validate([
            'postal_code' => 'required|string|max:10',
            'country' => 'required|string|max:100',
            'logo' => 'required|image|max:2048',
            'tax_id' => 'required|string|max:50',
            'registration_number' => 'required|string|max:50',
            'industry' => 'required|string|max:100',
            'description' => 'required|string|max:1000',
        ]);
    }

    public function messages()
    {
        return [
            'name.required' => 'Nama perusahaan wajib diisi.',
            'email.required' => 'Email resmi wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',
            'phone.required' => 'Nomor telepon wajib diisi.',

            'address.required' => 'Alamat wajib diisi.',
            'city.required' => 'Kota wajib diisi.',
            'state.required' => 'Provinsi wajib diisi.',

            'postal_code.required' => 'Kode pos wajib diisi.',
            'country.required' => 'Negara wajib diisi.',
            'logo.required' => 'Logo perusahaan wajib diunggah.',
            'logo.image' => 'Logo harus berupa gambar.',
            'logo.max' => 'Ukuran logo maksimal 2MB.',
            'tax_id.required' => 'NPWP / Tax ID wajib diisi.',
            'registration_number.required' => 'Nomor registrasi wajib diisi.',
            'industry.required' => 'Industri wajib diisi.',
            'description.required' => 'Deskripsi perusahaan wajib diisi.',
        ];
    }

    public function render()
    {
        return view('livewire.auth.register.auth-register-index')
            ->extends('layouts.auth.app')
            ->section('content');
    }
}
