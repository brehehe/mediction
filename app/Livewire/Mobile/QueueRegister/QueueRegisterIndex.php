<?php

namespace App\Livewire\Mobile\QueueRegister;

use Livewire\Component;

class QueueRegisterIndex extends Component
{
    public int $selectedPatientId = 2;
    public string $selectedDateKey = 'today';
    public string $selectedCategory = 'igd';
    public ?int $selectedScheduleId = null;

    public function render()
    {
        // dummy data (gantikan dari DB)
        $patients = [
            [
                'id'       => 1,
                'name'     => 'Darwaman Gunawangsa',
                'rm'       => 'RM21285-101223/15',
                'tag'      => 'Suami',
                'tagClass' => 'bg-pink-100 text-pink-600',
                'avatar'   => asset('asset/img/mobile/male-profile.png')
            ],
            [
                'id'       => 2,
                'name'     => 'Erica Nur',
                'rm'       => 'RM21285-101224/15',
                'tag'      => 'Istri',
                'tagClass' => 'bg-emerald-100 text-emerald-600',
                'avatar'   => asset('asset/img/mobile/female-profile.png')
            ],
            [
                'id'       => 3,
                'name'     => 'Muhammad Daffa',
                'rm'       => 'RM21285-101223/15',
                'tag'      => 'Anak ke-1',
                'tagClass' => 'bg-emerald-100 text-emerald-600',
                'avatar'   => asset('asset/img/mobile/male-profile.png')
            ],
        ];

        $dates = [
            ['key' => 'today', 'title' => 'Hari ini', 'subtitle' => ''],
            ['key' => 'tue23',  'title' => 'Sel', 'subtitle' => '23'],
            ['key' => 'wed23',  'title' => 'Rab', 'subtitle' => '23'],
            ['key' => 'thu24',  'title' => 'Kam', 'subtitle' => '24'],
            ['key' => 'fri25',  'title' => 'Jum', 'subtitle' => '25'],
            ['key' => 'sat25',  'title' => 'Sab', 'subtitle' => '25'],
        ];

        $categories = [
            ['key' => 'igd', 'label' => 'IGD'],
            ['key' => 'mata', 'label' => 'Dokter Mata'],
            ['key' => 'gigi', 'label' => 'Dokter Gigi'],
            ['key' => 'kandungan', 'label' => 'Dokter Kandungan'],
            ['key' => 'anak', 'label' => 'Dokter Anak'],
        ];

        $schedules = [
            [
                'id'       => 101,
                'doctor'   => 'dr. Sugiarto Syamsul',
                'desc'     => 'Poliklinik Geriatri (Layanan Orang tua Sehat)',
                'time'     => '08:00 WIB – 10:00 WIB',
                'avatar'   => asset('asset/img/mobile/male-doctor.png'),
                'selected' => false,
            ],
            [
                'id'       => 102,
                'doctor'   => 'dr. Hendry Sultoni',
                'desc'     => 'Poliklinik Bedah Umum',
                'time'     => '10:00 WIB – 12:00 WIB',
                'avatar'   => asset('asset/img/mobile/male-doctor.png'),
                'selected' => false,
            ],
        ];

        return view('livewire.mobile.queue-register.queue-register-index', compact('patients', 'dates', 'categories', 'schedules'))->layout('layout.mobile.app-mobile', [
            'activeTab'  => 'queue-register',
            'title'      => 'Queue',
            'showHeader' => false,              // login tanpa topbar
            'showBottom' => true,
        ]);
    }

    public function mount(): void
    {
        // optional: default pilih schedule pertama
        $this->selectedScheduleId = $this->selectedScheduleId ?? null;
    }

     public function selectPatient(int $id): void
    {
        $this->selectedPatientId = $id;
    }

    public function selectDate(string $key): void
    {
        $this->selectedDateKey = $key;
    }

    public function selectCategory(string $key): void
    {
        $this->selectedCategory = $key;
    }

    public function selectSchedule(int $id): void
    {
        $this->selectedScheduleId = $id;
    }
}
