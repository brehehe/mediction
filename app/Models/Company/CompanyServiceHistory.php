<?php

namespace App\Models\Company;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CompanyServiceHistory extends Model
{
    //
    use HasUuids, SoftDeletes;

    protected $guarded = ['id'];
}
