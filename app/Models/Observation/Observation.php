<?php

namespace App\Models\Observation;

use App\Models\Company\Company;
use App\Models\Observation\OneHealth\OneHealthObservation;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Observation extends Model
{
    //
    use SoftDeletes, HasUuids;
    protected $guarded = ['id'];

    protected $casts = [
        'effectived_date_time' => 'date'
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($modelCreate) {
            $lastOrder = static::max('order');
            $modelCreate->order = $lastOrder ? $lastOrder + 1 : 1;
        });
    }

    public function company()
    {
        return $this->belongsTo(Company::class, 'company_id', 'id');
    }

    /**
     * Get the OHObservation associated with the Observation
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function OHObservation(): HasOne
    {
        return $this->hasOne(OneHealthObservation::class, 'observation_id', 'id');
    }
}
