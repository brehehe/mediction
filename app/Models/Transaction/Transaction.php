<?php

namespace App\Models\Transaction;

use App\Models\Branch\Branch;
use App\Models\Company\Company;
use App\Models\Patient\Patient;
use App\Models\Patient\PatientCompany;
use App\Models\User;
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

    public function patient() {
        return $this->belongsTo(Patient::class);
    }

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function patientCompany() {
        return $this->belongsTo(PatientCompany::class);
    }

    public function transactionDetails() {
        return $this->hasMany(TransactionDetail::class);
    }

    public function transactionPayments() {
        return $this->hasMany(TransactionPayment::class);
    }

    public function scopeSearch($query, $search)
    {
        return $query->where(function ($query) use ($search) {
            $query->where('code', 'ilike', "%{$search}%")
                ->orWhere('note','ilike', "%{$search}%")
                ->orWhere('patient_name', 'ilike', "%{$search}%")
                ->orWhereHas('user', function ($q) use ($search) {
                    $q->where('name', 'ilike', "%{$search}%");
                })
                ->orWhereHas('patient', function ($q) use ($search) {
                    $q->where('phone', 'ilike', "%{$search}%")
                    ->orWhere('address', 'ilike', "%{$search}%");
                })->orWhereHas('patientCompany', function ($q) use ($search) {
                    $q->where('medical_number_record', 'ilike', "%{$search}%");
                });
        });
    }
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($modelCreate) {
            $lastOrder = static::max('order');
            $modelCreate->order = $lastOrder ? $lastOrder + 1 : 1;
            $modelCreate->company_id = auth()->user()->company_id;
            $modelCreate->branch_id = Branch::where('company_id', auth()->user()->company_id)->first()->id;
            $modelCreate->created_by = auth()->user()->id;
        });
    }
}
