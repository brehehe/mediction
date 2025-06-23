<?php

namespace App\Livewire\Admin\Master\Patient;

use App\Helpers\AlertHelper;
use App\Helpers\RoleHelper;
use App\Models\Master\CodeSystem\Patient\MasterPatientAdministrativeGender;
use App\Models\Master\CodeSystem\Patient\MasterPatientMaritalStatus;
use App\Models\Role\RoleCompany;
use App\Models\Spatie\Role;
use App\Models\User;
use App\Models\User\UserCompanyRole;
use App\Models\User\UserDetail;
use App\Models\User\UserPrice;
use App\Traits\Region\RegionTrait;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use Illuminate\Support\Str;

class AdminMasterPatientIndex extends Component
{
     use WithPagination, WithFileUploads, RegionTrait;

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
    public $province_code;
    public $city_code;
    public $district_code;
    public $sub_district_code;

    // User Company Role
    public $is_active = false;

    // Array
    public $maritalStatusDetails = [];
    public $administrativeGenderDetails = [];
    public $provinces = [];
    public $cities = [];
    public $districts = [];
    public $subDistricts = [];

    public function mount()
    {
        $this->maritalStatusDetails = MasterPatientMaritalStatus::select('code', 'display')->get()->map(function ($item) {
            return [
                'code' => $item->code,
                'display' => $item->display,             // versi asli
                'display_ind' => $item->display_ind,     // otomatis dari accessor
            ];
        });

        $this->administrativeGenderDetails = MasterPatientAdministrativeGender::select('code', 'display')->get()->toArray();
        $this->provinces = $this->getProvinceTrait();
    }

    public function updatedProvinceCode()
    {
        $this->cities = $this->getCityTrait($this->province_code);
        $this->reset(['city_code', 'district_code', 'sub_district_code']);
    }

    public function updatedCityCode()
    {
        $this->districts = $this->getDistrictTrait($this->city_code);
        $this->reset(['district_code', 'sub_district_code']);
    }

    public function updatedDistrictCode()
    {
        $this->subDistricts = $this->getSubDistrictTrait($this->district_code);
        $this->reset('sub_district_code');
    }

    public function hydrate() {
        $this->resetPage();
    }

