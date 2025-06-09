<?php

namespace App\Livewire\Admin\Master\User;

use App\Helpers\AlertHelper;
use App\Helpers\RoleHelper;
use App\Models\Master\CodeSystem\Patient\AdministrativeGender;
use App\Models\Master\CodeSystem\Patient\MaritalStatus;
use App\Models\Role\RoleCompany;
use App\Models\User;
use App\Models\User\UserDetail;
use App\Models\User\UserPrice;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use Illuminate\Support\Str;

class AdminMasterUserIndex extends Component
{
    use WithPagination, WithFileUploads;

    protected $queryString = [
        'page' => ['except' => 1], // Ini akan menghapus ?page=1 dari URL
        'search' => ['except' => ''],
    ];

    public $search = '';

    public $perPage = 5;

    // User
    public $data_id;
    public $name;
    public $username;
    public $email;
    public $password;
    public $profile;
    public $profile_old;
    public $phone;

    // User Detail
    public $address;
    public $identity_card;
    public $blood_group;
    public $administrative_gender;
    public $birth_date;
    public $deceased_date;
    public $marital_status;
    public $role_id;
    public $is_head = false;
    public $is_active = false;

    public $maritalStatusDetails = [];
    public $administrativeGenderDetails = [];
    public $roles = [];

    // Doctor
    public $sip_number;
    public $specialization;
    public $doctor_type = 'general';
    public $type = 'in';
    public $role_name;

    // Price
    public $price_doctor = 0;
    public $incentive_sale = 0;
    public $incentive_cashier = 0;

    public function mount()
    {
        $this->maritalStatusDetails = MaritalStatus::select('code', 'display')->get()->map(function ($item) {
            return [
                'code' => $item->code,
                'display' => $item->display,             // versi asli
                'display_ind' => $item->display_ind,     // otomatis dari accessor
            ];
        });

        $this->administrativeGenderDetails = AdministrativeGender::select('code', 'display')->get()->toArray();

        $this->roles = RoleCompany::with(['role' => function ($query) {
                $query->where('name', 'not like', '%Pasien%');
            }])
            ->select('id', 'role_id', 'company_id')
            ->where('company_id', auth()->user()->company_id)
            ->whereHas('role', function ($query) {
                $query->where('name', 'not like', '%Pasien%');
            })
            ->get()
            ->map(function ($role) {
                return [
                    'id' => $role->id,
                    'name' => $role->role->name,
                ];
            })
            ->toArray();

    }

    public function openModal()  {
        return $this->dispatch('open-modal',['id'=> 'modal']);
    }

    public function closeModal() {
        $this->reset(['data_id','name','username','email','password','profile','profile_old','phone',
            'address','identity_card','blood_group','administrative_gender','birth_date','deceased_date',
            'marital_status','role_id','is_head','is_active']);
        $this->resetErrorBag();
        $this->resetValidation();
        return $this->dispatch('close-modal',['id'=> 'modal']);
    }

    public function updatedRoleId() {
        $role = RoleCompany::find($this->role_id);
        if ($role) {
            $this->role_name = $role->role->name;
            if ($role->role->name == 'Dokter') {
                $user = User::find($this->data_id);
                if ($user) {
                    $this->sip_number = $user->userDetail->sip_number ?? null;
                    $this->specialization = $user->userDetail->specialization ?? null;
                    $this->doctor_type = $user->userDetail->doctor_type ?? 'general';
                    $this->type = $user->userDetail->type ?? 'in';
                    $this->price_doctor = number_format($user->userPrice->price_doctor ?? 0, 0, ',', '.');
                }
            } elseif ($role->role->name == 'Sales') {
                $this->sip_number = null;
                $this->specialization = null;
                $this->doctor_type = null;
                $this->price_doctor = 0;
            } elseif ($role->role->name == 'Kasir') {
                $this->sip_number = null;
                $this->specialization = null;
                $this->doctor_type = null;
                $this->price_doctor = 0;
            }
        } else {
            $this->role_name = null;
            $this->sip_number = null;
            $this->specialization = null;
            $this->doctor_type = 'general';
            $this->type = 'in';
        }
    }

