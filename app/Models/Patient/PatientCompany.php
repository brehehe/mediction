<?php

namespace App\Models\Patient;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PatientCompany extends Model
{
    use HasFactory, SoftDeletes, HasUuids;

    protected $guarded = ['id'];
}
