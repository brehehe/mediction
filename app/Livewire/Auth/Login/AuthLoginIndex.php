<?php

namespace App\Livewire\Auth\Login;

use Jantinnerezo\LivewireAlert\Facades\LivewireAlert;
use Livewire\Component;

class AuthLoginIndex extends Component
{
    // use LivewireAlert;

    public $code;

    public $captchaCode;

    public $captchaInput;

    public $email;

    public $password;

    public function mount()
    {
        $this->generateCaptcha();
    }

    public function generateCaptcha()
    {
        $this->captchaCode = collect(str_split('abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'))
            ->shuffle()
            ->take(6)
            ->implode('');
    }

    public $remember = false;

    public function rules()
    {
        return [
            'code' => 'required',
            'email' => 'required|email',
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
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Email tidak valid.',
            'password.required' => 'Password wajib diisi.',
            'captchaInput.required' => 'Captcha wajib diisi.',
        ];
    }

    public function login()
    {
        $this->validate();
        if (auth()->attempt(['email' => $this->email, 'password' => $this->password], $this->remember)) {
            LivewireAlert::title('Berhasil')
                ->text('Anda berhasil login')
                ->success()
                ->position('top-end')
                ->show();

            return redirect()->intended(route('dashboard'));
        }
        LivewireAlert::title('Gagal')
            ->text('Email atau password salah')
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
