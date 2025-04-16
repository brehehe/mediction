<?php

namespace App\Models\Defecta;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Defecta extends Model
{
    //
    use SoftDeletes, HasUuids;
    protected $quarded = ['id'];
}
