<?php

namespace App\Livewire\Admin\Master\Product\Detail;

use Livewire\Component;

class AdminMasterProductDetailData extends Component
{
    public $registration_path;
    public $sku_number;
    public $name;
    public $description;
    public $product_category_id;
    public $product_factory_id;
    public $product_rack_id;
    public $product_type_id;
    public $sale_price_deviation;
    public $is_narcotics;
    public $medicine_dosage;
    public $dosage_unit;
    public $minimun_stock;
    public $safety_stock;
    public $maximum_stock;
    public $reorder_level;
    public $reorder_quantity;
    public $reorder_time;

    public function render()
    {
        return view('livewire.admin.master.product.detail.admin-master-product-detail-data')
        ->extends('layout.app')
        ->section('content');
    }
}
