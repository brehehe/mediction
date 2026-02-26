<?php

namespace App\Livewire\Mobile\Home;

use App\Services\Mobile\Patient\PatientService;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class HomeIndex extends Component
{
    //service
    protected PatientService $patientService;

    //data
    public $user;

    public array $queueSlides = [
        [
            'patient_name' => 'Muhammad Aulia Daffa',
            'queue_number' => 'DM016',
            'total_queue' => '015',
            'current_queue' => 'DM007',
            'check_date' => '24/11/22',
            'doctor_status' => 'Sudah Datang',
            'doctor_status_color' => 'text-sky-500',
        ],
        [
            'patient_name' => 'Darwaman Gunawangsa',
            'queue_number' => 'DM017',
            'total_queue' => '020',
            'current_queue' => 'DM010',
            'check_date' => '24/11/22',
            'doctor_status' => 'Dalam Perjalanan',
            'doctor_status_color' => 'text-amber-500',
        ],
        [
            'patient_name' => 'Erica Nur',
            'queue_number' => 'DM018',
            'total_queue' => '021',
            'current_queue' => 'DM011',
            'check_date' => '24/11/22',
            'doctor_status' => 'Belum Datang',
            'doctor_status_color' => 'text-rose-500',
        ],
        [
            'patient_name' => 'Erica Nur',
            'queue_number' => 'DM018',
            'total_queue' => '021',
            'current_queue' => 'DM011',
            'check_date' => '24/11/22',
            'doctor_status' => 'Belum Datang',
            'doctor_status_color' => 'text-rose-500',
        ],
        [
            'patient_name' => 'Erica Nur',
            'queue_number' => 'DM018',
            'total_queue' => '021',
            'current_queue' => 'DM011',
            'check_date' => '24/11/22',
            'doctor_status' => 'Belum Datang',
            'doctor_status_color' => 'text-rose-500',
        ],
        [
            'patient_name' => 'Erica Nur',
            'queue_number' => 'DM018',
            'total_queue' => '021',
            'current_queue' => 'DM011',
            'check_date' => '24/11/22',
            'doctor_status' => 'Belum Datang',
            'doctor_status_color' => 'text-rose-500',
        ],
        [
            'patient_name' => 'Erica Nur',
            'queue_number' => 'DM018',
            'total_queue' => '021',
            'current_queue' => 'DM011',
            'check_date' => '24/11/22',
            'doctor_status' => 'Belum Datang',
            'doctor_status_color' => 'text-rose-500',
        ],
        [
            'patient_name' => 'Erica Nur',
            'queue_number' => 'DM018',
            'total_queue' => '021',
            'current_queue' => 'DM011',
            'check_date' => '24/11/22',
            'doctor_status' => 'Belum Datang',
            'doctor_status_color' => 'text-rose-500',
        ],
        [
            'patient_name' => 'Erica Nur',
            'queue_number' => 'DM018',
            'total_queue' => '021',
            'current_queue' => 'DM011',
            'check_date' => '24/11/22',
            'doctor_status' => 'Belum Datang',
            'doctor_status_color' => 'text-rose-500',
        ],
        [
            'patient_name' => 'Erica Nur',
            'queue_number' => 'DM018',
            'total_queue' => '021',
            'current_queue' => 'DM011',
            'check_date' => '24/11/22',
            'doctor_status' => 'Belum Datang',
            'doctor_status_color' => 'text-rose-500',
        ],
        [
            'patient_name' => 'Erica Nur',
            'queue_number' => 'DM018',
            'total_queue' => '021',
            'current_queue' => 'DM011',
            'check_date' => '24/11/22',
            'doctor_status' => 'Belum Datang',
            'doctor_status_color' => 'text-rose-500',
        ],
        [
            'patient_name' => 'Erica Nur',
            'queue_number' => 'DM018',
            'total_queue' => '021',
            'current_queue' => 'DM011',
            'check_date' => '24/11/22',
            'doctor_status' => 'Belum Datang',
            'doctor_status_color' => 'text-rose-500',
        ],
    ];

    public function boot(PatientService $patientService)
    {
        $this->patientService = $patientService;
    }

    public function render()
    {
        return view('livewire.mobile.home.home-index')->layout('layout.mobile.app-mobile', [
            'title' => 'Home',
            'showHeader' => false, // login tanpa topbar
            'showBottom' => true,

        ]);
    }

    public function mount()
    {
        // $this->user = Auth::user();
        // $getFamily = $this->patientService->getFamilyMember($this->user?->id);

        // dd(empty([]));
    }
}
