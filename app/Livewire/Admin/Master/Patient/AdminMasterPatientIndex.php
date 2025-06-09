<?php

namespace App\Livewire\Admin\Master\Patient;

use App\Helpers\AlertHelper;
use App\Helpers\RoleHelper;
use App\Models\Master\CodeSystem\Patient\AdministrativeGender;
use App\Models\Master\CodeSystem\Patient\MaritalStatus;
use App\Models\Role\RoleCompany;
use App\Models\Spatie\Role;
use App\Models\User;
use App\Models\User\UserCompanyRole;
use App\Models\User\UserDetail;
use App\Models\User\UserPrice;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class AdminMasterPatientIndex extends Component
{
     use WithPagination, WithFileUploads;

    protected $queryString = [
        // 'page' => ['except' => 1], // Ini akan menghapus ?page=1 dari URL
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
    public $ihs_number;
    public $identity_card;
    public $blood_group;
    public $administrative_gender;
    public $birth_date;
    public $deceased_date;
    public $marital_status;

    // User Company Role
    public $is_active = false;

    // Array
    public $maritalStatusDetails = [];
    public $administrativeGenderDetails = [];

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
    }

    public function hydrate() {
        $this->resetPage();
    }

    public function openModal()  {
        return $this->dispatch('open-modal',['id'=> 'modal']);
    }

    public function closeModal()  {
        $this->reset([
            'data_id',
            'name',
            'username',
            'email',
            'password',
            'profile',
            'profile_old',
            'phone',
            'address',
            'ihs_number',
            'identity_card',
            'blood_group',
            'administrative_gender',
            'birth_date',
            'deceased_date',
            'marital_status',
            'is_active',
        ]);
        return $this->dispatch('close-modal',['id'=> 'modal']);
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
            $this->is_active = $user->companyRoles()->where('company_id', Auth::user()->company_id)->first()->is_active ?? false;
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
        ]);

        $getRole = Role::where('name', 'Pasien')->first();

        $role = RoleCompany::where('role_id', $getRole->id)
            ->where('company_id', Auth::user()->company_id)
            ->first();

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

            RoleHelper::assignRoleToUserInCompany($user, $getRole->name, Auth::user()->company_id, null, false, $this->is_active);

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
        $patients = User::search($this->search)->companyRole('Pasien',Auth::user()->company_id);

        return view('livewire.admin.master.patient.admin-master-patient-index',[
            'patients' => $patients->paginate($this->perPage),
        ])
        ->extends('layout.app')
        ->section('content');
    }
}