    public function openModal()  {
        $this->reset(['provinces']);
        $this->provinces = $this->getProvinceTrait();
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
            'province_code',
            'city_code',
            'district_code',
            'sub_district_code',
            'provinces',
            'cities',
            'districts',
            'subDistricts',
        ]);
        return $this->dispatch('close-modal',['id'=> 'modal']);
    }

    public function edit($id) {
        $this->provinces = $this->getProvinceTrait();
        $user = User::findOrFail($id);
        $this->data_id = $user->id;
        $this->name = $user->name;
        $this->username = $user->username;
        $this->email = $user->email;
        $this->profile_old = $user->profile;
        $this->phone = $user->phone;

        if ($user->userDetail) {
            $this->address = $user->userDetail->address;
            $this->identity_card = $user->userDetail->identity_card;
            $this->blood_group = $user->userDetail->blood_group;
            $this->administrative_gender = $user->userDetail->administrative_gender;
            $this->birth_date = $user->userDetail->birth_date;
            $this->deceased_date = $user->userDetail->deceased_date;
            $this->marital_status = $user->userDetail->marital_status;
            $this->is_active = $user->companyRoles()->where('company_id', Auth::user()->company_id)->first()->is_active ?? false;
            $this->province_code = $user->userDetail->province_code;
            $this->city_code = $user->userDetail->city_code;
            $this->district_code = $user->userDetail->district_code;
            $this->sub_district_code = $user->userDetail->sub_district_code;
            $this->cities = $this->getCityTrait($this->province_code);
            $this->districts = $this->getDistrictTrait($this->city_code);
            $this->subDistricts = $this->getSubDistrictTrait($this->district_code);
        }

        $this->openModal();
    }

    public function confirmDelete($id) {
        return AlertHelper::confirmDelete('delete', 'Apakah Anda yakin ingin menghapus pasien ini?', $id);
    }

    public function delete($id) {
        $user = User::findOrFail($id[0]);
        if ($user->companyRoles()->where('company_id', Auth::user()->company_id)->exists()) {
            $user->companyRoles()->where('company_id', Auth::user()->company_id)->delete();
        }
        $user->delete();
        AlertHelper::success('Pasien Berhasil Dihapus');
    }

     protected function rules()
    {
        $currentCompanyId = Auth::user()->company_id;

        return [
            'name' => 'required|string|max:255',
            'username' => [
                'required',
                'string',
                'min:4',
                'max:50',
                'regex:/^\S*$/u', // tidak boleh ada spasi
                function ($attribute, $value, $fail) use ($currentCompanyId) {
                    $this->validateUniquePatientInCompany('username', $value, $currentCompanyId, $fail);
                },
            ],
            'email' => [
                'required',
                'email',
                'max:255',
                function ($attribute, $value, $fail) use ($currentCompanyId) {
                    $this->validateUniquePatientInCompany('email', $value, $currentCompanyId, $fail);
                },
            ],
            'phone' => [
                'required',
                'string',
                'max:20',
                'regex:/^[0-9+\-\s\(\)]*$/', // hanya angka, +, -, spasi, dan kurung
                function ($attribute, $value, $fail) use ($currentCompanyId) {
                    $this->validateUniquePatientInCompany('phone', $value, $currentCompanyId, $fail);
                },
            ],
            'address' => 'required|string|max:500',
            'identity_card' => 'nullable|string|max:20',
            'blood_group' => 'nullable|string|max:10',
            'administrative_gender' => 'required|in:male,female',
            'birth_date' => 'nullable|date|before:today',
            'marital_status' => 'nullable|in:single,married,divorced,widowed',
        ];
    }

    /**
     * Custom validation messages
     */
    protected function messages()
    {
        return [
            'name.required' => 'Nama wajib diisi',
            'username.required' => 'Username wajib diisi',
            'username.min' => 'Username minimal 4 karakter',
            'username.regex' => 'Username tidak boleh mengandung spasi',
            'email.required' => 'Email wajib diisi',
            'email.email' => 'Format email tidak valid',
            'phone.required' => 'Nomor telepon wajib diisi',
            'phone.regex' => 'Format nomor telepon tidak valid',
            'address.required' => 'Alamat wajib diisi',
            'administrative_gender.required' => 'Jenis kelamin wajib dipilih',
            'administrative_gender.in' => 'Jenis kelamin harus male atau female',
            'birth_date.before' => 'Tanggal lahir harus sebelum hari ini',
        ];
    }

    /**
     * Main submit method
     */
    public function submit()
    {
        Log::info('Patient submit method called', [
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'username' => $this->username,
            'data_id' => $this->data_id,
            'user_id' => Auth::id()
        ]);

        $currentCompanyId = Auth::user()->company_id;
        Log::info('Current company ID: ' . $currentCompanyId);

        try {
            DB::beginTransaction();

            // Validate input
            $this->validate();
            Log::info('Validation passed successfully');
            // Handle user creation/update
            $userResult = $this->handlePatientIdentityResolution($currentCompanyId);

            if (!$userResult['success']) {
                DB::rollBack();
                Log::error('Failed to handle patient identity: ' . $userResult['message']);
                return AlertHelper::error('Gagal', $userResult['message']);
            }

            $user = $userResult['user'];
            Log::info('Patient handled successfully', ['user_id' => $user->id]);

            // Update user detail
            $this->updateUserDetail($user);

            // Assign patient role
            $this->assignPatientRole($user, $currentCompanyId);

            DB::commit();

            $this->closeModal();

            AlertHelper::success('Berhasil', $userResult['is_update'] ? 'Patient berhasil diperbarui.' : 'Patient berhasil ditambahkan.');

            Log::info('Patient successfully saved', ['user_id' => $user->id]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();
            $errorMessages = collect($e->errors())->flatten()->implode(' ');
            AlertHelper::error('Validasi Gagal', $errorMessages);

            Log::error('Validation error saving patient', [
                'user_id' => Auth::id(),
                'errors' => $e->errors(),
                'data' => $this->getPatientData()
            ]);

        } catch (\Throwable $th) {
            DB::rollBack();
            AlertHelper::error('Gagal', 'Patient gagal disimpan: ' . $th->getMessage());

            Log::error('Error saving patient', [
                'user_id' => Auth::id(),
                'error' => $th->getMessage(),
                'trace' => $th->getTraceAsString(),
                'data' => $this->getPatientData()
            ]);
        }
    }

    /**
     * Validasi khusus untuk patient: email, phone, dan username harus unik
     * dalam company yang sama untuk type_user = patient
     */
    protected function validateUniquePatientInCompany($field, $value, $companyId, $fail)
    {
        if (empty($value)) {
            return;
        }

        Log::info("Validating patient uniqueness", [
            'field' => $field,
            'value' => $value,
            'company_id' => $companyId,
            'exclude_user_id' => $this->data_id
        ]);

        // Cek duplikasi untuk patient dalam company yang sama
        $query = User::where($field, $value)
                    ->where('type_user', 'patient')
                    ->where('company_id', $companyId);

        // Exclude current user jika sedang update
        if ($this->data_id) {
            $query->where('id', '!=', $this->data_id);
        }

        $existingPatient = $query->first();

        if ($existingPatient) {
            $fieldName = $this->getFieldDisplayName($field);
            $errorMessage = "{$fieldName} '{$value}' sudah digunakan oleh pasien lain: {$existingPatient->name}";

            Log::warning("Patient validation failed", [
                'field' => $field,
                'value' => $value,
                'existing_patient_id' => $existingPatient->id,
                'existing_patient_name' => $existingPatient->name
            ]);

            $fail($errorMessage);
            return;
        }

        Log::info("Patient validation passed for field: {$field}");
    }

    /**
     * Get display name for field
     */
    protected function getFieldDisplayName($field)
    {
        $displayNames = [
            'email' => 'Email',
            'phone' => 'Nomor Telepon',
            'username' => 'Username'
        ];

        return $displayNames[$field] ?? ucfirst($field);
    }

    /**
     * Handle patient identity resolution
     */
    protected function handlePatientIdentityResolution($companyId)
    {
        try {
            if ($this->data_id) {
                // Update existing patient
                return $this->updateExistingPatient($companyId);
            } else {
                // Create new patient
                return $this->createNewPatient($companyId);
            }

        } catch (\Exception $e) {
            Log::error('Error in handlePatientIdentityResolution', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return [
                'success' => false,
                'user' => null,
                'message' => $e->getMessage(),
                'is_update' => false
            ];
        }
    }

    /**
     * Update existing patient
     */
    protected function updateExistingPatient($companyId)
    {
        $user = User::find($this->data_id);

        if (!$user) {
            throw new \Exception('Patient tidak ditemukan');
        }

        // Validasi additional checks
        if ($user->type_user !== 'patient') {
            throw new \Exception('User yang dipilih bukan patient');
        }

        if ($user->company_id !== $companyId) {
            throw new \Exception('Patient tidak dalam company yang sama');
        }

        // Update patient data
        $user->update([
            'name' => $this->name,
            'username' => $this->username,
            'email' => $this->email,
            'phone' => $this->phone,
            'company_id' => $companyId,
            'type_user' => 'patient',
            'updated_at' => now()
        ]);

        Log::info('Patient updated successfully', ['user_id' => $user->id]);

        return [
            'success' => true,
            'user' => $user,
            'message' => 'Patient updated successfully',
            'is_update' => true
        ];
    }

    /**
     * Create new patient
     */
    protected function createNewPatient($companyId)
    {
        $userData = [
            'name' => $this->name,
            'username' => $this->username,
            'email' => $this->email,
            'password' => Hash::make('12345678'), // Default password
            'phone' => $this->phone,
            'company_id' => $companyId,
            'type_user' => 'patient',
            'profile' => null,
            'email_verified_at' => now(),
            'created_at' => now(),
            'updated_at' => now()
        ];

        $user = User::create($userData);

        Log::info('New patient created successfully', ['user_id' => $user->id]);

        return [
            'success' => true,
            'user' => $user,
            'message' => 'New patient created successfully',
            'is_update' => false
        ];
    }

    /**
     * Update user detail
     */
    protected function updateUserDetail($user)
    {
        $detailData = [
            'address' => $this->address,
            'identity_card' => $this->identity_card,
            'blood_group' => $this->blood_group,
            'administrative_gender' => $this->administrative_gender,
            'birth_date' => $this->birth_date,
            'marital_status' => $this->marital_status,
            'province_code' => $this->province_code,
            'city_code' => $this->city_code,
            'district_code' => $this->district_code,
            'sub_district_code' => $this->sub_district_code,
            'updated_at' => now()
        ];

        UserDetail::updateOrCreate(
            ['user_id' => $user->id],
            $detailData
        );

        Log::info('Patient detail updated', ['user_id' => $user->id]);
    }

    /**
     * Assign patient role
     */
    protected function assignPatientRole($user, $companyId)
    {
        try {
            $role = Role::where('name', 'Pasien')->first();

            if (!$role) {
                throw new \Exception('Role Pasien tidak ditemukan');
            }

            $roleCompany = RoleCompany::where('company_id', $companyId)
                                   ->where('role_id', $role->uuid)
                                   ->first();

            if (!$roleCompany) {
                throw new \Exception('Role Pasien tidak tersedia untuk company ini');
            }

            // Check if role already assigned
            $existingRole = UserCompanyRole::where('user_id', $user->id)
                                         ->where('company_id', $companyId)
                                         ->where('role_id', $role->uuid)
                                         ->first();

            if (!$existingRole) {
                RoleHelper::assignRoleToUserInCompany(
                    $user,
                    $role->name,
                    $companyId,
                    null,
                    false,
                    true
                );

                Log::info('Patient role assigned', [
                    'user_id' => $user->id,
                    'role' => $role->name,
                    'company_id' => $companyId
                ]);
            }

        } catch (\Exception $e) {
            Log::error('Error assigning patient role', [
                'user_id' => $user->id,
                'error' => $e->getMessage()
            ]);
            throw $e;
        }
    }

    protected function getPatientData()
    {
        return [
            'name' => $this->name,
            'username' => $this->username,
            'email' => $this->email,
            'phone' => $this->phone,
            'type_user' => 'patient',
            'company_id' => Auth::user()->company_id
        ];
    }

    public function debugPatientValidation()
    {
        $currentCompanyId = Auth::user()->company_id;

        $conflicts = [
            'email' => $this->findPatientConflictsInCompany('email', $this->email, $currentCompanyId, $this->data_id),
            'phone' => $this->findPatientConflictsInCompany('phone', $this->phone, $currentCompanyId, $this->data_id),
            'username' => $this->findPatientConflictsInCompany('username', $this->username, $currentCompanyId, $this->data_id)
        ];

        Log::info('Patient validation debug', [
            'conflicts' => $conflicts,
            'current_data' => $this->getPatientData()
        ]);

        return $conflicts;
    }

    /**
     * Find conflicts specifically for patients in company
     */
    protected function findPatientConflictsInCompany($field, $value, $companyId, $excludeUserId = null)
    {
        $conflicts = [];

        $query = User::where($field, $value)
                    ->where('type_user', 'patient')
                    ->where('company_id', $companyId);

        if ($excludeUserId) {
            $query->where('id', '!=', $excludeUserId);
        }

        $patients = $query->get();

        foreach ($patients as $patient) {
            $conflicts[] = [
                'type' => 'patient_conflict',
                'user_id' => $patient->id,
                'user_name' => $patient->name,
                'field' => $field,
                'value' => $value,
                'context' => 'Patient dalam company yang sama'
            ];
        }

        return $conflicts;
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
