<?php

namespace App\Livewire\Auth\Login;

use App\Helpers\AlertHelper;
use App\Models\Company\Company;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Jantinnerezo\LivewireAlert\Facades\LivewireAlert;
use Livewire\Component;

class AuthLoginIndex extends Component
{
    public $code;

    public $captchaCode;

    public $captchaInput;

    public $username_or_email;

    public $password;

    public $remember = false;

    public function mount()
    {
        $this->generateCaptcha();

        if (config('app.env') === 'local' || config('app.env') === 'development') {
            $this->captchaInput = $this->captchaCode;
            $this->code = '1Br0ck';
            $this->username_or_email = 'burningroomtechnology';
            $this->password = 12345678;

            $this->login();
        }
    }

    public function generateCaptcha()
    {
        $this->captchaCode = collect(str_split('abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'))
            ->shuffle()
            ->take(6)
            ->implode('');
    }

    public function rules()
    {
        return [
            'code' => 'required',
            'username_or_email' => 'required',
            'password' => 'required',
            'captchaInput' => ['required', function ($attribute, $value, $fail) {
                if ($value !== $this->captchaCode) {
                    $fail('Kode captcha tidak sesuai.');
                }
            }],
        ];
    }

    public function messages()
    {
        return [
            'code.required' => 'Kode wajib diisi.',
            'username_or_email.required' => 'Username atau email wajib diisi.',
            'password.required' => 'Password wajib diisi.',
            'captchaInput.required' => 'Captcha wajib diisi.',
        ];
    }

    public function login()
    {
        $this->validate();

        $company = Company::where('code', $this->code)->first();
        if (! $company) {
            $this->showAlert('Kode perusahaan tidak ditemukan');

            return;
        }

        // Cek apakah is_main atau sudah expired
        // if (! $company->is_main) {
        //     if (! $company->is_lifetime) {
        //         if ($company->expires_at && now()->greaterThan($company->expires_at)) {
        //             $this->showAlert('Akses ditolak. Akun perusahaan sudah kedaluwarsa.');

        //             return;
        //         }
        //     }
        // }

        $user = User::where(function ($query) {
                $query->where('username', $this->username_or_email)
                    ->orWhere('email', $this->username_or_email);
            })
            ->first();

        if (! $user) {
            return AlertHelper::error('Akses Ditolak', 'Username atau email tidak ditemukan. Silakan periksa kembali atau hubungi administrator perusahaan.');
        }

        $userRoleCompany = $user->companyRoles()->where('company_id', $company->id)->first();

        if (! $userRoleCompany) {
            AlertHelper::error('Akses Ditolak', 'Anda tidak memiliki akses ke perusahaan ini. Silakan hubungi administrator perusahaan untuk mendapatkan akses.');

            return;
        }

        $loginField = filter_var($this->username_or_email, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        $credentials = [
            $loginField => $this->username_or_email,
            'password' => $this->password,
        ];

        if (auth()->attempt($credentials, $this->remember)) {
            $user = User::find(auth()->user()->id);
            $user->company_id = $company->id;
            $user->save();

            session()->flash('saved', [
                'title' => 'Login Berhasil!',
                'text' => 'Anda berhasil login ke sistem!',
            ]);

            return redirect()->intended(route('user.dashboard'));
        }

        $this->showAlert('Email, username, atau password salah');
    }

    protected function showAlert($message)
    {
        LivewireAlert::title('Gagal')
            ->text($message)
            ->error()
            ->position('top-end')
            ->toast()
            ->timer(1000)
            ->withOptions([
                'width' => '400px',
                'padding' => '10px',
                'background' => '#fff',
                'customClass' => [
                    'popup' => 'animate__animated animate__fadeInRight',
                    'title' => 'text-sm',
                    'content' => 'text-xs',
                ],
                'showConfirmButton' => false,
                'timerProgressBar' => true,
                'didOpen' => "(toast) => {
                const progressBar = toast.querySelector('.swal2-timer-progress-bar');
                progressBar.style.backgroundColor = '#dc3545';
            }",
            ])
            ->show();
    }

    public function render()
    {
        return view('livewire.auth.login.auth-login-index')
            ->extends('layout.auth.app')
            ->section('content');
    }
}