    public function edit($id) {
        $user = User::findOrFail($id);
        $this->data_id = $user->id;
        $this->name = $user->name;
        $this->username = $user->username;
        $this->email = $user->email;
        $this->profile_old = $user->profile;
        $this->phone = $user->phone;

        $this->role_id = $user->companyRoles()->where('company_id', Auth::user()->company_id)->first()->role_company_id ?? null;
        $this->role_name = $user->companyRoles()->where('company_id', Auth::user()->company_id)->first()->role->name ?? null;

        if ($user->userDetail) {
            $this->address = $user->userDetail->address;
            $this->identity_card = $user->userDetail->identity_card;
            $this->blood_group = $user->userDetail->blood_group;
            $this->administrative_gender = $user->userDetail->administrative_gender;
            $this->birth_date = $user->userDetail->birth_date;
            $this->deceased_date = $user->userDetail->deceased_date;
            $this->marital_status = $user->userDetail->marital_status;
            $this->is_head = $user->companyRoles()->where('company_id', Auth::user()->company_id)->first()->is_head ?? false;
            $this->is_active = $user->companyRoles()->where('company_id', Auth::user()->company_id)->first()->is_active ?? false;
            if ($this->role_name == 'Dokter') {
                $this->sip_number = $user->userDetail->sip_number;
                $this->specialization = $user->userDetail->specialization;
                $this->doctor_type = $user->userDetail->doctor_type ?? 'general';
                $this->price_doctor = number_format($user->userDetail->price_doctor ?? 0, 0, ',', '.');
                $this->type = $user->userDetail->type ?? 'in';
            }
        }

        if ($user->userPrice) {
            if ($this->role_name == 'Dokter') {
                $this->price_doctor = number_format($user->userPrice->price_doctor ?? 0, 0, ',', '.');
            }

            if ($this->role_name == 'Sales') {
                $this->incentive_sale = number_format($user->userPrice->incentive_sale ?? 0, 0, ',', '.');
            }

            if ($this->role_name == 'Kasir') {
                $this->incentive_cashier = number_format($user->userPrice->incentive_cashier ?? 0, 0, ',', '.');
            }
        }

        $this->openModal();
    }

