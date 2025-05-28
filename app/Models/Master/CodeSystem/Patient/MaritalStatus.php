<?php

namespace App\Models\Master\CodeSystem\Patient;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MaritalStatus extends Model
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

    public function getDisplayIndAttribute()
    {
        return match ($this->attributes['display']) {
            'Annulled'           => 'Pernikahan Dibatalkan',
            'Divorced'           => 'Bercerai',
            'Interlocutory'      => 'Putusan Sementara',
            'Legally Separated'  => 'Pisah Secara Hukum',
            'Married'            => 'Menikah',
            'Common Law'         => 'Pernikahan Tidak Resmi',
            'Polygamous'         => 'Poligami',
            'Domestic partner'   => 'Pasangan Domestik',
            'Unmarried'          => 'Tidak Menikah',
            'Never Married'      => 'Belum Pernah Menikah',
            'Widowed'            => 'Duda/Janda',
            'Unknown'            => 'Tidak Diketahui',
            default              => $this->attributes['display'],
        };
    }
}
