<?php

namespace App\Livewire\Admin\Master\Product\Detail;

use App\Models\Product\Product;
use App\Models\Product\ProductCategory;
use App\Models\Product\ProductFactory;
use App\Models\Product\ProductRack;
use App\Models\Product\ProductType;
use Illuminate\Support\Facades\Session;
use Livewire\Component;

class AdminMasterProductDetailData extends Component
{
    public $data_id;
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
    public $is_use_stock;

    public $productCategorys = [];
    public $productFactorys = [];
    public $productRacks = [];
    public $productTypes = [];

    public function mount() {
        $product_id = Session::get('product_id');
        if ($product_id) {
            $product = Product::find($product_id);
            $this->data_id = $product->id;
            $this->registration_path = $product->registration_path;
            $this->sku_number = $product->sku_number;
            $this->name = $product->name;
            $this->description = $product->description;
            $this->product_category_id = $product->product_category_id;
            $this->product_factory_id = $product->product_factory_id;
            $this->product_rack_id = $product->product_rack_id;
            $this->product_type_id = $product->product_type_id;
            $this->sale_price_deviation = $product->sale_price_deviation;
            $this->is_narcotics = $product->is_narcotics;
            $this->medicine_dosage = $product->medicine_dosage;
            $this->dosage_unit = $product->dosage_unit;
            $this->minimun_stock = $product->minimun_stock;
            $this->safety_stock = $product->safety_stock;
            $this->maximum_stock = $product->maximum_stock;
            $this->reorder_level = $product->reorder_level;
            $this->reorder_quantity = $product->reorder_quantity;
            $this->reorder_time = $product->reorder_time;
        }

        $this->productCategorys = ProductCategory::select('id','name')->get()->toArray();
        $this->productFactorys = ProductFactory::select('id','name')->get()->toArray();
        $this->productRacks = ProductRack::select('id','name')->get()->toArray();
        $this->productTypes = ProductType::select('id','name')->get()->toArray();
    }

    public function save() {
        $this->validate([
            'sku_number' => 'required|string|max:255',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'product_category_id' => 'required|uuid|exists:product_categories,id',
            'product_factory_id' => 'nullable|uuid|exists:product_factories,id',
            'product_rack_id' => 'required|uuid|exists:product_racks,id',
            'product_type_id' => 'required|uuid|exists:product_types,id',
            'registration_path' => 'required|in:manual,sales,purchase,consignment',
            'sale_price_deviation' => 'nullable|integer',
            'is_narcotics' => 'nullable|boolean',
            'is_use_stock' => 'nullable|boolean',
            'medicine_dosage' => 'nullable|integer',
            'dosage_unit' => 'nullable|string|max:255',
            'minimun_stock' => 'nullable|integer',
            'safety_stock' => 'nullable|integer',
            'maximum_stock' => 'nullable|integer',
            'reorder_level' => 'nullable|integer',
            'reorder_quantity' => 'nullable|integer',
            'reorder_time' => 'nullable|integer',
        ]);
    }

    public function render()
    {
        return view('livewire.admin.master.product.detail.admin-master-product-detail-data')
        ->extends('layout.app')
        ->section('content');
    }
}
