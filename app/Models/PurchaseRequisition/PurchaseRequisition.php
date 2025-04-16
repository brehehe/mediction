<?php

namespace App\Models\PurchaseRequisition;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PurchaseRequisition extends Model
{
    //
    use SoftDeletes, HasUuids;
    protected $quarded = ['id'];
}