    public function submit() {
        $this->validate([
            'name' => 'required|string|max:255',
            'username' => [
                'required',
                'string',
                'min:4',
                // 'unique:users,username' . ($this->data_id ? ',' . $this->data_id : ''),
                'regex:/^\S*$/u', // tidak boleh ada spasi
            ],
            'email' => 'required|email|max:255',
            // 'email' => 'required|email|max:255|unique:users,email' . ($this->data_id ? ',' . $this->data_id : ''),
            'password' => $this->data_id ? 'nullable|string|min:8' : 'required|string|min:8',
            'profile' => 'nullable|image|max:2048',
            'phone' => 'required|string|max:20',
            // 'phone' => 'required|string|max:20|unique:users,phone' . ($this->data_id ? ',' . $this->data_id : ''),
            'address' => 'required|string|max:500',
            'identity_card' => 'nullable|string|max:20',
            'blood_group' => 'nullable|string|max:10',
            'administrative_gender' => 'required',
            'birth_date' => 'nullable|date',
            'deceased_date' => 'nullable|date',
            'marital_status' => 'nullable',
            'role_id' => 'required',
            'sip_number' => $this->role_name == 'Dokter' ? 'required|string|max:20' : 'nullable',
            'specialization' => $this->role_name == 'Dokter' ? 'required|string|max:100' : 'nullable',
            'doctor_type' => $this->role_name == 'Dokter' ? 'required|in:general,specialist' : 'nullable',
            'price_doctor' => $this->role_name == 'Dokter' ? 'required' : 'nullable',
            'type' => $this->role_name == 'Dokter' ? 'required|in:in,out' : 'nullable',
            'incentive_sale' => $this->role_name == 'Sales' ? 'required' : 'nullable',
            'incentive_cashier' => $this->role_name == 'Kasir' ? 'required' : 'nullable',
        ]);

        $role = RoleCompany::find($this->role_id);

        if ($role && $role->role->name == 'Dokter') {
           $this->validate([

            ]);

            $price_doctor = intval(Str::replace('.', '', $this->price_doctor));

            if ($price_doctor <= 0) {
                return AlertHelper::error('Gagal', 'Biaya Dokter harus lebih dari 0.');
            }
        }

        try {
            DB::beginTransaction();

            $getUser = User::find($this->data_id);

            $password = $this->password ? Hash::make($this->password) : $getUser->password;


            $user = User::where('email', $this->email)
                ->orWhere('username', $this->username)
                ->orWhere('phone', $this->phone)
                ->orWhere('name', $this->name)
                ->first();

            if (!$user) {
                $user = User::create(
                    [
                        'name' => $this->name,
                        'username' => $this->username,
                        'email' => $this->email,
                        'password' => $password,
                        'profile' => $this->profile ? $this->profile->store('profiles', 'public') : $this->profile_old,
                        'phone' => $this->phone,
                    ]
                );
            } else {
                $user->update(
                    [
                        'name' => $this->name,
                        'username' => $this->username,
                        'email' => $this->email,
                        'password' => $password,
                        'profile' => $this->profile ? $this->profile->store('profiles', 'public') : $this->profile_old,
                        'phone' => $this->phone,
                    ]
                );
            }

            UserDetail::updateOrCreate(
                [
                    'user_id' => $user->id
                ],
                [
                    'address' => $this->address,
                    'identity_card' => $this->identity_card,
                    'blood_group' => $this->blood_group,
                    'administrative_gender' => $this->administrative_gender,
                    'birth_date' => $this->birth_date,
                    'deceased_date' => $this->deceased_date,
                    'marital_status' => $this->marital_status,
                    'sip_number' => $this->sip_number,
                    'specialization' => $this->specialization,
                    'doctor_type' => $this->doctor_type,
                    // 'price_doctor' => intval(Str::replace('.','',$this->price_doctor)),
                    'type' => $this->type ?? 'in',
                ]
            );

            UserPrice::updateOrCreate(
                [
                    'user_id' => $user->id,
                    'company_id' => Auth::user()->company_id,
                ],
                [
                    'price_doctor' => $this->price_doctor ? intval(Str::replace('.', '', $this->price_doctor)) : 0,
                    'incentive_sale' => $this->incentive_sale ? intval(Str::replace('.', '', $this->incentive_sale)) : 0,
                    'incentive_cashier' => $this->incentive_cashier ? intval(Str::replace('.', '', $this->incentive_cashier)) : 0,
                ]
            );

            $getRole = RoleCompany::find($this->role_id);
            if (!$getRole) {
                return AlertHelper::error('Gagal', 'Role tidak ditemukan.');
            }

            $role = $getRole->role->name;

            RoleHelper::assignRoleToUserInCompany($user, $role, Auth::user()->company_id, null, $this->is_head, $this->is_active);

            DB::commit();

            $this->closeModal();
            AlertHelper::success('Berhasil', 'Pengguna berhasil disimpan.');

            return;

        } catch (\Throwable $th) {
            DB::rollBack();
            AlertHelper::error('Gagal', 'Pengguna gagal disimpan. ' . $th->getMessage());
            Log::error('Error saving user: ' . $th->getMessage(), [
                'user_id' => Auth::id(),
                'data' => [
                    'name' => $this->name,
                    'email' => $this->email,
                    'role_id' => $this->role_id,
                ],
            ]);

            return;
        }
    }

    public function render()
    {
        $user = User::companyChoice(Auth::user()->company_id)->search($this->search)
            ->orderBy('name','asc');

        return view('livewire.admin.master.user.admin-master-user-index', [
            'users' => $user->paginate($this->perPage),
        ])->extends('layout.app')
        ->section('content');
    }
}
