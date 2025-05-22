<?php

namespace App\Livewire\Admin\Sale\Pos;

use App\Helpers\AlertHelper;
use App\Models\Branch\Branch;
use App\Models\Master\CodeSystem\Patient\AdministrativeGender;
use App\Models\Patient\Patient;
use App\Models\Patient\PatientCompany;
use App\Models\Product\Product;
use App\Models\Product\ProductPrice;
use App\Models\Product\ProductStock;
use App\Models\Transaction\Transaction;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Livewire\Component;
use Livewire\WithPagination;

class AdminSalePosIndex extends Component
{
    use WithPagination;
     protected $queryString = [
        'page' => ['except' => 1], // Ini akan menghapus ?page=1 dari URL
        'search' => ['except' => ''],
    ];
    public $search = '', $perPage = 10, $status, $date, $type_transaction, $patient_company_transaction_id;
    public $type = 'non-resep';
    public $number, $type_customer, $patient_company_id, $patient_id, $user_id, $patient_name, $patient_address, $patient_phone, $patient_email, $catatan, $patient_gender, $patients = [], $genders = [];

    public function mount() {
        $this->patients = PatientCompany::with('patient','patient.user')->where('company_id', Auth::user()->company_id)->get();
        $this->genders = AdministrativeGender::select('code','display')->get()->toArray();
        Session::forget('transaction_id');
        $this->date = Carbon::now()->format('Y-m-d');
    }

    public function openModal() {
        $this->type = 'non-resep';

        $this->dispatch('open-modal', ['id' => 'modal']);
    }

    public function updatedTypeCustomer() {
        $type = $this->type_customer;
        if ($type == 'umum') {
            $this->patient_name = 'Umum';
        } else {
            $this->patient_company_id = null;
            $this->patient_id = null;
            $this->user_id = null;
            $this->patient_name = null;
            $this->patient_address = null;
            $this->patient_phone = null;
            $this->patient_gender = null;
        }
    }

    public function updatedPatientCompanyId() {
        $patientCompany = PatientCompany::find($this->patient_company_id);
        $this->patient_id = $patientCompany->patient->id;
        $this->user_id = $patientCompany->patient->user_id;
        $this->patient_name = $patientCompany->patient->user->name;
        $this->patient_address = $patientCompany->patient->address;
        $this->patient_phone = trim($patientCompany->patient->user->phone);
        $this->patient_gender = $patientCompany->patient->administrative_gender;
    }

    public function closeModal() {
        $this->reset(['number', 'type_customer', 'patient_company_id','patient_id', 'user_id', 'patient_name', 'patient_address', 'patient_phone', 'patient_email', 'catatan']);
        $this->dispatch('close-modal', ['id' => 'modal']);
    }

    public function saveTransaction() {
        $this->validate([
            'type_customer' => 'required',
            'patient_company_id' => $this->type_customer == 'member' ? 'required' : 'nullable',
            'patient_name' => $this->type_customer == 'umum' ? 'nullable' : 'required',
            'patient_address' => $this->type_customer == 'umum' ? 'nullable' : 'required',
            'patient_phone' => $this->type_customer == 'umum' ? 'nullable' : 'required',
        ]);


        try {
            DB::beginTransaction();

            $transaction = Transaction::create([
                'code' => 'TRX' . date('ymd') . str_pad(Transaction::whereDate('created_at', Carbon::now())->count() + 1, 4, '0', STR_PAD_LEFT),
                'type_customer' => $this->type_customer,
                'patient_name' => $this->patient_name,
                'type' => $this->type,
                'catatan' => $this->catatan,
            ]);

            if ($this->type_customer == 'new') {
                $name = strtolower(str_replace(' ', '', $this->patient_name));
                $username = $name;
                $counter = 1;

                while (User::where('username', $username)->exists()) {
                    $username = $name . $counter;
                    $counter++;
                }

               $this->patient_phone = trim($this->patient_phone);

                $user = User::where('phone', $this->patient_phone)->orWhere('name', $this->patient_name)->first();

                if (!$user) {
                    $user = User::create([
                        'name' => $this->patient_name,
                        'username' => $username,
                        'phone' => $this->patient_phone,
                        'email' => $this->patient_email,
                        'password' => bcrypt('12345678'),
                    ]);
                }

                $patient = Patient::where('user_id', $user->id)->first();

                if (!$patient) {
                    $patient = Patient::create([
                        'user_id' => $user->id,
                        'address' => $this->patient_address,
                        'administrative_gender' => $this->patient_gender,
                    ]);
                }

                $patient_company = PatientCompany::create([
                    'patient_id' => $patient->id,
                    'company_id' => Auth::user()->company_id,
                    'medical_number_record' => 'PMR' . date('ymd') . str_pad(PatientCompany::whereDate('created_at', Carbon::now())->count() + 1, 5, '0', STR_PAD_LEFT),
                ]);

                $user->assignRole('Pasien');
            } else {
                $patient_company = PatientCompany::find($this->patient_company_id);
                $patient = Patient::find($this->patient_id);
                $user = User::find($this->user_id);
            }

            $transaction->patient_name = $user ? $user->name : $this->patient_name;
            $transaction->patient_id = $patient ? $patient->id : $this->patient_id;
            $transaction->user_id = $user ? $user->id : $this->user_id;
            $transaction->patient_company_id = $patient_company ? $patient_company->id : $this->patient_company_id;
            $transaction->save();


            Session::put('transaction_id', $transaction->id);

            DB::commit();

            session()->flash('saved', [
                'title' => 'Transaksi Berhasil!',
                'text' => 'Anda berhasil membuat transaksi baru!',
            ]);
            $this->closeModal();
            return redirect()->route('user.sale.pos.detail');

        } catch (\Throwable $e) {
            DB::rollBack();

            Log::error('Gagal membuat transaksi: '.$e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            return AlertHelper::error('Gagal', 'Terjadi kesalahan saat membuat transaksi.');
        }
    }

    public function openDetail($id) {
        Session::put('transaction_id', $id);
        return redirect()->route('user.sale.pos.detail');
    }

    public function confirmDelete($id) {
        return AlertHelper::confirmDelete('delete','Apakah Anda yakin ingin menghapus transaksi ini?',$id);
    }

    public function delete($data) {
        try {
            DB::beginTransaction();

            $transaction = Transaction::find($data[0]);
            if ($transaction) {
                $transaction->delete();
                DB::commit();
                return AlertHelper::success('Berhasil', 'Transaksi berhasil dihapus.');
            } else {
                AlertHelper::error('Gagal', 'Transaksi tidak ditemukan.');
            }
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('Gagal menghapus transaksi: '.$e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);
            AlertHelper::error('Gagal', 'Terjadi kesalahan saat menghapus transaksi.');
        }
    }

    public function render()
    {
        $transactions = Transaction::search($this->search)
            ->where('company_id', Auth::user()->company_id)
            ->where('branch_id', Branch::where('company_id', Auth::user()->company_id)->first()->id);

            if ($this->status) {
                $transactions->where('status', $this->status);
            }

            if ($this->date) {
                $transactions->whereDate('created_at', Carbon::parse($this->date));
            }

            if ($this->type_transaction) {
                $transactions->where('type', $this->type_transaction);
            }

            if ($this->patient_company_transaction_id) {
                $transactions->where('patient_company_id', $this->patient_company_transaction_id);
            }

            $transactions->orderBy('order', 'desc');

        return view('livewire.admin.sale.pos.admin-sale-pos-index',[
            'transactions'=> $transactions->paginate($this->perPage),
        ])
        ->extends('layout.pos.app')
        ->section('content');
    }
}
