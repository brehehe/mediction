<?php

namespace App\Models\Company;

use App\Models\MedicineType\MedicineType;
use App\Models\User;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Company extends Model
{
    //
    use HasFactory, HasUuids, SoftDeletes;

    protected $guarded = ['id'];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($modelCreate) {
            $lastOrder = static::max('order');
            $modelCreate->order = $lastOrder ? $lastOrder + 1 : 1;
        });
    }

    /**
     * Get the user associated with the Company
     */
    public function oneHealthy(): HasOne
    {
        return $this->hasOne(OneHealthy::class, 'company_id', 'id');
    }

    public function company()
    {
        return $this->hasOne(Company::class, 'company_id', 'id');
    }

    /**
     * Get the user associated with the Company
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function user(): HasOne
    {
        return $this->hasOne(User::class, 'company_id', 'id');
    }

    /**
     * Get the companyDetail associated with the Company
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function companyDetail(): HasOne
    {
        return $this->hasOne(CompanyDetail::class, 'company_id', 'id');
    }

    public function medicineTypes()
    {
        return $this->hasMany(MedicineType::class, 'company_id', 'id');
    }
}
