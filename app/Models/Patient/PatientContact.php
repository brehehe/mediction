<?php

namespace App\Models\Patient;

use App\Models\Master\CodeSystem\Patient\ContactPointSystem;
use App\Models\Master\CodeSystem\Patient\ContactPointUse;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class PatientContact extends Model
{
    //
    use HasFactory, SoftDeletes, HasUuids;

    protected $guarded = ['id'];

    /**
     * Get the user that owns the PatientContact
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class, 'patient_id', 'id');
    }

    /**
     * Get the user that owns the PatientContact
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function contactPointUse(): BelongsTo
    {
        return $this->belongsTo(ContactPointUse::class, 'use', 'code');
    }

    /**
     * Get the user that owns the PatientContact
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function contactPointSystem(): BelongsTo
    {
        return $this->belongsTo(ContactPointSystem::class, 'system', 'code');
    }
}
