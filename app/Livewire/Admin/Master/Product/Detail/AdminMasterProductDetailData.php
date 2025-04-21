<?php

namespace App\Livewire\Admin\Master\Product\Detail;

use App\Helpers\AlertHelper;
use App\Models\Product\Product;
use App\Models\Product\ProductCategory;
use App\Models\Product\ProductFactory;
use App\Models\Product\ProductRack;
use App\Models\Product\ProductType;
use Illuminate\Console\View\Components\Alert;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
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
            'product_category_id' => 'required',
            'product_factory_id' => 'nullable',
            'product_rack_id' => 'required',
            'product_type_id' => 'required',
            'is_narcotics' => 'nullable|boolean',
            'is_use_stock' => 'nullable|boolean',
            'medicine_dosage' => 'required|integer',
            'dosage_unit' => 'nullable|string|max:255',
            'minimun_stock' => 'nullable|integer',
            'safety_stock' => 'nullable|integer',
            'maximum_stock' => 'nullable|integer',
            'reorder_level' => 'nullable|integer',
            'reorder_quantity' => 'nullable|integer',
            'reorder_time' => 'nullable|integer',
        ]);


        DB::beginTransaction();

        try {
            $product = Product::updateOrCreate(
                ['id' => $this->data_id],
                [
                    'sku_number' => $this->sku_number,
                    'name' => $this->name,
                    'description' => $this->description,
                    'product_category_id' => $this->product_category_id,
                    'product_factory_id' => $this->product_factory_id,
                    'product_rack_id' => $this->product_rack_id,
                    'product_type_id' => $this->product_type_id,
                    'registration_path' => $this->registration_path ?? 'manual',
                    'is_narcotics' => $this->is_narcotics,
                    'is_use_stock' => $this->is_use_stock,
                    'medicine_dosage' => $this->medicine_dosage,
                    'dosage_unit' => $this->dosage_unit,
                    'minimun_stock' => $this->minimun_stock,
                    'safety_stock' => $this->safety_stock,
                    'maximum_stock' => $this->maximum_stock,
                    'reorder_level' => $this->reorder_level,
                    'reorder_quantity' => $this->reorder_quantity,
                    'reorder_time' => $this->reorder_time,
                    'company_id'=> auth()->user()->company_id,
                ]
            );

            Session::put('product_id', $product->id);

            DB::commit();

            AlertHelper::success('Berhasil','Data produk berhasil disimpan');

            return redirect()->route('master.product.detail');

        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Terjadi kesalahan saat menyimpan data produk: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);

            AlertHelper::error('Gagal','Terjadi kesalahan saat menyimpan data produk. Silakan coba lagi.');
            return redirect()->back();
        }
    }
    public function render()
    {
        return view('livewire.admin.master.product.detail.admin-master-product-detail-data')
        ->extends('layout.app')
        ->section('content');
    }
}
