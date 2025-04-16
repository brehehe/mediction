<?php

namespace App\Models\PurchaseOrder;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PurchaseOrderItem extends Model
{
    //
    use SoftDeletes, HasUuids;
    protected $quarded = ['id'];
}
