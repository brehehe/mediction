<?php

namespace App\Models\Medication;

use App\Models\Company\Company;
use App\Models\Master\CodeSystem\Medication\MasterMedicationStatus;
use App\Models\Medication\OneHealth\OneHealthMedication;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Medication extends Model
{
    //
    use SoftDeletes, HasUuids;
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
     * Get the company that owns the Medication
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class, 'company_id', 'id');
    }

    /**
     * Get the OHMedication associated with the Medication
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function OHMedication(): HasOne
    {
        return $this->hasOne(OneHealthMedication::class, 'medication_id', 'id');
    }

    /**
     * Get the status that owns the OneHealthMedication
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function status(): BelongsTo
    {
        return $this->belongsTo(MasterMedicationStatus::class, 'status', 'code');
    }

    /**
     * Get all of the medicationIngredients for the Medication
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function medicationIngredients(): HasMany
    {
        return $this->hasMany(MedicationIngredient::class, 'medication_id', 'id');
    }
}
