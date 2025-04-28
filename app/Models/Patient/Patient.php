<?php

namespace App\Models\Patient;

use App\Models\User;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Patient extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    protected $guarded = ['id'];

    protected $casts = [
        'identity_card' => 'encrypted',
        'birth_date'    => 'date',
        'deceased_date' => 'date',
    ];

    /**
     * Get the user that owns the Patient
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    /**
     * Get all of the comments for the Patient
     */
    public function identifiers(): HasMany
    {
        return $this->hasMany(PatientIdentifier::class, 'patient_id', 'id');
    }

    /**
     * Get all of the comments for the Patient
     */
    public function contacts()
    {
        return $this->MorphMany(PatientContact::class, 'contactable');
    }

    /**
     * Get all of the comments for the Patient
     */
    public function relationshipContacts(): HasMany
    {
        return $this->hasMany(PatientRelationshipContact::class, 'patient_id', 'id');
    }

    /**
     * Get all of the comments for the Patient
     */
    public function addresses(): HasMany
    {
        return $this->hasMany(PatientAddress::class, 'patient_id', 'id');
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
