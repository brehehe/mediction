<?php

namespace App\Models\Product;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProductStockHistory extends Model
{
    //
    use SoftDeletes, HasUuids;
    protected $quarded = ['id'];
}
