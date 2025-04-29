<?php

namespace App\Models\PurchaseOrder;

use App\Models\Product\Product;
use App\Models\Product\ProductUnit;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PurchaseOrderItem extends Model
{
    //
    use HasUuids, SoftDeletes;

    protected $guarded = ['id'];

    public function purchaseOrder() {
        return $this->belongsTo(PurchaseOrder::class);
    }

    public function product() {
        return $this->belongsTo(Product::class);
    }

    public function productUnit() {
        return $this->belongsTo(ProductUnit::class);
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
