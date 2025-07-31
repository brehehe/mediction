<?php

namespace App\Livewire\Queue;

use App\Models\Company\Company;
use App\Models\Location\Location;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Request;
use Livewire\Component;

class QueueRegister extends Component
{
    public $step = 1, $progress_bar = 20, $open_form = false;
    public $company_items = [], $poli_items = [], $doctors = [], $time_slots = [];
    public $company, $poli, $selected_doctor, $visit_date, $selected_time;

    public function render()
    {
        return view('livewire.queue.queue-register')->extends('layout.queue.app');
    }

    public function mount()
    {
        // dd(Request::root() == 'http://127.0.0.1:8000');
        if (Request::root() == 'http://127.0.0.1:8000') {
            $this->company_items = Company::orderBy('order', 'ASC')->first()->companies()->select('id', 'name')->get();
        }
        $this->company_items = Company::orderBy('order', 'ASC')->first()->companies()->select('id', 'name')->get();

        // $this->company_items = [
        //     'id' => 1, ''
        // ];
        // dd($this->poli, $this->selected_doctor);
        // $this->poli_items = [
        //     ['value' => 'umum', 'emoji' => '🩺', 'title' => 'Poli Umum', 'desc' => 'Pemeriksaan kesehatan umum dan konsultasi medis'],
        //     ['value' => 'gigi', 'emoji' => '🦷', 'title' => 'Poli Gigi', 'desc' => 'Perawatan gigi, mulut, dan kesehatan oral'],
        //     ['value' => 'mata', 'emoji' => '👁️', 'title' => 'Poli Mata', 'desc' => 'Pemeriksaan mata, penglihatan, dan kesehatan mata'],
        //     ['value' => 'anak', 'emoji' => '👶', 'title' => 'Poli Anak', 'desc' => 'Kesehatan anak, bayi, dan tumbuh kembang'],
        //     ['value' => 'kandungan', 'emoji' => '🤱', 'title' => 'Poli Kandungan', 'desc' => 'Kesehatan ibu, kandungan, dan kebidanan']
        // ];
    }

    public function updated()
    {
        if ($this->company) {
            $this->poli_items = Location::where('company_id', $this->company)->select('id', 'name', 'description')->get();
        }

        if ($this->poli) {
            $this->getDoctor($this->poli);
        }

        if ($this->visit_date) {
            $this->getTimeSlot($this->selected_doctor, $this->visit_date);
        }
    }

    public function nextStep()
    {
        $this->step += 1;
        $this->progress_bar += 20;
    }

    public function prevStep()
    {
        $this->step -= 1;
        $this->progress_bar -= 20;
    }

    public function getDoctor($poli)
    {
        $this->doctors = match ($poli) {
            'umum' => [
                ['id' => 1, 'name' => 'Dr. Ahmad Santoso, Sp.PD', 'quota' => 15, 'booked' => 8],
                ['id' => 2, 'name' => 'Dr. Siti Nurhaliza, Sp.PD', 'quota' => 12, 'booked' => 12],
                ['id' => 3, 'name' => 'Dr. Budi Hartono, Sp.PD', 'quota' => 10, 'booked' => 3],
            ],
            'gigi' => [
                ['id' => 4, 'name' => 'Dr. Maya Sari, Sp.KG', 'quota' => 8, 'booked' => 5],
                ['id' => 5, 'name' => 'Dr. Andi Wijaya, Sp.KG', 'quota' => 10, 'booked' => 10],
            ],
            'mata' => [
                ['id' => 6, 'name' => 'Dr. Lisa Permata, Sp.M', 'quota' => 12, 'booked' => 7],
                ['id' => 7, 'name' => 'Dr. Rudi Setiawan, Sp.M', 'quota' => 8, 'booked' => 2],
            ],
            'anak' => [
                ['id' => 8, 'name' => 'Dr. Indira Sari, Sp.A', 'quota' => 10, 'booked' => 4],
                ['id' => 9, 'name' => 'Dr. Bambang Sutrisno, Sp.A', 'quota' => 8, 'booked' => 6],
            ],
            'kandungan' => [
                ['id' => 10, 'name' => 'Dr. Ratna Dewi, Sp.OG', 'quota' => 12, 'booked' => 9],
                ['id' => 11, 'name' => 'Dr. Hendra Kusuma, Sp.OG', 'quota' => 10, 'booked' => 10],
            ],
            default => [],
        };
    }

    public function getTimeSlot($doctorId, $date)
    {
        // Simulasi data
        $this->time_slots = [
            ['id' => 1, 'time' => '08:00', 'label' => '08:00 - 09:00', 'quota' => 3, 'booked' => 1],
            ['id' => 2, 'time' => '09:00', 'label' => '09:00 - 10:00', 'quota' => 3, 'booked' => 3],
            ['id' => 3, 'time' => '10:00', 'label' => '10:00 - 11:00', 'quota' => 3, 'booked' => 0],
            // ...dan seterusnya
        ];
    }

    public function formAddPatient()
    {
        if ($this->open_form == false) {
            $this->open_form = true;
        } else {
            $this->open_form = false;
        }
    }
}
