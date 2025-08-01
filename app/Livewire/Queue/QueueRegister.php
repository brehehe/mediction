<?php

namespace App\Livewire\Queue;

use App\Models\Company\Company;
use App\Models\Location\Location;
use App\Models\Transaction\Transaction;
use App\Models\User;
use App\Models\User\ControlDoctor;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Request;
use Livewire\Component;

class QueueRegister extends Component
{
    public $step = 1, $progress_bar = 20, $open_form = false;
    public $company_items = [], $poli_items = [], $doctors = [], $time_slots = [];
    public $company, $poli, $selected_doctor, $visit_date, $day, $selected_time;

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
            $this->doctors =  User::where('type_user', 'employee')
                ->orderBy('name', 'asc')->get();
            // dd($this->company, $this->doctors);
        }

        if ($this->poli) {
            // $this->reset('selected_doctor', 'visit_date', 'day', 'time_slots');
            $this->doctors =  User::where('type_user', 'employee')->orderBy('name', 'asc')->get();
        }

        if ($this->selected_doctor) {
            $this->reset('time_slots');
            $this->getControlDoctors();
        }

        if ($this->visit_date) {
            $this->reset('time_slots');
            $this->getControlDoctors();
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

    public function getControlDoctors()
    {
        if ($this->poli && $this->selected_doctor && $this->visit_date) {
            $days = [
                'Sunday'    => 'Minggu',
                'Monday'    => 'Senin',
                'Tuesday'   => 'Selasa',
                'Wednesday' => 'Rabu',
                'Thursday'  => 'Kamis',
                'Friday'    => 'Jumat',
                'Saturday'  => 'Sabtu',
            ];

            $englishDay = date('l', strtotime($this->visit_date));
            $this->day = $days[$englishDay];

            $this->time_slots = ControlDoctor::where('location_id', $this->poli)
                ->where('user_id', $this->selected_doctor)
                ->where(function ($query) {
                    // Check if days JSONB contains the current day
                    $query->whereJsonContains('day', $this->day)
                        ->orWhere('is_unlimited', true);
                })
                ->get()
                ->filter(function ($item) {
                    // Skip quota check for unlimited doctors
                    if ($item->is_unlimited) {
                        return true;
                    }

                    $count = Transaction::where('control_doctor_id', $item->id)
                        ->where('location_id', $this->poli)
                        ->where('doctor_id', $this->selected_doctor)
                        ->whereDate('date', $this->visit_date)
                        ->count();
                    return $count < $item->max_patients;
                })
                ->map(function ($item) {
                    // Hitung jumlah pasien terdaftar pada tanggal yang dipilih untuk dokter kontrol ini
                    $countTransactions = Transaction::where('control_doctor_id', $item->id)
                        ->where('location_id', $this->poli)
                        ->where('doctor_id', $this->selected_doctor)
                        ->whereDate('date', $this->visit_date)
                        ->count();

                    // Handle unlimited doctors
                    $maxPatients = $item->is_unlimited ? '♾️' : $item->max_patients;
                    $remainingQuota = $item->is_unlimited ? null : ($item->max_patients - $countTransactions);
                    $isFull = $item->is_unlimited ? false : ($countTransactions >= $item->max_patients);

                    return [
                        'id' => $item->id,
                        'days' => $item->day, // Return JSONB days
                        'day' => $this->day, // Current selected day
                        'start_time' => $item->start_time->format('H:i'),
                        'end_time' => $item->end_time->format('H:i'),
                        'max_patients' => $maxPatients,
                        'current_patients' => $countTransactions,
                        'remaining_quota' => $remainingQuota,
                        'is_full' => $isFull,
                        'is_unlimited' => $item->is_unlimited,
                    ];
                })
                ->toArray();
        } else {
            $this->time_slots = [];
        }

        // dd($this->time_slots);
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
