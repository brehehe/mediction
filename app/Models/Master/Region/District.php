<?php

namespace App\Models\Master\Region;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class District extends Model
{
    //
    use HasFactory, HasUuids;

    protected $guarded = ['id'];

    /**
     * Get the user that owns the District
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class, 'parent_code', 'code');
    }

    /**
     * Get all of the subDistricts for the District
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function subDistricts(): HasMany
    {
        return $this->hasMany(SubDistrict::class, 'parent_code', 'code');
    }
}
