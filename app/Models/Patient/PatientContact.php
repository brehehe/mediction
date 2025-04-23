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
    use HasFactory, HasUuids, SoftDeletes;

    protected $guarded = ['id'];

    /**
     * Get the user that owns the PatientContact
     */
    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class, 'patient_id', 'id');
    }

    /**
     * Get the user that owns the PatientContact
     */
    public function contactPointUse(): BelongsTo
    {
        return $this->belongsTo(ContactPointUse::class, 'use', 'code');
    }

    /**
     * Get the user that owns the PatientContact
     */
    public function contactPointSystem(): BelongsTo
    {
        return $this->belongsTo(ContactPointSystem::class, 'system', 'code');
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($modelCreate) {
            $lastOrder = static::max('order');
            $modelCreate->order = $lastOrder ? $lastOrder + 1 : 1;
        });
    }
}
