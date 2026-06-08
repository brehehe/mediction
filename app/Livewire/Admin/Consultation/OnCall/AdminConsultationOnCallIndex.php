<?php

namespace App\Livewire\Admin\Consultation\OnCall;

use App\Helpers\AlertHelper;
use App\Models\Patient\Patient;
use App\Models\Transaction\Transaction;
use App\Models\Location\Location;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Livewire\Component;
use Livewire\WithPagination;

class AdminConsultationOnCallIndex extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    protected $queryString = [
        'search' => ['except' => ''],
    ];

    public $search = '';
    public $perPage = 10;

    // Form fields
    public $data_id;
    public $doctor_id;
    public $patient_id;
    public $location_id;
    public $date;
    public $schedule_time;
    public $note;

    // Lookups
    public $doctors = [];
    public $patients = [];
    public $locations = [];

    protected $rules = [
        'doctor_id' => 'required|exists:users,id',
        'patient_id' => 'required|exists:users,id',
        'location_id' => 'required|exists:locations,id',
        'date' => 'required|date',
        'schedule_time' => 'required|date_format:H:i',
        'note' => 'nullable|string'
    ];

    protected $messages = [
        'doctor_id.required' => 'Dokter wajib dipilih',
        'patient_id.required' => 'Pasien wajib dipilih',
        'location_id.required' => 'Poli wajib dipilih',
        'date.required' => 'Tanggal wajib dipilih',
        'schedule_time.required' => 'Waktu wajib dipilih',
        'schedule_time.date_format' => 'Format waktu tidak valid',
    ];

    public function mount()
    {
        $this->date = now()->format('Y-m-d');
        $this->doctors = User::select('id', 'name')->companyRole('Dokter', Auth::user()->company_id)->get()->toArray();
        $this->patients = User::select('id', 'name')->companyRole('Pasien', Auth::user()->company_id)->get()->toArray();
        $this->locations = Location::where('company_id', Auth::user()->company_id)->select('id', 'name')->get()->toArray();
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function openModal()
    {
        $this->date = now()->format('Y-m-d');
        $this->schedule_time = null;
        $this->note = null;
        $this->doctor_id = null;
        $this->patient_id = null;
        $this->location_id = null;
        $this->dispatch('open-modal', ['id' => 'modalOnCall']);
    }

    public function closeModal()
    {
        $this->reset(['data_id', 'doctor_id', 'patient_id', 'location_id', 'date', 'schedule_time', 'note']);
        $this->resetValidation();
        $this->dispatch('close-modal', ['id' => 'modalOnCall']);
    }

    public function submit()
    {
        $this->validate();

        try {
            DB::beginTransaction();

            $company_id = Auth::user()->company_id;
            $doctor = User::find($this->doctor_id);
            $patient = User::find($this->patient_id);
            $location = Location::find($this->location_id);

            // Create Transaction
            $transaction = Transaction::create([
                'company_id' => $company_id,
                'created_by' => Auth::id(),
                'code' => $this->generateTransactionCode(),
                'doctor_id' => $doctor->id,
                'doctor_name' => $doctor->name,
                'patient_id' => $patient->id,
                'patient_name' => $patient->name,
                'location_id' => $location->id,
                'location_name' => $location->name,
                'type' => 'konsultasi',
                'status' => 'waiting_consultation',
                'date' => $this->date,
                'schedule_time' => $this->schedule_time,
                'note' => $this->note,
                'is_on_call' => true,
                'type_customer' => 'umum',
                'type_doctor' => 'new',
                'consultation'=>'yes',
            ]);

            DB::commit();

            $this->closeModal();
            AlertHelper::success('Berhasil', 'Jadwal Konsultasi On-Call berhasil ditambahkan.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error creating on-call consultation', ['error' => $e->getMessage()]);
            AlertHelper::error('Gagal', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    private function generateTransactionCode()
    {
        $prefix = 'TRX';
        $date = date('ymd');

        $lastTransaction = Transaction::withTrashed()
            ->where('code', 'like', $prefix . $date . '%')
            ->orderBy('code', 'desc')
            ->first();

        if ($lastTransaction) {
            $lastNumber = (int) substr($lastTransaction->code, -4);
            $newNumber = str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
        } else {
            $newNumber = '0001';
        }

        return $prefix . $date . $newNumber;
    }

    public function delete($id)
    {
        try {
            $transaction = Transaction::findOrFail($id);
            $transaction->delete();
            AlertHelper::success('Berhasil', 'Jadwal Konsultasi On-Call berhasil dihapus.');
        } catch (\Exception $e) {
            AlertHelper::error('Gagal', 'Gagal menghapus data: ' . $e->getMessage());
        }
    }

    public function render()
    {
        $query = Transaction::where('is_on_call', true)
            ->where('company_id', Auth::user()->company_id)
            ->with(['doctor', 'patient'])
            ->orderBy('date', 'desc')
            ->orderBy('schedule_time', 'desc');

        if (!empty($this->search)) {
            $query->where(function ($q) {
                $q->where('patient_name', 'ilike', '%' . $this->search . '%')
                  ->orWhere('doctor_name', 'ilike', '%' . $this->search . '%')
                  ->orWhere('code', 'ilike', '%' . $this->search . '%');
            });
        }

        $transactions = $query->paginate($this->perPage);

        return view('livewire.admin.consultation.on-call.admin-consultation-on-call-index', [
            'transactions' => $transactions
        ])->extends('layout.app')->section('content');
    }
}
