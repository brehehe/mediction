<?php

namespace App\Models\Transaction;

use App\Models\Branch\Branch;
use App\Models\Company\Company;
use App\Models\Patient\Patient;
use App\Models\Patient\PatientCompany;
use App\Models\Poly\Poly;
use App\Models\User;
use App\Models\User\ControlDoctor;
use App\Models\User\UserCompanyRole;
use App\Models\User\UserDetail;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Transaction extends Model
{
    //
    use HasUuids, SoftDeletes;

    protected $guarded = ['id'];

    public function company() {
        return $this->belongsTo(Company::class);
    }

    public function branch() {
        return $this->belongsTo(Branch::class);
    }

    public function patient() {
        return $this->belongsTo(User::class,'patient_id');
    }

    public function patientCompanyRole() {
        return $this->belongsTo(UserCompanyRole::class,'patient_company_role_id');
    }

    public function transactionDetails() {
        return $this->hasMany(TransactionDetail::class);
    }

    public function transactionRecipes() {
        return $this->hasMany(TransactionRecipe::class);
    }

    public function transactionPayments() {
        return $this->hasMany(TransactionPayment::class);
    }

    public function doctor() {
        return $this->belongsTo(User::class,'doctor_id');
    }

    public function createdBy() {
        return $this->belongsTo(User::class,'created_by');
    }

    public function controlDoctor() {
        return $this->belongsTo(ControlDoctor::class,'control_doctor_id');
    }

    public function poly() {
        return $this->belongsTo(Poly::class,'poly_id');
    }

    public function scopeSearch($query, $search)
    {
        if (!empty($search)) {
            $query->where(function ($query) use ($search) {
                $query->where('code', 'ilike', "%{$search}%")
                    ->orWhere('code_consultation', 'ilike', "%{$search}%")
                    ->orWhereHas('patient', function ($query) use ($search) {
                        $query->where('name', 'ilike', "%{$search}%");
                    })
                    ->orWhereHas('patientCompanyRole', function ($query) use ($search) {
                        $query->where('name', 'ilike', "%{$search}%");
                    })->orWhereHas('doctor', function ($query) use ($search) {
                        $query->where('name', 'ilike', "%{$search}%");
                    })
                    ->orWhereHas('poly', function ($query) use ($search) {
                        $query->where('name', 'ilike', "%{$search}%");
                    });
            });
        }
        return $query;

    }
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($modelCreate) {
            $lastOrder = static::max('order');
            $modelCreate->order = $lastOrder ? $lastOrder + 1 : 1;
            $modelCreate->company_id = $modelCreate->company_id ?? auth()->user()->company_id;
            $modelCreate->branch_id = Branch::where('company_id', auth()->user()->company_id)->first()->id;
            $modelCreate->date = $modelCreate->date ?? now();
            $modelCreate->created_by = auth()->user()->id;
            $modelCreate->date = $modelCreate->date ?? date('Y-m-d');
        });
    }
}
