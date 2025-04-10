<?php

namespace App\Livewire\Auth\Register;

use Livewire\Component;
use Livewire\WithFileUploads;

class AuthRegisterIndex extends Component
{
    use WithFileUploads;

    public $step = 1;

    public $name;

    public $phone;

    public $website;

    public $address;

    public $city;

    public $state;

    public $postal_code;

    public $country;

    public $logo;

    public $tax_id;

    public $industry;

    public $description;

    public $email;

    public $username;

    public $password;

    public $password_confirmation;

    public function mount()
    {
        $this->step = 1;
    }

    public function nextStep()
    {
        if ($this->step === 1) {
            $this->validate([
                'name' => 'required|string|max:255',
                'phone' => 'required|string|max:20',
                'website' => 'nullable|string|max:255',
            ]);
        } elseif ($this->step === 2) {
            $this->validate([
                'address' => 'required|string|max:255',
                'city' => 'required|string|max:100',
                'state' => 'required|string|max:100',
                'postal_code' => 'nullable|string|max:20',
                'country' => 'nullable|string|max:100',
            ]);
        } elseif ($this->step === 3) {
            $this->validate([
                'logo' => 'required|image|max:2048',
                // 'tax_id' => 'required|string|max:50',
                // 'industry' => 'required|string|max:100',
                // 'description' => 'required|string|max:1000',
            ]);
        } elseif ($this->step === 4) {
            $this->validate([
                'email' => 'required|email|unique:users,email',
                'username' => 'required|string|min:4|max:20|unique:users,username',
                'password' => 'required|string|min:8|confirmed',
                'password_confirmation' => 'required|string|min:8',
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
        // Validasi akhir sebelum submit
        $this->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'website' => 'nullable|string|max:255',

            'address' => 'required|string|max:255',
            'city' => 'required|string|max:100',
            'state' => 'required|string|max:100',
            'postal_code' => 'nullable|string|max:20',
            'country' => 'nullable|string|max:100',

            'logo' => 'required|image|max:2048',
            // 'tax_id' => 'required|string|max:50',
            // 'industry' => 'required|string|max:100',
            // 'description' => 'required|string|max:1000',

            'email' => 'required|email|unique:users,email',
            'username' => 'required|string|min:4|max:20|unique:users,username',
            'password' => 'required|string|min:8|confirmed',
            'password_confirmation' => 'required|string|min:8',
        ]);

        // Simpan data user (contoh saja)
        // User::create([...]);

        // Reset atau redirect
    }

    public function messages()
    {
        return [
            // Step 1
            'name.required' => 'Nama perusahaan wajib diisi.',
            'phone.required' => 'Nomor telepon wajib diisi.',

            // Step 2
            'address.required' => 'Alamat wajib diisi.',
            'city.required' => 'Kota wajib diisi.',
            'state.required' => 'Provinsi wajib diisi.',

            // Step 3
            'logo.required' => 'Logo perusahaan wajib diunggah.',
            'logo.image' => 'Logo harus berupa gambar.',
            'logo.max' => 'Ukuran logo maksimal 2MB.',
            'tax_id.required' => 'NPWP / Tax ID wajib diisi.',
            'industry.required' => 'Industri wajib diisi.',
            'description.required' => 'Deskripsi perusahaan wajib diisi.',

            // Step 4
            'email.required' => 'Email pengguna wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',

            'username.required' => 'Username wajib diisi.',
            'username.min' => 'Username minimal 4 karakter.',
            'username.max' => 'Username maksimal 20 karakter.',
            'username.unique' => 'Username sudah digunakan.',

            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',

            'password_confirmation.required' => 'Konfirmasi password wajib diisi.',
            'password_confirmation.min' => 'Konfirmasi password minimal 8 karakter.',
        ];
    }

    public function removeLogo()
    {
        $this->logo = null;
    }

    public function render()
    {
        return view('livewire.auth.register.auth-register-index')
            ->extends('layout.auth.app')
            ->section('content');
    }
}
